<?php
/**
 * Logo Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * Logo Element Class
 */
class Logo implements ElementInterface {
    
    public function get_type() {
        return 'logo';
    }
    
    public function get_label() {
        return __( 'Logo', 'speedx' );
    }
    
    public function get_icon() {
        return 'dashicons-images-alt2';
    }
    
    public function get_default_settings() {
        return [
            'width'      => '',
            'height'     => '',
            'linkToHome' => true,
        ];
    }
    
    public function get_settings_fields() {
        return [
            [
                'id'      => 'width',
                'type'    => 'text',
                'label'   => __( 'Width (px)', 'speedx' ),
                'default' => '',
            ],
            [
                'id'      => 'height',
                'type'    => 'text',
                'label'   => __( 'Height (px)', 'speedx' ),
                'default' => '',
            ],
            [
                'id'      => 'linkToHome',
                'type'    => 'switch',
                'label'   => __( 'Link to Home', 'speedx' ),
                'default' => true,
            ],
        ];
    }
    
    public function render( $settings = [] ) {
        $defaults = $this->get_default_settings();
        $settings = wp_parse_args( $settings, $defaults );
        
        $custom_logo_id = get_theme_mod( 'custom_logo' );
        
        if ( ! $custom_logo_id ) {
            return '';
        }
        
        $image_attrs = [];
        
        if ( ! empty( $settings['width'] ) ) {
            $image_attrs['width'] = esc_attr( $settings['width'] );
        }
        
        if ( ! empty( $settings['height'] ) ) {
            $image_attrs['height'] = esc_attr( $settings['height'] );
        }
        
        $logo_html = wp_get_attachment_image( $custom_logo_id, 'full', false, $image_attrs );
        
        if ( $settings['linkToHome'] ) {
            $logo_html = '<a href="' . esc_url( home_url( '/' ) ) . '" class="speedx-logo-link">' . $logo_html . '</a>';
        }
        
        return '<div class="speedx-logo">' . $logo_html . '</div>';
    }
}
