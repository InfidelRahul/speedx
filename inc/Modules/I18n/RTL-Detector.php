<?php
/**
 * RTL Detector Module
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\I18n;

/**
 * Class RTL_Detector
 *
 * Detects RTL language and applies appropriate styles.
 */
class RTL_Detector {

    /**
     * Initialize the module.
     *
     * @since 1.0.0
     */
    public function init(): void {
        add_filter('body_class', [$this, 'add_rtl_body_class']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_rtl_styles']);
        add_action('enqueue_block_editor_assets', [$this, 'enqueue_editor_rtl_styles']);
    }

    /**
     * Add RTL class to body if needed.
     *
     * @param array $classes Existing body classes.
     * @return array Modified classes.
     * @since 1.0.0
     */
    public function add_rtl_body_class(array $classes): array {
        if (is_rtl()) {
            $classes[] = 'rtl';
            $classes[] = 'speedx-rtl';
        }
        return $classes;
    }

    /**
     * Enqueue RTL stylesheet if needed.
     *
     * @since 1.0.0
     */
    public function enqueue_rtl_styles(): void {
        if (is_rtl()) {
            wp_enqueue_style(
                'speedx-rtl',
                get_template_directory_uri() . '/assets/css/rtl.css',
                ['speedx-style'],
                wp_get_theme()->get('Version')
            );
        }
    }

    /**
     * Enqueue RTL styles for block editor.
     *
     * @since 1.0.0
     */
    public function enqueue_editor_rtl_styles(): void {
        if (is_rtl()) {
            wp_enqueue_style(
                'speedx-editor-rtl',
                get_template_directory_uri() . '/assets/css/rtl.css',
                [],
                wp_get_theme()->get('Version')
            );
        }
    }
}
