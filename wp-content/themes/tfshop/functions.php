<?php
/**
 * TFShop functions and definitions
 *
 * @package TFShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Theme constants
if ( ! defined( 'TFSHOP_VERSION' ) ) {
    define( 'TFSHOP_VERSION', '1.0.0' );
}
if ( ! defined( 'TFSHOP_THEME_DIR' ) ) {
    define( 'TFSHOP_THEME_DIR', get_template_directory() );
}
if ( ! defined( 'TFSHOP_THEME_URI' ) ) {
    define( 'TFSHOP_THEME_URI', get_template_directory_uri() );
}

// Include theme modules
require_once TFSHOP_THEME_DIR . '/inc/setup.php';
require_once TFSHOP_THEME_DIR . '/inc/assets.php';
require_once TFSHOP_THEME_DIR . '/inc/elementor.php';
require_once TFSHOP_THEME_DIR . '/inc/woocommerce.php';
require_once TFSHOP_THEME_DIR . '/inc/shortcodes.php';
require_once TFSHOP_THEME_DIR . '/inc/admin/dashboard.php';