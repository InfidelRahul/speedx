<?php
/**
 * SpeedX Theme - Content Security Policy (CSP) Handler
 *
 * Manages CSP headers to prevent XSS attacks by controlling resource loading.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Security;

if (!defined('ABSPATH')) {
    exit;
}

class Content_Security_Policy {

    /**
     * Default policy directives.
     *
     * @var array
     */
    private $policies = [];

    /**
     * Constructor.
     */
    public function __construct() {
        $this->init_default_policies();
        
        // Hook into WordPress header output
        add_action('send_headers', [$this, 'send_csp_header']);
        
        // Allow filtering of policies
        add_filter('speedx_csp_policies', [$this, 'apply_custom_policies']);
    }

    /**
     * Initialize default secure policies.
     */
    private function init_default_policies() {
        $site_url = home_url();
        $domain   = parse_url($site_url, PHP_URL_HOST);
        
        $this->policies = [
            'default-src' => "'self' https://{$domain} data: blob:",
            'script-src'  => "'self' https://{$domain} 'unsafe-inline' 'unsafe-eval' https://www.google-analytics.com",
            'style-src'   => "'self' https://{$domain} 'unsafe-inline' https://fonts.googleapis.com",
            'img-src'     => "'self' https://{$domain} data: blob: https://*.gravatar.com https://*.wp.com",
            'font-src'    => "'self' https://{$domain} https://fonts.gstatic.com",
            'connect-src' => "'self' https://{$domain} https://www.google-analytics.com",
            'frame-src'   => "'self' https://www.youtube.com https://player.vimeo.com",
            'object-src'  => "'none'",
            'upgrade-insecure-requests' => '',
        ];
    }

    /**
     * Apply custom policies via filter.
     *
     * @param array $policies Current policies.
     * @return array Modified policies.
     */
    public function apply_custom_policies($policies) {
        return apply_filters('speedx_security_csp_policies', $policies);
    }

    /**
     * Add or update a specific policy directive.
     *
     * @param string $directive The directive name (e.g., 'script-src').
     * @param string $value     The value to set.
     */
    public function add_policy($directive, $value) {
        $this->policies[$directive] = $value;
    }

    /**
     * Remove a specific policy directive.
     *
     * @param string $directive The directive name.
     */
    public function remove_policy($directive) {
        unset($this->policies[$directive]);
    }

    /**
     * Construct the CSP header string.
     *
     * @return string The full CSP header value.
     */
    private function build_header_value() {
        $parts = [];
        
        foreach ($this->policies as $directive => $value) {
            if (empty($value) && $directive !== 'upgrade-insecure-requests') {
                continue;
            }
            
            if ($directive === 'upgrade-insecure-requests') {
                $parts[] = 'upgrade-insecure-requests';
            } else {
                $parts[] = "{$directive} {$value};";
            }
        }
        
        return implode(' ', $parts);
    }

    /**
     * Send the Content-Security-Policy header.
     *
     * Note: This may not work on all servers if headers are already sent 
     * by the time this hook runs. For server-level enforcement, configure 
     * .htaccess or nginx.conf directly.
     */
    public function send_csp_header() {
        if (!headers_sent()) {
            $csp_value = $this->build_header_value();
            
            if (!empty($csp_value)) {
                // Send header with low priority to allow overrides
                header("Content-Security-Policy: {$csp_value}", false);
                
                // Also send Report-Only header for testing if defined
                if (defined('SPEEDX_CSP_REPORT_ONLY') && SPEEDX_CSP_REPORT_ONLY) {
                    header("Content-Security-Policy-Report-Only: {$csp_value}", false);
                }
            }
        }
    }
}
