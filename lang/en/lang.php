<?php
/**
 * English language file for the HTML5 Sandbox plugin
 */

$lang['menu']                 = 'HTML5 Sandbox';

$lang['missing']              = 'Content "%s" not found.';
$lang['fullscreen']           = 'Fullscreen';
$lang['exitfullscreen']       = 'Exit fullscreen';
$lang['restart']              = 'Start over';
$lang['replace']              = 'Replace content';

$lang['status']               = 'Setup';
$lang['check_zip']            = 'The PHP extension "zip" (ZipArchive) is missing.';
$lang['check_dom']            = 'The PHP extension "dom" is missing.';
$lang['check_dir_unset']      = 'The content directory (contentdir) is not configured.';
$lang['check_dir_missing']    = 'The content directory %s does not exist.';
$lang['check_dir_unwritable'] = 'The content directory %s is not writable.';
$lang['check_dir_ok']         = 'Content directory: %s';
$lang['check_url_unset']      = 'The content URL (contenturl) is not configured.';
$lang['check_url_samehost']   = 'The content (%s) is served from the wiki\'s own host. The content is then not isolated from the wiki – a separate subdomain is recommended.';
$lang['check_url_ok']         = 'Content is served isolated via %s';
$lang['check_runtime_ok']     = 'Runtime files are installed on the subdomain.';
$lang['check_runtime_missing'] = 'Runtime files are not installed yet. They will be installed with the first upload.';
$lang['check_lib_missing']    = 'SCORM packages only: scorm-again is missing (%s in %s). Until the files are there, a simple built-in SCORM API is used. Not needed for HTML5 content.';
$lang['check_lib_ok']         = 'scorm-again for SCORM packages is available (MIT license).';
$lang['check_limits']         = 'PHP limits: upload_max_filesize %s, post_max_size %s, max_execution_time %s s';
$lang['runtime_btn']          = 'Update runtime files and .htaccess';
$lang['runtime_done']         = 'Runtime files updated, all player pages regenerated.';
$lang['runtime_unchanged']    = 'Runtime files are up to date.';

$lang['upload_h']             = 'Upload new content';
$lang['replace_h']            = 'Replace content';
$lang['replace_intro']        = 'Content %s (%s) will be replaced by the new ZIP file. Embeds in the wiki keep working.';
$lang['f_id']                 = 'ID';
$lang['f_id_hint']            = 'Lowercase letters, digits, - and _ (e.g. insertionsort). Embed with {{html5>id}}';
$lang['f_file']               = 'ZIP file (HTML5 content with index.html or SCORM package)';
$lang['f_submit']             = 'Upload';
$lang['f_replace_submit']     = 'Replace';
$lang['f_cancel']             = 'Cancel';
$lang['ok_upload']            = '"%s" saved. Embed with %s';
$lang['info_skipped']         = '%d file(s) were not extracted for security reasons: %s';
$lang['info_multisco']        = 'The package contains %d SCOs. Only the first one is shown.';
$lang['deleted']              = 'Content "%s" deleted.';

$lang['list_h']               = 'Content';
$lang['list_empty']           = 'No content uploaded yet.';
$lang['col_id']               = 'ID';
$lang['col_title']            = 'Title';
$lang['col_version']          = 'Version';
$lang['col_scos']             = 'SCOs';
$lang['col_size']             = 'Size';
$lang['col_uploaded']         = 'Uploaded';
$lang['col_embed']            = 'Embed';
$lang['col_actions']          = 'Actions';
$lang['files']                = 'files';
$lang['a_preview']            = 'Preview';
$lang['a_replace']            = 'Replace';
$lang['a_delete']             = 'Delete';
$lang['confirm_delete']       = 'Really delete content "%s"? Pages embedding it will show an error.';

$lang['err_notready']         = 'The plugin is not fully set up yet (see "Setup").';
$lang['err_id']               = 'Invalid package ID. Allowed: lowercase letters, digits, - and _ (max. 64 characters).';
$lang['err_exists']           = 'Content with ID "%s" already exists. Use "Replace" to update it.';
$lang['err_nofile']           = 'No file was uploaded.';
$lang['err_upload']           = 'Upload failed (error code %d).';
$lang['err_upload_size']      = 'The file exceeds upload_max_filesize (%s).';
$lang['err_postsize']         = 'The file exceeds post_max_size (%s).';
$lang['err_zip']              = 'The file is not a valid ZIP archive.';
$lang['err_nomanifest']       = 'No imsmanifest.xml found in the ZIP archive – is this a SCORM package?';
$lang['err_manifest']         = 'imsmanifest.xml could not be read.';
$lang['err_nolaunch']         = 'No launch file found in the manifest.';
$lang['err_external']         = 'The launch file points to an external address. This is not supported.';
$lang['err_launchmissing']    = 'The launch file "%s" is missing in the package.';
$lang['err_toolarge']         = 'The extracted package exceeds the allowed %s MB.';
$lang['err_toomany']          = 'The package contains more than the allowed %d files.';
$lang['err_write']            = 'Could not write: %s';
$lang['err_extract']          = 'Could not extract: %s';
$lang['err_notfound']         = 'Content not found.';

// HTML5 content
$lang['col_type'] = 'Type';
$lang['f_start'] = 'Start file (optional)';
$lang['f_start_hint'] = 'Leave empty: index.html is detected automatically, for SCORM packages the launch file from the manifest. Set it to show only a part, e.g. an animation inside a SCORM package.';
$lang['err_start'] = 'The given start file is invalid.';
$lang['err_startmissing'] = 'The start file "%s" is not contained in the ZIP file.';
$lang['err_noindex'] = 'No index.html found in the ZIP file. Please specify the start file.';

// Open in new window
$lang['open']       = 'Open';
$lang['open_title'] = 'Open %s';
$lang['newwindow']  = '(opens in a new window)';
