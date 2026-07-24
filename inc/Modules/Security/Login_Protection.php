<?php
/**
 * SpeedX Theme - Login Protection Handler
 *
 * Enhances login security with rate limiting, custom URLs, and brute-force protection.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Security;

if (!defined('ABSPATH')) {
    exit;
}

class Login_Protection {

    /**
     * Transient key for login attempts.
     *
     * @var string
     */
    private $transient_prefix = 'speedx_login_attempts_';

    /**
     * Maximum login attempts before lockout.
     *
     * @var int
     */
    private $max_attempts = 5;

    /**
     * Lockout duration in seconds (default: 15 minutes).
     *
     * @var int
     */
    private $lockout_duration = 900;

    /**
     * Constructor.
     */
    public function __construct() {
        // Allow customization via filters
        $this->max_attempts = apply_filters('speedx_login_max_attempts', $this->max_attempts);
        $this->lockout_duration = apply_filters('speedx_login_lockout_duration', $this->lockout_duration);
        
        // Hook into authentication
        add_filter('authenticate', [$this, 'check_login_attempts'], 1, 3);
        add_action('wp_login_failed', [$this, 'log_failed_attempt']);
        
        // Custom login URL (optional, disabled by default)
        // add_filter('site_url', [$this, 'custom_login_url'], 10, 2);
        
        // Add honeypot field to login form
        add_action('login_form', [$this, 'add_honeypot_field']);
        add_filter('wp_authenticate_user', [$this, 'check_honeypot'], 1);
    }

    /**
     * Check if user is locked out due to too many failed attempts.
     *
     * @param WP_User|null $user     WP_User object or null.
     * @param string       $username Username.
     * @param string       $password Password.
     * @return WP_User|WP_Error
     */
    public function check_login_attempts($user, $username, $password) {
        // Only check on login attempt (when user is null but username exists)
        if (!$user && !empty($username)) {
            $ip = $this->get_client_ip();
            $transient_key = $this->transient_prefix . md5($ip . '_' . $username);
            
            $attempts = get_transient($transient_key);
            
            if ($attempts >= $this->max_attempts) {
                return new \WP_Error(
                    'too_many_attempts',
                    sprintf(
                        __('Too many failed login attempts. Please try again in %d minutes.', 'speedx'),
                        floor($this->lockout_duration / 60)
                    )
                );
            }
        }
        
        return $user;
    }

    /**
     * Log a failed login attempt.
     *
     * @param string $username Username that failed.
     */
    public function log_failed_attempt($username) {
        $ip = $this->get_client_ip();
        $transient_key = $this->transient_prefix . md5($ip . '_' . $username);
        
        $attempts = get_transient($transient_key);
        $attempts = $attempts ? $attempts + 1 : 1;
        
        set_transient($transient_key, $attempts, $this->lockout_duration);
        
        // Log to error log for monitoring (can be disabled)
        if (defined('SPEEDX_LOG_LOGIN_FAILURES') && SPEEDX_LOG_LOGIN_FAILURES) {
            error_log(
                sprintf(
                    '[SpeedX Security] Failed login attempt for user "%s" from IP %s (Attempt #%d)',
                    $username,
                    $ip,
                    $attempts
                )
            );
        }
    }

    /**
     * Add honeypot field to login form to catch bots.
     */
    public function add_honeypot_field() {
        echo '<p style="display:none;">';
        echo '<label for="speedx_hp_username">' . __('Username', 'speedx') . '</label>';
        echo '<input type="text" name="speedx_hp_username" id="speedx_hp_username" autocomplete="off" tabindex="-1" />';
        echo '</p>';
    }

    /**
     * Check if honeypot field was filled (indicates bot).
     *
     * @param WP_User $user User object.
     * @return WP_User|WP_Error
     */
    public function check_honeypot($user) {
        if (!empty($_POST['speedx_hp_username'])) {
            return new \WP_Error('honeypot_detected', __('Suspicious activity detected.', 'speedx'));
        }
        return $user;
    }

    /**
     * Get client IP address (handles proxies).
     *
     * @return string Client IP address.
     */
    private function get_client_ip() {
        $ip_keys = [
            'HTTP_CF_CONNECTING_IP', // Cloudflare
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR'
        ];
        
        foreach ($ip_keys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                // Handle comma-separated IPs
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                return sanitize_text_field($ip);
            }
        }
        
        return '0.0.0.0';
    }

    /**
     * Optional: Change login URL (requires additional rewrite rules).
     * This is a placeholder for advanced implementation.
     *
     * @param string $url   The complete site URL.
     * @param string $path  Path relative to the site URL.
     * @return string Modified URL.
     */
    public function custom_login_url($url, $path) {
        // Only modify if accessing wp-login.php
        if (strpos($path, 'wp-login.php') !== false || strpos($path, 'wp-admin') !== false) {
            $custom_slug = apply_filters('speedx_login_slug', 'secure-access');
            
            if (strpos($path, 'wp-login.php') !== false) {
                return home_url($custom_slug);
            }
        }
        
        return $url;
    }
}
