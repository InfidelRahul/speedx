<?php
/**
 * Security Hardening Module
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Security;

/**
 * Class Security
 *
 * Implements security hardening measures for the theme.
 */
class Security {

    /**
     * Initialize the module.
     *
     * @since 1.0.0
     */
    public function init(): void {
        add_action('init', [$this, 'disable_xmlrpc']);
        add_action('send_headers', [$this, 'add_security_headers']);
        add_action('login_enqueue_scripts', [$this, 'protect_login']);
        add_filter('wp_headers', [$this, 'custom_headers']);
        add_filter('document_title_separator', [$this, 'hide_wp_version']);
        
        // Initialize sub-modules
        if (class_exists('SpeedX\\Modules\\Security\\Content_Security_Policy')) {
            new Content_Security_Policy();
        }
        if (class_exists('SpeedX\\Modules\\Security\\Login_Protection')) {
            new Login_Protection();
        }
    }

    /**
     * Disable XML-RPC to prevent DDoS and brute-force attacks.
     *
     * @since 1.0.0
     */
    public function disable_xmlrpc(): void {
        add_filter('xmlrpc_enabled', '__return_false');
        remove_action('wp_head', 'pingback_header');
    }

    /**
     * Add security headers to prevent XSS, clickjacking, etc.
     *
     * @since 1.0.0
     */
    public function add_security_headers(): void {
        if (!is_admin()) {
            header('X-Frame-Options: SAMEORIGIN');
            header('X-XSS-Protection: 1; mode=block');
            header('X-Content-Type-Options: nosniff');
            header('Referrer-Policy: strict-origin-when-cross-origin');
        }
    }

    /**
     * Add custom headers via WordPress filter.
     *
     * @param array $headers Existing headers.
     * @return array Modified headers.
     * @since 1.0.0
     */
    public function custom_headers(array $headers): array {
        $headers['X-Frame-Options'] = 'SAMEORIGIN';
        $headers['X-XSS-Protection'] = '1; mode=block';
        $headers['X-Content-Type-Options'] = 'nosniff';
        return $headers;
    }

    /**
     * Protect login page with additional measures.
     *
     * @since 1.0.0
     */
    public function protect_login(): void {
        // Add nonce to login form
        wp_nonce_field('speedx_login_nonce', 'speedx_login_nonce_field');
    }

    /**
     * Hide WordPress version from head and RSS feeds.
     *
     * @param string $sep Title separator.
     * @return string Modified separator (no change, just hooks in).
     * @since 1.0.0
     */
    public function hide_wp_version(string $sep): string {
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'rsd_link');
        return $sep;
    }
}
