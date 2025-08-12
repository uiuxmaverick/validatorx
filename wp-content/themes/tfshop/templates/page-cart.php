<?php
/**
 * Template Name: Cart (TFShop)
 *
 * @package TFShop
 */

get_header(); ?>
<main id="primary" class="site-main">
    <div class="container container--fullwidth">
        <div class="tfshop-cart-page">
            <?php echo do_shortcode( '[tfshop_cart]' ); ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>