scorm-again – third-party library
=================================

Only needed for complete SCORM packages (not for HTML5 content).

Put the browser builds of scorm-again into this folder:

  scorm12.min.js     SCORM 1.2 runtime  (global: Scorm12API)
  scorm2004.min.js   SCORM 2004 runtime (global: Scorm2004API)

Both files are in the "dist" folder of the scorm-again release (tested with 3.0.4),
e.g. https://cdn.jsdelivr.net/npm/scorm-again@3.0.4/dist/

License: MIT, Copyright (c) 2020 Jonathan Putney – see LICENSE in this folder.
Project: https://github.com/jcputney/scorm-again

After adding or updating the files, click "Update runtime files and .htaccess"
on the admin page "HTML5 Sandbox". The plugin then copies them, together with
the license, to the content subdomain.

Without these files the plugin uses a simple built-in SCORM API.
Most packages work with it as well.
