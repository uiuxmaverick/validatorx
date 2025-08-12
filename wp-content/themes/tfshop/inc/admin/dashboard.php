<?php
/**
 * Theme Dashboard (Admin)
 *
 * @package TFShop
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Ensure is_plugin_active is available
if ( ! function_exists( 'is_plugin_active' ) ) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

function tfshop_register_admin_menu() {
    add_menu_page(
        __( 'TFShop Dashboard', 'tfshop' ),
        __( 'TFShop', 'tfshop' ),
        'manage_options',
        'tfshop-dashboard',
        'tfshop_render_dashboard',
        'dashicons-store',
        3
    );
}
add_action( 'admin_menu', 'tfshop_register_admin_menu' );

function tfshop_plugin_action_link( $slug ) {
    // Attempt to detect current state and build an appropriate link
    $plugin_main_file = $slug . '/' . $slug . '.php';
    $is_installed = file_exists( WP_PLUGIN_DIR . '/' . $plugin_main_file ) || file_exists( WP_PLUGIN_DIR . '/' . $slug . '.php' );

    if ( $is_installed ) {
        $is_active = is_plugin_active( $plugin_main_file ) || is_plugin_active( $slug . '.php' );
        if ( $is_active ) {
            return '<span class="button button-disabled">' . esc_html__( 'Active', 'tfshop' ) . '</span>';
        }
        $activate_url = wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . $plugin_main_file ), 'activate-plugin_' . $plugin_main_file );
        return '<a class="button button-primary" href="' . esc_url( $activate_url ) . '">' . esc_html__( 'Activate', 'tfshop' ) . '</a>';
    }

    $install_url = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=' . $slug ), 'install-plugin_' . $slug );
    return '<a class="button" href="' . esc_url( $install_url ) . '">' . esc_html__( 'Install', 'tfshop' ) . '</a>';
}

function tfshop_render_dashboard() {
    $php_version = phpversion();
    $wp_version  = get_bloginfo( 'version' );
    $theme       = wp_get_theme();
    $plugins     = array(
        array( 'name' => 'Elementor',   'slug' => 'elementor' ),
        array( 'name' => 'WooCommerce', 'slug' => 'woocommerce' ),
    );
    ?>
    <div class="wrap tfshop-dashboard">
        <h1><?php echo esc_html( $theme->get( 'Name' ) . ' ' . $theme->get( 'Version' ) ); ?></h1>
        <p><?php esc_html_e( 'Welcome! This dashboard helps you set up recommended plugins and check system status.', 'tfshop' ); ?></p>

        <h2><?php esc_html_e( 'Recommended Plugins', 'tfshop' ); ?></h2>
        <table class="widefat striped">
            <thead>
                <tr>
                    <th><?php esc_html_e( 'Plugin', 'tfshop' ); ?></th>
                    <th><?php esc_html_e( 'Action', 'tfshop' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $plugins as $plugin ) : ?>
                    <tr>
                        <td><?php echo esc_html( $plugin['name'] ); ?></td>
                        <td><?php echo tfshop_plugin_action_link( $plugin['slug'] ); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2><?php esc_html_e( 'System Status', 'tfshop' ); ?></h2>
        <ul>
            <li><?php printf( esc_html__( 'WordPress Version: %s', 'tfshop' ), esc_html( $wp_version ) ); ?></li>
            <li><?php printf( esc_html__( 'PHP Version: %s', 'tfshop' ), esc_html( $php_version ) ); ?></li>
        </ul>

        <h2><?php esc_html_e( 'Helpful Links', 'tfshop' ); ?></h2>
        <p>
            <a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Customize Theme', 'tfshop' ); ?></a>
            <a class="button" href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Manage Menus', 'tfshop' ); ?></a>
            <a class="button" href="<?php echo esc_url( admin_url( 'widgets.php' ) ); ?>"><?php esc_html_e( 'Manage Widgets', 'tfshop' ); ?></a>
        </p>
    </div>
    <?php
}