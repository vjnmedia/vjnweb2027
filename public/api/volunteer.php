<?php
/**
 * Volunteer Application Form Handler
 * Route: POST /api/volunteer
 *
 * Supports both standard HTML form POST submissions with session flash redirects
 * and modern asynchronous AJAX fetch requests returning JSON.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

function volunteerFail($messageEn, $messageFr, array $oldInput = [], $statusCode = 422) {
    global $isFr, $isAjax;
    $msg = $isFr ? $messageFr : $messageEn;

    if ($isAjax) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => $msg,
            'errors'  => ['general' => $msg]
        ]);
        exit;
    }

    $_SESSION['flash_error'] = $msg;
    if (!empty($oldInput)) {
        $_SESSION['old_input'] = $oldInput;
    }
    redirect('volunteer#application-form');
}

function volunteerSuccess($messageEn, $messageFr, $applicationId = null) {
    global $isFr, $isAjax;
    $msg = $isFr ? $messageFr : $messageEn;

    if ($isAjax) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => $msg,
            'id'      => $applicationId
        ]);
        exit;
    }

    $_SESSION['flash_success'] = $msg;
    redirect('volunteer?status=success#application-form');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isAjax) {
        http_response_code(405);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        exit;
    }
    redirect('volunteer');
}

// 1. CSRF Verification
if (!verifyCsrfToken()) {
    volunteerFail(
        'Your security session expired. Please refresh the page and try again.',
        'Votre session de sécurité a expiré. Veuillez actualiser la page et réessayer.',
        [],
        403
    );
}

// 2. Honeypot Spam Protection (Bots fill this invisible input)
if (!empty($_POST['website']) || !empty($_POST['vjn_bot_honey'])) {
    log_message('Volunteer form honeypot triggered from ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'), 'WARNING');
    volunteerSuccess(
        'Thank you! Your volunteer application has been submitted successfully.',
        'Merci ! Votre candidature de bénévole a bien été envoyée.'
    );
}

// 3. Extract & Sanitize Form Inputs
$name          = sanitizeString($_POST['name'] ?? '');
$email         = sanitizeEmail($_POST['email'] ?? '');
$phone         = sanitizeString($_POST['phone'] ?? '');
$location      = sanitizeString($_POST['location'] ?? '');
$availability  = sanitizeString($_POST['availability'] ?? '');
$timeCommitment= sanitizeString($_POST['time_commitment'] ?? '');
$languages     = sanitizeString($_POST['languages'] ?? '');
$skills        = sanitizeString($_POST['skills'] ?? '');
$linkedin      = sanitizeString($_POST['linkedin'] ?? '');
$message       = trim((string)($_POST['message'] ?? ''));
$terms         = !empty($_POST['terms']);

// Parse interests (could be array or single selection)
$rawInterests = $_POST['interests'] ?? $_POST['interest'] ?? [];
$interests = [];
if (is_array($rawInterests)) {
    foreach ($rawInterests as $item) {
        $clean = sanitizeString($item);
        if ($clean !== '') {
            $interests[] = $clean;
        }
    }
} elseif (is_string($rawInterests) && trim($rawInterests) !== '') {
    $interests[] = sanitizeString($rawInterests);
}

// Construct old input preservation
$oldInput = compact('name', 'email', 'phone', 'location', 'availability', 'timeCommitment', 'languages', 'skills', 'linkedin', 'message', 'interests');

// 4. Strict Validation
if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
    volunteerFail(
        'Please provide your full name (2 - 120 characters).',
        'Veuillez indiquer votre nom complet (2 à 120 caractères).',
        $oldInput
    );
}

if (!isValidEmail($email)) {
    volunteerFail(
        'Please enter a valid email address.',
        'Veuillez indiquer une adresse email valide.',
        $oldInput
    );
}

if ($phone !== '' && !isValidPhone($phone) && strlen($phone) < 8) {
    volunteerFail(
        'Please enter a valid phone number (e.g. +250 788 123 456).',
        'Veuillez indiquer un numéro de téléphone valide (ex. +250 788 123 456).',
        $oldInput
    );
}

if (empty($interests)) {
    volunteerFail(
        'Please select at least one area of interest.',
        'Veuillez sélectionner au moins un domaine d\'intérêt.',
        $oldInput
    );
}

if (empty($availability)) {
    volunteerFail(
        'Please specify your general availability.',
        'Veuillez spécifier votre disponibilité.',
        $oldInput
    );
}

if (mb_strlen($message) < 15) {
    volunteerFail(
        'Please tell us a bit more about your motivation and experience (minimum 15 characters).',
        'Veuillez nous en dire un peu plus sur vos motivations et expériences (minimum 15 caractères).',
        $oldInput
    );
}

if (!$terms) {
    volunteerFail(
        'Please agree to the volunteer commitment terms and safeguarding policy.',
        'Veuillez accepter les conditions d\'engagement bénévole et la politique de protection.',
        $oldInput
    );
}

// 5. Rate Limiting Check
$ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
if (VolunteerRepository::hasRecentSubmission($ipAddress)) {
    volunteerFail(
        'You recently submitted an application. Please wait a moment before sending another.',
        'Vous avez récemment envoyé une candidature. Veuillez patienter un instant avant d\'en envoyer une nouvelle.',
        $oldInput,
        429
    );
}

// 6. Build Rich Structured Bio / Message
$richBioParts = [];
$richBioParts[] = $message;

$additionalDetails = [];
if (!empty($location)) {
    $additionalDetails[] = "Location / City: " . $location;
}
if (!empty($timeCommitment)) {
    $additionalDetails[] = "Weekly Hours: " . $timeCommitment;
}
if (!empty($languages)) {
    $additionalDetails[] = "Languages: " . $languages;
}
if (!empty($skills)) {
    $additionalDetails[] = "Key Skills & Superpowers: " . $skills;
}
if (!empty($linkedin)) {
    $additionalDetails[] = "LinkedIn / Portfolio / CV: " . $linkedin;
}

if (!empty($additionalDetails)) {
    $richBioParts[] = "\n--- Additional Applicant Information ---\n" . implode("\n", $additionalDetails);
}

$fullBio = implode("\n\n", $richBioParts);

// 7. Save Application to Database
try {
    $applicationId = VolunteerRepository::create([
        'name'         => $name,
        'email'        => $email,
        'phone'        => $phone ?: null,
        'interests'    => $interests,
        'availability' => $availability . (!empty($timeCommitment) ? " ({$timeCommitment})" : ""),
        'bio'          => $fullBio,
        'status'       => 'pending',
    ]);
} catch (Exception $e) {
    error_log('Volunteer application save failed: ' . $e->getMessage());
    volunteerFail(
        'Something went wrong while saving your application. Please try again or contact us directly.',
        'Une erreur est survenue lors de l\'enregistrement de votre candidature. Veuillez réessayer ou nous contacter directement.',
        $oldInput,
        500
    );
}

// 8. Log Admin Audit Activity
try {
    logActivity('volunteer_application', 'volunteer', "New volunteer application from {$name} ({$email})", null);
} catch (Throwable $e) {
    error_log('Volunteer activity log failed: ' . $e->getMessage());
}

// 9. Send Admin Notification Email
try {
    $interestsStr = implode(', ', array_map('ucfirst', $interests));
    $adminSubject = "New Volunteer Application: {$name} [{$interestsStr}]";
    $adminBody = "A new volunteer application has been received on Vision Jeunesse Nouvelle website.\n\n"
        . "Applicant Details:\n"
        . "------------------\n"
        . "Full Name:     {$name}\n"
        . "Email:         {$email}\n"
        . "Phone:         " . ($phone ?: 'Not provided') . "\n"
        . "Location:      " . ($location ?: 'Not specified') . "\n"
        . "Interests:     {$interestsStr}\n"
        . "Availability:  {$availability}" . (!empty($timeCommitment) ? " ({$timeCommitment})" : '') . "\n"
        . (!empty($skills) ? "Skills:        {$skills}\n" : '')
        . (!empty($languages) ? "Languages:     {$languages}\n" : '')
        . (!empty($linkedin) ? "Portfolio/CV:  {$linkedin}\n" : '')
        . "\nMotivation & Message:\n"
        . "---------------------\n"
        . "{$message}\n\n"
        . "Review candidate in Admin Portal: " . url('admin/volunteers');

    sendAdminNotification($adminSubject, $adminBody);
} catch (Throwable $e) {
    error_log('Volunteer admin notification failed: ' . $e->getMessage());
}

// 10. Send Confirmation Email to Applicant
try {
    $candidateSubject = $isFr 
        ? "Votre candidature de bénévolat auprès de Vision Jeunesse Nouvelle"
        : "Thank you for applying to volunteer with Vision Jeunesse Nouvelle";
    
    // Same main number as the site footer (Admin → Settings → Contact)
    $contactPhone = e(receptionPhone());

    $candidateBody = $isFr ? <<<HTML
    <div style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; max-width: 600px; margin: 0 auto; color: #1e293b; line-height: 1.6;">
        <div style="background: linear-gradient(135deg, #0d47a1 0%, #00695c 100%); padding: 30px 24px; text-align: center; border-radius: 12px 12px 0 0;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 700;">Vision Jeunesse Nouvelle</h1>
            <p style="color: #e2e8f0; margin: 6px 0 0 0; font-size: 14px;">Autonomiser la jeunesse pour un avenir radieux</p>
        </div>
        <div style="background: #ffffff; padding: 32px 24px; border: 1px solid #e2e8f0; border-top: none; border-radius: 0 0 12px 12px;">
            <h2 style="color: #0f172a; margin-top: 0; font-size: 20px;">Bonjour {$name},</h2>
            <p>Nous avons bien reçu votre candidature pour rejoindre l'équipe de bénévoles de <strong>Vision Jeunesse Nouvelle</strong>.</p>
            <p>Votre engagement et votre volonté de mettre vos talents au service des jeunes et des communautés vulnérables à Rubavu et au Rwanda nous touchent profondément.</p>
            <div style="background: #f8fafc; border-left: 4px solid #0d47a1; padding: 16px; margin: 24px 0; border-radius: 4px;">
                <p style="margin: 0 0 8px 0; font-weight: 600; color: #0d47a1;">Prochaines étapes :</p>
                <ul style="margin: 0; padding-left: 20px; color: #475569; font-size: 14px;">
                    <li>Notre équipe de coordination examine attentivement votre profil.</li>
                    <li>Un coordinateur vous contactera sous 2 à 4 jours ouvrables pour un échange de bienvenue.</li>
                </ul>
            </div>
            <p style="font-size: 14px; color: #64748b;">Si vous avez la moindre question, n'hésitez pas à nous contacter à <a href="mailto:info@vjn.rw" style="color: #0d47a1;">info@vjn.rw</a> ou par téléphone au {$contactPhone}.</p>
            <p style="margin-top: 24px; font-size: 14px; color: #334155;">Bien chaleureusement,<br><strong>L'équipe de Vision Jeunesse Nouvelle</strong></p>
        </div>
    </div>
HTML
    : <<<HTML
    <div style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; max-width: 600px; margin: 0 auto; color: #1e293b; line-height: 1.6;">
        <div style="background: linear-gradient(135deg, #0d47a1 0%, #00695c 100%); padding: 30px 24px; text-align: center; border-radius: 12px 12px 0 0;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 700;">Vision Jeunesse Nouvelle</h1>
            <p style="color: #e2e8f0; margin: 6px 0 0 0; font-size: 14px;">Empowering Rwandan Youth for a Better Tomorrow</p>
        </div>
        <div style="background: #ffffff; padding: 32px 24px; border: 1px solid #e2e8f0; border-top: none; border-radius: 0 0 12px 12px;">
            <h2 style="color: #0f172a; margin-top: 0; font-size: 20px;">Hello {$name},</h2>
            <p>Thank you for offering your passion, time, and skills to volunteer with <strong>Vision Jeunesse Nouvelle</strong>!</p>
            <p>Your desire to uplift vulnerable youth and build resilient communities across Rubavu and Rwanda is deeply appreciated.</p>
            <div style="background: #f8fafc; border-left: 4px solid #0d47a1; padding: 16px; margin: 24px 0; border-radius: 4px;">
                <p style="margin: 0 0 8px 0; font-weight: 600; color: #0d47a1;">What happens next?</p>
                <ul style="margin: 0; padding-left: 20px; color: #475569; font-size: 14px;">
                    <li>Our program coordination team is reviewing your profile and availability.</li>
                    <li>A team member will reach out via email or phone within 2-4 business days for a brief introductory conversation.</li>
                </ul>
            </div>
            <p style="font-size: 14px; color: #64748b;">If you have any questions in the meantime, feel free to reach out to us at <a href="mailto:info@vjn.rw" style="color: #0d47a1;">info@vjn.rw</a> or call {$contactPhone}.</p>
            <p style="margin-top: 24px; font-size: 14px; color: #334155;">With gratitude,<br><strong>Vision Jeunesse Nouvelle Team</strong></p>
        </div>
    </div>
HTML;

    sendEmail($email, $candidateSubject, $candidateBody);
} catch (Throwable $e) {
    error_log('Volunteer candidate confirmation email failed: ' . $e->getMessage());
}

// 11. Return Success Response
volunteerSuccess(
    "Thank you, {$name}! Your volunteer application has been submitted to our team. We'll be in touch soon!",
    "Merci, {$name} ! Votre candidature de bénévole a bien été transmise à notre équipe. Nous vous contacterons très prochainement !",
    $applicationId
);
