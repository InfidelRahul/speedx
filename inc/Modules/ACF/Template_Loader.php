<?php
/**
 * ACF Block Template Loader
 *
 * Maps ACF blocks to PHP template parts.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\ACF;

/**
 * Class Template_Loader
 */
class Template_Loader {

    /**
     * Initialize the loader.
     */
    public function init(): void {
        if ( ! function_exists( 'acf_register_block_type' ) ) {
            return;
        }

        add_action( 'init', [ $this, 'register_blocks' ] );
    }

    /**
     * Register ACF blocks.
     */
    public function register_blocks(): void {
        // Hero Block
        acf_register_block_type( [
            'name'              => 'speedx-hero',
            'title'             => __( 'SpeedX Hero', 'speedx' ),
            'description'       => __( 'A custom hero section block.', 'speedx' ),
            'render_template'   => 'template-parts/blocks/hero/hero.php',
            'category'          => 'formatting',
            'icon'              => 'cover-image',
            'keywords'          => [ 'hero', 'header' ],
            'supports'          => [
                'align' => 'full',
                'jsx'   => true,
            ],
        ] );

        // Features Block
        acf_register_block_type( [
            'name'              => 'speedx-features',
            'title'             => __( 'SpeedX Features', 'speedx' ),
            'description'       => __( 'A grid of feature items.', 'speedx' ),
            'render_template'   => 'template-parts/blocks/features/features.php',
            'category'          => 'formatting',
            'icon'              => 'grid-view',
            'keywords'          => [ 'features', 'grid' ],
            'supports'          => [
                'align' => 'wide',
            ],
        ] );

        // Team Block
        acf_register_block_type( [
            'name'              => 'speedx-team',
            'title'             => __( 'SpeedX Team', 'speedx' ),
            'description'       => __( 'Display team members.', 'speedx' ),
            'render_template'   => 'template-parts/blocks/team/team.php',
            'category'          => 'formatting',
            'icon'              => 'groups',
            'keywords'          => [ 'team', 'members' ],
        ] );
    }
}
