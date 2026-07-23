<?php
/**
 * Advanced Custom Fields (ACF) Integration
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\ACF;

/**
 * Class ACF_Integration
 *
 * Handles seamless integration with the ACF plugin.
 */
class ACF_Integration {

    /**
     * Initialize the module.
     */
    public function init(): void {
        // Check if ACF is active
        if ( ! class_exists( 'ACF' ) ) {
            return;
        }

        add_action( 'after_setup_theme', [ $this, 'register_acf_settings' ] );
        add_filter( 'acf/settings/save_json', [ $this, 'json_save_point' ] );
        add_filter( 'acf/settings/load_json', [ $this, 'json_load_points' ] );
        
        // Enqueue frontend assets for ACF blocks
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
    }

    /**
     * Register ACF path settings.
     */
    public function register_acf_settings(): void {
        // Enable JSON sync
        acf_update_setting( 'save_json', get_stylesheet_directory() . '/inc/Modules/ACF/field-groups-json' );
        acf_update_setting( 'load_json', [ get_stylesheet_directory() . '/inc/Modules/ACF/field-groups-json' ] );
    }

    /**
     * Customize the save point for ACF field groups.
     *
     * @param string $path The default save path.
     * @return string
     */
    public function json_save_point( string $path ): string {
        return get_stylesheet_directory() . '/inc/Modules/ACF/field-groups-json';
    }

    /**
     * Add custom load points for ACF field groups.
     *
     * @param array $paths The default load paths.
     * @return array
     */
    public function json_load_points( array $paths ): array {
        unset( $paths[0] );
        $paths[] = get_stylesheet_directory() . '/inc/Modules/ACF/field-groups-json';
        return $paths;
    }

    /**
     * Enqueue frontend assets for ACF blocks.
     */
    public function enqueue_frontend_assets(): void {
        wp_enqueue_style(
            'speedx-acf-frontend',
            get_template_directory_uri() . '/assets/css/acf-frontend.css',
            [],
            '1.0.0'
        );

        wp_enqueue_script(
            'speedx-acf-frontend',
            get_template_directory_uri() . '/assets/js/acf-frontend.js',
            [ 'jquery' ],
            '1.0.0',
            true
        );
    }
}
