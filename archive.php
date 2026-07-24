<?php
/**
 * The template for displaying archive pages.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

// Delegate rendering to the Blog Module (DRY)
SpeedX\Modules\Blog\Blog::render_archive();

get_footer();
