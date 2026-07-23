<?php
/**
 * Button Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * Button Element Class
 */
class Button implements ElementInterface {
    
    public function get_type() {
        return 'Button';
    }
    
    public function get_label() {
        return __( 'Button', 'speedx' );
    }
    
    public function get_icon() {
        return 'dashicons-admin-generic';
    }
    
    public function get_default_settings() {
        return [];
    }
    
    public function get_settings_fields() {
        return [];
    }
    
    public function render( $settings = [] ) {
        return '<div class="speedx-Button">Button Element</div>';
    }
}
