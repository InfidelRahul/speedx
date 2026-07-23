<?php
/**
 * AJAX Handler Module
 *
 * Centralized handler for all theme AJAX requests.
 * Registers actions and routes requests to specific handlers.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Ajax;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * AJAX Handler Class
 */
class AjaxHandler {

    /**
     * Registered handlers
     *
     * @var array
     */
    private $handlers = [];

    /**
     * Initialize module
     *
     * @return void
     */
    public function init() {
        // Register WordPress AJAX actions
        add_action( 'wp_ajax_speedx_request', [ $this, 'handle_ajax_request' ] );
        add_action( 'wp_ajax_nopriv_speedx_request', [ $this, 'handle_ajax_request' ] );

        // Initialize specific handlers
        $this->register_handlers();
    }

    /**
     * Register AJAX handlers
     *
     * @return void
     */
    private function register_handlers() {
        // Pagination Handler
        $this->handlers['pagination'] = new Handlers\PaginationHandler();

        // Search Handler
        $this->handlers['search'] = new Handlers\SearchHandler();
    }

    /**
     * Handle centralized AJAX request
     *
     * @return void
     */
    public function handle_ajax_request() {
        // Verify nonce
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'speedx_ajax_nonce' ) ) {
            wp_send_json_error( [
                'message' => __( 'Security check failed.', 'speedx' ),
            ], 403 );
        }

        // Get action
        $action = isset( $_POST['action_type'] ) ? sanitize_text_field( $_POST['action_type'] ) : '';

        if ( empty( $action ) ) {
            wp_send_json_error( [
                'message' => __( 'Invalid action.', 'speedx' ),
            ], 400 );
        }

        // Route to specific handler
        if ( isset( $this->handlers[ $action ] ) && method_exists( $this->handlers[ $action ], 'handle' ) ) {
            try {
                $response = $this->handlers[ $action ]->handle();
                wp_send_json_success( $response );
            } catch ( \Exception $e ) {
                wp_send_json_error( [
                    'message' => $e->getMessage(),
                ], 500 );
            }
        } else {
            wp_send_json_error( [
                'message' => __( 'Action not found.', 'speedx' ),
            ], 404 );
        }
    }

    /**
     * Get AJAX URL
     *
     * @return string
     */
    public static function get_ajax_url() {
        return admin_url( 'admin-ajax.php' );
    }

    /**
     * Get nonce
     *
     * @return string
     */
    public static function get_nonce() {
        return wp_create_nonce( 'speedx_ajax_nonce' );
    }
}
