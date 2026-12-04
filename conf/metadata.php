<?php
/**
 * Metadata for the configuration manager
 */

$meta['contentdir']   = ['string', '_caution' => 'security'];
$meta['contenturl']   = ['string', '_pattern' => '#^(https?://.+)?$#i'];
$meta['embedorigins'] = ['string'];
$meta['height']       = ['string', '_pattern' => '/^\d+(\.\d+)?(px|vh|em|rem|%)?$/i'];
$meta['resume']       = ['onoff'];
$meta['maxsize']      = ['numeric', '_min' => 1];
$meta['maxfiles']     = ['numeric', '_min' => 1];
