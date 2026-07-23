<?php
/**
 * Starter Templates Library Module
 *
 * Manages the admin interface for browsing and importing starter templates.
 * Connects to remote API to fetch available templates and handles import process.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Templates;

use SpeedX\Core\Bootstrap;

if (!defined('ABSPATH')) {
    exit;
}

class TemplatesLibrary {

    /**
     * API endpoint for fetching templates
     *
     * @var string
     */
    private $api_url = 'https://demo.speedx.theme/api/templates.json';

    /**
     * Option name for storing cached templates
     *
     * @var string
     */
    private $cache_option = 'speedx_templates_cache';

    /**
     * Initialize module
     */
    public function init() {
        add_action('admin_menu', array($this, 'add_admin_page'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('wp_ajax_speedx_fetch_templates', array($this, 'ajax_fetch_templates'));
        add_action('wp_ajax_speedx_import_template', array($this, 'ajax_import_template'));
    }

    /**
     * Add admin menu page
     */
    public function add_admin_page() {
        add_theme_page(
            __('Starter Templates', 'speedx'),
            __('Starter Templates', 'speedx'),
            'manage_options',
            'speedx-templates',
            array($this, 'render_admin_page')
        );
    }

    /**
     * Enqueue admin assets
     *
     * @param string $hook Current admin page hook
     */
    public function enqueue_assets($hook) {
        if ('appearance_page_speedx-templates' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'speedx-templates-admin',
            SPEEDX_ASSETS_URL . 'css/templates-admin.css',
            array(),
            SPEEDX_VERSION
        );

        wp_enqueue_script(
            'speedx-templates-admin',
            SPEEDX_ASSETS_URL . 'js/templates-admin.js',
            array('jquery'),
            SPEEDX_VERSION,
            true
        );

        wp_localize_script('speedx-templates-admin', 'speedxTemplates', array(
            'nonce' => wp_create_nonce('speedx_templates_nonce'),
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'strings' => array(
                'confirmImport' => __('Are you sure you want to import this template? This will overwrite existing content.', 'speedx'),
                'importing' => __('Importing...', 'speedx'),
                'completed' => __('Import completed successfully!', 'speedx'),
                'error' => __('An error occurred during import.', 'speedx'),
                'preview' => __('Preview', 'speedx'),
                'import' => __('Import Template', 'speedx'),
            ),
        ));
    }

    /**
     * Render admin page HTML
     */
    public function render_admin_page() {
        ?>
        <div class="wrap speedx-templates-wrap">
            <h1><?php echo esc_html__('Starter Templates Library', 'speedx'); ?></h1>
            <p class="description"><?php echo esc_html__('Choose a pre-designed template to quickly set up your website.', 'speedx'); ?></p>

            <div class="speedx-templates-filters">
                <button class="button active" data-category="all"><?php echo esc_html__('All', 'speedx'); ?></button>
                <button class="button" data-category="business"><?php echo esc_html__('Business', 'speedx'); ?></button>
                <button class="button" data-category="blog"><?php echo esc_html__('Blog', 'speedx'); ?></button>
                <button class="button" data-category="shop"><?php echo esc_html__('Shop', 'speedx'); ?></button>
                <button class="button" data-category="portfolio"><?php echo esc_html__('Portfolio', 'speedx'); ?></button>
            </div>

            <div id="speedx-templates-grid" class="speedx-templates-grid">
                <div class="loading-spinner">
                    <span class="spinner is-active"></span>
                    <p><?php echo esc_html__('Loading templates...', 'speedx'); ?></p>
                </div>
            </div>

            <div id="speedx-template-modal" class="speedx-template-modal" style="display: none;">
                <div class="speedx-modal-overlay"></div>
                <div class="speedx-modal-content">
                    <button class="speedx-modal-close">&times;</button>
                    <div class="speedx-modal-body">
                        <iframe src="" frameborder="0"></iframe>
                    </div>
                    <div class="speedx-modal-footer">
                        <button class="button button-primary button-import"><?php echo esc_html__('Import Template', 'speedx'); ?></button>
                    </div>
                </div>
            </div>

            <div id="speedx-import-progress" class="speedx-import-progress" style="display: none;">
                <h3><?php echo esc_html__('Importing Template...', 'speedx'); ?></h3>
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
                <div class="import-status"></div>
            </div>
        </div>
        <?php
    }

    /**
     * AJAX handler for fetching templates
     */
    public function ajax_fetch_templates() {
        check_ajax_referer('speedx_templates_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied', 'speedx')));
        }

        $templates = $this->get_templates();

        if (is_wp_error($templates)) {
            // Fallback to local sample data
            $templates = $this->get_sample_templates();
        }

        wp_send_json_success($templates);
    }

    /**
     * AJAX handler for importing template
     */
    public function ajax_import_template() {
        check_ajax_referer('speedx_templates_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => __('Permission denied', 'speedx')));
        }

        $template_id = sanitize_text_field($_POST['template_id'] ?? '');

        if (empty($template_id)) {
            wp_send_json_error(array('message' => __('Invalid template ID', 'speedx')));
        }

        // Trigger import process (integrates with Importer module from Prompt-14)
        $importer = new \SpeedX\Modules\Importer\Importer();
        $result = $importer->import_template_data($template_id);

        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }

        wp_send_json_success(array('message' => __('Template imported successfully', 'speedx')));
    }

    /**
     * Get templates from remote API
     *
     * @return array|\WP_Error
     */
    private function get_templates() {
        $cached = get_transient($this->cache_option);
        if ($cached) {
            return $cached;
        }

        $response = wp_remote_get($this->api_url, array(
            'timeout' => 15,
        ));

        if (is_wp_error($response)) {
            return $response;
        }

        $body = wp_remote_retrieve_body($response);
        $templates = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return new \WP_Error('invalid_json', __('Invalid JSON response from API', 'speedx'));
        }

        set_transient($this->cache_option, $templates, HOUR_IN_SECONDS);

        return $templates;
    }

    /**
     * Get sample templates from local file (fallback)
     *
     * @return array
     */
    private function get_sample_templates() {
        $file_path = SPEEDX_PATH . 'data/sample-templates.json';

        if (!file_exists($file_path)) {
            return array();
        }

        $content = file_get_contents($file_path);
        return json_decode($content, true);
    }
}
