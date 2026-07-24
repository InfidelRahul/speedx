<?php
/**
 * Social Share Buttons
 *
 * Lightweight SVG-based sharing buttons with Web Share API support.
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Social;

/**
 * Class ShareButtons
 */
class ShareButtons {

    /**
     * Initialize.
     */
    public function init(): void {
        add_shortcode('speedx_share', [$this, 'render_share_buttons']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    /**
     * Enqueue frontend assets.
     */
    public function enqueue_assets(): void {
        wp_enqueue_script(
            'speedx-social-share',
            get_template_directory_uri() . '/assets/js/social-share.js',
            [],
            '1.0.0',
            true
        );
        
        wp_localize_script('speedx-social-share', 'speedxShare', [
            'url'   => get_permalink(),
            'title' => get_the_title(),
            'nonce' => wp_create_nonce('speedx_share_nonce'),
        ]);
    }

    /**
     * Render share buttons shortcode.
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function render_share_buttons(array $atts): string {
        $atts = shortcode_atts([
            'style'   => 'inline', // inline, floating, vertical
            'networks' => 'twitter,facebook,linkedin,whatsapp,pinterest',
            'size'    => 'medium', // small, medium, large
        ], $atts);

        $networks = explode(',', $atts['networks']);
        $html     = '<div class="speedx-share-buttons speedx-share-' . esc_attr($atts['style']) . ' speedx-share-' . esc_attr($atts['size']) . '" data-url="' . esc_url(get_permalink()) . '" data-title="' . esc_attr(get_the_title()) . '">';

        foreach ($networks as $network) {
            $network = trim($network);
            $html   .= $this->get_button_html($network);
        }

        $html .= '</div>';

        return $html;
    }

    /**
     * Get individual button HTML.
     *
     * @param string $network Network name.
     * @return string
     */
    private function get_button_html(string $network): string {
        $url   = urlencode(get_permalink());
        $title = urlencode(get_the_title());
        $icon  = $this->get_svg_icon($network);
        $label = ucfirst($network);

        $share_url = '';
        switch ($network) {
            case 'twitter':
                $share_url = "https://twitter.com/intent/tweet?url={$url}&text={$title}";
                break;
            case 'facebook':
                $share_url = "https://www.facebook.com/sharer/sharer.php?u={$url}";
                break;
            case 'linkedin':
                $share_url = "https://www.linkedin.com/shareArticle?mini=true&url={$url}&title={$title}";
                break;
            case 'whatsapp':
                $share_url = "https://api.whatsapp.com/send?text={$title}%20{$url}";
                break;
            case 'pinterest':
                $image = urlencode(get_the_post_thumbnail_url(get_the_ID(), 'large'));
                $share_url = "https://pinterest.com/pin/create/button/?url={$url}&media={$image}&description={$title}";
                break;
            case 'reddit':
                $share_url = "https://www.reddit.com/submit?url={$url}&title={$title}";
                break;
        }

        if (!$share_url) {
            return '';
        }

        return sprintf(
            '<a href="%s" target="_blank" rel="noopener noreferrer" class="speedx-share-btn speedx-share-%s" aria-label="%s" data-network="%s">%s</a>',
            esc_url($share_url),
            esc_attr($network),
            esc_attr($label),
            esc_attr($network),
            $icon
        );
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
            'linkedin'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>',
            'whatsapp'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>',
            'pinterest' => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.403.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.65 0-5.789 2.738-5.789 5.57 0 1.103.425 2.286.956 2.928.105.128.12.24.089.373-.098.403-.316 1.293-.359 1.475-.057.238-.187.289-.43.173-1.602-.745-2.605-3.088-2.605-4.978 0-4.065 2.957-7.795 8.528-7.795 4.486 0 7.96 3.201 7.96 7.475 0 4.46-2.813 8.055-6.72 8.055-1.316 0-2.55-.685-2.976-1.496l-.81 3.088c-.293 1.115-1.088 2.507-1.62 3.367C9.83 23.954 10.895 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>',
            'reddit'    => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0zm5.01 4.744c.688 0 1.25.561 1.25 1.249a1.25 1.25 0 01-2.498.056l-2.597-.547-.8 3.747c1.824.07 3.48.632 4.674 1.488.308-.309.73-.491 1.207-.491.968 0 1.754.786 1.754 1.754 0 .716-.435 1.333-1.01 1.614a3.111 3.111 0 01.042.52c0 2.694-3.13 4.87-7.004 4.87-3.874 0-7.004-2.176-7.004-4.87 0-.183.015-.366.043-.534A1.748 1.748 0 014.028 12c0-.968.786-1.754 1.754-1.754.463 0 .898.196 1.207.49 1.207-.883 2.878-1.43 4.744-1.487l.885-4.182a.342.342 0 01.14-.197.35.35 0 01.238-.042l2.906.617a1.214 1.214 0 011.108-.701zM9.25 12C8.561 12 8 12.562 8 13.25c0 .687.561 1.248 1.25 1.248.687 0 1.248-.561 1.248-1.249 0-.688-.561-1.249-1.249-1.249zm5.5 0c-.687 0-1.248.561-1.248 1.25 0 .687.561 1.248 1.249 1.248.688 0 1.249-.561 1.249-1.249 0-.687-.562-1.249-1.25-1.249zm-5.466 3.99a.327.327 0 00-.231.094.33.33 0 000 .463c.842.842 2.484.913 2.961.913.477 0 2.105-.056 2.961-.913a.361.361 0 00.029-.463.33.33 0 00-.464 0c-.547.533-1.684.73-2.512.73-.828 0-1.979-.196-2.512-.73a.326.326 0 00-.232-.095z"/></svg>',
        ];

        return $icons[$network] ?? '';
    }
}
