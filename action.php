<?php

use dokuwiki\Extension\ActionPlugin;
use dokuwiki\Extension\Event;
use dokuwiki\Extension\EventHandler;

/**
 * DokuWiki Plugin html5sandbox – action
 *
 * - Tells the JavaScript whether the user may manage packages ("Replace content" button)
 * - Pages embedding content are re-rendered as soon as a package is uploaded,
 *   replaced or deleted
 */
class action_plugin_html5sandbox extends ActionPlugin
{
    /** @inheritdoc */
    public function register(EventHandler $controller)
    {
        $controller->register_hook('DOKUWIKI_STARTED', 'AFTER', $this, 'handleStarted');
        $controller->register_hook('PARSER_CACHE_USE', 'BEFORE', $this, 'handleCacheUse');
    }

    /**
     * @param Event $event
     * @param mixed $param
     */
    public function handleStarted(Event $event, $param)
    {
        global $JSINFO;
        $JSINFO['plugin_html5sandbox'] = ['manager' => (bool)auth_ismanager()];
    }

    /**
     * @param Event $event
     * @param mixed $param
     */
    public function handleCacheUse(Event $event, $param)
    {
        $cache = $event->data;
        if (!isset($cache->mode) || $cache->mode !== 'xhtml' || empty($cache->page)) return;
        $ids = p_get_metadata($cache->page, 'plugin_html5sandbox', METADATA_DONT_RENDER);
        if (empty($ids)) return;
        /** @var helper_plugin_html5sandbox $helper */
        $helper = $this->loadHelper('html5sandbox');
        $cache->depends['files'][] = $helper->getRegistryFile();
    }
}
