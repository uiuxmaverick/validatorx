<?php
/**
 * Template Name: Full Width (Elementor)
 *
 * @package TFShop
 */

get_header(); ?>
<main id="primary" class="site-main">
    <div class="container container--fullwidth">
        <?php while ( have_posts() ) : the_post(); ?>
            <?php the_content(); ?>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>