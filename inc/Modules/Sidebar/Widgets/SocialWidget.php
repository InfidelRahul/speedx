<?php
/**
 * Social Icons Widget
 * 
 * Displays social media icons with customizable links.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Sidebar\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SocialWidget extends \WP_Widget {

	/**
	 * Predefined social networks.
	 */
	private $social_networks = array(
		'facebook'  => array( 'label' => 'Facebook', 'icon' => 'facebook' ),
		'twitter'   => array( 'label' => 'Twitter/X', 'icon' => 'twitter' ),
		'instagram' => array( 'label' => 'Instagram', 'icon' => 'instagram' ),
		'linkedin'  => array( 'label' => 'LinkedIn', 'icon' => 'linkedin' ),
		'youtube'   => array( 'label' => 'YouTube', 'icon' => 'youtube' ),
		'pinterest' => array( 'label' => 'Pinterest', 'icon' => 'pinterest' ),
		'tiktok'    => array( 'label' => 'TikTok', 'icon' => 'tiktok' ),
		'github'    => array( 'label' => 'GitHub', 'icon' => 'github' ),
		'dribbble'  => array( 'label' => 'Dribbble', 'icon' => 'dribbble' ),
		'behance'   => array( 'label' => 'Behance', 'icon' => 'behance' ),
	);

	/**
	 * Register widget.
	 */
	public function __construct() {
		parent::__construct(
			'speedx_social_icons',
			esc_html__( 'SpeedX Social Icons', 'speedx' ),
			array(
				'description' => esc_html__( 'Display social media icons with links.', 'speedx' ),
				'classname'   => 'widget-speedx-social-icons',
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
		$title       = ! empty( $instance['title'] ) ? apply_filters( 'widget_title', $instance['title'] ) : '';
		$icon_size   = ! empty( $instance['icon_size'] ) ? $instance['icon_size'] : 'medium';
		$show_labels = ! empty( $instance['show_labels'] ) ? true : false;
		$new_tab     = ! empty( $instance['new_tab'] ) ? true : false;

		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( ! empty( $title ) ) {
			echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		// Get social links from instance or global options.
		$social_links = ! empty( $instance['social_links'] ) ? $instance['social_links'] : array();

		if ( empty( $social_links ) && function_exists( 'speedx_get_option' ) ) {
			$social_links = speedx_get_option( 'social-media-links', array() );
		}

		if ( ! empty( $social_links ) ) :
			?>
			<ul class="social-icons-list <?php echo esc_attr( 'size-' . $icon_size ); ?> <?php echo $show_labels ? 'show-labels' : ''; ?>">
				<?php foreach ( $social_links as $link ) : ?>
					<?php if ( ! empty( $link['url'] ) ) : ?>
						<li class="social-icon-item">
							<a href="<?php echo esc_url( $link['url'] ); ?>"
								target="<?php echo $new_tab ? '_blank' : '_self'; ?>"
								rel="noopener noreferrer"
								aria-label="<?php echo esc_attr( $link['platform'] ?? 'Social Link' ); ?>"
								class="social-link social-<?php echo esc_attr( $link['icon'] ?? 'generic' ); ?>">
								
								<?php $this->render_icon( $link['icon'] ?? 'generic' ); ?>
								
								<?php if ( $show_labels && ! empty( $link['platform'] ) ) : ?>
									<span class="social-label"><?php echo esc_html( $link['platform'] ); ?></span>
								<?php endif; ?>
							</a>
						</li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
			<?php
		endif;

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Render social icon SVG.
	 *
	 * @param string $network Network name.
	 */
	private function render_icon( $network ) {
		$icons = array(
			'facebook'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path></svg>',
			'twitter'   => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"></path></svg>',
			'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"></rect><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>',
			'linkedin'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>',
			'youtube'   => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#fff"></polygon></svg>',
			'github'    => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 00-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0020 4.77 5.07 5.07 0 0019.91 4S18.73 3.5 16 3.5 12.27 3.5 12.27 3.5 12 4 12 4a5.07 5.07 0 00-.09.77 5.44 5.44 0 00-1.5 3.73c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0016 17.13V20"></path></svg>',
		);

		$default_icon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M8 14s1.5 2 4 2 4-2 4-2"></path><line x1="9" y1="9" x2="9.01" y2="9"></line><line x1="15" y1="9" x2="15.01" y2="9"></line></svg>';

		$icon_svg = isset( $icons[ $network ] ) ? $icons[ $network ] : $default_icon;

		echo '<span class="icon-svg">' . $icon_svg . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Back-end form.
	 *
	 * @param array $instance Old values.
	 */
	public function form( $instance ) {
		$title       = ! empty( $instance['title'] ) ? $instance['title'] : '';
		$icon_size   = ! empty( $instance['icon_size'] ) ? $instance['icon_size'] : 'medium';
		$show_labels = ! empty( $instance['show_labels'] ) ? true : false;
		$new_tab     = ! empty( $instance['new_tab'] ) ? true : false;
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
			<label for="<?php echo esc_attr( $this->get_field_id( 'icon_size' ) ); ?>">
				<?php esc_html_e( 'Icon Size:', 'speedx' ); ?>
			</label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'icon_size' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'icon_size' ) ); ?>">
				<option value="small" <?php selected( $icon_size, 'small' ); ?>><?php esc_html_e( 'Small', 'speedx' ); ?></option>
				<option value="medium" <?php selected( $icon_size, 'medium' ); ?>><?php esc_html_e( 'Medium', 'speedx' ); ?></option>
				<option value="large" <?php selected( $icon_size, 'large' ); ?>><?php esc_html_e( 'Large', 'speedx' ); ?></option>
			</select>
		</p>
		<p>
			<input class="checkbox" type="checkbox" <?php checked( $show_labels ); ?>
				id="<?php echo esc_attr( $this->get_field_id( 'show_labels' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'show_labels' ) ); ?>" />
			<label for="<?php echo esc_attr( $this->get_field_id( 'show_labels' ) ); ?>">
				<?php esc_html_e( 'Show labels', 'speedx' ); ?>
			</label>
		</p>
		<p>
			<input class="checkbox" type="checkbox" <?php checked( $new_tab ); ?>
				id="<?php echo esc_attr( $this->get_field_id( 'new_tab' ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( 'new_tab' ) ); ?>" />
			<label for="<?php echo esc_attr( $this->get_field_id( 'new_tab' ) ); ?>">
				<?php esc_html_e( 'Open in new tab', 'speedx' ); ?>
			</label>
		</p>
		<p class="description">
			<?php esc_html_e( 'Configure social links in Theme Options > Social Media.', 'speedx' ); ?>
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
		$instance['icon_size']    = sanitize_key( $new_instance['icon_size'] );
		$instance['show_labels']  = isset( $new_instance['show_labels'] ) ? true : false;
		$instance['new_tab']      = isset( $new_instance['new_tab'] ) ? true : false;
		$instance['social_links'] = ! empty( $new_instance['social_links'] ) ? $new_instance['social_links'] : array();

		return $instance;
	}
}
