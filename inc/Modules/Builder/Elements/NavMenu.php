<?php
/**
 * NavMenu Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * NavMenu Element Class
 */
class NavMenu implements ElementInterface {
    
    public function get_type() {
        return 'navMenu';
    }
    
    public function get_label() {
        return __( 'Navigation Menu', 'speedx' );
    }
    
    public function get_icon() {
        return 'dashicons-menu';
    }
    
    public function get_default_settings() {
        return [
            'menuLocation'   => 'primary',
            'menuId'         => '',
            'containerClass' => 'speedx-nav-container',
            'menuClass'      => 'speedx-menu',
        ];
    }
    
    public function get_settings_fields() {
        // Get registered menus
        $menus = get_registered_nav_menus();
        $menu_options = [];
        
        if ( $menus ) {
            foreach ( $menus as $location => $description ) {
                $menu_options[ $location ] = $description;
            }
        }
        
        // Get actual menus
        $all_menus = wp_get_nav_menus();
        $menu_id_options = [ '' => __( 'Select by location', 'speedx' ) ];
        
        foreach ( $all_menus as $menu ) {
            $menu_id_options[ $menu->term_id ] = $menu->name;
        }
        
        return [
            [
                'id'      => 'menuLocation',
                'type'    => 'select',
                'label'   => __( 'Menu Location', 'speedx' ),
                'options' => $menu_options,
                'default' => 'primary',
            ],
            [
                'id'      => 'menuId',
                'type'    => 'select',
                'label'   => __( 'Specific Menu (optional)', 'speedx' ),
                'options' => $menu_id_options,
                'default' => '',
            ],
            [
                'id'      => 'containerClass',
                'type'    => 'text',
                'label'   => __( 'Container Class', 'speedx' ),
                'default' => 'speedx-nav-container',
            ],
            [
                'id'      => 'menuClass',
                'type'    => 'text',
                'label'   => __( 'Menu Class', 'speedx' ),
                'default' => 'speedx-menu',
            ],
        ];
    }
    
    public function render( $settings = [] ) {
        $defaults = $this->get_default_settings();
        $settings = wp_parse_args( $settings, $defaults );
        
        $args = [
            'container_class' => sanitize_html_class( $settings['containerClass'] ),
            'menu_class'      => sanitize_html_class( $settings['menuClass'] ),
            'container'       => 'nav',
            'fallback_cb'     => false,
        ];
        
        if ( ! empty( $settings['menuId'] ) ) {
            $args['menu'] = absint( $settings['menuId'] );
        } else {
            $args['theme_location'] = sanitize_text_field( $settings['menuLocation'] );
        }
        
        ob_start();
        wp_nav_menu( $args );
        return ob_get_clean();
    }
}
