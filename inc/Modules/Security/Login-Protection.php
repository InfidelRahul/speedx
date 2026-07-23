<?php
/**
 * Login Protection Module
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Security;

/**
 * Class Login_Protection
 *
 * Implements additional security measures for the WordPress login page.
 */
class Login_Protection {

    /**
     * Initialize the module.
     *
     * @since 1.0.0
     */
    public function init(): void {
        add_action('login_form', [$this, 'verify_login_nonce']);
        add_filter('login_errors', [$this, 'generic_error_message']);
        add_action('wp_login_failed', [$this, 'log_failed_attempt']);
        
        // Optional: Custom login URL logic can be added here
        // add_action('init', [$this, 'custom_login_url']);
    }

    /**
     * Verify nonce on login form submission.
     *
     * @since 1.0.0
     */
    public function verify_login_nonce(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['speedx_login_nonce_field']) || 
                !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['speedx_login_nonce_field'])), 'speedx_login_nonce')) {
                wp_die(__('Security check failed. Please try again.', 'speedx'));
            }
        }
    }

    /**
     * Replace generic login error messages to prevent user enumeration.
     *
     * @param string $error Existing error message.
     * @return string Generic error message.
     * @since 1.0.0
     */
    public function generic_error_message(string $error): string {
        return __('Invalid username or password. Please try again.', 'speedx');
    }

    /**
     * Log failed login attempts for monitoring.
     *
     * @param string $username The username that failed to log in.
     * @since 1.0.0
     */
    public function log_failed_attempt(string $username): void {
        // Basic rate limiting using transients
        $transient_key = 'speedx_failed_login_' . md5($username . $_SERVER['REMOTE_ADDR']);
        $attempts = get_transient($transient_key);

        if ($attempts === false) {
            set_transient($transient_key, 1, 300); // 5 minutes
        } else {
            $attempts++;
            set_transient($transient_key, $attempts, 300);

            // Lockout after 5 attempts
            if ($attempts >= 5) {
                // In a real scenario, you might block the IP or require CAPTCHA
                error_log(sprintf('SpeedX Security: Too many failed login attempts for user %s from IP %s', $username, $_SERVER['REMOTE_ADDR']));
            }
        }
    }
}
