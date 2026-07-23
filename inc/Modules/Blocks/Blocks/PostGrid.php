<?php
/**
 * Post Grid Block
 * 
 * Dynamic post grid block for Gutenberg.
 * Renders a responsive grid of posts based on query attributes.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Blocks\Blocks;

defined('ABSPATH') || exit;

class PostGrid {

    /**
     * Register the block.
     */
    public function register() {
        register_block_type('speedx/post-grid', [
            'attributes' => [
                'layout' => [
                    'type' => 'string',
                    'default' => 'grid',
                ],
                'columns' => [
                    'type' => 'integer',
                    'default' => 3,
                ],
                'postsPerPage' => [
                    'type' => 'integer',
                    'default' => 6,
                ],
                'category' => [
                    'type' => 'string',
                    'default' => '',
                ],
                'orderBy' => [
                    'type' => 'string',
                    'default' => 'date',
                ],
                'order' => [
                    'type' => 'string',
                    'default' => 'DESC',
                ],
                'showExcerpt' => [
                    'type' => 'boolean',
                    'default' => true,
                ],
                'showImage' => [
                    'type' => 'boolean',
                    'default' => true,
                ],
            ],
            'render_callback' => [$this, 'render'],
        ]);
    }

    /**
     * Render the block output.
     *
     * @param array $attributes Block attributes.
     * @return string HTML output.
     */
    public function render($attributes) {
        $args = [
            'post_type' => 'post',
            'posts_per_page' => $attributes['postsPerPage'],
            'orderby' => $attributes['orderBy'],
            'order' => $attributes['order'],
            'post_status' => 'publish',
        ];

        if (!empty($attributes['category'])) {
            $args['category_name'] = $attributes['category'];
        }

        $query = new \WP_Query($args);
        
        if (!$query->have_posts()) {
            return '<p>' . esc_html__('No posts found.', 'speedx') . '</p>';
        }

        $layout_class = 'speedx-post-grid speedx-layout-' . esc_attr($attributes['layout']);
        $columns_class = 'speedx-columns-' . esc_attr($attributes['columns']);

        ob_start();
        ?>
        <div class="<?php echo esc_attr($layout_class . ' ' . $columns_class); ?>">
            <?php while ($query->have_posts()) : $query->the_post(); ?>
                <article class="speedx-post-card">
                    <?php if ($attributes['showImage'] && has_post_thumbnail()) : ?>
                        <div class="speedx-post-thumbnail">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium', ['loading' => 'lazy']); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="speedx-post-content">
                        <h3 class="speedx-post-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        
                        <?php if ($attributes['showExcerpt']) : ?>
                            <div class="speedx-post-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="speedx-post-meta">
                            <span class="speedx-post-date"><?php echo get_the_date(); ?></span>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        <?php
        wp_reset_postdata();
        return ob_get_clean();
    }
}
