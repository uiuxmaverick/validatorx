<?php
/**
 * Template Name: My Account (TFShop)
 *
 * @package TFShop
 */

get_header(); ?>
<main id="primary" class="site-main">
    <div class="container container--fullwidth">
        <div class="tfshop-account-page">
            <?php echo do_shortcode( '[tfshop_account]' ); ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>