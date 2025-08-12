<?php
/**
 * Main index template
 *
 * @package TFShop
 */

get_header(); ?>
<main id="primary" class="site-main container">
    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php if ( is_singular() ) {
                        the_title( '<h1 class="entry-title">', '</h1>' );
                    } else {
                        the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' );
                    } ?>
                </header>
                <div class="entry-content">
                    <?php is_singular() ? the_content() : the_excerpt(); ?>
                </div>
            </article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p><?php esc_html_e( 'No posts found.', 'tfshop' ); ?></p>
    <?php endif; ?>
</main>
<?php get_footer(); ?>