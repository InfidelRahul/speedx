<?php
/**
 * The template for displaying single posts.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

// Use the central Blog Module to handle layout logic (DRY principle)
SpeedX\Modules\Blog\Blog::render_single();

get_footer();
