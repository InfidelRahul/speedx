<?php
/**
 * Footer Builder Render Template Part
 * 
 * Renders dynamic footer layout from Builder CPT.
 * Fetches JSON layout and passes to Renderer class.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get builder ID from args or option.
$builder_id = isset( $args['builder_id'] ) ? $args['builder_id'] : get_option( 'speedx_footer_builder_id', false );

if ( ! $builder_id ) {
	// Fallback to default footer if no builder layout found.
	get_template_part( 'template-parts/footer/default' );
	return;
}

// Fetch layout JSON from builder post.
$layout_json = get_post_meta( $builder_id, '_speedx_builder_layout', true );

if ( empty( $layout_json ) ) {
	// Fallback if no layout data.
	get_template_part( 'template-parts/footer/default' );
	return;
}

// Decode layout.
$layout = json_decode( $layout_json, true );

if ( ! is_array( $layout ) || empty( $layout['rows'] ) ) {
	// Fallback if invalid layout structure.
	get_template_part( 'template-parts/footer/default' );
	return;
}

// Use the Renderer class to generate HTML.
if ( class_exists( 'SpeedX\\Modules\\Builder\\Renderer' ) ) {
	$renderer = new \SpeedX\Modules\Builder\Renderer();
	echo $renderer->render( $layout, 'footer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
} else {
	// Fallback if renderer class not available.
	get_template_part( 'template-parts/footer/default' );
}
