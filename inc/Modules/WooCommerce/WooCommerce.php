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

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * WooCommerce Class
 */
class WooCommerce {

    /**
     * Initialize module
     *
     * @return void
     */
    public function init() {
        // Check if WooCommerce is active
        if ( ! class_exists( 'WooCommerce' ) ) {
            return;
        }

        // Add WooCommerce support
        add_action( 'after_setup_theme', [ $this, 'add_woocommerce_support' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_filter( 'woocommerce_add_to_cart_fragments', [ $this, 'cart_fragments' ] );
        add_action( 'wp_footer', [ $this, 'quick_view_modal' ] );
        add_action( 'wp_ajax_speedx_quick_view', [ $this, 'ajax_quick_view' ] );
        add_action( 'wp_ajax_nopriv_speedx_quick_view', [ $this, 'ajax_quick_view' ] );
    }

    /**
     * Add WooCommerce theme support
     *
     * @return void
     */
    public function add_woocommerce_support() {
        add_theme_support( 'woocommerce' );
        add_theme_support( 'wc-product-gallery-zoom' );
        add_theme_support( 'wc-product-gallery-lightbox' );
        add_theme_support( 'wc-product-gallery-slider' );
    }

    /**
     * Enqueue WooCommerce assets
     *
     * @return void
     */
    public function enqueue_assets() {
        wp_enqueue_style(
            'speedx-woocommerce',
            SPEEDX_ASSETS_URL . 'css/woocommerce.css',
            [ 'woocommerce-general' ],
            SPEEDX_VERSION
        );

        wp_enqueue_script(
            'speedx-woocommerce',
            SPEEDX_ASSETS_URL . 'js/woocommerce.js',
            [ 'jquery', 'wc-add-to-cart' ],
            SPEEDX_VERSION,
            true
        );

        wp_localize_script(
            'speedx-woocommerce',
            'speedxWoo',
            [
                'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
                'nonce'     => wp_create_nonce( 'speedx_woo_nonce' ),
                'strings'   => [
                    'viewProduct' => __( 'Quick View', 'speedx' ),
                    'addToCart'   => __( 'Add to Cart', 'speedx' ),
                ],
            ]
        );
    }

    /**
     * Update cart fragments for AJAX
     *
     * @param array $fragments The cart fragments.
     * @return array
     */
    public function cart_fragments( $fragments ) {
        ob_start();
        ?>
        <span class="speedx-cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
        <span class="speedx-cart-total"><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span>
        <?php
        $fragments['.speedx-cart-count'] = ob_get_clean();

        ob_start();
        ?>
        <span class="speedx-cart-total"><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span>
        <?php
        $fragments['.speedx-cart-total'] = ob_get_clean();

        return $fragments;
    }

    /**
     * Render quick view modal
     *
     * @return void
     */
    public function quick_view_modal() {
        ?>
        <div id="speedx-quick-view-modal" class="speedx-modal" style="display: none;">
            <div class="speedx-modal-overlay"></div>
            <div class="speedx-modal-content">
                <button class="speedx-modal-close" aria-label="<?php esc_attr_e( 'Close', 'speedx' ); ?>">
                    <span class="dashicons dashicons-no"></span>
                </button>
                <div class="speedx-quick-view-container">
                    <div class="speedx-quick-view-loader">
                        <span class="speedx-spinner"></span>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Handle AJAX quick view request
     *
     * @return void
     */
    public function ajax_quick_view() {
        // Verify nonce
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'speedx_woo_nonce' ) ) {
            wp_send_json_error( [ 'message' => __( 'Security check failed.', 'speedx' ) ], 403 );
        }

        $product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;

        if ( ! $product_id ) {
            wp_send_json_error( [ 'message' => __( 'Invalid product ID.', 'speedx' ) ], 400 );
        }

        $product = wc_get_product( $product_id );

        if ( ! $product ) {
            wp_send_json_error( [ 'message' => __( 'Product not found.', 'speedx' ) ], 404 );
        }

        ob_start();
        ?>
        <div class="speedx-quick-view-product">
            <div class="speedx-quick-view-image">
                <?php echo $product->get_image( 'large' ); ?>
            </div>
            <div class="speedx-quick-view-details">
                <h2 class="speedx-quick-view-title"><?php echo esc_html( $product->get_name() ); ?></h2>
                <div class="speedx-quick-view-price">
                    <?php echo $product->get_price_html(); ?>
                </div>
                <div class="speedx-quick-view-description">
                    <?php echo wpautop( wp_kses_post( $product->get_short_description() ) ); ?>
                </div>
                <?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
                    <div class="speedx-quick-view-add-to-cart">
                        <?php woocommerce_template_single_add_to_cart(); ?>
                    </div>
                <?php else : ?>
                    <p class="speedx-out-of-stock"><?php esc_html_e( 'Out of stock', 'speedx' ); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php
        $html = ob_get_clean();

        wp_send_json_success( [ 'html' => $html ] );
    }

    /**
     * Render WooCommerce content area.
     * Used by woocommerce.php template to maintain DRY principle.
     *
     * @since 1.0.0
     */
    public static function render_content(): void {
        if ( ! function_exists( 'woocommerce_content' ) ) {
            // Fallback if WooCommerce is not active
            while ( have_posts() ) :
                the_post();
                the_content();
            endwhile;
            return;
        }

        // Output standard WooCommerce content
        woocommerce_content();
    }
}
