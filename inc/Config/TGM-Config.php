<?php
/**
 * TGM Plugin Activation Configuration
 * 
 * Configures required and recommended plugins for the SpeedX theme.
 * Provides a professional interface for one-click plugin installation.
 *
 * @package SpeedX
 * @since 1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register required plugins.
 *
 * @since 1.0.0
 * @return array Plugin configuration array.
 */
function speedx_register_required_plugins() {
	$plugins = array(
		// Required Plugins (Must have for theme to function)
		array(
			'name'               => 'Redux Framework',
			'slug'               => 'redux-framework',
			'required'           => true,
			'version'            => '4.0.0',
			'force_activation'   => true,
			'force_deactivation' => false,
			'external_url'       => '',
			'is_callable'        => 'Redux',
		),

		// Recommended Plugins (Enhance functionality)
		array(
			'name'      => 'Contact Form 7',
			'slug'      => 'contact-form-7',
			'required'  => false,
			'is_callable' => 'wpcf7',
		),

		array(
			'name'      => 'WooCommerce',
			'slug'      => 'woocommerce',
			'required'  => false,
			'is_callable' => 'WC',
		),

		array(
			'name'      => 'Elementor Website Builder',
			'slug'      => 'elementor',
			'required'  => false,
			'is_callable' => '\Elementor\Plugin::instance',
		),

		array(
			'name'      => 'Regenerate Thumbnails',
			'slug'      => 'regenerate-thumbnails',
			'required'  => false,
			'is_callable' => 'regenerate_thumbnails',
		),

		array(
			'name'      => 'SpeedX Demo Importer',
			'slug'      => 'speedx-demo-importer',
			'required'  => false,
			'is_callable' => 'SpeedX_Importer',
			// If bundling a custom plugin, use 'source' instead of slug
			// 'source'    => get_template_directory() . '/lib/plugins/speedx-demo-importer.zip',
		),
	);

	$config = array(
		'id'           => 'speedx',
		'default_path' => '',
		'menu'         => 'tgmpa-install-plugins',
		'parent_slug'  => 'themes.php',
		'capability'   => 'edit_theme_options',
		'has_notices'  => true,
		'dismissable'  => true,
		'is_automatic' => false,
		'message'      => '',
		'strings'      => array(
			'page_title'                      => esc_html__( 'Install Required Plugins', 'speedx' ),
			'menu_title'                      => esc_html__( 'Install Plugins', 'speedx' ),
			/* translators: %s: plugin name. */
			'installing'                      => esc_html__( 'Installing Plugin: %s', 'speedx' ),
			/* translators: %s: plugin name. */
			'updating'                        => esc_html__( 'Updating Plugin: %s', 'speedx' ),
			'oops'                            => esc_html__( 'Something went wrong with the plugin API.', 'speedx' ),
			'notice_can_install_required'     => _n_noop(
				/* translators: 1: plugin name(s). */
				'This theme requires the following plugin: %1$s.',
				'This theme requires the following plugins: %1$s.',
				'speedx'
			),
			'notice_can_install_recommended'  => _n_noop(
				/* translators: 1: plugin name(s). */
				'This theme recommends the following plugin: %1$s.',
				'This theme recommends the following plugins: %1$s.',
				'speedx'
			),
			'notice_ask_to_update_maybe'      => _n_noop(
				/* translators: 1: plugin name(s). */
				'The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.',
				'The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.',
				'speedx'
			),
			'notice_ask_to_update'            => _n_noop(
				/* translators: 1: plugin name(s). */
				'There is an update available for: %1$s.',
				'There are updates available for the following plugins: %1$s.',
				'speedx'
			),
			'notice_can_activate_required'    => _n_noop(
				/* translators: 1: plugin name(s). */
				'The following required plugin is currently inactive: %1$s.',
				'The following required plugins are currently inactive: %1$s.',
				'speedx'
			),
			'notice_can_activate_recommended' => _n_noop(
				/* translators: 1: plugin name(s). */
				'The following recommended plugin is currently inactive: %1$s.',
				'The following recommended plugins are currently inactive: %1$s.',
				'speedx'
			),
			'install_link'                    => _n_noop(
				'Begin installing plugin',
				'Begin installing plugins',
				'speedx'
			),
			'update_link'                     => _n_noop(
				'Begin updating plugin',
				'Begin updating plugins',
				'speedx'
			),
			'activate_link'                   => _n_noop(
				'Begin activating plugin',
				'Begin activating plugins',
				'speedx'
			),
			'return'                          => esc_html__( 'Return to Required Plugins Installer', 'speedx' ),
			'plugin_activated'                => esc_html__( 'Plugin activated successfully.', 'speedx' ),
			'activated_successfully'          => esc_html__( 'The following plugin was activated successfully:', 'speedx' ),
			/* translators: 1: plugin name. */
			'plugin_already_active'           => esc_html__( 'No action taken. Plugin %1$s was already active.', 'speedx' ),
			/* translators: 1: plugin name. */
			'plugin_needs_higher_version'     => esc_html__( 'Plugin not activated. A higher version of %s is needed for this theme.', 'speedx' ),
			'complete'                        => esc_html__( 'All plugins installed and activated successfully. %1$s', 'speedx' ),
			'dismiss'                         => esc_html__( 'Dismiss this notice', 'speedx' ),
			'notice_cannot_install_activate'  => esc_html__( 'There are one or more required or recommended plugins to install, update or activate.', 'speedx' ),
			'contact_admin'                   => esc_html__( 'Please contact the administrator of this site for help.', 'speedx' ),
		),
	);

	tgmpa( $plugins, $config );
}
add_action( 'tgmpa_register', 'speedx_register_required_plugins' );
