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

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Search Handler Class
 */
class SearchHandler {

    /**
     * Handle search request
     *
     * @return array
     */
    public function handle() {
        $query = isset( $_POST['query'] ) ? sanitize_text_field( $_POST['query'] ) : '';
        $post_type = isset( $_POST['post_type'] ) ? sanitize_text_field( $_POST['post_type'] ) : 'any';
        $posts_per_page = isset( $_POST['posts_per_page'] ) ? absint( $_POST['posts_per_page'] ) : 5;

        if ( empty( $query ) ) {
            return [
                'html'    => '',
                'count'   => 0,
                'message' => __( 'Please enter a search term.', 'speedx' ),
            ];
        }

        $args = [
            's'              => $query,
            'post_type'      => explode( ',', $post_type ),
            'posts_per_page' => $posts_per_page,
            'post_status'    => 'publish',
        ];

        $search_query = new \WP_Query( $args );

        if ( ! $search_query->have_posts() ) {
            return [
                'html'    => '<p class="speedx-search-no-results">' . __( 'No results found.', 'speedx' ) . '</p>',
                'count'   => 0,
                'message' => '',
            ];
        }

        ob_start();

        echo '<ul class="speedx-search-results">';
        while ( $search_query->have_posts() ) {
            $search_query->the_post();
            ?>
            <li class="speedx-search-result">
                <a href="<?php the_permalink(); ?>">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="speedx-search-thumbnail">
                            <?php the_post_thumbnail( 'thumbnail' ); ?>
                        </div>
                    <?php endif; ?>
                    <div class="speedx-search-info">
                        <h4 class="speedx-search-title"><?php the_title(); ?></h4>
                        <span class="speedx-search-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 15 ); ?></span>
                    </div>
                </a>
            </li>
            <?php
        }
        echo '</ul>';

        $html = ob_get_clean();

        wp_reset_postdata();

        return [
            'html'    => $html,
            'count'   => $search_query->found_posts,
            'message' => '',
        ];
    }
}
