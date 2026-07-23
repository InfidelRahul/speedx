<?php
/**
 * Builder Module - Main orchestrator for Header/Footer Builder
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder;

use SpeedX\Modules\Builder\Renderer;

/**
 * Builder Class
 * 
 * Handles custom post types, admin UI, and REST API integration
 * for the header/footer builder system.
 */
class Builder {
    
    /**
     * Post type slug
     */
    const POST_TYPE = 'speedx_builder';
    
    /**
     * Meta key for builder data
     */
    const META_KEY = '_speedx_builder_data';
    
    /**
     * Initialize the module
     */
    public function init() {
        add_action( 'init', [ $this, 'register_post_type' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
        add_action( 'rest_api_init', [ $this, 'register_rest_routes' ] );
        add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', [ $this, 'custom_columns' ] );
        add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', [ $this, 'custom_column_content' ], 10, 2 );
    }
    
    /**
     * Register custom post type for builder layouts
     */
    public function register_post_type() {
        $labels = [
            'name'               => __( 'Builder Layouts', 'speedx' ),
            'singular_name'      => __( 'Builder Layout', 'speedx' ),
            'add_new'            => __( 'Add New', 'speedx' ),
            'add_new_item'       => __( 'Add New Builder Layout', 'speedx' ),
            'edit_item'          => __( 'Edit Builder Layout', 'speedx' ),
            'new_item'           => __( 'New Builder Layout', 'speedx' ),
            'view_item'          => __( 'View Builder Layout', 'speedx' ),
            'search_items'       => __( 'Search Builder Layouts', 'speedx' ),
            'not_found'          => __( 'No builder layouts found', 'speedx' ),
            'not_found_in_trash' => __( 'No builder layouts found in trash', 'speedx' ),
            'all_items'          => __( 'All Builder Layouts', 'speedx' ),
            'menu_name'          => __( 'Header/Footer Builder', 'speedx' ),
            'parent_item_colon'  => __( 'Parent Layout:', 'speedx' ),
        ];
        
        $args = [
            'labels'             => $labels,
            'public'             => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'menu_icon'          => 'dashicons-layout',
            'capability_type'    => 'post',
            'hierarchical'       => false,
            'supports'           => [ 'title' ],
            'has_archive'        => false,
            'rewrite'            => false,
            'query_var'          => false,
            'show_in_rest'       => true,
            'rest_base'          => 'speedx-builder',
            'rest_controller_class' => 'WP_REST_Posts_Controller',
        ];
        
        register_post_type( self::POST_TYPE, $args );
        
        // Register meta for builder data
        register_meta( self::POST_TYPE, self::META_KEY, [
            'type'              => 'object',
            'description'       => __( 'Builder layout data', 'speedx' ),
            'single'            => true,
            'default'           => [],
            'sanitize_callback' => [ $this, 'sanitize_builder_data' ],
            'show_in_rest'      => [
                'schema' => [
                    'type'                 => 'object',
                    'additionalProperties' => true,
                ],
            ],
        ] );
    }
    
    /**
     * Sanitize builder data
     */
    public function sanitize_builder_data( $data ) {
        if ( ! is_array( $data ) ) {
            return [];
        }
        
        $sanitized = [];
        
        foreach ( $data as $location => $rows ) {
            if ( ! is_array( $rows ) ) {
                continue;
            }
            
            $sanitized[ $location ] = [];
            
            foreach ( $rows as $row ) {
                if ( ! is_array( $row ) || ! isset( $row['columns'] ) ) {
                    continue;
                }
                
                $sanitized_row = [
                    'id'      => sanitize_text_field( $row['id'] ?? uniqid() ),
                    'columns' => [],
                    'settings' => $this->sanitize_row_settings( $row['settings'] ?? [] ),
                ];
                
                foreach ( $row['columns'] as $column ) {
                    if ( ! is_array( $column ) || ! isset( $column['width'] ) ) {
                        continue;
                    }
                    
                    $sanitized_column = [
                        'width'    => absint( $column['width'] ),
                        'elements' => [],
                    ];
                    
                    if ( ! empty( $column['elements'] ) && is_array( $column['elements'] ) ) {
                        foreach ( $column['elements'] as $element ) {
                            if ( ! is_array( $element ) || ! isset( $element['type'] ) ) {
                                continue;
                            }
                            
                            $sanitized_element = [
                                'id'       => sanitize_text_field( $element['id'] ?? uniqid() ),
                                'type'     => sanitize_text_field( $element['type'] ),
                                'settings' => $this->sanitize_element_settings( $element['settings'] ?? [] ),
                            ];
                            
                            $sanitized_column['elements'][] = $sanitized_element;
                        }
                    }
                    
                    $sanitized_row['columns'][] = $sanitized_column;
                }
                
                $sanitized[ $location ][] = $sanitized_row;
            }
        }
        
        return $sanitized;
    }
    
    /**
     * Sanitize row settings
     */
    private function sanitize_row_settings( $settings ) {
        $allowed = [
            'verticalAlign'   => 'sanitize_text_field',
            'horizontalAlign' => 'sanitize_text_field',
            'height'          => 'sanitize_text_field',
            'backgroundColor' => 'sanitize_text_field',
            'textColor'       => 'sanitize_text_field',
            'padding'         => 'sanitize_text_field',
            'margin'          => 'sanitize_text_field',
            'border'          => 'wp_kses_post',
            'cssClass'        => 'sanitize_text_field',
        ];
        
        return $this->sanitize_settings( $settings, $allowed );
    }
    
    /**
     * Sanitize element settings
     */
    private function sanitize_element_settings( $settings ) {
        $allowed = [
            'content'         => 'wp_kses_post',
            'url'             => 'esc_url_raw',
            'target'          => 'sanitize_text_field',
            'label'           => 'sanitize_text_field',
            'icon'            => 'sanitize_text_field',
            'color'           => 'sanitize_text_field',
            'size'            => 'sanitize_text_field',
            'alignment'       => 'sanitize_text_field',
            'widgetId'        => 'sanitize_text_field',
            'html'            => 'wp_kses_post',
            'buttonText'      => 'sanitize_text_field',
            'buttonUrl'       => 'esc_url_raw',
            'buttonStyle'     => 'sanitize_text_field',
            'spacerHeight'    => 'absint',
            'socialLinks'     => [ $this, 'sanitize_social_links' ],
        ];
        
        return $this->sanitize_settings( $settings, $allowed );
    }
    
    /**
     * Sanitize social links
     */
    private function sanitize_social_links( $links ) {
        if ( ! is_array( $links ) ) {
            return [];
        }
        
        $sanitized = [];
        
        foreach ( $links as $link ) {
            if ( ! is_array( $link ) ) {
                continue;
            }
            
            $sanitized[] = [
                'platform' => sanitize_text_field( $link['platform'] ?? '' ),
                'url'      => esc_url_raw( $link['url'] ?? '' ),
                'icon'     => sanitize_text_field( $link['icon'] ?? '' ),
                'label'    => sanitize_text_field( $link['label'] ?? '' ),
            ];
        }
        
        return $sanitized;
    }
    
    /**
     * Generic settings sanitizer
     */
    private function sanitize_settings( $settings, $allowed ) {
        if ( ! is_array( $settings ) ) {
            return [];
        }
        
        $sanitized = [];
        
        foreach ( $settings as $key => $value ) {
            if ( ! isset( $allowed[ $key ] ) ) {
                continue;
            }
            
            $callback = $allowed[ $key ];
            
            if ( is_callable( $callback ) ) {
                $sanitized[ $key ] = call_user_func( $callback, $value );
            } elseif ( is_array( $callback ) ) {
                $sanitized[ $key ] = call_user_func( $callback, $value );
            } else {
                $sanitized[ $key ] = sanitize_text_field( $value );
            }
        }
        
        return $sanitized;
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets( $hook ) {
        global $post_type;
        
        if ( $post_type !== self::POST_TYPE ) {
            return;
        }
        
        wp_enqueue_style(
            'speedx-builder-admin',
            SPEEDX_THEME_URI . '/assets/css/builder-admin.css',
            [],
            SPEEDX_VERSION
        );
        
        wp_enqueue_script(
            'speedx-builder-admin',
            SPEEDX_THEME_URI . '/assets/js/builder-admin.js',
            [ 'jquery', 'jquery-ui-sortable', 'wp-api' ],
            SPEEDX_VERSION,
            true
        );
        
        wp_localize_script( 'speedx-builder-admin', 'speedxBuilder', [
            'nonce'        => wp_create_nonce( 'wp_rest' ),
            'apiUrl'       => rest_url( 'speedx/v1/builder' ),
            'elements'     => $this->get_available_elements(),
            'postType'     => self::POST_TYPE,
            'metaKey'      => self::META_KEY,
            'strings'      => [
                'addElement'     => __( 'Add Element', 'speedx' ),
                'removeElement'  => __( 'Remove Element', 'speedx' ),
                'addColumn'      => __( 'Add Column', 'speedx' ),
                'removeColumn'   => __( 'Remove Column', 'speedx' ),
                'saveLayout'     => __( 'Save Layout', 'speedx' ),
                'saving'         => __( 'Saving...', 'speedx' ),
                'saved'          => __( 'Saved!', 'speedx' ),
                'error'          => __( 'Error saving layout', 'speedx' ),
                'dragToReorder'  => __( 'Drag to reorder', 'speedx' ),
            ],
        ] );
    }
    
    /**
     * Get available elements
     */
    private function get_available_elements() {
        $elements = [];
        
        $element_classes = [
            'Logo'         => '\\SpeedX\\Modules\\Builder\\Elements\\Logo',
            'SiteTitle'    => '\\SpeedX\\Modules\\Builder\\Elements\\SiteTitle',
            'NavMenu'      => '\\SpeedX\\Modules\\Builder\\Elements\\NavMenu',
            'Search'       => '\\SpeedX\\Modules\\Builder\\Elements\\Search',
            'SocialIcons'  => '\\SpeedX\\Modules\\Builder\\Elements\\SocialIcons',
            'Copyright'    => '\\SpeedX\\Modules\\Builder\\Elements\\Copyright',
            'Text'         => '\\SpeedX\\Modules\\Builder\\Elements\\Text',
            'Button'       => '\\SpeedX\\Modules\\Builder\\Elements\\Button',
            'Spacer'       => '\\SpeedX\\Modules\\Builder\\Elements\\Spacer',
            'Html'         => '\\SpeedX\\Modules\\Builder\\Elements\\Html',
            'WidgetArea'   => '\\SpeedX\\Modules\\Builder\\Elements\\WidgetArea',
            'CurrentUser'  => '\\SpeedX\\Modules\\Builder\\Elements\\CurrentUser',
        ];
        
        foreach ( $element_classes as $name => $class ) {
            if ( class_exists( $class ) ) {
                $instance = new $class();
                $elements[] = [
                    'type'    => $name,
                    'label'   => $instance->get_label(),
                    'icon'    => $instance->get_icon(),
                    'settings' => $instance->get_default_settings(),
                ];
            }
        }
        
        return $elements;
    }
    
    /**
     * Register REST routes
     */
    public function register_rest_routes() {
        register_rest_route( 'speedx/v1', '/builder/(?P<id>\d+)', [
            'methods'             => 'POST',
            'callback'            => [ $this, 'save_layout' ],
            'permission_callback' => [ $this, 'can_save_layout' ],
            'args'                => [
                'id'   => [
                    'required'          => true,
                    'validate_callback' => function( $param ) {
                        return is_numeric( $param ) && get_post( $param );
                    },
                ],
                'data' => [
                    'required'          => true,
                    'validate_callback' => function( $param ) {
                        return is_array( $param );
                    },
                ],
            ],
        ] );
        
        register_rest_route( 'speedx/v1', '/builder/elements', [
            'methods'             => 'GET',
            'callback'            => [ $this, 'get_elements' ],
            'permission_callback' => [ $this, 'can_save_layout' ],
        ] );
    }
    
    /**
     * Save layout via REST API
     */
    public function save_layout( $request ) {
        $post_id = $request->get_param( 'id' );
        $data    = $request->get_param( 'data' );
        
        if ( ! $post_id || ! $data ) {
            return new \WP_Error( 'invalid_data', __( 'Invalid data', 'speedx' ), [ 'status' => 400 ] );
        }
        
        $sanitized = $this->sanitize_builder_data( $data );
        
        update_post_meta( $post_id, self::META_KEY, $sanitized );
        
        return rest_ensure_response( [
            'success' => true,
            'message' => __( 'Layout saved successfully', 'speedx' ),
            'data'    => $sanitized,
        ] );
    }
    
    /**
     * Get available elements via REST API
     */
    public function get_elements() {
        return rest_ensure_response( $this->get_available_elements() );
    }
    
    /**
     * Check if user can save layout
     */
    public function can_save_layout() {
        return current_user_can( 'edit_theme_options' );
    }
    
    /**
     * Add custom columns
     */
    public function custom_columns( $columns ) {
        return [
            'cb'        => $columns['cb'],
            'title'     => __( 'Layout Name', 'speedx' ),
            'location'  => __( 'Location', 'speedx' ),
            'elements'  => __( 'Elements', 'speedx' ),
            'date'      => __( 'Date', 'speedx' ),
        ];
    }
    
    /**
     * Custom column content
     */
    public function custom_column_content( $column, $post_id ) {
        switch ( $column ) {
            case 'location':
                $locations = get_post_meta( $post_id, '_speedx_builder_location', true );
                if ( $locations ) {
                    echo esc_html( implode( ', ', (array) $locations ) );
                } else {
                    esc_html_e( 'Not assigned', 'speedx' );
                }
                break;
                
            case 'elements':
                $data = get_post_meta( $post_id, self::META_KEY, true );
                if ( $data && is_array( $data ) ) {
                    $count = 0;
                    foreach ( $data as $location => $rows ) {
                        foreach ( $rows as $row ) {
                            foreach ( $row['columns'] as $column ) {
                                $count += count( $column['elements'] ?? [] );
                            }
                        }
                    }
                    printf( _n( '%d element', '%d elements', $count, 'speedx' ), $count );
                } else {
                    esc_html_e( 'No elements', 'speedx' );
                }
                break;
        }
    }
    
    /**
     * Get builder data for a location
     */
    public static function get_layout( $location ) {
        $args = [
            'post_type'      => self::POST_TYPE,
            'posts_per_page' => 1,
            'meta_query'     => [
                [
                    'key'     => '_speedx_builder_location',
                    'value'   => $location,
                    'compare' => 'LIKE',
                ],
            ],
        ];
        
        $query = new \WP_Query( $args );
        
        if ( $query->have_posts() ) {
            $post = $query->next_post();
            return get_post_meta( $post->ID, self::META_KEY, true );
        }
        
        return [];
    }
}
