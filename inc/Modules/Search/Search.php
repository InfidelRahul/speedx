<?php
/**
 * Advanced Search Core Module
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Search;

/**
 * Class Search
 *
 * Handles custom search query variables and main search logic.
 */
class Search {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_action('init', [$this, 'register_query_vars']);
        add_action('pre_get_posts', [$this, 'modify_search_query']);
        add_filter('search_form_format', [$this, 'custom_search_form_html']);
    }

    /**
     * Register custom query variables for filtering.
     *
     * @param array $vars Existing query vars.
     * @return array
     */
    public function register_query_vars($vars): array {
        // Ensure $vars is always an array
        if (!is_array($vars)) {
            $vars = [];
        }
        
        $vars[] = 'speedx_post_type';
        $vars[] = 'speedx_category';
        $vars[] = 'speedx_date_range';
        return $vars;
    }

    /**
     * Modify the main search query based on custom vars.
     *
     * @param \WP_Query $query The WordPress query object.
     */
    public function modify_search_query($query): void {
        if (!is_admin() && $query->is_main_query() && $query->is_search()) {
            
            // Filter by Post Type
            $post_type = get_query_var('speedx_post_type');
            if ($post_type && $post_type !== 'all') {
                $query->set('post_type', sanitize_text_field($post_type));
            }

            // Filter by Category/Taxonomy
            $category = get_query_var('speedx_category');
            if ($category) {
                $query->set('tax_query', [
                    [
                        'taxonomy' => 'category',
                        'field'    => 'slug',
                        'terms'    => sanitize_text_field($category),
                    ]
                ]);
            }

            // Date Range Filter (Example: 'last-week', 'last-month')
            $date_range = get_query_var('speedx_date_range');
            if ($date_range) {
                $date_query = $this->get_date_query($date_range);
                if ($date_query) {
                    $query->set('date_query', $date_query);
                }
            }
        }
    }

    /**
     * Generate date query array based on range slug.
     *
     * @param string $range The date range slug.
     * @return array|null
     */
    private function get_date_query(string $range): ?array {
        switch ($range) {
            case 'last-week':
                return [['after' => '1 week ago', 'inclusive' => true]];
            case 'last-month':
                return [['after' => '1 month ago', 'inclusive' => true]];
            case 'last-year':
                return [['after' => '1 year ago', 'inclusive' => true]];
            default:
                return null;
        }
    }

    /**
     * Custom search form HTML structure.
     *
     * @param string $format The default format.
     * @return string
     */
    public function custom_search_form_html(string $format): string {
        ob_start();
        ?>
        <form role="search" method="get" class="speedx-search-form" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="search-field"><?php echo esc_html_x('Search for:', 'label', 'speedx'); ?></label>
            <input type="search" id="search-field" class="search-field" placeholder="<?php echo esc_attr_x('Search &hellip;', 'placeholder', 'speedx'); ?>" value="<?php echo get_search_query(); ?>" name="s" />
            <button type="submit" class="search-submit">
                <span class="screen-reader-text"><?php echo esc_html_x('Search', 'submit button', 'speedx'); ?></span>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </button>
            <?php wp_nonce_field('speedx_search_action', 'speedx_search_nonce'); ?>
        </form>
        <?php
        return ob_get_clean();
    }
}
