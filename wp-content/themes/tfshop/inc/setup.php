<?php
/**
 * Theme setup
 *
 * @package TFShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function tfshop_setup() {
    // Make theme available for translation.
    load_theme_textdomain( 'tfshop', TFSHOP_THEME_DIR . '/languages' );

    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

    add_theme_support( 'custom-logo', array(
        'height'      => 40,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/main.css' );

    // WooCommerce support
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'tfshop' ),
        'footer'  => __( 'Footer Menu', 'tfshop' ),
    ) );
}
add_action( 'after_setup_theme', 'tfshop_setup' );

function tfshop_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'tfshop_content_width', 1200 );
}
add_action( 'after_setup_theme', 'tfshop_content_width', 0 );