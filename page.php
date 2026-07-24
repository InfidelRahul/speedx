<?php
/**
 * The template for displaying pages.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

// Check for page-specific meta layout overrides via MetaBox module
$layout = SpeedX\Modules\Meta\MetaBox::get_layout( get_the_ID() );

if ( $layout && file_exists( locate_template( "template-parts/pages/{$layout}.php" ) ) ) {
	get_template_part( "template-parts/pages/{$layout}" );
} else {
	// Default page loop
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'speedx-page' ); ?>>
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
		</article>
		<?php
	endwhile;
}

get_footer();
