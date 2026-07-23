<?php
/**
 * SpeedX Child Theme Functions
 *
 * This file loads the parent theme's functions and allows you to add custom functionality.
 * 
 * @package SpeedX Child
 * @since 1.0.0
 */

// Do not edit above this line unless you know what you're doing.

/**
 * Enqueue parent and child theme stylesheets
 */
function speedx_child_enqueue_styles() {
    // Enqueue parent theme stylesheet
    wp_enqueue_style( 
        'speedx-parent-style', 
        get_template_directory_uri() . '/style.css', 
        array(), 
        wp_get_theme( 'speedx' )->get( 'Version' ) 
    );
    
    // Enqueue child theme stylesheet (depends on parent)
    wp_enqueue_style( 
        'speedx-child-style', 
        get_stylesheet_directory_uri() . '/style.css', 
        array( 'speedx-parent-style' ), 
        wp_get_theme()->get( 'Version' ) 
    );
}
add_action( 'wp_enqueue_scripts', 'speedx_child_enqueue_styles' );

/**
 * Example: Add custom image size
 * Uncomment to use
 */
/*
function speedx_child_custom_image_sizes() {
    add_image_size( 'child-custom-size', 800, 600, true );
}
add_action( 'after_setup_theme', 'speedx_child_custom_image_sizes' );
*/

/**
 * Example: Register a new widget area
 * Uncomment to use
 */
/*
function speedx_child_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Custom Widget Area', 'speedx-child' ),
        'id'            => 'custom-widget-area',
        'description'   => __( 'Add widgets here for your custom layout.', 'speedx-child' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'speedx_child_widgets_init' );
*/

/**
 * Example: Modify excerpt length
 * Uncomment to use
 */
/*
function speedx_child_excerpt_length( $length ) {
    return 30;
}
add_filter( 'excerpt_length', 'speedx_child_excerpt_length' );
*/

/**
 * Example: Add custom body class
 * Uncomment to use
 */
/*
function speedx_child_body_class( $classes ) {
    $classes[] = 'speedx-child-theme';
    return $classes;
}
add_filter( 'body_class', 'speedx_child_body_class' );
*/

// Add your custom functions below this line
