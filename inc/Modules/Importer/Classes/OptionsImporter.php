<?php
/**
 * Options Importer for Demo Data
 * 
 * Imports Redux Framework options and widget configurations.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Importer\Classes;

class OptionsImporter {
    
    /**
     * Import theme options and widgets
     */
    public function import() {
        $this->import_redux_options();
        $this->import_widgets();
        $this->import_menus();
    }
    
    /**
     * Import Redux Framework options
     */
    private function import_redux_options() {
        $options_file = SPEEDX_PATH . 'inc/Modules/Importer/demo-options.json';
        
        if ( ! file_exists( $options_file ) ) {
            return;
        }
        
        $options_json = file_get_contents( $options_file );
        $options = json_decode( $options_json, true );
        
        if ( ! is_array( $options ) ) {
            return;
        }
        
        // Import each option
        foreach ( $options as $key => $value ) {
            update_option( $key, $value );
        }
    }
    
    /**
     * Import widget configurations
     */
    private function import_widgets() {
        $widgets_file = SPEEDX_PATH . 'inc/Modules/Importer/demo-widgets.json';
        
        if ( ! file_exists( $widgets_file ) ) {
            return;
        }
        
        $widgets_json = file_get_contents( $widgets_file );
        $widgets_data = json_decode( $widgets_json, true );
        
        if ( ! is_array( $widgets_data ) ) {
            return;
        }
        
        // Get current sidebars
        $sidebars_widgets = get_option( 'sidebars_widgets', [] );
        
        // Merge with imported data
        if ( isset( $widgets_data['sidebars_widgets'] ) ) {
            foreach ( $widgets_data['sidebars_widgets'] as $sidebar_id => $widget_ids ) {
                if ( 'wp_inactive_widgets' === $sidebar_id ) {
                    continue;
                }
                $sidebars_widgets[ $sidebar_id ] = $widget_ids;
            }
        }
        
        update_option( 'sidebars_widgets', $sidebars_widgets );
        
        // Import individual widget options
        if ( isset( $widgets_data['widget_instances'] ) ) {
            foreach ( $widgets_data['widget_instances'] as $widget_type => $instances ) {
                $option_name = "widget_{$widget_type}";
                $current_instances = get_option( $option_name, [] );
                
                foreach ( $instances as $instance_id => $instance_data ) {
                    $current_instances[ $instance_id ] = $instance_data;
                }
                
                update_option( $option_name, $current_instances );
            }
        }
    }
    
    /**
     * Import menu locations
     */
    private function import_menus() {
        $menus_file = SPEEDX_PATH . 'inc/Modules/Importer/demo-menus.json';
        
        if ( ! file_exists( $menus_file ) ) {
            return;
        }
        
        $menus_json = file_get_contents( $menus_file );
        $menus_data = json_decode( $menus_json, true );
        
        if ( ! is_array( $menus_data ) ) {
            return;
        }
        
        // Set menu locations
        if ( isset( $menus_data['locations'] ) ) {
            set_theme_mod( 'nav_menu_locations', $menus_data['locations'] );
        }
    }
}
