<?php
/**
 * Main plugin class
 *
 * @package Nifa_Bulk_Media_Uploader
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main plugin class
 */
class Nifa_Bulk_Media_Uploader {
    /**
     * Plugin instance
     *
     * @var Nifa_Bulk_Media_Uploader
     */
    private static $instance = null;

    /**
     * Admin class instance
     *
     * @var Nifa_Bulk_Media_Uploader_Admin
     */
    public $admin;

    /**
     * Plugin settings
     *
     * @var array
     */
    private $settings;

    /**
     * Constructor
     */
    public function __construct() {
        $this->settings = wp_parse_args(get_option('nifa_bmu_settings', array()), self::get_default_settings());
    }

    /**
     * Get the default settings
     *
     * @return array Default settings.
     */
    public static function get_default_settings() {
        return array(
            'max_file_size' => 50, // Maximum ZIP size in MB
            'allowed_file_types' => array('jpg', 'jpeg', 'png', 'gif', 'mp4', 'mov', 'avi', 'wmv'),
            'auto_organize' => true, // Organize uploads by year/month
            'process_limit' => 20, // Number of files to process per batch
        );
    }

    /**
     * Get plugin instance
     *
     * @return Nifa_Bulk_Media_Uploader
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Initialize plugin
     */
    public function init() {
        // Initialize admin
        if (is_admin()) {
            $this->admin = new Nifa_Bulk_Media_Uploader_Admin($this);
            $this->admin->init();
        }

        // Add plugin action links
        add_filter('plugin_action_links_' . NIFA_BMU_PLUGIN_BASENAME, array($this, 'add_plugin_action_links'));

        // Add AJAX handlers
        add_action('wp_ajax_nifa_bmu_upload_zip', array($this, 'handle_zip_upload'));
        add_action('wp_ajax_nifa_bmu_process_zip', array($this, 'process_zip_file'));
    }

    /**
     * Add plugin action links
     *
     * @param array $links Plugin action links.
     * @return array Modified plugin action links.
     */
    public function add_plugin_action_links($links) {
        $plugin_links = array(
            '<a href="' . admin_url('admin.php?page=nifa-bulk-media-uploader-settings') . '">' . __('Settings', 'nifa-bulk-media-uploader') . '</a>',
        );
        return array_merge($plugin_links, $links);
    }

    /**
     * Handle ZIP file upload via AJAX
     */
    public function handle_zip_upload() {
        $this->verify_request('nifa_bmu_upload_nonce');

        $handler = new Nifa_Bulk_Media_Uploader_ZIP_Handler($this);
        $this->send_result($handler->handle_upload());
    }

    /**
     * Process one batch of an uploaded ZIP file via AJAX
     */
    public function process_zip_file() {
        $this->verify_request('nifa_bmu_process_nonce');

        $file_id = isset($_POST['file_id']) ? sanitize_file_name(wp_unslash($_POST['file_id'])) : '';
        $offset = isset($_POST['offset']) ? absint($_POST['offset']) : 0;

        $handler = new Nifa_Bulk_Media_Uploader_ZIP_Handler($this);
        $this->send_result($handler->process_zip($file_id, $offset));
    }

    /**
     * Stop the request unless the nonce and the user's capability are valid
     *
     * @param string $action Nonce action.
     */
    private function verify_request($action) {
        if (!check_ajax_referer($action, 'nonce', false)) {
            wp_send_json_error(array('message' => __('Security check failed.', 'nifa-bulk-media-uploader')));
        }

        if (!current_user_can('upload_files')) {
            wp_send_json_error(array('message' => __('You do not have permission to upload files.', 'nifa-bulk-media-uploader')));
        }
    }

    /**
     * Send a handler result as a JSON response
     *
     * @param array|WP_Error $result Handler result.
     */
    private function send_result($result) {
        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }

        wp_send_json_success($result);
    }

    /**
     * Get plugin settings
     *
     * @return array Plugin settings.
     */
    public function get_settings() {
        return $this->settings;
    }

    /**
     * Update plugin settings
     *
     * @param array $settings New settings.
     * @return bool True on success, false on failure.
     */
    public function update_settings($settings) {
        $this->settings = $settings;
        return update_option('nifa_bmu_settings', $settings);
    }
}
