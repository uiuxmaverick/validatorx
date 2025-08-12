<?php
/**
 * WooCommerce compatibility
 *
 * @package TFShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function tfshop_is_woocommerce_active() {
    return class_exists( 'WooCommerce' );
}

if ( tfshop_is_woocommerce_active() ) {
    // Only add wrapper hooks if theme does NOT provide woocommerce.php template
    $has_template_wrapper = locate_template( 'woocommerce.php', false, false );
    if ( empty( $has_template_wrapper ) ) {
        remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
        remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

        add_action( 'woocommerce_before_main_content', 'tfshop_woocommerce_wrapper_start', 10 );
        add_action( 'woocommerce_after_main_content', 'tfshop_woocommerce_wrapper_end', 10 );

        function tfshop_woocommerce_wrapper_start() {
            echo '<main id="primary" class="site-main"><div class="container">';
        }

        function tfshop_woocommerce_wrapper_end() {
            echo '</div></main>';
        }
    }

    // AJAX update for header cart count
    add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
        ob_start();
        $count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
        echo '<span class="tfshop-cart-count">' . esc_html( $count ) . '</span>';
        $fragments['span.tfshop-cart-count'] = ob_get_clean();
        return $fragments;
    } );
}