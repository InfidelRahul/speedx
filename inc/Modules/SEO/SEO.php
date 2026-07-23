<?php
/**
 * SEO Module Core
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\SEO;

/**
 * Class SEO
 *
 * Main SEO module handling meta tags, canonical URLs, and initialization of sub-components.
 */
class SEO {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_action('wp_head', [$this, 'add_meta_tags'], 1);
        add_filter('pre_get_document_title', [$this, 'filter_title'], 10);
        add_action('wp_head', [$this, 'add_canonical'], 5);
        
        // Initialize sub-components
        (new SchemaGenerator())->init();
        (new Breadcrumbs())->init();
        (new ImageSEO())->init();
    }

    /**
     * Add essential SEO meta tags.
     */
    public function add_meta_tags(): void {
        // Viewport
        echo '<meta name="viewport" content="width=device-width, initial-scale=1">' . "\n";
        
        // Charset
        echo '<meta charset="' . esc_attr(get_bloginfo('charset')) . '">' . "\n";

        // Robots
        if (is_search() || is_404()) {
            echo '<meta name="robots" content="noindex, nofollow">' . "\n";
        } else {
            echo '<meta name="robots" content="index, follow">' . "\n";
        }

        // Author
        if (is_single() || is_page()) {
            $post = get_post();
            if ($post && !empty($post->post_author)) {
                $user = get_userdata($post->post_author);
                if ($user) {
                    echo '<meta name="author" content="' . esc_attr($user->display_name) . '">' . "\n";
                }
            }
        }
    }

    /**
     * Filter document title for better SEO structure.
     *
     * @param string $title The default title.
     * @return string
     */
    public function filter_title(string $title): string {
        $sep = apply_filters('document_title_separator', '-');
        $name = get_bloginfo('name');
        
        if (is_front_page()) {
            return $name . ' ' . $sep . ' ' . get_bloginfo('description');
        }

        if (is_home()) {
            return 'Blog ' . $sep . ' ' . $name;
        }

        return $title;
    }

    /**
     * Add canonical URL to prevent duplicate content.
     */
    public function add_canonical(): void {
        if (is_singular()) {
            $url = get_permalink();
        } elseif (is_home()) {
            $url = get_permalink(get_option('page_for_posts'));
        } elseif (is_search()) {
            $url = get_search_link();
        } else {
            $url = (is_ssl() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        }

        if (!empty($url)) {
            echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
        }
    }
}
