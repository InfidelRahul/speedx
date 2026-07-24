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
            'DynamicCSS',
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
        
        // Header Builder Admin UI
        $header_builder_admin_class = '\\SpeedX\\Modules\\Builder\\Admin\\HeaderBuilderAdmin';
        if ( class_exists( $header_builder_admin_class ) ) {
            $header_builder_admin_instance = new $header_builder_admin_class();
            if ( method_exists( $header_builder_admin_instance, 'init' ) ) {
                $header_builder_admin_instance->init();
                self::$modules['HeaderBuilderAdmin'] = $header_builder_admin_instance;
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

        // Search module (Prompt-25)
        $search_class = '\\SpeedX\\Modules\\Search\\Search';
        if ( class_exists( $search_class ) ) {
            $search_instance = new $search_class();
            if ( method_exists( $search_instance, 'init' ) ) {
                $search_instance->init();
                self::$modules['Search'] = $search_instance;
            }
        }

        // I18n & RTL module (Prompt-18)
        $i18n_class = '\\SpeedX\\Modules\\I18n\\I18n';
        if ( class_exists( $i18n_class ) ) {
            $i18n_instance = new $i18n_class();
            if ( method_exists( $i18n_instance, 'init' ) ) {
                $i18n_instance->init();
                self::$modules['I18n'] = $i18n_instance;
            }
        }

        // Security module (Prompt-19)
        $security_class = '\\SpeedX\\Modules\\Security\\Security';
        if ( class_exists( $security_class ) ) {
            $security_instance = new $security_class();
            if ( method_exists( $security_instance, 'init' ) ) {
                $security_instance->init();
                self::$modules['Security'] = $security_instance;
            }
        }

        // SEO module (Prompt-20)
        $seo_class = '\\SpeedX\\Modules\\SEO\\SEO';
        if ( class_exists( $seo_class ) ) {
            $seo_instance = new $seo_class();
            if ( method_exists( $seo_instance, 'init' ) ) {
                $seo_instance->init();
                self::$modules['SEO'] = $seo_instance;
            }
        }

        // ACF Integration module (Prompt-21)
        $acf_class = '\\SpeedX\\Modules\\ACF\\ACF_Integration';
        if ( class_exists( $acf_class ) ) {
            $acf_instance = new $acf_class();
            if ( method_exists( $acf_instance, 'init' ) ) {
                $acf_instance->init();
                self::$modules['ACF'] = $acf_instance;
            }
        }

        // Analytics module (Prompt-23)
        $analytics_class = '\\SpeedX\\Modules\\Analytics\\Analytics';
        if ( class_exists( $analytics_class ) ) {
            $analytics_instance = new $analytics_class();
            if ( method_exists( $analytics_instance, 'init' ) ) {
                $analytics_instance->init();
                self::$modules['Analytics'] = $analytics_instance;
            }
        }

        // Importer module (Prompt-14)
        $importer_class = '\\SpeedX\\Modules\\Importer\\Importer';
        if ( class_exists( $importer_class ) ) {
            $importer_instance = new $importer_class();
            if ( method_exists( $importer_instance, 'init' ) ) {
                $importer_instance->init();
                self::$modules['Importer'] = $importer_instance;
            }
        }

        // Templates Library module (Prompt-16)
        $templates_class = '\\SpeedX\\Modules\\Templates\\TemplatesLibrary';
        if ( class_exists( $templates_class ) ) {
            $templates_instance = new $templates_class();
            if ( method_exists( $templates_instance, 'init' ) ) {
                $templates_instance->init();
                self::$modules['Templates'] = $templates_instance;
            }
        }

        // Optimization module (Prompt-26)
        $optimization_class = '\\SpeedX\\Modules\\Optimization\\Optimization';
        if ( class_exists( $optimization_class ) ) {
            $optimization_instance = new $optimization_class();
            if ( method_exists( $optimization_instance, 'init' ) ) {
                $optimization_instance->init();
                self::$modules['Optimization'] = $optimization_instance;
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
