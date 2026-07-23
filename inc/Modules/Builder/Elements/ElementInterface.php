<?php
/**
 * Element Interface - Contract for all builder elements
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * ElementInterface
 * 
 * Defines the contract that all builder elements must implement
 */
interface ElementInterface {
    
    /**
     * Get the element type/slug
     * 
     * @return string
     */
    public function get_type();
    
    /**
     * Get the element display label
     * 
     * @return string
     */
    public function get_label();
    
    /**
     * Get the element icon (Dashicon class or SVG)
     * 
     * @return string
     */
    public function get_icon();
    
    /**
     * Get default settings for the element
     * 
     * @return array
     */
    public function get_default_settings();
    
    /**
     * Get settings fields configuration for the element
     * 
     * @return array
     */
    public function get_settings_fields();
    
    /**
     * Render the element on frontend
     * 
     * @param array $settings Element settings
     * @return string HTML output
     */
    public function render( $settings = [] );
}
