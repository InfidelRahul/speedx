<?php
/**
 * Social Follow Widgets
 *
 * Registers dynamic "Follow Us" widgets for sidebars/footers.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Social;

use WP_Widget;

/**
 * Class FollowWidgets
 */
class FollowWidgets extends WP_Widget {

    /**
     * Constructor.
     */
    public function __construct() {
        parent::__construct(
            'speedx_social_follow',
            __('SpeedX Social Follow', 'speedx'),
            [
                'classname'   => 'widget-speedx-social-follow',
                'description' => __('Display social media profile links with icons.', 'speedx'),
            ]
        );
    }

    /**
     * Output widget.
     *
     * @param array $args Widget arguments.
     * @param array $instance Widget instance settings.
     */
    public function widget($args, $instance): void {
        $title = !empty($instance['title']) ? apply_filters('widget_title', $instance['title']) : '';
        
        echo $args['before_widget'];
        
        if ($title) {
            echo $args['before_title'] . esc_html($title) . $args['after_title'];
        }

        $profiles = get_option('speedx_options', [])['social_profiles'] ?? [];
        
        if (!empty($profiles)) {
            echo '<div class="speedx-social-icons speedx-widget-social">';
            
            foreach ($profiles as $profile) {
                if (!empty($profile['url']) && !empty($profile['network'])) {
                    $network = $profile['network'];
                    $icon    = $this->get_svg_icon($network);
                    
                    printf(
                        '<a href="%s" target="_blank" rel="noopener noreferrer" class="speedx-social-link speedx-social-%s" aria-label="%s">%s</a>',
                        esc_url($profile['url']),
                        esc_attr($network),
                        esc_attr(ucfirst($network)),
                        $icon
                    );
                }
            }
            
            echo '</div>';
        }

        echo $args['after_widget'];
    }

    /**
     * Backend form.
     *
     * @param array $instance Current instance.
     * @return string|void
     */
    public function form($instance): void {
        $title = !empty($instance['title']) ? $instance['title'] : __('Follow Us', 'speedx');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_html_e('Title:', 'speedx'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p class="description"><?php esc_html_e('Configure profiles in Theme Options > Social Media.', 'speedx'); ?></p>
        <?php
    }

    /**
     * Update widget.
     *
     * @param array $new_instance New settings.
     * @param array $old_instance Old settings.
     * @return array
     */
    public function update($new_instance, $old_instance): array {
        $instance          = [];
        $instance['title'] = !empty($new_instance['title']) ? sanitize_text_field($new_instance['title']) : '';
        return $instance;
    }

    /**
     * Get SVG icon for network.
     *
     * @param string $network Network name.
     * @return string
     */
    private function get_svg_icon(string $network): string {
        $icons = [
            'twitter'   => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>',
            'facebook'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>',
            'instagram' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>',
            'linkedin'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>',
            'youtube'   => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
            'pinterest' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.403.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.65 0-5.789 2.738-5.789 5.57 0 1.103.425 2.286.956 2.928.105.128.12.24.089.373-.098.403-.316 1.293-.359 1.475-.057.238-.187.289-.43.173-1.602-.745-2.605-3.088-2.605-4.978 0-4.065 2.957-7.795 8.528-7.795 4.486 0 7.96 3.201 7.96 7.475 0 4.46-2.813 8.055-6.72 8.055-1.316 0-2.55-.685-2.976-1.496l-.81 3.088c-.293 1.115-1.088 2.507-1.62 3.367C9.83 23.954 10.895 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>',
        ];

        return $icons[$network] ?? '';
    }
}
