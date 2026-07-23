<?php
/**
 * Typography Module
 * 
 * Handles typography settings including:
 * - Google Fonts integration
 * - System fonts fallback
 * - Font size scaling
 * - Line height optimization
 * - Admin settings integration
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Core;

class Typography {
    
    /**
     * Initialize the module
     *
     * @return void
     */
    public function init(): void {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_fonts' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'add_custom_css' ], 20 );
        add_filter( 'redux/options/speedx_options/sections', [ $this, 'add_settings_section' ] );
        add_filter( 'body_class', [ $this, 'add_body_classes' ] );
    }
    
    /**
     * Enqueue Google Fonts
     *
     * @return void
     */
    public function enqueue_fonts(): void {
        $font_family = $this->get_font_family();
        $font_weight = $this->get_font_weights();
        
        if ( empty( $font_family ) || $this->is_system_font( $font_family ) ) {
            return;
        }
        
        $query_args = [
            'family' => urlencode( $font_family ),
            'subset' => 'latin,latin-ext',
            'display' => 'swap',
        ];
        
        if ( ! empty( $font_weight ) ) {
            $query_args['family'] .= ':' . urlencode( $font_weight );
        }
        
        wp_enqueue_style(
            'speedx-google-fonts',
            add_query_arg( $query_args, 'https://fonts.googleapis.com/css' ),
            [],
            null
        );
    }
    
    /**
     * Get font family from options
     *
     * @return string Font family name
     */
    private function get_font_family(): string {
        if ( function_exists( 'redux' ) ) {
            return redux()->get_option( 'speedx_options', 'typography_body_font_family', 'Inter' );
        }
        return 'Inter';
    }
    
    /**
     * Get font weights from options
     *
     * @return string Comma-separated font weights
     */
    private function get_font_weights(): string {
        if ( function_exists( 'redux' ) ) {
            $weights = redux()->get_option( 'speedx_options', 'typography_body_font_weights', [ '400', '500', '600', '700' ] );
            if ( is_array( $weights ) ) {
                return implode( ',', $weights );
            }
            return $weights;
        }
        return '400,500,600,700';
    }
    
    /**
     * Check if font is a system font
     *
     * @param string $font Font family name
     * @return bool True if system font
     */
    private function is_system_font( string $font ): bool {
        $system_fonts = [
            'Arial',
            'Helvetica',
            'Times New Roman',
            'Georgia',
            'Verdana',
            'Tahoma',
            'Trebuchet MS',
            'Courier New',
            'Palatino Linotype',
            'Arial Black',
            'Impact',
            'Comic Sans MS',
        ];
        
        return in_array( $font, $system_fonts, true );
    }
    
    /**
     * Add custom typography CSS
     *
     * @return void
     */
    public function add_custom_css(): void {
        $css = $this->generate_typography_css();
        
        if ( empty( $css ) ) {
            return;
        }
        
        wp_add_inline_style( 'speedx-style', $css );
    }
    
    /**
     * Generate typography CSS from options
     *
     * @return string CSS rules
     */
    private function generate_typography_css(): string {
        if ( ! function_exists( 'redux' ) ) {
            return '';
        }
        
        $options = redux()->get_option( 'speedx_options', [] );
        $css = '';
        
        // Body typography
        $body_font = $options['typography_body_font_family'] ?? 'Inter';
        $body_size = $options['typography_body_font_size'] ?? '16px';
        $body_weight = $options['typography_body_font_weight'] ?? '400';
        $body_height = $options['typography_body_line_height'] ?? '1.6';
        $body_letter = $options['typography_body_letter_spacing'] ?? 'normal';
        
        $css .= sprintf(
            'body { font-family: %s; font-size: %s; font-weight: %s; line-height: %s; letter-spacing: %s; }',
            esc_html( $this->get_font_stack( $body_font ) ),
            esc_html( $body_size ),
            esc_html( $body_weight ),
            esc_html( $body_height ),
            esc_html( $body_letter )
        );
        
        // Headings typography
        $heading_font = $options['typography_heading_font_family'] ?? $body_font;
        $heading_weight = $options['typography_heading_font_weight'] ?? '600';
        $heading_height = $options['typography_heading_line_height'] ?? '1.3';
        $heading_letter = $options['typography_heading_letter_spacing'] ?? '-0.02em';
        
        $css .= sprintf(
            'h1, h2, h3, h4, h5, h6 { font-family: %s; font-weight: %s; line-height: %s; letter-spacing: %s; }',
            esc_html( $this->get_font_stack( $heading_font ) ),
            esc_html( $heading_weight ),
            esc_html( $heading_height ),
            esc_html( $heading_letter )
        );
        
        // Heading sizes
        $h1_size = $options['typography_h1_font_size'] ?? '2.5rem';
        $h2_size = $options['typography_h2_font_size'] ?? '2rem';
        $h3_size = $options['typography_h3_font_size'] ?? '1.75rem';
        $h4_size = $options['typography_h4_font_size'] ?? '1.5rem';
        $h5_size = $options['typography_h5_font_size'] ?? '1.25rem';
        $h6_size = $options['typography_h6_font_size'] ?? '1rem';
        
        $css .= sprintf( 'h1 { font-size: %s; }', esc_html( $h1_size ) );
        $css .= sprintf( 'h2 { font-size: %s; }', esc_html( $h2_size ) );
        $css .= sprintf( 'h3 { font-size: %s; }', esc_html( $h3_size ) );
        $css .= sprintf( 'h4 { font-size: %s; }', esc_html( $h4_size ) );
        $css .= sprintf( 'h5 { font-size: %s; }', esc_html( $h5_size ) );
        $css .= sprintf( 'h6 { font-size: %s; }', esc_html( $h6_size ) );
        
        return $css;
    }
    
    /**
     * Get font stack with fallbacks
     *
     * @param string $font Primary font
     * @return string Font stack CSS
     */
    private function get_font_stack( string $font ): string {
        if ( $this->is_system_font( $font ) ) {
            return $font;
        }
        
        return sprintf( '"%s", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif', $font );
    }
    
    /**
     * Add body classes for typography
     *
     * @param array $classes Existing body classes
     * @return array Modified body classes
     */
    public function add_body_classes( array $classes ): array {
        $font_family = $this->get_font_family();
        
        if ( $this->is_system_font( $font_family ) ) {
            $classes[] = 'speedx-system-font';
        } else {
            $classes[] = 'speedx-google-font';
        }
        
        $classes[] = 'speedx-font-' . sanitize_title( $font_family );
        
        return $classes;
    }
    
    /**
     * Add typography settings section to Redux Framework
     *
     * @param array $sections Existing sections
     * @return array Modified sections
     */
    public function add_settings_section( array $sections ): array {
        $sections[] = [
            'id'     => 'typography_section',
            'title'  => __( 'Typography', 'speedx' ),
            'icon'   => 'el el-font',
            'fields' => [
                [
                    'id'       => 'typography_info',
                    'type'     => 'info',
                    'notice'   => true,
                    'style'    => 'info',
                    'title'    => __( 'Typography Settings', 'speedx' ),
                    'desc'     => __( 'Configure fonts, sizes, and spacing for your theme.', 'speedx' ),
                ],
                [
                    'id'       => 'typography_body_font_family',
                    'type'     => 'select',
                    'title'    => __( 'Body Font Family', 'speedx' ),
                    'options'  => $this->get_google_fonts_list(),
                    'default'  => 'Inter',
                ],
                [
                    'id'       => 'typography_body_font_weights',
                    'type'     => 'checkbox',
                    'title'    => __( 'Body Font Weights', 'speedx' ),
                    'options'  => [
                        '300' => '300 (Light)',
                        '400' => '400 (Regular)',
                        '500' => '500 (Medium)',
                        '600' => '600 (Semi-Bold)',
                        '700' => '700 (Bold)',
                        '800' => '800 (Extra-Bold)',
                    ],
                    'default'  => [ '400', '500', '600', '700' ],
                ],
                [
                    'id'       => 'typography_body_font_size',
                    'type'     => 'spinner',
                    'title'    => __( 'Body Font Size', 'speedx' ),
                    'min'      => '12',
                    'max'      => '24',
                    'step'     => '1',
                    'default'  => '16',
                    'units'    => 'px',
                ],
                [
                    'id'       => 'typography_body_line_height',
                    'type'     => 'slider',
                    'title'    => __( 'Body Line Height', 'speedx' ),
                    'min'      => '1',
                    'max'      => '3',
                    'step'     => '0.1',
                    'default'  => '1.6',
                ],
                [
                    'id'       => 'typography_heading_font_family',
                    'type'     => 'select',
                    'title'    => __( 'Heading Font Family', 'speedx' ),
                    'options'  => $this->get_google_fonts_list(),
                    'default'  => 'Inter',
                ],
                [
                    'id'       => 'typography_heading_font_weight',
                    'type'     => 'select',
                    'title'    => __( 'Heading Font Weight', 'speedx' ),
                    'options'  => [
                        '400' => '400 (Regular)',
                        '500' => '500 (Medium)',
                        '600' => '600 (Semi-Bold)',
                        '700' => '700 (Bold)',
                        '800' => '800 (Extra-Bold)',
                    ],
                    'default'  => '600',
                ],
                [
                    'id'       => 'typography_heading_line_height',
                    'type'     => 'slider',
                    'title'    => __( 'Heading Line Height', 'speedx' ),
                    'min'      => '1',
                    'max'      => '2',
                    'step'     => '0.05',
                    'default'  => '1.3',
                ],
                [
                    'id'       => 'typography_h1_font_size',
                    'type'     => 'spinner',
                    'title'    => __( 'H1 Font Size', 'speedx' ),
                    'min'      => '1.5',
                    'max'      => '5',
                    'step'     => '0.1',
                    'default'  => '2.5',
                    'units'    => 'rem',
                ],
                [
                    'id'       => 'typography_h2_font_size',
                    'type'     => 'spinner',
                    'title'    => __( 'H2 Font Size', 'speedx' ),
                    'min'      => '1.5',
                    'max'      => '4',
                    'step'     => '0.1',
                    'default'  => '2',
                    'units'    => 'rem',
                ],
                [
                    'id'       => 'typography_h3_font_size',
                    'type'     => 'spinner',
                    'title'    => __( 'H3 Font Size', 'speedx' ),
                    'min'      => '1.25',
                    'max'      => '3',
                    'step'     => '0.1',
                    'default'  => '1.75',
                    'units'    => 'rem',
                ],
            ],
        ];
        
        return $sections;
    }
    
    /**
     * Get list of Google Fonts
     *
     * @return array Array of font names
     */
    private function get_google_fonts_list(): array {
        return [
            'Inter' => 'Inter',
            'Roboto' => 'Roboto',
            'Open Sans' => 'Open Sans',
            'Lato' => 'Lato',
            'Montserrat' => 'Montserrat',
            'Poppins' => 'Poppins',
            'Raleway' => 'Raleway',
            'Nunito' => 'Nunito',
            'Merriweather' => 'Merriweather',
            'Playfair Display' => 'Playfair Display',
            'Oswald' => 'Oswald',
            'Source Sans Pro' => 'Source Sans Pro',
            'Ubuntu' => 'Ubuntu',
            'Cabin' => 'Cabin',
            'Rubik' => 'Rubik',
        ];
    }
}
