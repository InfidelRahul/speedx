<?php
/**
 * Bootstrap Class for SpeedX Theme
 *
 * Initializes the theme, loads modules, and sets up the module architecture.
 * Each feature is implemented as a class with a register() method.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace Neomorph;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Main Bootstrap class
 */
class Bootstrap {

    /**
     * Array of loaded module instances
     *
     * @var array
     */
    private static $modules = [];

    /**
     * Initialize the theme
     *
     * @return void
     */
    public static function init() {
        // Load helper functions first
        self::load_helpers();

        // Register and initialize core modules
        self::register_modules();

        /**
         * Fires after the theme has been initialized
         *
         * @since 1.0.0
         */
        do_action( 'speedx_initialized' );
    }

    /**
     * Load helper functions
     *
     * @return void
     */
    private static function load_helpers() {
        require_once SPEEDX_INC_DIR . '/helpers.php';
    }

    /**
     * Register and initialize all theme modules
     *
     * @return void
     */
    private static function register_modules() {
        // Core modules
        $core_modules = [
            'Setup',
            'DarkMode',
            'Typography',
            'Colors',
        ];

        foreach ( $core_modules as $module_name ) {
            $class_name = '\\SpeedX\\Modules\\Core\\' . $module_name;
            if ( class_exists( $class_name ) ) {
                $instance = new $class_name();
                if ( method_exists( $instance, 'init' ) ) {
                    $instance->init();
                    self::$modules[ $module_name ] = $instance;
                }
            }
        }

        /**
         * Filter the list of registered modules
         *
         * @param array $modules Array of module instances
         * @since 1.0.0
         */
        self::$modules = apply_filters( 'speedx_modules', self::$modules );
    }

    /**
     * Get a registered module instance
     *
     * @param string $name The module name.
     * @return object|null The module instance or null if not found
     */
    public static function get_module( $name ) {
        return isset( self::$modules[ $name ] ) ? self::$modules[ $name ] : null;
    }

    /**
     * Get all registered modules
     *
     * @return array Array of module instances
     */
    public static function get_modules() {
        return self::$modules;
    }
}
