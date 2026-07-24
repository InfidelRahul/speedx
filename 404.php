<?php
/**
 * The template for displaying 404 pages (Not Found).
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main">
	<section class="error-404 not-found">
		<header class="page-header">
			<h1 class="page-title"><?php esc_html_e( '404: Page Not Found', 'speedx' ); ?></h1>
		</header>

		<div class="page-content">
			<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'speedx' ); ?></p>

			<?php get_search_form(); ?>
		</div>
	</section>
</main>

<?php
get_footer();
