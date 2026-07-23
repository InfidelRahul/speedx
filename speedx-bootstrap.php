<?php
/**
 * SpeedX Theme Bootstrap
 *
 * This file is loaded immediately after functions.php.
 * It serves as the main entry point for theme initialization.
 *
 * @package SpeedX
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define theme constants
define( 'SPEEDX_VERSION', '1.0.0' );
define( 'SPEEDX_DIR', get_template_directory() );
define( 'SPEEDX_URI', get_template_directory_uri() );
define( 'SPEEDX_INC_DIR', SPEEDX_DIR . '/inc' );
define( 'SPEEDX_INC_URI', SPEEDX_URI . '/inc' );

// Load autoloader
require_once SPEEDX_INC_DIR . '/autoload.php';

// Initialize the theme bootstrap
\Neomorph\Bootstrap::init();
