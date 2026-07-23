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

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Performance Class
 */
class Performance {

    /**
     * Initialize module
     *
     * @return void
     */
    public function init() {
        add_filter( 'wp_lazy_loading_enabled', '__return_true' );
        add_filter( 'wp_get_attachment_image_attributes', [ $this, 'add_image_decoding' ], 10, 3 );
        add_action( 'wp_head', [ $this, 'preload_critical_resources' ], 1 );
        add_action( 'wp_head', [ $this, 'dns_prefetch' ], 2 );
        add_filter( 'script_loader_tag', [ $this, 'defer_non_critical_scripts' ], 10, 3 );
        add_action( 'init', [ $this, 'remove_unnecessary_assets' ] );
    }

    /**
     * Add decoding attribute to images
     *
     * @param array  $attr Attributes for the image markup.
     * @param object $attachment Image attachment post.
     * @param string $size Image size.
     * @return array
     */
    public function add_image_decoding( $attr, $attachment, $size ) {
        $attr['decoding'] = 'async';
        $attr['loading']  = 'lazy';
        return $attr;
    }

    /**
     * Preload critical resources
     *
     * @return void
     */
    public function preload_critical_resources() {
        // Preload theme font
        $font_url = get_theme_mod( 'speedx_font_url', '' );
        if ( $font_url ) {
            echo '<link rel="preload" href="' . esc_url( $font_url ) . '" as="style" crossorigin="anonymous">' . "\n";
        }

        // Preload hero image if on front page
        if ( is_front_page() ) {
            $hero_image = get_theme_mod( 'speedx_hero_image', '' );
            if ( $hero_image ) {
                echo '<link rel="preload" href="' . esc_url( $hero_image ) . '" as="image">' . "\n";
            }
        }

        // Preload critical CSS
        echo '<link rel="preload" href="' . esc_url( get_stylesheet_uri() ) . '" as="style">' . "\n";
    }

    /**
     * Add DNS prefetch hints
     *
     * @return void
     */
    public function dns_prefetch() {
        $hosts = [
            'https://fonts.googleapis.com',
            'https://fonts.gstatic.com',
            'https://www.googletagmanager.com',
            'https://www.google-analytics.com',
        ];

        foreach ( $hosts as $host ) {
            echo '<link rel="dns-prefetch" href="' . esc_url( $host ) . '">' . "\n";
        }
    }

    /**
     * Defer non-critical scripts
     *
     * @param string $tag The script tag.
     * @param string $handle The script handle.
     * @param string $src The script source URL.
     * @return string
     */
    public function defer_non_critical_scripts( $tag, $handle, $src ) {
        $defer_handles = [
            'comment-reply',
            'wp-embed',
        ];

        if ( in_array( $handle, $defer_handles, true ) ) {
            return str_replace( ' src', ' defer="defer" src', $tag );
        }

        return $tag;
    }

    /**
     * Remove unnecessary WordPress assets
     *
     * @return void
     */
    public function remove_unnecessary_assets() {
        // Remove emoji scripts
        remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
        remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
        remove_action( 'wp_print_styles', 'print_emoji_styles' );
        remove_action( 'admin_print_styles', 'print_emoji_styles' );
        remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
        remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
        remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

        // Remove generator tag
        remove_action( 'wp_head', 'wp_generator' );

        // Remove wlwmanifest
        remove_action( 'wp_head', 'wlwmanifest_link' );

        // Remove RSD link
        remove_action( 'wp_head', 'rsd_link' );

        // Remove shortlink
        remove_action( 'wp_head', 'wp_shortlink_wp_head' );

        // Remove REST API link
        remove_action( 'wp_head', 'rest_output_link_wp_head' );

        // Remove oEmbed discovery links
        remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
    }
}
