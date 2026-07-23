<?php
/**
 * SiteTitle Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * SiteTitle Element Class
 */
class SiteTitle implements ElementInterface {
    
    public function get_type() {
        return 'siteTitle';
    }
    
    public function get_label() {
        return __( 'Site Title', 'speedx' );
    }
    
    public function get_icon() {
        return 'dashicons-editor-textcolor';
    }
    
    public function get_default_settings() {
        return [
            'tag'       => 'h1',
            'linkToHome' => true,
        ];
    }
    
    public function get_settings_fields() {
        return [
            [
                'id'      => 'tag',
                'type'    => 'select',
                'label'   => __( 'HTML Tag', 'speedx' ),
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'div' => 'DIV',
                    'p' => 'P',
                ],
                'default' => 'h1',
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
        
        $tag = sanitize_text_field( $settings['tag'] );
        $site_name = get_bloginfo( 'name' );
        
        if ( empty( $site_name ) ) {
            return '';
        }
        
        $content = esc_html( $site_name );
        
        if ( $settings['linkToHome'] ) {
            $content = '<a href="' . esc_url( home_url( '/' ) ) . '">' . $content . '</a>';
        }
        
        return '<' . $tag . ' class="speedx-site-title">' . $content . '</' . $tag . '>';
    }
}
