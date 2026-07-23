<?php
/**
 * Schema Generator for JSON-LD Structured Data
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\SEO;

/**
 * Class SchemaGenerator
 *
 * Generates and outputs JSON-LD structured data for rich snippets.
 */
class SchemaGenerator {

    /**
     * Initialize the schema generator.
     */
    public function init(): void {
        add_action('wp_head', [$this, 'output_schema'], 20);
    }

    /**
     * Output appropriate schema based on context.
     */
    public function output_schema(): void {
        $schema = [];

        if (is_front_page()) {
            $schema = $this->get_website_schema();
        } elseif (is_singular('post')) {
            $schema = $this->get_article_schema();
        } elseif (is_singular('product') && class_exists('WooCommerce')) {
            $schema = $this->get_product_schema();
        } elseif (is_author()) {
            $schema = $this->get_person_schema();
        }

        if (!empty($schema)) {
            echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
        }
    }

    /**
     * Get Website schema.
     *
     * @return array
     */
    private function get_website_schema(): array {
        return [
            '@context' => 'https://schema.org',
            '@type'    => 'WebSite',
            'name'     => get_bloginfo('name'),
            'url'      => home_url('/'),
            'potentialAction' => [
                '@type'       => 'SearchAction',
                'target'      => home_url('/?s={search_term_string}'),
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /**
     * Get Article schema.
     *
     * @return array
     */
    private function get_article_schema(): array {
        $post = get_post();
        if (!$post) return [];

        $author_id = $post->post_author;
        $author_name = get_the_author_meta('display_name', $author_id);

        return [
            '@context'      => 'https://schema.org',
            '@type'         => 'Article',
            'headline'      => get_the_title(),
            'datePublished' => get_the_date('c'),
            'dateModified'  => get_the_modified_date('c'),
            'author'        => [
                '@type' => 'Person',
                'name'  => $author_name,
            ],
            'publisher'     => [
                '@type' => 'Organization',
                'name'  => get_bloginfo('name'),
                'logo'  => [
                    '@type' => 'ImageObject',
                    'url'   => get_custom_logo() ? wp_get_attachment_image_src(get_custom_logo()->ID, 'full')[0] : '',
                ],
            ],
            'description'   => get_the_excerpt(),
        ];
    }

    /**
     * Get Product schema (WooCommerce).
     *
     * @return array
     */
    private function get_product_schema(): array {
        if (!class_exists('WooCommerce') || !is_product()) return [];

        global $product;
        
        return [
            '@context'      => 'https://schema.org/',
            '@type'         => 'Product',
            'name'          => $product->get_name(),
            'image'         => wp_get_attachment_image_src(get_post_thumbnail_id(), 'full')[0],
            'description'   => $product->get_short_description(),
            'sku'           => $product->get_sku(),
            'offers'        => [
                '@type'         => 'Offer',
                'price'         => $product->get_price(),
                'priceCurrency' => get_woocommerce_currency(),
                'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            ],
        ];
    }

    /**
     * Get Person schema.
     *
     * @return array
     */
    private function get_person_schema(): array {
        $user_id = get_queried_object_id();
        $user = get_userdata($user_id);
        if (!$user) return [];

        return [
            '@context' => 'https://schema.org',
            '@type'    => 'Person',
            'name'     => $user->display_name,
            'url'      => get_author_posts_url($user_id),
        ];
    }
}
