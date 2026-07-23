<?php
/**
 * SpeedX Theme Functions
 *
 * This file only loads the bootstrap file.
 * All theme functionality is handled by the module architecture in /inc/
 *
 * @package SpeedX
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Load the theme bootstrap
require_once get_template_directory() . '/speedx-bootstrap.php';
