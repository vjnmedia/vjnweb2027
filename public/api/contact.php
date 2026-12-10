<?php
/**
 * Contact Form Handler
 * Route: POST /api/contact
 *
 * This is a plain HTML form post (not fetch/AJAX) — the codebase has no
 * established JSON-form convention, so on both success and failure this
 * redirects back to /contact with a one-time flash message, matching the
 * pattern every other public form in this project follows.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

function contactFail($messageEn, $messageFr, array $oldInput = []) {
    global $isFr;
    $_SESSION['flash_error'] = $isFr ? $messageFr : $messageEn;
    if ($oldInput) {
        $_SESSION['old_input'] = $oldInput;
    }
    redirect('contact');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('contact');
}

if (!verifyCsrfToken()) {
    contactFail(
        'Your session expired before the message could be sent. Please try again.',
        'Votre session a expiré avant l\'envoi du message. Veuillez réessayer.'
    );
}

$name    = sanitizeString($_POST['name'] ?? '');
$email   = sanitizeEmail($_POST['email'] ?? '');
$phone   = sanitizeString($_POST['phone'] ?? '');
$subject = $_POST['subject'] ?? '';
$message = trim((string)($_POST['message'] ?? ''));

$oldInput = compact('name', 'email', 'phone', 'subject', 'message');

// Honeypot: a real visitor never fills this hidden field. A bot filling
// every input on the form does. Fail silently as if it succeeded, so the
// bot gets no signal to adapt to.
if (!empty($_POST['website'])) {
    log_message('Contact form honeypot triggered from ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'), 'WARNING');
    $_SESSION['flash_success'] = $isFr
        ? 'Merci ! Votre message a été envoyé.'
        : 'Thank you! Your message has been sent.';
    redirect('contact');
}

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    contactFail('Please enter your full name (2-100 characters).', 'Veuillez indiquer votre nom complet (2 à 100 caractères).', $oldInput);
}
if (!isValidEmail($email)) {
    contactFail('Please enter a valid email address.', 'Veuillez indiquer une adresse email valide.', $oldInput);
}
if ($phone !== '' && !isValidPhone($phone)) {
    contactFail('Please enter a valid phone number, or leave it blank.', 'Veuillez indiquer un numéro de téléphone valide, ou laissez ce champ vide.', $oldInput);
}
if (!in_array($subject, ContactRepository::SUBJECTS, true)) {
    contactFail('Please choose a subject.', 'Veuillez choisir un sujet.', $oldInput);
}
if (mb_strlen($message) < 10 || mb_strlen($message) > 1000) {
    contactFail('Your message should be between 10 and 1000 characters.', 'Votre message doit contenir entre 10 et 1000 caractères.', $oldInput);
}

$ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;

if (ContactRepository::hasRecentSubmission($ipAddress)) {
    contactFail(
        'You just sent a message — please wait a moment before sending another.',
        'Vous venez d\'envoyer un message — veuillez patienter un instant avant d\'en envoyer un autre.',
        $oldInput
    );
}

try {
    $messageId = ContactRepository::create([
        'name'       => $name,
        'email'      => $email,
        'phone'      => $phone ?: null,
        'subject'    => $subject,
        'message'    => $message,
        'ip_address' => $ipAddress,
    ]);
} catch (Exception $e) {
    error_log('Contact form save failed: ' . $e->getMessage());
    contactFail(
        'Something went wrong on our end and your message was not saved. Please try again or email us directly.',
        'Une erreur est survenue et votre message n\'a pas été enregistré. Veuillez réessayer ou nous écrire directement.',
        $oldInput
    );
}

// Best-effort notifications. Email is a convenience layer on top of the
// saved record (visible in Admin -> Messages), never a requirement for the
// submission to count as successful — so a Throwable (not just Exception)
// must not be allowed to turn a saved message into a failed request.
deferUntilResponseSent(function () use ($subject, $name, $email, $phone, $message, $isFr) {
    try {
        sendAdminNotification(
            'New contact message: ' . $subject,
            "From: {$name} ({$email})\n" . (!empty($phone) ? "Phone: {$phone}\n" : '') . "\n{$message}"
        );
    } catch (Throwable $e) {
        error_log('Contact admin notification failed: ' . $e->getMessage());
    }

    try {
        // Admin → Settings → Email → "Public Contact Form Auto-Reply" switch
        if (getSetting('contact_form_auto_reply', 1)) {
            sendContactConfirmation($email, $name, $isFr ? 'fr' : 'en');
        }
    } catch (Throwable $e) {
        error_log('Contact confirmation email failed: ' . $e->getMessage());
    }
});

try {
    logActivity('contact_message', 'contact', "New contact message from {$name} ({$subject})", (int)$messageId);
} catch (Throwable $e) {
    error_log('Contact activity log failed: ' . $e->getMessage());
}

$_SESSION['flash_success'] = $isFr
    ? 'Merci, ' . $name . ' ! Votre message a bien été envoyé. Nous vous répondrons dès que possible.'
    : 'Thank you, ' . $name . '! Your message has been sent. We\'ll get back to you as soon as possible.';

redirect('contact');
