/**
 * DokuWiki plugin html5sandbox – SCORM runtime for the content subdomain
 *
 * Loaded by the player page (__dw_player.html) of every SCORM package before
 * the content starts in the iframe. Provides the SCORM API:
 *   SCORM 1.2  -> window.API
 *   SCORM 2004 -> window.API_1484_11
 *
 * No results are sent to any server. Uses scorm-again (if installed),
 * otherwise a lean built-in API.
 *
 * Optionally (URL parameter dwresume=1) the browser remembers location and
 * suspend_data in this subdomain's localStorage so learners can resume.
 *
 * URL parameters of the player page:
 *   dwresume=1  allow resuming
 *   dwreset=1   discard the stored progress
 *   dwdebug=1   log every API call to the console
 */
(function (w) {
    'use strict';

    var cfg = w.DW_SCORM || {};
    var is2004 = cfg.version === '2004';

    function param(name) {
        var m = new RegExp('[?&]' + name + '=([^&#]*)').exec(w.location.search);
        return m ? decodeURIComponent(m[1]) : null;
    }

    var debug = param('dwdebug') === '1';
    var resume = param('dwresume') === '1';
    var KEY = 'dw-scorm:' + (cfg.key || 'unknown');

    function log() {
        if (debug && w.console) w.console.log.apply(w.console, ['[dw-scorm]'].concat([].slice.call(arguments)));
    }

    // ------------------------------------------------------------------
    // localStorage (may be blocked, e.g. in private mode)
    // ------------------------------------------------------------------
    var store = null;
    try {
        store = w.localStorage;
        store.setItem('__dw_scorm_test', '1');
        store.removeItem('__dw_scorm_test');
    } catch (e) {
        store = null;
    }
    if (store && (!resume || param('dwreset') === '1')) {
        try { store.removeItem(KEY); } catch (e) { /* ignore */ }
    }

    // ------------------------------------------------------------------
    // Built-in API (fallback if scorm-again is missing)
    // ------------------------------------------------------------------
    function createStub() {
        var data = {};
        var state = 0; // 0 = not initialized, 1 = running, 2 = terminated
        var err = '0';
        var defaults = is2004 ? {
            'cmi._version': '1.0',
            'cmi.learner_id': '',
            'cmi.learner_name': '',
            'cmi.completion_status': 'unknown',
            'cmi.success_status': 'unknown',
            'cmi.entry': 'ab-initio',
            'cmi.credit': 'no-credit',
            'cmi.mode': 'normal',
            'cmi.total_time': 'PT0S',
            'cmi.launch_data': '',
            'cmi.location': '',
            'cmi.suspend_data': '',
            'cmi.scaled_passing_score': '',
            'cmi.completion_threshold': '',
            'cmi.max_time_allowed': '',
            'cmi.time_limit_action': 'continue,no message',
            'cmi.learner_preference.audio_level': '1',
            'cmi.learner_preference.language': '',
            'cmi.learner_preference.delivery_speed': '1',
            'cmi.learner_preference.audio_captioning': '0',
            'cmi.interactions._count': '0',
            'cmi.objectives._count': '0',
            'cmi.comments_from_learner._count': '0',
            'cmi.comments_from_lms._count': '0',
            'adl.nav.request': '_none_'
        } : {
            'cmi.core._children': 'student_id,student_name,lesson_location,credit,lesson_status,entry,score,total_time,lesson_mode,exit,session_time',
            'cmi.core.student_id': '',
            'cmi.core.student_name': '',
            'cmi.core.lesson_location': '',
            'cmi.core.credit': 'no-credit',
            'cmi.core.lesson_status': 'not attempted',
            'cmi.core.entry': 'ab-initio',
            'cmi.core.score._children': 'raw,min,max',
            'cmi.core.score.raw': '',
            'cmi.core.score.min': '',
            'cmi.core.score.max': '',
            'cmi.core.total_time': '0000:00:00',
            'cmi.core.lesson_mode': 'normal',
            'cmi.suspend_data': '',
            'cmi.launch_data': '',
            'cmi.comments': '',
            'cmi.comments_from_lms': '',
            'cmi.student_data._children': 'mastery_score,max_time_allowed,time_limit_action',
            'cmi.student_data.mastery_score': '',
            'cmi.student_data.max_time_allowed': '',
            'cmi.student_data.time_limit_action': 'continue,no message',
            'cmi.student_preference._children': 'audio,language,speed,text',
            'cmi.student_preference.audio': '0',
            'cmi.student_preference.language': '',
            'cmi.student_preference.speed': '0',
            'cmi.student_preference.text': '0',
            'cmi.objectives._children': 'id,score,status',
            'cmi.objectives._count': '0',
            'cmi.interactions._children': 'id,objectives,time,type,correct_responses,weighting,student_response,result,latency',
            'cmi.interactions._count': '0'
        };
        var k;
        for (k in defaults) {
            if (Object.prototype.hasOwnProperty.call(defaults, k)) data[k] = defaults[k];
        }

        var messages = {
            '0': 'No error',
            '101': 'General exception',
            '103': 'Already initialized',
            '104': 'Content instance terminated',
            '112': 'Termination before initialization',
            '113': 'Termination after termination',
            '122': 'Retrieve data before initialization',
            '123': 'Retrieve data after termination',
            '132': 'Store data before initialization',
            '133': 'Store data after termination',
            '142': 'Commit before initialization',
            '143': 'Commit after termination',
            '301': 'Not initialized'
        };

        function get(name) {
            name = String(name);
            if (Object.prototype.hasOwnProperty.call(data, name)) return data[name];
            if (/\._count$/.test(name)) return '0';
            return '';
        }

        function set(name, value) {
            name = String(name);
            data[name] = String(value);
            // keep _count of lists (interactions, objectives, ...) up to date
            var parts = name.split('.');
            for (var i = 1; i < parts.length; i++) {
                if (/^\d+$/.test(parts[i])) {
                    var countKey = parts.slice(0, i).join('.') + '._count';
                    var n = parseInt(parts[i], 10) + 1;
                    if (!(parseInt(data[countKey] || '0', 10) >= n)) data[countKey] = String(n);
                }
            }
        }

        function initialize() {
            if (state === 1) { err = is2004 ? '103' : '101'; return 'false'; }
            if (state === 2 && is2004) { err = '104'; return 'false'; }
            state = 1; err = '0'; return 'true';
        }
        function terminate() {
            if (state === 0) { err = is2004 ? '112' : '301'; return 'false'; }
            if (state === 2) { err = is2004 ? '113' : '101'; return 'false'; }
            state = 2; err = '0'; return 'true';
        }
        function getValue(name) {
            if (state !== 1) { err = is2004 ? (state === 0 ? '122' : '123') : '301'; return ''; }
            err = '0'; return get(name);
        }
        function setValue(name, value) {
            if (state !== 1) { err = is2004 ? (state === 0 ? '132' : '133') : '301'; return 'false'; }
            err = '0'; set(name, value); return 'true';
        }
        function commit() {
            if (state !== 1) { err = is2004 ? (state === 0 ? '142' : '143') : '301'; return 'false'; }
            err = '0'; return 'true';
        }
        function lastError() { return err; }
        function errorString(code) { return messages[String(code)] || ''; }

        var api = { __get: get, __set: set, __stub: true };
        if (is2004) {
            api.Initialize = function () { return initialize(); };
            api.Terminate = function () { return terminate(); };
            api.GetValue = getValue;
            api.SetValue = setValue;
            api.Commit = function () { return commit(); };
            api.GetLastError = lastError;
            api.GetErrorString = errorString;
            api.GetDiagnostic = errorString;
        } else {
            api.LMSInitialize = function () { return initialize(); };
            api.LMSFinish = function () { return terminate(); };
            api.LMSGetValue = getValue;
            api.LMSSetValue = setValue;
            api.LMSCommit = function () { return commit(); };
            api.LMSGetLastError = lastError;
            api.LMSGetErrorString = errorString;
            api.LMSGetDiagnostic = errorString;
        }
        return api;
    }

    // ------------------------------------------------------------------
    // find scorm-again (the global name differs between builds)
    // ------------------------------------------------------------------
    function findCtor(name) {
        var cands = [
            w[name],
            w.ScormAgain && w.ScormAgain[name],
            w.scormAgain && w.scormAgain[name],
            w[name] && w[name]['default'],
            w[name] && w[name][name]
        ];
        for (var i = 0; i < cands.length; i++) {
            if (typeof cands[i] === 'function') return cands[i];
        }
        return null;
    }

    var api = null;
    var usingLib = false;
    var Ctor = findCtor(is2004 ? 'Scorm2004API' : 'Scorm12API');
    if (Ctor) {
        try {
            api = new Ctor({
                lmsCommitUrl: false,
                autocommit: false,
                logLevel: debug ? 1 : 5
            });
            usingLib = true;
        } catch (e) {
            api = null;
        }
    }
    if (!api) api = createStub();
    log('SCORM ' + (is2004 ? '2004' : '1.2') + ', API: ' + (usingLib ? 'scorm-again' : 'built-in'));

    // read/write CMI values regardless of the API implementation
    function read(name) {
        if (!usingLib) return api.__get(name);
        var obj = api;
        var parts = name.split('.');
        for (var i = 0; i < parts.length; i++) {
            if (obj === null || obj === undefined) return '';
            try { obj = obj[parts[i]]; } catch (e) { return ''; }
        }
        return obj === null || obj === undefined ? '' : String(obj);
    }

    function write(name, value) {
        if (!usingLib) { api.__set(name, value); return; }
        var obj = api;
        var parts = name.split('.');
        for (var i = 0; i < parts.length - 1; i++) {
            obj = obj ? obj[parts[i]] : null;
        }
        if (!obj) return;
        try { obj[parts[parts.length - 1]] = value; } catch (e) { log('Could not set ' + name, e); }
    }

    // ------------------------------------------------------------------
    // Resume (in the browser only, only when allowed)
    // ------------------------------------------------------------------
    var F = is2004 ? {
        location: 'cmi.location',
        suspend: 'cmi.suspend_data',
        status: 'cmi.completion_status',
        entry: 'cmi.entry'
    } : {
        location: 'cmi.core.lesson_location',
        suspend: 'cmi.suspend_data',
        status: 'cmi.core.lesson_status',
        entry: 'cmi.core.entry'
    };

    if (store && resume) {
        var saved = null;
        try { saved = JSON.parse(store.getItem(KEY) || 'null'); } catch (e) { saved = null; }
        if (saved && typeof saved === 'object') {
            if (saved.location) write(F.location, saved.location);
            if (saved.suspend) write(F.suspend, saved.suspend);
            if (saved.status) write(F.status, saved.status);
            if (saved.location || saved.suspend) write(F.entry, 'resume');
            log('Progress restored', saved);
        }
    }

    function save() {
        if (!store || !resume) return;
        try {
            store.setItem(KEY, JSON.stringify({
                location: read(F.location),
                suspend: read(F.suspend),
                status: read(F.status),
                t: Date.now()
            }));
            log('Progress saved');
        } catch (e) {
            log('Saving failed', e);
        }
    }

    // ------------------------------------------------------------------
    // wrap the API methods: logging, and saving on commit/finish
    // ------------------------------------------------------------------
    var methods = is2004
        ? ['Initialize', 'Terminate', 'GetValue', 'SetValue', 'Commit', 'GetLastError', 'GetErrorString', 'GetDiagnostic']
        : ['LMSInitialize', 'LMSFinish', 'LMSGetValue', 'LMSSetValue', 'LMSCommit', 'LMSGetLastError', 'LMSGetErrorString', 'LMSGetDiagnostic'];
    var saveOn = is2004 ? { Commit: 1, Terminate: 1 } : { LMSCommit: 1, LMSFinish: 1 };

    methods.forEach(function (m) {
        var orig = api[m];
        if (typeof orig !== 'function') return;
        api[m] = function () {
            var result = orig.apply(api, arguments);
            if (debug && !/Error|Diagnostic/.test(m)) log(m, [].slice.call(arguments), '->', result);
            if (saveOn[m]) save();
            return result;
        };
    });

    w.addEventListener('pagehide', save);
    w.document.addEventListener('visibilitychange', function () {
        if (w.document.visibilityState === 'hidden') save();
    });

    if (is2004) {
        w.API_1484_11 = api;
    } else {
        w.API = api;
    }
})(window);
