<?php
/**
 * Template Name: Auth (Login/Register) (TFShop)
 *
 * @package TFShop
 */

get_header(); ?>
<main id="primary" class="site-main">
    <div class="container container--fullwidth">
        <div class="tfshop-auth-page">
            <?php echo do_shortcode( '[tfshop_auth]' ); ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>