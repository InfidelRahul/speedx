<?php
/**
 * Text Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * Text Element Class
 */
class Text implements ElementInterface {
    
    public function get_type() {
        return 'Text';
    }
    
    public function get_label() {
        return __( 'Text', 'speedx' );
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
        return '<div class="speedx-Text">Text Element</div>';
    }
}
