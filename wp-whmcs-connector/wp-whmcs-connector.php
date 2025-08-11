<?php
/**
 * Plugin Name: WHMCS Connector
 * Description: Connects WordPress to WHMCS via the WHMCS API. Provides an admin settings page and shortcodes to display WHMCS data.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPLv2 or later
 * Text Domain: wp-whmcs-connector
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
if (!defined('WWHMCS_PLUGIN_VERSION')) {
    define('WWHMCS_PLUGIN_VERSION', '1.0.0');
}
if (!defined('WWHMCS_PLUGIN_FILE')) {
    define('WWHMCS_PLUGIN_FILE', __FILE__);
}
if (!defined('WWHMCS_PLUGIN_DIR')) {
    define('WWHMCS_PLUGIN_DIR', plugin_dir_path(__FILE__));
}
if (!defined('WWHMCS_PLUGIN_URL')) {
    define('WWHMCS_PLUGIN_URL', plugin_dir_url(__FILE__));
}

// Autoload includes
require_once WWHMCS_PLUGIN_DIR . 'includes/class-whmcs-api-client.php';
require_once WWHMCS_PLUGIN_DIR . 'admin/class-whmcs-admin.php';
require_once WWHMCS_PLUGIN_DIR . 'public/class-whmcs-public.php';

/**
 * Load plugin textdomain.
 */
function wwhmcs_load_textdomain(): void
{
    load_plugin_textdomain('wp-whmcs-connector', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('init', 'wwhmcs_load_textdomain');

/**
 * Provide default options on activation.
 */
function wwhmcs_activate(): void
{
    $default_options = [
        'whmcs_base_url' => '',
        'api_identifier' => '',
        'api_secret' => '',
        'verify_ssl' => true,
        'request_timeout_seconds' => 15,
    ];

    $existing = get_option('wwhmcs_options');
    if (!is_array($existing)) {
        add_option('wwhmcs_options', $default_options);
    } else {
        update_option('wwhmcs_options', array_merge($default_options, $existing));
    }
}
register_activation_hook(__FILE__, 'wwhmcs_activate');

/**
 * Cleanup on deactivation (keeps settings for convenience).
 */
function wwhmcs_deactivate(): void
{
    // Intentionally left to retain options. Use uninstall.php to remove data.
}
register_deactivation_hook(__FILE__, 'wwhmcs_deactivate');

/**
 * Bootstrap the plugin components.
 */
function wwhmcs_bootstrap(): void
{
    $options = get_option('wwhmcs_options');
    if (!is_array($options)) {
        $options = [];
    }

    $api_client = new WWHMCS_Api_Client($options);

    if (is_admin()) {
        new WWHMCS_Admin($api_client);
    }

    new WWHMCS_Public($api_client);
}
add_action('plugins_loaded', 'wwhmcs_bootstrap');