<?php
/**
 * TGM Plugin Activation Loader
 * 
 * Safely includes the TGM Plugin Activation library.
 * Prevents conflicts if TGM is already loaded by another plugin.
 *
 * @package SpeedX
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load TGM Plugin Activation library.
 *
 * Checks if the class already exists to prevent redeclaration errors.
 * Includes the library from the theme's lib directory.
 *
 * @since 1.0.0
 * @return void
 */
function speedx_load_tgm_library() {
	// Return early if TGM class is already loaded.
	if ( class_exists( 'TGM_Plugin_Activation' ) ) {
		return;
	}

	// Path to the TGM library file.
	$tgm_path = get_template_directory() . '/lib/tgm-plugin-activation/class-tgm-plugin-activation.php';

	// Check if file exists before including.
	if ( file_exists( $tgm_path ) ) {
		require_once $tgm_path;
	}
}
add_action( 'init', 'speedx_load_tgm_library', 0 );

/**
 * Include TGM configuration.
 *
 * Hooks into tgmpa_register to load our custom configuration.
 * Only runs if TGM is successfully loaded.
 *
 * @since 1.0.0
 * @return void
 */
function speedx_init_tgm_config() {
	// Only proceed if TGM class exists.
	if ( ! class_exists( 'TGM_Plugin_Activation' ) ) {
		return;
	}

	// Load configuration file.
	require_once get_template_directory() . '/inc/Config/TGM-Config.php';
}
add_action( 'tgmpa_register', 'speedx_init_tgm_config' );
