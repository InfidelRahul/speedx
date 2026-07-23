<?php
/**
 * Footer Bottom Bar Template Part
 * 
 * Renders copyright text, secondary menu, and payment icons.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get theme options.
$copyright_text = function_exists( 'speedx_get_option' ) ? speedx_get_option( 'footer-copyright', '' ) : '';
$enable_social  = function_exists( 'speedx_get_option' ) ? speedx_get_option( 'footer-social-enable', true ) : true;
$payment_icons  = function_exists( 'speedx_get_option' ) ? speedx_get_option( 'footer-payment-icons', array() ) : array();

?>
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

			<!-- Payment Icons -->
			<?php if ( ! empty( $payment_icons ) ) : ?>
				<div class="footer-payment-methods">
					<ul class="payment-icons-list">
						<?php foreach ( $payment_icons as $icon ) : ?>
							<?php if ( ! empty( $icon ) ) : ?>
								<li>
									<img src="<?php echo esc_url( $icon ); ?>" alt="<?php esc_attr_e( 'Payment Method', 'speedx' ); ?>" width="40" height="25" loading="lazy" />
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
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
