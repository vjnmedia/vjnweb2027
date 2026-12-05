<?php
/**
 * Contact Page — Vision Jeunesse Nouvelle
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');
$pageHasContact = true;

$pageTitle = $isFr
    ? 'Nous Contacter - Vision Jeunesse Nouvelle'
    : 'Contact Us - Vision Jeunesse Nouvelle';
$pageDescription = $isFr
    ? 'Contactez Vision Jeunesse Nouvelle pour toute question, partenariat ou suggestion. Nous aimerions avoir de vos nouvelles.'
    : 'Get in touch with Vision Jeunesse Nouvelle for any question, partnership or feedback. We would love to hear from you.';

// A validation failure on submit stashes the submitted values here so the
// visitor never has to retype a message that just failed one field.
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);

// Contact details are the single source of truth in Admin → Settings →
// Contact, not duplicated here (this page and donate.php used to each
// hardcode their own copy, with two different emails — fixed).
// Phones and office hours use the same settings as the site footer, so the two
// can never disagree. Reception is the main line (call + WhatsApp buttons); it
// falls back to the legacy main number only if the reception field is cleared.
$phoneDisplay = trim((string)getSetting('contact_phone_reception', '+250 783 932 360'));
if ($phoneDisplay === '') {
    $phoneDisplay = trim((string)getSetting('contact_phone', '+250 784 847 218'));
}
$phoneTel     = preg_replace('/[^0-9+]/', '', $phoneDisplay);
$phoneWa      = ltrim($phoneTel, '+'); // wa.me wants digits only, no leading +
$secretariatDisplay = trim((string)getSetting('contact_phone_secretariat', '+250 780 587 072'));
$secretariatTel     = preg_replace('/[^0-9+]/', '', $secretariatDisplay);
$officeHours  = trim((string)($isFr
    ? getSetting('contact_hours_fr', 'Du lundi au vendredi, de 08h00 à 17h00')
    : getSetting('contact_hours', 'Monday to Friday, 08h00 – 17h00')));
$emailAddr    = getSetting('contact_email_general', 'info@visionjeunessenouvelle.org.rw');
$contactAddress = getSetting('contact_address', 'Western Province, Rubavu District, Gisenyi Sector, Nengo Cell, Gikarani Village, opposite Gisenyi Public Beach');
$addressCity  = getSetting('contact_city', 'Gisenyi');
$addressDistrict = getSetting('contact_district', 'Rubavu District');
$addressRegion    = getSetting('contact_province', 'Western Province') . ', ' . getSetting('contact_country', 'Rwanda');

$mapLat = (float)getSetting('contact_latitude', -1.7000);
$mapLng = (float)getSetting('contact_longitude', 29.2500);
$mapEmbedUrl = "https://www.google.com/maps?q={$mapLat},{$mapLng}&z=14&output=embed";
$mapDirectionsUrl = "https://www.google.com/maps/dir/?api=1&destination={$mapLat},{$mapLng}";

$socialLinks = [
    'facebook'  => getSetting('social_facebook', ''),
    'twitter'   => getSetting('social_twitter', ''),
    'instagram' => getSetting('social_instagram', ''),
    'linkedin'  => getSetting('social_linkedin', ''),
];

$contactHero = page_section('contact', 'hero');
$mapHeading  = page_section('contact', 'map_heading');

$subjects = [
    'general'     => $isFr ? 'Demande Générale' : 'General Inquiry',
    'partnership' => $isFr ? 'Partenariat' : 'Partnership',
    'feedback'    => $isFr ? 'Rétroaction' : 'Feedback',
    'volunteer'   => $isFr ? 'Bénévolat' : 'Volunteering',
    'other'       => $isFr ? 'Autre' : 'Other',
];

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('contact', $pageTitle, $pageDescription);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<div class="contact-page">

<!-- Intro band -->
<?php if (!page_section_hidden('contact', 'hero')): ?>
<section class="contact-hero py-5">
    <div class="contact-hero__pattern"></div>
    <div class="container position-relative py-lg-4" style="z-index: 2;">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-light mb-0">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i><?php echo $isFr ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item active text-white fw-semibold" aria-current="page"><?php echo $isFr ? 'Contact' : 'Contact'; ?></li>
            </ol>
        </nav>

        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold shadow-sm mb-3">
                    <i class="bi bi-chat-dots-fill me-1"></i>
                    <?php echo $isFr
                        ? e($contactHero['eyebrow_fr'] ?? $contactHero['eyebrow'] ?? 'Parlons-en')
                        : e($contactHero['eyebrow'] ?? "Let's Talk"); ?>
                </span>
                <h1 class="display-5 fw-bold mb-2 text-white">
                    <?php echo $isFr
                        ? e($contactHero['heading_fr'] ?? $contactHero['heading'] ?? 'Nous Contacter')
                        : e($contactHero['heading'] ?? 'Contact Us'); ?>
                </h1>
                <p class="lead text-white-50 mb-0 fs-6">
                    <?php echo $isFr
                        ? e($contactHero['description_fr'] ?? $contactHero['description'] ?? 'Une question, une idée de partenariat, ou simplement envie de nous encourager — nous aimerions avoir de vos nouvelles.')
                        : e($contactHero['description'] ?? "A question, a partnership idea, or just a word of encouragement — we'd love to hear from you."); ?>
                </p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Info + Form -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">

            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="ct-quick-actions mb-4">
                    <a href="https://wa.me/<?php echo $phoneWa; ?>" target="_blank" rel="noopener" class="ct-quick-btn ct-quick-btn--whatsapp">
                        <i class="bi bi-whatsapp"></i> <?php echo $isFr ? 'WhatsApp' : 'Chat on WhatsApp'; ?>
                    </a>
                    <a href="tel:<?php echo $phoneTel; ?>" class="ct-quick-btn ct-quick-btn--call">
                        <i class="bi bi-telephone-fill"></i> <?php echo $isFr ? 'Appeler' : 'Call Us'; ?>
                    </a>
                </div>

                <div class="ct-info-card mb-4">
                    <a href="tel:<?php echo $phoneTel; ?>" class="ct-info-item">
                        <span class="ct-info-icon"><i class="bi bi-telephone-fill"></i></span>
                        <span>
                            <span class="ct-info-label"><?php echo $isFr ? 'Réception' : 'Reception'; ?></span>
                            <span class="ct-info-value"><?php echo e($phoneDisplay); ?></span>
                        </span>
                    </a>
                    <?php if ($secretariatDisplay !== ''): ?>
                    <a href="tel:<?php echo $secretariatTel; ?>" class="ct-info-item">
                        <span class="ct-info-icon"><i class="bi bi-telephone-fill"></i></span>
                        <span>
                            <span class="ct-info-label"><?php echo $isFr ? 'Secrétariat central' : 'Central Secretariat'; ?></span>
                            <span class="ct-info-value"><?php echo e($secretariatDisplay); ?></span>
                        </span>
                    </a>
                    <?php endif; ?>
                    <a href="mailto:<?php echo $emailAddr; ?>" class="ct-info-item">
                        <span class="ct-info-icon ct-info-icon--teal"><i class="bi bi-envelope-fill"></i></span>
                        <span>
                            <span class="ct-info-label">Email</span>
                            <span class="ct-info-value"><?php echo e($emailAddr); ?></span>
                        </span>
                    </a>
                    <a href="<?php echo attr($mapDirectionsUrl); ?>" target="_blank" rel="noopener" class="ct-info-item">
                        <span class="ct-info-icon ct-info-icon--amber"><i class="bi bi-geo-alt-fill"></i></span>
                        <span>
                            <span class="ct-info-label"><?php echo $isFr ? 'Adresse' : 'Address'; ?></span>
                            <span class="ct-info-value">
                                <?php echo e($contactAddress); ?>
                            </span>
                        </span>
                    </a>
                    <?php if ($officeHours !== ''): ?>
                    <div class="ct-info-item">
                        <span class="ct-info-icon ct-info-icon--green"><i class="bi bi-clock-fill"></i></span>
                        <span>
                            <span class="ct-info-label"><?php echo $isFr ? 'Horaires d\'ouverture' : 'Office Hours'; ?></span>
                            <span class="ct-info-value"><?php echo e($officeHours); ?></span>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>

                <div>
                    <h2 class="h6 fw-bold text-dark mb-3"><?php echo $isFr ? 'Suivez-nous' : 'Follow Us'; ?></h2>
                    <div class="ct-social">
                        <?php if ($socialLinks['facebook']): ?><a href="<?php echo attr($socialLinks['facebook']); ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a><?php endif; ?>
                        <?php if ($socialLinks['twitter']): ?><a href="<?php echo attr($socialLinks['twitter']); ?>" target="_blank" rel="noopener" aria-label="X (Twitter)"><i class="bi bi-twitter-x"></i></a><?php endif; ?>
                        <?php if ($socialLinks['instagram']): ?><a href="<?php echo attr($socialLinks['instagram']); ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a><?php endif; ?>
                        <?php if ($socialLinks['linkedin']): ?><a href="<?php echo attr($socialLinks['linkedin']); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="ct-form-card p-4 p-md-5">
                    <h2 class="h4 fw-bold mb-1"><?php echo $isFr ? 'Envoyez-nous un Message' : 'Send Us a Message'; ?></h2>
                    <p class="text-muted small mb-4"><?php echo $isFr ? 'Les champs marqués * sont obligatoires.' : 'Fields marked * are required.'; ?></p>

                    <form method="POST" action="<?php echo url('api/contact'); ?>" data-validate="true" class="ct-form" novalidate>
                        <?php echo csrfField(); ?>

                        <!-- Honeypot: real visitors never see or fill this -->
                        <div class="ct-hp" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3 mb-1">
                            <div class="col-md-6">
                                <label for="name" class="form-label"><?php echo $isFr ? 'Nom Complet' : 'Full Name'; ?> *</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="<?php echo attr($old['name'] ?? ''); ?>"
                                    placeholder="<?php echo $isFr ? 'Votre nom' : 'Your name'; ?>"
                                    required minlength="2" maxlength="100">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label"><?php echo $isFr ? 'Adresse Email' : 'Email Address'; ?> *</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="<?php echo attr($old['email'] ?? ''); ?>"
                                    placeholder="you@example.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label"><?php echo $isFr ? 'Téléphone' : 'Phone Number'; ?> <span class="text-muted fw-normal">(<?php echo $isFr ? 'facultatif' : 'optional'; ?>)</span></label>
                            <input type="tel" class="form-control" id="phone" name="phone"
                                value="<?php echo attr($old['phone'] ?? ''); ?>"
                                placeholder="+250 7XX XXX XXX" style="max-width: 280px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" id="subjectLabel"><?php echo $isFr ? 'Sujet' : 'Subject'; ?> *</label>
                            <div class="ct-subject">
                                <select class="form-select" id="subject" name="subject" required aria-labelledby="subjectLabel">
                                    <option value="" <?php echo empty($old['subject']) ? 'selected' : ''; ?> disabled>
                                        <?php echo $isFr ? 'Sélectionnez un sujet' : 'Select a subject'; ?>
                                    </option>
                                    <?php foreach ($subjects as $val => $label): ?>
                                        <option value="<?php echo e($val); ?>" <?php echo (($old['subject'] ?? '') === $val) ? 'selected' : ''; ?>><?php echo e($label); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="ct-subject__chips" aria-hidden="true">
                                    <?php foreach ($subjects as $val => $label): ?>
                                        <span class="ct-subject__chip <?php echo (($old['subject'] ?? '') === $val) ? 'is-selected' : ''; ?>" data-chip-value="<?php echo e($val); ?>"><?php echo e($label); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="message" class="form-label"><?php echo $isFr ? 'Message' : 'Message'; ?> *</label>
                            <textarea class="form-control" id="message" name="message" rows="6"
                                placeholder="<?php echo $isFr ? 'Votre message...' : 'Your message...'; ?>"
                                required minlength="10" maxlength="1000"><?php echo e($old['message'] ?? ''); ?></textarea>
                            <small class="text-muted"><?php echo $isFr ? 'Entre 10 et 1000 caractères.' : 'Between 10 and 1000 characters.'; ?></small>
                        </div>

                        <button type="submit" class="ct-submit-btn">
                            <i class="bi bi-send-fill"></i> <?php echo $isFr ? 'Envoyer le Message' : 'Send Message'; ?>
                        </button>

                        <p class="text-muted text-center mt-3 small mb-0">
                            <i class="bi bi-shield-check me-1"></i>
                            <?php echo $isFr
                                ? 'Nous vous répondrons dès que possible. Vos informations restent confidentielles.'
                                : "We'll get back to you as soon as possible. Your information stays confidential."; ?>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map -->
<section class="py-5">
    <div class="container">
        <?php if (!page_section_hidden('contact', 'map_heading')): ?>
        <div class="text-center mb-4">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                <i class="bi bi-pin-map-fill me-1"></i>
                <?php echo $isFr
                    ? e($mapHeading['eyebrow_fr'] ?? $mapHeading['eyebrow'] ?? 'Nous Trouver')
                    : e($mapHeading['eyebrow'] ?? 'Find Us'); ?>
            </span>
            <h2 class="fw-bold mb-0">
                <?php echo $isFr
                    ? e($mapHeading['heading_fr'] ?? $mapHeading['heading'] ?? 'Notre Localisation')
                    : e($mapHeading['heading'] ?? 'Our Location'); ?>
            </h2>
        </div>
        <?php endif; ?>

        <div class="ct-map-card">
            <div class="ct-map-frame">
                <iframe
                    src="<?php echo attr($mapEmbedUrl); ?>"
                    title="<?php echo attr($isFr ? 'Carte : Gisenyi, District de Rubavu, Rwanda' : 'Map: Gisenyi, Rubavu District, Rwanda'); ?>"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
            </div>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-4">
                <div>
                    <div class="fw-bold text-dark"><i class="bi bi-building me-2 text-primary"></i>Vision Jeunesse Nouvelle</div>
                    <div class="text-muted small"><?php echo e($addressCity . ', ' . $addressDistrict . ', ' . $addressRegion); ?></div>
                </div>
                <a href="<?php echo attr($mapDirectionsUrl); ?>" target="_blank" rel="noopener" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                    <i class="bi bi-compass me-1"></i> <?php echo $isFr ? 'Itinéraire' : 'Get Directions'; ?>
                </a>
            </div>
        </div>
    </div>
</section>

</div><!-- /.contact-page -->

<script>
// Progressive enhancement: the visual chips mirror the real <select> so the
// form works identically (native dropdown) if this never runs.
(function () {
    var select = document.getElementById('subject');
    var chips = document.querySelectorAll('.ct-subject__chip');
    if (!select || !chips.length) return;

    function sync() {
        chips.forEach(function (chip) {
            chip.classList.toggle('is-selected', chip.getAttribute('data-chip-value') === select.value);
        });
    }
    select.addEventListener('change', sync);
})();
</script>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
