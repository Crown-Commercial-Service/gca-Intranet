<?php
/**
 * Plugin Name: SendGrid – Disable Click Tracking
 * Description: Stops SendGrid rewriting links in outgoing email to its click-tracking domain, which is served over plain HTTP and triggers a browser "insecure connection" warning (WEB-4301).
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

// WP Mail SMTP sends through the SendGrid Web API (see docker/wp-config-extra.php).
// With click tracking on, SendGrid replaces every link with a redirect via
// http://url109.gca.gov.uk/ls/click?..., which has no HTTPS. Turning it off per
// message means recipients get the intranet's own https:// links untouched.
add_filter('wp_mail_smtp_providers_mailer_get_body', static function ($body, $mailer) {
    if ($mailer !== 'sendgrid' || !is_array($body)) {
        return $body;
    }

    $body['tracking_settings']['click_tracking'] = [
        'enable'      => false,
        'enable_text' => false,
    ];

    return $body;
}, 10, 2);
