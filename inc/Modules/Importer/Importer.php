<?php
/**
 * Demo Content Importer Module
 * 
 * Handles one-click demo content import including posts, pages, media, and theme options.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Importer;

use SpeedX\Core\Bootstrap;

class Importer {
    
    /**
     * Initialize module
     */
    public function init() {
        add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_action( 'wp_ajax_speedx_import_demo', [ $this, 'handle_ajax_import' ] );
    }
    
    /**
     * Add admin menu item
     */
    public function add_admin_menu() {
        add_theme_page(
            __( 'Import Demo Data', 'speedx' ),
            __( 'Import Demo Data', 'speedx' ),
            'manage_options',
            'speedx-importer',
            [ $this, 'render_admin_page' ]
        );
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_assets( $hook ) {
        if ( 'appearance_page_speedx-importer' !== $hook ) {
            return;
        }
        
        wp_enqueue_style(
            'speedx-importer-admin',
            SPEEDX_URI . 'assets/css/importer-admin.css',
            [],
            SPEEDX_VERSION
        );
        
        wp_enqueue_script(
            'speedx-importer-admin',
            SPEEDX_URI . 'assets/js/importer-admin.js',
            [ 'jquery' ],
            SPEEDX_VERSION,
            true
        );
        
        wp_localize_script( 'speedx-importer-admin', 'speedxImporter', [
            'nonce'       => wp_create_nonce( 'speedx_import_demo' ),
            'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
            'importing'   => __( 'Importing...', 'speedx' ),
            'completed'   => __( 'Import Completed!', 'speedx' ),
            'error'       => __( 'Error occurred during import.', 'speedx' ),
            'steps'       => [
                'parsing'   => __( 'Parsing demo file...', 'speedx' ),
                'media'     => __( 'Importing media...', 'speedx' ),
                'content'   => __( 'Creating content...', 'speedx' ),
                'options'   => __( 'Importing options...', 'speedx' ),
                'final'     => __( 'Finalizing...', 'speedx' ),
            ]
        ]);
    }
    
    /**
     * Render admin page
     */
    public function render_admin_page() {
        ?>
        <div class="wrap speedx-importer-wrap">
            <h1><?php esc_html_e( 'Import Demo Data', 'speedx' ); ?></h1>
            
            <div class="speedx-importer-content">
                <div class="speedx-importer-info">
                    <h2><?php esc_html_e( 'Ready to Import?', 'speedx' ); ?></h2>
                    <p><?php esc_html_e( 'This will import demo posts, pages, images, widgets, and theme settings. This may take a few minutes.', 'speedx' ); ?></p>
                    <p class="description"><?php esc_html_e( 'Note: It is recommended to run this on a fresh WordPress installation.', 'speedx' ); ?></p>
                </div>
                
                <div class="speedx-importer-box">
                    <div class="speedx-importer-actions">
                        <button type="button" id="speedx-start-import" class="button button-primary button-hero">
                            <?php esc_html_e( 'Import Demo Data', 'speedx' ); ?>
                        </button>
                    </div>
                    
                    <div id="speedx-import-progress" style="display: none;">
                        <div class="speedx-progress-bar">
                            <div class="speedx-progress-fill"></div>
                        </div>
                        <div class="speedx-import-status"></div>
                        <div class="speedx-import-log"></div>
                    </div>
                    
                    <div id="speedx-import-success" style="display: none;">
                        <div class="notice notice-success inline">
                            <p><strong><?php esc_html_e( 'Demo data imported successfully!', 'speedx' ); ?></strong></p>
                            <p><a href="<?php echo esc_url( home_url() ); ?>" class="button" target="_blank"><?php esc_html_e( 'View Site', 'speedx' ); ?></a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    
    /**
     * Handle AJAX import request
     */
    public function handle_ajax_import() {
        // Verify nonce
        if ( ! check_ajax_referer( 'speedx_import_demo', 'nonce', false ) ) {
            wp_send_json_error( [ 'message' => __( 'Security check failed.', 'speedx' ) ] );
        }
        
        // Check capabilities
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( [ 'message' => __( 'Permission denied.', 'speedx' ) ] );
        }
        
        try {
            // Step 1: Parse WXR file
            $this->log( __( 'Parsing demo file...', 'speedx' ) );
            $parser = new Classes\WXRParser();
            $data = $parser->parse( SPEEDX_PATH . 'inc/Modules/Importer/demo-content.xml' );
            
            // Step 2: Import media
            $this->log( __( 'Importing media...', 'speedx' ) );
            $media_handler = new Classes\MediaHandler();
            $media_map = $media_handler->import( $data['attachments'] );
            
            // Step 3: Import content
            $this->log( __( 'Creating content...', 'speedx' ) );
            $this->import_posts( $data['posts'], $media_map );
            
            // Step 4: Import options
            $this->log( __( 'Importing options...', 'speedx' ) );
            $options_importer = new Classes\OptionsImporter();
            $options_importer->import();
            
            // Step 5: Finalize
            $this->log( __( 'Finalizing...', 'speedx' ) );
            flush_rewrite_rules();
            
            wp_send_json_success( [ 'message' => __( 'Import completed successfully!', 'speedx' ) ] );
            
        } catch ( \Exception $e ) {
            wp_send_json_error( [ 'message' => $e->getMessage() ] );
        }
    }
    
    /**
     * Import posts
     */
    private function import_posts( $posts, $media_map ) {
        foreach ( $posts as $post_data ) {
            // Remap media IDs in content
            if ( isset( $post_data['post_content'] ) ) {
                foreach ( $media_map as $old_id => $new_id ) {
                    $post_data['post_content'] = str_replace( "attachment_id=\"$old_id\"", "attachment_id=\"$new_id\"", $post_data['post_content'] );
                    $post_data['post_content'] = str_replace( "wp-image-$old_id", "wp-image-$new_id", $post_data['post_content'] );
                }
            }
            
            // Insert post
            $post_id = wp_insert_post( $post_data, true );
            
            if ( is_wp_error( $post_id ) ) {
                continue;
            }
            
            // Set post meta
            if ( ! empty( $post_data['meta'] ) ) {
                foreach ( $post_data['meta'] as $meta_key => $meta_value ) {
                    update_post_meta( $post_id, $meta_key, maybe_unserialize( $meta_value ) );
                }
            }
            
            // Set terms
            if ( ! empty( $post_data['terms'] ) ) {
                foreach ( $post_data['terms'] as $taxonomy => $terms ) {
                    $term_ids = [];
                    foreach ( $terms as $term ) {
                        $term_result = wp_insert_term( $term['name'], $taxonomy );
                        if ( ! is_wp_error( $term_result ) ) {
                            $term_ids[] = $term_result['term_id'];
                        }
                    }
                    if ( ! empty( $term_ids ) ) {
                        wp_set_post_terms( $post_id, $term_ids, $taxonomy );
                    }
                }
            }
        }
    }
    
    /**
     * Log message for AJAX response
     */
    private function log( $message ) {
        // In a real implementation, this would send progress updates
        error_log( 'SpeedX Importer: ' . $message );
    }
}
