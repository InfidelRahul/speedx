<?php
/**
 * Search Filters Generator
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Search;

/**
 * Class Filters
 *
 * Generates dynamic filter UI for search results.
 */
class Filters {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_shortcode('speedx_search_filters', [$this, 'render_filters_shortcode']);
        add_action('speedx_search_filters', [$this, 'render_filters_action']);
    }

    /**
     * Render filters via shortcode.
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function render_filters_shortcode(array $atts): string {
        ob_start();
        $this->render_filters_html();
        return ob_get_clean();
    }

    /**
     * Render filters via action hook.
     */
    public function render_filters_action(): void {
        $this->render_filters_html();
    }

    /**
     * Main HTML renderer for filters.
     */
    private function render_filters_html(): void {
        $post_types = get_post_types(['public' => true, 'exclude_from_search' => false], 'objects');
        $categories = get_categories(['hide_empty' => true]);
        ?>
        <div class="speedx-search-filters" id="speedx-search-filters">
            
            <!-- Post Type Filter -->
            <div class="filter-group filter-post-type">
                <label for="filter-post-type"><?php esc_html_e('Type', 'speedx'); ?></label>
                <select id="filter-post-type" name="speedx_post_type" data-filter="post_type">
                    <option value="all"><?php esc_html_e('All Types', 'speedx'); ?></option>
                    <?php foreach ($post_types as $pt) : ?>
                        <option value="<?php echo esc_attr($pt->name); ?>" <?php selected(get_query_var('speedx_post_type'), $pt->name); ?>>
                            <?php echo esc_html($pt->labels->singular_name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Category Filter -->
            <div class="filter-group filter-category">
                <label for="filter-category"><?php esc_html_e('Category', 'speedx'); ?></label>
                <select id="filter-category" name="speedx_category" data-filter="category">
                    <option value=""><?php esc_html_e('All Categories', 'speedx'); ?></option>
                    <?php foreach ($categories as $cat) : ?>
                        <option value="<?php echo esc_attr($cat->slug); ?>" <?php selected(get_query_var('speedx_category'), $cat->slug); ?>>
                            <?php echo esc_html($cat->name); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Date Range Filter -->
            <div class="filter-group filter-date">
                <label for="filter-date"><?php esc_html_e('Date', 'speedx'); ?></label>
                <select id="filter-date" name="speedx_date_range" data-filter="date">
                    <option value=""><?php esc_html_e('Any Time', 'speedx'); ?></option>
                    <option value="last-week" <?php selected(get_query_var('speedx_date_range'), 'last-week'); ?>><?php esc_html_e('Last Week', 'speedx'); ?></option>
                    <option value="last-month" <?php selected(get_query_var('speedx_date_range'), 'last-month'); ?>><?php esc_html_e('Last Month', 'speedx'); ?></option>
                    <option value="last-year" <?php selected(get_query_var('speedx_date_range'), 'last-year'); ?>><?php esc_html_e('Last Year', 'speedx'); ?></option>
                </select>
            </div>

            <!-- Reset Button -->
            <button type="button" class="filter-reset" id="filter-reset">
                <?php esc_html_e('Reset', 'speedx'); ?>
            </button>
        </div>
        <?php
    }
}
