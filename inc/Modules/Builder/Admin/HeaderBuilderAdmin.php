<?php
/**
 * SpeedX Theme - Header Builder Admin UI
 * 
 * Provides drag-and-drop interface for building custom headers.
 * Integrates with Redux Framework for settings storage.
 * 
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Admin;

if (!defined('ABSPATH')) {
    exit;
}

class HeaderBuilderAdmin
{
    /**
     * Initialize admin functionality
     */
    public function init()
    {
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        add_action('wp_ajax_speedx_save_header_layout', [$this, 'save_header_layout']);
        add_filter('redux/settings/speedx_options/sections', [$this, 'add_builder_section'], 20);
    }

    /**
     * Enqueue admin assets for builder
     */
    public function enqueue_admin_assets($hook)
    {
        // Only load on theme options page
        if ($hook !== 'toplevel_page_speedx-options') {
            return;
        }

        wp_enqueue_style(
            'speedx-builder-admin',
            SPEEDX_DIR . '/assets/css/admin/builder-admin.css',
            ['wp-color-picker'],
            SPEEDX_VERSION
        );

        wp_enqueue_script(
            'speedx-builder-admin',
            SPEEDX_DIR . '/assets/js/admin/builder-admin.js',
            ['jquery', 'jquery-ui-sortable', 'wp-hooks'],
            SPEEDX_VERSION,
            true
        );

        wp_localize_script('speedx-builder-admin', 'speedxBUILDER', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('speedx_builder_nonce'),
            'strings' => [
                'confirmDelete' => __('Are you sure you want to delete this element?', 'speedx'),
                'dragToReorder' => __('Drag to reorder', 'speedx'),
            ]
        ]);
    }

    /**
     * Add builder section to Redux settings
     */
    public function add_builder_section($sections)
    {
        $builder_section = [
            'id' => 'header_builder_section',
            'title' => __('Header Builder', 'speedx'),
            'icon' => 'el el-website',
            'fields' => [
                [
                    'id' => 'header_builder_layout',
                    'type' => 'sortable',
                    'title' => __('Header Layout', 'speedx'),
                    'subtitle' => __('Drag and drop to reorder header elements', 'speedx'),
                    'options' => [
                        'logo' => __('Logo', 'speedx'),
                        'primary_menu' => __('Primary Menu', 'speedx'),
                        'search' => __('Search', 'speedx'),
                        'dark_mode_toggle' => __('Dark Mode Toggle', 'speedx'),
                        'cart' => __('Cart (WooCommerce)', 'speedx'),
                        'social' => __('Social Icons', 'speedx'),
                        'cta_button' => __('CTA Button', 'speedx'),
                    ],
                    'default' => ['logo', 'primary_menu', 'search', 'dark_mode_toggle']
                ],
                [
                    'id' => 'header_top_bar',
                    'type' => 'switch',
                    'title' => __('Enable Top Bar', 'speedx'),
                    'default' => false,
                ],
                [
                    'id' => 'header_transparent',
                    'type' => 'switch',
                    'title' => __('Transparent Header', 'speedx'),
                    'default' => false,
                ],
                [
                    'id' => 'header_sticky',
                    'type' => 'switch',
                    'title' => __('Sticky Header', 'speedx'),
                    'default' => true,
                ],
            ]
        ];

        // Insert after general section
        array_splice($sections, 1, 0, [$builder_section]);

        return $sections;
    }

    /**
     * Save header layout via AJAX
     */
    public function save_header_layout()
    {
        check_ajax_referer('speedx_builder_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('Permission denied', 'speedx')]);
        }

        $layout = isset($_POST['layout']) ? $_POST['layout'] : [];
        
        // Sanitize layout array
        $sanitized_layout = array_map('sanitize_text_field', $layout);

        // Save to Redux options
        if (class_exists('\ReduxFramework')) {
            global $redux_demo;
            $redux_demo->set_option('header_builder_layout', $sanitized_layout);
            wp_send_json_success(['message' => __('Header layout saved successfully', 'speedx')]);
        } else {
            update_option('speedx_header_layout', $sanitized_layout);
            wp_send_json_success(['message' => __('Header layout saved successfully', 'speedx')]);
        }
    }

    /**
     * Render builder UI in admin
     */
    public static function render_builder_ui()
    {
        global $redux_demo;
        $saved_layout = isset($redux_demo->options['header_builder_layout']) 
            ? $redux_demo->options['header_builder_layout'] 
            : ['logo', 'primary_menu', 'search', 'dark_mode_toggle'];

        $available_elements = [
            'logo' => ['icon' => 'bi-image', 'label' => __('Logo', 'speedx')],
            'primary_menu' => ['icon' => 'bi-list', 'label' => __('Menu', 'speedx')],
            'search' => ['icon' => 'bi-search', 'label' => __('Search', 'speedx')],
            'dark_mode_toggle' => ['icon' => 'bi-moon', 'label' => __('Dark Mode', 'speedx')],
            'cart' => ['icon' => 'bi-cart', 'label' => __('Cart', 'speedx')],
            'social' => ['icon' => 'bi-share', 'label' => __('Social', 'speedx')],
            'cta_button' => ['icon' => 'bi-hand-index-thumb', 'label' => __('CTA', 'speedx')],
        ];
        ?>
        <div class="speedx-builder-container">
            <div class="speedx-builder-header">
                <h3><?php _e('Header Builder', 'speedx'); ?></h3>
                <p class="description"><?php _e('Drag and drop elements to customize your header layout', 'speedx'); ?></p>
            </div>

            <div class="speedx-builder-area">
                <!-- Available Elements -->
                <div class="speedx-builder-panel available">
                    <h4><?php _e('Available Elements', 'speedx'); ?></h4>
                    <div class="speedx-elements-list">
                        <?php foreach ($available_elements as $key => $element): ?>
                            <?php if (!in_array($key, $saved_layout)): ?>
                                <div class="speedx-element" data-element="<?php echo esc_attr($key); ?>">
                                    <i class="bi <?php echo esc_attr($element['icon']); ?>"></i>
                                    <span><?php echo esc_html($element['label']); ?></span>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Active Header Layout -->
                <div class="speedx-builder-panel active">
                    <h4><?php _e('Header Layout', 'speedx'); ?></h4>
                    <div class="speedx-elements-list connected" id="header-layout-list">
                        <?php foreach ($saved_layout as $key): ?>
                            <?php if (isset($available_elements[$key])): ?>
                                <div class="speedx-element active" data-element="<?php echo esc_attr($key); ?>">
                                    <i class="bi <?php echo esc_attr($available_elements[$key]['icon']); ?>"></i>
                                    <span><?php echo esc_html($available_elements[$key]['label']); ?></span>
                                    <button class="remove-element" title="<?php _e('Remove', 'speedx'); ?>">
                                        <i class="bi-x-lg"></i>
                                    </button>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="speedx-builder-actions">
                <button type="button" class="button button-primary" id="save-header-layout">
                    <?php _e('Save Layout', 'speedx'); ?>
                </button>
                <span class="spinner"></span>
                <span class="save-message"></span>
            </div>
        </div>
        <?php
    }
}
