<?php
/**
 * Pagination Handler
 *
 * Handles AJAX pagination requests.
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
 * Pagination Handler Class
 */
class PaginationHandler {

    /**
     * Handle pagination request
     *
     * @return array
     */
    public function handle() {
        $page = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
        $posts_per_page = isset( $_POST['posts_per_page'] ) ? absint( $_POST['posts_per_page'] ) : 10;
        $post_type = isset( $_POST['post_type'] ) ? sanitize_text_field( $_POST['post_type'] ) : 'post';
        $category = isset( $_POST['category'] ) ? sanitize_text_field( $_POST['category'] ) : '';

        $args = [
            'post_type'      => $post_type,
            'posts_per_page' => $posts_per_page,
            'paged'          => $page,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        if ( ! empty( $category ) ) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'category',
                    'field'    => 'slug',
                    'terms'    => explode( ',', $category ),
                ],
            ];
        }

        $query = new \WP_Query( $args );

        if ( ! $query->have_posts() ) {
            return [
                'html'          => '',
                'has_more'      => false,
                'current_page'  => $page,
                'total_pages'   => 0,
            ];
        }

        ob_start();

        // Load template part for post loop
        while ( $query->have_posts() ) {
            $query->the_post();
            get_template_part( 'template-parts/content', get_post_format() );
        }

        $html = ob_get_clean();

        wp_reset_postdata();

        return [
            'html'          => $html,
            'has_more'      => $page < $query->max_num_pages,
            'current_page'  => $page,
            'total_pages'   => $query->max_num_pages,
        ];
    }
}
