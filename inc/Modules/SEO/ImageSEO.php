<?php
/**
 * Image SEO Optimizer
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\SEO;

/**
 * Class ImageSEO
 *
 * Automatically optimizes images for SEO by adding missing alt tags, titles, and lazy loading.
 */
class ImageSEO {

    /**
     * Initialize image SEO optimizations.
     */
    public function init(): void {
        // Auto-generate alt text if missing
        add_filter('wp_get_attachment_image_attributes', [$this, 'add_missing_alt'], 20, 3);
        
        // Add title attribute if missing
        add_filter('wp_get_attachment_image_attributes', [$this, 'add_missing_title'], 20, 3);
        
        // Force lazy loading on all images
        add_filter('wp_img_tag_add_loading_attr', [$this, 'force_lazy_load'], 10, 3);
    }

    /**
     * Add alt text if missing based on filename or post title.
     *
     * @param array   $attr       Image attributes.
     * @param WP_Post $attachment Attachment post object.
     * @param string  $size       Image size.
     * @return array
     */
    public function add_missing_alt(array $attr, $attachment, $size): array {
        if (empty($attr['alt'])) {
            // Try to get from post title
            $alt = trim(strip_tags(get_the_title($attachment)));
            
            // Fallback to filename without extension
            if (empty($alt)) {
                $filename = pathinfo(get_attached_file($attachment->ID), PATHINFO_FILENAME);
                $alt = ucwords(str_replace(['-', '_'], ' ', $filename));
            }

            $attr['alt'] = esc_attr($alt);
        }

        return $attr;
    }

    /**
     * Add title attribute if missing.
     *
     * @param array   $attr       Image attributes.
     * @param WP_Post $attachment Attachment post object.
     * @param string  $size       Image size.
     * @return array
     */
    public function add_missing_title(array $attr, $attachment, $size): array {
        if (empty($attr['title'])) {
            $title = trim(strip_tags(get_the_title($attachment)));
            
            if (empty($title)) {
                $filename = pathinfo(get_attached_file($attachment->ID), PATHINFO_FILENAME);
                $title = ucwords(str_replace(['-', '_'], ' ', $filename));
            }

            $attr['title'] = esc_attr($title);
        }

        return $attr;
    }

    /**
     * Force lazy loading attribute on images.
     *
     * @param mixed   $value     Current value.
     * @param string  $context   Context (img, source).
     * @param int     $attachment_id Attachment ID.
     * @return string
     */
    public function force_lazy_load($value, string $context, int $attachment_id): string {
        // Only apply to img tags in content
        if ($context === 'img') {
            return 'lazy';
        }
        return $value;
    }
}
