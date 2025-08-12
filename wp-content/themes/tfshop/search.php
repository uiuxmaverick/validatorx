<?php
/**
 * Search results template
 *
 * @package TFShop
 */

get_header(); ?>
<main id="primary" class="site-main container">
    <header class="page-header">
        <h1 class="page-title"><?php printf( esc_html__( 'Search results for: %s', 'tfshop' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1>
    </header>

    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
                </header>
                <div class="entry-summary"><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p><?php esc_html_e( 'No results found.', 'tfshop' ); ?></p>
    <?php endif; ?>
</main>
<?php get_footer(); ?>