<?php
/**
 * Email Mailer
 *
 * Handles email sending via SMTP using PHPMailer.
 * All email is sent through SMTP - never returns fake success.
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;

require_once CONFIG_DIR . '/config.php';
require_once __DIR__ . '/email_templates.php';

/**
 * Load PHPMailer the first time an email is actually sent (so ordinary page
 * views do not parse it). It is bundled in includes/lib/phpmailer because the
 * host has no Composer; a copy that is already autoloadable (e.g. Composer's)
 * is used first.
 */
function loadPhpMailer() {
    if (class_exists(PHPMailer::class)) {
        return true;
    }
    foreach (['Exception', 'PHPMailer', 'SMTP'] as $phpmailerFile) {
        $phpmailerPath = __DIR__ . '/lib/phpmailer/' . $phpmailerFile . '.php';
        if (is_file($phpmailerPath)) {
            require_once $phpmailerPath;
        }
    }
    return class_exists(PHPMailer::class);
}

/**
 * Create PHPMailer instance with configured SMTP settings
 */
function createMailer() {
    if (!loadPhpMailer()) {
        throw new RuntimeException('The PHPMailer library is missing (expected in includes/lib/phpmailer).');
    }

    $mailer = new PHPMailer(true);

    $host = getSetting('smtp_host') ?: getenv('SMTP_HOST') ?: 'localhost';
    $port = (int)(getSetting('smtp_port') ?: getenv('SMTP_PORT') ?: 587);
    $user = getSetting('smtp_username') ?: getenv('SMTP_USER') ?: '';
    $pass = getSetting('smtp_password') ?: getenv('SMTP_PASS') ?: '';
    $encryption = getSetting('smtp_encryption') ?: (getenv('SMTP_SECURE') === 'true' ? 'ssl' : 'tls');

    $mailer->isSMTP();
    $mailer->Host = $host;
    $mailer->Port = $port;
    $mailer->SMTPAuth = !empty($user);
    $mailer->Username = $user;
    $mailer->Password = $pass;

    if ($encryption === 'ssl' || $encryption === 'smtps') {
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } elseif ($encryption === 'tls' || $encryption === 'starttls') {
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } else {
        $mailer->SMTPSecure = '';
        $mailer->SMTPAutoTLS = false;
    }

    $mailer->Timeout = 10;
    $mailer->CharSet = PHPMailer::CHARSET_UTF8;

    // Set default from address
    $fromEmail = getSetting('mail_from_email') ?: getenv('SMTP_FROM') ?: 'noreply@visionjeunessenouvelle.org.rw';
    $fromName = getSetting('mail_from_name') ?: getenv('SMTP_FROM_NAME') ?: (getSetting('organization_name') ?: 'Vision Jeunesse Nouvelle');
    $mailer->setFrom($fromEmail, $fromName);

    // Replies go to the configured address, unless it is empty or a placeholder
    // from the seed data (those domains do not receive mail).
    $replyTo = trim((string)getSetting('mail_reply_to'));
    if ($replyTo === '' || !filter_var($replyTo, FILTER_VALIDATE_EMAIL) || isPlaceholderEmail($replyTo)) {
        $replyTo = orgEmail();
    }
    $mailer->addReplyTo($replyTo, $fromName);

    return $mailer;
}

/**
 * Send email with error handling
 *
 * @param array $to Recipient(s): ['email' => 'name'] or ['email1', 'email2']
 * @param string $subject Email subject
 * @param string $htmlBody HTML email body
 * @param string|null $textBody Plain text body (optional)
 * @param array $options Additional options: cc, bcc, replyTo, attachments
 * @return array Result: ['success' => bool, 'message' => string, 'messageId' => string]
 */
function sendEmail($to, $subject, $htmlBody, $textBody = null, $options = []) {
    try {
        $mailer = createMailer();

        // Add recipients
        if (is_string($to)) {
            $mailer->addAddress($to);
        } elseif (is_array($to)) {
            foreach ($to as $email => $name) {
                if (is_int($email)) {
                    // Numeric key means email-only
                    $mailer->addAddress($name);
                } else {
                    // Email => Name format
                    $mailer->addAddress($email, $name);
                }
            }
        }

        // Add CC addresses
        if (!empty($options['cc'])) {
            $cc = (array)$options['cc'];
            foreach ($cc as $email => $name) {
                if (is_int($email)) {
                    $mailer->addCC($name);
                } else {
                    $mailer->addCC($email, $name);
                }
            }
        }

        // Add BCC addresses
        if (!empty($options['bcc'])) {
            $bcc = (array)$options['bcc'];
            foreach ($bcc as $email => $name) {
                if (is_int($email)) {
                    $mailer->addBCC($name);
                } else {
                    $mailer->addBCC($email, $name);
                }
            }
        }

        // Add reply-to address
        if (!empty($options['replyTo'])) {
            $mailer->addReplyTo($options['replyTo'], $options['replyToName'] ?? '');
        }

        // Add attachments
        if (!empty($options['attachments'])) {
            foreach ((array)$options['attachments'] as $filepath) {
                if (file_exists($filepath)) {
                    $mailer->addAttachment($filepath);
                }
            }
        }

        // Set email content
        $mailer->isHTML(true);
        $mailer->Subject = $subject;
        $mailer->Body = $htmlBody;

        // Set plain text body if provided
        if (!empty($textBody)) {
            $mailer->AltBody = $textBody;
        } else {
            // Auto-generate a readable plain-text version from the HTML
            $mailer->AltBody = emailHtmlToText($htmlBody);
        }

        // Send email (never returns fake success)
        if (!$mailer->send()) {
            error_log("Email send failed: " . $mailer->ErrorInfo);
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $mailer->ErrorInfo,
                'messageId' => null,
            ];
        }

        log_message("Email sent: $subject to " . (is_string($to) ? $to : json_encode($to)), 'INFO');

        return [
            'success' => true,
            'message' => 'Email sent successfully',
            'messageId' => $mailer->getLastMessageID(),
        ];
    } catch (MailerException $e) {
        error_log("Mailer exception: " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'Mailer exception: ' . $e->getMessage(),
            'messageId' => null,
        ];
    } catch (Throwable $e) {
        // Throwable, not Exception: a missing library or any PHP error must come
        // back as a failure result, never a fatal error.
        error_log("Email error: " . $e->getMessage());
        return [
            'success' => false,
            'message' => 'Unexpected error: ' . $e->getMessage(),
            'messageId' => null,
        ];
    }
}

/**
 * Build-and-send helper: $mail is the ['subject', 'html'] pair from
 * includes/email_templates.php.
 */
function sendTemplatedEmail($to, array $mail, $options = []) {
    return sendEmail($to, $mail['subject'], $mail['html'], null, $options);
}

/**
 * Send contact form confirmation email to the visitor
 */
function sendContactConfirmation($email, $name, $lang = null) {
    $lang = emailLang($lang);
    // The auto-reply subject setting is written in English; French visitors get
    // the French default.
    $subject = $lang === 'en' ? getSetting('contact_form_auto_reply_subject', '') : null;
    return sendTemplatedEmail($email, emailContactConfirmation($name, $lang, $subject));
}

/**
 * Send volunteer application confirmation
 */
function sendVolunteerConfirmation($email, $name, $lang = null) {
    return sendTemplatedEmail($email, emailVolunteerConfirmation($name, $lang));
}

/**
 * Send career application confirmation
 */
function sendCareerApplicationConfirmation($email, $name, $jobTitle, $lang = null) {
    return sendTemplatedEmail($email, emailCareerConfirmation($name, $jobTitle, $lang));
}

/**
 * Send the donor their pledge confirmation with payment instructions
 *
 * @param array $donation      the donation record (donor_email, donor_name, ...)
 * @param array $instructions  donationPaymentInstructions() in the same language
 */
function sendDonationPledgeEmail(array $donation, array $instructions, $lang = null) {
    return sendTemplatedEmail($donation['donor_email'], emailDonationPledge($donation, $instructions, $lang));
}

/**
 * Alert the team about a new donation pledge
 */
function sendDonationAdminAlert(array $donation) {
    $text = "A new donation pledge was made on the website. It is PENDING until the payment is received.\n\n"
        . "Reference:     " . ($donation['transaction_id'] ?? '') . "\n"
        . "Donor:         " . ($donation['donor_name'] ?? '') . "\n"
        . "Email:         " . ($donation['donor_email'] ?? '') . "\n"
        . "Phone:         " . (($donation['donor_phone'] ?? '') ?: 'Not provided') . "\n"
        . "Amount:        " . emailFormatAmount($donation['amount'] ?? 0, $donation['currency'] ?? 'USD') . "\n"
        . "Method:        " . donationMethodLabel($donation['payment_method'] ?? '') . "\n"
        . "Frequency:     " . donationTypeLabel($donation['type'] ?? 'one_time') . "\n"
        . "Designation:   " . donationDesignationLabel($donation['designation'] ?? 'general')
        . (!empty($donation['message']) ? "\n\nMessage from donor:\n" . $donation['message'] : '');

    return sendAdminNotification(
        'New donation pledge: ' . emailFormatAmount($donation['amount'] ?? 0, $donation['currency'] ?? 'USD') . ' via ' . donationMethodLabel($donation['payment_method'] ?? ''),
        $text,
        null,
        emailSiteUrl() . '/admin/donations',
        'Open donations'
    );
}

/**
 * Send the donor their receipt once the donation is confirmed as received
 */
function sendDonationReceipt(array $donation) {
    return sendTemplatedEmail($donation['donor_email'], emailDonationReceipt($donation));
}

/**
 * Send password reset email
 */
function sendPasswordResetEmail($email, $name, $resetLink, $lang = null) {
    return sendTemplatedEmail($email, emailPasswordReset($name, $resetLink, $lang));
}

/**
 * Tell a user their password was changed
 */
function sendPasswordChangedEmail($email, $name, $lang = null) {
    return sendTemplatedEmail($email, emailPasswordChanged($name, $lang));
}

/**
 * Send an alert to the team. Recipients come from adminNotificationEmails()
 * unless $adminEmail is given.
 *
 * @param string      $message plain text (escaped; line breaks and links kept)
 * @param string|null $actionUrl optional button link
 */
function sendAdminNotification($subject, $message, $adminEmail = null, $actionUrl = null, $actionLabel = 'Open in admin') {
    $to = $adminEmail ?: adminNotificationEmails();
    return sendTemplatedEmail($to, emailAdminAlert($subject, $message, $actionUrl, $actionLabel));
}

/**
 * Send newsletter email
 */
function sendNewsletterEmail($to, $subject, $content, $lang = null) {
    return sendTemplatedEmail($to, emailNewsletter($subject, $content, $lang));
}

/**
 * Test SMTP configuration
 * Sends a test email to verify configuration is working
 */
function testSmtpConfiguration($testEmail = null) {
    $testEmail = $testEmail ?: adminNotificationEmails()[0];

    $subject = 'SMTP Configuration Test';
    $htmlBody = emailLayout('en', 'SMTP test',
        emailP('This is a test email to verify SMTP configuration is working correctly.')
        . emailP('If you received this, your email setup is properly configured!'));

    return sendEmail($testEmail, $subject, $htmlBody);
}
