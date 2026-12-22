<?php
/**
 * Load the plugin classes
 *
 * @package Nifa_Bulk_Media_Uploader
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Include required files
require_once NIFA_BMU_PLUGIN_DIR . 'includes/class-nifa-bulk-media-uploader.php';
require_once NIFA_BMU_PLUGIN_DIR . 'includes/class-nifa-bulk-media-uploader-admin.php';
require_once NIFA_BMU_PLUGIN_DIR . 'includes/class-nifa-bulk-media-uploader-zip-handler.php';
