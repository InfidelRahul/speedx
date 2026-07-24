<?php
/**
 * Template part for displaying single posts.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'speedx-single-post' ); ?>>
	<header class="entry-header">
		<?php
		the_title( '<h1 class="entry-title">', '</h1>' );

		if ( has_post_thumbnail() ) :
			?>
			<div class="post-thumbnail">
				<?php the_post_thumbnail( 'large' ); ?>
			</div>
			<?php
		endif;
		?>

		<div class="entry-meta">
			<?php speedx_posted_on(); ?>
			<?php speedx_posted_by(); ?>
		</div>
	</header>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'speedx' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<footer class="entry-footer">
		<?php
		$tags_list = get_the_tag_list( '', ', ' );
		if ( $tags_list ) {
			?>
			<div class="tags-links">
				<?php
				printf(
					/* translators: %s: tags list. */
					esc_html__( 'Tagged: %s', 'speedx' ),
					$tags_list
				);
				?>
			</div>
			<?php
		}
		?>
	</footer>
</article>

<nav class="navigation post-navigation">
	<h2 class="screen-reader-text"><?php esc_html_e( 'Post navigation', 'speedx' ); ?></h2>
	<div class="nav-links">
		<?php
		the_post_navigation(
			array(
				'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'speedx' ) . '</span> <span class="nav-title">%title</span>',
				'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'speedx' ) . '</span> <span class="nav-title">%title</span>',
			)
		);
		?>
	</div>
</nav>
