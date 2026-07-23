<?php
/**
 * Sample Custom Functions
 * 
 * This file demonstrates how to add custom functionality to your child theme.
 * 
 * To use this:
 * 1. Copy the functions you need to child-theme/functions.php
 * 2. Or require this file from functions.php: require get_stylesheet_directory() . '/sample-overrides/custom-functions.php';
 * 3. Modify as needed
 * 
 * @package SpeedX Child
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Example 1: Add a custom shortcode
 * Usage: [speedx_year]
 */
function speedx_child_year_shortcode() {
    return date( 'Y' );
}
add_shortcode( 'speedx_year', 'speedx_child_year_shortcode' );

/**
 * Example 2: Modify the main query for blog archives
 * Shows only posts from current year on main blog page
 */
/*
function speedx_child_modify_blog_query( $query ) {
    if ( $query->is_main_query() && $query->is_home() && ! is_admin() ) {
        $query->set( 'date_query', array(
            array(
                'year' => date( 'Y' ),
            ),
        ) );
    }
}
add_action( 'pre_get_posts', 'speedx_child_modify_blog_query' );
*/

/**
 * Example 3: Add custom user contact methods
 */
function speedx_child_user_contact_methods( $methods ) {
    $methods['twitter'] = __( 'Twitter Username', 'speedx-child' );
    $methods['linkedin'] = __( 'LinkedIn Profile URL', 'speedx-child' );
    return $methods;
}
add_filter( 'user_contactmethods', 'speedx_child_user_contact_methods' );

/**
 * Example 4: Remove admin bar for non-admins
 */
/*
add_action( 'after_setup_theme', function() {
    if ( ! current_user_can( 'manage_options' ) ) {
        show_admin_bar( false );
    }
} );
*/

/**
 * Example 5: Add custom image sizes for specific templates
 */
function speedx_child_custom_image_sizes() {
    // Wide image for hero sections
    add_image_size( 'child-hero-wide', 1920, 600, true );
    
    // Square thumbnail for grid layouts
    add_image_size( 'child-square-thumb', 400, 400, true );
}
add_action( 'after_setup_theme', 'speedx_child_custom_image_sizes' );

/**
 * Example 6: Customize "Read More" text
 */
function speedx_child_excerpt_more( $more ) {
    return '... <a class="read-more" href="' . get_permalink( get_the_ID() ) . '">' . __( 'Continue Reading', 'speedx-child' ) . '</a>';
}
add_filter( 'excerpt_more', 'speedx_child_excerpt_more' );

/**
 * Example 7: Add schema markup for organization
 */
function speedx_child_add_organization_schema() {
    if ( is_front_page() ) {
        ?>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "<?php echo esc_html( get_bloginfo( 'name' ) ); ?>",
            "url": "<?php echo esc_url( home_url( '/' ) ); ?>",
            "logo": "<?php echo esc_url( get_custom_logo() ? wp_get_attachment_image_url( get_post_thumbnail_id( get_custom_logo()->ID ), 'full' ) : '' ); ?>"
        }
        </script>
        <?php
    }
}
add_action( 'wp_head', 'speedx_child_add_organization_schema' );

/**
 * Example 8: Load custom Google Font
 */
function speedx_child_google_fonts( $fonts ) {
    $fonts[] = array(
        'family' => 'Poppins',
        'variants' => array( '400', '600', '700' ),
    );
    return $fonts;
}
// Note: This requires integration with parent theme's typography system
// add_filter( 'speedx_google_fonts', 'speedx_child_google_fonts' );

/**
 * Example 9: Custom login page styling
 * Add CSS to your style.css or enqueue a separate file
 */
function speedx_child_login_enqueue_scripts() {
    wp_enqueue_style( 
        'speedx-child-login', 
        get_stylesheet_directory_uri() . '/assets/css/login.css', 
        array(), 
        '1.0.0' 
    );
}
add_action( 'login_enqueue_scripts', 'speedx_child_login_enqueue_scripts' );

/**
 * Example 10: Disable comments on specific post types
 */
/*
function speedx_child_disable_comments_post_types_support() {
    $post_types = get_post_types();
    foreach ( $post_types as $post_type ) {
        if ( post_type_supports( $post_type, 'comments' ) ) {
            remove_post_type_support( $post_type, 'comments' );
            remove_post_type_support( $post_type, 'trackbacks' );
        }
    }
}
add_action( 'admin_init', 'speedx_child_disable_comments_post_types_support' );
*/

// Add your custom functions below this line
