<?php
/**
 * Block Registrar
 * 
 * Registers all custom Gutenberg blocks for the SpeedX theme.
 * Handles asset enqueueing and server-side rendering callbacks.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Blocks;

defined('ABSPATH') || exit;

class BlockRegistrar {

    /**
     * List of custom blocks.
     *
     * @var array
     */
    private $blocks = [
        'post-grid',
        'author-box',
        'related-posts',
        'social-share',
    ];

    /**
     * Initialize the class.
     */
    public function init() {
        add_action('init', [$this, 'register_blocks']);
        add_action('enqueue_block_editor_assets', [$this, 'enqueue_editor_assets']);
    }

    /**
     * Register custom block types.
     */
    public function register_blocks() {
        foreach ($this->blocks as $block_name) {
            $class_name = '\\SpeedX\\Modules\\Blocks\\Blocks\\' . ucfirst(str_replace('-', '_', $block_name));
            
            if (class_exists($class_name)) {
                $block_instance = new $class_name();
                $block_instance->register();
            }
        }
    }

    /**
     * Enqueue editor assets.
     */
    public function enqueue_editor_assets() {
        // Only load on post types that support blocks
        $screen = get_current_screen();
        if (!$screen || !$screen->is_block_editor()) {
            return;
        }

        wp_enqueue_script(
            'speedx-blocks-editor',
            SPEEDX_URI . 'assets/js/blocks-editor.js',
            ['wp-blocks', 'wp-element', 'wp-editor', 'wp-components'],
            SPEEDX_VERSION,
            true
        );

        wp_enqueue_style(
            'speedx-blocks-editor-css',
            SPEEDX_URI . 'assets/css/blocks-editor.css',
            [],
            SPEEDX_VERSION
        );

        // Localize script with theme data
        wp_localize_script('speedx-blocks-editor', 'speedxBlocksData', [
            'themeUri' => SPEEDX_URI,
            'restUrl'  => rest_url(),
            'nonce'    => wp_create_nonce('wp_rest'),
        ]);
    }
}
