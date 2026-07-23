<?php
/**
 * Default Footer Template Part
 * 
 * Fallback footer when no builder layout is active.
 * Renders widget columns, copyright bar, and social icons.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Check if builder layout exists for footer.
$builder_id = get_option( 'speedx_footer_builder_id', false );
$footer_layout = function_exists( 'speedx_get_option' ) ? speedx_get_option( 'footer-layout', 'default' ) : 'default';
$use_builder = $builder_id && 'builder' === $footer_layout;

if ( $use_builder ) {
	// Delegate to builder renderer.
	get_template_part( 'template-parts/footer/builder-render', null, array( 'builder_id' => $builder_id ) );
	return;
}

// Get theme options.
$widget_columns = function_exists( 'speedx_get_option' ) ? absint( speedx_get_option( 'footer-widgets-count', 4 ) ) : 4;
$copyright_text = function_exists( 'speedx_get_option' ) ? speedx_get_option( 'footer-copyright', '' ) : '';
$enable_social  = function_exists( 'speedx_get_option' ) ? speedx_get_option( 'footer-social-enable', true ) : true;

// Calculate column classes.
$column_class = '';
switch ( $widget_columns ) {
	case 1:
		$column_class = 'footer-1-col';
		break;
	case 2:
		$column_class = 'footer-2-cols';
		break;
	case 3:
		$column_class = 'footer-3-cols';
		break;
	default:
		$column_class = 'footer-4-cols';
		break;
}

?>
<footer id="colophon" class="site-footer" role="contentinfo">
	
	<!-- Widget Area -->
	<?php if ( $widget_columns > 0 ) : ?>
		<div class="footer-widgets <?php echo esc_attr( $column_class ); ?>">
			<div class="footer-container">
				<div class="footer-widget-grid">
					<?php for ( $i = 1; $i <= $widget_columns; $i++ ) : ?>
						<aside class="footer-widget-area" role="complementary">
							<?php
							$sidebar_id = 'footer-' . $i;
							if ( is_active_sidebar( $sidebar_id ) ) {
								dynamic_sidebar( $sidebar_id );
							} else {
								// Placeholder content if no widgets added.
								echo '<div class="widget-placeholder">';
								echo '<h3>' . esc_html__( 'Footer Widget', 'speedx' ) . ' ' . esc_html( $i ) . '</h3>';
								echo '<p>' . esc_html__( 'Add widgets to this area from the WordPress Customizer.', 'speedx' ) . '</p>';
								echo '</div>';
							}
							?>
						</aside>
					<?php endfor; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<!-- Bottom Bar -->
	<div class="footer-bottom">
		<div class="footer-container">
			<div class="footer-bottom-row">
				
				<!-- Copyright -->
				<div class="footer-copyright">
					<?php if ( ! empty( $copyright_text ) ) : ?>
						<p><?php echo wp_kses_post( $copyright_text ); ?></p>
					<?php else : ?>
						<p>
							&copy; <?php echo esc_html( date( 'Y' ) ); ?> 
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
							<?php esc_html_e( 'All rights reserved.', 'speedx' ); ?>
						</p>
					<?php endif; ?>
				</div>

				<!-- Social Icons -->
				<?php if ( $enable_social ) : ?>
					<div class="footer-social">
						<?php
						$social_links = function_exists( 'speedx_get_option' ) ? speedx_get_option( 'social-media-links', array() ) : array();
						if ( ! empty( $social_links ) ) :
							echo '<ul class="social-icons-list">';
							foreach ( $social_links as $link ) {
								if ( ! empty( $link['url'] ) && ! empty( $link['icon'] ) ) {
									echo '<li>';
									echo '<a href="' . esc_url( $link['url'] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $link['platform'] ?? 'Social Link' ) . '">';
									echo '<span class="social-icon-' . esc_attr( $link['icon'] ) . '"></span>';
									echo '</a>';
									echo '</li>';
								}
							}
							echo '</ul>';
						endif;
						?>
					</div>
				<?php endif; ?>

				<!-- Footer Menu -->
				<?php
				if ( has_nav_menu( 'footer-menu' ) ) :
					wp_nav_menu(
						array(
							'theme_location' => 'footer-menu',
							'menu_id'        => 'footer-menu',
							'menu_class'     => 'footer-nav-menu',
							'container'      => false,
							'depth'          => 1,
						)
					);
				endif;
				?>
			</div>
		</div>
	</div>
</footer>
