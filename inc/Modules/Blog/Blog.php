<?php
/**
 * Blog Module
 * 
 * Handles blog archive queries, layouts, and settings integration.
 * 
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Blog;

use SpeedX\Core\Bootstrap;

class Blog {

	/**
	 * Initialize the module.
	 *
	 * @since 1.0.0
	 */
	public function init(): void {
		add_action( 'wp', [ $this, 'modify_archive_query' ] );
		add_filter( 'body_class', [ $this, 'add_body_classes' ] );
		add_action( 'wp_head', [ $this, 'output_layout_css' ] );
	}

	/**
	 * Modify main query for blog archives based on theme options.
	 *
	 * @since 1.0.0
	 */
	public function modify_archive_query(): void {
		if ( ! is_main_query() || ! ( is_home() || is_archive() ) ) {
			return;
		}

		$posts_per_page = Bootstrap::get_option( 'blog-posts-per-page', 10 );
		$layout         = Bootstrap::get_option( 'blog-layout', 'grid' );
		$order          = Bootstrap::get_option( 'blog-order', 'DESC' );
		$orderby        = Bootstrap::get_option( 'blog-orderby', 'date' );

		set_query_var( 'speedx_layout', $layout );

		global $wp_query;
		$wp_query->set( 'posts_per_page', intval( $posts_per_page ) );
		$wp_query->set( 'order', sanitize_text_field( $order ) );
		$wp_query->set( 'orderby', sanitize_text_field( $orderby ) );
	}

	/**
	 * Add layout-specific body classes.
	 *
	 * @param array $classes Existing body classes.
	 * @return array Modified body classes.
	 * @since 1.0.0
	 */
	public function add_body_classes( array $classes ): array {
		if ( is_home() || is_archive() ) {
			$layout = get_query_var( 'speedx_layout', 'grid' );
			$classes[] = 'speedx-blog-archive';
			$classes[] = 'speedx-blog-' . sanitize_html_class( $layout );
		}
		return $classes;
	}

	/**
	 * Output dynamic CSS for blog layouts.
	 *
	 * @since 1.0.0
	 */
	public function output_layout_css(): void {
		if ( ! is_home() && ! is_archive() ) {
			return;
		}

		$layout = get_query_var( 'speedx_layout', 'grid' );
		$columns = Bootstrap::get_option( 'blog-grid-columns', 3 );
		
		$css = '';

		if ( 'grid' === $layout ) {
			$css .= '.speedx-blog-grid { display: grid; grid-template-columns: repeat(' . intval( $columns ) . ', 1fr); gap: 2rem; }';
			$css .= '@media (max-width: 768px) { .speedx-blog-grid { grid-template-columns: repeat(2, 1fr); } }';
			$css .= '@media (max-width: 480px) { .speedx-blog-grid { grid-template-columns: 1fr; } }';
		} elseif ( 'masonry' === $layout ) {
			$css .= '.speedx-blog-masonry { column-count: ' . intval( $columns ) . '; column-gap: 2rem; }';
			$css .= '.speedx-blog-masonry .speedx-post-card { break-inside: avoid; margin-bottom: 2rem; }';
			$css .= '@media (max-width: 768px) { .speedx-blog-masonry { column-count: 2; } }';
			$css .= '@media (max-width: 480px) { .speedx-blog-masonry { column-count: 1; } }';
		} elseif ( 'list' === $layout ) {
			$css .= '.speedx-blog-list { display: flex; flex-direction: column; gap: 3rem; }';
		}

		if ( ! empty( $css ) ) {
			echo '<style id="speedx-blog-layout-css">' . wp_strip_all_tags( $css ) . '</style>';
		}
	}

	/**
	 * Get the appropriate layout renderer.
	 *
	 * @return object Layout renderer instance.
	 * @since 1.0.0
	 */
	public static function get_renderer() {
		$layout = get_query_var( 'speedx_layout', 'grid' );
		
		$class_name = __NAMESPACE__ . '\\Layouts\\' . ucfirst( $layout );
		
		if ( class_exists( $class_name ) ) {
			return new $class_name();
		}

		return new Layouts\Grid();
	}

	/**
	 * Render the single post template.
	 *
	 * @since 1.0.0
	 */
	public static function render_single(): void {
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content/content', 'single' );
		endwhile;

		// Output comments if enabled
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;
	}

	/**
	 * Render the archive/blog index template.
	 *
	 * @since 1.0.0
	 */
	public static function render_archive(): void {
		$renderer = self::get_renderer();
		$renderer->render();
	}
}
