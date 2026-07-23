<?php
/**
 * Magazine Single Post Layout
 *
 * High-impact magazine style: Large hero image with overlay title,
 * drop-cap first letter, multi-column content, prominent share buttons.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$show_featured_image = \SpeedX\Core\Options::get( 'single_show_featured_image', true );
$show_categories     = \SpeedX\Core\Options::get( 'single_show_categories', true );
$show_author         = \SpeedX\Core\Options::get( 'single_show_author', true );
$show_date           = \SpeedX\Core\Options::get( 'single_show_date', true );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'speedx-single-magazine' ); ?>>
	
	<?php if ( $show_featured_image && has_post_thumbnail() ) : ?>
		<div class="speedx-magazine-hero">
			<?php the_post_thumbnail( 'full', [ 
				'decoding' => 'async',
				'class'    => 'attachment-full size-full',
				'alt'      => get_the_title(),
			] ); ?>
			
			<div class="speedx-magazine-hero-overlay">
				<div class="speedx-magazine-hero-content">
					<?php if ( $show_categories ) : ?>
						<div class="entry-categories">
							<?php the_category( ', ' ); ?>
						</div>
					<?php endif; ?>

					<h1 class="entry-title"><?php the_title(); ?></h1>

					<div class="entry-meta speedx-magazine-meta">
						<?php if ( $show_author ) : ?>
							<span class="meta-author">
								<i class="speedx-icon-user"></i>
								<?php the_author(); ?>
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

						<span class="meta-reading-time">
							<i class="speedx-icon-clock"></i>
							<?php echo esc_html( \SpeedX\Modules\Single\Single::get_reading_time() . ' min read' ); ?>
						</span>
					</div>
				</div>
			</div>
		</div>
	<? else : ?>
		<header class="entry-header speedx-magazine-header-no-image">
			<?php if ( $show_categories ) : ?>
				<div class="entry-categories">
					<?php the_category( ', ' ); ?>
				</div>
			<?php endif; ?>
			<h1 class="entry-title"><?php the_title(); ?></h1>
		</header>
	<?php endif; ?>

	<div class="entry-content speedx-magazine-content">
		<?php
		// Apply drop-cap to first paragraph
		$content = get_the_content();
		$content = apply_filters( 'the_content', $content );
		
		// Add drop-cap class to first paragraph
		$content = preg_replace( '/<p([^>]*)>/i', '<p$1 class="drop-cap">', $content, 1 );
		
		echo wp_kses_post( $content );

		wp_link_pages( [
			'before'      => '<div class="page-links">' . esc_html__( 'Pages:', 'speedx' ),
			'after'       => '</div>',
			'link_before' => '<span class="page-link">',
			'link_after'  => '</span>',
		] );
		?>
	</div>

	<footer class="entry-footer speedx-magazine-footer">
		<div class="speedx-magazine-share-bar">
			<h3><?php esc_html_e( 'Share this article:', 'speedx' ); ?></h3>
			<?php echo wp_kses_post( \SpeedX\Core\Helpers::get_share_buttons() ); ?>
		</div>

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
	</footer>

	<?php if ( is_singular( 'post' ) && get_adjacent_post() ) : ?>
		<nav class="navigation post-navigation speedx-magazine-nav">
			<h2 class="screen-reader-text"><?php esc_html_e( 'Post navigation', 'speedx' ); ?></h2>
			<div class="nav-links">
				<?php
				the_post_navigation( [
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous Story:', 'speedx' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next Story:', 'speedx' ) . '</span> <span class="nav-title">%title</span>',
				] );
				?>
			</div>
		</nav>
	<?php endif; ?>

	<?php comments_template(); ?>

</article>

<?php
get_footer();
