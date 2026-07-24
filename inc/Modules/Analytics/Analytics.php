<?php
/**
 * Analytics & Tracking Integration
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Analytics;

/**
 * Class Analytics
 *
 * Handles Google Analytics, Tag Manager, Facebook Pixel, and custom tracking scripts.
 */
class Analytics {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_action('wp_head', [$this, 'inject_tracking_codes'], 1);
        add_action('wp_footer', [$this, 'inject_footer_codes'], 100);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_loader_script']);
        add_filter('script_loader_tag', [$this, 'async_script_loader'], 10, 3);
    }

    /**
     * Inject tracking codes in head.
     */
    public function inject_tracking_codes(): void {
        // Get options (mock for now, would use Redux in production)
        $ga_id = get_option('speedx_ga_id', '');
        $gtm_id = get_option('speedx_gtm_id', '');
        $fb_pixel = get_option('speedx_fb_pixel', '');
        $consent_mode = get_option('speedx_consent_mode', false);

        // Google Tag Manager - Head
        if (!empty($gtm_id)) {
            echo "<!-- Google Tag Manager -->\n";
            echo "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':\n";
            echo "new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],\n";
            echo "j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=\n";
            echo "'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);\n";
            echo "})(window,document,'script','dataLayer','" . esc_js($gtm_id) . "');</script>\n";
            echo "<!-- End Google Tag Manager -->\n";
        }

        // Google Analytics 4
        if (!empty($ga_id)) {
            echo "<!-- Google Analytics 4 -->\n";
            echo "<script async src='https://www.googletagmanager.com/gtag/js?id=" . esc_attr($ga_id) . "'></script>\n";
            echo "<script>\n";
            echo "  window.dataLayer = window.dataLayer || [];\n";
            echo "  function gtag(){dataLayer.push(arguments);}\n";
            echo "  gtag('js', new Date());\n";
            if ($consent_mode) {
                echo "  gtag('consent', 'default', {\n";
                echo "    'ad_storage': 'denied',\n";
                echo "    'analytics_storage': 'denied',\n";
                echo "    'wait_for_update': 500\n";
                echo "  });\n";
            }
            echo "  gtag('config', '" . esc_js($ga_id) . "', {\n";
            echo "    'anonymize_ip': true,\n";
            echo "    'send_page_view': false\n";
            echo "  });\n";
            echo "</script>\n";
        }

        // Facebook Pixel - Head
        if (!empty($fb_pixel)) {
            echo "<!-- Facebook Pixel Code -->\n";
            echo "<script>\n";
            echo "!function(f,b,e,v,n,t,s)\n";
            echo "{if(f.fbq)return;n=f.fbq=function(){n.callMethod?\n";
            echo "n.callMethod.apply(n,arguments):n.queue.push(arguments)};\n";
            echo "if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';\n";
            echo "n.queue=[];t=b.createElement(e);t.async=!0;\n";
            echo "t.src=v;s=b.getElementsByTagName(e)[0];\n";
            echo "s.parentNode.insertBefore(t,s)}(window, document,'script',\n";
            echo "'https://connect.facebook.net/en_US/fbevents.js');\n";
            if ($consent_mode) {
                echo "fbq('consent', 'revoke');\n";
            }
            echo "fbq('init', '" . esc_js($fb_pixel) . "');\n";
            echo "</script>\n";
        }
    }

    /**
     * Inject footer codes.
     */
    public function inject_footer_codes(): void {
        $gtm_id = get_option('speedx_gtm_id', '');
        $custom_footer = get_option('speedx_custom_footer_scripts', '');

        // Google Tag Manager - Noscript
        if (!empty($gtm_id)) {
            echo "<!-- Google Tag Manager (noscript) -->\n";
            echo "<noscript><iframe src='https://www.googletagmanager.com/ns.html?id=" . esc_attr($gtm_id) . "'\n";
            echo "height='0' width='0' style='display:none;visibility:hidden'></iframe></noscript>\n";
            echo "<!-- End Google Tag Manager (noscript) -->\n";
        }

        // Custom Footer Scripts
        if (!empty($custom_footer)) {
            echo wp_kses_post($custom_footer);
        }
    }

    /**
     * Enqueue analytics loader script.
     */
    public function enqueue_loader_script(): void {
        wp_enqueue_script(
            'speedx-analytics-loader',
            get_template_directory_uri() . '/assets/js/analytics-loader.js',
            [],
            '1.0.0',
            true
        );

        wp_localize_script('speedx-analytics-loader', 'speedxAnalytics', [
            'ga_id' => get_option('speedx_ga_id', ''),
            'consent_given' => isset($_COOKIE['speedx_consent']) ? true : false,
        ]);
    }

    /**
     * Add async attribute to analytics scripts.
     */
    public function async_script_loader($tag, $handle, $src): string {
        if (strpos($src, 'googletagmanager') !== false || strpos($src, 'google-analytics') !== false) {
            return str_replace(' src', ' async src', $tag);
        }
        return $tag;
    }
}
