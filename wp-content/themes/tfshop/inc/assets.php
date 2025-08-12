<?php
/**
 * Theme assets enqueue
 *
 * @package TFShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function tfshop_enqueue_assets() {
    // Base stylesheet required by WordPress
    wp_enqueue_style( 'tfshop-style', get_stylesheet_uri(), array(), TFSHOP_VERSION );

    // Main theme stylesheet
    wp_enqueue_style( 'tfshop-main', TFSHOP_THEME_URI . '/assets/css/main.css', array( 'tfshop-style' ), TFSHOP_VERSION );

    // Theme scripts
    wp_enqueue_script( 'tfshop-main', TFSHOP_THEME_URI . '/assets/js/main.js', array( 'jquery' ), TFSHOP_VERSION, true );

    // Dashicons for front-end (cart icon)
    wp_enqueue_style( 'dashicons' );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }

    wp_localize_script( 'tfshop-main', 'tfshop', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'tfshop_nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'tfshop_enqueue_assets' );

function tfshop_enqueue_editor_assets() {
    add_editor_style( 'assets/css/main.css' );
}
add_action( 'admin_init', 'tfshop_enqueue_editor_assets' );