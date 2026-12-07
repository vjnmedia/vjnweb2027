<?php
/**
 * Page Footer Template
 *
 * Reusable footer section for all pages.
 * Include this at the bottom of every page before closing html.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

// Get current year for copyright
$currentYear = date('Y');
$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

// Programs are listed straight from the CMS so the footer cannot drift out of
// sync with the programs page. Never let a query failure take down the footer.
$footerPrograms = [];
try {
    if (class_exists('ProgramRepository')) {
        $footerPrograms = array_slice(ProgramRepository::getAllPublished(), 0, 6);
    }
} catch (Throwable $e) {
    error_log('Footer programs lookup failed: ' . $e->getMessage());
}

// Fetch active social links dynamically from database
$socialLinks = [];
try {
    $rows = Database::fetchAll("SELECT * FROM social_links WHERE is_active = 1 ORDER BY display_order ASC");
    foreach ($rows as $r) {
        $socialLinks[] = [
            'url' => $r['url'],
            'icon' => $r['icon'] ?: 'bi-link-45deg',
            'label' => $r['platform']
        ];
    }
} catch (Throwable $e) {
    // Fallback if table query fails
    $socialLinks = [
        ['url' => 'https://facebook.com/visionjeunesse',          'icon' => 'bi-facebook',  'label' => 'Facebook'],
        ['url' => 'https://x.com/visionjeunesse2',                'icon' => 'bi-twitter-x', 'label' => 'X (Twitter)'],
        ['url' => 'https://instagram.com/visionjeunesse2',         'icon' => 'bi-instagram', 'label' => 'Instagram'],
        ['url' => 'https://linkedin.com/company/visionjeunesse',  'icon' => 'bi-linkedin',  'label' => 'LinkedIn'],
    ];
}

$footerLogo = media_url(getSetting('footer_logo', 'assets/images/logo-white.png'));
$footerTagline = $isFr 
    ? getSetting('footer_tagline_fr', 'Autonomiser les jeunes rwandais par le sport, l’éducation, la paix, l’entrepreneuriat et la santé.') 
    : getSetting('footer_tagline', 'Empowering young Rwandans through sport, education, peace building, enterprise and health.');
$sinceText = $isFr 
    ? getSetting('footer_since_text_fr', 'Au service de la jeunesse depuis 2002') 
    : getSetting('footer_since_text', 'Serving Rwandan youth since 2002');

// Legacy main number: still used by the Contact page, and as the structured-data
// fallback below if the footer numbers are cleared in Admin → Settings → Contact.
$phone = getSetting('contact_phone', '+250 784 847 218');

// Footer phone lines + office hours (Admin → Settings → Contact). Clearing a
// field in the admin hides that line.
$phoneReception   = trim((string)getSetting('contact_phone_reception', '+250 783 932 360'));
$phoneSecretariat = trim((string)getSetting('contact_phone_secretariat', '+250 780 587 072'));
$officeHours      = trim((string)($isFr
    ? getSetting('contact_hours_fr', 'Du lundi au vendredi, de 08h00 à 17h00')
    : getSetting('contact_hours', 'Monday to Friday, 08h00 – 17h00')));
$telHref = function ($number) {
    return 'tel:' . preg_replace('/[^0-9+]/', '', (string)$number);
};
$email =getSetting('contact_email', 'info@visionjeunessenouvelle.org.rw');
$address = getSetting('contact_address', 'Western Province, Rubavu District, Gisenyi Sector, Nengo Cell, Gikarani Village, opposite Gisenyi Public Beach');

$copyrightTemplate = $isFr
    ? getSetting('footer_copyright_template_fr', '© {year} Vision Jeunesse Nouvelle. Tous droits réservés.')
    : getSetting('footer_copyright_template', '© {year} Vision Jeunesse Nouvelle. All rights reserved.');
$copyright = str_replace('{year}', (string)$currentYear, $copyrightTemplate);

$quickLinks = [
    ['url' => url('about'),        'label' => $isFr ? 'À propos'     : 'About Us'],
    ['url' => url('programs'),     'label' => $isFr ? 'Programmes'   : 'Programs'],
    ['url' => url('publications'), 'label' => $isFr ? 'Publications' : 'Publications'],
    ['url' => url('events'),       'label' => $isFr ? 'Événements'   : 'Events'],
    ['url' => url('news'),         'label' => $isFr ? 'Actualités'   : 'News'],
    ['url' => url('staff'),        'label' => $isFr ? 'Notre équipe' : 'Our Team'],
];

$involvementLinks = [
    ['url' => url('donate'),    'label' => $isFr ? 'Faire un don'      : 'Donate',        'icon' => 'bi-heart-fill'],
    ['url' => url('volunteer'), 'label' => $isFr ? 'Devenir bénévole'  : 'Volunteer',     'icon' => 'bi-person-raised-hand'],
    ['url' => url('partners'),  'label' => $isFr ? 'Nos partenaires'   : 'Our Partners',  'icon' => 'bi-buildings-fill'],
    ['url' => url('contact'),   'label' => $isFr ? 'Nous contacter'    : 'Contact Us',    'icon' => 'bi-envelope'],
];
?>

<!-- Footer -->
<footer class="site-footer" role="contentinfo">
    <div class="site-footer__pattern" aria-hidden="true"></div>

    <div class="container site-footer__inner">

        <div class="row g-4 g-lg-5 site-footer__main">

            <!-- Brand -->
            <div class="col-lg-4 col-md-6">
                <a href="<?php echo url(''); ?>" class="site-footer__brand">
                    <img src="<?php echo attr($footerLogo); ?>"
                         alt="<?php echo attr(SITE_NAME); ?>" width="56" height="56" loading="lazy">
                    <span>
                        <strong>Vision Jeunesse</strong>
                        <em>Nouvelle</em>
                    </span>
                </a>

                <p class="site-footer__tagline">
                    <?php echo e($footerTagline); ?>
                </p>

                <p class="site-footer__since">
                    <i class="bi bi-award-fill" aria-hidden="true"></i>
                    <?php echo e($sinceText); ?>
                </p>

                <ul class="site-footer__social" aria-label="<?php echo attr($isFr ? 'Réseaux sociaux' : 'Social media'); ?>">
                    <?php foreach ($socialLinks as $s): ?>
                        <li>
                            <a href="<?php echo attr($s['url']); ?>"
                                target="_blank" rel="noopener noreferrer"
                                aria-label="<?php echo attr(SITE_NAME . ' — ' . $s['label']); ?>">
                                <i class="bi <?php echo attr($s['icon']); ?>" aria-hidden="true"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Explore -->
            <nav class="col-lg-2 col-md-6 col-6" aria-label="<?php echo attr($isFr ? 'Liens rapides' : 'Quick links'); ?>">
                <h2 class="site-footer__heading"><?php echo $isFr ? 'Explorer' : 'Explore'; ?></h2>
                <ul class="site-footer__links">
                    <?php foreach ($quickLinks as $l): ?>
                        <li><a href="<?php echo attr($l['url']); ?>"><?php echo e($l['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <!-- Programs (from the CMS) -->
            <nav class="col-lg-3 col-md-6 col-6" aria-label="<?php echo attr($isFr ? 'Nos programmes' : 'Our programs'); ?>">
                <h2 class="site-footer__heading"><?php echo $isFr ? 'Nos Programmes' : 'Our Programs'; ?></h2>
                <ul class="site-footer__links">
                    <?php if (!empty($footerPrograms)): ?>
                        <?php foreach ($footerPrograms as $p): ?>
                            <li>
                                <a href="<?php echo attr(url('programs/' . $p['slug'])); ?>">
                                    <?php echo e($p['title']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li>
                            <a href="<?php echo url('programs'); ?>">
                                <?php echo $isFr ? 'Voir tous les programmes' : 'View all programs'; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <!-- Contact & get involved -->
            <div class="col-lg-3 col-md-6">
                <h2 class="site-footer__heading"><?php echo $isFr ? 'Nous Contacter' : 'Get In Touch'; ?></h2>

                <address class="site-footer__contact">
                    <?php if ($phoneReception !== ''): ?>
                    <a href="<?php echo attr($telHref($phoneReception)); ?>">
                        <span class="site-footer__chip"><i class="bi bi-telephone-fill" aria-hidden="true"></i></span>
                        <span>
                            <small class="site-footer__contact-label d-block"><?php echo $isFr ? 'Réception' : 'Reception'; ?></small>
                            <?php echo e($phoneReception); ?>
                        </span>
                    </a>
                    <?php endif; ?>
                    <?php if ($phoneSecretariat !== ''): ?>
                    <a href="<?php echo attr($telHref($phoneSecretariat)); ?>">
                        <span class="site-footer__chip"><i class="bi bi-telephone-fill" aria-hidden="true"></i></span>
                        <span>
                            <small class="site-footer__contact-label d-block"><?php echo $isFr ? 'Secrétariat central' : 'Central Secretariat'; ?></small>
                            <?php echo e($phoneSecretariat); ?>
                        </span>
                    </a>
                    <?php endif; ?>
                    <?php if ($officeHours !== ''): ?>
                    <span class="site-footer__contact-static">
                        <span class="site-footer__chip"><i class="bi bi-clock-fill" aria-hidden="true"></i></span>
                        <span>
                            <small class="site-footer__contact-label d-block"><?php echo $isFr ? 'Horaires d\'ouverture' : 'Office Hours'; ?></small>
                            <?php echo e($officeHours); ?>
                        </span>
                    </span>
                    <?php endif; ?>
                    <a href="mailto:<?php echo attr($email); ?>">
                        <span class="site-footer__chip"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
                        <span><?php echo e($email); ?></span>
                    </a>
                    <span class="site-footer__contact-static">
                        <span class="site-footer__chip"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></span>
                        <span><?php echo nl2br(e($address)); ?></span>
                    </span>
                </address>

                <ul class="site-footer__involve">
                    <?php foreach ($involvementLinks as $i): ?>
                        <li>
                            <a href="<?php echo attr($i['url']); ?>">
                                <i class="bi <?php echo attr($i['icon']); ?>" aria-hidden="true"></i>
                                <?php echo e($i['label']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="site-footer__rule" aria-hidden="true"></div>

        <!-- Bottom bar -->
        <div class="site-footer__bottom">
            <p class="site-footer__copy">
                <?php echo e($copyright); ?>
            </p>

            <nav class="site-footer__legal" aria-label="<?php echo attr($isFr ? 'Mentions légales' : 'Legal'); ?>">
                <a href="<?php echo url('privacy'); ?>"><?php echo $isFr ? 'Confidentialité' : 'Privacy'; ?></a>
                <span aria-hidden="true">·</span>
                <a href="<?php echo url('terms'); ?>"><?php echo $isFr ? 'Conditions' : 'Terms'; ?></a>
                <span aria-hidden="true">·</span>
                <a href="<?php echo url('contact'); ?>"><?php echo $isFr ? 'Contact' : 'Contact'; ?></a>
            </nav>

            <a href="#top" class="site-footer__top" aria-label="<?php echo attr($isFr ? 'Retour en haut' : 'Back to top'); ?>">
                <i class="bi bi-arrow-up" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</footer>

<!-- Schema.org NGO Structured Data -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NGO",
  "name": <?php echo json_encode(SITE_NAME, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
  "alternateName": "VJN",
  "url": <?php echo json_encode(rtrim(SITE_URL, '/') . '/', JSON_UNESCAPED_SLASHES); ?>,
  "logo": <?php echo json_encode(media_url(getSetting('organization_logo', 'assets/images/logo.png')), JSON_UNESCAPED_SLASHES); ?>,
  "image": <?php echo json_encode(media_url(getSetting('default_og_image', 'assets/images/og-image.png')), JSON_UNESCAPED_SLASHES); ?>,
  "email": <?php echo json_encode($email, JSON_UNESCAPED_SLASHES); ?>,
  "telephone": <?php echo json_encode($phoneReception !== '' ? $phoneReception : $phone, JSON_UNESCAPED_SLASHES); ?>,
<?php
$contactPoints = [];
if ($phoneReception !== '') {
    $contactPoints[] = ['@type' => 'ContactPoint', 'telephone' => $phoneReception, 'contactType' => 'reception', 'availableLanguage' => ['English', 'French']];
}
if ($phoneSecretariat !== '') {
    $contactPoints[] = ['@type' => 'ContactPoint', 'telephone' => $phoneSecretariat, 'contactType' => 'central secretariat', 'availableLanguage' => ['English', 'French']];
}
if ($contactPoints): ?>
  "contactPoint": <?php echo json_encode($contactPoints, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
<?php endif; ?>
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Nengo Cell, Gikarani Village, opposite Gisenyi Public Beach",
    "addressLocality": "Gisenyi Sector, Rubavu District",
    "addressRegion": "Western Province",
    "addressCountry": "RW"
  },
  "sameAs": [
    "https://www.facebook.com/visionjeunessenouvelle",
    "https://twitter.com/visionjeunesse2",
    "https://www.instagram.com/visionjeunessenouvelle",
    "https://www.youtube.com/@visionjeunesse",
    "https://www.linkedin.com/company/vision-jeunesse-nouvelle"
  ]
}
</script>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo asset('js/main.js'); ?>"></script>
<?php if (!empty($pageHasHero)): ?>
<script src="<?php echo asset('js/hero-slider.js'); ?>" defer></script>
<?php endif; ?>
<?php if (!empty($pageHasPublications)): ?>
<script src="<?php echo asset('js/publications.js'); ?>" defer></script>
<?php endif; ?>

</body>
</html>
<?php
// Output buffering - flush everything (header.php only starts it when idle)
if (ob_get_level() > 0) {
    ob_end_flush();
}
?>
