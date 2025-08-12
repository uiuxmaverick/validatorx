# TFShop Theme

A clean, performant WordPress theme fully compatible with Elementor and WooCommerce. Includes custom cart/checkout/account templates via shortcodes, theme dashboard, and ThemeForest-ready structure.

## Requirements
- WordPress 6.0+
- PHP 7.4+
- Recommended Plugins: Elementor, WooCommerce

## Installation
1. Copy the `tfshop` folder to `wp-content/themes/`.
2. Activate the theme in Appearance → Themes.
3. Install and activate recommended plugins from TFShop → Dashboard.

## WooCommerce Pages
- Cart: create a page using the "Cart (TFShop)" template or add shortcode `[tfshop_cart]`.
- Checkout: create a page using the "Checkout (TFShop)" template or add shortcode `[tfshop_checkout]`.
- My Account: create a page using the "My Account (TFShop)" template or add shortcode `[tfshop_account]`.
- Login/Register: optional page using the "Auth (Login/Register) (TFShop)" template or shortcode `[tfshop_auth]`.

Then set WooCommerce → Settings → Advanced to these pages.

## Elementor
- Use the "Full Width (Elementor)" or "Canvas (No Header/Footer)" templates for landing pages.
- Header/Footer/Archive templates can be built via Elementor Theme Builder.

## Development
- Main styles: `assets/css/main.css`
- Scripts: `assets/js/main.js`
- Hooks/Setup: `inc/*`

## ThemeForest notes
- Escaping functions used for output, text domain `tfshop` for strings.
- Organized modules in `inc/`, WooCommerce compatibility in `inc/woocommerce.php`.
- Ready for translation via `load_theme_textdomain()`.

## License
GPL-2.0-or-later.