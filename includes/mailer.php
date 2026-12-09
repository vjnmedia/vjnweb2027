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

// PHPMailer is bundled in includes/lib/phpmailer because the host has no
// Composer. A copy that is already autoloadable (e.g. Composer's) is used first.
if (!class_exists(PHPMailer::class)) {
    foreach (['Exception', 'PHPMailer', 'SMTP'] as $phpmailerFile) {
        $phpmailerPath = __DIR__ . '/lib/phpmailer/' . $phpmailerFile . '.php';
        if (is_file($phpmailerPath)) {
            require_once $phpmailerPath;
        }
    }
}

/**
 * Create PHPMailer instance with configured SMTP settings
 */
function createMailer() {
    if (!class_exists(PHPMailer::class)) {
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

    $replyTo = getSetting('mail_reply_to') ?: getSetting('contact_email');
    if (!empty($replyTo) && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $mailer->addReplyTo($replyTo, $fromName);
    }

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
            // Auto-generate plain text from HTML
            $mailer->AltBody = strip_tags($htmlBody);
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
 * Send contact form confirmation email
 */
function sendContactConfirmation($email, $name) {
    $subject = 'We received your message';
    $htmlBody = <<<HTML
    <h2>Thank you for contacting us, $name!</h2>
    <p>We have received your message and will get back to you as soon as possible.</p>
    <p>Best regards,<br>Vision Jeunesse Nouvelle Team</p>
    HTML;

    return sendEmail($email, $subject, $htmlBody);
}

/**
 * Send volunteer application confirmation
 */
function sendVolunteerConfirmation($email, $name) {
    $subject = 'Volunteer Application Received';
    $htmlBody = <<<HTML
    <h2>Thank you for your interest, $name!</h2>
    <p>We have received your volunteer application. Our team will review it and contact you shortly.</p>
    <p>Best regards,<br>Vision Jeunesse Nouvelle Team</p>
    HTML;

    return sendEmail($email, $subject, $htmlBody);
}

/**
 * Send career application confirmation
 */
function sendCareerApplicationConfirmation($email, $name, $jobTitle) {
    $subject = 'Job Application Received';
    $htmlBody = <<<HTML
    <h2>Thank you for applying, $name!</h2>
    <p>We have received your application for the position of <strong>$jobTitle</strong>.</p>
    <p>Our team will review your application and contact you if we wish to proceed.</p>
    <p>Best regards,<br>Vision Jeunesse Nouvelle Team</p>
    HTML;

    return sendEmail($email, $subject, $htmlBody);
}

/**
 * Send donation receipt
 */
function sendDonationReceipt($email, $name, $amount, $currency = 'USD', $transactionId = null) {
    $subject = 'Donation Receipt';
    $htmlBody = <<<HTML
    <h2>Thank you for your generous donation, $name!</h2>
    <p>We have received your donation of <strong>$amount $currency</strong>.</p>
    HTML;

    if ($transactionId) {
        $htmlBody .= "<p>Transaction ID: $transactionId</p>";
    }

    $htmlBody .= <<<HTML
    <p>Your contribution will make a direct impact on our mission to empower youth.</p>
    <p>Best regards,<br>Vision Jeunesse Nouvelle Team</p>
    HTML;

    return sendEmail($email, $subject, $htmlBody);
}

/**
 * Send password reset email
 */
function sendPasswordResetEmail($email, $name, $resetLink) {
    $subject = 'Password Reset Request';
    $htmlBody = <<<HTML
    <h2>Password Reset Request</h2>
    <p>Hi $name,</p>
    <p>We received a request to reset your password. Click the link below to proceed:</p>
    <p><a href="$resetLink" style="background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">Reset Password</a></p>
    <p>This link will expire in 1 hour.</p>
    <p>If you did not request this reset, please ignore this email.</p>
    <p>Best regards,<br>Vision Jeunesse Nouvelle Team</p>
    HTML;

    return sendEmail($email, $subject, $htmlBody);
}

/**
 * Send admin notification
 */
function sendAdminNotification($subject, $message, $adminEmail = null) {
    $adminEmail = $adminEmail ?: getenv('ADMIN_EMAIL');
    $htmlBody = <<<HTML
    <h2>$subject</h2>
    <p>$message</p>
    HTML;

    return sendEmail($adminEmail, $subject, $htmlBody);
}

/**
 * Send newsletter email
 */
function sendNewsletterEmail($to, $subject, $content) {
    $htmlBody = <<<HTML
    <div style="max-width: 600px; margin: 0 auto;">
    $content
    <hr>
    <p style="font-size: 12px; color: #666;">
    Vision Jeunesse Nouvelle Newsletter
    </p>
    </div>
    HTML;

    return sendEmail($to, $subject, $htmlBody);
}

/**
 * Test SMTP configuration
 * Sends a test email to verify configuration is working
 */
function testSmtpConfiguration($testEmail = null) {
    $testEmail = $testEmail ?: getenv('ADMIN_EMAIL');

    $subject = 'SMTP Configuration Test';
    $htmlBody = <<<HTML
    <p>This is a test email to verify SMTP configuration is working correctly.</p>
    <p>If you received this, your email setup is properly configured!</p>
    HTML;

    return sendEmail($testEmail, $subject, $htmlBody);
}
