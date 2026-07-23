<?php
/**
 * Masonry Layout Renderer
 * 
 * Renders blog posts in a masonry layout for varied image heights.
 * 
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Blog\Layouts;

use SpeedX\Modules\Blog\TemplateParts\Card;

class Masonry {

	/**
	 * Render the masonry layout.
	 *
	 * @param \WP_Query $query The WordPress query object.
	 * @since 1.0.0
	 */
	public function render( \WP_Query $query ): void {
		if ( ! $query->have_posts() ) {
			echo '<p>' . esc_html__( 'No posts found.', 'speedx' ) . '</p>';
			return;
		}

		echo '<div class="speedx-blog-masonry">';

		while ( $query->have_posts() ) {
			$query->the_post();
			$card = new Card();
			$card->render( 'masonry' );
		}

		echo '</div>';

		wp_reset_postdata();

		$this->output_load_more_button();
	}

	/**
	 * Output the "Load More" button for AJAX pagination.
	 *
	 * @since 1.0.0
	 */
	private function output_load_more_button(): void {
		$enable_ajax = \SpeedX\Core\Bootstrap::get_option( 'blog-ajax-pagination', true );
		
		if ( ! $enable_ajax ) {
			return;
		}

		global $wp_query;
		if ( $wp_query->max_num_pages <= $wp_query->get( 'paged', 1 ) ) {
			return;
		}

		?>
		<div class="speedx-load-more-container" style="text-align: center; margin-top: 3rem;">
			<button 
				class="speedx-load-more-btn" 
				data-page="<?php echo esc_attr( get_query_var( 'paged', 1 ) + 1 ); ?>"
				data-max-pages="<?php echo esc_attr( $wp_query->max_num_pages ); ?>"
				style="padding: 12px 30px; font-size: 16px; cursor: pointer;"
			>
				<?php esc_html_e( 'Load More Posts', 'speedx' ); ?>
			</button>
		</div>
		<?php
	}
}
