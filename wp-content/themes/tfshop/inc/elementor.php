<?php
/**
 * Elementor compatibility
 *
 * @package TFShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function tfshop_elementor_theme_locations( $elementor_theme_manager ) {
    if ( is_object( $elementor_theme_manager ) && method_exists( $elementor_theme_manager, 'register_all_core_location' ) ) {
        $elementor_theme_manager->register_all_core_location();
    }
}
add_action( 'elementor/theme/register_locations', 'tfshop_elementor_theme_locations' );