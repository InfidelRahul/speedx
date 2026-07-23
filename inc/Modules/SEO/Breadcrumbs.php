<?php
/**
 * Breadcrumbs Generator with Schema Markup
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\SEO;

/**
 * Class Breadcrumbs
 *
 * Generates dynamic breadcrumb navigation with optional Schema.org markup.
 */
class Breadcrumbs {

    /**
     * Initialize breadcrumbs.
     */
    public function init(): void {
        // Shortcode to display breadcrumbs anywhere
        add_shortcode('speedx_breadcrumbs', [$this, 'render']);
    }

    /**
     * Render breadcrumbs HTML.
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function render(array $atts = []): string {
        $atts = shortcode_atts([
            'show_home' => true,
            'home_text' => __('Home', 'speedx'),
            'separator' => '/',
            'schema'    => true,
        ], $atts);

        $crumbs = $this->get_crumbs();

        if (empty($crumbs)) {
            return '';
        }

        $output = '<nav class="speedx-breadcrumbs" aria-label="' . esc_attr__('Breadcrumb', 'speedx') . '">';
        
        if ($atts['schema']) {
            $output .= '<script type="application/ld+json">' . wp_json_encode($this->get_schema_data($crumbs)) . '</script>';
        }

        $output .= '<ul class="breadcrumbs-list">';

        foreach ($crumbs as $index => $crumb) {
            $is_last = ($index === count($crumbs) - 1);
            
            $output .= '<li class="breadcrumb-item' . ($is_last ? ' active' : '') . '" ' . ($atts['schema'] ? 'itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"' : '') . '>';
            
            if (!$is_last && !empty($crumb['url'])) {
                $output .= '<a href="' . esc_url($crumb['url']) . '" ' . ($atts['schema'] ? 'itemprop="item"' : '') . '>';
                $output .= '<span ' . ($atts['schema'] ? 'itemprop="name"' : '') . '>' . esc_html($crumb['text']) . '</span>';
                $output .= '</a>';
                if ($atts['schema']) {
                    $output .= '<meta itemprop="position" content="' . esc_attr($index + 1) . '" />';
                }
            } else {
                $output .= '<span class="current" ' . ($atts['schema'] ? 'aria-current="page"' : '') . '>' . esc_html($crumb['text']) . '</span>';
                if ($atts['schema']) {
                    $output .= '<meta itemprop="position" content="' . esc_attr($index + 1) . '" />';
                }
            }

            if (!$is_last) {
                $output .= '<span class="separator">' . esc_html($atts['separator']) . '</span>';
            }

            $output .= '</li>';
        }

        $output .= '</ul></nav>';

        return $output;
    }

    /**
     * Get breadcrumb trail array.
     *
     * @return array
     */
    private function get_crumbs(): array {
        $crumbs = [];
        
        // Home
        $crumbs[] = [
            'text' => __('Home', 'speedx'),
            'url'  => home_url('/'),
        ];

        if (is_front_page()) {
            return $crumbs;
        }

        if (is_home()) {
            // Blog page
            $crumbs[] = ['text' => __('Blog', 'speedx'), 'url' => ''];
            return $crumbs;
        }

        if (is_category() || is_tag() || is_tax()) {
            $term = get_queried_object();
            if ($term) {
                $crumbs[] = ['text' => $term->name, 'url' => ''];
            }
        } elseif (is_singular()) {
            $post = get_queried_object();
            if ($post) {
                // Add parent pages if hierarchical
                if ($post->post_parent) {
                    $ancestors = get_post_ancestors($post->ID);
                    $ancestors = array_reverse($ancestors);
                    foreach ($ancestors as $ancestor_id) {
                        $parent = get_post($ancestor_id);
                        if ($parent) {
                            $crumbs[] = ['text' => $parent->post_title, 'url' => get_permalink($parent)];
                        }
                    }
                }
                $crumbs[] = ['text' => $post->post_title, 'url' => ''];
            }
        } elseif (is_search()) {
            $crumbs[] = ['text' => sprintf(__('Search Results for "%s"', 'speedx'), get_search_query()), 'url' => ''];
        } elseif (is_404()) {
            $crumbs[] = ['text' => __('Page Not Found', 'speedx'), 'url' => ''];
        }

        return $crumbs;
    }

    /**
     * Generate Schema.org data for breadcrumbs.
     *
     * @param array $crumbs
     * @return array
     */
    private function get_schema_data(array $crumbs): array {
        $items = [];
        foreach ($crumbs as $index => $crumb) {
            $items[] = [
                '@type'    => 'ListItem',
                'position' => $index + 1,
                'name'     => $crumb['text'],
                'item'     => !empty($crumb['url']) ? $crumb['url'] : home_url('/'),
            ];
        }

        return [
            '@context'           => 'https://schema.org',
            '@type'              => 'BreadcrumbList',
            'itemListElement'    => $items,
        ];
    }
}
