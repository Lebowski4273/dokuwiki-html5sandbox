<?php
/**
 * German language file for the HTML5 Sandbox plugin
 */

$lang['menu']                 = 'HTML5-Sandbox';

// Display
$lang['missing']              = 'Inhalt „%s“ nicht gefunden.';
$lang['fullscreen']           = 'Vollbild';
$lang['exitfullscreen']       = 'Vollbild beenden';
$lang['restart']              = 'Von vorn beginnen';
$lang['replace']              = 'Inhalt ersetzen';

// Setup status
$lang['status']               = 'Einrichtung';
$lang['check_zip']            = 'Die PHP-Erweiterung „zip“ (ZipArchive) fehlt.';
$lang['check_dom']            = 'Die PHP-Erweiterung „dom“ fehlt.';
$lang['check_dir_unset']      = 'Das Inhaltsverzeichnis (contentdir) ist nicht eingestellt.';
$lang['check_dir_missing']    = 'Das Inhaltsverzeichnis %s existiert nicht.';
$lang['check_dir_unwritable'] = 'In das Inhaltsverzeichnis %s kann nicht geschrieben werden.';
$lang['check_dir_ok']         = 'Inhaltsverzeichnis: %s';
$lang['check_url_unset']      = 'Die URL der Inhalte (contenturl) ist nicht eingestellt.';
$lang['check_url_samehost']   = 'Die Inhalte (%s) liegen auf derselben Domain wie das Wiki. Die Inhalte sind dann nicht vom Wiki isoliert – empfohlen ist eine eigene Subdomain.';
$lang['check_url_ok']         = 'Inhalte werden isoliert ausgeliefert über %s';
$lang['check_runtime_ok']     = 'Laufzeit-Dateien sind auf der Subdomain installiert.';
$lang['check_runtime_missing'] = 'Laufzeit-Dateien sind noch nicht installiert. Sie werden beim ersten Upload automatisch installiert.';
$lang['check_lib_missing']    = 'Nur für SCORM-Pakete: scorm-again fehlt (%s in %s). Bis die Dateien dort liegen, wird eine einfache eingebaute SCORM-API verwendet. Für HTML5-Inhalte nicht nötig.';
$lang['check_lib_ok']         = 'scorm-again für SCORM-Pakete ist vorhanden (MIT-Lizenz).';
$lang['check_limits']         = 'PHP-Grenzen: upload_max_filesize %s, post_max_size %s, max_execution_time %s s';
$lang['runtime_btn']          = 'Laufzeit-Dateien und .htaccess aktualisieren';
$lang['runtime_done']         = 'Laufzeit-Dateien wurden aktualisiert, alle Player-Seiten neu erzeugt.';
$lang['runtime_unchanged']    = 'Laufzeit-Dateien sind bereits aktuell.';

// Upload
$lang['upload_h']             = 'Neuen Inhalt hochladen';
$lang['replace_h']            = 'Inhalt ersetzen';
$lang['replace_intro']        = 'Der Inhalt %s (%s) wird durch die neue ZIP-Datei ersetzt. Einbindungen im Wiki bleiben erhalten.';
$lang['f_id']                 = 'ID';
$lang['f_id_hint']            = 'Kleinbuchstaben, Ziffern, - und _ (z. B. insertionsort). Damit wird der Inhalt eingebunden: {{html5>id}}';
$lang['f_file']               = 'ZIP-Datei (HTML5-Inhalt mit index.html oder SCORM-Paket)';
$lang['f_submit']             = 'Hochladen';
$lang['f_replace_submit']     = 'Ersetzen';
$lang['f_cancel']             = 'Abbrechen';
$lang['ok_upload']            = '„%s“ wurde gespeichert. Einbinden mit %s';
$lang['info_skipped']         = '%d Datei(en) wurden aus Sicherheitsgründen nicht entpackt: %s';
$lang['info_multisco']        = 'Das Paket enthält %d Lerneinheiten (SCOs). Angezeigt wird nur die erste.';
$lang['deleted']              = 'Inhalt „%s“ wurde gelöscht.';

// List
$lang['list_h']               = 'Vorhandene Inhalte';
$lang['list_empty']           = 'Noch keine Inhalte hochgeladen.';
$lang['col_id']               = 'ID';
$lang['col_title']            = 'Titel';
$lang['col_version']          = 'Version';
$lang['col_scos']             = 'SCOs';
$lang['col_size']             = 'Größe';
$lang['col_uploaded']         = 'Hochgeladen';
$lang['col_embed']            = 'Einbinden';
$lang['col_actions']          = 'Aktionen';
$lang['files']                = 'Dateien';
$lang['a_preview']            = 'Vorschau';
$lang['a_replace']            = 'Ersetzen';
$lang['a_delete']             = 'Löschen';
$lang['confirm_delete']       = 'Inhalt „%s“ wirklich löschen? Seiten, die ihn einbinden, zeigen dann eine Fehlermeldung.';

// Errors
$lang['err_notready']         = 'Das Plugin ist noch nicht vollständig eingerichtet (siehe „Einrichtung“).';
$lang['err_id']               = 'Ungültige ID. Erlaubt sind Kleinbuchstaben, Ziffern, - und _ (höchstens 64 Zeichen).';
$lang['err_exists']           = 'Einen Inhalt mit der ID „%s“ gibt es schon. Zum Austauschen bitte „Ersetzen“ verwenden.';
$lang['err_nofile']           = 'Es wurde keine Datei hochgeladen.';
$lang['err_upload']           = 'Der Upload ist fehlgeschlagen (Fehlercode %d).';
$lang['err_upload_size']      = 'Die Datei ist größer als upload_max_filesize (%s).';
$lang['err_postsize']         = 'Die Datei ist größer als post_max_size (%s). Die Grenze kann in den PHP-Einstellungen erhöht werden.';
$lang['err_zip']              = 'Die Datei ist kein gültiges ZIP-Archiv.';
$lang['err_nomanifest']       = 'Im ZIP-Archiv wurde keine imsmanifest.xml gefunden – ist es ein SCORM-Paket?';
$lang['err_manifest']         = 'Die imsmanifest.xml konnte nicht gelesen werden.';
$lang['err_nolaunch']         = 'Im Manifest wurde keine Startdatei gefunden.';
$lang['err_external']         = 'Die Startdatei verweist auf eine externe Adresse. Das wird nicht unterstützt.';
$lang['err_launchmissing']    = 'Die Startdatei „%s“ fehlt im Paket.';
$lang['err_toolarge']         = 'Der Inhalt ist entpackt größer als die erlaubten %s MB.';
$lang['err_toomany']          = 'Der Inhalt enthält mehr als die erlaubten %d Dateien.';
$lang['err_write']            = 'Konnte nicht schreiben: %s';
$lang['err_extract']          = 'Konnte nicht entpacken: %s';
$lang['err_notfound']         = 'Inhalt nicht gefunden.';

// HTML5 content
$lang['col_type'] = 'Art';
$lang['f_start'] = 'Startdatei (optional)';
$lang['f_start_hint'] = 'Leer lassen: index.html wird automatisch gefunden, bei SCORM-Paketen die Startdatei aus dem Manifest. Angeben, um nur einen Teil zu zeigen, z. B. eine Animation aus einem SCORM-Paket: story_content/WebObjects/…/index.html';
$lang['err_start'] = 'Die angegebene Startdatei ist ungültig.';
$lang['err_startmissing'] = 'Die Startdatei „%s“ ist nicht in der ZIP-Datei enthalten.';
$lang['err_noindex'] = 'In der ZIP-Datei wurde keine index.html gefunden. Bitte die Startdatei angeben.';

// Open in new window
$lang['open']       = 'Öffnen';
$lang['open_title'] = '%s öffnen';
$lang['newwindow']  = '(öffnet in neuem Fenster)';
