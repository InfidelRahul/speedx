<?php
/**
 * Frontend Edit Module
 *
 * Enables inline editing of content directly on the frontend.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\FrontendEdit;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Frontend Edit Class
 */
class FrontendEdit {

    /**
     * Initialize module
     *
     * @return void
     */
    public function init() {
        if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
            return;
        }

        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'wp_footer', [ $this, 'render_edit_button' ] );
        add_action( 'wp_ajax_speedx_inline_edit', [ $this, 'handle_inline_edit' ] );
    }

    /**
     * Enqueue frontend edit assets
     *
     * @return void
     */
    public function enqueue_assets() {
        wp_enqueue_style(
            'speedx-frontend-edit',
            SPEEDX_ASSETS_URL . 'css/frontend-edit.css',
            [],
            SPEEDX_VERSION
        );

        wp_enqueue_script(
            'speedx-frontend-edit',
            SPEEDX_ASSETS_URL . 'js/frontend-edit.js',
            [ 'jquery' ],
            SPEEDX_VERSION,
            true
        );

        wp_localize_script(
            'speedx-frontend-edit',
            'speedxFrontendEdit',
            [
                'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
                'nonce'     => wp_create_nonce( 'speedx_frontend_edit' ),
                'postId'    => get_the_ID(),
                'strings'   => [
                    'edit'      => __( 'Edit', 'speedx' ),
                    'save'      => __( 'Save', 'speedx' ),
                    'cancel'    => __( 'Cancel', 'speedx' ),
                    'saving'    => __( 'Saving...', 'speedx' ),
                    'saved'     => __( 'Saved!', 'speedx' ),
                    'error'     => __( 'Error saving', 'speedx' ),
                ],
            ]
        );
    }

    /**
     * Render edit button
     *
     * @return void
     */
    public function render_edit_button() {
        if ( ! is_singular() ) {
            return;
        }

        $post_id = get_the_ID();

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        ?>
        <div class="speedx-edit-bar">
            <button class="speedx-edit-btn" data-post-id="<?php echo esc_attr( $post_id ); ?>">
                <span class="dashicons dashicons-edit"></span>
                <?php esc_html_e( 'Edit Content', 'speedx' ); ?>
            </button>
        </div>
        <?php
    }

    /**
     * Handle inline edit AJAX request
     *
     * @return void
     */
    public function handle_inline_edit() {
        // Verify nonce
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'speedx_frontend_edit' ) ) {
            wp_send_json_error( [ 'message' => __( 'Security check failed.', 'speedx' ) ], 403 );
        }

        $post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
        $field   = isset( $_POST['field'] ) ? sanitize_text_field( $_POST['field'] ) : '';
        $value   = isset( $_POST['value'] ) ? wp_kses_post( $_POST['value'] ) : '';

        if ( ! $post_id || ! $field ) {
            wp_send_json_error( [ 'message' => __( 'Invalid data.', 'speedx' ) ], 400 );
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            wp_send_json_error( [ 'message' => __( 'Permission denied.', 'speedx' ) ], 403 );
        }

        $allowed_fields = [ 'post_title', 'post_content', 'post_excerpt' ];

        if ( ! in_array( $field, $allowed_fields, true ) ) {
            wp_send_json_error( [ 'message' => __( 'Invalid field.', 'speedx' ) ], 400 );
        }

        $result = wp_update_post(
            [
                'ID'    => $post_id,
                $field  => $value,
            ]
        );

        if ( is_wp_error( $result ) ) {
            wp_send_json_error( [ 'message' => $result->get_error_message() ], 500 );
        }

        wp_send_json_success( [ 'message' => __( 'Content updated successfully.', 'speedx' ) ] );
    }
}
