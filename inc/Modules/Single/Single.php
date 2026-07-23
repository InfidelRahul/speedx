<?php
/**
 * Single Post & Page Module
 *
 * Handles single post/page template loading, layout selection,
 * featured image logic, and component injection.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Single;

use SpeedX\Core\Options;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Single {

	/**
	 * Initialize module
	 */
	public function init(): void {
		add_filter( 'template_include', [ $this, 'load_single_template' ], 99 );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ] );
		add_filter( 'body_class', [ $this, 'add_body_classes' ] );
		add_filter( 'the_content', [ $this, 'inject_author_box' ], 20 );
		add_filter( 'the_content', [ $this, 'inject_related_posts' ], 25 );
		add_filter( 'post_class', [ $this, 'modify_post_classes' ], 10, 3 );
	}

	/**
	 * Load custom single templates based on options
	 *
	 * @param string $template Template path.
	 * @return string Modified template path.
	 */
	public function load_single_template( string $template ): string {
		if ( ! is_singular() ) {
			return $template;
		}

		$post_type = get_post_type();
		
		// Check for page builder usage (Gutenberg/Elementor)
		if ( $this->is_page_builder_active() ) {
			return $template; // Let default template handle it
		}

		$layout = Options::get( "single_{$post_type}_layout", 'standard' );
		
		// Look for template in theme
		$custom_template = locate_template( "inc/Modules/Single/Layouts/{$layout}.php" );
		
		if ( $custom_template ) {
			return $custom_template;
		}

		return $template;
	}

	/**
	 * Enqueue single post assets
	 */
	public function enqueue_assets(): void {
		if ( ! is_singular() ) {
			return;
		}

		wp_enqueue_style(
			'speedx-single',
			SPEEDX_URI . 'assets/css/single.css',
			[],
			SPEEDX_VERSION
		);

		// Dynamic CSS for layout width and typography
		$css = $this->generate_dynamic_css();
		if ( $css ) {
			wp_add_inline_style( 'speedx-single', $css );
		}
	}

	/**
	 * Add body classes for single posts
	 *
	 * @param array $classes Existing classes.
	 * @return array Modified classes.
	 */
	public function add_body_classes( array $classes ): array {
		if ( ! is_singular() ) {
			return $classes;
		}

		$post_type = get_post_type();
		$layout    = Options::get( "single_{$post_type}_layout", 'standard' );
		
		$classes[] = "speedx-single-layout-{$layout}";
		$classes[] = "speedx-post-type-{$post_type}";

		if ( has_post_thumbnail() ) {
			$classes[] = 'has-featured-image';
		} else {
			$classes[] = 'no-featured-image';
		}

		// Reading time class
		if ( Options::get( 'single_show_reading_time', true ) ) {
			$classes[] = 'has-reading-time';
		}

		return $classes;
	}

	/**
	 * Modify post classes
	 *
	 * @param array   $classes Post classes.
	 * @param array   $class   Additional classes.
	 * @param int     $post_id Post ID.
	 * @return array Modified classes.
	 */
	public function modify_post_classes( array $classes, array $class, int $post_id ): array {
		if ( is_singular() ) {
			$classes[] = 'speedx-single-post';
		}
		return $classes;
	}

	/**
	 * Inject author box after content
	 *
	 * @param string $content Post content.
	 * @return string Modified content.
	 */
	public function inject_author_box( string $content ): string {
		if ( ! is_singular( 'post' ) ) {
			return $content;
		}

		if ( ! Options::get( 'single_show_author_box', true ) ) {
			return $content;
		}

		// Don't show on password protected posts
		if ( post_password_required() ) {
			return $content;
		}

		ob_start();
		include SPEEDX_PATH . 'inc/Modules/Single/Components/AuthorBox.php';
		$author_box = ob_get_clean();

		return $content . $author_box;
	}

	/**
	 * Inject related posts after content
	 *
	 * @param string $content Post content.
	 * @return string Modified content.
	 */
	public function inject_related_posts( string $content ): string {
		if ( ! is_singular( 'post' ) ) {
			return $content;
		}

		if ( ! Options::get( 'single_show_related_posts', true ) ) {
			return $content;
		}

		ob_start();
		include SPEEDX_PATH . 'inc/Modules/Single/Components/RelatedPosts.php';
		$related_posts = ob_get_clean();

		return $content . $related_posts;
	}

	/**
	 * Generate dynamic CSS for single layout
	 *
	 * @return string CSS content.
	 */
	private function generate_dynamic_css(): string {
		$css = '';

		$content_width = Options::get( 'single_content_width', 800 );
		$sidebar_pos   = Options::get( 'single_sidebar_position', 'right' );

		if ( 'full-width' === $sidebar_pos ) {
			$css .= ".speedx-single-content { max-width: {$content_width}px; margin: 0 auto; }";
		} elseif ( 'left' === $sidebar_pos || 'right' === $sidebar_pos ) {
			$css .= ".speedx-single-content { max-width: calc({$content_width}px - 300px); }";
		}

		// Typography overrides
		$heading_size = Options::get( 'single_title_size', 42 );
		$css .= ".entry-title { font-size: {$heading_size}px; }";

		return $css;
	}

	/**
	 * Check if page builder is active
	 *
	 * @return bool True if builder is active.
	 */
	private function is_page_builder_active(): bool {
		// Gutenberg full site editing
		if ( function_exists( 'wp_is_block_theme' ) && wp_is_block_theme() ) {
			if ( get_post_meta( get_the_ID(), '_wp_page_template', true ) === 'blank' ) {
				return true;
			}
		}

		// Elementor
		if ( did_action( 'elementor/loaded' ) ) {
			if ( get_post_meta( get_the_ID(), '_elementor_edit_mode', true ) === 'editor' ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Calculate reading time
	 *
	 * @param int $post_id Post ID.
	 * @return int Reading time in minutes.
	 */
	public static function get_reading_time( int $post_id = 0 ): int {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}

		$content = get_post_field( 'post_content', $post_id );
		$words   = str_word_count( strip_tags( $content ) );
		$wpm     = apply_filters( 'speedx_reading_time_wpm', 200 );
		
		return max( 1, ceil( $words / $wpm ) );
	}
}
