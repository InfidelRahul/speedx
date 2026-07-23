<?php
/**
 * Sample Footer Override
 * 
 * This file demonstrates how to override the parent theme's footer template.
 * 
 * To use this:
 * 1. Copy this file to child-theme/template-parts/footer/default.php
 * 2. Modify the HTML/PHP as needed
 * 3. The child theme version will automatically take precedence
 * 
 * @package SpeedX Child
 */

// Do not copy this entire file unless you want to override the whole footer.
// Instead, copy specific sections you need to modify.

?>
<footer id="colophon" class="site-footer" role="contentinfo">
    
    <?php 
    /**
     * Hook before footer widgets
     * You can add custom content here
     */
    do_action( 'speedx_child_before_footer_widgets' ); 
    ?>

    <!-- Example: Custom Footer Widgets Area -->
    <?php if ( is_active_sidebar( 'custom-footer-area' ) ) : ?>
        <div class="custom-footer-widgets">
            <?php dynamic_sidebar( 'custom-footer-area' ); ?>
        </div>
    <?php else : ?>
        <!-- Fallback to parent theme widgets -->
        <?php get_template_part( 'template-parts/footer/widgets' ); ?>
    <?php endif; ?>

    <!-- Example: Custom Copyright Text -->
    <div class="footer-bottom">
        <div class="container">
            <p class="copyright-text">
                &copy; <?php echo date( 'Y' ); ?> 
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php bloginfo( 'name' ); ?>
                </a>. 
                <?php esc_html_e( 'All rights reserved.', 'speedx-child' ); ?>
                
                <!-- Added custom text -->
                <span class="custom-footer-note">
                    <?php esc_html_e( 'Made with ❤️ using SpeedX Child Theme', 'speedx-child' ); ?>
                </span>
            </p>

            <?php 
            // Display footer menu if exists
            if ( has_nav_menu( 'footer-menu' ) ) :
                wp_nav_menu( array(
                    'theme_location' => 'footer-menu',
                    'menu_class'     => 'footer-nav',
                    'depth'          => 1,
                ) );
            endif;
            ?>
        </div>
    </div>

    <?php 
    /**
     * Hook after footer bottom
     */
    do_action( 'speedx_child_after_footer_bottom' ); 
    ?>

</footer><!-- #colophon -->

<?php
/**
 * Optional: Add custom footer scripts
 */
function speedx_child_footer_scripts() {
    ?>
    <script>
        // Example: Custom footer JavaScript
        console.log('SpeedX Child Theme loaded');
    </script>
    <?php
}
add_action( 'wp_footer', 'speedx_child_footer_scripts', 20 );
?>
