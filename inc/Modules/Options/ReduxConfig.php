<?php
/**
 * Redux Framework Options Configuration
 *
 * Defines all theme options for the SpeedX theme.
 * These options drive the dynamic CSS, module behavior, and builder settings.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Options;

if (!defined('ABSPATH')) {
    exit;
}

class ReduxConfig {

    /**
     * Hook into Redux init action.
     */
    public static function init() {
        add_action('redux/init', [__CLASS__, 'register_options']);
    }

    /**
     * Register Redux options.
     *
     * @param \Redux $redux Redux framework instance.
     */
    public static function register_options($redux) {
        
        // Opt-out if Redux is not active
        if (!class_exists('ReduxFramework')) {
            return;
        }

        $opt_name = 'speedx_options';

        /**
         * Arguments for the Redux framework instance.
         */
        $args = [
            'opt_name'             => $opt_name,
            'display_name'         => 'SpeedX Theme',
            'display_version'      => SPEEDX_VERSION,
            'menu_type'            => 'menu',
            'menu_slug'            => 'speedx-theme-options',
            'menu_title'           => __('SpeedX Options', 'speedx'),
            'page_title'           => __('SpeedX Theme Options', 'speedx'),
            'page_slug'            => 'speedx-theme-options',
            'page_parent'          => 'themes.php',
            'page_permissions'     => 'manage_options',
            'menu_icon'            => 'dashicons-admin-appearance',
            'save_defaults'        => true,
            'default_show'         => false,
            'default_mark'         => '*',
            'allow_sub_menu'       => true,
            'show_import_export'   => true,
            'dev_mode'             => defined('WP_DEBUG') && WP_DEBUG,
            'update_notice'        => true,
            'admin_bar'            => true,
            'admin_bar_icon'       => 'dashicons-admin-appearance',
            'admin_bar_priority'   => 50,
            'database'             => '',
            'global_variable'      => 'speedx_theme',
            'transient_time'       => 3600,
            'output'               => true,
            'output_tag'           => true,
            'compiler'             => true,
            'async_typography'     => true,
            'disable_google_fonts_link' => false,
            'disable_tracking'     => false,
            'share_options'        => true,
            'network_admin'        => false,
            'network_sites'        => true,
            'sections'             => self::get_sections(),
        ];

        new \ReduxFramework($args);
    }

    /**
     * Define all option sections.
     *
     * @return array Sections array.
     */
    private static function get_sections() {
        return [
            // --- 1. General Settings ---
            [
                'id'       => 'general_section',
                'title'    => __('General Settings', 'speedx'),
                'icon'     => 'el el-home',
                'fields'   => [
                    [
                        'id'       => 'site_layout',
                        'type'     => 'button_set',
                        'title'    => __('Site Layout', 'speedx'),
                        'options'  => [
                            'wide'      => __('Wide', 'speedx'),
                            'boxed'     => __('Boxed', 'speedx'),
                            'contained' => __('Contained', 'speedx'),
                        ],
                        'default'  => 'wide',
                    ],
                    [
                        'id'       => 'content_width',
                        'type'     => 'slider',
                        'title'    => __('Content Width (px)', 'speedx'),
                        'min'      => 960,
                        'max'      => 1920,
                        'step'     => 10,
                        'default'  => 1200,
                        'required' => ['site_layout', '=', 'contained'],
                    ],
                    [
                        'id'       => 'enable_breadcrumbs',
                        'type'     => 'switch',
                        'title'    => __('Enable Breadcrumbs', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'breadcrumb_separator',
                        'type'     => 'text',
                        'title'    => __('Breadcrumb Separator', 'speedx'),
                        'default'  => '/',
                        'required' => ['enable_breadcrumbs', '=', true],
                    ],
                    [
                        'id'       => 'custom_css',
                        'type'     => 'ace_editor',
                        'title'    => __('Custom CSS', 'speedx'),
                        'mode'     => 'css',
                        'theme'    => 'chrome',
                        'desc'     => __('Add custom CSS styles here.', 'speedx'),
                    ],
                    [
                        'id'       => 'custom_js',
                        'type'     => 'ace_editor',
                        'title'    => __('Custom JavaScript', 'speedx'),
                        'mode'     => 'javascript',
                        'theme'    => 'chrome',
                        'desc'     => __('Add custom JavaScript here (without script tags).', 'speedx'),
                    ],
                ],
            ],

            // --- 2. Header Builder ---
            [
                'id'       => 'header_section',
                'title'    => __('Header Builder', 'speedx'),
                'icon'     => 'el el-arrow-up',
                'fields'   => [
                    [
                        'id'       => 'header_builder_info',
                        'type'     => 'info',
                        'notice'   => true,
                        'style'    => 'warning',
                        'desc'     => __('Configure header layouts in Appearance > SpeedX Builder.', 'speedx'),
                    ],
                    [
                        'id'       => 'header_sticky',
                        'type'     => 'switch',
                        'title'    => __('Sticky Header', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'header_sticky_offset',
                        'type'     => 'slider',
                        'title'    => __('Sticky Offset (px)', 'speedx'),
                        'min'      => 0,
                        'max'      => 500,
                        'step'     => 10,
                        'default'  => 0,
                        'required' => ['header_sticky', '=', true],
                    ],
                    [
                        'id'       => 'header_transparent',
                        'type'     => 'switch',
                        'title'    => __('Transparent Header on Desktop', 'speedx'),
                        'default'  => false,
                    ],
                    [
                        'id'       => 'header_mobile_breakpoint',
                        'type'     => 'slider',
                        'title'    => __('Mobile Breakpoint (px)', 'speedx'),
                        'min'      => 320,
                        'max'      => 1024,
                        'step'     => 10,
                        'default'  => 768,
                    ],
                ],
            ],

            // --- 3. Footer Builder ---
            [
                'id'       => 'footer_section',
                'title'    => __('Footer Builder', 'speedx'),
                'icon'     => 'el el-arrow-down',
                'fields'   => [
                    [
                        'id'       => 'footer_builder_info',
                        'type'     => 'info',
                        'notice'   => true,
                        'style'    => 'warning',
                        'desc'     => __('Configure footer layouts in Appearance > SpeedX Builder.', 'speedx'),
                    ],
                    [
                        'id'       => 'footer_widgets_columns',
                        'type'     => 'button_set',
                        'title'    => __('Footer Widget Columns', 'speedx'),
                        'options'  => [
                            '1' => '1',
                            '2' => '2',
                            '3' => '3',
                            '4' => '4',
                        ],
                        'default'  => '4',
                    ],
                    [
                        'id'       => 'footer_copyright_text',
                        'type'     => 'editor',
                        'title'    => __('Copyright Text', 'speedx'),
                        'default'  => '&copy; [year] [site_title]. All rights reserved.',
                        'args'     => [
                            'textarea_rows' => 3,
                            'media_buttons' => false,
                        ],
                    ],
                    [
                        'id'       => 'footer_back_to_top',
                        'type'     => 'switch',
                        'title'    => __('Back to Top Button', 'speedx'),
                        'default'  => true,
                    ],
                ],
            ],

            // --- 4. Dark Mode ---
            [
                'id'       => 'dark_mode_section',
                'title'    => __('Dark Mode', 'speedx'),
                'icon'     => 'el el-moon',
                'fields'   => [
                    [
                        'id'       => 'enable_dark_mode',
                        'type'     => 'switch',
                        'title'    => __('Enable Dark Mode', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'dark_mode_default',
                        'type'     => 'button_set',
                        'title'    => __('Default Mode', 'speedx'),
                        'options'  => [
                            'light'  => __('Light', 'speedx'),
                            'dark'   => __('Dark', 'speedx'),
                            'system' => __('System Preference', 'speedx'),
                        ],
                        'default'  => 'system',
                        'required' => ['enable_dark_mode', '=', true],
                    ],
                    [
                        'id'       => 'dark_mode_toggle_position',
                        'type'     => 'button_set',
                        'title'    => __('Toggle Position', 'speedx'),
                        'options'  => [
                            'header' => __('Header', 'speedx'),
                            'float'  => __('Floating Button', 'speedx'),
                        ],
                        'default'  => 'header',
                        'required' => ['enable_dark_mode', '=', true],
                    ],
                ],
            ],

            // --- 5. Typography ---
            [
                'id'       => 'typography_section',
                'title'    => __('Typography', 'speedx'),
                'icon'     => 'el el-font',
                'fields'   => [
                    [
                        'id'       => 'font_body',
                        'type'     => 'typography',
                        'title'    => __('Body Font', 'speedx'),
                        'google'   => true,
                        'default'  => [
                            'font-family' => 'Inter',
                            'font-weight' => '400',
                            'font-size'   => '16px',
                            'line-height' => '1.6',
                            'color'       => '#333333',
                        ],
                    ],
                    [
                        'id'       => 'font_headings',
                        'type'     => 'typography',
                        'title'    => __('Headings Font', 'speedx'),
                        'google'   => true,
                        'all_variants' => true,
                        'default'  => [
                            'font-family' => 'Poppins',
                            'font-weight' => '600',
                            'color'       => '#111111',
                        ],
                    ],
                    [
                        'id'       => 'h1_font',
                        'type'     => 'typography',
                        'title'    => __('H1 Heading', 'speedx'),
                        'google'   => true,
                        'default'  => ['font-size' => '42px', 'line-height' => '1.2'],
                    ],
                    [
                        'id'       => 'h2_font',
                        'type'     => 'typography',
                        'title'    => __('H2 Heading', 'speedx'),
                        'google'   => true,
                        'default'  => ['font-size' => '36px', 'line-height' => '1.3'],
                    ],
                    [
                        'id'       => 'h3_font',
                        'type'     => 'typography',
                        'title'    => __('H3 Heading', 'speedx'),
                        'google'   => true,
                        'default'  => ['font-size' => '30px', 'line-height' => '1.3'],
                    ],
                ],
            ],

            // --- 6. Colors ---
            [
                'id'       => 'colors_section',
                'title'    => __('Colors', 'speedx'),
                'icon'     => 'el el-tint',
                'fields'   => [
                    [
                        'id'       => 'color_primary',
                        'type'     => 'color_rgba',
                        'title'    => __('Primary Color', 'speedx'),
                        'default'  => ['color' => '#0073aa', 'alpha' => 1],
                    ],
                    [
                        'id'       => 'color_secondary',
                        'type'     => 'color_rgba',
                        'title'    => __('Secondary Color', 'speedx'),
                        'default'  => ['color' => '#23282d', 'alpha' => 1],
                    ],
                    [
                        'id'       => 'color_accent',
                        'type'     => 'color_rgba',
                        'title'    => __('Accent Color', 'speedx'),
                        'default'  => ['color' => '#e74c3c', 'alpha' => 1],
                    ],
                    [
                        'id'       => 'color_background',
                        'type'     => 'color_rgba',
                        'title'    => __('Background Color', 'speedx'),
                        'default'  => ['color' => '#ffffff', 'alpha' => 1],
                    ],
                    [
                        'id'       => 'color_text',
                        'type'     => 'color_rgba',
                        'title'    => __('Text Color', 'speedx'),
                        'default'  => ['color' => '#333333', 'alpha' => 1],
                    ],
                    [
                        'id'       => 'color_success',
                        'type'     => 'color',
                        'title'    => __('Success Color', 'speedx'),
                        'default'  => '#28a745',
                    ],
                    [
                        'id'       => 'color_warning',
                        'type'     => 'color',
                        'title'    => __('Warning Color', 'speedx'),
                        'default'  => '#ffc107',
                    ],
                    [
                        'id'       => 'color_error',
                        'type'     => 'color',
                        'title'    => __('Error Color', 'speedx'),
                        'default'  => '#dc3545',
                    ],
                ],
            ],

            // --- 7. Blog / Archive ---
            [
                'id'       => 'blog_section',
                'title'    => __('Blog & Archive', 'speedx'),
                'icon'     => 'el el-th-large',
                'fields'   => [
                    [
                        'id'       => 'blog_layout',
                        'type'     => 'button_set',
                        'title'    => __('Archive Layout', 'speedx'),
                        'options'  => [
                            'grid'    => __('Grid', 'speedx'),
                            'masonry' => __('Masonry', 'speedx'),
                            'list'    => __('List', 'speedx'),
                        ],
                        'default'  => 'grid',
                    ],
                    [
                        'id'       => 'blog_columns',
                        'type'     => 'button_set',
                        'title'    => __('Grid Columns', 'speedx'),
                        'options'  => ['2' => '2', '3' => '3', '4' => '4'],
                        'default'  => '3',
                        'required' => ['blog_layout', 'in', ['grid', 'masonry']],
                    ],
                    [
                        'id'       => 'posts_per_page',
                        'type'     => 'spinner',
                        'title'    => __('Posts Per Page', 'speedx'),
                        'min'      => 1,
                        'max'      => 50,
                        'step'     => 1,
                        'default'  => 9,
                    ],
                    [
                        'id'       => 'blog_show_thumbnail',
                        'type'     => 'switch',
                        'title'    => __('Show Thumbnail', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'blog_show_meta',
                        'type'     => 'switch',
                        'title'    => __('Show Meta Data', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'blog_show_excerpt',
                        'type'     => 'switch',
                        'title'    => __('Show Excerpt', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'excerpt_length',
                        'type'     => 'spinner',
                        'title'    => __('Excerpt Length (words)', 'speedx'),
                        'default'  => 20,
                        'required' => ['blog_show_excerpt', '=', true],
                    ],
                    [
                        'id'       => 'blog_load_more',
                        'type'     => 'button_set',
                        'title'    => __('Pagination Type', 'speedx'),
                        'options'  => [
                            'numeric'   => __('Numeric', 'speedx'),
                            'load_more' => __('Load More Button', 'speedx'),
                            'infinite'  => __('Infinite Scroll', 'speedx'),
                        ],
                        'default'  => 'numeric',
                    ],
                ],
            ],

            // --- 8. Single Post ---
            [
                'id'       => 'single_post_section',
                'title'    => __('Single Post', 'speedx'),
                'icon'     => 'el el-file-text',
                'fields'   => [
                    [
                        'id'       => 'single_layout',
                        'type'     => 'button_set',
                        'title'    => __('Single Post Layout', 'speedx'),
                        'options'  => [
                            'standard' => __('Standard', 'speedx'),
                            'magazine' => __('Magazine', 'speedx'),
                            'minimal'  => __('Minimal', 'speedx'),
                        ],
                        'default'  => 'standard',
                    ],
                    [
                        'id'       => 'single_show_featured_image',
                        'type'     => 'switch',
                        'title'    => __('Show Featured Image', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'single_show_author_box',
                        'type'     => 'switch',
                        'title'    => __('Show Author Box', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'single_show_related_posts',
                        'type'     => 'switch',
                        'title'    => __('Show Related Posts', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'related_posts_count',
                        'type'     => 'spinner',
                        'title'    => __('Related Posts Count', 'speedx'),
                        'default'  => 3,
                        'min'      => 1,
                        'max'      => 10,
                        'required' => ['single_show_related_posts', '=', true],
                    ],
                    [
                        'id'       => 'related_posts_source',
                        'type'     => 'button_set',
                        'title'    => __('Related By', 'speedx'),
                        'options'  => [
                            'category' => __('Category', 'speedx'),
                            'tags'     => __('Tags', 'speedx'),
                        ],
                        'default'  => 'category',
                        'required' => ['single_show_related_posts', '=', true],
                    ],
                ],
            ],

            // --- 9. WooCommerce ---
            [
                'id'       => 'woocommerce_section',
                'title'    => __('WooCommerce', 'speedx'),
                'icon'     => 'el el-shopping-cart',
                'fields'   => [
                    [
                        'id'       => 'shop_layout',
                        'type'     => 'button_set',
                        'title'    => __('Shop Layout', 'speedx'),
                        'options'  => [
                            'grid' => __('Grid', 'speedx'),
                            'list' => __('List', 'speedx'),
                        ],
                        'default'  => 'grid',
                    ],
                    [
                        'id'       => 'shop_columns',
                        'type'     => 'button_set',
                        'title'    => __('Products Per Row', 'speedx'),
                        'options'  => ['2' => '2', '3' => '3', '4' => '4', '5' => '5'],
                        'default'  => '4',
                    ],
                    [
                        'id'       => 'products_per_page',
                        'type'     => 'spinner',
                        'title'    => __('Products Per Page', 'speedx'),
                        'default'  => 12,
                    ],
                    [
                        'id'       => 'enable_quick_view',
                        'type'     => 'switch',
                        'title'    => __('Enable Quick View', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'enable_ajax_cart',
                        'type'     => 'switch',
                        'title'    => __('Enable AJAX Add to Cart', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'product_hover_effect',
                        'type'     => 'button_set',
                        'title'    => __('Product Hover Effect', 'speedx'),
                        'options'  => [
                            'none'    => __('None', 'speedx'),
                            'swap'    => __('Image Swap', 'speedx'),
                            'zoom'    => __('Zoom', 'speedx'),
                            'overlay' => __('Overlay Buttons', 'speedx'),
                        ],
                        'default'  => 'overlay',
                    ],
                ],
            ],

            // --- 10. Performance ---
            [
                'id'       => 'performance_section',
                'title'    => __('Performance', 'speedx'),
                'icon'     => 'el el-bolt',
                'fields'   => [
                    [
                        'id'       => 'enable_lazy_load',
                        'type'     => 'switch',
                        'title'    => __('Enable Lazy Load Images', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'disable_emojis',
                        'type'     => 'switch',
                        'title'    => __('Disable Emojis', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'disable_embeds',
                        'type'     => 'switch',
                        'title'    => __('Disable Embeds', 'speedx'),
                        'default'  => false,
                    ],
                    [
                        'id'       => 'defer_non_critical_js',
                        'type'     => 'switch',
                        'title'    => __('Defer Non-Critical JS', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'preconnect_urls',
                        'type'     => 'textarea',
                        'title'    => __('Preconnect URLs', 'speedx'),
                        'desc'     => __('Enter URLs to preconnect to (one per line).', 'speedx'),
                    ],
                ],
            ],

            // --- 11. Accessibility ---
            [
                'id'       => 'accessibility_section',
                'title'    => __('Accessibility', 'speedx'),
                'icon'     => 'el el-eye-open',
                'fields'   => [
                    [
                        'id'       => 'enable_skip_link',
                        'type'     => 'switch',
                        'title'    => __('Enable Skip to Content Link', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'enable_accessibility_toolbar',
                        'type'     => 'switch',
                        'title'    => __('Enable Accessibility Toolbar', 'speedx'),
                        'default'  => true,
                    ],
                    [
                        'id'       => 'focus_outline_style',
                        'type'     => 'button_set',
                        'title'    => __('Focus Outline Style', 'speedx'),
                        'options'  => [
                            'default' => __('Default', 'speedx'),
                            'solid'   => __('Solid', 'speedx'),
                            'dashed'  => __('Dashed', 'speedx'),
                            'glow'    => __('Glow', 'speedx'),
                        ],
                        'default'  => 'glow',
                    ],
                ],
            ],

            // --- 12. Social Media ---
            [
                'id'       => 'social_section',
                'title'    => __('Social Media', 'speedx'),
                'icon'     => 'el el-share',
                'fields'   => [
                    [
                        'id'       => 'social_facebook',
                        'type'     => 'text',
                        'title'    => __('Facebook URL', 'speedx'),
                    ],
                    [
                        'id'       => 'social_twitter',
                        'type'     => 'text',
                        'title'    => __('Twitter/X URL', 'speedx'),
                    ],
                    [
                        'id'       => 'social_instagram',
                        'type'     => 'text',
                        'title'    => __('Instagram URL', 'speedx'),
                    ],
                    [
                        'id'       => 'social_linkedin',
                        'type'     => 'text',
                        'title'    => __('LinkedIn URL', 'speedx'),
                    ],
                    [
                        'id'       => 'social_youtube',
                        'type'     => 'text',
                        'title'    => __('YouTube URL', 'speedx'),
                    ],
                ],
            ],
        ];
    }
}
