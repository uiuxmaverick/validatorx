<?php
/**
 * Theme shortcodes for WooCommerce
 *
 * @package TFShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// [tfshop_cart]
function tfshop_shortcode_cart() {
    return do_shortcode( '[woocommerce_cart]' );
}
add_shortcode( 'tfshop_cart', 'tfshop_shortcode_cart' );

// [tfshop_checkout]
function tfshop_shortcode_checkout() {
    return do_shortcode( '[woocommerce_checkout]' );
}
add_shortcode( 'tfshop_checkout', 'tfshop_shortcode_checkout' );

// [tfshop_account]
function tfshop_shortcode_account() {
    return do_shortcode( '[woocommerce_my_account]' );
}
add_shortcode( 'tfshop_account', 'tfshop_shortcode_account' );

// [tfshop_login]
function tfshop_shortcode_login() {
    if ( is_user_logged_in() ) {
        return '<div class="woocommerce-info">' . esc_html__( 'You are already logged in.', 'tfshop' ) . '</div>';
    }
    if ( ! function_exists( 'wc_get_template' ) ) {
        return '<div class="woocommerce-error">' . esc_html__( 'WooCommerce is not active.', 'tfshop' ) . '</div>';
    }
    ob_start();
    wc_get_template( 'myaccount/form-login.php', array( 'redirect' => wc_get_page_permalink( 'myaccount' ) ) );
    return ob_get_clean();
}
add_shortcode( 'tfshop_login', 'tfshop_shortcode_login' );

// [tfshop_auth] - login + register
function tfshop_shortcode_auth() {
    if ( ! function_exists( 'wc_get_template' ) ) {
        return '<div class="woocommerce-error">' . esc_html__( 'WooCommerce is not active.', 'tfshop' ) . '</div>';
    }
    ob_start();
    wc_get_template( 'myaccount/form-login.php' );
    return ob_get_clean();
}
add_shortcode( 'tfshop_auth', 'tfshop_shortcode_auth' );