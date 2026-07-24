<?php
/**
 * NewsletterSignup - Newsletter subscription handler
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Forms;

/**
 * Class NewsletterSignup
 */
class NewsletterSignup {

    /**
     * Process newsletter subscription.
     *
     * @param array $data Form data.
     * @return array Result array with success status and message.
     */
    public function process(array $data): array {
        // Sanitize input
        $email = isset($data['email']) ? sanitize_email(wp_unslash($data['email'])) : '';

        // Validation
        if (empty($email) || !is_email($email)) {
            return [
                'success' => false,
                'message' => __('Please enter a valid email address.', 'speedx'),
            ];
        }

        // Check if already subscribed (simple transient-based check for demo)
        $subscribers = get_option('speedx_newsletter_subscribers', []);
        if (in_array($email, $subscribers, true)) {
            return [
                'success' => true,
                'message' => __('You are already subscribed!', 'speedx'),
            ];
        }

        // Add to local list (or integrate with Mailchimp/ConvertKit API here)
        $subscribers[] = $email;
        update_option('speedx_newsletter_subscribers', $subscribers);

        // TODO: Integrate with external service
        // Example: Mailchimp API call would go here
        // $api_key = get_option('speedx_mailchimp_api_key');
        // $list_id = get_option('speedx_mailchimp_list_id');
        // ... API integration logic ...

        return [
            'success' => true,
            'message' => __('Thank you for subscribing! Please check your email to confirm.', 'speedx'),
        ];
    }
}
