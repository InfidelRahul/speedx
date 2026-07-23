<?php
/**
 * Accessibility Module
 *
 * Implements accessibility features and WCAG compliance.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Accessibility;

use SpeedX\Core\Abstracts\Module;

class Accessibility extends Module {

    /**
     * Initialize module
     *
     * @return void
     */
    public function init() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_filter('body_class', [$this, 'add_accessibility_classes']);
        add_action('wp_footer', [$this, 'render_skip_link']);
        add_action('wp_footer', [$this, 'render_accessibility_toolbar']);
        add_filter('nav_menu_link_attributes', [$this, 'add_menu_accessibility_attrs'], 10, 3);
        add_filter('image_downsize', [$this, 'ensure_alt_text'], 10, 3);
    }

    /**
     * Enqueue accessibility assets
     *
     * @return void
     */
    public function enqueue_assets() {
        wp_enqueue_script(
            'speedx-accessibility',
            SPEEDX_ASSETS_URL . '/js/accessibility.js',
            [],
            SPEEDX_VERSION,
            true
        );

        wp_enqueue_style(
            'speedx-accessibility',
            SPEEDX_ASSETS_URL . '/css/accessibility.css',
            [],
            SPEEDX_VERSION
        );
    }

    /**
     * Add accessibility-related body classes
     *
     * @param array $classes
     * @return array
     */
    public function add_accessibility_classes($classes) {
        // Check if reduce motion is preferred
        $classes[] = 'no-js';
        
        // Add class for high contrast mode if enabled
        if (get_option('speedx_high_contrast_mode')) {
            $classes[] = 'high-contrast-mode';
        }

        return $classes;
    }

    /**
     * Render skip to content link
     *
     * @return void
     */
    public function render_skip_link() {
        ?>
        <a class="skip-link screen-reader-text" href="#content">
            <?php esc_html_e('Skip to content', 'speedx'); ?>
        </a>
        <?php
    }

    /**
     * Render accessibility toolbar
     *
     * @return void
     */
    public function render_accessibility_toolbar() {
        ?>
        <div id="speedx-a11y-toolbar" class="a11y-toolbar" role="region" aria-label="<?php esc_attr_e('Accessibility Tools', 'speedx'); ?>">
            <button class="a11y-btn a11y-resize-text" aria-label="<?php esc_attr_e('Increase text size', 'speedx'); ?>" data-action="resize-text">
                <span aria-hidden="true">A+</span>
            </button>
            <button class="a11y-btn a11y-contrast" aria-label="<?php esc_attr_e('Toggle high contrast', 'speedx'); ?>" data-action="toggle-contrast">
                <span aria-hidden="true">◐</span>
            </button>
            <button class="a11y-btn a11y-dyslexic" aria-label="<?php esc_attr_e('Enable dyslexia-friendly font', 'speedx'); ?>" data-action="toggle-dyslexic">
                <span aria-hidden="true">📖</span>
            </button>
            <button class="a11y-btn a11y-focus" aria-label="<?php esc_attr_e('Highlight focusable elements', 'speedx'); ?>" data-action="toggle-focus">
                <span aria-hidden="true">🔍</span>
            </button>
        </div>
        <?php
    }

    /**
     * Add accessibility attributes to menu links
     *
     * @param array   $atts
     * @param object  $item
     * @param object  $args
     * @return array
     */
    public function add_menu_accessibility_attrs($atts, $item, $args) {
        // Add aria-current for current menu item
        if (in_array('current-menu-item', $item->classes)) {
            $atts['aria-current'] = 'page';
        }

        // Add aria-label for external links
        if (strpos($item->url, home_url()) === false) {
            $atts['aria-label'] = sprintf(
                __('%s (opens in a new tab)', 'speedx'),
                $item->title
            );
            $atts['target'] = '_blank';
            $atts['rel'] = 'noopener noreferrer';
        }

        return $atts;
    }

    /**
     * Ensure images have alt text
     *
     * @param mixed  $downsize
     * @param int    $id
     * @param string $size
     * @return mixed
     */
    public function ensure_alt_text($downsize, $id, $size) {
        $alt_text = get_post_meta($id, '_wp_attachment_image_alt', true);
        
        if (empty($alt_text)) {
            // Set default alt text from image title
            $image_title = get_the_title($id);
            if (!empty($image_title)) {
                update_post_meta($id, '_wp_attachment_image_alt', $image_title);
            }
        }
        
        return $downsize;
    }
}
