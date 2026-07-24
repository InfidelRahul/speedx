<?php
/**
 * Register Form Handler
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Auth;

/**
 * Class RegisterForm
 *
 * Handles custom registration form rendering and processing.
 */
class RegisterForm {

    /**
     * Initialize the form handler.
     */
    public function init(): void {
        add_shortcode('speedx_register_form', [$this, 'render_form']);
        add_action('wp_ajax_speedx_process_register', [$this, 'process_register']);
        add_action('wp_ajax_nopriv_speedx_process_register', [$this, 'process_register']);
    }

    /**
     * Render the registration form.
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function render_form($atts = []): string {
        if (!get_option('users_can_register')) {
            return '<div class="speedx-error">' . __('User registration is currently disabled.', 'speedx') . '</div>';
        }

        if (is_user_logged_in()) {
            return '<div class="speedx-logged-in-message">' . __('You are already logged in.', 'speedx') . '</div>';
        }

        ob_start();
        ?>
        <form id="speedx-register-form" class="speedx-auth-form" method="post">
            <?php wp_nonce_field('speedx_register_action', 'speedx_register_nonce'); ?>
            
            <div class="form-group">
                <label for="speedx-reg-username"><?php esc_html_e('Username', 'speedx'); ?> <span class="required">*</span></label>
                <input type="text" id="speedx-reg-username" name="user_login" required autocomplete="username">
            </div>

            <div class="form-group">
                <label for="speedx-reg-email"><?php esc_html_e('Email Address', 'speedx'); ?> <span class="required">*</span></label>
                <input type="email" id="speedx-reg-email" name="user_email" required autocomplete="email">
            </div>

            <div class="form-group">
                <label for="speedx-reg-password"><?php esc_html_e('Password', 'speedx'); ?> <span class="required">*</span></label>
                <input type="password" id="speedx-reg-password" name="user_pass" required autocomplete="new-password">
                <div class="password-strength-meter"></div>
            </div>

            <div class="form-group">
                <label for="speedx-reg-password-confirm"><?php esc_html_e('Confirm Password', 'speedx'); ?> <span class="required">*</span></label>
                <input type="password" id="speedx-reg-password-confirm" name="user_pass_confirm" required autocomplete="new-password">
            </div>

            <div class="form-group form-checkbox">
                <input type="checkbox" id="speedx-reg-terms" name="terms" required>
                <label for="speedx-reg-terms"><?php printf(__('I agree to the %sTerms and Conditions%s', 'speedx'), '<a href="' . esc_url(get_privacy_policy_url()) . '">', '</a>'); ?></label>
            </div>
            
            <button type="submit" name="wp-submit" class="button-primary">
                <?php esc_html_e('Register', 'speedx'); ?>
            </button>

            <div class="form-footer">
                <a href="<?php echo wp_login_url(); ?>"><?php esc_html_e('Already have an account? Login', 'speedx'); ?></a>
            </div>

            <div class="form-messages"></div>
        </form>
        <?php
        return ob_get_clean();
    }

    /**
     * Process the registration AJAX request.
     */
    public function process_register(): void {
        check_ajax_referer('speedx_register_action', 'security');

        if (!get_option('users_can_register')) {
            wp_send_json_error(['message' => __('User registration is currently disabled.', 'speedx')]);
        }

        $username = sanitize_text_field($_POST['user_login'] ?? '');
        $email = sanitize_email($_POST['user_email'] ?? '');
        $password = $_POST['user_pass'] ?? '';
        $password_confirm = $_POST['user_pass_confirm'] ?? '';
        $terms = isset($_POST['terms']);

        // Validation
        if (empty($username) || empty($email) || empty($password)) {
            wp_send_json_error(['message' => __('All fields are required.', 'speedx')]);
        }

        if (!is_email($email)) {
            wp_send_json_error(['message' => __('Please enter a valid email address.', 'speedx')]);
        }

        if ($password !== $password_confirm) {
            wp_send_json_error(['message' => __('Passwords do not match.', 'speedx')]);
        }

        if (strlen($password) < 7) {
            wp_send_json_error(['message' => __('Password must be at least 7 characters long.', 'speedx')]);
        }

        if (!$terms) {
            wp_send_json_error(['message' => __('You must agree to the terms and conditions.', 'speedx')]);
        }

        // Check for existing user
        if (username_exists($username)) {
            wp_send_json_error(['message' => __('This username is already registered.', 'speedx')]);
        }

        if (email_exists($email)) {
            wp_send_json_error(['message' => __('This email is already registered.', 'speedx')]);
        }

        // Create user
        $user_id = wp_insert_user([
            'user_login' => $username,
            'user_email' => $email,
            'user_pass'  => $password,
            'role'       => get_option('default_role'),
        ]);

        if (is_wp_error($user_id)) {
            wp_send_json_error(['message' => $user_id->get_error_message()]);
        }

        // Send notification email
        wp_new_user_notification($user_id, null, 'both');

        wp_send_json_success([
            'message'  => __('Registration successful! Please check your email.', 'speedx'),
            'redirect' => wp_login_url(),
        ]);
    }
}
