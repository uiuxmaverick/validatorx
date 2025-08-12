<?php
/**
 * Theme header
 *
 * @package TFShop
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'tfshop' ); ?></a>
<header id="masthead" class="site-header">
    <div class="container header-inner">
        <div class="site-branding">
            <?php
            if ( has_custom_logo() ) {
                the_custom_logo();
            } else {
                if ( is_front_page() && is_home() ) {
                    echo '<h1 class="site-title"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a></h1>';
                } else {
                    echo '<p class="site-title"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a></p>';
                }
                $description = get_bloginfo( 'description', 'display' );
                if ( $description ) {
                    echo '<p class="site-description">' . esc_html( $description ) . '</p>';
                }
            }
            ?>
        </div>
        <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'tfshop' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'container'      => false,
                'fallback_cb'    => '__return_empty_string',
            ) );
            ?>
        </nav>
        <div class="header-actions">
            <a class="cart-link" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#' ); ?>">
                <span class="dashicons dashicons-cart"></span>
                <span class="tfshop-cart-count"><?php echo function_exists( 'WC' ) && WC()->cart ? esc_html( WC()->cart->get_cart_contents_count() ) : '0'; ?></span>
            </a>
        </div>
    </div>
</header>
<div id="content" class="site-content">