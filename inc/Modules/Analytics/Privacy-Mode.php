<?php
/**
 * Privacy Mode & Consent Management
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Analytics;

/**
 * Class Privacy_Mode
 *
 * Handles GDPR/CCPA consent mode and script blocking until consent is given.
 */
class Privacy_Mode {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_action('wp_footer', [$this, 'render_consent_banner'], 999);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_consent_script']);
        add_filter('wp_privacy_policy_content', [$this, 'add_privacy_policy_content']);
    }

    /**
     * Render consent banner if not already given.
     */
    public function render_consent_banner(): void {
        if (isset($_COOKIE['speedx_consent'])) {
            return;
        }

        ?>
        <div id="speedx-consent-banner" class="speedx-consent-banner">
            <div class="speedx-consent-content">
                <p><?php esc_html_e('We use cookies to improve your experience and analyze traffic. By clicking "Accept", you consent to our use of cookies.', 'speedx'); ?></p>
                <a href="<?php echo esc_url(get_privacy_policy_url()); ?>" target="_blank"><?php esc_html_e('Learn More', 'speedx'); ?></a>
            </div>
            <div class="speedx-consent-actions">
                <button id="speedx-consent-accept" class="button button-primary"><?php esc_html_e('Accept', 'speedx'); ?></button>
                <button id="speedx-consent-decline" class="button button-secondary"><?php esc_html_e('Decline', 'speedx'); ?></button>
            </div>
        </div>
        <?php
    }

    /**
     * Enqueue consent management script.
     */
    public function enqueue_consent_script(): void {
        wp_enqueue_script(
            'speedx-consent-manager',
            get_template_directory_uri() . '/assets/js/consent-manager.js',
            ['jquery'],
            '1.0.0',
            true
        );

        wp_localize_script('speedx-consent-manager', 'speedxConsent', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('speedx_consent_nonce'),
            'cookie_expiry' => apply_filters('speedx_consent_cookie_expiry', 365),
        ]);
    }

    /**
     * Add content to privacy policy page.
     */
    public function add_privacy_policy_content($content): string {
        $additional = '<h2>' . __('Analytics and Tracking', 'speedx') . '</h2>';
        $additional .= '<p>' . __('This website uses analytics tools to understand how visitors interact with our content. These tools may set cookies to collect information such as your IP address, browser type, and pages visited.', 'speedx') . '</p>';
        $additional .= '<p>' . __('You can choose to disable these tracking cookies by using the consent banner on our website or by adjusting your browser settings.', 'speedx') . '</p>';
        
        return $content . $additional;
    }

    /**
     * Handle AJAX consent save.
     */
    public static function save_consent(): void {
        check_ajax_referer('speedx_consent_nonce', 'nonce');
        
        $consent = isset($_POST['consent']) && $_POST['consent'] === 'true';
        $expiry = time() + (DAY_IN_SECONDS * 365);
        
        setcookie('speedx_consent', $consent ? '1' : '0', $expiry, '/');
        
        wp_send_json_success(['message' => __('Consent saved successfully.', 'speedx')]);
    }
}
