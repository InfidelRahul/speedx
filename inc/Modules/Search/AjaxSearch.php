<?php
/**
 * AJAX Search Handler
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Search;

/**
 * Class AjaxSearch
 *
 * Handles AJAX search requests and returns JSON results.
 */
class AjaxSearch {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_action('wp_ajax_speedx_ajax_search', [$this, 'handle_ajax_search']);
        add_action('wp_ajax_nopriv_speedx_ajax_search', [$this, 'handle_ajax_search']);
    }

    /**
     * Handle AJAX search request.
     */
    public function handle_ajax_search(): void {
        // Verify Nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'speedx_search_nonce')) {
            wp_send_json_error(['message' => __('Security check failed.', 'speedx')]);
        }

        $search_query = isset($_POST['s']) ? sanitize_text_field(wp_unslash($_POST['s'])) : '';
        $post_type    = isset($_POST['post_type']) ? sanitize_text_field(wp_unslash($_POST['post_type'])) : 'any';
        $category     = isset($_POST['category']) ? sanitize_text_field(wp_unslash($_POST['category'])) : '';
        $paged        = isset($_POST['paged']) ? absint($_POST['paged']) : 1;

        if (empty($search_query)) {
            wp_send_json_error(['message' => __('Please enter a search term.', 'speedx')]);
        }

        $args = [
            's'              => $search_query,
            'post_type'      => ($post_type === 'any' || $post_type === 'all') ? 'any' : $post_type,
            'posts_per_page' => 10,
            'paged'          => $paged,
            'post_status'    => 'publish',
        ];

        // Add Category Filter
        if (!empty($category)) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'category',
                    'field'    => 'slug',
                    'terms'    => $category,
                ]
            ];
        }

        $query = new \WP_Query($args);
        $results = [];

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                
                $id = get_the_ID();
                $title = get_the_title();
                $excerpt = get_the_excerpt();
                $permalink = get_permalink();
                $thumbnail = get_the_post_thumbnail_url($id, 'thumbnail');
                
                // Highlight search terms in title
                $highlighted_title = $this->highlight_terms($title, $search_query);
                $highlighted_excerpt = $this->highlight_terms($excerpt, $search_query);

                $results[] = [
                    'id'        => $id,
                    'title'     => $highlighted_title,
                    'excerpt'   => $highlighted_excerpt,
                    'url'       => $permalink,
                    'thumbnail' => $thumbnail ?: null,
                    'type'      => get_post_type(),
                    'score'     => $this->calculate_relevance_score($title, $excerpt, $search_query),
                ];
            }
            wp_reset_postdata();
            
            // Sort by relevance score
            usort($results, function($a, $b) {
                return $b['score'] <=> $a['score'];
            });

            wp_send_json_success([
                'results'      => $results,
                'found_posts'  => $query->found_posts,
                'max_pages'    => $query->max_num_pages,
                'current_page' => $paged,
            ]);
        } else {
            wp_send_json_success([
                'results'      => [],
                'found_posts'  => 0,
                'message'      => __('No results found.', 'speedx'),
            ]);
        }
    }

    /**
     * Highlight search terms in text.
     *
     * @param string $text The text to search in.
     * @param string $term The search term.
     * @return string
     */
    private function highlight_terms(string $text, string $term): string {
        $terms = explode(' ', $term);
        foreach ($terms as $t) {
            if (strlen($t) < 3) continue;
            $text = preg_replace('/(' . preg_quote($t, '/') . ')/i', '<mark>$1</mark>', $text);
        }
        return $text;
    }

    /**
     * Calculate a simple relevance score.
     *
     * @param string $title Post title.
     * @param string $excerpt Post excerpt.
     * @param string $term Search term.
     * @return int
     */
    private function calculate_relevance_score(string $title, string $excerpt, string $term): int {
        $score = 0;
        $title_lower = strtolower($title);
        $excerpt_lower = strtolower($excerpt);
        $term_lower = strtolower($term);

        if (strpos($title_lower, $term_lower) !== false) {
            $score += 10;
        }
        if (strpos($excerpt_lower, $term_lower) !== false) {
            $score += 5;
        }
        
        return $score;
    }
}
