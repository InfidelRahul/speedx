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

namespace SpeedX;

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
        
        // Builder module
        $builder_class = '\\SpeedX\\Modules\\Builder\\Builder';
        if ( class_exists( $builder_class ) ) {
            $builder_instance = new $builder_class();
            if ( method_exists( $builder_instance, 'init' ) ) {
                $builder_instance->init();
                self::$modules['Builder'] = $builder_instance;
            }
        }
        
        // Builder Renderer
        $renderer_class = '\\SpeedX\\Modules\\Builder\\Renderer';
        if ( class_exists( $renderer_class ) ) {
            $renderer_instance = new $renderer_class();
            if ( method_exists( $renderer_instance, 'init' ) ) {
                $renderer_instance->init();
                self::$modules['BuilderRenderer'] = $renderer_instance;
            }
        }
        
        // AJAX Handler module
        $ajax_class = '\\SpeedX\\Modules\\Ajax\\AjaxHandler';
        if ( class_exists( $ajax_class ) ) {
            $ajax_instance = new $ajax_class();
            if ( method_exists( $ajax_instance, 'init' ) ) {
                $ajax_instance->init();
                self::$modules['AjaxHandler'] = $ajax_instance;
            }
        }
        
        // REST API module
        $api_class = '\\SpeedX\\Modules\\Api\\RestApi';
        if ( class_exists( $api_class ) ) {
            $api_instance = new $api_class();
            if ( method_exists( $api_instance, 'init' ) ) {
                $api_instance->init();
                self::$modules['RestApi'] = $api_instance;
            }
        }
        
        // Frontend Edit module
        $frontend_edit_class = '\\SpeedX\\Modules\\FrontendEdit\\FrontendEdit';
        if ( class_exists( $frontend_edit_class ) ) {
            $frontend_edit_instance = new $frontend_edit_class();
            if ( method_exists( $frontend_edit_instance, 'init' ) ) {
                $frontend_edit_instance->init();
                self::$modules['FrontendEdit'] = $frontend_edit_instance;
            }
        }
        
        // Accessibility module
        $accessibility_class = '\\SpeedX\\Modules\\Accessibility\\Accessibility';
        if ( class_exists( $accessibility_class ) ) {
            $accessibility_instance = new $accessibility_class();
            if ( method_exists( $accessibility_instance, 'init' ) ) {
                $accessibility_instance->init();
                self::$modules['Accessibility'] = $accessibility_instance;
            }
        }
        
        // Performance module
        $performance_class = '\\SpeedX\\Modules\\Performance\\Performance';
        if ( class_exists( $performance_class ) ) {
            $performance_instance = new $performance_class();
            if ( method_exists( $performance_instance, 'init' ) ) {
                $performance_instance->init();
                self::$modules['Performance'] = $performance_instance;
            }
        }
        
        // WooCommerce module
        $woocommerce_class = '\\SpeedX\\Modules\\WooCommerce\\WooCommerce';
        if ( class_exists( $woocommerce_class ) ) {
            $woocommerce_instance = new $woocommerce_class();
            if ( method_exists( $woocommerce_instance, 'init' ) ) {
                $woocommerce_instance->init();
                self::$modules['WooCommerce'] = $woocommerce_instance;
            }
        }

        // Blog module
        $blog_class = '\\SpeedX\\Modules\\Blog\\Blog';
        if ( class_exists( $blog_class ) ) {
            $blog_instance = new $blog_class();
            if ( method_exists( $blog_instance, 'init' ) ) {
                $blog_instance->init();
                self::$modules['Blog'] = $blog_instance;
            }
        }

        // Single Post module
        $single_class = '\\SpeedX\\Modules\\Single\\Single';
        if ( class_exists( $single_class ) ) {
            $single_instance = new $single_class();
            if ( method_exists( $single_instance, 'init' ) ) {
                $single_instance->init();
                self::$modules['Single'] = $single_instance;
            }
        }

        // Sidebar module
        $sidebar_class = '\\SpeedX\\Modules\\Sidebar\\Sidebar';
        if ( class_exists( $sidebar_class ) ) {
            $sidebar_instance = new $sidebar_class();
            if ( method_exists( $sidebar_instance, 'init' ) ) {
                $sidebar_instance->init();
                self::$modules['Sidebar'] = $sidebar_instance;
            }
        }

        // Redux Options module
        $redux_class = '\\SpeedX\\Modules\\Options\\ReduxConfig';
        if ( class_exists( $redux_class ) ) {
            $redux_instance = new $redux_class();
            if ( method_exists( $redux_instance, 'init' ) ) {
                $redux_instance::init();
                self::$modules['ReduxOptions'] = $redux_instance;
            }
        }

        // Blocks module
        $blocks_class = '\\SpeedX\\Modules\\Blocks\\BlockRegistrar';
        if ( class_exists( $blocks_class ) ) {
            $blocks_instance = new $blocks_class();
            if ( method_exists( $blocks_instance, 'init' ) ) {
                $blocks_instance->init();
                self::$modules['Blocks'] = $blocks_instance;
            }
        }

        // Customizer module (Prompt-17)
        $customizer_class = '\\SpeedX\\Modules\\Customizer\\Customizer';
        if ( class_exists( $customizer_class ) ) {
            $customizer_instance = new $customizer_class();
            if ( method_exists( $customizer_instance, 'init' ) ) {
                $customizer_instance->init();
                self::$modules['Customizer'] = $customizer_instance;
            }
        }

        // Forms module (Prompt-22)
        $forms_class = '\\SpeedX\\Modules\\Forms\\FormHandler';
        if ( class_exists( $forms_class ) ) {
            $forms_instance = new $forms_class();
            if ( method_exists( $forms_instance, 'init' ) ) {
                $forms_instance->init();
                self::$modules['Forms'] = $forms_instance;
            }
        }

        // Social Media module (Prompt-24)
        $social_class = '\\SpeedX\\Modules\\Social\\Social';
        if ( class_exists( $social_class ) ) {
            $social_instance = new $social_class();
            if ( method_exists( $social_instance, 'init' ) ) {
                $social_instance->init();
                self::$modules['Social'] = $social_instance;
            }
        }

        // Register Social Widgets
        add_action('widgets_init', function() {
            $follow_widget_class = '\\SpeedX\\Modules\\Social\\FollowWidgets';
            if ( class_exists( $follow_widget_class ) ) {
                register_widget( $follow_widget_class );
            }
        });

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
