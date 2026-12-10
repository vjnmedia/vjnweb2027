<?php
/**
 * Modern Make a Donation Page
 * Interactive database-backed multi-currency donation system
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = $lang === 'fr' ? 'Faire un Don | Soutenez la Jeunesse' : 'Make a Donation | Empower Rwandan Youth';
$pageDescription = $lang === 'fr'
    ? 'Faites un don en ligne sécurisé via MTN MoMo, Airtel Money, PayPal ou virement bancaire pour soutenir Vision Jeunesse Nouvelle.'
    : 'Make a secure online donation via MTN Mobile Money, Airtel Money, PayPal, or Bank Transfer to support Vision Jeunesse Nouvelle youth programs in Rwanda.';

$stats = DonationRepository::getStats();

// Only payment channels that are configured in Admin → Settings are offered
// (see donationChannels()); the first one is pre-selected.
$donationChannels = donationChannels();
$donationMethods = array_keys($donationChannels);
$firstMethod = $donationMethods[0] ?? '';
$mobileMethods = ['mtn_momo', 'airtel_money'];
$hasMobileChannel = (bool)array_intersect($donationMethods, $mobileMethods);
// USD/EUR gifts only make sense on a channel that can take them (not mobile money).
$hasForeignChannel = (bool)array_diff($donationMethods, $mobileMethods);
// MTN MoMo Pay is the primary way to give: it gets its own panel at the top.
$momoCode = $donationChannels['mtn_momo']['code'] ?? '';
$momoDial = $momoCode !== '' ? "*182*8*1*{$momoCode}#" : '';
$momoDialHref = 'tel:' . str_replace('#', '%23', $momoDial);
$isFr = ($lang === 'fr');

// Contact details are the single source of truth in Admin → Settings →
// Contact (this page used to hardcode its own copy with a different email
// than contact.php — fixed).
$donateSupport = donationSupportContact();
$donateSupportPhone = $donateSupport['phone'];
$donateSupportEmail = $donateSupport['email'];
$donateAddress = getSetting('contact_address', 'Western Province, Rubavu District, Gisenyi Sector, Nengo Cell, Gikarani Village, opposite Gisenyi Public Beach');

// Editable copy — Admin → Pages → Donate
$donateHero = page_section('donate', 'hero');
$donateHeroStats = page_section('donate', 'hero_stats');
$donateHeroStatsRows = $donateHeroStats ? PageSectionRepository::getStats($donateHeroStats['_id']) : [];
$donateTiersIntro = page_section('donate', 'tiers_intro');

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('donate', $pageTitle, $pageDescription);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<style>
.donation-chip {
    cursor: pointer;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid #e2e8f0;
    background: #ffffff;
}
.donation-chip:hover {
    border-color: #0d6efd;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
}
.donation-chip.active {
    border-color: #0d6efd;
    background: #eff6ff;
    color: #0d6efd;
    font-weight: 700;
}
.payment-tile {
    cursor: pointer;
    border: 2px solid #e2e8f0;
    transition: all 0.25s ease;
}
.payment-tile:hover {
    border-color: #0d6efd;
    transform: translateY(-2px);
}
.payment-tile.active {
    border-color: #0d6efd;
    background: #f8faff;
}
.payment-tile input[type="radio"] {
    display: none;
}
.currency-btn.active {
    background-color: #0d6efd !important;
    color: #ffffff !important;
    border-color: #0d6efd !important;
}
.frequency-btn.active {
    background-color: #0d6efd !important;
    color: #ffffff !important;
}
/* MoMo Pay: the primary way to give */
.momo-card {
    background: linear-gradient(135deg, #ffcc00 0%, #ffb800 100%);
    color: #14181f;
}
.momo-code {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: clamp(3.75rem, 14vw, 5.5rem);
    line-height: 1;
    letter-spacing: 0.08em;
}
.momo-dial {
    font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
    font-size: 1.15rem;
    background: rgba(255, 255, 255, 0.7);
    overflow-wrap: anywhere;
}
/* The dial string must not break in the middle of the amount */
.momo-dial-big {
    font-size: clamp(0.95rem, 4.3vw, 1.75rem);
    letter-spacing: -0.02em;
    overflow-wrap: anywhere;
}
.give-num {
    width: 2.5rem;
    height: 2.5rem;
    flex: 0 0 2.5rem;
    background: #ffcc00;
    color: #14181f;
    font-weight: 700;
}
.give-num--small {
    width: 1.75rem;
    height: 1.75rem;
    flex-basis: 1.75rem;
    font-size: 0.9rem;
}
.payment-tile--primary { border-color: #f0c000; }
.payment-tile--primary.active { border-color: #e0a800; background: #fff8da; }
#momo-pay, #give-form { scroll-margin-top: 100px; }
</style>

<!-- Hero Section -->
<?php if (!page_section_hidden('donate', 'hero')): ?>
<section class="text-white py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #0d47a1 0%, #1565c0 50%, #00897b 100%);">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
    <div class="container position-relative py-4" style="z-index: 2;">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                    <i class="bi bi-heart-fill text-danger me-1"></i>
                    <?php echo $lang === 'fr'
                        ? e($donateHero['eyebrow_fr'] ?? $donateHero['eyebrow'] ?? 'Chaque Don Compte')
                        : e($donateHero['eyebrow'] ?? 'Every Gift Changes Lives'); ?>
                </span>
                <h1 class="display-4 fw-bold mb-3">
                    <?php echo $lang === 'fr'
                        ? e($donateHero['heading_fr'] ?? $donateHero['heading'] ?? "Investissez dans l'Avenir de la Jeunesse")
                        : e($donateHero['heading'] ?? 'Invest in the Future of Rwandan Youth'); ?>
                </h1>
                <p class="lead text-white-50 mb-4">
                    <?php echo $lang === 'fr'
                        ? e($donateHero['description_fr'] ?? $donateHero['description'] ?? "Votre contribution offre des bourses d'études techniques, des soins médicaux et des kits d'outils professionnels pour aider les jeunes vulnérables à devenir autonomes.")
                        : e($donateHero['description'] ?? 'Your generous contribution provides vocational scholarships, healthcare, and starter toolkits to help vulnerable youth transition from poverty to financial independence.'); ?>
                </p>
                <div class="d-flex flex-wrap gap-4 text-white-50 small">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-shield-check text-warning fs-5 me-2"></i>
                        <span><?php echo $lang === 'fr' ? 'Paiements 100% Sécurisés' : '100% Secure & Encrypted'; ?></span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-receipt text-warning fs-5 me-2"></i>
                        <span><?php echo $lang === 'fr' ? 'Reçu Fiscal Instantané' : 'Instant Tax Receipt'; ?></span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-patch-check text-warning fs-5 me-2"></i>
                        <span><?php echo $lang === 'fr' ? 'Organisation Enregistrée' : 'Verified Non-Profit'; ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <?php
                    $donateStatsToShow = $donateHeroStatsRows ?: [
                        ['number' => '1,250+', 'label' => 'Youth Empowered', 'label_fr' => 'Bénéficiaires Soutenus'],
                        ['number' => '100%', 'label' => 'Direct Impact', 'label_fr' => 'Affectation Directe'],
                    ];
                    $donateStatColors = ['white', 'warning'];
                    foreach ($donateStatsToShow as $dsIdx => $dStat): ?>
                    <div class="col-6">
                        <div class="p-3 bg-white bg-opacity-10 backdrop-blur rounded-4 border border-white border-opacity-25 text-center">
                            <div class="display-6 fw-bold text-<?php echo $donateStatColors[$dsIdx % count($donateStatColors)]; ?> mb-1"><?php echo e($dStat['number']); ?></div>
                            <div class="small text-white-50"><?php echo $lang === 'fr' ? e($dStat['label_fr'] ?: $dStat['label']) : e($dStat['label']); ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if ($momoCode !== ''): ?>
                    <div class="col-12">
                        <a href="#momo-pay" class="p-3 bg-white bg-opacity-10 backdrop-blur rounded-4 border border-warning d-flex align-items-center gap-3 text-decoration-none">
                            <i class="bi bi-phone-vibrate text-warning fs-2"></i>
                            <span>
                                <span class="d-block fw-bold text-white"><?php echo $isFr ? 'Code MoMo Pay :' : 'MoMo Pay code:'; ?> <span class="text-warning fs-4 ms-1"><?php echo e($momoCode); ?></span></span>
                                <span class="d-block small text-white-50"><?php echo $isFr ? 'Voir comment donner en 4 étapes' : 'See how to give in 4 steps'; ?> <i class="bi bi-arrow-down"></i></span>
                            </span>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- MoMo Pay: the primary way to give -->
<?php if ($momoCode !== ''):
    $momoSteps = $isFr ? [
        ['Composez le code', "Sur votre ligne MTN, composez {$momoDial}. Ou composez *182#, choisissez MoMoPay et saisissez {$momoCode}."],
        ['Saisissez le montant', 'Indiquez le montant de votre don en francs rwandais (RWF).'],
        ['Vérifiez le nom', 'Le bénéficiaire affiché doit être Vision Jeunesse Nouvelle.'],
        ['Confirmez avec votre code PIN', 'Saisissez votre code PIN MoMo et conservez le SMS de confirmation.'],
    ] : [
        ['Dial the code', "On your MTN line, dial {$momoDial}. Or dial *182#, choose MoMoPay and enter {$momoCode}."],
        ['Enter your amount', 'Type the amount you want to give, in Rwandan francs (RWF).'],
        ['Check the name', 'The recipient shown should be Vision Jeunesse Nouvelle.'],
        ['Confirm with your PIN', 'Enter your MoMo PIN and keep the confirmation SMS.'],
    ];
?>
<section id="momo-pay" class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="text-center mb-4">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-2"><?php echo $isFr ? 'Recommandé' : 'Recommended'; ?></span>
            <h2 class="fw-bold mb-1"><?php echo $isFr ? 'Donnez avec MTN MoMo Pay' : 'Give with MTN MoMo Pay'; ?></h2>
            <p class="text-muted mb-0"><?php echo $isFr ? 'Le moyen le plus rapide de donner depuis une ligne MTN au Rwanda.' : 'The quickest way to give from an MTN line in Rwanda.'; ?></p>
        </div>
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-5">
                <div class="momo-card rounded-4 shadow-lg p-4 p-md-5 text-center">
                    <div class="text-uppercase fw-bold small mb-2"><?php echo $isFr ? 'Code MoMo Pay' : 'MoMo Pay code'; ?></div>
                    <div class="momo-code mb-2"><?php echo e($momoCode); ?></div>
                    <div class="fw-semibold mb-3">Vision Jeunesse Nouvelle</div>
                    <div class="momo-dial rounded-3 py-2 px-3 mb-3 fw-bold"><?php echo e($momoDial); ?></div>
                    <div class="d-grid gap-2">
                        <a href="<?php echo attr($momoDialHref); ?>" class="btn btn-dark btn-lg rounded-pill fw-bold d-none" data-momo-dial>
                            <i class="bi bi-telephone-fill me-2"></i><?php echo $isFr ? 'Composer maintenant' : 'Dial now'; ?>
                        </a>
                        <button type="button" class="btn btn-outline-dark rounded-pill fw-bold" data-copy="<?php echo attr($momoDial); ?>" onclick="copyText(this)">
                            <i class="bi bi-clipboard me-2"></i><span><?php echo $isFr ? 'Copier le code à composer' : 'Copy dial code'; ?></span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <ol class="list-unstyled mb-4">
                    <?php foreach ($momoSteps as $i => [$stepTitle, $stepText]): ?>
                    <li class="d-flex gap-3 mb-3">
                        <span class="give-num rounded-circle d-flex align-items-center justify-content-center"><?php echo $i + 1; ?></span>
                        <span>
                            <span class="d-block fw-bold text-dark"><?php echo e($stepTitle); ?></span>
                            <span class="d-block text-muted"><?php echo e($stepText); ?></span>
                        </span>
                    </li>
                    <?php endforeach; ?>
                </ol>
                <a href="#give-form" class="btn btn-primary rounded-pill px-4 py-3 fw-bold">
                    <?php echo $isFr ? 'Enregistrer mon don pour un reçu' : 'Register my gift for a receipt'; ?> <i class="bi bi-arrow-down ms-1"></i>
                </a>
                <p class="small text-muted mt-2 mb-0"><?php echo $isFr ? 'Nous envoyons le reçu par e-mail après confirmation de votre paiement.' : 'We email your receipt once we have confirmed your payment.'; ?></p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Impact Tiers Showcase -->
<?php if (!page_section_hidden('donate', 'tiers_intro')): ?>
<section class="py-5 bg-light border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                <?php echo $lang === 'fr'
                    ? e($donateTiersIntro['eyebrow_fr'] ?? $donateTiersIntro['eyebrow'] ?? 'Transparence & Impact')
                    : e($donateTiersIntro['eyebrow'] ?? 'Your Impact in Action'); ?>
            </span>
            <h2 class="fw-bold mb-2">
                <?php echo $lang === 'fr'
                    ? e($donateTiersIntro['heading_fr'] ?? $donateTiersIntro['heading'] ?? 'Ce Que Permet Votre Don')
                    : e($donateTiersIntro['heading'] ?? 'How Your Gift Makes a Concrete Difference'); ?>
            </h2>
            <div class="text-muted small">
                <?php echo $lang === 'fr'
                    ? ($donateTiersIntro['body_html_fr'] ?? $donateTiersIntro['body_html'] ?? '<p>Chaque dollar et franc rwandais contribue directement aux programmes de terrain.</p>')
                    : ($donateTiersIntro['body_html'] ?? '<p>Every dollar and Rwandan Franc directly fuels on-the-ground youth transformation.</p>'); ?>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center hover-shadow transition">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-book fs-3"></i>
                    </div>
                    <div class="h4 fw-bold text-primary mb-1">$25 <span class="fs-6 text-muted fw-normal">/ 30,000 RWF</span></div>
                    <h6 class="fw-bold mb-2"><?php echo $lang === 'fr' ? 'Fournitures Scolaires' : 'Learning Supplies'; ?></h6>
                    <p class="text-muted small mb-0">
                        <?php echo $lang === 'fr' ? 'Fournit du matériel pédagogique et des uniformes pour 1 étudiant pendant 1 trimestre.' : 'Provides essential books, uniforms, and learning materials for 1 student for a term.'; ?>
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center hover-shadow transition">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-heart-pulse fs-3"></i>
                    </div>
                    <div class="h4 fw-bold text-success mb-1">$50 <span class="fs-6 text-muted fw-normal">/ 65,000 RWF</span></div>
                    <h6 class="fw-bold mb-2"><?php echo $lang === 'fr' ? 'Santé & Dépistage' : 'Health & Wellness'; ?></h6>
                    <p class="text-muted small mb-0">
                        <?php echo $lang === 'fr' ? 'Couvre les examens médicaux, le dépistage et le soutien psychosocial pour 2 adolescents.' : 'Covers comprehensive medical checkups, counseling, and reproductive wellness for 2 teens.'; ?>
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center hover-shadow transition">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-tools fs-3"></i>
                    </div>
                    <div class="h4 fw-bold text-warning mb-1">$100 <span class="fs-6 text-muted fw-normal">/ 130,000 RWF</span></div>
                    <h6 class="fw-bold mb-2"><?php echo $lang === 'fr' ? 'Trousse d\'Outils VTC' : 'Starter Toolkits'; ?></h6>
                    <p class="text-muted small mb-0">
                        <?php echo $lang === 'fr' ? 'Équipe un diplômé en mécanique, soudure ou couture avec une trousse d\'outils professionnelle.' : 'Equips a vocational graduate with professional tools to immediately begin self-employment.'; ?>
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center hover-shadow transition">
                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-award fs-3"></i>
                    </div>
                    <div class="h4 fw-bold text-danger mb-1">$250 <span class="fs-6 text-muted fw-normal">/ 325,000 RWF</span></div>
                    <h6 class="fw-bold mb-2"><?php echo $lang === 'fr' ? 'Bourse d\'Études Complète' : 'Vocational Scholarship'; ?></h6>
                    <p class="text-muted small mb-0">
                        <?php echo $lang === 'fr' ? 'Finance 6 mois de scolarité complète, transport et certifications officielles pour un jeune.' : 'Funds full tuition, certifications, and hands-on workshop training for an entire semester.'; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Interactive Donation Builder Section -->
<section id="give-form" class="py-5 bg-white min-vh-100">
    <div class="container py-3">
        <div class="row g-4 g-lg-5">
            <!-- Left: Donation Form -->
            <div class="col-lg-8">
                <!-- Form Card -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-light">
                    <!-- Form Header -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 border-bottom pb-4 mb-4">
                        <div>
                            <h3 class="fw-bold mb-1"><?php echo $lang === 'fr' ? 'Enregistrez Votre Don' : 'Register Your Gift'; ?></h3>
                            <p class="text-muted small mb-0"><?php echo $lang === 'fr' ? 'Trois étapes courtes, puis vous payez. Nous envoyons votre reçu par e-mail.' : 'Three short steps, then you pay. We email your receipt.'; ?></p>
                        </div>
                        
                        <!-- Currency Selector -->
                        <div class="btn-group p-1 bg-white rounded-pill border shadow-sm" role="group">
                            <?php if ($hasForeignChannel): ?>
                            <button type="button" class="btn btn-sm rounded-pill px-3 fw-bold currency-btn active" data-currency="USD" onclick="setCurrency('USD')">$ USD</button>
                            <?php endif; ?>
                            <button type="button" class="btn btn-sm rounded-pill px-3 fw-bold currency-btn<?php echo $hasForeignChannel ? '' : ' active'; ?>" data-currency="RWF" onclick="setCurrency('RWF')">Frw RWF</button>
                            <?php if ($hasForeignChannel): ?>
                            <button type="button" class="btn btn-sm rounded-pill px-3 fw-bold currency-btn" data-currency="EUR" onclick="setCurrency('EUR')">€ EUR</button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <form id="donationForm" onsubmit="handleDonationSubmit(event)">
                        <h5 class="fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                                <span class="give-num give-num--small rounded-circle d-flex align-items-center justify-content-center">1</span>
                                <?php echo $isFr ? 'Votre don' : 'Your gift'; ?>
                            </h5>

                        <!-- Frequency Tabs -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark small text-uppercase mb-2">
                                <i class="bi bi-arrow-repeat text-primary me-1"></i> <?php echo $lang === 'fr' ? 'Fréquence du Don' : 'Donation Frequency'; ?>
                            </label>
                            <div class="row g-2">
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-primary w-100 rounded-3 py-2 fw-semibold frequency-btn active" data-freq="one_time" onclick="setFrequency('one_time')">
                                        <?php echo $lang === 'fr' ? 'Ponctuel' : 'One-Time'; ?>
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-primary w-100 rounded-3 py-2 fw-semibold frequency-btn" data-freq="monthly" onclick="setFrequency('monthly')">
                                        <i class="bi bi-heart-fill text-danger me-1"></i> <?php echo $lang === 'fr' ? 'Mensuel' : 'Monthly'; ?>
                                    </button>
                                </div>
                                <div class="col-4">
                                    <button type="button" class="btn btn-outline-primary w-100 rounded-3 py-2 fw-semibold frequency-btn" data-freq="annual" onclick="setFrequency('annual')">
                                        <?php echo $lang === 'fr' ? 'Annuel' : 'Annual'; ?>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Amount Selection Chips -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark small text-uppercase mb-2">
                                <i class="bi bi-cash-stack text-success me-1"></i> <?php echo $lang === 'fr' ? 'Montant du Don' : 'Select Donation Amount'; ?>
                            </label>
                            
                            <div class="row g-2 mb-3" id="amountPresets">
                                <!-- Dynamic Amount Chips Populated by JavaScript -->
                            </div>

                            <!-- Custom Amount Field -->
                            <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                                <span class="input-group-text bg-white border-end-0 fw-bold text-primary" id="currencySymbolPrefix">$</span>
                                <input type="number" id="customAmount" class="form-control border-start-0 ps-0 fw-bold" 
                                       placeholder="<?php echo $lang === 'fr' ? 'Ou entrez un montant personnalisé' : 'Or enter custom amount'; ?>" 
                                       min="1" step="any" oninput="onCustomAmountChange(this.value)">
                            </div>
                        </div>

                        <!-- Program Designation -->
                        <div class="mb-4">
                            <label for="programDesignation" class="form-label fw-bold text-dark small text-uppercase mb-2">
                                <i class="bi bi-compass text-info me-1"></i> <?php echo $lang === 'fr' ? 'Affectation du Don' : 'Program Designation'; ?>
                            </label>
                            <select id="programDesignation" class="form-select form-select-lg rounded-3 border" onchange="updateSummary()">
                                <option value="general" selected>🌟 <?php echo $lang === 'fr' ? 'Là où le besoin est le plus grand (Fonds Général)' : 'Where Needed Most (General Youth Fund)'; ?></option>
                                <option value="education">🎓 <?php echo $lang === 'fr' ? 'Bourses d\'Études & Formation VTC' : 'Education & Vocational Scholarships'; ?></option>
                                <option value="health">🩺 <?php echo $lang === 'fr' ? 'Santé, Nutrition & Soutien Psychosocial' : 'Healthcare, Nutrition & Psychosocial Support'; ?></option>
                                <option value="economic">💼 <?php echo $lang === 'fr' ? 'Entrepreneuriat des Jeunes & Jeunes Mères' : 'Youth & Teen Mothers Entrepreneurship'; ?></option>
                                <option value="peace">🕊️ <?php echo $lang === 'fr' ? 'Consolidation de la Paix & Dialogue' : 'Peacebuilding & Community Cohesion'; ?></option>
                                <option value="sports">🏆 <?php echo $lang === 'fr' ? 'Sports, Karaté & Académie de Football' : 'Sports, Karate Academy & VJN FC'; ?></option>
                            </select>
                        </div>

                        <!-- Payment Method Tiles -->
                        <div class="border-top pt-4 mb-4">
                            <h5 class="fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                                <span class="give-num give-num--small rounded-circle d-flex align-items-center justify-content-center">2</span>
                                <?php echo $isFr ? 'Mode de paiement' : 'How you pay'; ?>
                            </h5>

                            <div class="row g-3">
                                <?php if (isset($donationChannels['mtn_momo'])): ?>
                                <!-- MTN MoMo -->
                                <div class="col-12">
                                    <div class="p-3 bg-white rounded-4 payment-tile payment-tile--primary<?php echo $firstMethod === 'mtn_momo' ? ' active' : ''; ?>" id="tile_mtn_momo" onclick="selectPaymentMethod('mtn_momo')">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-warning p-2 me-3 text-dark fw-bold" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-phone-fill fs-5"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-bold text-dark">MTN MoMo Pay <span class="badge bg-warning text-dark ms-1"><?php echo $isFr ? 'Recommandé' : 'Recommended'; ?></span></div>
                                                <div class="small text-muted"><?php echo $isFr ? 'Code' : 'Code'; ?> <strong><?php echo e($momoCode); ?></strong> · RWF</div>
                                            </div>
                                            <input type="radio" name="payment_method_radio" value="mtn_momo"<?php echo $firstMethod === 'mtn_momo' ? ' checked' : ''; ?>>
                                            <i class="bi bi-check-circle-fill text-primary fs-5 payment-check<?php echo $firstMethod === 'mtn_momo' ? '' : ' d-none'; ?>"></i>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (isset($donationChannels['airtel_money'])): ?>
                                <!-- Airtel Money -->
                                <div class="col-md-6">
                                    <div class="p-3 bg-white rounded-4 payment-tile<?php echo $firstMethod === 'airtel_money' ? ' active' : ''; ?>" id="tile_airtel_money" onclick="selectPaymentMethod('airtel_money')">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-danger p-2 me-3 text-white fw-bold" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-broadcast fs-5"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-bold text-dark">Airtel Money</div>
                                                <div class="small text-muted">Airtel Rwanda (*500#) · RWF</div>
                                            </div>
                                            <input type="radio" name="payment_method_radio" value="airtel_money"<?php echo $firstMethod === 'airtel_money' ? ' checked' : ''; ?>>
                                            <i class="bi bi-check-circle-fill text-primary fs-5 payment-check<?php echo $firstMethod === 'airtel_money' ? '' : ' d-none'; ?>"></i>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (isset($donationChannels['paypal'])): ?>
                                <!-- PayPal -->
                                <div class="col-md-6">
                                    <div class="p-3 bg-white rounded-4 payment-tile<?php echo $firstMethod === 'paypal' ? ' active' : ''; ?>" id="tile_paypal" onclick="selectPaymentMethod('paypal')">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary p-2 me-3 text-white fw-bold" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-paypal fs-5"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-bold text-dark">PayPal</div>
                                                <div class="small text-muted">International gifts via PayPal</div>
                                            </div>
                                            <input type="radio" name="payment_method_radio" value="paypal"<?php echo $firstMethod === 'paypal' ? ' checked' : ''; ?>>
                                            <i class="bi bi-check-circle-fill text-primary fs-5 payment-check<?php echo $firstMethod === 'paypal' ? '' : ' d-none'; ?>"></i>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (isset($donationChannels['bank_transfer'])): ?>
                                <!-- Bank Transfer -->
                                <div class="col-md-6">
                                    <div class="p-3 bg-white rounded-4 payment-tile<?php echo $firstMethod === 'bank_transfer' ? ' active' : ''; ?>" id="tile_bank_transfer" onclick="selectPaymentMethod('bank_transfer')">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-secondary p-2 me-3 text-white fw-bold" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-bank fs-5"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-bold text-dark">Bank Transfer</div>
                                                <div class="small text-muted">Direct deposit or international wire</div>
                                            </div>
                                            <input type="radio" name="payment_method_radio" value="bank_transfer"<?php echo $firstMethod === 'bank_transfer' ? ' checked' : ''; ?>>
                                            <i class="bi bi-check-circle-fill text-primary fs-5 payment-check<?php echo $firstMethod === 'bank_transfer' ? '' : ' d-none'; ?>"></i>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <?php if (empty($donationChannels)): ?>
                                <div class="col-12">
                                    <div class="alert alert-warning mb-0 small">
                                        <?php echo $lang === 'fr'
                                            ? 'Les dons en ligne sont momentanément indisponibles. Merci de nous contacter pour donner autrement.'
                                            : 'Online donations are temporarily unavailable. Please contact us to give another way.'; ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($hasMobileChannel): ?>
                            <div id="mobileMoneyNote" class="form-text small text-muted mt-2<?php echo in_array($firstMethod, $mobileMethods, true) ? '' : ' d-none'; ?>">
                                <i class="bi bi-info-circle me-1"></i>
                                <?php echo $lang === 'fr'
                                    ? 'Les dons Mobile Money se font en francs rwandais (RWF). Ils ne sont pas prélevés automatiquement : pour un don mensuel ou annuel, payez à chaque échéance.'
                                    : 'Mobile Money gifts are in Rwandan francs (RWF). Nothing is charged automatically: for a monthly or annual gift, pay again each time.'; ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Donor Information Fields -->
                        <div class="border-top pt-4 mb-4">
                            <h5 class="fw-bold text-dark d-flex align-items-center gap-2 mb-3">
                                <span class="give-num give-num--small rounded-circle d-flex align-items-center justify-content-center">3</span>
                                <?php echo $isFr ? 'Vos coordonnées' : 'Your details'; ?>
                            </h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="donorName" class="form-label small fw-semibold text-muted"><?php echo $lang === 'fr' ? 'Nom Complet' : 'Full Name'; ?> *</label>
                                    <input type="text" id="donorName" class="form-control form-control-lg rounded-3" placeholder="e.g. John Doe / Jeanne Mukamana" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="donorEmail" class="form-label small fw-semibold text-muted"><?php echo $lang === 'fr' ? 'Adresse Email (pour le reçu)' : 'Email Address (for receipt)'; ?> *</label>
                                    <input type="email" id="donorEmail" class="form-control form-control-lg rounded-3" placeholder="donor@example.com" required>
                                </div>
                                <div class="col-12" id="phoneFieldContainer">
                                    <label for="donorPhone" class="form-label small fw-semibold text-muted" id="phoneLabel">
                                        <?php echo $lang === 'fr' ? 'Numéro de Téléphone (pour Mobile Money)' : 'Phone Number (for Mobile Money)'; ?> *
                                    </label>
                                    <input type="tel" id="donorPhone" class="form-control form-control-lg rounded-3" placeholder="078XXXXXXX / 079XXXXXXX / 072XXXXXXX / +250...">
                                    <div class="form-text small text-muted"><?php echo $lang === 'fr' ? 'Requis pour les paiements MTN MoMo et Airtel Money.' : 'Required for local Rwandan Mobile Money validation.'; ?></div>
                                </div>
                                <div class="col-12">
                                    <label for="donorMessage" class="form-label small fw-semibold text-muted"><?php echo $lang === 'fr' ? 'Message ou Dédicace (Facultatif)' : 'Dedication or Message (Optional)'; ?></label>
                                    <textarea id="donorMessage" rows="2" class="form-control rounded-3" placeholder="<?php echo $lang === 'fr' ? 'Laissez un mot d\'encouragement à nos jeunes...' : 'Leave an inspiring note for our students and staff...'; ?>"></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="anonymousCheck">
                                        <label class="form-check-label small text-muted" for="anonymousCheck">
                                            <?php echo $lang === 'fr' ? 'Faire ce don de manière anonyme' : 'Keep this donation anonymous on public leaderboards'; ?>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="submitBtn" class="btn btn-warning btn-lg w-100 rounded-pill py-3 fw-bold text-dark shadow-sm"<?php echo empty($donationChannels) ? ' disabled' : ''; ?>>
                            <i class="bi bi-heart-fill text-danger me-2"></i>
                            <span id="submitBtnText"><?php echo $firstMethod === 'mtn_momo'
                                ? ($isFr ? 'Continuer vers MoMo Pay' : 'Continue to MoMo Pay')
                                : ($isFr ? 'Finaliser Mon Don' : 'Proceed to Complete Donation'); ?></span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Sticky Live Summary & Guarantee -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 2rem;">
                    <!-- Gift Summary Card -->
                    <div class="card border-0 shadow-lg rounded-4 p-4 mb-4 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-3 border-bottom pb-3">
                            <i class="bi bi-gift-fill text-primary fs-4"></i>
                            <h5 class="fw-bold mb-0"><?php echo $lang === 'fr' ? 'Récapitulatif de Votre Don' : 'Gift Summary'; ?></h5>
                        </div>

                        <div class="mb-3">
                            <div class="small text-muted fw-semibold"><?php echo $lang === 'fr' ? 'Montant Choisi' : 'Selected Amount'; ?></div>
                            <div class="display-6 fw-bold text-primary" id="summaryAmount">$50 USD</div>
                            <div class="badge bg-primary bg-opacity-10 text-primary fw-semibold rounded-pill px-3 py-1 mt-1" id="summaryFrequency">
                                One-Time Gift
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="mb-3">
                            <div class="small text-muted fw-semibold"><?php echo $lang === 'fr' ? 'Affectation' : 'Designation'; ?></div>
                            <div class="fw-bold text-dark small" id="summaryDesignation">General Youth Fund</div>
                        </div>

                        <div class="mb-3">
                            <div class="small text-muted fw-semibold"><?php echo $lang === 'fr' ? 'Moyen de Paiement' : 'Payment Method'; ?></div>
                            <div class="fw-bold text-dark small" id="summaryPayment">MTN Mobile Money (*182#)</div>
                        </div>

                        <div class="p-3 bg-light rounded-3 border small text-muted mb-3" id="summaryImpactBox">
                            <i class="bi bi-info-circle text-primary me-1"></i>
                            <span id="summaryImpactText">Covers comprehensive medical checkups and psychosocial counseling for 2 adolescents.</span>
                        </div>

                        <div class="border-top pt-3 text-center">
                            <div class="d-flex justify-content-center align-items-center gap-2 text-success small fw-semibold">
                                <i class="bi bi-shield-lock-fill fs-5"></i>
                                <span>256-Bit Bank Grade Encryption</span>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Help Box -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-light text-center">
                        <i class="bi bi-headset fs-2 text-primary mb-2"></i>
                        <h6 class="fw-bold mb-1"><?php echo $lang === 'fr' ? 'Besoin d\'Assistance ?' : 'Need Donation Support?'; ?></h6>
                        <p class="small text-muted mb-2"><?php echo $lang === 'fr' ? 'Contactez directement notre service financier.' : 'Reach our finance and administration team directly.'; ?></p>
                        <a href="tel:<?php echo attr(preg_replace('/[^0-9+]/', '', $donateSupportPhone)); ?>" class="text-decoration-none fw-bold text-primary small d-block mb-1">
                            <i class="bi bi-telephone-fill me-1"></i> <?php echo e($donateSupportPhone); ?>
                        </a>
                        <a href="mailto:<?php echo attr($donateSupportEmail); ?>" class="text-decoration-none fw-bold text-muted small d-block">
                            <i class="bi bi-envelope-fill me-1"></i> <?php echo e($donateSupportEmail); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Success & Receipt Modal -->
<div class="modal fade" id="donationSuccessModal" tabindex="-1" aria-labelledby="donationModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header bg-success text-white py-4 border-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-white text-success p-2 d-flex align-items-center justify-content-center shadow" style="width: 50px; height: 50px;">
                        <i class="bi bi-check-lg fs-2"></i>
                    </div>
                    <div>
                        <h4 class="modal-title fw-bold" id="donationModalLabel"><?php echo $lang === 'fr' ? 'Merci pour Votre Générosité !' : 'Thank You for Your Generosity!'; ?></h4>
                        <p class="mb-0 small text-white-50" id="donationModalSub"><?php echo $lang === 'fr' ? 'Votre promesse de don a été enregistrée avec succès.' : 'Your donation pledge has been successfully registered.'; ?></p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4 p-md-5 bg-light">
                <!-- Transaction ID & Payment Steps -->
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 border-bottom pb-3 mb-3">
                        <div>
                            <span class="small text-muted text-uppercase fw-semibold"><?php echo $lang === 'fr' ? 'Référence de Transaction' : 'Transaction Reference'; ?></span>
                            <h5 class="fw-bold text-primary mb-0" id="modalTxId">VJN-2026-MOMO-XXXX</h5>
                        </div>
                        <button class="btn btn-outline-secondary btn-sm rounded-pill px-3" onclick="copyTransactionId()">
                            <i class="bi bi-clipboard me-1"></i> <span id="copyBtnText"><?php echo $lang === 'fr' ? 'Copier' : 'Copy Ref'; ?></span>
                        </button>
                    </div>

                    <!-- Dynamic Payment Specific Box -->
                    <div id="modalInstructionsBox" class="p-3 bg-light rounded-3 border mb-3">
                        <!-- Populated dynamically -->
                    </div>

                    <div class="row g-2 text-muted small">
                        <div class="col-sm-6">
                            <strong><?php echo $lang === 'fr' ? 'Donateur' : 'Donor'; ?>:</strong> <span id="modalDonorName">--</span>
                        </div>
                        <div class="col-sm-6">
                            <strong><?php echo $lang === 'fr' ? 'Montant' : 'Amount'; ?>:</strong> <span id="modalAmount">--</span>
                        </div>
                        <div class="col-sm-6">
                            <strong><?php echo $lang === 'fr' ? 'Affectation' : 'Designation'; ?>:</strong> <span id="modalDesignation">--</span>
                        </div>
                        <div class="col-sm-6">
                            <strong><?php echo $lang === 'fr' ? 'Date' : 'Date'; ?>:</strong> <span id="modalDate"><?php echo date('M d, Y'); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Instant Receipt Download Button -->
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <button type="button" class="btn btn-primary rounded-pill px-4 py-3 fw-bold shadow-sm" onclick="downloadReceipt()">
                        <i class="bi bi-download me-2"></i> <?php echo $lang === 'fr' ? 'Télécharger le récapitulatif' : 'Download pledge summary'; ?>
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-3" data-bs-dismiss="modal">
                        <?php echo $lang === 'fr' ? 'Fermer' : 'Close & Continue'; ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// State
// Payment channels configured in Admin → Settings (first one is pre-selected)
const availableMethods = <?php echo json_encode($donationMethods); ?>;
const MOBILE_METHODS = ['mtn_momo', 'airtel_money'];
// Wording the script writes onto the page, in the visitor's language
const T = <?php echo json_encode($isFr ? [
    'freq' => ['one_time' => 'Don ponctuel', 'monthly' => 'Donateur mensuel', 'annual' => 'Parrain annuel'],
    'bank' => 'Virement bancaire',
    'impact' => [
        'Fournit des fournitures scolaires complètes pour 1 élève vulnérable.',
        "Finance les soins médicaux et les examens de santé pour 2 jeunes.",
        "Finance une trousse d'outillage professionnelle pour un diplômé du VTC.",
        "Finance une bourse d'études complète de formation technique.",
    ],
    'impactOther' => "Renforce directement les compétences, la santé et l'éducation des jeunes au Rwanda.",
    'phoneRequired' => 'Numéro de téléphone (pour Mobile Money) *',
    'phoneOptional' => 'Numéro de téléphone (facultatif)',
    'unavailable' => 'Les dons en ligne sont momentanément indisponibles. Merci de nous contacter.',
    'needNameEmail' => 'Veuillez indiquer votre nom et votre adresse e-mail.',
    'needPhone' => 'Veuillez indiquer votre numéro de téléphone Mobile Money.',
    'processing' => 'Enregistrement...',
    'submit' => 'Finaliser Mon Don',
    'submitMomo' => 'Continuer vers MoMo Pay',
    'failed' => "Impossible d'enregistrer le don",
    'network' => 'Une erreur réseau est survenue. Veuillez réessayer.',
    'payTitle' => 'Dernière étape : payez avec MoMo Pay',
    'paySub' => 'Votre don est enregistré. Il est complet dès que vous payez.',
    'thanksTitle' => 'Merci pour Votre Générosité !',
    'thanksSub' => 'Votre promesse de don a été enregistrée avec succès.',
    'dialLabel' => 'Composez sur votre ligne MTN',
    'dialNow' => 'Composer maintenant',
    'copyDial' => 'Copier le code à composer',
    'copied' => 'Copié !',
    'copyRef' => 'Copier',
    'summaryTitle' => 'Récapitulatif de promesse de don',
    'summaryStatus' => 'PROMESSE ENREGISTRÉE · PAIEMENT À CONFIRMER',
    'summaryAmount' => 'Montant promis',
    'rows' => ['Référence', 'Nom', 'E-mail', 'Mode de paiement', 'Fréquence', 'Affectation', 'Date'],
    'summaryFoot' => 'Votre reçu officiel est envoyé par e-mail après confirmation du paiement.',
] : [
    'freq' => ['one_time' => 'One-Time Gift', 'monthly' => 'Monthly Supporter', 'annual' => 'Annual Patron'],
    'bank' => 'Bank Transfer',
    'impact' => [
        'Provides essential school uniforms, notebooks, and writing materials for 1 student.',
        'Covers healthcare, diagnostic screenings, and counseling for 2 adolescents.',
        'Equips a technical graduate with a professional starter toolkit.',
        'Funds a full semester scholarship including tuition, certification, and workshop training.',
    ],
    'impactOther' => 'Directly empowers youth with vocational skills, healthcare, and education in Rwanda.',
    'phoneRequired' => 'Phone Number (for Mobile Money) *',
    'phoneOptional' => 'Phone Number (Optional)',
    'unavailable' => 'Online donations are temporarily unavailable. Please contact us to give another way.',
    'needNameEmail' => 'Please fill in your name and email address.',
    'needPhone' => 'Please enter your Mobile Money phone number.',
    'processing' => 'Registering your gift...',
    'submit' => 'Proceed to Complete Donation',
    'submitMomo' => 'Continue to MoMo Pay',
    'failed' => 'Failed to process donation',
    'network' => 'An unexpected network error occurred. Please try again.',
    'payTitle' => 'One last step: pay with MoMo Pay',
    'paySub' => 'Your gift is registered. It is complete once you pay.',
    'thanksTitle' => 'Thank You for Your Generosity!',
    'thanksSub' => 'Your donation pledge has been successfully registered.',
    'dialLabel' => 'Dial this on your MTN line',
    'dialNow' => 'Dial now',
    'copyDial' => 'Copy dial code',
    'copied' => 'Copied!',
    'copyRef' => 'Copy Ref',
    'summaryTitle' => 'Donation Pledge Summary',
    'summaryStatus' => 'PLEDGE REGISTERED · PAYMENT TO BE CONFIRMED',
    'summaryAmount' => 'Amount Pledged',
    'rows' => ['Reference', 'Donor Name', 'Donor Email', 'Payment Method', 'Frequency', 'Designation', 'Date'],
    'summaryFoot' => 'Your official receipt is emailed once we have confirmed your payment.',
]); ?>;
// tel: links can dial a USSD code on Android only, so the button shows there
const IS_ANDROID = /Android/i.test(navigator.userAgent);

function copyText(btn) {
    if (!navigator.clipboard) return;
    navigator.clipboard.writeText(btn.dataset.copy).then(() => {
        const label = btn.querySelector('span') || btn;
        const before = label.innerText;
        label.innerText = T.copied;
        setTimeout(() => { label.innerText = before; }, 2000);
    });
}

let currentCurrency = 'USD';
let currentFrequency = 'one_time';
let currentAmount = 50;
let currentMethod = availableMethods[0] || '';
let lastResponseData = null;

const presetsByCurrency = {
    USD: [10, 25, 50, 100, 250, 500],
    RWF: [5000, 15000, 30000, 65000, 130000, 300000],
    EUR: [10, 25, 50, 100, 200, 450]
};

const currencySymbols = {
    USD: '$',
    RWF: 'Frw ',
    EUR: '€'
};

const methodNames = {
    mtn_momo: 'MTN MoMo Pay',
    airtel_money: 'Airtel Money Rwanda (*500#)',
    paypal: 'PayPal',
    bank_transfer: T.bank
};

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    if (IS_ANDROID) {
        document.querySelectorAll('[data-momo-dial]').forEach(el => el.classList.remove('d-none'));
    }
    // Mobile Money is RWF-only, so a Mobile Money (or RWF-only) page starts in RWF.
    const hasForeignMethod = availableMethods.some(m => !MOBILE_METHODS.includes(m));
    if (currentMethod && (MOBILE_METHODS.includes(currentMethod) || !hasForeignMethod)) {
        setCurrency('RWF');
    }
    renderPresets();
    updateSummary();
});

function setCurrency(curr) {
    // Mobile Money cannot take USD/EUR: move to a method that can, if there is one.
    if (curr !== 'RWF' && MOBILE_METHODS.includes(currentMethod)) {
        const alt = availableMethods.find(m => !MOBILE_METHODS.includes(m));
        if (!alt) {
            return;
        }
        selectPaymentMethod(alt);
    }
    currentCurrency = curr;
    document.querySelectorAll('.currency-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.currency === curr);
    });
    document.getElementById('currencySymbolPrefix').innerText = currencySymbols[curr];
    currentAmount = presetsByCurrency[curr][2]; // default middle preset
    document.getElementById('customAmount').value = '';
    renderPresets();
    updateSummary();
}

function setFrequency(freq) {
    currentFrequency = freq;
    document.querySelectorAll('.frequency-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.freq === freq);
    });
    updateSummary();
}

function selectPreset(amount) {
    currentAmount = amount;
    document.getElementById('customAmount').value = '';
    renderPresets();
    updateSummary();
}

function onCustomAmountChange(val) {
    const parsed = parseFloat(val);
    if (!isNaN(parsed) && parsed > 0) {
        currentAmount = parsed;
        document.querySelectorAll('.donation-chip').forEach(c => c.classList.remove('active'));
    }
    updateSummary();
}

function renderPresets() {
    const container = document.getElementById('amountPresets');
    container.innerHTML = '';
    const presets = presetsByCurrency[currentCurrency];
    presets.forEach(amt => {
        const col = document.createElement('div');
        col.className = 'col-4 col-md-2';
        const isActive = (currentAmount === amt && !document.getElementById('customAmount').value);
        col.innerHTML = `
            <div class="donation-chip rounded-3 py-3 text-center ${isActive ? 'active' : ''}" onclick="selectPreset(${amt})">
                <span class="small fw-semibold text-muted d-block">${currencySymbols[currentCurrency]}</span>
                <span class="fs-5 fw-bold">${amt.toLocaleString()}</span>
            </div>
        `;
        container.appendChild(col);
    });
}

function selectPaymentMethod(method) {
    currentMethod = method;

    // Mobile Money donations are paid in RWF only.
    if (MOBILE_METHODS.includes(method) && currentCurrency !== 'RWF') {
        setCurrency('RWF');
    }
    const mmNote = document.getElementById('mobileMoneyNote');
    if (mmNote) {
        mmNote.classList.toggle('d-none', !MOBILE_METHODS.includes(method));
    }

    document.querySelectorAll('.payment-tile').forEach(tile => {
        const isSelected = tile.id === 'tile_' + method;
        tile.classList.toggle('active', isSelected);
        const checkIcon = tile.querySelector('.payment-check');
        if (checkIcon) {
            checkIcon.classList.toggle('d-none', !isSelected);
        }
        const radio = tile.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = isSelected;
        }
    });

    // Update phone requirement
    const phoneContainer = document.getElementById('phoneFieldContainer');
    const phoneLabel = document.getElementById('phoneLabel');
    const phoneInput = document.getElementById('donorPhone');
    if (method === 'mtn_momo' || method === 'airtel_money') {
        phoneLabel.innerText = T.phoneRequired;
        phoneInput.required = true;
    } else {
        phoneLabel.innerText = T.phoneOptional;
        phoneInput.required = false;
    }

    document.getElementById('submitBtnText').innerText = method === 'mtn_momo' ? T.submitMomo : T.submit;
    updateSummary();
}

function updateSummary() {
    const symbol = currencySymbols[currentCurrency];
    document.getElementById('summaryAmount').innerText = symbol + currentAmount.toLocaleString() + ' ' + currentCurrency;
    
    const freqLabels = T.freq;
    document.getElementById('summaryFrequency').innerText = freqLabels[currentFrequency];

    const designationSelect = document.getElementById('programDesignation');
    const selectedOptionText = designationSelect.options[designationSelect.selectedIndex].text.replace(/^[^\s]+\s/, '');
    document.getElementById('summaryDesignation').innerText = selectedOptionText;

    document.getElementById('summaryPayment').innerText = methodNames[currentMethod];

    // Impact text generator
    const impactText = document.getElementById('summaryImpactText');
    const bands = { USD: [30, 75, 150], RWF: [35000, 100000, 200000] }[currentCurrency];
    if (bands) {
        const band = bands.filter(limit => currentAmount >= limit).length;
        impactText.innerText = T.impact[band];
    } else {
        impactText.innerText = T.impactOther;
    }
}

async function handleDonationSubmit(e) {
    e.preventDefault();

    if (!currentMethod) {
        alert(T.unavailable);
        return;
    }
    
    const donorName = document.getElementById('donorName').value.trim();
    const donorEmail = document.getElementById('donorEmail').value.trim();
    const donorPhone = document.getElementById('donorPhone').value.trim();
    const donorMessage = document.getElementById('donorMessage').value.trim();
    const designation = document.getElementById('programDesignation').value;

    if (!donorName || !donorEmail) {
        alert(T.needNameEmail);
        return;
    }

    if ((currentMethod === 'mtn_momo' || currentMethod === 'airtel_money') && !donorPhone) {
        alert(T.needPhone);
        return;
    }

    const submitBtn = document.getElementById('submitBtn');
    const submitBtnText = document.getElementById('submitBtnText');
    submitBtn.disabled = true;
    submitBtnText.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + T.processing;

    const payload = {
        donor_name: donorName,
        donor_email: donorEmail,
        donor_phone: donorPhone,
        amount: currentAmount,
        currency: currentCurrency,
        type: currentFrequency,
        designation: designation,
        payment_method: currentMethod,
        message: donorMessage
    };

    try {
        const res = await fetch('<?php echo url("api/donate"); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        });

        const data = await res.json();

        if (data.success) {
            lastResponseData = data;
            
            // Populate Modal
            document.getElementById('modalTxId').innerText = data.transaction_id;
            document.getElementById('modalDonorName').innerText = data.donor_name;
            document.getElementById('modalAmount').innerText = currencySymbols[data.currency] + data.amount.toLocaleString() + ' ' + data.currency;
            document.getElementById('modalDesignation').innerText = data.designation.toUpperCase();
            
            // Populate Instructions
            const instBox = document.getElementById('modalInstructionsBox');
            if (data.instructions && data.instructions.steps) {
                const esc = (v) => String(v).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
                let html = `<h6 class="fw-bold text-dark mb-2"><i class="bi bi-info-circle text-primary me-1"></i> ${esc(data.instructions.title)}</h6>`;
                if (data.instructions.ussd_code) {
                    const dial = data.instructions.ussd_code;
                    html += `
                        <div class="p-3 mb-3 bg-warning bg-opacity-25 rounded-3 border border-warning text-center">
                            <span class="small text-muted d-block">${esc(T.dialLabel)}</span>
                            <span class="d-block fw-bold font-monospace text-dark mb-3 momo-dial-big">${esc(dial)}</span>
                            <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                                ${IS_ANDROID ? `<a class="btn btn-dark rounded-pill fw-bold px-4" href="tel:${esc(dial.replace(/#/g, '%23'))}"><i class="bi bi-telephone-fill me-2"></i>${esc(T.dialNow)}</a>` : ''}
                                <button type="button" class="btn btn-outline-dark rounded-pill fw-bold px-4" data-copy="${esc(dial)}" onclick="copyText(this)"><i class="bi bi-clipboard me-2"></i><span>${esc(T.copyDial)}</span></button>
                            </div>
                        </div>
                    `;
                }
                if (data.instructions.details) {
                    html += `
                        <div class="p-2 mb-3 bg-light rounded-3 border">
                            <span class="small fw-semibold text-dark d-block" style="white-space: pre-line;">${esc(data.instructions.details)}</span>
                        </div>
                    `;
                }
                html += `<ol class="small mb-0 ps-3">`;
                data.instructions.steps.forEach(step => {
                    html += `<li class="mb-1">${esc(step)}</li>`;
                });
                html += `</ol>`;
                instBox.innerHTML = html;
            }

            const isMomo = data.payment_method === 'mtn_momo';
            document.getElementById('donationModalLabel').innerText = isMomo ? T.payTitle : T.thanksTitle;
            document.getElementById('donationModalSub').innerText = isMomo ? T.paySub : T.thanksSub;

            // Show Bootstrap Modal
            const modal = new bootstrap.Modal(document.getElementById('donationSuccessModal'));
            modal.show();

            // Reset form
            document.getElementById('donationForm').reset();
            currentAmount = presetsByCurrency[currentCurrency][2];
            renderPresets();
            updateSummary();
        } else {
            alert(data.error || T.failed);
        }
    } catch (err) {
        console.error(err);
        alert(T.network);
    } finally {
        submitBtn.disabled = false;
        submitBtnText.innerText = currentMethod === 'mtn_momo' ? T.submitMomo : T.submit;
    }
}

function copyTransactionId() {
    if (!lastResponseData) return;
    navigator.clipboard.writeText(lastResponseData.transaction_id).then(() => {
        document.getElementById('copyBtnText').innerText = T.copied;
        setTimeout(() => {
            document.getElementById('copyBtnText').innerText = T.copyRef;
        }, 2000);
    });
}

function downloadReceipt() {
    if (!lastResponseData) return;

    const receiptHtml = `
<!DOCTYPE html>
<html lang="<?php echo $isFr ? 'fr' : 'en'; ?>">
<head>
    <meta charset="UTF-8">
    <title>${T.summaryTitle} - Vision Jeunesse Nouvelle</title>
    <style>
        body { font-family: 'Helvetica Neue', Arial, sans-serif; line-height: 1.6; color: #2d3748; padding: 40px; background: #f8fafc; }
        .receipt-container { max-width: 650px; margin: 0 auto; background: #ffffff; padding: 40px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .header { text-align: center; border-bottom: 2px solid #0d6efd; padding-bottom: 20px; margin-bottom: 25px; }
        .header h1 { color: #0d6efd; margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { color: #718096; margin: 5px 0 0 0; font-size: 13px; }
        .status-badge { background: #dcfce7; color: #15803d; padding: 6px 16px; border-radius: 20px; font-weight: bold; display: inline-block; font-size: 13px; margin-bottom: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .table th, .table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #edf2f7; font-size: 14px; }
        .table th { color: #718096; font-weight: 600; width: 40%; }
        .table td { color: #1a202c; font-weight: bold; }
        .amount-box { background: #eff6ff; border: 1px solid #bfdbfe; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 25px; }
        .amount-box .amount { font-size: 28px; font-weight: 800; color: #0d6efd; }
        .footer { text-align: center; font-size: 12px; color: #a0aec0; border-top: 1px solid #e2e8f0; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <h1>Vision Jeunesse Nouvelle</h1>
            <p><?php echo e($donateAddress); ?></p>
            <p>Official Registered NGO & Youth Empowerment Foundation</p>
        </div>

        <div style="text-align: center;">
            <div class="status-badge">${T.summaryStatus}</div>
        </div>

        <div class="amount-box">
            <div style="font-size: 12px; color: #64748b; text-transform: uppercase;">${T.summaryAmount}</div>
            <div class="amount">${currencySymbols[lastResponseData.currency]}${lastResponseData.amount.toLocaleString()} ${lastResponseData.currency}</div>
        </div>

        <table class="table">
            <tr><th>${T.rows[0]}</th><td>${lastResponseData.transaction_id}</td></tr>
            <tr><th>${T.rows[1]}</th><td>${lastResponseData.donor_name}</td></tr>
            <tr><th>${T.rows[2]}</th><td>${lastResponseData.donor_email}</td></tr>
            <tr><th>${T.rows[3]}</th><td>${methodNames[lastResponseData.payment_method]}</td></tr>
            <tr><th>${T.rows[4]}</th><td>${T.freq[lastResponseData.donation_type]}</td></tr>
            <tr><th>${T.rows[5]}</th><td>${lastResponseData.designation.toUpperCase()}</td></tr>
            <tr><th>${T.rows[6]}</th><td>${lastResponseData.created_at}</td></tr>
        </table>

        <div class="footer">
            <p><strong>${T.summaryFoot}</strong></p>
            <p>Contact: <?php echo e($donateSupportEmail); ?> | Tel: <?php echo e($donateSupportPhone); ?></p>
        </div>
    </div>
</body>
</html>
    `;

    const blob = new Blob([receiptHtml], { type: 'text/html' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `VJN_Pledge_${lastResponseData.transaction_id}.html`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}
</script>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
