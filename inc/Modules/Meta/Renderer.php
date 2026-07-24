<?php
/**
 * Meta Data Renderer
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Meta;

/**
 * Class Renderer
 *
 * Helper class to retrieve and output meta values in templates.
 */
class Renderer {

    /**
     * Get meta value for a post.
     *
     * @param int    $post_id Post ID.
     * @param string $key     Meta key.
     * @param mixed  $default Default value if not found.
     * @return mixed
     */
    public static function get(int $post_id, string $key, $default = '') {
        $value = get_post_meta($post_id, '_speedx_' . $key, true);
        return $value !== '' ? $value : $default;
    }

    /**
     * Check if meta value exists.
     *
     * @param int    $post_id Post ID.
     * @param string $key     Meta key.
     * @return bool
     */
    public static function has(int $post_id, string $key): bool {
        $value = self::get($post_id, $key);
        return !empty($value);
    }

    /**
     * Output custom CSS for a post.
     *
     * @param int $post_id Post ID.
     */
    public static function output_custom_css(int $post_id): void {
        $custom_css = self::get($post_id, 'custom_css');
        if (!empty($custom_css)) {
            echo '<style id="speedx-custom-post-css">' . wp_strip_all_tags($custom_css) . '</style>';
        }
    }

    /**
     * Get layout for a post.
     *
     * @param int $post_id Post ID.
     * @return string
     */
    public static function get_layout(int $post_id): string {
        return self::get($post_id, 'layout', 'default');
    }

    /**
     * Get sidebar for a post.
     *
     * @param int $post_id Post ID.
     * @return string
     */
    public static function get_sidebar(int $post_id): string {
        return self::get($post_id, 'sidebar', 'default');
    }

    /**
     * Check if featured image should be hidden.
     *
     * @param int $post_id Post ID.
     * @return bool
     */
    public static function should_hide_featured(int $post_id): bool {
        return self::get($post_id, 'hide_featured', '0') === '1';
    }
}
