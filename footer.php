<?php
/**
 * The footer template.
 *
 * Uses the Builder Module to render the footer dynamically.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Trigger the Builder Renderer for the 'footer' location.
SpeedX\Modules\Builder\Renderer::render_location( 'footer' );
