<?php
/**
 * Spacer Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * Spacer Element Class
 */
class Spacer implements ElementInterface {
    
    public function get_type() {
        return 'Spacer';
    }
    
    public function get_label() {
        return __( 'Spacer', 'speedx' );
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
        return '<div class="speedx-Spacer">Spacer Element</div>';
    }
}
