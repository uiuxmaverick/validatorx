<?php
/**
 * Template Name: Checkout (TFShop)
 *
 * @package TFShop
 */

get_header(); ?>
<main id="primary" class="site-main">
    <div class="container container--fullwidth">
        <div class="tfshop-checkout-page">
            <?php echo do_shortcode( '[tfshop_checkout]' ); ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>