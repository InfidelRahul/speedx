<?php
/**
 * The header template.
 *
 * Uses the Builder Module to render the header dynamically.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Trigger the Builder Renderer for the 'header' location.
// This adheres to DRY by using the central rendering logic defined in inc/Modules/Builder/Renderer.php
SpeedX\Modules\Builder\Renderer::render_location( 'header' );
