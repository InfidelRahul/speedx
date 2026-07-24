<?php
/**
 * The WooCommerce template wrapper.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Delegate rendering to the WooCommerce Module (DRY)
if ( class_exists( 'SpeedX\Modules\WooCommerce\WooCommerce' ) ) {
	SpeedX\Modules\WooCommerce\WooCommerce::render_content();
} else {
	// Fallback if module isn't loaded
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
}

get_footer();
