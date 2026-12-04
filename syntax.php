<?php

use dokuwiki\Extension\SyntaxPlugin;

/**
 * DokuWiki plugin html5sandbox – syntax
 *
 * Embedded (default):
 *   {{html5>id}}                          HTML5 content or SCORM package in a frame on the page
 *   {{html5>id 700}}                      height in px (also 80vh, 40em, …)
 *   {{html5>id 700|Title}}                custom title (for screen readers)
 *
 * In a new window:
 *   {{html5>id window}}                   just a button "Open <title>"
 *   {{html5>id window|Title|Description}} button with a short description next to it
 *   {{html5>id preview|Title|Description}} small preview with title, description and button
 *
 * SCORM packages only:
 *   {{html5>id resume}} / {{html5>id noresume}}   allow/forbid resuming in the browser
 *
 * {{scorm>id …}} is the older, equivalent syntax. For clarify-it
 */
class syntax_plugin_html5sandbox extends SyntaxPlugin
{
    /** Sandbox flags for embedded content */
    protected const SANDBOX = 'allow-scripts allow-same-origin allow-forms allow-popups allow-popups-to-escape-sandbox'
        . ' allow-modals allow-downloads allow-pointer-lock allow-presentation';

    /** @inheritdoc */
    public function getType()
    {
        return 'substition';
    }

    /** @inheritdoc */
    public function getPType()
    {
        return 'block';
    }

    /** @inheritdoc */
    public function getSort()
    {
        return 319;
    }

    /** @inheritdoc */
    public function connectTo($mode)
    {
        $this->Lexer->addSpecialPattern('\{\{(?:html5|scorm)>[^}\n]+\}\}', $mode, 'plugin_html5sandbox');
    }

    /** @inheritdoc */
    public function handle($match, $state, $pos, Doku_Handler $handler)
    {
        $inner = substr($match, strpos($match, '>') + 1, -2);
        $segments = array_map('trim', explode('|', $inner, 3));
        $parts = preg_split('/\s+/', $segments[0]);
        $data = [
            'id' => strtolower((string)array_shift($parts)),
            'title' => $segments[1] ?? '',
            'desc' => $segments[2] ?? '',
            'height' => '',
            'resume' => null,
            //'resume' => '',
            'mode' => 'embed',
        ];
        foreach ($parts as $part) {
            $part = strtolower($part);
            if ($part === 'resume') {
                $data['resume'] = true;
            } elseif ($part === 'noresume') {
                $data['resume'] = false;
            } elseif ($part === 'window' || $part === 'newwindow') {
                $data['mode'] = 'window';
            } elseif ($part === 'preview') {
                $data['mode'] = 'preview';
            } elseif (($h = $this->normalizeHeight(preg_replace('/^height=/', '', $part))) !== '') {
                $data['height'] = $h;
            }
        }
        return $data;
    }

    /** @inheritdoc */
    public function render($format, Doku_Renderer $renderer, $data)
    {
        if ($format === 'metadata') {
            /** @var Doku_Renderer_metadata $renderer */
            $renderer->meta['plugin_html5sandbox'][$data['id']] = 1;
            return true;
        }
        if ($format !== 'xhtml') return false;

        /** @var helper_plugin_html5sandbox $helper */
        $helper = $this->loadHelper('html5sandbox');
        $meta = $helper->isValidId($data['id']) ? $helper->loadPackage($data['id']) : null;
        if (!$meta || $helper->getContentUrl() === '') {
            $renderer->doc .= '<div class="plugin_html5sandbox_error">'
                . hsc(sprintf($this->getLang('missing'), $data['id'])) . '</div>';
            return true;
        }

        $mode = $data['mode'] ?? 'embed';
        $isScorm = $helper->getType($meta) === 'scorm';
        $resume = $isScorm && ($data['resume'] ?? (bool)$this->getConf('resume'));
        $title = ($data['title'] ?? '') !== '' ? $data['title'] : $meta['title'];
        $desc = $data['desc'] ?? '';

        if ($mode === 'window') {
            $renderer->doc .= $this->renderWindow($helper, $meta, $title, $desc, $resume);
        } elseif ($mode === 'preview') {
            $renderer->doc .= $this->renderPreview($helper, $meta, $title, $desc, $resume);
        } else {
            $renderer->doc .= $this->renderEmbed($helper, $meta, $title, $data['height'] ?? '', $resume);
        }
        return true;
    }

    /**
     * Embedded in an iframe
     */
    protected function renderEmbed(helper_plugin_html5sandbox $helper, array $meta, $title, $height, $resume)
    {
        if ($height === '') $height = $this->normalizeHeight((string)$this->getConf('height'));
        if ($height === '') $height = '600px';
        $src = $helper->getPlayerUrl($meta, $resume);

        $doc = '<div class="plugin_html5sandbox" data-id="' . hsc($meta['id']) . '">';
        $doc .= '<div class="plugin_html5sandbox_frame" style="height:' . hsc($height) . '">';
        $doc .= '<iframe src="' . hsc($src) . '" data-src="' . hsc($src) . '" title="' . hsc($title) . '"'
            . ' allow="fullscreen; autoplay; clipboard-write; encrypted-media; picture-in-picture" allowfullscreen'
            . ' sandbox="' . self::SANDBOX . '" referrerpolicy="strict-origin-when-cross-origin" loading="lazy"></iframe>';
        $doc .= '</div>';
        $doc .= '<div class="plugin_html5sandbox_bar">';
        $doc .= '<button type="button" class="plugin_html5sandbox_fullscreen btn btn-default btn-xs"'
            . ' data-label-on="' . hsc($this->getLang('fullscreen')) . '"'
            . ' data-label-off="' . hsc($this->getLang('exitfullscreen')) . '">'
            . hsc($this->getLang('fullscreen')) . '</button>';
        if ($resume) {
            $doc .= '<button type="button" class="plugin_html5sandbox_restart btn btn-default btn-xs">'
                . hsc($this->getLang('restart')) . '</button>';
        }
        $doc .= $this->replaceLink($meta);
        $doc .= '</div>';
        $doc .= '</div>';
        return $doc;
    }

    /**
     * Just a button that opens the content in a new window
     */
    protected function renderWindow(helper_plugin_html5sandbox $helper, array $meta, $title, $desc, $resume)
    {
        $doc = '<div class="plugin_html5sandbox plugin_html5sandbox_window" data-id="' . hsc($meta['id']) . '">';
        $doc .= $this->openButton($helper->getPlayerUrl($meta, $resume), $title, 'btn btn-primary');
        if ($desc !== '') {
            $doc .= '<span class="plugin_html5sandbox_desc">' . hsc($desc) . '</span>';
        }
        $doc .= $this->replaceLink($meta);
        $doc .= '</div>';
        return $doc;
    }

    /**
     * Small, non-interactive preview with title, description and button
     */
    protected function renderPreview(helper_plugin_html5sandbox $helper, array $meta, $title, $desc, $resume)
    {
        $url = $helper->getPlayerUrl($meta, $resume);
        // The preview never stores progress and may not open windows or dialogs
        $previewSrc = $helper->getPlayerUrl($meta, false);

        $doc = '<div class="plugin_html5sandbox plugin_html5sandbox_card" data-id="' . hsc($meta['id']) . '">';
        $doc .= '<a class="plugin_html5sandbox_thumb" href="' . hsc($url) . '" target="_blank" rel="noopener"'
            . ' tabindex="-1" aria-hidden="true">';
        $doc .= '<iframe src="' . hsc($previewSrc) . '" title="" tabindex="-1" scrolling="no"'
            . ' sandbox="allow-scripts allow-same-origin" referrerpolicy="strict-origin-when-cross-origin"'
            . ' loading="lazy"></iframe>';
        $doc .= '</a>';
        $doc .= '<div class="plugin_html5sandbox_info">';
        $doc .= '<div class="plugin_html5sandbox_title">' . hsc($title) . '</div>';
        if ($desc !== '') {
            $doc .= '<p class="plugin_html5sandbox_desc">' . hsc($desc) . '</p>';
        }
        $doc .= '<div class="plugin_html5sandbox_bar">';
        $doc .= $this->openButton($url, $title, 'btn btn-primary btn-sm', $this->getLang('open'));
        $doc .= $this->replaceLink($meta);
        $doc .= '</div>';
        $doc .= '</div>';
        $doc .= '</div>';
        return $doc;
    }

    /**
     * @param string $url
     * @param string $title
     * @param string $class
     * @param string|null $label visible label; defaults to "Open <title>"
     * @return string
     */
    protected function openButton($url, $title, $class, $label = null)
    {
        if ($label === null) $label = sprintf($this->getLang('open_title'), $title);
        return '<a class="plugin_html5sandbox_open ' . $class . '" href="' . hsc($url) . '"'
            . ' target="_blank" rel="noopener">'
            . hsc($label)
            . '<span class="plugin_html5sandbox_ext" aria-hidden="true"> ↗</span>'
            . '<span class="a11y"> ' . hsc($this->getLang('newwindow')) . '</span>'
            . '</a>';
    }

    /**
     * "Replace content" button (made visible by JavaScript for admins and managers only)
     */
    protected function replaceLink(array $meta)
    {
        global $ID;
        $adminUrl = wl($ID, ['do' => 'admin', 'page' => 'html5sandbox', 'replace' => $meta['id']]);
        return '<a class="plugin_html5sandbox_replace btn btn-default btn-xs" hidden href="' . $adminUrl . '">'
            . hsc($this->getLang('replace')) . '</a>';
    }

    /**
     * @param string $value e.g. 600, 600px, 80vh
     * @return string valid CSS height or ''
     */
    protected function normalizeHeight($value)
    {
        if (!preg_match('/^(\d+(?:\.\d+)?)(px|vh|em|rem|%)?$/i', trim($value), $m)) return '';
        return $m[1] . (isset($m[2]) && $m[2] !== '' ? strtolower($m[2]) : 'px');
    }
}
