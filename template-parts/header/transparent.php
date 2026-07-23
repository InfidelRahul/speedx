<?php
/**
 * Transparent Header Template Part
 * 
 * Header with transparent background for hero sections.
 * Becomes solid on scroll via JavaScript.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$enable_dark_mode = function_exists( 'speedx_get_option' ) ? speedx_get_option( 'dark-mode-enable', true ) : true;
$scroll_threshold = function_exists( 'speedx_get_option' ) ? speedx_get_option( 'header-scroll-threshold', 300 ) : 300;

?>
<header id="masthead" class="site-header header-transparent" 
	role="banner" 
	data-scroll-threshold="<?php echo esc_attr( $scroll_threshold ); ?>">
	
	<div class="header-container">
		<div class="header-row">
			<!-- Logo -->
			<div class="header-logo">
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

			<!-- Navigation -->
			<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'speedx' ); ?>">
				<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
					<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'speedx' ); ?></span>
					<svg class="icon-menu" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<line x1="3" y1="6" x2="21" y2="6"></line>
						<line x1="3" y1="12" x2="21" y2="12"></line>
						<line x1="3" y1="18" x2="21" y2="18"></line>
					</svg>
				</button>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary-menu',
						'menu_id'        => 'primary-menu',
						'menu_class'     => 'nav-menu',
						'container'      => false,
						'depth'          => 3,
					)
				);
				?>
			</nav>

			<!-- Actions -->
			<div class="header-actions">
				<?php if ( $enable_dark_mode ) : ?>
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
					</button>
				<?php endif; ?>
			</div>
		</div>
	</div>
</header>
