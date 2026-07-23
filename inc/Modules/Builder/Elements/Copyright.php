<?php
/**
 * Copyright Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * Copyright Element Class
 */
class Copyright implements ElementInterface {
    
    public function get_type() {
        return 'Copyright';
    }
    
    public function get_label() {
        return __( 'Copyright', 'speedx' );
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
        return '<div class="speedx-Copyright">Copyright Element</div>';
    }
}
