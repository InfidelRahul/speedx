<?php
/**
 * The template for displaying category archives.
 *
 * Falls back to archive.php if no specific overrides exist.
 *
 * @package SpeedX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Reuse the main archive logic to ensure DRY compliance
locate_template( 'archive.php', true );
