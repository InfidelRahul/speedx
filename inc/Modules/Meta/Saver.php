<?php
/**
 * Meta Data Saver
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Meta;

/**
 * Class Saver
 *
 * Handles secure saving of post meta data.
 */
class Saver {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_action('save_post', [$this, 'save_meta'], 10, 2);
    }

    /**
     * Save post meta data securely.
     *
     * @param int      $post_id Post ID.
     * @param \WP_Post $post    Post object.
     */
    public function save_meta(int $post_id, \WP_Post $post): void {
        // Verify nonce
        if (!isset($_POST['speedx_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['speedx_meta_nonce'])), 'speedx_save_meta')) {
            return;
        }

        // Check autosave
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        // Check user permissions
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Sanitize and save layout
        if (isset($_POST['speedx_layout'])) {
            $layout = sanitize_text_field(wp_unslash($_POST['speedx_layout']));
            $allowed_layouts = ['default', 'full-width', 'sidebar-left', 'sidebar-right'];
            if (in_array($layout, $allowed_layouts, true)) {
                update_post_meta($post_id, '_speedx_layout', $layout);
            }
        }

        // Sanitize and save sidebar
        if (isset($_POST['speedx_sidebar'])) {
            $sidebar = sanitize_text_field(wp_unslash($_POST['speedx_sidebar']));
            update_post_meta($post_id, '_speedx_sidebar', $sidebar);
        }

        // Save hide featured image flag
        $hide_featured = isset($_POST['speedx_hide_featured']) ? '1' : '0';
        update_post_meta($post_id, '_speedx_hide_featured', $hide_featured);

        // Sanitize and save custom CSS
        if (isset($_POST['speedx_custom_css'])) {
            $custom_css = wp_strip_all_tags(wp_unslash($_POST['speedx_custom_css']));
            update_post_meta($post_id, '_speedx_custom_css', $custom_css);
        }
    }
}
