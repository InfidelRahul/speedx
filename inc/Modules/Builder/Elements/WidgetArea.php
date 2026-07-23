<?php
/**
 * WidgetArea Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * WidgetArea Element Class
 */
class WidgetArea implements ElementInterface {
    
    public function get_type() {
        return 'WidgetArea';
    }
    
    public function get_label() {
        return __( 'WidgetArea', 'speedx' );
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
        return '<div class="speedx-WidgetArea">WidgetArea Element</div>';
    }
}
