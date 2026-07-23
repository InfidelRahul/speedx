<?php
/**
 * Standard Single Post Layout
 *
 * Classic blog layout: Featured image above title,
 * meta below title, content full-width, author box at bottom.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$show_featured_image = \SpeedX\Core\Options::get( 'single_show_featured_image', true );
$show_meta           = \SpeedX\Core\Options::get( 'single_show_meta', true );
$show_categories     = \SpeedX\Core\Options::get( 'single_show_categories', true );
$show_tags           = \SpeedX\Core\Options::get( 'single_show_tags', true );
$show_author         = \SpeedX\Core\Options::get( 'single_show_author', true );
$show_date           = \SpeedX\Core\Options::get( 'single_show_date', true );
$show_comments_count = \SpeedX\Core\Options::get( 'single_show_comments_count', true );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'speedx-single-standard' ); ?>>
	
	<?php if ( $show_featured_image && has_post_thumbnail() ) : ?>
		<div class="speedx-single-featured-image">
			<?php the_post_thumbnail( 'large', [ 
				'decoding' => 'async',
				'class'    => 'attachment-large size-large',
				'alt'      => get_the_title(),
			] ); ?>
		</div>
	<?php endif; ?>

	<header class="entry-header speedx-single-header">
		<?php if ( $show_categories ) : ?>
			<div class="entry-categories">
				<?php the_category( ', ' ); ?>
			</div>
		<?php endif; ?>

		<h1 class="entry-title"><?php the_title(); ?></h1>

		<?php if ( $show_meta ) : ?>
			<div class="entry-meta speedx-single-meta">
				<?php if ( $show_author ) : ?>
					<span class="meta-author">
						<i class="speedx-icon-user"></i>
						<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
							<?php the_author(); ?>
						</a>
					</span>
				<?php endif; ?>

				<?php if ( $show_date ) : ?>
					<span class="meta-date">
						<i class="speedx-icon-calendar"></i>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
					</span>
				<?php endif; ?>

				<?php if ( $show_comments_count && comments_open() ) : ?>
					<span class="meta-comments">
						<i class="speedx-icon-comment"></i>
						<?php comments_popup_link( '0 Comments', '1 Comment', '% Comments' ); ?>
					</span>
				<?php endif; ?>

				<?php if ( \SpeedX\Modules\Single\Single::get_reading_time() > 0 ) : ?>
					<span class="meta-reading-time">
						<i class="speedx-icon-clock"></i>
						<?php echo esc_html( \SpeedX\Modules\Single\Single::get_reading_time() . ' min read' ); ?>
					</span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</header>

	<div class="entry-content speedx-single-content">
		<?php
		the_content();

		wp_link_pages( [
			'before'      => '<div class="page-links">' . esc_html__( 'Pages:', 'speedx' ),
			'after'       => '</div>',
			'link_before' => '<span class="page-link">',
			'link_after'  => '</span>',
		] );
		?>
	</div>

	<footer class="entry-footer speedx-single-footer">
		<?php if ( $show_tags ) : ?>
			<?php $tags = get_the_tags(); ?>
			<?php if ( $tags ) : ?>
				<div class="entry-tags">
					<?php foreach ( $tags as $tag ) : ?>
						<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag-link">
							<?php echo esc_html( $tag->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<div class="entry-share">
			<?php echo wp_kses_post( \SpeedX\Core\Helpers::get_share_buttons() ); ?>
		</div>
	</footer>

	<?php if ( is_singular( 'post' ) && get_adjacent_post() ) : ?>
		<nav class="navigation post-navigation">
			<h2 class="screen-reader-text"><?php esc_html_e( 'Post navigation', 'speedx' ); ?></h2>
			<div class="nav-links">
				<?php
				the_post_navigation( [
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'speedx' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'speedx' ) . '</span> <span class="nav-title">%title</span>',
				] );
				?>
			</div>
		</nav>
	<?php endif; ?>

	<?php comments_template(); ?>

</article>

<?php
get_footer();
