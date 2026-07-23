<?php
/**
 * Search Handler
 * 
 * Handles AJAX search requests.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Ajax\Handlers;

class SearchHandler {

    /**
     * Handle search request
     *
     * @return array
     */
    public function handle() {
        $search_query = isset($_POST['search_query']) ? sanitize_text_field($_POST['search_query']) : '';
        $posts_per_page = isset($_POST['posts_per_page']) ? absint($_POST['posts_per_page']) : 5;
        $post_types = isset($_POST['post_types']) ? explode(',', sanitize_text_field($_POST['post_types'])) : ['post'];

        if (empty($search_query)) {
            return [
                'html' => '',
                'count' => 0,
                'message' => __('Please enter a search term.', 'speedx'),
            ];
        }

        $args = [
            's' => $search_query,
            'posts_per_page' => $posts_per_page,
            'post_type' => $post_types,
            'post_status' => 'publish',
        ];

        $query = new \WP_Query($args);

        if (!$query->have_posts()) {
            return [
                'html' => '<p class="no-results">' . __('No results found.', 'speedx') . '</p>',
                'count' => 0,
                'message' => '',
            ];
        }

        ob_start();
        
        echo '<ul class="search-results">';
        while ($query->have_posts()) {
            $query->the_post();
            ?>
            <li class="search-result-item">
                <a href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="search-result-thumbnail">
                            <?php the_post_thumbnail('thumbnail'); ?>
                        </div>
                    <?php endif; ?>
                    <div class="search-result-content">
                        <h4 class="search-result-title"><?php the_title(); ?></h4>
                        <div class="search-result-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></div>
                    </div>
                </a>
            </li>
            <?php
        }
        echo '</ul>';
        
        $html = ob_get_clean();

        wp_reset_postdata();

        return [
            'html' => $html,
            'count' => $query->found_posts,
            'total_pages' => $query->max_num_pages,
            'message' => '',
        ];
    }
}
