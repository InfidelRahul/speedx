<?php
/**
 * Html Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * Html Element Class
 */
class Html implements ElementInterface {
    
    public function get_type() {
        return 'Html';
    }
    
    public function get_label() {
        return __( 'Html', 'speedx' );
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
        return '<div class="speedx-Html">Html Element</div>';
    }
}
