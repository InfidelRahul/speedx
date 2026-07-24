<?php
/**
 * The sidebar template.
 *
 * Uses the Sidebar Module to render dynamic sidebars.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Delegate rendering to the Sidebar module (DRY)
SpeedX\Modules\Sidebar\Sidebar::render();
