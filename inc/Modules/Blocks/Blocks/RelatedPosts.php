<?php
/**
 * Related Posts Block
 * 
 * Dynamic related posts block for Gutenberg.
 * Displays posts related by tags or categories.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Blocks\Blocks;

defined('ABSPATH') || exit;

class RelatedPosts {

    /**
     * Register the block.
     */
    public function register() {
        register_block_type('speedx/related-posts', [
            'attributes' => [
                'limit' => [
                    'type' => 'integer',
                    'default' => 3,
                ],
                'layout' => [
                    'type' => 'string',
                    'default' => 'grid',
                ],
                'matchBy' => [
                    'type' => 'string',
                    'default' => 'category',
                ],
                'showImage' => [
                    'type' => 'boolean',
                    'default' => true,
                ],
                'title' => [
                    'type' => 'string',
                    'default' => 'Related Posts',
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
        global $post;
        
        if (!$post) {
            return '';
        }

        $args = [
            'post_type' => 'post',
            'posts_per_page' => $attributes['limit'],
            'post__not_in' => [$post->ID],
            'post_status' => 'publish',
        ];

        // Build taxonomy query based on matchBy attribute
        if ($attributes['matchBy'] === 'tag') {
            $tags = wp_get_post_tags($post->ID, ['fields' => 'ids']);
            if (!empty($tags)) {
                $args['tag__in'] = $tags;
            } else {
                return ''; // No tags to match
            }
        } else {
            // Default: match by category
            $categories = wp_get_post_categories($post->ID, ['fields' => 'ids']);
            if (!empty($categories)) {
                $args['category__in'] = $categories;
            } else {
                return ''; // No categories to match
            }
        }

        $query = new \WP_Query($args);
        
        if (!$query->have_posts()) {
            return '';
        }

        $layout_class = 'speedx-related-posts speedx-layout-' . esc_attr($attributes['layout']);

        ob_start();
        ?>
        <div class="<?php echo esc_attr($layout_class); ?>">
            <?php if (!empty($attributes['title'])) : ?>
                <h3 class="speedx-related-title"><?php echo esc_html($attributes['title']); ?></h3>
            <?php endif; ?>

            <div class="speedx-related-grid">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <article class="speedx-related-card">
                        <?php if ($attributes['showImage'] && has_post_thumbnail()) : ?>
                            <div class="speedx-related-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium', ['loading' => 'lazy']); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="speedx-related-content">
                            <h4 class="speedx-related-title-item">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h4>
                            <span class="speedx-related-date"><?php echo get_the_date(); ?></span>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        </div>
        <?php
        wp_reset_postdata();
        return ob_get_clean();
    }
}
