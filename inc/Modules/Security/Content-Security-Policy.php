<?php
/**
 * Content Security Policy (CSP) Handler
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Security;

/**
 * Class Content_Security_Policy
 *
 * Generates strict CSP headers to prevent XSS attacks.
 */
class Content_Security_Policy {

    /**
     * Initialize the module.
     *
     * @since 1.0.0
     */
    public function init(): void {
        add_filter('wp_headers', [$this, 'add_csp_header']);
    }

    /**
     * Add Content-Security-Policy header.
     *
     * @param array $headers Existing headers.
     * @return array Modified headers with CSP.
     * @since 1.0.0
     */
    public function add_csp_header(array $headers): array {
        // Define allowed sources
        $script_src = "'self' https://www.google.com https://www.gstatic.com https://www.googletagmanager.com";
        $style_src = "'self' 'unsafe-inline' https://fonts.googleapis.com";
        $font_src = "'self' https://fonts.gstatic.com https://themes.googleusercontent.com";
        $img_src = "'self' data: https: blob:";
        $connect_src = "'self' https://www.google-analytics.com https://stats.g.doubleclick.net";
        $frame_src = "'self' https://www.youtube.com https://player.vimeo.com";

        // Build CSP string
        $csp_policy = sprintf(
            "default-src 'self'; script-src %s; style-src %s; font-src %s; img-src %s; connect-src %s; frame-src %s; base-uri 'self'; form-action 'self';",
            $script_src,
            $style_src,
            $font_src,
            $img_src,
            $connect_src,
            $frame_src
        );

        $headers['Content-Security-Policy'] = $csp_policy;

        return $headers;
    }
}
