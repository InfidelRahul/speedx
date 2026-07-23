<?php
/**
 * Social Share Block
 * 
 * Social sharing buttons block for Gutenberg.
 * Generates share links for major social platforms.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Blocks\Blocks;

defined('ABSPATH') || exit;

class SocialShare {

    /**
     * Register the block.
     */
    public function register() {
        register_block_type('speedx/social-share', [
            'attributes' => [
                'platforms' => [
                    'type' => 'array',
                    'default' => ['twitter', 'facebook', 'linkedin', 'whatsapp'],
                ],
                'layout' => [
                    'type' => 'string',
                    'default' => 'horizontal',
                ],
                'showLabel' => [
                    'type' => 'boolean',
                    'default' => false,
                ],
                'buttonStyle' => [
                    'type' => 'string',
                    'default' => 'icon',
                ],
            ],
            'render_callback' => [$this, 'render'],
        ]);
    }

    /**
     * Render the block output.
     *
     * @param array $attributes Block attributes.
     * @return string HTML output.
     */
    public function render($attributes) {
        global $post;
        
        if (!$post) {
            return '';
        }

        $permalink = get_permalink($post->ID);
        $title = rawurlencode(get_the_title($post->ID));
        $layout_class = 'speedx-share-layout-' . esc_attr($attributes['layout']);
        $style_class = 'speedx-share-style-' . esc_attr($attributes['buttonStyle']);

        $platforms = [
            'twitter' => [
                'label' => 'Twitter',
                'url' => 'https://twitter.com/intent/tweet?text=' . $title . '&url=' . $permalink,
                'icon' => 'twitter',
            ],
            'facebook' => [
                'label' => 'Facebook',
                'url' => 'https://www.facebook.com/sharer/sharer.php?u=' . $permalink,
                'icon' => 'facebook',
            ],
            'linkedin' => [
                'label' => 'LinkedIn',
                'url' => 'https://www.linkedin.com/shareArticle?mini=true&url=' . $permalink . '&title=' . $title,
                'icon' => 'linkedin',
            ],
            'whatsapp' => [
                'label' => 'WhatsApp',
                'url' => 'https://wa.me/?text=' . $title . '%20' . $permalink,
                'icon' => 'whatsapp',
            ],
            'pinterest' => [
                'label' => 'Pinterest',
                'url' => 'https://pinterest.com/pin/create/button/?url=' . $permalink . '&description=' . $title,
                'icon' => 'pinterest',
            ],
        ];

        ob_start();
        ?>
        <div class="speedx-social-share <?php echo esc_attr($layout_class . ' ' . $style_class); ?>">
            <?php if (!empty($attributes['showLabel'])) : ?>
                <span class="speedx-share-label"><?php esc_html_e('Share:', 'speedx'); ?></span>
            <?php endif; ?>

            <ul class="speedx-share-list">
                <?php foreach ($attributes['platforms'] as $platform_key) : 
                    if (!isset($platforms[$platform_key])) {
                        continue;
                    }
                    $platform = $platforms[$platform_key];
                ?>
                    <li class="speedx-share-item">
                        <a href="<?php echo esc_url($platform['url']); ?>" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           aria-label="<?php echo esc_attr($platform['label']); ?>"
                           class="speedx-share-link speedx-share-<?php echo esc_attr($platform_key); ?>">
                            <span class="speedx-icon speedx-icon-<?php echo esc_attr($platform['icon']); ?>"></span>
                            <?php if (!empty($attributes['showLabel'])) : ?>
                                <span class="speedx-share-text"><?php echo esc_html($platform['label']); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php
        return ob_get_clean();
    }
}
