<?php
/**
 * WooCommerce Module
 *
 * Integrates WooCommerce support and customizations.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\WooCommerce;

use SpeedX\Core\Abstracts\Module;

class WooCommerce extends Module {

    /**
     * Initialize module
     *
     * @return void
     */
    public function init() {
        // Check if WooCommerce is active
        if (!class_exists('WooCommerce')) {
            return;
        }

        // Add WooCommerce support
        add_action('after_setup_theme', [$this, 'add_woocommerce_support']);

        // Custom WooCommerce styles
        add_action('wp_enqueue_scripts', [$this, 'enqueue_woocommerce_styles']);

        // Modify WooCommerce templates
        add_filter('woocommerce_enqueue_styles', [$this, 'manage_woocommerce_styles']);

        // Product gallery support
        add_filter('woocommerce_single_product_image_thumbnail_html', [$this, 'product_gallery_zoom'], 10, 2);

        // Cart fragments optimization
        add_filter('woocommerce_add_to_cart_fragments', [$this, 'optimize_cart_fragments']);

        // Mini cart customization
        add_filter('woocommerce_add_to_cart_redirect', [$this, 'customize_add_to_cart_redirect']);

        // AJAX add to cart
        add_action('wp_ajax_speedx_ajax_add_to_cart', [$this, 'ajax_add_to_cart']);
        add_action('wp_ajax_nopriv_speedx_ajax_add_to_cart', [$this, 'ajax_add_to_cart']);

        // Quick view functionality
        add_action('wp_footer', [$this, 'render_quick_view_modal']);
        add_action('wp_ajax_speedx_quick_view', [$this, 'handle_quick_view']);
        add_action('wp_ajax_nopriv_speedx_quick_view', [$this, 'handle_quick_view']);
    }

    /**
     * Add WooCommerce theme support
     *
     * @return void
     */
    public function add_woocommerce_support() {
        add_theme_support('woocommerce');
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');
    }

    /**
     * Enqueue WooCommerce-specific styles
     *
     * @return void
     */
    public function enqueue_woocommerce_styles() {
        wp_enqueue_style(
            'speedx-woocommerce',
            SPEEDX_ASSETS_URL . '/css/woocommerce.css',
            ['woocommerce-general'],
            SPEEDX_VERSION
        );

        wp_enqueue_script(
            'speedx-woocommerce',
            SPEEDX_ASSETS_URL . '/js/woocommerce.js',
            ['jquery', 'wc-cart-fragments'],
            SPEEDX_VERSION,
            true
        );

        wp_localize_script('speedx-woocommerce', 'speedxWoo', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('speedx_woo_nonce'),
            'strings' => [
                'addToCart' => __('Add to cart', 'speedx'),
                'viewCart' => __('View cart', 'speedx'),
                'quickView' => __('Quick View', 'speedx'),
                'loading' => __('Loading...', 'speedx'),
            ],
        ]);
    }

    /**
     * Manage WooCommerce stylesheet loading
     *
     * @param array $enqueue_styles
     * @return array
     */
    public function manage_woocommerce_styles($enqueue_styles) {
        // Optionally disable default WooCommerce styles if using custom
        // unset($enqueue_styles['woocommerce-general']);
        
        return $enqueue_styles;
    }

    /**
     * Add zoom functionality to product gallery
     *
     * @param string $thumbnail_html
     * @param int    $attachment_id
     * @return string
     */
    public function product_gallery_zoom($thumbnail_html, $attachment_id) {
        $thumbnail_html = str_replace('<li', '<li data-zoom="' . esc_attr(wp_get_attachment_url($attachment_id)) . '"', $thumbnail_html);
        return $thumbnail_html;
    }

    /**
     * Optimize cart fragments for better performance
     *
     * @param array $fragments
     * @return array
     */
    public function optimize_cart_fragments($fragments) {
        // Add custom cart fragment
        ob_start();
        ?>
        <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
        <?php
        $fragments['span.cart-count'] = ob_get_clean();

        return $fragments;
    }

    /**
     * Customize add to cart redirect URL
     *
     * @param string $url
     * @return string
     */
    public function customize_add_to_cart_redirect($url) {
        // Stay on same page after adding to cart (for AJAX experience)
        if (isset($_POST['add-to-cart'])) {
            return wp_get_referer();
        }
        return $url;
    }

    /**
     * Handle AJAX add to cart
     *
     * @return void
     */
    public function ajax_add_to_cart() {
        check_ajax_referer('speedx_woo_nonce', 'nonce');

        $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
        $quantity = isset($_POST['quantity']) ? absint($_POST['quantity']) : 1;

        if (!$product_id) {
            wp_send_json_error(['message' => __('Invalid product ID.', 'speedx')]);
        }

        $product = wc_get_product($product_id);

        if (!$product) {
            wp_send_json_error(['message' => __('Product not found.', 'speedx')]);
        }

        $cart_item_key = WC()->cart->add_to_cart($product_id, $quantity);

        if ($cart_item_key) {
            wp_send_json_success([
                'message' => sprintf(__('%s added to cart!', 'speedx'), $product->get_name()),
                'cart_count' => WC()->cart->get_cart_contents_count(),
                'cart_total' => WC()->cart->get_cart_total(),
            ]);
        } else {
            wp_send_json_error(['message' => __('Failed to add to cart.', 'speedx')]);
        }
    }

    /**
     * Render quick view modal
     *
     * @return void
     */
    public function render_quick_view_modal() {
        if (!is_shop() && !is_product_category() && !is_product_tag()) {
            return;
        }
        ?>
        <div id="speedx-quick-view-modal" class="speedx-modal" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="quick-view-title">
            <div class="speedx-modal-overlay"></div>
            <div class="speedx-modal-content">
                <button class="speedx-modal-close" aria-label="<?php esc_attr_e('Close quick view', 'speedx'); ?>">&times;</button>
                <div id="speedx-quick-view-content">
                    <div class="speedx-quick-view-loader"><?php esc_html_e('Loading...', 'speedx'); ?></div>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Handle quick view AJAX request
     *
     * @return void
     */
    public function handle_quick_view() {
        check_ajax_referer('speedx_woo_nonce', 'nonce');

        $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;

        if (!$product_id) {
            wp_send_json_error(['message' => __('Invalid product ID.', 'speedx')]);
        }

        $product = wc_get_product($product_id);

        if (!$product) {
            wp_send_json_error(['message' => __('Product not found.', 'speedx')]);
        }

        ob_start();
        ?>
        <div class="speedx-quick-view-product">
            <div class="quick-view-image">
                <?php echo $product->get_image('large'); ?>
            </div>
            <div class="quick-view-details">
                <h2 id="quick-view-title"><?php echo esc_html($product->get_name()); ?></h2>
                <div class="quick-view-price"><?php echo $product->get_price_html(); ?></div>
                <div class="quick-view-description">
                    <?php echo wpautop(wp_kses_post($product->get_short_description())); ?>
                </div>
                
                <?php if ($product->is_in_stock()) : ?>
                    <div class="quick-view-add-to-cart">
                        <button type="button" class="button add_to_cart_button" data-product_id="<?php echo esc_attr($product_id); ?>">
                            <?php esc_html_e('Add to cart', 'speedx'); ?>
                        </button>
                    </div>
                <?php else : ?>
                    <p class="stock out-of-stock"><?php esc_html_e('Out of stock', 'speedx'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php
        $content = ob_get_clean();

        wp_send_json_success(['html' => $content]);
    }
}
