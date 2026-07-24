<?php
/**
 * Asset Loader for Advanced Script Management
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Optimization;

/**
 * Class AssetLoader
 *
 * Handles deferring, async loading, and critical CSS injection.
 */
class AssetLoader {

    /**
     * Initialize asset loading strategies.
     */
    public function init(): void {
        add_action('wp_enqueue_scripts', [$this, 'register_critical_assets'], 5);
        add_filter('script_loader_tag', [$this, 'async_script_loading'], 20, 3);
    }

    /**
     * Register critical assets for preloading.
     */
    public function register_critical_assets(): void {
        // Preload critical CSS if available
        $critical_css = get_template_directory() . '/assets/css/critical.css';
        if (file_exists($critical_css)) {
            // In a real scenario, we'd inline this or preload the URL
            // For now, we just ensure the main style is loaded early
        }

        // Defer non-critical CSS loading logic could go here via JS
    }

    /**
     * Add async attribute to specific scripts.
     *
     * @param string $tag    Script tag.
     * @param string $handle Script handle.
     * @param string $src    Script source.
     * @return string
     */
    public function async_script_loading(string $tag, string $handle, string $src): string {
        $async_handles = ['speedx-analytics', 'speedx-maps']; // Example handles

        if (in_array($handle, $async_handles, true)) {
            return str_replace(' src', ' async="async" src', $tag);
        }

        return $tag;
    }
}
