<?php
/**
 * Mobile Header Template Part
 * 
 * Mobile-specific header with hamburger menu and off-canvas drawer.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$enable_dark_mode = function_exists( 'speedx_get_option' ) ? speedx_get_option( 'dark-mode-enable', true ) : true;

?>
<header id="mobile-masthead" class="mobile-header" role="banner">
	<div class="mobile-header-row">
		<!-- Logo -->
		<div class="mobile-logo">
			<?php if ( has_custom_logo() ) : ?>
				<div class="site-branding">
					<?php the_custom_logo(); ?>
				</div>
			<?php else : ?>
				<div class="site-branding text-logo">
					<h1 class="site-title">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<?php bloginfo( 'name' ); ?>
						</a>
					</h1>
				</div>
			<?php endif; ?>
		</div>

		<!-- Hamburger Toggle -->
		<button class="mobile-menu-toggle" aria-controls="mobile-drawer" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open Menu', 'speedx' ); ?>">
			<span class="hamburger-line"></span>
			<span class="hamburger-line"></span>
			<span class="hamburger-line"></span>
		</button>
	</div>
</header>

<!-- Off-Canvas Drawer -->
<div id="mobile-drawer" class="mobile-drawer" aria-hidden="true" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Mobile Menu', 'speedx' ); ?>">
	<div class="drawer-overlay"></div>
	<div class="drawer-content">
		<div class="drawer-header">
			<h2 class="drawer-title"><?php esc_html_e( 'Menu', 'speedx' ); ?></h2>
			<button class="drawer-close" aria-label="<?php esc_attr_e( 'Close Menu', 'speedx' ); ?>">
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
					<line x1="18" y1="6" x2="6" y2="18"></line>
					<line x1="6" y1="6" x2="18" y2="18"></line>
				</svg>
			</button>
		</div>

		<div class="drawer-body">
			<!-- Mobile Navigation -->
			<nav class="mobile-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Mobile Menu', 'speedx' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary-menu',
						'menu_id'        => 'mobile-primary-menu',
						'menu_class'     => 'mobile-nav-menu',
						'container'      => false,
						'depth'          => 3,
						'fallback_cb'    => 'wp_page_menu',
					)
				);
				?>
			</nav>

			<!-- Optional Mobile Widgets -->
			<?php if ( is_active_sidebar( 'mobile-menu' ) ) : ?>
				<div class="mobile-widgets">
					<?php dynamic_sidebar( 'mobile-menu' ); ?>
				</div>
			<?php endif; ?>

			<!-- Dark Mode Toggle in Drawer -->
			<?php if ( $enable_dark_mode ) : ?>
				<div class="drawer-actions">
					<button class="dark-mode-toggle" aria-label="<?php esc_attr_e( 'Toggle Dark Mode', 'speedx' ); ?>" data-speedx-dark-mode-toggle>
						<span class="icon-sun">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<circle cx="12" cy="12" r="5"></circle>
								<line x1="12" y1="1" x2="12" y2="3"></line>
								<line x1="12" y1="21" x2="12" y2="23"></line>
								<line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
								<line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
								<line x1="1" y1="12" x2="3" y2="12"></line>
								<line x1="21" y1="12" x2="23" y2="12"></line>
								<line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
								<line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
							</svg>
						</span>
						<span class="icon-moon">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
							</svg>
						</span>
						<span><?php esc_html_e( 'Dark Mode', 'speedx' ); ?></span>
					</button>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
