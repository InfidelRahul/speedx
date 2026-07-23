<?php
/**
 * Performance Module
 *
 * Implements performance optimizations and lazy loading.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Performance;

use SpeedX\Core\Abstracts\Module;

class Performance extends Module {

    /**
     * Initialize module
     *
     * @return void
     */
    public function init() {
        // Lazy loading
        add_filter('wp_lazy_loading_enabled', '__return_true');
        add_filter('wp_get_attachment_image_attributes', [$this, 'add_lazy_loading'], 10, 3);
        
        // Preload critical resources
        add_action('wp_head', [$this, 'preload_critical_resources'], 1);
        
        // DNS prefetch
        add_action('wp_head', [$this, 'add_dns_prefetch']);
        
        // Defer non-critical scripts
        add_filter('script_loader_tag', [$this, 'defer_scripts'], 10, 3);
        
        // Remove unnecessary WordPress bloat
        add_action('init', [$this, 'cleanup_head']);
        
        // Optimize images
        add_filter('wp_calculate_image_srcset_meta', [$this, 'optimize_srcset']);
    }

    /**
     * Add lazy loading attributes to images
     *
     * @param array  $attr
     * @param object $attachment
     * @param string $size
     * @return array
     */
    public function add_lazy_loading($attr, $attachment, $size) {
        // Skip lazy loading for above-the-fold images
        $skip_sizes = ['thumbnail', 'medium'];
        
        if (!in_array($size, $skip_sizes)) {
            $attr['loading'] = 'lazy';
            $attr['decoding'] = 'async';
        }
        
        return $attr;
    }

    /**
     * Preload critical resources
     *
     * @return void
     */
    public function preload_critical_resources() {
        // Preload primary font
        $font_family = get_option('speedx_body_font_family', 'Inter');
        if ($font_family) {
            echo '<link rel="preload" href="https://fonts.googleapis.com/css2?family=' . esc_attr($font_family) . '&display=swap" as="style">' . "\n";
        }

        // Preload theme stylesheet
        echo '<link rel="preload" href="' . esc_url(get_stylesheet_uri()) . '" as="style">' . "\n";

        // Preload hero image if exists
        if (is_singular() && has_post_thumbnail()) {
            $hero_image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
            if ($hero_image) {
                echo '<link rel="preload" href="' . esc_url($hero_image[0]) . '" as="image">' . "\n";
            }
        }
    }

    /**
     * Add DNS prefetch hints
     *
     * @return void
     */
    public function add_dns_prefetch() {
        $prefetch_domains = [
            'https://fonts.googleapis.com',
            'https://fonts.gstatic.com',
            'https://www.google-analytics.com',
            'https://stats.wp.com',
        ];

        foreach ($prefetch_domains as $domain) {
            echo '<link rel="dns-prefetch" href="' . esc_url($domain) . '">' . "\n";
        }
    }

    /**
     * Defer non-critical scripts
     *
     * @param string $tag
     * @param string $handle
     * @param string $src
     * @return string
     */
    public function defer_scripts($tag, $handle, $src) {
        $defer_handles = [
            'comment-reply',
            'wp-embed',
        ];

        if (in_array($handle, $defer_handles)) {
            return str_replace(' src', ' defer="defer" src', $tag);
        }

        return $tag;
    }

    /**
     * Clean up WordPress head
     *
     * @return void
     */
    public function cleanup_head() {
        // Remove emoji scripts
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('admin_print_styles', 'print_emoji_styles');
        remove_filter('the_content_feed', 'wp_staticize_emoji');
        remove_filter('comment_text_rss', 'wp_staticize_emoji');
        remove_filter('wp_mail', 'wp_staticize_emoji_for_email');

        // Remove WP Generator
        remove_action('wp_head', 'wp_generator');

        // Remove wlwmanifest
        remove_action('wp_head', 'wlwmanifest_link');

        // Remove shortlink
        remove_action('wp_head', 'wp_shortlink_wp_head');

        // Remove RSD
        remove_action('wp_head', 'rsd_link');

        // Remove REST API link
        remove_action('wp_head', 'rest_output_link_wp_head');

        // Remove oEmbed discovery links
        remove_action('wp_head', 'wp_oembed_add_discovery_links');
    }

    /**
     * Optimize srcset
     *
     * @param array $meta
     * @return array
     */
    public function optimize_srcset($meta) {
        // Limit srcset to reasonable sizes
        if (isset($meta['sizes'])) {
            $max_width = 1920;
            foreach ($meta['sizes'] as $width => $descriptor) {
                if ($width > $max_width) {
                    unset($meta['sizes'][$width]);
                }
            }
        }

        return $meta;
    }
}
