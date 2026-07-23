<?php
/**
 * SocialIcons Element
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Builder\Elements;

/**
 * SocialIcons Element Class
 */
class SocialIcons implements ElementInterface {
    
    public function get_type() {
        return 'socialIcons';
    }
    
    public function get_label() {
        return __( 'Social Icons', 'speedx' );
    }
    
    public function get_icon() {
        return 'dashicons-share';
    }
    
    public function get_default_settings() {
        return [
            'socialLinks' => [],
            'iconSize'    => 'medium',
            'showLabel'   => false,
        ];
    }
    
    public function get_settings_fields() {
        return [
            [
                'id'      => 'socialLinks',
                'type'    => 'repeater',
                'label'   => __( 'Social Links', 'speedx' ),
                'fields'  => [
                    [
                        'id'    => 'platform',
                        'type'  => 'select',
                        'label' => __( 'Platform', 'speedx' ),
                        'options' => [
                            'facebook'  => 'Facebook',
                            'twitter'   => 'Twitter/X',
                            'instagram' => 'Instagram',
                            'linkedin'  => 'LinkedIn',
                            'youtube'   => 'YouTube',
                            'pinterest' => 'Pinterest',
                            'tiktok'    => 'TikTok',
                            'github'    => 'GitHub',
                        ],
                    ],
                    [
                        'id'    => 'url',
                        'type'  => 'url',
                        'label' => __( 'Profile URL', 'speedx' ),
                    ],
                    [
                        'id'    => 'label',
                        'type'  => 'text',
                        'label' => __( 'Custom Label', 'speedx' ),
                    ],
                ],
                'default' => [],
            ],
            [
                'id'      => 'iconSize',
                'type'    => 'select',
                'label'   => __( 'Icon Size', 'speedx' ),
                'options' => [
                    'small'  => __( 'Small', 'speedx' ),
                    'medium' => __( 'Medium', 'speedx' ),
                    'large'  => __( 'Large', 'speedx' ),
                ],
                'default' => 'medium',
            ],
            [
                'id'      => 'showLabel',
                'type'    => 'switch',
                'label'   => __( 'Show Labels', 'speedx' ),
                'default' => false,
            ],
        ];
    }
    
    public function render( $settings = [] ) {
        $defaults = $this->get_default_settings();
        $settings = wp_parse_args( $settings, $defaults );
        
        if ( empty( $settings['socialLinks'] ) || ! is_array( $settings['socialLinks'] ) ) {
            return '';
        }
        
        $size_class = 'speedx-social-' . esc_attr( $settings['iconSize'] );
        
        ob_start();
        ?>
        <ul class="speedx-social-icons <?php echo $size_class; ?>">
            <?php foreach ( $settings['socialLinks'] as $link ) : ?>
                <?php if ( empty( $link['url'] ) ) continue; ?>
                <li class="speedx-social-item speedx-social-<?php echo esc_attr( $link['platform'] ?? '' ); ?>">
                    <a href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $link['label'] ?? $link['platform'] ?? '' ); ?>">
                        <span class="speedx-social-icon"><?php echo $this->get_icon_svg( $link['platform'] ?? '' ); ?></span>
                        <?php if ( $settings['showLabel'] && ! empty( $link['label'] ) ) : ?>
                            <span class="speedx-social-label"><?php echo esc_html( $link['label'] ); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php
        return ob_get_clean();
    }
    
    private function get_icon_svg( $platform ) {
        $icons = [
            'facebook'  => '<svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>',
            'twitter'   => '<svg viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>',
            'instagram' => '<svg viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
            'linkedin'  => '<svg viewBox="0 0 24 24"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
            'youtube'   => '<path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>',
            'pinterest' => '<path d="M8 12a4 4 0 114-4 4 4 0 01-4 4zm0 2c-3.5 0-6.3-1.8-7.4-4.3a.5.5 0 01.9-.4C2.4 11.4 4.8 13 8 13s5.6-1.6 6.5-3.7a.5.5 0 01.9.4C14.3 12.2 11.5 14 8 14z"/>',
        ];
        
        return $icons[ $platform ] ?? '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>';
    }
}
