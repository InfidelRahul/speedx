<?php
/**
 * Accessibility Module
 *
 * Implements WCAG compliance features and accessibility improvements.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Accessibility;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Accessibility Class
 */
class Accessibility {

    /**
     * Initialize module
     *
     * @return void
     */
    public function init() {
        add_action( 'wp_body_open', [ $this, 'skip_to_content' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_filter( 'nav_menu_link_attributes', [ $this, 'add_aria_to_menu_links' ], 10, 3 );
        add_filter( 'wp_get_attachment_image_attributes', [ $this, 'add_alt_if_missing' ], 10, 2 );
        add_action( 'wp_footer', [ $this, 'render_accessibility_toolbar' ] );
        add_filter( 'body_class', [ $this, 'add_accessibility_body_classes' ] );
    }

    /**
     * Add skip to content link
     *
     * @return void
     */
    public function skip_to_content() {
        ?>
        <a class="speedx-skip-to-content" href="#main-content">
            <?php esc_html_e( 'Skip to content', 'speedx' ); ?>
        </a>
        <?php
    }

    /**
     * Enqueue accessibility assets
     *
     * @return void
     */
    public function enqueue_assets() {
        wp_enqueue_style(
            'speedx-accessibility',
            SPEEDX_ASSETS_URL . 'css/accessibility.css',
            [],
            SPEEDX_VERSION
        );

        wp_enqueue_script(
            'speedx-accessibility',
            SPEEDX_ASSETS_URL . 'js/accessibility.js',
            [ 'jquery' ],
            SPEEDX_VERSION,
            true
        );
    }

    /**
     * Add ARIA attributes to menu links
     *
     * @param array    $atts The HTML attributes for the link.
     * @param \WP_Post $item The current menu item.
     * @param object   $args The menu arguments.
     * @return array
     */
    public function add_aria_to_menu_links( $atts, $item, $args ) {
        // Add aria-current for current page
        if ( in_array( 'current-menu-item', $item->classes, true ) ) {
            $atts['aria-current'] = 'page';
        }

        // Add aria-label for external links
        $url = $item->url;
        if ( strpos( $url, home_url() ) === false && strpos( $url, '#' ) !== 0 ) {
            /* translators: %s: Link title */
            $atts['aria-label'] = sprintf( __( '%s (opens in a new tab)', 'speedx' ), $item->title );
            $atts['target']     = '_blank';
            $atts['rel']        = 'noopener noreferrer';
        }

        return $atts;
    }

    /**
     * Add alt text if missing from images
     *
     * @param array  $attr Attributes for the image markup.
     * @param object $attachment Image attachment post.
     * @return array
     */
    public function add_alt_if_missing( $attr, $attachment ) {
        if ( empty( $attr['alt'] ) ) {
            $attr['alt'] = get_the_title( $attachment->ID );
        }

        return $attr;
    }

    /**
     * Render accessibility toolbar
     *
     * @return void
     */
    public function render_accessibility_toolbar() {
        ?>
        <div class="speedx-accessibility-toolbar" role="region" aria-label="<?php esc_attr_e( 'Accessibility Tools', 'speedx' ); ?>">
            <button class="speedx-a11y-btn" data-action="resize-text-plus" aria-label="<?php esc_attr_e( 'Increase text size', 'speedx' ); ?>">
                <span class="dashicons dashicons-plus"></span>
                <span class="screen-reader-text"><?php esc_html_e( 'A+', 'speedx' ); ?></span>
            </button>
            <button class="speedx-a11y-btn" data-action="resize-text-minus" aria-label="<?php esc_attr_e( 'Decrease text size', 'speedx' ); ?>">
                <span class="dashicons dashicons-minus"></span>
                <span class="screen-reader-text"><?php esc_html_e( 'A-', 'speedx' ); ?></span>
            </button>
            <button class="speedx-a11y-btn" data-action="high-contrast" aria-label="<?php esc_attr_e( 'Toggle high contrast mode', 'speedx' ); ?>">
                <span class="dashicons dashicons-admin-appearance"></span>
                <span class="screen-reader-text"><?php esc_html_e( 'Contrast', 'speedx' ); ?></span>
            </button>
            <button class="speedx-a11y-btn" data-action="dyslexia-font" aria-label="<?php esc_attr_e( 'Toggle dyslexia-friendly font', 'speedx' ); ?>">
                <span class="dashicons dashicons-editor-textcolor"></span>
                <span class="screen-reader-text"><?php esc_html_e( 'Dyslexia Font', 'speedx' ); ?></span>
            </button>
            <button class="speedx-a11y-btn" data-action="focus-highlight" aria-label="<?php esc_attr_e( 'Toggle focus highlight', 'speedx' ); ?>">
                <span class="dashicons dashicons-visibility"></span>
                <span class="screen-reader-text"><?php esc_html_e( 'Focus', 'speedx' ); ?></span>
            </button>
        </div>
        <?php
    }

    /**
     * Add accessibility body classes
     *
     * @param array $classes Array of body classes.
     * @return array
     */
    public function add_accessibility_body_classes( $classes ) {
        // Check for accessibility modes from cookies
        if ( isset( $_COOKIE['speedx_high_contrast'] ) && '1' === $_COOKIE['speedx_high_contrast'] ) {
            $classes[] = 'speedx-high-contrast';
        }

        if ( isset( $_COOKIE['speedx_dyslexia_font'] ) && '1' === $_COOKIE['speedx_dyslexia_font'] ) {
            $classes[] = 'speedx-dyslexia-font';
        }

        if ( isset( $_COOKIE['speedx_focus_highlight'] ) && '1' === $_COOKIE['speedx_focus_highlight'] ) {
            $classes[] = 'speedx-focus-highlight';
        }

        return $classes;
    }
}
