<?php
/**
 * Minimal Single Post Layout
 *
 * Distraction-free minimal layout: Hidden sidebar,
 * centered narrow content column, hidden meta data,
 * focus on typography and readability.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$show_date = \SpeedX\Core\Options::get( 'single_show_date', true );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'speedx-single-minimal' ); ?>>
	
	<header class="entry-header speedx-minimal-header">
		<h1 class="entry-title"><?php the_title(); ?></h1>

		<?php if ( $show_date ) : ?>
			<div class="entry-meta speedx-minimal-meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
					<?php echo esc_html( get_the_date() ); ?>
				</time>
				<span class="meta-separator">&mdash;</span>
				<span class="meta-author">
					<?php the_author(); ?>
				</span>
			</div>
		<?php endif; ?>
	</header>

	<div class="entry-content speedx-minimal-content">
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

	<footer class="entry-footer speedx-minimal-footer">
		<?php $tags = get_the_tags(); ?>
		<?php if ( $tags ) : ?>
			<div class="entry-tags">
				<?php foreach ( $tags as $tag ) : ?>
					<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tag-link">
						#<?php echo esc_html( $tag->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="minimal-share">
			<?php echo wp_kses_post( \SpeedX\Core\Helpers::get_share_buttons( 'minimal' ) ); ?>
		</div>
	</footer>

	<?php if ( is_singular( 'post' ) && get_adjacent_post() ) : ?>
		<nav class="navigation post-navigation speedx-minimal-nav">
			<h2 class="screen-reader-text"><?php esc_html_e( 'Post navigation', 'speedx' ); ?></h2>
			<div class="nav-links">
				<?php
				the_post_navigation( [
					'prev_text' => '&larr; %title',
					'next_text' => '%title &rarr;',
				] );
				?>
			</div>
		</nav>
	<?php endif; ?>

	<?php comments_template(); ?>

</article>

<?php
get_footer();
