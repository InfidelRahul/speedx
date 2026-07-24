<?php
/**
 * The front-page template.
 *
 * Displays the static front page if set, or latest posts.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Check if a static front page is set
if ( 'page' === get_option( 'show_on_front' ) && get_option( 'page_on_front' ) ) {
	// Use page.php logic for the static front page
 locate_template( 'page.php', true );
} else {
	// Display latest posts using the Blog module
	SpeedX\Modules\Blog\Blog::render_archive();
}

get_footer();
