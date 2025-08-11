# WHMCS Connector (WordPress Plugin)

Connect your WordPress site to WHMCS using the classic API (identifier/secret with `includes/api.php`).

## Features

- Admin settings page to store WHMCS base URL, API Identifier and Secret
- Test Connection button to verify configuration
- Shortcode `[whmcs_products]` to display products
  - Optional attributes: `category_id`, `hide_description="true|false"`

## Requirements

- WordPress 5.6+
- PHP 7.4+
- WHMCS with API credentials (Setup > Staff Management > API Credentials)

## Installation

1. Copy the `wp-whmcs-connector` folder into your `wp-content/plugins/` directory.
2. In WordPress Admin, go to Plugins and Activate "WHMCS Connector".
3. Visit Settings > WHMCS Connector and enter:
   - WHMCS Base URL, e.g. `https://billing.example.com`
   - API Identifier & API Secret
   - Save changes
4. Click "Test Connection" to verify.

## Usage

- Display all products: `[whmcs_products]`
- Display products in a category: `[whmcs_products category_id="2"]`
- Hide description: `[whmcs_products hide_description="true"]`

## Security Notes

- Credentials are stored in WordPress options. Ensure only trusted admins have access.
- Keep SSL verification enabled unless you are troubleshooting in a trusted environment.

## Roadmap Ideas

- Client login/register forms and SSO to WHMCS
- Order placement and cart integration
- REST endpoints for headless use
- Caching layer for API results

## Uninstall

Removing the plugin from the Plugins screen will delete its options.