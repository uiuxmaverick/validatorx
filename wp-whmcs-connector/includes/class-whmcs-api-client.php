<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * WHMCS API Client using Identifier/Secret authentication against includes/api.php
 */
class WWHMCS_Api_Client
{
    /** @var string */
    private $whmcsBaseUrl;

    /** @var string */
    private $apiIdentifier;

    /** @var string */
    private $apiSecret;

    /** @var int */
    private $timeoutSeconds;

    /** @var bool */
    private $verifySsl;

    public function __construct(array $options)
    {
        $this->whmcsBaseUrl = isset($options['whmcs_base_url']) ? rtrim((string) $options['whmcs_base_url'], '/') : '';
        $this->apiIdentifier = isset($options['api_identifier']) ? (string) $options['api_identifier'] : '';
        $this->apiSecret = isset($options['api_secret']) ? (string) $options['api_secret'] : '';
        $this->timeoutSeconds = isset($options['request_timeout_seconds']) ? (int) $options['request_timeout_seconds'] : 15;
        $this->verifySsl = array_key_exists('verify_ssl', $options) ? (bool) $options['verify_ssl'] : true;
    }

    /**
     * Returns whether the client appears configured with required credentials.
     */
    public function is_configured(): bool
    {
        if ($this->whmcsBaseUrl === '' || $this->apiIdentifier === '' || $this->apiSecret === '') {
            return false;
        }
        return true;
    }

    /**
     * Build the API endpoint URL.
     */
    private function build_endpoint_url(): string
    {
        if ($this->whmcsBaseUrl === '') {
            return '';
        }
        return $this->whmcsBaseUrl . '/includes/api.php';
    }

    /**
     * Perform a call to the WHMCS API.
     *
     * @param string $action Action name (e.g., 'GetProducts')
     * @param array $params Additional parameters for the action
     * @return array{success:bool,data:array|null,error:string|null,raw:array|null}
     */
    public function call(string $action, array $params = []): array
    {
        if (!$this->is_configured()) {
            return [
                'success' => false,
                'data' => null,
                'error' => __('WHMCS API not configured. Please set credentials in settings.', 'wp-whmcs-connector'),
                'raw' => null,
            ];
        }

        $endpointUrl = $this->build_endpoint_url();
        if ($endpointUrl === '') {
            return [
                'success' => false,
                'data' => null,
                'error' => __('Invalid WHMCS base URL.', 'wp-whmcs-connector'),
                'raw' => null,
            ];
        }

        $requestBody = array_merge(
            [
                'action' => $action,
                'identifier' => $this->apiIdentifier,
                'secret' => $this->apiSecret,
                'responsetype' => 'json',
            ],
            $params
        );

        $args = [
            'method' => 'POST',
            'timeout' => $this->timeoutSeconds,
            'headers' => [
                'Content-Type' => 'application/x-www-form-urlencoded; charset=utf-8',
            ],
            'body' => $requestBody,
        ];

        // Optionally disable SSL verification if explicitly configured.
        if (!$this->verifySsl) {
            $args['sslverify'] = false;
        }

        $response = wp_remote_post($endpointUrl, $args);

        if (is_wp_error($response)) {
            return [
                'success' => false,
                'data' => null,
                'error' => $response->get_error_message(),
                'raw' => null,
            ];
        }

        $code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);

        if ($code < 200 || $code >= 300) {
            return [
                'success' => false,
                'data' => null,
                'error' => sprintf(__('Unexpected HTTP status: %d', 'wp-whmcs-connector'), $code),
                'raw' => [
                    'code' => $code,
                    'body' => $body,
                ],
            ];
        }

        $decoded = json_decode($body, true);
        if (!is_array($decoded)) {
            return [
                'success' => false,
                'data' => null,
                'error' => __('Failed to decode JSON response from WHMCS.', 'wp-whmcs-connector'),
                'raw' => [
                    'code' => $code,
                    'body' => $body,
                ],
            ];
        }

        // WHMCS sets result => success|error in many responses
        if (isset($decoded['result']) && $decoded['result'] === 'error') {
            $errorMessage = isset($decoded['message']) ? (string) $decoded['message'] : __('Unknown WHMCS error', 'wp-whmcs-connector');
            return [
                'success' => false,
                'data' => $decoded,
                'error' => $errorMessage,
                'raw' => [
                    'code' => $code,
                    'body' => $body,
                ],
            ];
        }

        return [
            'success' => true,
            'data' => $decoded,
            'error' => null,
            'raw' => [
                'code' => $code,
                'body' => $body,
            ],
        ];
    }
}