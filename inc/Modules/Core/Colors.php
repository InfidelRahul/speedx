<?php
/**
 * Colors Module
 * 
 * Handles color scheme settings including:
 * - Global color palette
 * - Dark mode colors
 * - Custom CSS generation
 * - Admin settings integration
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Core;

class Colors {
    
    /**
     * Initialize the module
     *
     * @return void
     */
    public function init(): void {
        add_action( 'wp_enqueue_scripts', [ $this, 'add_custom_css' ], 15 );
        add_filter( 'redux/options/speedx_options/sections', [ $this, 'add_settings_section' ] );
        add_filter( 'body_class', [ $this, 'add_body_classes' ] );
    }
    
    /**
     * Add custom color CSS
     *
     * @return void
     */
    public function add_custom_css(): void {
        $css = $this->generate_color_css();
        
        if ( empty( $css ) ) {
            return;
        }
        
        wp_add_inline_style( 'speedx-style', $css );
    }
    
    /**
     * Generate color CSS from options
     *
     * @return string CSS rules
     */
    private function generate_color_css(): string {
        if ( ! function_exists( 'redux' ) ) {
            return '';
        }
        
        $options = redux()->get_option( 'speedx_options', [] );
        $css = ':root {' . PHP_EOL;
        
        // Primary colors
        $primary = $options['color_primary'] ?? '#2563eb';
        $primary_hover = $options['color_primary_hover'] ?? $this->adjust_brightness( $primary, -20 );
        
        $css .= sprintf( '  --speedx-color-primary: %s;', esc_attr( $primary ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-color-primary-hover: %s;', esc_attr( $primary_hover ) ) . PHP_EOL;
        
        // Secondary colors
        $secondary = $options['color_secondary'] ?? '#64748b';
        $secondary_hover = $options['color_secondary_hover'] ?? $this->adjust_brightness( $secondary, -20 );
        
        $css .= sprintf( '  --speedx-color-secondary: %s;', esc_attr( $secondary ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-color-secondary-hover: %s;', esc_attr( $secondary_hover ) ) . PHP_EOL;
        
        // Background colors
        $bg_body = $options['color_bg_body'] ?? '#ffffff';
        $bg_content = $options['color_bg_content'] ?? '#f8fafc';
        
        $css .= sprintf( '  --speedx-bg-body: %s;', esc_attr( $bg_body ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-bg-content: %s;', esc_attr( $bg_content ) ) . PHP_EOL;
        
        // Text colors
        $text_main = $options['color_text_main'] ?? '#1e293b';
        $text_muted = $options['color_text_muted'] ?? '#64748b';
        $text_light = $options['color_text_light'] ?? '#94a3b8';
        
        $css .= sprintf( '  --speedx-text-main: %s;', esc_attr( $text_main ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-text-muted: %s;', esc_attr( $text_muted ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-text-light: %s;', esc_attr( $text_light ) ) . PHP_EOL;
        
        // Border colors
        $border_light = $options['color_border_light'] ?? '#e2e8f0';
        $border_dark = $options['color_border_dark'] ?? '#cbd5e1';
        
        $css .= sprintf( '  --speedx-border-light: %s;', esc_attr( $border_light ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-border-dark: %s;', esc_attr( $border_dark ) ) . PHP_EOL;
        
        // Accent colors
        $accent = $options['color_accent'] ?? '#f59e0b';
        $success = $options['color_success'] ?? '#10b981';
        $warning = $options['color_warning'] ?? '#f59e0b';
        $error = $options['color_error'] ?? '#ef4444';
        $info = $options['color_info'] ?? '#3b82f6';
        
        $css .= sprintf( '  --speedx-color-accent: %s;', esc_attr( $accent ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-color-success: %s;', esc_attr( $success ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-color-warning: %s;', esc_attr( $warning ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-color-error: %s;', esc_attr( $error ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-color-info: %s;', esc_attr( $info ) ) . PHP_EOL;
        
        $css .= '}' . PHP_EOL . PHP_EOL;
        
        // Apply CSS variables to elements
        $css .= 'body {' . PHP_EOL;
        $css .= '  background-color: var(--speedx-bg-body);' . PHP_EOL;
        $css .= '  color: var(--speedx-text-main);' . PHP_EOL;
        $css .= '}' . PHP_EOL . PHP_EOL;
        
        $css .= 'a {' . PHP_EOL;
        $css .= '  color: var(--speedx-color-primary);' . PHP_EOL;
        $css .= '}' . PHP_EOL . PHP_EOL;
        
        $css .= 'a:hover {' . PHP_EOL;
        $css .= '  color: var(--speedx-color-primary-hover);' . PHP_EOL;
        $css .= '}' . PHP_EOL . PHP_EOL;
        
        // Dark mode colors
        if ( ! empty( $options['dark_mode_colors_enable'] ) ) {
            $css .= $this->generate_dark_mode_css( $options );
        }
        
        return $css;
    }
    
    /**
     * Generate dark mode color CSS
     *
     * @param array $options Redux options
     * @return string CSS rules
     */
    private function generate_dark_mode_css( array $options ): string {
        $css = '[data-theme="dark"], .dark-mode {' . PHP_EOL;
        
        $dark_bg_body = $options['dark_color_bg_body'] ?? '#0f172a';
        $dark_bg_content = $options['dark_color_bg_content'] ?? '#1e293b';
        $dark_text_main = $options['dark_color_text_main'] ?? '#f1f5f9';
        $dark_text_muted = $options['dark_color_text_muted'] ?? '#94a3b8';
        $dark_border_light = $options['dark_color_border_light'] ?? '#334155';
        $dark_border_dark = $options['dark_color_border_dark'] ?? '#475569';
        
        $css .= sprintf( '  --speedx-bg-body: %s;', esc_attr( $dark_bg_body ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-bg-content: %s;', esc_attr( $dark_bg_content ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-text-main: %s;', esc_attr( $dark_text_main ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-text-muted: %s;', esc_attr( $dark_text_muted ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-border-light: %s;', esc_attr( $dark_border_light ) ) . PHP_EOL;
        $css .= sprintf( '  --speedx-border-dark: %s;', esc_attr( $dark_border_dark ) ) . PHP_EOL;
        
        $css .= '}' . PHP_EOL;
        
        return $css;
    }
    
    /**
     * Adjust color brightness
     *
     * @param string $hex Hex color code
     * @param int $percent Percentage to adjust (-100 to 100)
     * @return string Adjusted hex color
     */
    private function adjust_brightness( string $hex, int $percent ): string {
        $hex = str_replace( '#', '', $hex );
        
        if ( strlen( $hex ) === 3 ) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        
        $r = hexdec( substr( $hex, 0, 2 ) );
        $g = hexdec( substr( $hex, 2, 2 ) );
        $b = hexdec( substr( $hex, 4, 2 ) );
        
        $r = max( 0, min( 255, $r + ( 255 * $percent / 100 ) ) );
        $g = max( 0, min( 255, $g + ( 255 * $percent / 100 ) ) );
        $b = max( 0, min( 255, $b + ( 255 * $percent / 100 ) ) );
        
        return sprintf( '#%02x%02x%02x', $r, $g, $b );
    }
    
    /**
     * Add body classes for colors
     *
     * @param array $classes Existing body classes
     * @return array Modified body classes
     */
    public function add_body_classes( array $classes ): array {
        if ( ! function_exists( 'redux' ) ) {
            return $classes;
        }
        
        $options = redux()->get_option( 'speedx_options', [] );
        
        if ( ! empty( $options['color_primary'] ) ) {
            $classes[] = 'speedx-color-' . sanitize_title( $options['color_primary'] );
        }
        
        return $classes;
    }
    
    /**
     * Add color settings section to Redux Framework
     *
     * @param array $sections Existing sections
     * @return array Modified sections
     */
    public function add_settings_section( array $sections ): array {
        $sections[] = [
            'id'     => 'colors_section',
            'title'  => __( 'Colors', 'speedx' ),
            'icon'   => 'el el-tint',
            'fields' => [
                [
                    'id'       => 'colors_info',
                    'type'     => 'info',
                    'notice'   => true,
                    'style'    => 'info',
                    'title'    => __( 'Color Settings', 'speedx' ),
                    'desc'     => __( 'Configure your theme color palette.', 'speedx' ),
                ],
                [
                    'id'       => 'color_primary',
                    'type'     => 'color',
                    'title'    => __( 'Primary Color', 'speedx' ),
                    'default'  => '#2563eb',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'color_primary_hover',
                    'type'     => 'color',
                    'title'    => __( 'Primary Hover Color', 'speedx' ),
                    'default'  => '#1d4ed8',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'color_secondary',
                    'type'     => 'color',
                    'title'    => __( 'Secondary Color', 'speedx' ),
                    'default'  => '#64748b',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'color_bg_body',
                    'type'     => 'color',
                    'title'    => __( 'Body Background', 'speedx' ),
                    'default'  => '#ffffff',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'color_bg_content',
                    'type'     => 'color',
                    'title'    => __( 'Content Background', 'speedx' ),
                    'default'  => '#f8fafc',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'color_text_main',
                    'type'     => 'color',
                    'title'    => __( 'Main Text Color', 'speedx' ),
                    'default'  => '#1e293b',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'color_text_muted',
                    'type'     => 'color',
                    'title'    => __( 'Muted Text Color', 'speedx' ),
                    'default'  => '#64748b',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'color_border_light',
                    'type'     => 'color',
                    'title'    => __( 'Light Border Color', 'speedx' ),
                    'default'  => '#e2e8f0',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'color_accent',
                    'type'     => 'color',
                    'title'    => __( 'Accent Color', 'speedx' ),
                    'default'  => '#f59e0b',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'color_success',
                    'type'     => 'color',
                    'title'    => __( 'Success Color', 'speedx' ),
                    'default'  => '#10b981',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'color_error',
                    'type'     => 'color',
                    'title'    => __( 'Error Color', 'speedx' ),
                    'default'  => '#ef4444',
                    'mode'     => 'rgba',
                ],
                [
                    'id'       => 'dark_mode_colors_enable',
                    'type'     => 'switch',
                    'title'    => __( 'Enable Dark Mode Colors', 'speedx' ),
                    'default'  => true,
                ],
                [
                    'id'       => 'dark_color_bg_body',
                    'type'     => 'color',
                    'title'    => __( 'Dark Mode Body Background', 'speedx' ),
                    'default'  => '#0f172a',
                    'mode'     => 'rgba',
                    'required' => [ 'dark_mode_colors_enable', '=', true ],
                ],
                [
                    'id'       => 'dark_color_bg_content',
                    'type'     => 'color',
                    'title'    => __( 'Dark Mode Content Background', 'speedx' ),
                    'default'  => '#1e293b',
                    'mode'     => 'rgba',
                    'required' => [ 'dark_mode_colors_enable', '=', true ],
                ],
                [
                    'id'       => 'dark_color_text_main',
                    'type'     => 'color',
                    'title'    => __( 'Dark Mode Main Text', 'speedx' ),
                    'default'  => '#f1f5f9',
                    'mode'     => 'rgba',
                    'required' => [ 'dark_mode_colors_enable', '=', true ],
                ],
                [
                    'id'       => 'dark_color_border_light',
                    'type'     => 'color',
                    'title'    => __( 'Dark Mode Border Color', 'speedx' ),
                    'default'  => '#334155',
                    'mode'     => 'rgba',
                    'required' => [ 'dark_mode_colors_enable', '=', true ],
                ],
            ],
        ];
        
        return $sections;
    }
}
