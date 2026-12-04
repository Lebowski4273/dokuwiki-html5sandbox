/**
 * DokuWiki plugin html5sandbox – controls below the player
 */
(function () {
    'use strict';

    function fullscreenElement() {
        return document.fullscreenElement || document.webkitFullscreenElement || null;
    }

    function setMax(root, on) {
        root.classList.toggle('plugin_html5sandbox_max', on);
        document.documentElement.classList.toggle('plugin_html5sandbox_noscroll', on);
        updateLabel(root);
    }

    function updateLabel(root) {
        var btn = root.querySelector('.plugin_html5sandbox_fullscreen');
        if (!btn) return;
        var active = fullscreenElement() === root || root.classList.contains('plugin_html5sandbox_max');
        btn.textContent = btn.getAttribute(active ? 'data-label-off' : 'data-label-on');
    }

    function toggleFullscreen(root) {
        if (fullscreenElement()) {
            (document.exitFullscreen || document.webkitExitFullscreen).call(document);
            return;
        }
        if (root.classList.contains('plugin_html5sandbox_max')) {
            setMax(root, false);
            return;
        }
        var req = root.requestFullscreen || root.webkitRequestFullscreen;
        if (req) {
            try {
                var p = req.call(root);
                if (p && typeof p.catch === 'function') {
                    p.catch(function () { setMax(root, true); });
                }
                return;
            } catch (e) { /* continue with the fallback */ }
        }
        // e.g. iPhone: no element fullscreen -> overlay covering the whole page
        setMax(root, true);
    }

    function init(root) {
        var iframe = root.querySelector('iframe');
        var btnFs = root.querySelector('.plugin_html5sandbox_fullscreen');
        var btnRestart = root.querySelector('.plugin_html5sandbox_restart');
        var replace = root.querySelector('.plugin_html5sandbox_replace');

        if (replace && window.JSINFO && JSINFO.plugin_html5sandbox && JSINFO.plugin_html5sandbox.manager) {
            replace.hidden = false;
        }
        if (btnFs) {
            btnFs.addEventListener('click', function () { toggleFullscreen(root); });
        }
        if (btnRestart && iframe) {
            btnRestart.addEventListener('click', function () {
                var src = iframe.getAttribute('data-src') || iframe.getAttribute('src');
                iframe.setAttribute('src', src + (src.indexOf('?') === -1 ? '?' : '&') + 'dwreset=1&dwt=' + Date.now());
            });
        }
    }

    document.addEventListener('fullscreenchange', function () {
        document.querySelectorAll('.plugin_html5sandbox').forEach(updateLabel);
    });
    document.addEventListener('webkitfullscreenchange', function () {
        document.querySelectorAll('.plugin_html5sandbox').forEach(updateLabel);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('.plugin_html5sandbox.plugin_html5sandbox_max').forEach(function (root) {
            setMax(root, false);
        });
    });

    function start() {
        document.querySelectorAll('.plugin_html5sandbox').forEach(init);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
