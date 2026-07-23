<?php
/**
 * Related Posts Component
 *
 * Displays related posts based on tags or categories.
 * Excludes current post. Supports grid or list display.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$related_count    = \SpeedX\Core\Options::get( 'single_related_count', 3 );
$related_by       = \SpeedX\Core\Options::get( 'single_related_by', 'tags' ); // 'tags' or 'categories'
$related_layout   = \SpeedX\Core\Options::get( 'single_related_layout', 'grid' ); // 'grid' or 'list'
$current_post_id  = get_the_ID();
$related_posts    = [];

// Build query arguments
$args = [
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $related_count,
	'post__not_in'        => [ $current_post_id ],
	'ignore_sticky_posts' => true,
];

// Get taxonomy terms
if ( 'tags' === $related_by ) {
	$terms = get_the_tags( $current_post_id );
	$tax   = 'post_tag';
} else {
	$terms = get_the_category( $current_post_id );
	$tax   = 'category';
}

if ( $terms && ! is_wp_error( $terms ) ) {
	$term_ids = wp_list_pluck( $terms, 'term_id' );
	
	$args['tax_query'] = [
		[
			'taxonomy' => $tax,
			'field'    => 'term_id',
			'terms'    => $term_ids,
		],
	];

	$related_query = new \WP_Query( $args );
	
	if ( $related_query->have_posts() ) {
		$related_posts = $related_query->posts;
		wp_reset_postdata();
	}
}

if ( empty( $related_posts ) ) {
	return;
}
?>

<section class="speedx-related-posts speedx-related-<?php echo esc_attr( $related_layout ); ?>">
	<h2 class="related-posts-title">
		<?php esc_html_e( 'Related Articles', 'speedx' ); ?>
	</h2>

	<div class="related-posts-grid <?php echo esc_attr( 'grid-' . count( $related_posts ) ); ?>">
		<?php foreach ( $related_posts as $post ) : setup_postdata( $post ); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'related-post-item' ); ?>>
				
				<?php if ( has_post_thumbnail() ) : ?>
					<a href="<?php the_permalink(); ?>" class="related-post-thumbnail">
						<?php the_post_thumbnail( 'medium', [
							'decoding' => 'async',
							'alt'      => get_the_title(),
							'loading'  => 'lazy',
						] ); ?>
					</a>
				<?php endif; ?>

				<div class="related-post-content">
					<h3 class="related-post-title">
						<a href="<?php the_permalink(); ?>">
							<?php the_title(); ?>
						</a>
					</h3>

					<div class="related-post-meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
					</div>

					<p class="related-post-excerpt">
						<?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 15 ) ); ?>
					</p>

					<a href="<?php the_permalink(); ?>" class="related-post-link">
						<?php esc_html_e( 'Read more', 'speedx' ); ?>
						<i class="speedx-icon-arrow-right"></i>
					</a>
				</div>

			</article>
		<?php endforeach; wp_reset_postdata(); ?>
	</div>
</section>
