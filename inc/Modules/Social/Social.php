<?php
/**
 * Social Media Integration Core
 *
 * Handles Open Graph, Twitter Cards, and Social Schema.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Social;

/**
 * Class Social
 */
class Social {

    /**
     * Initialize module.
     */
    public function init(): void {
        add_action('wp_head', [$this, 'add_opengraph_meta']);
        add_action('wp_head', [$this, 'add_twitter_card_meta']);
        add_filter('wpseo_opengraph_url', [$this, 'canonical_url']);
        add_action('wp_footer', [$this, 'add_social_schema'], 20);
    }

    /**
     * Add Open Graph Meta Tags.
     */
    public function add_opengraph_meta(): void {
        if (is_singular()) {
            global $post;
            $title = get_the_title($post);
            $desc  = get_the_excerpt($post);
            $image = get_the_post_thumbnail_url($post, 'large');
            $url   = get_permalink($post);
        } else {
            $title = get_bloginfo('name');
            $desc  = get_bloginfo('description');
            $image = get_option('speedx_options')['social_og_image'] ?? '';
            $url   = home_url();
        }

        echo '<meta property="og:title" content="' . esc_attr($title) . '" />' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($desc) . '" />' . "\n";
        echo '<meta property="og:url" content="' . esc_url($url) . '" />' . "\n";
        echo '<meta property="og:type" content="' . (is_singular() ? 'article' : 'website') . '" />' . "\n";
        
        if ($image) {
            echo '<meta property="og:image" content="' . esc_url($image) . '" />' . "\n";
        }
    }

    /**
     * Add Twitter Card Meta Tags.
     */
    public function add_twitter_card_meta(): void {
        if (is_singular()) {
            global $post;
            $title = get_the_title($post);
            $desc  = get_the_excerpt($post);
            $image = get_the_post_thumbnail_url($post, 'large');
        } else {
            $title = get_bloginfo('name');
            $desc  = get_bloginfo('description');
            $image = get_option('speedx_options')['social_og_image'] ?? '';
        }

        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($title) . '" />' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($desc) . '" />' . "\n";
        
        if ($image) {
            echo '<meta name="twitter:image" content="' . esc_url($image) . '" />' . "\n";
        }
    }

    /**
     * Add Social Schema (JSON-LD).
     */
    public function add_social_schema(): void {
        $profiles = [];
        $options  = get_option('speedx_options', []);
        
        if (!empty($options['social_profiles'])) {
            foreach ($options['social_profiles'] as $profile) {
                if (!empty($profile['url'])) {
                    $profiles[] = $profile['url'];
                }
            }
        }

        if (empty($profiles)) {
            return;
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            'url'      => home_url(),
            'sameAs'   => $profiles,
        ];

        echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
    }

    /**
     * Ensure canonical URL for OG.
     *
     * @param string $url Current URL.
     * @return string
     */
    public function canonical_url($url): string {
        return get_permalink();
    }
}
