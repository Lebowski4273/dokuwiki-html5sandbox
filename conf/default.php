<?php
/**
 * Default settings for the HTML5 Sandbox plugin
 */

// Absolute path to the document root of the content subdomain, e.g. /var/www/additional_content
$conf['contentdir']   = '';
// Public URL of that directory, e.g. https://ac.example.com/
$conf['contenturl']   = '';
// Origins allowed to embed the content (empty = the wiki's origin), separated by spaces
$conf['embedorigins'] = '';
// Default player height
$conf['height']       = '600px';
// SCORM only: remember progress (location, suspend_data) in the device's browser
$conf['resume']       = 0;
// Maximum package size after extraction, in MB
$conf['maxsize']      = 1024;
// Maximum number of files per package
$conf['maxfiles']     = 20000;
