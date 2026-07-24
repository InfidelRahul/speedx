<?php
/**
 * Authentication Module Core
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Auth;

/**
 * Class Auth
 *
 * Handles custom authentication, login URLs, and session management.
 */
class Auth {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_action('init', [$this, 'register_rewrite_rules']);
        add_filter('login_url', [$this, 'custom_login_url']);
        add_filter('register_url', [$this, 'custom_register_url']);
        add_action('wp_logout', [$this, 'redirect_after_logout']);
        add_action('template_redirect', [$this, 'handle_auth_requests']);
        
        // Security: Limit login attempts (simple transient based)
        add_filter('wp_authenticate_user', [$this, 'limit_login_attempts'], 10, 2);
    }

    /**
     * Register custom rewrite rules for login/register pages.
     */
    public function register_rewrite_rules(): void {
        add_rewrite_rule('^my-login/?$', 'index.php?speedx_auth=login', 'top');
        add_rewrite_rule('^my-register/?$', 'index.php?speedx_auth=register', 'top');
        add_rewrite_rule('^my-profile/?$', 'index.php?speedx_auth=profile', 'top');
        
        add_rewrite_tag('%speedx_auth%', '([^&]+)');
    }

    /**
     * Redirect standard WP login URL to custom one.
     *
     * @param string $login_url The default login URL.
     * @return string
     */
    public function custom_login_url($login_url): string {
        if (!is_admin()) {
            return home_url('/my-login/');
        }
        return $login_url;
    }

    /**
     * Redirect standard register URL to custom one.
     *
     * @param string $register_url The default register URL.
     * @return string
     */
    public function custom_register_url($register_url): string {
        return home_url('/my-register/');
    }

    /**
     * Redirect user after logout.
     */
    public function redirect_after_logout(): void {
        wp_redirect(home_url('/my-login/?loggedout=true'));
        exit;
    }

    /**
     * Handle template redirection for auth pages.
     */
    public function handle_auth_requests(): void {
        $action = get_query_var('speedx_auth');
        
        if (!$action) {
            return;
        }

        // Load custom templates or render forms directly
        if ($action === 'login') {
            // Logic to load login template
        } elseif ($action === 'register') {
            // Logic to load register template
        } elseif ($action === 'profile') {
            if (!is_user_logged_in()) {
                wp_redirect(home_url('/my-login/'));
                exit;
            }
            // Logic to load profile template
        }
    }

    /**
     * Simple login attempt limiter.
     *
     * @param \WP_User|\WP_Error $user The user object or error.
     * @param string             $password The password.
     * @return \WP_User|\WP_Error
     */
    public function limit_login_attempts($user, $password) {
        if (is_wp_error($user)) {
            return $user;
        }

        $transient_key = 'speedx_login_fail_' . sanitize_text_field($_POST['log'] ?? '');
        $attempts = get_transient($transient_key);

        if ($attempts >= 5) {
            return new \WP_Error('too_many_attempts', __('Too many failed login attempts. Please try again later.', 'speedx'));
        }

        return $user;
    }
}
