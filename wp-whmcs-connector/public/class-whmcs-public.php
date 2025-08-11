<?php
if (!defined('ABSPATH')) {
    exit;
}

class WWHMCS_Public
{
    /** @var WWHMCS_Api_Client */
    private $apiClient;

    public function __construct(WWHMCS_Api_Client $apiClient)
    {
        $this->apiClient = $apiClient;
        add_shortcode('whmcs_products', [$this, 'shortcode_products']);
    }

    /**
     * Shortcode: [whmcs_products category_id=""]
     *
     * Displays a simple list of WHMCS products.
     */
    public function shortcode_products($atts): string
    {
        $attributes = shortcode_atts([
            'category_id' => '',
            'hide_description' => 'false',
        ], $atts, 'whmcs_products');

        if (!$this->apiClient->is_configured()) {
            return '<div class="wwhmcs-error">' . esc_html__('WHMCS Connector is not configured. Ask an administrator to set it up.', 'wp-whmcs-connector') . '</div>';
        }

        $params = [];
        if ($attributes['category_id'] !== '') {
            $params['gid'] = (int) $attributes['category_id'];
        }

        $response = $this->apiClient->call('GetProducts', $params);
        if (!$response['success']) {
            return '<div class="wwhmcs-error">' . esc_html(sprintf(__('Failed to fetch products: %s', 'wp-whmcs-connector'), (string) $response['error'])) . '</div>';
        }

        $data = isset($response['data']) ? $response['data'] : [];
        if (!isset($data['products']['product']) || !is_array($data['products']['product']) || count($data['products']['product']) === 0) {
            return '<div class="wwhmcs-info">' . esc_html__('No products found.', 'wp-whmcs-connector') . '</div>';
        }

        $hideDescription = strtolower((string) $attributes['hide_description']) === 'true';
        $html = '<div class="wwhmcs-products">';
        $html .= '<ul class="wwhmcs-product-list">';

        foreach ($data['products']['product'] as $product) {
            $name = isset($product['name']) ? (string) $product['name'] : __('Unnamed Product', 'wp-whmcs-connector');
            $description = isset($product['description']) ? (string) $product['description'] : '';
            $paytype = isset($product['paytype']) ? (string) $product['paytype'] : '';
            $pricing = isset($product['pricing']) ? $product['pricing'] : [];

            $priceSummary = $this->format_price_summary($paytype, $pricing);

            $html .= '<li class="wwhmcs-product">';
            $html .= '<strong class="wwhmcs-product-name">' . esc_html($name) . '</strong>';
            if (!$hideDescription && $description !== '') {
                $html .= '<div class="wwhmcs-product-description">' . wp_kses_post(wpautop($description)) . '</div>';
            }
            if ($priceSummary !== '') {
                $html .= '<div class="wwhmcs-product-price">' . esc_html($priceSummary) . '</div>';
            }
            $html .= '</li>';
        }

        $html .= '</ul>';
        $html .= '</div>';

        return $html;
    }

    private function format_price_summary(string $paytype, $pricing): string
    {
        if (!is_array($pricing)) {
            return '';
        }

        if ($paytype === 'onetime' && isset($pricing['USD']['msetupfee'])) {
            // Onetime price can be in 'USD' or other currency code; we will try to pick any available currency
            foreach ($pricing as $currencyCode => $values) {
                if (isset($values['msetupfee'])) {
                    $amount = $values['msetupfee'];
                    return sprintf(__('One Time: %s %s', 'wp-whmcs-connector'), $currencyCode, $amount);
                }
            }
        }

        if ($paytype === 'free') {
            return __('Free', 'wp-whmcs-connector');
        }

        // For recurring pricing find the lowest non -1 value across periods
        $periods = ['monthly', 'quarterly', 'semiannually', 'annually', 'biennially', 'triennially'];
        $best = null;
        $bestLabel = '';

        foreach ($pricing as $currencyCode => $values) {
            if (!is_array($values)) {
                continue;
            }
            foreach ($periods as $period) {
                if (isset($values[$period]) && $values[$period] !== '-1.00' && $values[$period] !== '-1') {
                    $amount = (float) $values[$period];
                    if ($best === null || $amount < $best) {
                        $best = $amount;
                        $bestLabel = sprintf('%s %s/%s', $currencyCode, $values[$period], $this->humanize_period($period));
                    }
                }
            }
        }

        return $best !== null ? $bestLabel : '';
    }

    private function humanize_period(string $period): string
    {
        switch ($period) {
            case 'monthly': return __('mo', 'wp-whmcs-connector');
            case 'quarterly': return __('quarter', 'wp-whmcs-connector');
            case 'semiannually': return __('6 mo', 'wp-whmcs-connector');
            case 'annually': return __('yr', 'wp-whmcs-connector');
            case 'biennially': return __('2 yr', 'wp-whmcs-connector');
            case 'triennially': return __('3 yr', 'wp-whmcs-connector');
            default: return $period;
        }
    }
}