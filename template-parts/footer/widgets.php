<?php
/**
 * Footer Widgets Template Part
 * 
 * Renders dynamic widget columns for footer.
 * Used by default footer and as fallback for builder.
 *
 * @package SpeedX
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get widget count from options.
$widget_columns = function_exists( 'speedx_get_option' ) ? absint( speedx_get_option( 'footer-widgets-count', 4 ) ) : 4;

if ( $widget_columns <= 0 ) {
	return;
}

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
