<?php
/**
 * Template Name: Full Width
 * Description: A full-width page template without sidebar.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'speedx-page full-width' ); ?>>
		<header class="entry-header">
			<h1 class="entry-title"><?php the_title(); ?></h1>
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
		<?php
		if ( comments_open() || get_comments_number() ) :
			comments_template();
		endif;
		?>
	</article>
	<?php
endwhile;

get_footer();
