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

use SpeedX\Core\Abstracts\Module;
use WP_REST_Server;
use WP_REST_Request;
use WP_REST_Response;

class RestApi extends Module {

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
        add_action('rest_api_init', [$this, 'register_endpoints']);
        add_filter('rest_pre_serve_request', [$this, 'handle_cors'], 10, 4);
    }

    /**
     * Register custom REST API endpoints
     *
     * @return void
     */
    public function register_endpoints() {
        // Builder endpoint
        register_rest_route(self::NAMESPACE, '/builder', [
            'methods' => WP_REST_Server::CREATABLE,
            'callback' => [$this, 'save_builder_layout'],
            'permission_callback' => [$this, 'check_builder_permission'],
            'args' => $this->get_builder_args(),
        ]);

        // Dark mode toggle endpoint
        register_rest_route(self::NAMESPACE, '/dark-mode', [
            'methods' => WP_REST_Server::CREATABLE,
            'callback' => [$this, 'toggle_dark_mode'],
            'permission_callback' => '__return_true',
            'args' => [
                'mode' => [
                    'required' => true,
                    'type' => 'string',
                    'enum' => ['light', 'dark', 'system'],
                ],
            ],
        ]);

        // Frontend edit endpoint
        register_rest_route(self::NAMESPACE, '/frontend-edit', [
            'methods' => WP_REST_Server::EDITABLE,
            'callback' => [$this, 'update_frontend_field'],
            'permission_callback' => [$this, 'check_edit_permission'],
            'args' => [
                'post_id' => [
                    'required' => true,
                    'type' => 'integer',
                ],
                'field' => [
                    'required' => true,
                    'type' => 'string',
                ],
                'value' => [
                    'required' => true,
                    'type' => 'string',
                ],
            ],
        ]);

        // AJAX proxy endpoint
        register_rest_route(self::NAMESPACE, '/ajax-proxy', [
            'methods' => WP_REST_Server::ALLMETHODS,
            'callback' => [$this, 'ajax_proxy'],
            'permission_callback' => '__return_true',
        ]);
    }

    /**
     * Save builder layout
     *
     * @param WP_REST_Request $request
     * @return WP_REST_Response
     */
    public function save_builder_layout(WP_REST_Request $request) {
        $layout_type = sanitize_text_field($request->get_param('layout_type'));
        $layout_data = $request->get_param('layout_data');

        if (!in_array($layout_type, ['header', 'footer'])) {
            return new WP_REST_Response([
                'success' => false,
                'message' => __('Invalid layout type.', 'speedx'),
            ], 400);
        }

        $option_name = 'speedx_' . $layout_type . '_layout';
        update_option($option_name, wp_json_encode($layout_data));

        return new WP_REST_Response([
            'success' => true,
            'message' => sprintf(__('%s layout saved successfully.', 'speedx'), ucfirst($layout_type)),
        ]);
    }

    /**
     * Toggle dark mode
     *
     * @param WP_REST_Request $request
     * @return WP_REST_Response
     */
    public function toggle_dark_mode(WP_REST_Request $request) {
        $mode = sanitize_text_field($request->get_param('mode'));
        
        // Set cookie for 1 year
        setcookie('speedx_dark_mode', $mode, time() + YEAR_IN_SECONDS, '/');

        return new WP_REST_Response([
            'success' => true,
            'mode' => $mode,
        ]);
    }

    /**
     * Update frontend field
     *
     * @param WP_REST_Request $request
     * @return WP_REST_Response
     */
    public function update_frontend_field(WP_REST_Request $request) {
        $post_id = absint($request->get_param('post_id'));
        $field = sanitize_text_field($request->get_param('field'));
        $value = sanitize_textarea_field($request->get_param('value'));

        if (!current_user_can('edit_post', $post_id)) {
            return new WP_REST_Response([
                'success' => false,
                'message' => __('Permission denied.', 'speedx'),
            ], 403);
        }

        $allowed_fields = ['post_title', 'post_content', 'post_excerpt'];
        
        if (!in_array($field, $allowed_fields)) {
            return new WP_REST_Response([
                'success' => false,
                'message' => __('Invalid field.', 'speedx'),
            ], 400);
        }

        $post_data = [
            'ID' => $post_id,
            $field => $value,
        ];

        $result = wp_update_post($post_data);

        if (is_wp_error($result)) {
            return new WP_REST_Response([
                'success' => false,
                'message' => $result->get_error_message(),
            ], 500);
        }

        return new WP_REST_Response([
            'success' => true,
            'message' => __('Field updated successfully.', 'speedx'),
        ]);
    }

    /**
     * AJAX proxy handler
     *
     * @param WP_REST_Request $request
     * @return WP_REST_Response
     */
    public function ajax_proxy(WP_REST_Request $request) {
        // Proxy AJAX requests through REST API
        do_action('wp_ajax_' . $request->get_param('action'));
        
        return new WP_REST_Response([
            'success' => true,
        ]);
    }

    /**
     * Check builder permission
     *
     * @return bool
     */
    public function check_builder_permission() {
        return current_user_can('manage_options');
    }

    /**
     * Check edit permission
     *
     * @param WP_REST_Request $request
     * @return bool
     */
    public function check_edit_permission(WP_REST_Request $request) {
        $post_id = absint($request->get_param('post_id'));
        return current_user_can('edit_post', $post_id);
    }

    /**
     * Get builder endpoint arguments
     *
     * @return array
     */
    private function get_builder_args() {
        return [
            'layout_type' => [
                'required' => true,
                'type' => 'string',
                'enum' => ['header', 'footer'],
            ],
            'layout_data' => [
                'required' => true,
                'type' => 'array',
            ],
        ];
    }

    /**
     * Handle CORS headers
     *
     * @param bool $served
     * @param WP_REST_Request $request
     * @param WP_REST_Response $response
     * @return bool
     */
    public function handle_cors($served, $request, $response) {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-WP-Nonce');
        
        return $served;
    }
}
