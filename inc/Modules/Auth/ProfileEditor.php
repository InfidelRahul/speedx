<?php
/**
 * Profile Editor Handler
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Auth;

/**
 * Class ProfileEditor
 *
 * Handles frontend profile editing for users.
 */
class ProfileEditor {

    /**
     * Initialize the profile editor.
     */
    public function init(): void {
        add_shortcode('speedx_profile_editor', [$this, 'render_editor']);
        add_action('wp_ajax_speedx_update_profile', [$this, 'update_profile']);
        add_action('wp_ajax_speedx_change_password', [$this, 'change_password']);
    }

    /**
     * Render the profile editor form.
     *
     * @return string
     */
    public function render_editor(): string {
        if (!is_user_logged_in()) {
            return '<div class="speedx-error">' . __('You must be logged in to edit your profile.', 'speedx') . '</div>';
        }

        $user = wp_get_current_user();
        
        ob_start();
        ?>
        <form id="speedx-profile-form" class="speedx-auth-form" method="post">
            <?php wp_nonce_field('speedx_profile_action', 'speedx_profile_nonce'); ?>
            
            <div class="profile-header">
                <div class="avatar-section">
                    <?php echo get_avatar($user->ID, 96); ?>
                    <p class="avatar-edit-link"><a href="<?php echo admin_url('profile.php'); ?>"><?php esc_html_e('Change Avatar (in Admin)', 'speedx'); ?></a></p>
                </div>
                <h3><?php echo esc_html($user->display_name); ?></h3>
            </div>

            <div class="form-group">
                <label for="speedx-first-name"><?php esc_html_e('First Name', 'speedx'); ?></label>
                <input type="text" id="speedx-first-name" name="first_name" value="<?php echo esc_attr($user->first_name); ?>">
            </div>

            <div class="form-group">
                <label for="speedx-last-name"><?php esc_html_e('Last Name', 'speedx'); ?></label>
                <input type="text" id="speedx-last-name" name="last_name" value="<?php echo esc_attr($user->last_name); ?>">
            </div>

            <div class="form-group">
                <label for="speedx-display-name"><?php esc_html_e('Display Name', 'speedx'); ?></label>
                <select id="speedx-display-name" name="display_name">
                    <option value="<?php echo esc_attr($user->user_login); ?>" <?php selected($user->display_name, $user->user_login); ?>><?php echo esc_html($user->user_login); ?></option>
                    <?php if ($user->first_name && $user->last_name) : ?>
                        <option value="<?php echo esc_attr($user->first_name . ' ' . $user->last_name); ?>" <?php selected($user->display_name, $user->first_name . ' ' . $user->last_name); ?>><?php echo esc_html($user->first_name . ' ' . $user->last_name); ?></option>
                    <?php endif; ?>
                    <?php if ($user->first_name) : ?>
                        <option value="<?php echo esc_attr($user->first_name); ?>" <?php selected($user->display_name, $user->first_name); ?>><?php echo esc_html($user->first_name); ?></option>
                    <?php endif; ?>
                    <option value="<?php echo esc_attr($user->user_email); ?>" <?php selected($user->display_name, $user->user_email); ?>><?php echo esc_html($user->user_email); ?></option>
                </select>
            </div>

            <div class="form-group">
                <label for="speedx-user-email"><?php esc_html_e('Email Address', 'speedx'); ?></label>
                <input type="email" id="speedx-user-email" name="user_email" value="<?php echo esc_attr($user->user_email); ?>" required>
            </div>

            <div class="form-group">
                <label for="speedx-description"><?php esc_html_e('Biographical Info', 'speedx'); ?></label>
                <textarea id="speedx-description" name="description" rows="4"><?php echo esc_textarea($user->description); ?></textarea>
            </div>

            <button type="submit" name="wp-submit" class="button-primary">
                <?php esc_html_e('Update Profile', 'speedx'); ?>
            </button>

            <div class="form-messages"></div>
        </form>

        <!-- Change Password Section -->
        <hr>
        <h4><?php esc_html_e('Change Password', 'speedx'); ?></h4>
        <form id="speedx-password-form" class="speedx-auth-form" method="post">
            <?php wp_nonce_field('speedx_password_action', 'speedx_password_nonce'); ?>
            
            <div class="form-group">
                <label for="speedx-current-password"><?php esc_html_e('Current Password', 'speedx'); ?></label>
                <input type="password" id="speedx-current-password" name="current_password" autocomplete="current-password">
            </div>

            <div class="form-group">
                <label for="speedx-new-password"><?php esc_html_e('New Password', 'speedx'); ?></label>
                <input type="password" id="speedx-new-password" name="new_password" autocomplete="new-password">
            </div>

            <div class="form-group">
                <label for="speedx-confirm-password"><?php esc_html_e('Confirm New Password', 'speedx'); ?></label>
                <input type="password" id="speedx-confirm-password" name="confirm_password" autocomplete="new-password">
            </div>

            <button type="submit" name="wp-submit" class="button-secondary">
                <?php esc_html_e('Change Password', 'speedx'); ?>
            </button>

            <div class="form-messages"></div>
        </form>
        <?php
        return ob_get_clean();
    }

    /**
     * Update user profile via AJAX.
     */
    public function update_profile(): void {
        check_ajax_referer('speedx_profile_action', 'security');

        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => __('Unauthorized.', 'speedx')]);
        }

        $user_id = get_current_user_id();
        $user = get_userdata($user_id);

        $updates = [
            'ID'           => $user_id,
            'first_name'   => sanitize_text_field($_POST['first_name'] ?? ''),
            'last_name'    => sanitize_text_field($_POST['last_name'] ?? ''),
            'display_name' => sanitize_text_field($_POST['display_name'] ?? ''),
            'description'  => sanitize_textarea_field($_POST['description'] ?? ''),
        ];

        // Handle email change carefully
        $new_email = sanitize_email($_POST['user_email'] ?? '');
        if ($new_email !== $user->user_email) {
            if (email_exists($new_email)) {
                wp_send_json_error(['message' => __('This email is already registered to another account.', 'speedx')]);
            }
            $updates['user_email'] = $new_email;
        }

        $result = wp_update_user($updates);

        if (is_wp_error($result)) {
            wp_send_json_error(['message' => $result->get_error_message()]);
        }

        wp_send_json_success(['message' => __('Profile updated successfully!', 'speedx')]);
    }

    /**
     * Change user password via AJAX.
     */
    public function change_password(): void {
        check_ajax_referer('speedx_password_action', 'security');

        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => __('Unauthorized.', 'speedx')]);
        }

        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        $user = wp_get_current_user();

        if (!wp_check_password($current_password, $user->data->user_pass, $user->ID)) {
            wp_send_json_error(['message' => __('Current password is incorrect.', 'speedx')]);
        }

        if (empty($new_password)) {
            wp_send_json_error(['message' => __('New password cannot be empty.', 'speedx')]);
        }

        if ($new_password !== $confirm_password) {
            wp_send_json_error(['message' => __('New passwords do not match.', 'speedx')]);
        }

        if (strlen($new_password) < 7) {
            wp_send_json_error(['message' => __('Password must be at least 7 characters long.', 'speedx')]);
        }

        wp_set_password($new_password, $user->ID);

        wp_send_json_success(['message' => __('Password changed successfully!', 'speedx')]);
    }
}
