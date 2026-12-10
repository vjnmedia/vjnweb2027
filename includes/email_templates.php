<?php
/**
 * Email templates
 *
 * Every email the site sends is built here on one branded layout, in English or
 * French. These functions only build the message (subject + HTML); sending is
 * done by the wrappers in includes/mailer.php.
 *
 * All visitor-supplied text is escaped with emailEsc() before it reaches a template.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

// ============================================================================
// HELPERS
// ============================================================================

/**
 * HTML-escape text for an email. Unlike e(), bytes that are not valid UTF-8 are
 * replaced rather than blanking the whole string, so a badly encoded form
 * submission can never turn into an empty email.
 */
function emailEsc($text) {
    return htmlspecialchars((string)($text ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Normalise a language code to 'en' or 'fr'. Defaults to the visitor's
 * current site language.
 */
function emailLang($lang = null) {
    $lang = $lang ?: ($_SESSION['language'] ?? 'en');
    return $lang === 'fr' ? 'fr' : 'en';
}

/**
 * The branded wrapper around every email: header, heading, body, footer with
 * the organization's contact details.
 *
 * @param string $lang      'en' or 'fr' (used for the tagline and footer)
 * @param string $heading   Plain-text heading shown at the top of the body
 * @param string $bodyHtml  Trusted HTML for the body (escape inputs first)
 * @param array  $opts      preheader (inbox preview text), reason (footer note)
 */
function emailLayout($lang, $heading, $bodyHtml, array $opts = []) {
    $lang = emailLang($lang);
    $fr = ($lang === 'fr');
    $base = emailSiteUrl();
    $tagline = $fr
        ? 'Autonomiser la jeunesse rwandaise pour un avenir meilleur'
        : 'Empowering Rwandan Youth for a Better Tomorrow';
    $phone = receptionPhone();
    $mail = orgEmail();
    $address = trim((string)getSetting('contact_address', ''));
    $preheader = $opts['preheader'] ?? '';
    $reason = $opts['reason'] ?? '';

    ob_start();
    ?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo emailEsc($heading); ?></title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9;">
<?php if ($preheader !== ''): ?>
<div style="display:none; max-height:0; overflow:hidden; opacity:0; color:#f1f5f9;"><?php echo emailEsc($preheader); ?></div>
<?php endif; ?>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9; padding:24px 12px;">
<tr><td align="center">
  <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%; max-width:600px; font-family:'Segoe UI', Tahoma, Geneva, Verdana, Arial, sans-serif; color:#1e293b; line-height:1.6;">
    <tr>
      <td style="background-color:#0d47a1; background-image:linear-gradient(135deg,#0d47a1 0%,#00695c 100%); padding:28px 24px; text-align:center; border-radius:12px 12px 0 0;">
        <img src="<?php echo emailEsc($base . '/assets/images/logo.png'); ?>" alt="" width="56" height="56" style="display:block; margin:0 auto 10px auto; border:0;">
        <div style="color:#ffffff; font-size:22px; font-weight:700;">Vision Jeunesse Nouvelle</div>
        <div style="color:#dbeafe; font-size:13px; margin-top:4px;"><?php echo emailEsc($tagline); ?></div>
      </td>
    </tr>
    <tr>
      <td style="background-color:#ffffff; padding:30px 26px; border:1px solid #e2e8f0; border-top:0;">
        <h1 style="margin:0 0 16px 0; font-size:20px; line-height:1.3; color:#0f172a;"><?php echo emailEsc($heading); ?></h1>
        <?php echo $bodyHtml; ?>
      </td>
    </tr>
    <tr>
      <td style="background-color:#f8fafc; padding:18px 24px; border:1px solid #e2e8f0; border-top:0; border-radius:0 0 12px 12px; font-size:12px; color:#64748b; text-align:center;">
        <?php if ($reason !== ''): ?><div style="margin-bottom:8px;"><?php echo emailEsc($reason); ?></div><?php endif; ?>
        <div><strong style="color:#334155;">Vision Jeunesse Nouvelle</strong><?php if ($address !== ''): ?> &middot; <?php echo emailEsc($address); ?><?php endif; ?></div>
        <div style="margin-top:4px;">
          <?php echo emailEsc($phone); ?> &middot;
          <a href="mailto:<?php echo emailEsc($mail); ?>" style="color:#0d47a1; text-decoration:none;"><?php echo emailEsc($mail); ?></a> &middot;
          <a href="<?php echo emailEsc($base . '/'); ?>" style="color:#0d47a1; text-decoration:none;"><?php echo emailEsc(preg_replace('~^https?://~', '', $base)); ?></a>
        </div>
      </td>
    </tr>
  </table>
</td></tr>
</table>
</body>
</html>
<?php
    return ob_get_clean();
}

/** A paragraph with the standard email spacing. $html must already be safe. */
function emailP($html) {
    return '<p style="margin:0 0 14px 0; font-size:15px;">' . $html . '</p>';
}

/** Call-to-action button. */
function emailButton($url, $label) {
    return '<p style="margin:22px 0;"><a href="' . emailEsc($url) . '" style="background-color:#0d47a1; color:#ffffff; padding:12px 26px; text-decoration:none; border-radius:6px; font-weight:600; font-size:15px; display:inline-block;">' . emailEsc($label) . '</a></p>';
}

/** Highlighted note box. $html must already be safe. */
function emailNote($html, $accent = '#0d47a1') {
    return '<div style="background-color:#f8fafc; border-left:4px solid ' . $accent . '; padding:14px 16px; margin:18px 0; border-radius:4px; font-size:14px; color:#475569;">' . $html . '</div>';
}

/** Label/value table. Values are plain text and get escaped here. */
function emailDetailsTable(array $rows) {
    $html = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:16px 0; border:1px solid #e2e8f0; border-radius:8px; font-size:14px;">';
    foreach ($rows as $label => $value) {
        if ($value === null || $value === '') {
            continue;
        }
        $html .= '<tr>'
            . '<td style="padding:10px 14px; border-bottom:1px solid #eef2f7; color:#64748b; width:38%; vertical-align:top;">' . emailEsc($label) . '</td>'
            . '<td style="padding:10px 14px; border-bottom:1px solid #eef2f7; color:#0f172a; font-weight:600; vertical-align:top;">' . nl2br(emailEsc($value)) . '</td>'
            . '</tr>';
    }
    return $html . '</table>';
}

/** Plain-text version of an HTML email (the multipart alternative). */
function emailHtmlToText($html) {
    $text = preg_replace('~<(script|style|head)[^>]*>.*?</\1>~is', '', (string)$html);
    // The hidden inbox-preview line is only for the HTML version
    $text = preg_replace('~<div style="display:none[^>]*>.*?</div>~is', '', $text);
    $text = preg_replace_callback('~<a\s[^>]*href="([^"]+)"[^>]*>(.*?)</a>~is', function ($m) {
        $label = trim(strip_tags($m[2]));
        $url = html_entity_decode($m[1]);
        if ($label === '' || $label === $url || stripos($url, 'mailto:') === 0) {
            return $label !== '' ? $label : $url;
        }
        return $label . ' (' . $url . ')';
    }, $text);
    $text = preg_replace('~<li[^>]*>~i', "\n- ", $text);
    $text = preg_replace('~<br\s*/?>|</(p|div|h[1-6]|tr|ul|ol|table)>~i', "\n", $text);
    $text = preg_replace('~</t[dh]>~i', ' ', $text);
    $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace("/[ \t]+/", ' ', $text);
    $text = preg_replace("/ *\n */", "\n", $text);
    return trim(preg_replace("/\n{3,}/", "\n\n", $text));
}

// ----------------------------------------------------------------------------
// Donation wording
// ----------------------------------------------------------------------------

function donationMethodLabel($method, $lang = 'en') {
    $fr = (emailLang($lang) === 'fr');
    $labels = [
        'mtn_momo'      => 'MTN Mobile Money',
        'airtel_money'  => 'Airtel Money',
        'paypal'        => 'PayPal',
        'bank_transfer' => $fr ? 'Virement bancaire' : 'Bank transfer',
    ];
    return $labels[$method] ?? (string)$method;
}

function donationDesignationLabel($key, $lang = 'en') {
    $fr = (emailLang($lang) === 'fr');
    $labels = [
        'general'   => $fr ? 'Là où le besoin est le plus grand (Fonds Général)' : 'Where needed most (General Youth Fund)',
        'education' => $fr ? "Bourses d'Études & Formation VTC" : 'Education & Vocational Scholarships',
        'health'    => $fr ? 'Santé, Nutrition & Soutien Psychosocial' : 'Healthcare, Nutrition & Psychosocial Support',
        'economic'  => $fr ? 'Entrepreneuriat des Jeunes & Jeunes Mères' : 'Youth & Teen Mothers Entrepreneurship',
        'peace'     => $fr ? 'Consolidation de la Paix & Dialogue' : 'Peacebuilding & Community Cohesion',
        'sports'    => $fr ? 'Sports, Karaté & Académie de Football' : 'Sports, Karate Academy & VJN FC',
    ];
    return $labels[$key] ?? (string)$key;
}

function donationTypeLabel($type, $lang = 'en') {
    $fr = (emailLang($lang) === 'fr');
    $labels = [
        'one_time' => $fr ? 'Don unique' : 'One-time gift',
        'monthly'  => $fr ? 'Soutien mensuel' : 'Monthly supporter',
        'annual'   => $fr ? 'Mécène annuel' : 'Annual patron',
    ];
    return $labels[$type] ?? (string)$type;
}

function emailFormatAmount($amount, $currency) {
    $amount = (float)$amount;
    $decimals = ($currency === 'RWF' || floor($amount) == $amount) ? 0 : 2;
    return number_format($amount, $decimals) . ' ' . $currency;
}

// ============================================================================
// TEMPLATES — each returns ['subject' => string, 'html' => string]
// ============================================================================

/** Visitor confirmation after the contact form. */
function emailContactConfirmation($name, $lang = null, $subjectOverride = null) {
    $lang = emailLang($lang);
    $fr = ($lang === 'fr');
    $n = emailEsc($name);

    $subject = $fr
        ? 'Nous avons bien reçu votre message'
        : (trim((string)$subjectOverride) !== '' ? trim($subjectOverride) : 'Thank you for contacting Vision Jeunesse Nouvelle');

    $body = emailP($fr ? "Bonjour {$n}," : "Hello {$n},")
        . emailP($fr
            ? "Merci d'avoir écrit à <strong>Vision Jeunesse Nouvelle</strong>. Nous avons bien reçu votre message et un membre de notre équipe vous répondra dès que possible."
            : "Thank you for writing to <strong>Vision Jeunesse Nouvelle</strong>. We have received your message and a member of our team will get back to you as soon as possible.")
        . emailNote($fr
            ? "Si votre demande est urgente, vous pouvez aussi nous appeler au " . emailEsc(receptionPhone()) . "."
            : "If your request is urgent, you can also call us on " . emailEsc(receptionPhone()) . ".")
        . emailP($fr ? 'Cordialement,<br><strong>L\'équipe de Vision Jeunesse Nouvelle</strong>' : 'Best regards,<br><strong>The Vision Jeunesse Nouvelle Team</strong>');

    return [
        'subject' => $subject,
        'html' => emailLayout($lang, $fr ? 'Merci de nous avoir contactés' : 'Thank you for contacting us', $body, [
            'preheader' => $fr ? 'Nous avons bien reçu votre message.' : 'We have received your message.',
            'reason' => $fr ? 'Vous recevez cet email car vous avez utilisé le formulaire de contact de notre site.' : 'You are receiving this email because you used the contact form on our website.',
        ]),
    ];
}

/** Applicant confirmation after the volunteer form. */
function emailVolunteerConfirmation($name, $lang = null) {
    $lang = emailLang($lang);
    $fr = ($lang === 'fr');
    $n = emailEsc($name);

    $subject = $fr
        ? 'Votre candidature de bénévolat auprès de Vision Jeunesse Nouvelle'
        : 'Thank you for applying to volunteer with Vision Jeunesse Nouvelle';

    if ($fr) {
        $body = emailP("Bonjour {$n},")
            . emailP("Nous avons bien reçu votre candidature pour rejoindre l'équipe de bénévoles de <strong>Vision Jeunesse Nouvelle</strong>.")
            . emailP("Votre engagement et votre volonté de mettre vos talents au service des jeunes et des communautés vulnérables à Rubavu et au Rwanda nous touchent profondément.")
            . emailNote('<strong style="color:#0d47a1;">Prochaines étapes :</strong><ul style="margin:8px 0 0 0; padding-left:20px;"><li>Notre équipe de coordination examine attentivement votre profil.</li><li>Un coordinateur vous contactera sous 2 à 4 jours ouvrables pour un échange de bienvenue.</li></ul>')
            . emailP("Si vous avez la moindre question, écrivez-nous à <a href=\"mailto:" . emailEsc(orgEmail()) . "\" style=\"color:#0d47a1;\">" . emailEsc(orgEmail()) . "</a> ou appelez le " . emailEsc(receptionPhone()) . ".")
            . emailP("Bien chaleureusement,<br><strong>L'équipe de Vision Jeunesse Nouvelle</strong>");
    } else {
        $body = emailP("Hello {$n},")
            . emailP("Thank you for offering your passion, time and skills to volunteer with <strong>Vision Jeunesse Nouvelle</strong>!")
            . emailP("Your desire to uplift vulnerable youth and build resilient communities across Rubavu and Rwanda is deeply appreciated.")
            . emailNote('<strong style="color:#0d47a1;">What happens next?</strong><ul style="margin:8px 0 0 0; padding-left:20px;"><li>Our program coordination team is reviewing your profile and availability.</li><li>A team member will reach out by email or phone within 2-4 business days for a brief introductory conversation.</li></ul>')
            . emailP("If you have any questions in the meantime, write to us at <a href=\"mailto:" . emailEsc(orgEmail()) . "\" style=\"color:#0d47a1;\">" . emailEsc(orgEmail()) . "</a> or call " . emailEsc(receptionPhone()) . ".")
            . emailP("With gratitude,<br><strong>Vision Jeunesse Nouvelle Team</strong>");
    }

    return [
        'subject' => $subject,
        'html' => emailLayout($lang, $fr ? 'Merci pour votre candidature' : 'Thank you for applying', $body, [
            'preheader' => $fr ? 'Nous avons bien reçu votre candidature de bénévolat.' : 'We have received your volunteer application.',
            'reason' => $fr ? 'Vous recevez cet email car vous avez postulé comme bénévole sur notre site.' : 'You are receiving this email because you applied to volunteer on our website.',
        ]),
    ];
}

/** Applicant confirmation after a job application. */
function emailCareerConfirmation($name, $jobTitle, $lang = null) {
    $lang = emailLang($lang);
    $fr = ($lang === 'fr');
    $n = emailEsc($name);
    $job = emailEsc($jobTitle);

    $body = emailP($fr ? "Bonjour {$n}," : "Hello {$n},")
        . emailP($fr
            ? "Nous avons bien reçu votre candidature au poste de <strong>{$job}</strong>."
            : "We have received your application for the position of <strong>{$job}</strong>.")
        . emailP($fr
            ? "Notre équipe examinera votre dossier et vous contactera si nous souhaitons poursuivre le processus."
            : "Our team will review your application and contact you if we wish to proceed.")
        . emailP($fr ? 'Cordialement,<br><strong>L\'équipe de Vision Jeunesse Nouvelle</strong>' : 'Best regards,<br><strong>The Vision Jeunesse Nouvelle Team</strong>');

    return [
        'subject' => $fr ? 'Candidature reçue' : 'Job Application Received',
        'html' => emailLayout($lang, $fr ? 'Merci pour votre candidature' : 'Thank you for applying', $body, [
            'reason' => $fr ? 'Vous recevez cet email car vous avez postulé sur notre site.' : 'You are receiving this email because you applied on our website.',
        ]),
    ];
}

/**
 * Pledge confirmation to the donor, with the steps to complete the payment.
 *
 * @param array $donation      donor_name, amount, currency, type, designation,
 *                             payment_method, transaction_id
 * @param array $instructions  donationPaymentInstructions() result (same language)
 */
function emailDonationPledge(array $donation, array $instructions, $lang = null) {
    $lang = emailLang($lang);
    $fr = ($lang === 'fr');
    $n = emailEsc($donation['donor_name'] ?? '');
    $support = donationSupportContact();

    $subject = ($fr ? 'Votre promesse de don' : 'Your donation pledge') . ' — ' . ($donation['transaction_id'] ?? '');

    $body = emailP($fr ? "Bonjour {$n}," : "Hello {$n},")
        . emailP($fr
            ? "Merci pour votre générosité envers <strong>Vision Jeunesse Nouvelle</strong> ! Votre promesse de don est enregistrée. Elle restera <strong>en attente</strong> jusqu'à la réception de votre paiement."
            : "Thank you for your generosity towards <strong>Vision Jeunesse Nouvelle</strong>! Your donation pledge is recorded. It stays <strong>pending</strong> until we receive your payment.")
        . emailDetailsTable([
            ($fr ? 'Référence' : 'Reference')   => $donation['transaction_id'] ?? '',
            ($fr ? 'Montant' : 'Amount')         => emailFormatAmount($donation['amount'] ?? 0, $donation['currency'] ?? 'USD'),
            ($fr ? 'Mode de paiement' : 'Payment method') => donationMethodLabel($donation['payment_method'] ?? '', $lang),
            ($fr ? 'Fréquence' : 'Frequency')    => donationTypeLabel($donation['type'] ?? 'one_time', $lang),
            ($fr ? 'Affectation' : 'Designation') => donationDesignationLabel($donation['designation'] ?? 'general', $lang),
        ]);

    // How to pay
    if (!empty($instructions['steps'])) {
        $box = '<div style="margin:18px 0; padding:16px; background-color:#fffbeb; border:1px solid #fde68a; border-radius:8px;">';
        $box .= '<div style="font-weight:700; color:#0f172a; margin-bottom:8px;">' . emailEsc($instructions['title'] ?? '') . '</div>';
        if (!empty($instructions['ussd_code'])) {
            $box .= '<div style="text-align:center; margin:10px 0 14px 0;"><span style="display:inline-block; padding:8px 16px; background-color:#ffffff; border:1px dashed #d97706; border-radius:6px; font-family:Consolas, Menlo, monospace; font-size:20px; font-weight:700; color:#0f172a;">' . emailEsc($instructions['ussd_code']) . '</span></div>';
        }
        if (!empty($instructions['details'])) {
            $box .= '<div style="margin:8px 0 14px 0; padding:10px 14px; background-color:#ffffff; border:1px solid #e2e8f0; border-radius:6px; font-weight:600; color:#0f172a;">' . nl2br(emailEsc($instructions['details'])) . '</div>';
        }
        $box .= '<ol style="margin:0; padding-left:20px; font-size:14px; color:#334155;">';
        foreach ($instructions['steps'] as $step) {
            $box .= '<li style="margin-bottom:6px;">' . emailEsc($step) . '</li>';
        }
        $box .= '</ol></div>';
        $body .= $box;
    }

    $body .= emailNote($fr
            ? "Dès que nous aurons confirmé votre paiement, vous recevrez un reçu par email. Pour toute question, appelez le " . emailEsc($support['phone']) . " ou écrivez à <a href=\"mailto:" . emailEsc($support['email']) . "\" style=\"color:#0d47a1;\">" . emailEsc($support['email']) . "</a>."
            : "Once we have confirmed your payment you will receive a receipt by email. For any question, call " . emailEsc($support['phone']) . " or write to <a href=\"mailto:" . emailEsc($support['email']) . "\" style=\"color:#0d47a1;\">" . emailEsc($support['email']) . "</a>.")
        . emailP($fr ? 'Avec toute notre gratitude,<br><strong>L\'équipe de Vision Jeunesse Nouvelle</strong>' : 'With gratitude,<br><strong>The Vision Jeunesse Nouvelle Team</strong>');

    return [
        'subject' => $subject,
        'html' => emailLayout($lang, $fr ? 'Merci pour votre promesse de don' : 'Thank you for your pledge', $body, [
            'preheader' => $fr ? 'Voici comment finaliser votre don.' : 'Here is how to complete your donation.',
            'reason' => $fr ? 'Vous recevez cet email car vous avez effectué une promesse de don sur notre site.' : 'You are receiving this email because you made a donation pledge on our website.',
        ]),
    ];
}

/**
 * Receipt once a donation is confirmed as received. The donor's language is not
 * stored, so the receipt is written in English followed by French.
 */
function emailDonationReceipt(array $donation) {
    $body = '';
    foreach (['en', 'fr'] as $lang) {
        $fr = ($lang === 'fr');
        $n = emailEsc($donation['donor_name'] ?? '');
        $date = !empty($donation['updated_at']) ? date('d/m/Y', strtotime($donation['updated_at'])) : date('d/m/Y');

        if ($lang === 'fr') {
            $body .= '<hr style="border:0; border-top:1px solid #e2e8f0; margin:26px 0;">';
        }
        $body .= emailP($fr ? "Bonjour {$n}," : "Hello {$n},")
            . emailP($fr
                ? "Nous avons bien <strong>reçu votre don</strong>. Merci de soutenir les jeunes du Rwanda avec <strong>Vision Jeunesse Nouvelle</strong> !"
                : "We have <strong>received your donation</strong>. Thank you for supporting the youth of Rwanda with <strong>Vision Jeunesse Nouvelle</strong>!")
            . emailDetailsTable([
                ($fr ? 'Référence du reçu' : 'Receipt reference') => $donation['transaction_id'] ?? '',
                ($fr ? 'Montant reçu' : 'Amount received')        => emailFormatAmount($donation['amount'] ?? 0, $donation['currency'] ?? 'USD'),
                ($fr ? 'Mode de paiement' : 'Payment method')     => donationMethodLabel($donation['payment_method'] ?? '', $lang),
                ($fr ? 'Affectation' : 'Designation')             => donationDesignationLabel($donation['designation'] ?? 'general', $lang),
                'Date'                                             => $date,
            ]);
    }
    $body .= emailP('<strong>Vision Jeunesse Nouvelle Team / L\'équipe de Vision Jeunesse Nouvelle</strong>');

    return [
        'subject' => 'Donation received / Don reçu — ' . ($donation['transaction_id'] ?? ''),
        'html' => emailLayout('en', 'Thank you! / Merci !', $body, [
            'preheader' => 'We have received your donation. / Nous avons bien reçu votre don.',
            'reason' => 'This is your donation receipt. / Ceci est votre reçu de don.',
        ]),
    ];
}

/** Password reset link. */
function emailPasswordReset($name, $resetLink, $lang = null) {
    $lang = emailLang($lang);
    $fr = ($lang === 'fr');
    $n = emailEsc($name);

    $body = emailP($fr ? "Bonjour {$n}," : "Hello {$n},")
        . emailP($fr
            ? "Nous avons reçu une demande de réinitialisation du mot de passe de votre compte. Cliquez sur le bouton ci-dessous pour choisir un nouveau mot de passe :"
            : "We received a request to reset the password for your account. Click the button below to choose a new password:")
        . emailButton($resetLink, $fr ? 'Réinitialiser mon mot de passe' : 'Reset my password')
        . emailNote($fr
            ? "Ce lien est valable <strong>1 heure</strong> et ne peut être utilisé qu'une seule fois. Si vous n'êtes pas à l'origine de cette demande, ignorez simplement cet email : votre mot de passe ne sera pas modifié."
            : "This link is valid for <strong>1 hour</strong> and can be used once. If you did not request this, just ignore this email — your password will not change.", '#d97706')
        . emailP('<span style="font-size:12px; color:#64748b;">' . ($fr ? 'Si le bouton ne fonctionne pas, copiez ce lien dans votre navigateur :' : 'If the button does not work, copy this link into your browser:') . '<br>' . emailEsc($resetLink) . '</span>');

    return [
        'subject' => $fr ? 'Réinitialisation de votre mot de passe' : 'Reset your password',
        'html' => emailLayout($lang, $fr ? 'Réinitialisation du mot de passe' : 'Password reset', $body, [
            'preheader' => $fr ? 'Utilisez ce lien pour choisir un nouveau mot de passe.' : 'Use this link to choose a new password.',
            'reason' => $fr ? 'Email de sécurité concernant votre compte.' : 'Security email about your account.',
        ]),
    ];
}

/** Notice that the password was changed. */
function emailPasswordChanged($name, $lang = null) {
    $lang = emailLang($lang);
    $fr = ($lang === 'fr');
    $n = emailEsc($name);
    $mail = orgEmail();

    $body = emailP($fr ? "Bonjour {$n}," : "Hello {$n},")
        . emailP($fr
            ? "Le mot de passe de votre compte Vision Jeunesse Nouvelle vient d'être modifié."
            : "The password for your Vision Jeunesse Nouvelle account was just changed.")
        . emailNote($fr
            ? "Si vous n'êtes pas à l'origine de ce changement, contactez-nous immédiatement à <a href=\"mailto:" . emailEsc($mail) . "\" style=\"color:#0d47a1;\">" . emailEsc($mail) . "</a>."
            : "If you did not make this change, contact us immediately at <a href=\"mailto:" . emailEsc($mail) . "\" style=\"color:#0d47a1;\">" . emailEsc($mail) . "</a>.", '#dc2626');

    return [
        'subject' => $fr ? 'Votre mot de passe a été modifié' : 'Your password was changed',
        'html' => emailLayout($lang, $fr ? 'Mot de passe modifié' : 'Password changed', $body, [
            'reason' => $fr ? 'Email de sécurité concernant votre compte.' : 'Security email about your account.',
        ]),
    ];
}

/**
 * Alert to the team (new contact message, volunteer application, donation...).
 * $text is plain text: it is escaped, line breaks are kept and links made
 * clickable.
 */
function emailAdminAlert($subject, $text, $actionUrl = null, $actionLabel = 'Open in admin') {
    $safe = emailEsc($text);
    $safe = preg_replace('~(https?://[^\s<]+)~i', '<a href="$1" style="color:#0d47a1;">$1</a>', $safe);
    $body = '<div style="font-size:15px; margin:0 0 14px 0;">' . nl2br($safe) . '</div>';
    if ($actionUrl) {
        $body .= emailButton($actionUrl, $actionLabel);
    }

    return [
        'subject' => $subject,
        'html' => emailLayout('en', $subject, $body, [
            'reason' => 'Automatic notification from the Vision Jeunesse Nouvelle website.',
        ]),
    ];
}

/** Newsletter wrapper. $content is trusted HTML written by staff. */
function emailNewsletter($subject, $content, $lang = null) {
    return [
        'subject' => $subject,
        'html' => emailLayout($lang, $subject, $content, [
            'reason' => 'Vision Jeunesse Nouvelle Newsletter',
        ]),
    ];
}
