<?php
/**
 * FormHandler - Central AJAX form processing engine
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Forms;

/**
 * Class FormHandler
 */
class FormHandler {

    /**
     * Initialize the module.
     */
    public function init(): void {
        add_action('wp_ajax_speedx_submit_form', [$this, 'handle_form_submission']);
        add_action('wp_ajax_nopriv_speedx_submit_form', [$this, 'handle_form_submission']);
    }

    /**
     * Handle generic form submission via AJAX.
     */
    public function handle_form_submission(): void {
        // Verify nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'speedx_form_nonce')) {
            wp_send_json_error(['message' => __('Security check failed.', 'speedx')]);
        }

        // Honeypot check
        if (!empty($_POST['_hp_check'])) {
            wp_send_json_success(['message' => __('Form submitted successfully.', 'speedx')]); // Fake success for spammers
        }

        $form_type = isset($_POST['form_type']) ? sanitize_text_field(wp_unslash($_POST['form_type'])) : 'contact';

        switch ($form_type) {
            case 'newsletter':
                $result = (new NewsletterSignup())->process($_POST);
                break;
            case 'contact':
            default:
                $result = (new ContactForm())->process($_POST);
                break;
        }

        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }
}
