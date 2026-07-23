<?php
/**
 * Customizer Live Preview Enhancements
 * 
 * Provides real-time preview for theme options with selective refresh
 * and enhanced JavaScript-based live updates.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Customizer;

use WP_Customize_Manager;

class Customizer {

    /**
     * Initialize the customizer enhancements.
     *
     * @since 1.0.0
     */
    public function init(): void {
        add_action( 'customize_register', [ $this, 'register_enhancements' ] );
        add_action( 'customize_preview_init', [ $this, 'enqueue_preview_assets' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'maybe_disable_customizer_preview' ] );
    }

    /**
     * Register customizer enhancements with selective refresh support.
     *
     * @param WP_Customize_Manager $wp_customize The customizer manager.
     * @since 1.0.0
     */
    public function register_enhancements( WP_Customize_Manager $wp_customize ): void {
        
        // Site Identity - Enhanced logo preview
        $wp_customize->selective_refresh->add_partial( 'custom_logo', [
            'selector'        => '.site-header .logo',
            'render_callback' => [ $this, 'render_logo_partial' ],
            'container_inclusive' => false,
        ] );

        // Colors - Primary color with live CSS injection
        if ( class_exists( 'Redux_Framework' ) ) {
            $wp_customize->add_setting( 'speedx_live_primary_color', [
                'sanitize_callback' => 'sanitize_hex_color',
                'transport'         => 'postMessage',
            ] );

            $wp_customize->add_control( new \WP_Customize_Color_Control( $wp_customize, 'speedx_live_primary_color', [
                'label'    => __( 'Live Primary Color', 'speedx' ),
                'section'  => 'colors',
                'priority' => 10,
            ] ) );
        }

        // Typography - Font size live preview
        $wp_customize->add_setting( 'speedx_live_body_font_size', [
            'sanitize_callback' => 'absint',
            'transport'         => 'postMessage',
            'default'           => 16,
        ] );

        $wp_customize->add_control( 'speedx_live_body_font_size', [
            'label'   => __( 'Body Font Size (px)', 'speedx' ),
            'section' => 'typography',
            'type'    => 'number',
            'input_attrs' => [
                'min'  => 12,
                'max'  => 24,
                'step' => 1,
            ],
        ] );

        // Header - Sticky header toggle with live preview
        $wp_customize->add_setting( 'speedx_live_sticky_header', [
            'sanitize_callback' => 'rest_sanitize_boolean',
            'transport'         => 'postMessage',
            'default'           => true,
        ] );

        $wp_customize->add_control( 'speedx_live_sticky_header', [
            'label'   => __( 'Enable Sticky Header', 'speedx' ),
            'section' => 'header_settings',
            'type'    => 'checkbox',
        ] );

        // Footer - Copyright text live edit
        $wp_customize->add_setting( 'speedx_live_copyright', [
            'sanitize_callback' => 'wp_kses_post',
            'transport'         => 'postMessage',
            'default'           => '&copy; ' . date( 'Y' ) . ' ' . get_bloginfo( 'name' ),
        ] );

        $wp_customize->add_control( 'speedx_live_copyright', [
            'label'   => __( 'Copyright Text', 'speedx' ),
            'section' => 'footer_settings',
            'type'    => 'textarea',
        ] );

        // Add selective refresh for copyright
        $wp_customize->selective_refresh->add_partial( 'speedx_live_copyright', [
            'selector'        => '.site-footer .copyright',
            'render_callback' => [ $this, 'render_copyright_partial' ],
        ] );
    }

    /**
     * Render logo partial for selective refresh.
     *
     * @return string Logo HTML.
     * @since 1.0.0
     */
    public function render_logo_partial(): string {
        if ( function_exists( 'the_custom_logo' ) ) {
            ob_start();
            the_custom_logo();
            return ob_get_clean();
        }
        return '<span class="site-title">' . get_bloginfo( 'name' ) . '</span>';
    }

    /**
     * Render copyright partial for selective refresh.
     *
     * @return string Copyright HTML.
     * @since 1.0.0
     */
    public function render_copyright_partial(): string {
        $copyright = get_theme_mod( 'speedx_live_copyright', '' );
        if ( empty( $copyright ) ) {
            $copyright = '&copy; ' . date( 'Y' ) . ' ' . get_bloginfo( 'name' );
        }
        return '<div class="copyright">' . wp_kses_post( $copyright ) . '</div>';
    }

    /**
     * Enqueue customizer preview assets.
     *
     * @since 1.0.0
     */
    public function enqueue_preview_assets(): void {
        // Only load in customizer preview
        if ( ! is_customize_preview() ) {
            return;
        }

        wp_enqueue_script(
            'speedx-customizer-preview',
            SPEEDX_URI . '/assets/js/customizer-preview.js',
            [ 'jquery', 'customize-preview' ],
            SPEEDX_VERSION,
            true
        );

        wp_localize_script( 'speedx-customizer-preview', 'speedxPreview', [
            'nonce'         => wp_create_nonce( 'speedx_customizer_preview' ),
            'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
            'previewEnabled' => true,
        ] );

        wp_enqueue_style(
            'speedx-customizer-preview',
            SPEEDX_URI . '/assets/css/customizer-preview.css',
            [],
            SPEEDX_VERSION
        );
    }

    /**
     * Disable customizer preview scripts on frontend when not in preview mode.
     *
     * @since 1.0.0
     */
    public function maybe_disable_customizer_preview(): void {
        if ( is_customize_preview() ) {
            return;
        }

        // Dequeue customizer scripts on frontend
        wp_dequeue_script( 'customize-preview' );
        wp_dequeue_script( 'speedx-customizer-preview' );
    }
}
