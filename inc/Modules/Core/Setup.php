<?php
/**
 * Theme Setup Module
 *
 * Handles basic WordPress theme setup including:
 * - Text domain loading
 * - Theme support features
 * - Navigation menus registration
 * - Image sizes
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Core;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Setup class
 */
class Setup {

    /**
     * Initialize the module
     *
     * @return void
     */
    public function init() {
        add_action( 'after_setup_theme', [ $this, 'theme_setup' ], 10 );
        add_action( 'init', [ $this, 'register_menus' ], 10 );
        add_action( 'init', [ $this, 'register_image_sizes' ], 10 );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ], 20 );
    }

    /**
     * Enqueue theme assets (CSS & JS)
     *
     * @return void
     */
    public function enqueue_assets() {
        // Neomorphic Design System CSS
        wp_enqueue_style(
            'speedx-neomorphic',
            SPEEDX_DIR . '/assets/css/core/neomorphic.css',
            [],
            SPEEDX_VERSION
        );

        // Bootstrap Icons SVG Sprite (inline in footer)
        // The SVG sprite is included directly in templates via speedx_get_svg_sprite()
        
        // jQuery 4 (Local version)
        wp_deregister_script('jquery');
        wp_register_script(
            'jquery',
            SPEEDX_DIR . '/assets/js/vendor/jquery-4.0.0.min.js',
            [],
            '4.0.0',
            true
        );
        wp_enqueue_script('jquery');

        // Theme Main JS (if exists)
        if ( file_exists( SPEEDX_DIR . '/assets/js/main.js' ) ) {
            wp_enqueue_script(
                'speedx-main',
                SPEEDX_DIR . '/assets/js/main.js',
                ['jquery'],
                SPEEDX_VERSION,
                true
            );
        }
        
        // Inline SVG Sprite in footer
        add_action('wp_footer', [$this, 'output_svg_sprite'], 1);
    }

    /**
     * Output SVG sprite inline in footer
     *
     * @return void
     */
    public function output_svg_sprite() {
        $sprite_file = SPEEDX_DIR . '/assets/images/icons/bootstrap-icons.svg';
        
        if ( file_exists( $sprite_file ) ) {
            echo file_get_contents( $sprite_file ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
    }

    /**
     * Set up theme features
     *
     * @return void
     */
    public function theme_setup() {
        // Load text domain for translations
        load_theme_textdomain( 'speedx', SPEEDX_DIR . '/languages' );

        // Add theme support features
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'custom-logo', [
            'height'      => 200,
            'width'       => 400,
            'flex-height' => true,
            'flex-width'  => true,
        ] );
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ] );
        add_theme_support( 'responsive-embeds' );
        add_theme_support( 'align-wide' );
        add_theme_support( 'wp-block-styles' );
        add_theme_support( 'editor-styles' );
        add_editor_style( 'style-editor.css' );
        add_theme_support( 'appearance-tools' );

        // Set content width
        if ( ! isset( $GLOBALS['content_width'] ) ) {
            $GLOBALS['content_width'] = 720;
        }
    }

    /**
     * Register navigation menus
     *
     * @return void
     */
    public function register_menus() {
        register_nav_menus( [
            'primary' => esc_html__( 'Primary Menu', 'speedx' ),
            'footer'  => esc_html__( 'Footer Menu', 'speedx' ),
            'mobile'  => esc_html__( 'Mobile Menu', 'speedx' ),
            'social'  => esc_html__( 'Social Menu', 'speedx' ),
        ] );
    }

    /**
     * Register custom image sizes
     *
     * @return void
     */
    public function register_image_sizes() {
        // Card images
        add_image_size( 'card-small', 400, 300, true );
        add_image_size( 'card-medium', 600, 450, true );
        add_image_size( 'card-large', 800, 600, true );

        // Hero images
        add_image_size( 'hero-small', 800, 400, true );
        add_image_size( 'hero-medium', 1200, 500, true );
        add_image_size( 'hero-large', 1920, 800, true );

        // Product images (for future WooCommerce support)
        add_image_size( 'product-thumbnail', 300, 300, true );
        add_image_size( 'product-single', 800, 800, true );

        // Thumbnail variations
        add_image_size( 'thumbnail-square', 150, 150, true );
        add_image_size( 'thumbnail-landscape', 300, 200, true );
        add_image_size( 'thumbnail-portrait', 200, 300, true );
    }
}
