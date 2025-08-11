<?php
if (!defined('ABSPATH')) {
    exit;
}

class WWHMCS_Admin
{
    /** @var WWHMCS_Api_Client */
    private $apiClient;

    public function __construct(WWHMCS_Api_Client $apiClient)
    {
        $this->apiClient = $apiClient;
        add_action('admin_menu', [$this, 'register_settings_page']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('wp_ajax_wwhmcs_test_connection', [$this, 'ajax_test_connection']);
    }

    public function register_settings_page(): void
    {
        add_options_page(
            __('WHMCS Connector', 'wp-whmcs-connector'),
            __('WHMCS Connector', 'wp-whmcs-connector'),
            'manage_options',
            'wwhmcs-settings',
            [$this, 'render_settings_page']
        );
    }

    public function register_settings(): void
    {
        register_setting('wwhmcs_settings_group', 'wwhmcs_options', [
            'type' => 'array',
            'sanitize_callback' => [$this, 'sanitize_options'],
            'default' => [
                'whmcs_base_url' => '',
                'api_identifier' => '',
                'api_secret' => '',
                'verify_ssl' => true,
                'request_timeout_seconds' => 15,
            ],
        ]);

        add_settings_section(
            'wwhmcs_main_section',
            __('API Settings', 'wp-whmcs-connector'),
            function () {
                echo '<p>' . esc_html__('Enter your WHMCS API details. Ensure the API role has required permissions.', 'wp-whmcs-connector') . '</p>';
            },
            'wwhmcs-settings'
        );

        add_settings_field(
            'whmcs_base_url',
            __('WHMCS Base URL', 'wp-whmcs-connector'),
            [$this, 'field_text_callback'],
            'wwhmcs-settings',
            'wwhmcs_main_section',
            [
                'label_for' => 'whmcs_base_url',
                'option_key' => 'whmcs_base_url',
                'placeholder' => 'https://billing.example.com',
            ]
        );

        add_settings_field(
            'api_identifier',
            __('API Identifier', 'wp-whmcs-connector'),
            [$this, 'field_text_callback'],
            'wwhmcs-settings',
            'wwhmcs_main_section',
            [
                'label_for' => 'api_identifier',
                'option_key' => 'api_identifier',
                'placeholder' => '',
            ]
        );

        add_settings_field(
            'api_secret',
            __('API Secret', 'wp-whmcs-connector'),
            [$this, 'field_password_callback'],
            'wwhmcs-settings',
            'wwhmcs_main_section',
            [
                'label_for' => 'api_secret',
                'option_key' => 'api_secret',
                'placeholder' => '',
            ]
        );

        add_settings_field(
            'verify_ssl',
            __('Verify SSL', 'wp-whmcs-connector'),
            [$this, 'field_checkbox_callback'],
            'wwhmcs-settings',
            'wwhmcs_main_section',
            [
                'label_for' => 'verify_ssl',
                'option_key' => 'verify_ssl',
                'help' => __('Disable only for debugging self-signed certs. Not recommended.', 'wp-whmcs-connector'),
            ]
        );

        add_settings_field(
            'request_timeout_seconds',
            __('Request Timeout (seconds)', 'wp-whmcs-connector'),
            [$this, 'field_number_callback'],
            'wwhmcs-settings',
            'wwhmcs_main_section',
            [
                'label_for' => 'request_timeout_seconds',
                'option_key' => 'request_timeout_seconds',
                'min' => 5,
                'max' => 60,
            ]
        );
    }

    public function sanitize_options($options)
    {
        $sanitized = [];
        $sanitized['whmcs_base_url'] = isset($options['whmcs_base_url']) ? esc_url_raw(trim($options['whmcs_base_url'])) : '';
        $sanitized['api_identifier'] = isset($options['api_identifier']) ? sanitize_text_field($options['api_identifier']) : '';
        $sanitized['api_secret'] = isset($options['api_secret']) ? sanitize_text_field($options['api_secret']) : '';
        $sanitized['verify_ssl'] = isset($options['verify_ssl']) ? (bool) $options['verify_ssl'] : false;
        $timeout = isset($options['request_timeout_seconds']) ? (int) $options['request_timeout_seconds'] : 15;
        $sanitized['request_timeout_seconds'] = max(5, min(60, $timeout));
        return $sanitized;
    }

    public function field_text_callback(array $args): void
    {
        $options = get_option('wwhmcs_options');
        $key = $args['option_key'];
        $value = isset($options[$key]) ? (string) $options[$key] : '';
        printf(
            '<input type="text" id="%1$s" name="wwhmcs_options[%1$s]" value="%2$s" class="regular-text" placeholder="%3$s"/>',
            esc_attr($args['label_for']),
            esc_attr($value),
            isset($args['placeholder']) ? esc_attr($args['placeholder']) : ''
        );
    }

    public function field_password_callback(array $args): void
    {
        $options = get_option('wwhmcs_options');
        $key = $args['option_key'];
        $value = isset($options[$key]) ? (string) $options[$key] : '';
        printf(
            '<input type="password" id="%1$s" name="wwhmcs_options[%1$s]" value="%2$s" class="regular-text" autocomplete="new-password"/>',
            esc_attr($args['label_for']),
            esc_attr($value)
        );
    }

    public function field_checkbox_callback(array $args): void
    {
        $options = get_option('wwhmcs_options');
        $key = $args['option_key'];
        $checked = isset($options[$key]) ? (bool) $options[$key] : false;
        printf(
            '<label><input type="checkbox" id="%1$s" name="wwhmcs_options[%1$s]" value="1" %2$s/> %3$s</label>',
            esc_attr($args['label_for']),
            checked(true, $checked, false),
            isset($args['help']) ? esc_html($args['help']) : ''
        );
    }

    public function field_number_callback(array $args): void
    {
        $options = get_option('wwhmcs_options');
        $key = $args['option_key'];
        $value = isset($options[$key]) ? (int) $options[$key] : 15;
        $min = isset($args['min']) ? (int) $args['min'] : 5;
        $max = isset($args['max']) ? (int) $args['max'] : 60;
        printf(
            '<input type="number" id="%1$s" name="wwhmcs_options[%1$s]" value="%2$d" min="%3$d" max="%4$d"/>',
            esc_attr($args['label_for']),
            (int) $value,
            (int) $min,
            (int) $max
        );
    }

    public function render_settings_page(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'wp-whmcs-connector'));
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('WHMCS Connector', 'wp-whmcs-connector'); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('wwhmcs_settings_group');
                do_settings_sections('wwhmcs-settings');
                submit_button();
                ?>
            </form>
            <hr/>
            <h2><?php echo esc_html__('Connection Test', 'wp-whmcs-connector'); ?></h2>
            <p><?php echo esc_html__('Click the button below to verify your configuration by calling WHMCS.', 'wp-whmcs-connector'); ?></p>
            <button class="button button-secondary" id="wwhmcs-test-connection" data-nonce="<?php echo esc_attr(wp_create_nonce('wwhmcs_test_connection')); ?>"><?php echo esc_html__('Test Connection', 'wp-whmcs-connector'); ?></button>
            <pre id="wwhmcs-test-output" style="margin-top:12px; background:#fff; padding:12px; border:1px solid #ccd0d4; max-height:300px; overflow:auto;"></pre>
        </div>
        <script>
        (function(){
            const btn = document.getElementById('wwhmcs-test-connection');
            const out = document.getElementById('wwhmcs-test-output');
            if(!btn || !out) return;
            btn.addEventListener('click', function(){
                out.textContent = 'Running test...';
                const nonce = btn.getAttribute('data-nonce');
                const params = new URLSearchParams();
                params.set('action', 'wwhmcs_test_connection');
                params.set('_wpnonce', nonce);
                fetch(ajaxurl, { method: 'POST', headers: {'Content-Type': 'application/x-www-form-urlencoded'}, body: params.toString() })
                    .then(r => r.json())
                    .then(j => { out.textContent = JSON.stringify(j, null, 2); })
                    .catch(err => { out.textContent = 'Error: ' + err; });
            });
        })();
        </script>
        <?php
    }

    public function ajax_test_connection(): void
    {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('Unauthorized', 'wp-whmcs-connector')], 403);
        }
        check_ajax_referer('wwhmcs_test_connection');

        $result = $this->apiClient->call('GetProducts', [ 'limitnum' => 1 ]);
        if ($result['success']) {
            wp_send_json_success(['message' => __('Connection successful', 'wp-whmcs-connector'), 'data' => $result['data']]);
        } else {
            wp_send_json_error(['message' => $result['error'], 'raw' => $result['raw']]);
        }
    }
}