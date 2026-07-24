<?php
/**
 * Sidebar Module
 * 
 * Registers widget areas and manages sidebar logic.
 * Handles conditional sidebars based on page/post meta.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Sidebar;

use SpeedX\Core\Bootstrap;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Sidebar {

	/**
	 * Initialize module.
	 */
	public function init() {
		add_action( 'widgets_init', array( $this, 'register_sidebars' ) );
		add_filter( 'speedx_sidebar_layout', array( $this, 'get_sidebar_layout' ), 10, 2 );
		add_filter( 'body_class', array( $this, 'add_body_classes' ) );
	}

	/**
	 * Register widget areas.
	 */
	public function register_sidebars() {
		// Primary Sidebar.
		register_sidebar(
			array(
				'name'          => esc_html__( 'Primary Sidebar', 'speedx' ),
				'id'            => 'sidebar-primary',
				'description'   => esc_html__( 'Main sidebar used across the site.', 'speedx' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);

		// Secondary Sidebar.
		register_sidebar(
			array(
				'name'          => esc_html__( 'Secondary Sidebar', 'speedx' ),
				'id'            => 'sidebar-secondary',
				'description'   => esc_html__( 'Secondary sidebar for blog archives.', 'speedx' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);

		// Shop Sidebar.
		register_sidebar(
			array(
				'name'          => esc_html__( 'Shop Sidebar', 'speedx' ),
				'id'            => 'sidebar-shop',
				'description'   => esc_html__( 'Sidebar for WooCommerce shop pages.', 'speedx' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);

		// Footer Widget Areas (1-4).
		for ( $i = 1; $i <= 4; $i++ ) {
			register_sidebar(
				array(
					'name'          => sprintf( esc_html__( 'Footer Column %d', 'speedx' ), $i ),
					'id'            => 'footer-' . $i,
					'description'   => esc_html__( 'Widget area in footer column.', 'speedx' ),
					'before_widget' => '<div id="%1$s" class="widget %2$s">',
					'after_widget'  => '</div>',
					'before_title'  => '<h4 class="widget-title">',
					'after_title'   => '</h4>',
				)
			);
		}

		// Mobile Menu Sidebar.
		register_sidebar(
			array(
				'name'          => esc_html__( 'Mobile Menu', 'speedx' ),
				'id'            => 'mobile-menu',
				'description'   => esc_html__( 'Widgets displayed inside mobile menu drawer.', 'speedx' ),
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4 class="widget-title">',
				'after_title'   => '</h4>',
			)
		);
	}

	/**
	 * Get sidebar layout based on options/meta.
	 *
	 * @param string $layout    Current layout.
	 * @param string $context   Context (blog, single, page, shop).
	 * @return string           Modified layout.
	 */
	public function get_sidebar_layout( $layout, $context ) {
		// Check page/post meta first.
		if ( is_singular() ) {
			$post_id = get_the_ID();
			$meta_layout = get_post_meta( $post_id, '_speedx_sidebar_layout', true );
			if ( ! empty( $meta_layout ) ) {
				return $meta_layout;
			}
		}

		// Fall back to global options.
		if ( function_exists( 'speedx_get_option' ) ) {
			switch ( $context ) {
				case 'blog':
					return speedx_get_option( 'blog-sidebar-layout', 'right-sidebar' );
				case 'single':
					return speedx_get_option( 'single-sidebar-layout', 'right-sidebar' );
				case 'page':
					return speedx_get_option( 'page-sidebar-layout', 'no-sidebar' );
				case 'shop':
					return speedx_get_option( 'shop-sidebar-layout', 'right-sidebar' );
			}
		}

		return $layout;
	}

	/**
	 * Add body classes for sidebar layout.
	 *
	 * @param array $classes Existing body classes.
	 * @return array         Modified classes.
	 */
	public function add_body_classes( $classes ) {
		$layout = 'no-sidebar';

		if ( is_home() || is_archive() ) {
			$layout = apply_filters( 'speedx_sidebar_layout', $layout, 'blog' );
		} elseif ( is_singular( 'post' ) ) {
			$layout = apply_filters( 'speedx_sidebar_layout', $layout, 'single' );
		} elseif ( is_page() ) {
			$layout = apply_filters( 'speedx_sidebar_layout', $layout, 'page' );
		} elseif ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
			$layout = apply_filters( 'speedx_sidebar_layout', $layout, 'shop' );
		}

		$classes[] = 'sidebar-' . sanitize_html_class( $layout );

		return $classes;
	}

	/**
	 * Render the sidebar based on context.
	 * Uses DRY principle by centralizing sidebar rendering logic.
	 *
	 * @since 1.0.0
	 */
	public static function render(): void {
		$context = 'blog';

		if ( is_singular( 'post' ) ) {
			$context = 'single';
		} elseif ( is_page() ) {
			$context = 'page';
		} elseif ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
			$context = 'shop';
		}

		$layout = apply_filters( 'speedx_sidebar_layout', 'no-sidebar', $context );

		if ( 'no-sidebar' === $layout ) {
			return;
		}

		$sidebar_id = 'sidebar-primary';

		if ( 'shop' === $context ) {
			$sidebar_id = 'sidebar-shop';
		} elseif ( 'blog' === $context && in_array( $layout, array( 'both-sidebars' ), true ) ) {
			$sidebar_id = 'sidebar-secondary';
		}

		if ( is_active_sidebar( $sidebar_id ) ) {
			dynamic_sidebar( $sidebar_id );
		}
	}
}
