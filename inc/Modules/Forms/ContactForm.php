<?php
/**
 * ContactForm - Contact form validation and email sending logic
 *
 * @package SpeedX
 * @since 1.0.0
 */

namespace SpeedX\Modules\Forms;

/**
 * Class ContactForm
 */
class ContactForm {

    /**
     * Process contact form submission.
     *
     * @param array $data Form data.
     * @return array Result array with success status and message.
     */
    public function process(array $data): array {
        // Sanitize inputs
        $name = isset($data['name']) ? sanitize_text_field(wp_unslash($data['name'])) : '';
        $email = isset($data['email']) ? sanitize_email(wp_unslash($data['email'])) : '';
        $subject = isset($data['subject']) ? sanitize_text_field(wp_unslash($data['subject'])) : __('Contact Form Submission', 'speedx');
        $message = isset($data['message']) ? sanitize_textarea_field(wp_unslash($data['message'])) : '';

        // Validation
        $errors = [];

        if (empty($name)) {
            $errors[] = __('Please enter your name.', 'speedx');
        }

        if (empty($email) || !is_email($email)) {
            $errors[] = __('Please enter a valid email address.', 'speedx');
        }

        if (empty($message)) {
            $errors[] = __('Please enter a message.', 'speedx');
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => implode(' ', $errors),
            ];
        }

        // Prepare email
        $to = get_option('admin_email');
        $headers = [
            'Content-Type: text/html; charset=UTF-8',
            'Reply-To: ' . $email,
            'From: ' . $name . ' <' . $email . '>',
        ];

        $email_body = sprintf(
            '<h2>%s</h2><p><strong>Name:</strong> %s</p><p><strong>Email:</strong> %s</p><p><strong>Message:</strong></p><p>%s</p>',
            __('New Contact Form Submission', 'speedx'),
            esc_html($name),
            esc_html($email),
            nl2br(esc_html($message))
        );

        // Send email
        $sent = wp_mail($to, $subject, $email_body, $headers);

        if ($sent) {
            return [
                'success' => true,
                'message' => __('Thank you! Your message has been sent successfully.', 'speedx'),
            ];
        } else {
            // Log error for debugging
            error_log('SpeedX Contact Form: Failed to send email to ' . $to);
            return [
                'success' => false,
                'message' => __('Sorry, there was an error sending your message. Please try again later.', 'speedx'),
            ];
        }
    }
}
