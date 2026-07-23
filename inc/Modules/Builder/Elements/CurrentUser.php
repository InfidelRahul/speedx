<?php
/**
 * CurrentUser Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * CurrentUser Element Class
 */
class CurrentUser implements ElementInterface {
    
    public function get_type() {
        return 'CurrentUser';
    }
    
    public function get_label() {
        return __( 'CurrentUser', 'speedx' );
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
        return '<div class="speedx-CurrentUser">CurrentUser Element</div>';
    }
}
