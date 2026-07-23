<?php
/**
 * Newsletter Widget
 * 
 * Email subscription form for newsletters.
 * Integrates with popular email marketing services.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Sidebar\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NewsletterWidget extends \WP_Widget {

	/**
	 * Register widget.
	 */
	public function __construct() {
		parent::__construct(
			'speedx_newsletter',
			esc_html__( 'SpeedX Newsletter', 'speedx' ),
			array(
				'description' => esc_html__( 'Email subscription form for newsletters.', 'speedx' ),
				'classname'   => 'widget-speedx-newsletter',
			)
		);
	}

	/**
	 * Front-end display.
	 *
	 * @param array $args     Widget arguments.
	 * @param array $instance Saved values from database.
	 */
	public function widget( $args, $instance ) {
		$title       = ! empty( $instance['title'] ) ? apply_filters( 'widget_title', $instance['title'] ) : esc_html__( 'Newsletter', 'speedx' );
		$description = ! empty( $instance['description'] ) ? $instance['description'] : esc_html__( 'Subscribe to our newsletter for updates.', 'speedx' );
		$placeholder = ! empty( $instance['placeholder'] ) ? $instance['placeholder'] : esc_attr__( 'Your email address', 'speedx' );
		$button_text = ! empty( $instance['button_text'] ) ? $instance['button_text'] : esc_attr__( 'Subscribe', 'speedx' );
		$service     = ! empty( $instance['service'] ) ? $instance['service'] : 'mailchimp';
		$action_url  = ! empty( $instance['action_url'] ) ? $instance['action_url'] : '';

		// Get service URL from options if not set.
		if ( empty( $action_url ) && function_exists( 'speedx_get_option' ) ) {
			switch ( $service ) {
				case 'mailchimp':
					$action_url = speedx_get_option( 'newsletter-mailchimp-url', '' );
					break;
				case 'convertkit':
					$action_url = speedx_get_option( 'newsletter-convertkit-url', '' );
					break;
				case 'custom':
					$action_url = speedx_get_option( 'newsletter-custom-url', '' );
					break;
			}
		}

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( ! empty( $title ) ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if ( ! empty( $description ) ) {
			echo '<p class="newsletter-description">' . wp_kses_post( $description ) . '</p>';
		}

		if ( ! empty( $action_url ) ) :
			?>
			<form class="newsletter-form" action="<?php echo esc_url( $action_url ); ?>" method="post" target="_blank">
				<div class="form-group">
					<label for="newsletter-email-<?php echo esc_attr( $this->id ); ?>" class="screen-reader-text">
						<?php esc_html_e( 'Email Address', 'speedx' ); ?>
					</label>
					<input type="email"
						id="newsletter-email-<?php echo esc_attr( $this->id ); ?>"
						name="EMAIL"
						class="newsletter-email-input"
						placeholder="<?php echo esc_attr( $placeholder ); ?>"
						required
						aria-required="true" />
				</div>
				
				<!-- Honeypot field for spam protection -->
				<div style="position:absolute;left:-9999px;" aria-hidden="true">
					<input type="text" name="b_<?php echo esc_attr( wp_rand() ); ?>" tabindex="-1" value="" />
				</div>

				<button type="submit" class="newsletter-submit-btn">
					<?php echo esc_html( $button_text ); ?>
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<line x1="22" y1="2" x2="11" y2="13"></line>
						<polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
					</svg>
				</button>
			</form>

			<p class="newsletter-privacy">
				<?php esc_html_e( 'We respect your privacy. Unsubscribe at any time.', 'speedx' ); ?>
			</p>

			<script>
				// AJAX submission handler (optional enhancement)
				document.addEventListener('DOMContentLoaded', function() {
					var form = document.querySelector('#<?php echo esc_js( $args['widget_id'] ); ?> .newsletter-form');
					if (form) {
						form.addEventListener('submit', function(e) {
							// Could add AJAX handling here if needed
						});
					}
				});
			</script>
			<?php
		else :
			?>
			<div class="newsletter-placeholder">
				<p><?php esc_html_e( 'Configure newsletter service URL in Theme Options.', 'speedx' ); ?></p>
			</div>
			<?php
		endif;

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Back-end form.
	 *
	 * @param array $instance Old values.
	 */
	public function form( $instance ) {
		$title       = ! empty( $instance['title'] ) ? $instance['title'] : '';
		$description = ! empty( $instance['description'] ) ? $instance['description'] : '';
		$placeholder = ! empty( $instance['placeholder'] ) ? $instance['placeholder'] : '';
		$button_text = ! empty( $instance['button_text'] ) ? $instance['button_text'] : '';
		$service     = ! empty( $instance['service'] ) ? $instance['service'] : 'mailchimp';
		$action_url  = ! empty( $instance['action_url'] ) ? $instance['action_url'] : '';
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
				<?php esc_html_e( 'Title:', 'speedx' ); ?>
			</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text"
				value="<?php echo esc_attr( $title ); ?>" />
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>">
				<?php esc_html_e( 'Description:', 'speedx' ); ?>
			</label>
			<textarea class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'description' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'description' ) ); ?>" rows="3"><?php echo esc_textarea( $description ); ?></textarea>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'placeholder' ) ); ?>">
				<?php esc_html_e( 'Placeholder:', 'speedx' ); ?>
			</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'placeholder' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'placeholder' ) ); ?>" type="text"
				value="<?php echo esc_attr( $placeholder ); ?>" />
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'button_text' ) ); ?>">
				<?php esc_html_e( 'Button Text:', 'speedx' ); ?>
			</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'button_text' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'button_text' ) ); ?>" type="text"
				value="<?php echo esc_attr( $button_text ); ?>" />
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'service' ) ); ?>">
				<?php esc_html_e( 'Service:', 'speedx' ); ?>
			</label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'service' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'service' ) ); ?>">
				<option value="mailchimp" <?php selected( $service, 'mailchimp' ); ?>><?php esc_html_e( 'Mailchimp', 'speedx' ); ?></option>
				<option value="convertkit" <?php selected( $service, 'convertkit' ); ?>><?php esc_html_e( 'ConvertKit', 'speedx' ); ?></option>
				<option value="custom" <?php selected( $service, 'custom' ); ?>><?php esc_html_e( 'Custom/Form Handler', 'speedx' ); ?></option>
			</select>
		</p>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'action_url' ) ); ?>">
				<?php esc_html_e( 'Form Action URL:', 'speedx' ); ?>
			</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'action_url' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'action_url' ) ); ?>" type="url"
				value="<?php echo esc_url( $action_url ); ?>" />
			<small><?php esc_html_e( 'Leave blank to use global Theme Options setting.', 'speedx' ); ?></small>
		</p>
		<?php
	}

	/**
	 * Sanitize widget form values.
	 *
	 * @param array $new_instance New values.
	 * @param array $old_instance Old values.
	 * @return array              Sanitized values.
	 */
	public function update( $new_instance, $old_instance ) {
		$instance                 = array();
		$instance['title']        = sanitize_text_field( $new_instance['title'] );
		$instance['description']  = sanitize_textarea_field( $new_instance['description'] );
		$instance['placeholder']  = sanitize_text_field( $new_instance['placeholder'] );
		$instance['button_text']  = sanitize_text_field( $new_instance['button_text'] );
		$instance['service']      = sanitize_key( $new_instance['service'] );
		$instance['action_url']   = esc_url_raw( $new_instance['action_url'] );

		return $instance;
	}
}
