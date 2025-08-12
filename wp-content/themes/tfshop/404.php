<?php
/**
 * 404 template
 *
 * @package TFShop
 */

get_header(); ?>
<main id="primary" class="site-main container">
    <section class="error-404 not-found">
        <header class="page-header">
            <h1 class="page-title"><?php esc_html_e( 'Page not found', 'tfshop' ); ?></h1>
        </header>
        <div class="page-content">
            <p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'tfshop' ); ?></p>
            <?php get_search_form(); ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>