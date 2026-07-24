<?php
/**
 * Meta Box Engine
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Meta;

/**
 * Class MetaBox
 *
 * Registers and renders custom meta boxes for posts and pages.
 */
class MetaBox {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_action('add_meta_boxes', [$this, 'register_meta_boxes']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    /**
     * Register custom meta boxes.
     */
    public function register_meta_boxes(): void {
        $post_types = ['post', 'page'];

        foreach ($post_types as $post_type) {
            add_meta_box(
                'speedx_page_meta',
                __('SpeedX Page Settings', 'speedx'),
                [$this, 'render_meta_box'],
                $post_type,
                'normal',
                'high'
            );
        }
    }

    /**
     * Render meta box content.
     *
     * @param \WP_Post $post Current post object.
     */
    public function render_meta_box(\WP_Post $post): void {
        wp_nonce_field('speedx_save_meta', 'speedx_meta_nonce');

        $layout = get_post_meta($post->ID, '_speedx_layout', true);
        $sidebar = get_post_meta($post->ID, '_speedx_sidebar', true);
        $hide_featured = get_post_meta($post->ID, '_speedx_hide_featured', true);
        $custom_css = get_post_meta($post->ID, '_speedx_custom_css', true);

        ?>
        <div class="speedx-meta-container">
            <table class="form-table">
                <tr>
                    <th><label for="speedx_layout"><?php esc_html_e('Layout', 'speedx'); ?></label></th>
                    <td>
                        <select name="speedx_layout" id="speedx_layout">
                            <option value="default" <?php selected($layout, 'default'); ?>><?php esc_html_e('Default', 'speedx'); ?></option>
                            <option value="full-width" <?php selected($layout, 'full-width'); ?>><?php esc_html_e('Full Width', 'speedx'); ?></option>
                            <option value="sidebar-left" <?php selected($layout, 'sidebar-left'); ?>><?php esc_html_e('Sidebar Left', 'speedx'); ?></option>
                            <option value="sidebar-right" <?php selected($layout, 'sidebar-right'); ?>><?php esc_html_e('Sidebar Right', 'speedx'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="speedx_sidebar"><?php esc_html_e('Sidebar', 'speedx'); ?></label></th>
                    <td>
                        <select name="speedx_sidebar" id="speedx_sidebar">
                            <option value="default" <?php selected($sidebar, 'default'); ?>><?php esc_html_e('Default Sidebar', 'speedx'); ?></option>
                            <?php
                            global $wp_registered_sidebars;
                            foreach ($wp_registered_sidebars as $sidebar_id => $sidebar_args) {
                                echo '<option value="' . esc_attr($sidebar_id) . '" ' . selected($sidebar, $sidebar_id, false) . '>' . esc_html($sidebar_args['name']) . '</option>';
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label for="speedx_hide_featured"><?php esc_html_e('Featured Image', 'speedx'); ?></label></th>
                    <td>
                        <label>
                            <input type="checkbox" name="speedx_hide_featured" id="speedx_hide_featured" value="1" <?php checked($hide_featured, '1'); ?>>
                            <?php esc_html_e('Hide Featured Image on Single Post', 'speedx'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <th><label for="speedx_custom_css"><?php esc_html_e('Custom CSS', 'speedx'); ?></label></th>
                    <td>
                        <textarea name="speedx_custom_css" id="speedx_custom_css" rows="5" class="large-text"><?php echo esc_textarea($custom_css); ?></textarea>
                        <p class="description"><?php esc_html_e('Add custom CSS for this page only.', 'speedx'); ?></p>
                    </td>
                </tr>
            </table>
        </div>
        <?php
    }

    /**
     * Enqueue admin assets for meta boxes.
     */
    public function enqueue_assets(): void {
        wp_enqueue_style('speedx-meta-boxes', get_template_directory_uri() . '/assets/css/meta-boxes.css', [], '1.0.0');
        wp_enqueue_script('speedx-meta-boxes', get_template_directory_uri() . '/assets/js/meta-boxes.js', ['jquery'], '1.0.0', true);
    }

    /**
     * Get layout from post meta.
     * Used by page.php to determine which template part to load.
     *
     * @param int $post_id Post ID.
     * @return string|null Layout slug or null if default.
     * @since 1.0.0
     */
    public static function get_layout( int $post_id ): ?string {
        $layout = get_post_meta( $post_id, '_speedx_layout', true );

        if ( empty( $layout ) || 'default' === $layout ) {
            return null;
        }

        return sanitize_key( $layout );
    }
}
