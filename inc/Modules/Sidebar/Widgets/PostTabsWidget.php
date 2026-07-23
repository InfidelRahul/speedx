<?php
/**
 * Post Tabs Widget
 * 
 * Displays popular, recent, and commented posts in tabbed format.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Sidebar\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PostTabsWidget extends \WP_Widget {

	/**
	 * Register widget.
	 */
	public function __construct() {
		parent::__construct(
			'speedx_post_tabs',
			esc_html__( 'SpeedX Post Tabs', 'speedx' ),
			array(
				'description' => esc_html__( 'Display popular, recent, and commented posts in tabs.', 'speedx' ),
				'classname'   => 'widget-speedx-post-tabs',
			)
		);
	}

	/**
	 * Front-end display.
	 *
	 * @param array $args     Widget arguments.
	 * @param array $instance Saved values from database.
	 */
	public function widget( $args, $instance ) {
		$title        = ! empty( $instance['title'] ) ? apply_filters( 'widget_title', $instance['title'] ) : esc_html__( 'Posts', 'speedx' );
		$post_count   = ! empty( $instance['post_count'] ) ? absint( $instance['post_count'] ) : 5;
		$show_thumbs  = ! empty( $instance['show_thumbs'] ) ? true : false;
		$thumb_size   = ! empty( $instance['thumb_size'] ) ? $instance['thumb_size'] : 'thumbnail';

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( ! empty( $title ) ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		?>
		<div class="post-tabs-widget" data-speedx-post-tabs>
			<ul class="post-tabs-nav">
				<li class="active">
					<button type="button" data-tab="popular" aria-selected="true">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
							<polyline points="17 6 23 6 23 12"></polyline>
						</svg>
						<?php esc_html_e( 'Popular', 'speedx' ); ?>
					</button>
				</li>
				<li>
					<button type="button" data-tab="recent" aria-selected="false">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<circle cx="12" cy="12" r="10"></circle>
							<polyline points="12 6 12 12 16 14"></polyline>
						</svg>
						<?php esc_html_e( 'Recent', 'speedx' ); ?>
					</button>
				</li>
				<li>
					<button type="button" data-tab="comments" aria-selected="false">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
						</svg>
						<?php esc_html_e( 'Comments', 'speedx' ); ?>
					</button>
				</li>
			</ul>

			<div class="post-tabs-content">
				<!-- Popular Posts -->
				<div class="tab-panel active" data-panel="popular">
					<?php
					$popular_query = new \WP_Query(
						array(
							'post_type'      => 'post',
							'posts_per_page' => $post_count,
							'meta_key'       => '_post_views',
							'orderby'        => 'meta_value_num',
							'order'          => 'DESC',
							'no_found_rows'  => true,
						)
					);

					if ( $popular_query->have_posts() ) {
						$this->render_posts_list( $popular_query, $show_thumbs, $thumb_size );
						wp_reset_postdata();
					} else {
						// Fallback to comment count if no views tracked.
						$popular_query = new \WP_Query(
							array(
								'post_type'      => 'post',
								'posts_per_page' => $post_count,
								'orderby'        => 'comment_count',
								'order'          => 'DESC',
								'no_found_rows'  => true,
							)
						);
						$this->render_posts_list( $popular_query, $show_thumbs, $thumb_size );
						wp_reset_postdata();
					}
					?>
				</div>

				<!-- Recent Posts -->
				<div class="tab-panel" data-panel="recent">
					<?php
					$recent_query = new \WP_Query(
						array(
							'post_type'      => 'post',
							'posts_per_page' => $post_count,
							'orderby'        => 'date',
							'order'          => 'DESC',
							'no_found_rows'  => true,
						)
					);

					if ( $recent_query->have_posts() ) {
						$this->render_posts_list( $recent_query, $show_thumbs, $thumb_size );
						wp_reset_postdata();
					}
					?>
				</div>

				<!-- Most Commented -->
				<div class="tab-panel" data-panel="comments">
					<?php
					$commented_query = new \WP_Query(
						array(
							'post_type'      => 'post',
							'posts_per_page' => $post_count,
							'orderby'        => 'comment_count',
							'order'          => 'DESC',
							'no_found_rows'  => true,
						)
					);

					if ( $commented_query->have_posts() ) {
						$this->render_posts_list( $commented_query, $show_thumbs, $thumb_size );
						wp_reset_postdata();
					}
					?>
				</div>
			</div>
		</div>
		<?php

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Render posts list.
	 *
	 * @param \WP_Query $query       Posts query.
	 * @param bool      $show_thumbs Show thumbnails.
	 * @param string    $thumb_size  Thumbnail size.
	 */
	private function render_posts_list( $query, $show_thumbs, $thumb_size ) {
		echo '<ul class="posts-list">';
		while ( $query->have_posts() ) {
			$query->the_post();
			?>
			<li class="post-list-item">
				<?php if ( $show_thumbs && has_post_thumbnail() ) : ?>
					<a href="<?php the_permalink(); ?>" class="post-thumbnail">
						<?php the_post_thumbnail( $thumb_size, array( 'loading' => 'lazy' ) ); ?>
					</a>
				<?php endif; ?>
				<div class="post-info">
					<h4 class="post-title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h4>
					<span class="post-meta">
						<?php echo get_the_date(); ?>
					</span>
				</div>
			</li>
			<?php
		}
		echo '</ul>';
	}

	/**
	 * Back-end form.
	 *
	 * @param array $instance Old values.
	 */
	public function form( $instance ) {
		$title        = ! empty( $instance['title'] ) ? $instance['title'] : '';
		$post_count   = ! empty( $instance['post_count'] ) ? $instance['post_count'] : 5;
		$show_thumbs  = ! empty( $instance['show_thumbs'] ) ? true : false;
		$thumb_size   = ! empty( $instance['thumb_size'] ) ? $instance['thumb_size'] : 'thumbnail';
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
				<?php esc_html_e( 'Title:', 'speedx' ); ?>
			</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text"
				value="<?php echo esc_attr( $title ); ?>" />
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'post_count' ) ); ?>">
				<?php esc_html_e( 'Number of posts:', 'speedx' ); ?>
			</label>
			<input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'post_count' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'post_count' ) ); ?>" type="number"
				value="<?php echo esc_attr( $post_count ); ?>" min="1" max="20" step="1" />
		</p>
		<p>
			<input class="checkbox" type="checkbox" <?php checked( $show_thumbs ); ?>
				id="<?php echo esc_attr( $this->get_field_id( 'show_thumbs' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'show_thumbs' ) ); ?>" />
			<label for="<?php echo esc_attr( $this->get_field_id( 'show_thumbs' ) ); ?>">
				<?php esc_html_e( 'Show thumbnails', 'speedx' ); ?>
			</label>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'thumb_size' ) ); ?>">
				<?php esc_html_e( 'Thumbnail size:', 'speedx' ); ?>
			</label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'thumb_size' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'thumb_size' ) ); ?>">
				<option value="thumbnail" <?php selected( $thumb_size, 'thumbnail' ); ?>>
					<?php esc_html_e( 'Thumbnail (150x150)', 'speedx' ); ?>
				</option>
				<option value="medium" <?php selected( $thumb_size, 'medium' ); ?>>
					<?php esc_html_e( 'Medium (300x300)', 'speedx' ); ?>
				</option>
				<option value="large" <?php selected( $thumb_size, 'large' ); ?>>
					<?php esc_html_e( 'Large (1024x1024)', 'speedx' ); ?>
				</option>
			</select>
		</p>
		<?php
	}

	/**
	 * Sanitize widget form values.
	 *
	 * @param array $new_instance New values.
	 * @param array $old_instance Old values.
	 * @return array              Sanitized values.
	 */
	public function update( $new_instance, $old_instance ) {
		$instance                  = array();
		$instance['title']         = sanitize_text_field( $new_instance['title'] );
		$instance['post_count']    = absint( $new_instance['post_count'] );
		$instance['show_thumbs']   = isset( $new_instance['show_thumbs'] ) ? true : false;
		$instance['thumb_size']    = sanitize_key( $new_instance['thumb_size'] );

		return $instance;
	}
}
