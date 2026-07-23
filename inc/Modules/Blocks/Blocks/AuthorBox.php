<?php
/**
 * Author Box Block
 * 
 * Dynamic author profile block for Gutenberg.
 * Displays author avatar, bio, and social links.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Blocks\Blocks;

defined('ABSPATH') || exit;

class AuthorBox {

    /**
     * Register the block.
     */
    public function register() {
        register_block_type('speedx/author-box', [
            'attributes' => [
                'authorId' => [
                    'type' => 'integer',
                    'default' => 0,
                ],
                'showAvatar' => [
                    'type' => 'boolean',
                    'default' => true,
                ],
                'showBio' => [
                    'type' => 'boolean',
                    'default' => true,
                ],
                'showSocial' => [
                    'type' => 'boolean',
                    'default' => true,
                ],
                'alignment' => [
                    'type' => 'string',
                    'default' => 'left',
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
        // Use current post author if no specific ID is set
        $author_id = !empty($attributes['authorId']) ? $attributes['authorId'] : get_the_author_meta('ID');
        
        if (!$author_id) {
            return '';
        }

        $author_name = get_the_author_meta('display_name', $author_id);
        $author_bio = get_the_author_meta('description', $author_id);
        $author_url = get_author_posts_url($author_id);
        
        $alignment_class = 'speedx-author-align-' . esc_attr($attributes['alignment']);

        ob_start();
        ?>
        <div class="speedx-author-box <?php echo esc_attr($alignment_class); ?>">
            <?php if ($attributes['showAvatar']) : ?>
                <div class="speedx-author-avatar">
                    <a href="<?php echo esc_url($author_url); ?>">
                        <?php echo get_avatar($author_id, 96, '', '', ['class' => 'avatar']); ?>
                    </a>
                </div>
            <?php endif; ?>

            <div class="speedx-author-info">
                <h4 class="speedx-author-name">
                    <a href="<?php echo esc_url($author_url); ?>"><?php echo esc_html($author_name); ?></a>
                </h4>

                <?php if ($attributes['showBio'] && !empty($author_bio)) : ?>
                    <p class="speedx-author-bio"><?php echo esc_html($author_bio); ?></p>
                <?php endif; ?>

                <?php if ($attributes['showSocial']) : ?>
                    <div class="speedx-author-social">
                        <?php
                        $social_fields = ['facebook', 'twitter', 'instagram', 'linkedin'];
                        foreach ($social_fields as $field) {
                            $url = get_the_author_meta($field, $author_id);
                            if (!empty($url)) {
                                echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr($field) . '">';
                                echo '<span class="speedx-icon-' . esc_attr($field) . '"></span>';
                                echo '</a>';
                            }
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
