<?php
/**
 * Login Form Handler
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Auth;

/**
 * Class LoginForm
 *
 * Handles custom login form rendering and processing.
 */
class LoginForm {

    /**
     * Initialize the form handler.
     */
    public function init(): void {
        add_shortcode('speedx_login_form', [$this, 'render_form']);
        add_action('wp_ajax_speedx_process_login', [$this, 'process_login']);
        add_action('wp_ajax_nopriv_speedx_process_login', [$this, 'process_login']);
    }

    /**
     * Render the login form.
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function render_form($atts = []): string {
        $atts = shortcode_atts([
            'redirect' => home_url(),
            'logged_in_message' => __('You are already logged in.', 'speedx'),
        ], $atts);

        if (is_user_logged_in()) {
            return '<div class="speedx-logged-in-message">' . esc_html($atts['logged_in_message']) . '</div>';
        }

        ob_start();
        ?>
        <form id="speedx-login-form" class="speedx-auth-form" method="post">
            <?php wp_nonce_field('speedx_login_action', 'speedx_login_nonce'); ?>
            
            <div class="form-group">
                <label for="speedx-username"><?php esc_html_e('Username or Email', 'speedx'); ?></label>
                <input type="text" id="speedx-username" name="log" required autocomplete="username">
            </div>

            <div class="form-group">
                <label for="speedx-password"><?php esc_html_e('Password', 'speedx'); ?></label>
                <input type="password" id="speedx-password" name="pwd" required autocomplete="current-password">
            </div>

            <div class="form-group form-checkbox">
                <input type="checkbox" id="speedx-rememberme" name="rememberme" value="forever">
                <label for="speedx-rememberme"><?php esc_html_e('Remember Me', 'speedx'); ?></label>
            </div>

            <input type="hidden" name="redirect_to" value="<?php echo esc_url($atts['redirect']); ?>">
            
            <button type="submit" name="wp-submit" class="button-primary">
                <?php esc_html_e('Login', 'speedx'); ?>
            </button>

            <div class="form-footer">
                <a href="<?php echo wp_lostpassword_url(); ?>"><?php esc_html_e('Lost your password?', 'speedx'); ?></a>
                <?php if (get_option('users_can_register')) : ?>
                    | <a href="<?php echo wp_registration_url(); ?>"><?php esc_html_e('Register', 'speedx'); ?></a>
                <?php endif; ?>
            </div>

            <div class="form-messages"></div>
        </form>
        <?php
        return ob_get_clean();
    }

    /**
     * Process the login AJAX request.
     */
    public function process_login(): void {
        check_ajax_referer('speedx_login_action', 'security');

        $username = sanitize_text_field($_POST['log'] ?? '');
        $password = $_POST['pwd'] ?? '';
        $remember = isset($_POST['rememberme']);

        if (empty($username) || empty($password)) {
            wp_send_json_error(['message' => __('Please enter both username and password.', 'speedx')]);
        }

        $user = wp_signon([
            'user_login'    => $username,
            'user_password' => $password,
            'remember'      => $remember,
        ]);

        if (is_wp_error($user)) {
            wp_send_json_error(['message' => $user->get_error_message()]);
        }

        wp_send_json_success([
            'message'   => __('Login successful! Redirecting...', 'speedx'),
            'redirect'  => $_POST['redirect_to'] ?? home_url(),
        ]);
    }
}
