<?php
/**
 * REST API Module
 *
 * Extends WordPress REST API with custom endpoints.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Api;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * REST API Class
 */
class RestApi {

    /**
     * API namespace
     *
     * @var string
     */
    const NAMESPACE = 'speedx/v1';

    /**
     * Initialize module
     *
     * @return void
     */
    public function init() {
        add_action( 'rest_api_init', [ $this, 'register_endpoints' ] );
        add_filter( 'rest_pre_serve_request', [ $this, 'handle_cors' ], 10, 4 );
    }

    /**
     * Register custom REST API endpoints
     *
     * @return void
     */
    public function register_endpoints() {
        // Builder endpoint
        register_rest_route( self::NAMESPACE, '/builder', [
            'methods'             => \WP_REST_Server::CREATABLE,
            'callback'            => [ $this, 'save_builder_layout' ],
            'permission_callback' => [ $this, 'check_builder_permission' ],
            'args'                => $this->get_builder_args(),
        ] );

        // Dark mode preference endpoint
        register_rest_route( self::NAMESPACE, '/dark-mode', [
            'methods'             => \WP_REST_Server::CREATABLE,
            'callback'            => [ $this, 'update_dark_mode' ],
            'permission_callback' => '__return_true',
            'args'                => [
                'mode' => [
                    'required'          => true,
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                    'enum'              => [ 'light', 'dark', 'auto' ],
                ],
            ],
        ] );

        // Frontend edit endpoint
        register_rest_route( self::NAMESPACE, '/frontend-edit', [
            'methods'             => \WP_REST_Server::EDITABLE,
            'callback'            => [ $this, 'frontend_edit' ],
            'permission_callback' => [ $this, 'check_edit_permission' ],
            'args'                => [
                'post_id' => [
                    'required'          => true,
                    'type'              => 'integer',
                    'sanitize_callback' => 'absint',
                ],
                'field'   => [
                    'required'          => true,
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ],
                'value'   => [
                    'required'          => true,
                    'type'              => 'string',
                    'sanitize_callback' => 'wp_kses_post',
                ],
            ],
        ] );

        // AJAX proxy endpoint
        register_rest_route( self::NAMESPACE, '/ajax-proxy', [
            'methods'             => \WP_REST_Server::CREATABLE,
            'callback'            => [ $this, 'ajax_proxy' ],
            'permission_callback' => '__return_true',
            'args'                => [
                'action' => [
                    'required'          => true,
                    'type'              => 'string',
                    'sanitize_callback' => 'sanitize_text_field',
                ],
                'data'   => [
                    'required'          => false,
                    'type'              => 'array',
                    'sanitize_callback' => [ $this, 'sanitize_array' ],
                ],
            ],
        ] );

        // Sidebar widgets endpoint
        register_rest_route( self::NAMESPACE, '/sidebars', [
            'methods'             => \WP_REST_Server::READABLE,
            'callback'            => [ $this, 'get_sidebars' ],
            'permission_callback' => [ $this, 'check_edit_permission' ],
        ] );

        // WooCommerce quick view endpoint
        register_rest_route( self::NAMESPACE, '/product-quick-view', [
            'methods'             => \WP_REST_Server::READABLE,
            'callback'            => [ $this, 'product_quick_view' ],
            'permission_callback' => '__return_true',
            'args'                => [
                'product_id' => [
                    'required'          => true,
                    'type'              => 'integer',
                    'sanitize_callback' => 'absint',
                ],
            ],
        ] );
    }

    /**
     * Save builder layout
     *
     * @param \WP_REST_Request $request The request object.
     * @return \WP_REST_Response
     */
    public function save_builder_layout( $request ) {
        $post_id = $request->get_param( 'post_id' );
        $layout  = $request->get_param( 'layout' );

        if ( ! $post_id || ! $layout ) {
            return new \WP_REST_Response(
                [ 'success' => false, 'message' => __( 'Invalid data.', 'speedx' ) ],
                400
            );
        }

        update_post_meta( $post_id, '_speedx_builder_data', $layout );

        return new \WP_REST_Response(
            [ 'success' => true, 'message' => __( 'Layout saved successfully.', 'speedx' ) ],
            200
        );
    }

    /**
     * Check builder permission
     *
     * @return bool
     */
    public function check_builder_permission() {
        return current_user_can( 'edit_posts' );
    }

    /**
     * Get builder arguments
     *
     * @return array
     */
    private function get_builder_args() {
        return [
            'post_id' => [
                'required'          => true,
                'type'              => 'integer',
                'sanitize_callback' => 'absint',
            ],
            'layout'  => [
                'required'          => true,
                'type'              => 'array',
                'sanitize_callback' => [ $this, 'sanitize_array' ],
            ],
        ];
    }

    /**
     * Update dark mode preference
     *
     * @param \WP_REST_Request $request The request object.
     * @return \WP_REST_Response
     */
    public function update_dark_mode( $request ) {
        $mode = $request->get_param( 'mode' );

        // Set cookie for 30 days
        setcookie( 'speedx_dark_mode', $mode, time() + ( 30 * DAY_IN_SECONDS ), '/' );

        return new \WP_REST_Response(
            [ 'success' => true, 'mode' => $mode ],
            200
        );
    }

    /**
     * Frontend edit handler
     *
     * @param \WP_REST_Request $request The request object.
     * @return \WP_REST_Response
     */
    public function frontend_edit( $request ) {
        $post_id = $request->get_param( 'post_id' );
        $field   = $request->get_param( 'field' );
        $value   = $request->get_param( 'value' );

        $allowed_fields = [ 'post_title', 'post_content', 'post_excerpt' ];

        if ( ! in_array( $field, $allowed_fields, true ) ) {
            return new \WP_REST_Response(
                [ 'success' => false, 'message' => __( 'Invalid field.', 'speedx' ) ],
                400
            );
        }

        $result = wp_update_post(
            [
                'ID'    => $post_id,
                $field  => $value,
            ]
        );

        if ( is_wp_error( $result ) ) {
            return new \WP_REST_Response(
                [ 'success' => false, 'message' => $result->get_error_message() ],
                500
            );
        }

        return new \WP_REST_Response(
            [ 'success' => true, 'message' => __( 'Content updated successfully.', 'speedx' ) ],
            200
        );
    }

    /**
     * Check edit permission
     *
     * @return bool
     */
    public function check_edit_permission() {
        return current_user_can( 'edit_posts' );
    }

    /**
     * AJAX proxy handler
     *
     * @param \WP_REST_Request $request The request object.
     * @return \WP_REST_Response
     */
    public function ajax_proxy( $request ) {
        $action = $request->get_param( 'action' );
        $data   = $request->get_param( 'data' );

        do_action( "speedx_ajax_{$action}", $data );

        return new \WP_REST_Response(
            [ 'success' => true, 'message' => __( 'Action processed.', 'speedx' ) ],
            200
        );
    }

    /**
     * Get sidebars
     *
     * @return \WP_REST_Response
     */
    public function get_sidebars() {
        global $wp_registered_sidebars;

        $sidebars = [];

        foreach ( $wp_registered_sidebars as $sidebar ) {
            $sidebars[] = [
                'id'          => $sidebar['id'],
                'name'        => $sidebar['name'],
                'description' => $sidebar['description'],
            ];
        }

        return new \WP_REST_Response( $sidebars, 200 );
    }

    /**
     * Product quick view handler
     *
     * @param \WP_REST_Request $request The request object.
     * @return \WP_REST_Response
     */
    public function product_quick_view( $request ) {
        $product_id = $request->get_param( 'product_id' );
        $product    = wc_get_product( $product_id );

        if ( ! $product ) {
            return new \WP_REST_Response(
                [ 'success' => false, 'message' => __( 'Product not found.', 'speedx' ) ],
                404
            );
        }

        $html = sprintf(
            '<div class="speedx-quick-view-product">
                <div class="speedx-quick-view-image">%s</div>
                <div class="speedx-quick-view-details">
                    <h3>%s</h3>
                    <p class="speedx-quick-view-price">%s</p>
                    <div class="speedx-quick-view-description">%s</div>
                    %s
                </div>
            </div>',
            $product->get_image( 'medium' ),
            $product->get_name(),
            $product->get_price_html(),
            wpautop( $product->get_short_description() ),
            $product->is_purchasable() ? $product->add_to_cart_url() : ''
        );

        return new \WP_REST_Response(
            [ 'success' => true, 'html' => $html ],
            200
        );
    }

    /**
     * Handle CORS headers
     *
     * @param bool             $served Whether the request has already been served.
     * @param \WP_HTTP_Response $result Result to send to the client.
     * @param \WP_REST_Request  $request Request used to generate the response.
     * @param \WP_REST_Server   $server Server instance.
     * @return bool
     */
    public function handle_cors( $served, $result, $request, $server ) {
        $origin = get_http_origin();

        if ( $origin ) {
            header( 'Access-Control-Allow-Origin: ' . esc_url_raw( $origin ) );
            header( 'Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS' );
            header( 'Access-Control-Allow-Credentials: true' );
        }

        return $served;
    }

    /**
     * Sanitize array recursively
     *
     * @param array $data The array to sanitize.
     * @return array
     */
    public function sanitize_array( $data ) {
        if ( ! is_array( $data ) ) {
            return sanitize_text_field( $data );
        }

        foreach ( $data as $key => $value ) {
            if ( is_array( $value ) ) {
                $data[ $key ] = $this->sanitize_array( $value );
            } else {
                $data[ $key ] = sanitize_text_field( $value );
            }
        }

        return $data;
    }
}
