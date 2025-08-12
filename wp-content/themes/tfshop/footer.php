<?php
/**
 * Theme footer
 *
 * @package TFShop
 */
?>
    </div><!-- #content -->
    <footer id="colophon" class="site-footer">
        <div class="container footer-inner">
            <div class="site-info">
                <?php
                printf(
                    esc_html__( '© %1$s %2$s. All rights reserved.', 'tfshop' ),
                    esc_html( date( 'Y' ) ),
                    esc_html( get_bloginfo( 'name' ) )
                );
                ?>
            </div>
            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer',
                'menu_id'        => 'footer-menu',
                'container'      => false,
                'fallback_cb'    => '__return_empty_string',
            ) );
            ?>
        </div>
    </footer>
    <?php wp_footer(); ?>
</body>
</html>