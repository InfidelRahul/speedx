<?php
/**
 * Autoloader for SpeedX Theme
 *
 * Automatically loads classes based on the Neomorph namespace.
 * Classes are mapped to the inc/ directory.
 *
 * @package SpeedX
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Autoload function for Neomorph namespace
 *
 * @param string $class The fully qualified class name.
 */
spl_autoload_register(
    function ( $class ) {
        // Only autoload classes in the Neomorph namespace
        if ( strpos( $class, 'Neomorph\\' ) !== 0 ) {
            return;
        }

        // Remove the namespace prefix
        $relative_class = substr( $class, strlen( 'Neomorph\\' ) );

        // Replace namespace separators with directory separators
        $file_path = str_replace( '\\', DIRECTORY_SEPARATOR, $relative_class );

        // Build the full file path
        $file = SPEEDX_INC_DIR . DIRECTORY_SEPARATOR . $file_path . '.php';

        // If the file exists, require it
        if ( file_exists( $file ) ) {
            require_once $file;
        }
    }
);
