<?php

use dokuwiki\Extension\AdminPlugin;

/**
 * DokuWiki plugin html5sandbox – admin page
 *
 * For admins and managers: setup status, upload, replace, delete.
 */
class admin_plugin_html5sandbox extends AdminPlugin
{
    /** @var helper_plugin_html5sandbox */
    protected $helper;

    /** @inheritdoc */
    public function forAdminOnly()
    {
        return false;
    }

    /** @inheritdoc */
    public function getMenuSort()
    {
        return 310;
    }

    /** @inheritdoc */
    public function getMenuText($language)
    {
        return $this->getLang('menu');
    }

    /** @inheritdoc */
    public function getMenuIcon()
    {
        return __DIR__ . '/admin.svg';
    }

    /** @inheritdoc */
    public function handle()
    {
        global $INPUT;
        $this->helper = $this->loadHelper('html5sandbox');

        // If upload larger than post_max_size: PHP then discards the whole POST
        if ($INPUT->server->str('REQUEST_METHOD') === 'POST' && empty($_POST)
            && $INPUT->server->int('CONTENT_LENGTH') > 0) {
            msg(sprintf(hsc($this->getLang('err_postsize')), hsc((string)ini_get('post_max_size'))), -1);
            return;
        }

        $action = $INPUT->post->str('html5_action');
        //if ($action === '') return;
        if ($action === '' || !checkSecurityToken()) return;

        try {
            switch ($action) {
                case 'upload':
                    $this->handleUpload();
                    break;
                case 'delete':
                    $id = $INPUT->post->str('pkg');
                    $this->helper->deletePackage($id);
                    msg(sprintf(hsc($this->getLang('deleted')), hsc($id)), 1);
                    break;
                case 'runtime':
                    $changed = $this->helper->ensureRuntime();
                    msg(hsc($this->getLang($changed ? 'runtime_done' : 'runtime_unchanged')), 1);
                    break;
            }
        } catch (Exception $e) {
            msg(hsc($e->getMessage()), -1);
        }
    }

    /**
     * @throws RuntimeException
     */
    protected function handleUpload()
    {
        global $INPUT;
        $id = strtolower(trim($INPUT->post->str('pkg')));
        if (!$this->helper->isValidId($id)) {
            throw new RuntimeException($this->getLang('err_id'));
        }
        $replace = $INPUT->post->bool('replace');
        if (!$replace && $this->helper->loadPackage($id)) {
            throw new RuntimeException(sprintf($this->getLang('err_exists'), $id));
        }

        $file = $_FILES['package'] ?? null;
        if (!is_array($file) || !isset($file['error'])) {
            throw new RuntimeException($this->getLang('err_nofile'));
        }
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException(sprintf($this->getLang('err_upload_size'), ini_get('upload_max_filesize')));
        }
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            throw new RuntimeException($this->getLang('err_nofile'));
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException(sprintf($this->getLang('err_upload'), (int)$file['error']));
        }

        $meta = $this->helper->importPackage(
            $id,
            $file['tmp_name'],
            (string)$file['name'],
            $INPUT->server->str('REMOTE_USER'),
            $INPUT->post->str('start')
        );
        @unlink($file['tmp_name']);

        msg(sprintf(
            hsc($this->getLang('ok_upload')),
            hsc($meta['title']),
            '<code>' . hsc($this->embedCode($meta)) . '</code>'
        ), 1);
        if (!empty($meta['skippedFiles'])) {
            $list = array_slice($meta['skippedFiles'], 0, 10);
            msg(sprintf(
                hsc($this->getLang('info_skipped')),
                count($meta['skippedFiles']),
                hsc(implode(', ', $list)) . (count($meta['skippedFiles']) > 10 ? ', …' : '')
            ), 2);
        }
        if ($meta['scos'] > 1) {
            msg(sprintf(hsc($this->getLang('info_multisco')), (int)$meta['scos']), 2);
        }
    }

    /** @inheritdoc */
    public function html()
    {
        global $INPUT, $ID;
        $h = $this->helper = $this->helper ?: $this->loadHelper('html5sandbox');

        echo '<div class="plugin_html5sandbox_admin">';
        echo '<h1>' . hsc($this->getLang('menu')) . '</h1>';

        // Setup status
        echo '<h2>' . hsc($this->getLang('status')) . '</h2>';
        echo '<ul class="plugin_html5sandbox_checks">';
        $ready = true;
        foreach ($h->checkSetup() as $check) {
            if ($check[0] === 'error') $ready = false;
            echo '<li class="' . hsc($check[0]) . '">' . $check[1] . '</li>';
        }
        echo '</ul>';
        echo '<div class="plugin_html5sandbox_tools">';
        if ($ready) {
            echo $this->formStart(false, '', 'plugin_html5sandbox_inline');
            echo '<input type="hidden" name="html5_action" value="runtime">';
            echo '<button type="submit" class="btn btn-default btn-sm">' . hsc($this->getLang('runtime_btn')) . '</button>';
            echo '</form> ';
        }
        echo '</div>';

        // Upload / replace
        $replaceId = $INPUT->get->str('replace');
        $replaceMeta = $replaceId !== '' ? $h->loadPackage($replaceId) : null;
        if ($ready) {
            echo '<h2>' . hsc($this->getLang($replaceMeta ? 'replace_h' : 'upload_h')) . '</h2>';
            if ($replaceMeta) {
                echo '<p>' . sprintf(
                    hsc($this->getLang('replace_intro')),
                    '<strong>' . hsc($replaceMeta['title']) . '</strong>',
                    '<code>' . hsc($replaceMeta['id']) . '</code>'
                ) . '</p>';
            }
            echo $this->formStart(true);
            echo '<input type="hidden" name="html5_action" value="upload">';
            echo '<p><label>' . hsc($this->getLang('f_id')) . '<br>';
            if ($replaceMeta) {
                echo '<input type="text" name="pkg" value="' . hsc($replaceMeta['id']) . '" readonly class="edit">';
                echo '<input type="hidden" name="replace" value="1">';
            } else {
                echo '<input type="text" name="pkg" required pattern="[a-z0-9][a-z0-9_\-]{0,63}" maxlength="64" class="edit">';
            }
            echo '</label><br><small>' . hsc($this->getLang('f_id_hint')) . '</small></p>';
            echo '<p><label>' . hsc($this->getLang('f_file')) . '<br>';
            echo '<input type="file" name="package" accept=".zip,application/zip" required></label></p>';
            echo '<p><label>' . hsc($this->getLang('f_start')) . '<br>';
            echo '<input type="text" name="start" maxlength="255" class="edit" placeholder="index.html"></label>';
            echo '<br><small>' . hsc($this->getLang('f_start_hint')) . '</small></p>';
            echo '<p><button type="submit" class="btn btn-primary">'
                . hsc($this->getLang($replaceMeta ? 'f_replace_submit' : 'f_submit')) . '</button>';
            if ($replaceMeta) {
                echo ' <a href="' . wl($ID, ['do' => 'admin', 'page' => 'html5sandbox']) . '">' . hsc($this->getLang('f_cancel')) . '</a>';
            }
            echo '</p></form>';
        }

        // List
        echo '<h2>' . hsc($this->getLang('list_h')) . '</h2>';
        $list = $h->listPackages();
        if (!$list) {
            echo '<p>' . hsc($this->getLang('list_empty')) . '</p>';
        } else {
            echo '<div class="table"><table class="inline plugin_html5sandbox_list">';
            echo '<thead><tr>';
            foreach (['col_id', 'col_title', 'col_type', 'col_size', 'col_uploaded', 'col_embed', 'col_actions'] as $col) {
                echo '<th>' . hsc($this->getLang($col)) . '</th>';
            }
            echo '</tr></thead><tbody>';
            foreach ($list as $id => $meta) {
                $preview = $h->getContentUrl() !== '' ? $h->getPlayerUrl($meta, false) : '';
                echo '<tr>';
                echo '<td><code>' . hsc($id) . '</code></td>';
                echo '<td>' . hsc($meta['title']) . ($meta['file'] !== '' ? '<br><small>' . hsc($meta['file']) . '</small>' : '') . '</td>';
                if ($h->getType($meta) === 'scorm') {
                    echo '<td>SCORM ' . hsc($meta['version'])
                        . ((int)$meta['scos'] > 1 ? '<br><small>' . (int)$meta['scos'] . ' SCOs</small>' : '') . '</td>';
                } else {
                    echo '<td>HTML5<br><small>' . hsc($meta['launch']) . '</small></td>';
                }
                echo '<td>' . hsc(filesize_h($meta['size'])) . '<br><small>' . (int)$meta['files'] . ' '
                    . hsc($this->getLang('files')) . '</small></td>';
                echo '<td>' . hsc(dformat($meta['uploaded'])) . ($meta['user'] !== '' ? '<br><small>' . hsc($meta['user']) . '</small>' : '') . '</td>';
                echo '<td><code>' . hsc($this->embedCode($meta)) . '</code></td>';
                echo '<td class="plugin_html5sandbox_actions">';
                if ($preview !== '') {
                    echo '<a href="' . hsc($preview) . '" target="_blank" rel="noopener">' . hsc($this->getLang('a_preview')) . '</a> ';
                }
                echo '<a href="' . wl($ID, ['do' => 'admin', 'page' => 'html5sandbox', 'replace' => $id]) . '">'
                    . hsc($this->getLang('a_replace')) . '</a> ';
                $confirm = json_encode(sprintf($this->getLang('confirm_delete'), $id));
                echo $this->formStart(false, 'return confirm(' . $confirm . ');', 'plugin_html5sandbox_inline');
                echo '<input type="hidden" name="html5_action" value="delete">';
                echo '<input type="hidden" name="pkg" value="' . hsc($id) . '">';
                echo '<button type="submit" class="btn btn-danger btn-xs">' . hsc($this->getLang('a_delete')) . '</button>';
                echo '</form>';
                echo '</td>';
                echo '</tr>';
            }
            echo '</tbody></table></div>';
        }

        echo '</div>';
    }

    /**
     * @param array $meta
     * @return string wiki syntax for embedding
     */
    protected function embedCode(array $meta)
    {
        return '{{html5>' . $meta['id'] . '}}';
    }

    /**
     * @param bool $upload multipart/form-data
     * @param string $onsubmit
     * @param string $class
     * @return string opening form tag including hidden fields
     */
    protected function formStart($upload, $onsubmit = '', $class = '')
    {
        global $ID;
        $html = '<form method="post" action="' . script() . '"'
            . ($upload ? ' enctype="multipart/form-data"' : '')
            . ($onsubmit !== '' ? ' onsubmit="' . hsc($onsubmit) . '"' : '')
            . ($class !== '' ? ' class="' . hsc($class) . '"' : '')
            . '>';
        $html .= '<input type="hidden" name="id" value="' . hsc($ID) . '">';
        $html .= '<input type="hidden" name="do" value="admin">';
        $html .= '<input type="hidden" name="page" value="html5sandbox">';
        $html .= '<input type="hidden" name="sectok" value="' . hsc(getSecurityToken()) . '">';
        return $html;
    }
}
