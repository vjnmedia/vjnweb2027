<?php
/**
 * Vision Jeunesse Nouvelle — Professional NGO Premium Homepage
 * ============================================================================
 * World-Class NGO Homepage Experience:
 * - Floating Impact Counter Dashboard (Overlapping Hero)
 * - Mission & Vision Spotlight with Key Pillar Highlights
 * - 6 Core Focus Programs & Social Enterprise Grid
 * - Interactive Donation Impact Tiers ($25, $50, $100, Custom)
 * - Graduate Success Story & Impact Testimonial
 * - Latest Newsroom Dispatches & Field Stories
 * - Upcoming Community Events & Workshops Calendar
 * - Visual Photo Stories & Field Moments Gallery
 * - Institutional Partners & Donors Trust Bar
 * - High-Impact Bottom Call to Action
 * ============================================================================
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

// Language
$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

// Preload hero stylesheet
$pageHasHero = true;

$pageTitle = SITE_NAME . ' — ' . ($isFr ? 'Autonomiser les jeunes pour un avenir meilleur au Rwanda' : 'Empowering Youth for a Better Future in Rwanda');
$pageDescription = SITE_DESCRIPTION;

// Dynamic database queries with safety fallbacks
$upcomingEvents = class_exists('EventRepository') ? EventRepository::getUpcoming((int)getSetting('homepage_events_count', 3)) : [];
$featuredPartners = class_exists('PartnerRepository') ? PartnerRepository::getFeatured(10) : [];
$latestBlogs = class_exists('NewsRepository') ? NewsRepository::getPublished(1, (int)getSetting('homepage_news_count', 3)) : [];
$featuredStaff = class_exists('StaffRepository') ? StaffRepository::getFeatured((int)getSetting('homepage_staff_count', 6)) : [];
$recentGalleryAlbums = class_exists('GalleryRepository') ? GalleryRepository::getAllPublished(1, 4) : [];
$featuredPrograms = class_exists('ProgramRepository') ? array_slice(ProgramRepository::getAllPublished(), 0, (int)getSetting('homepage_programs_count', 6)) : [];

// Editorial copy from Page CMS (Admin → Pages → Home)
$homeStats = function_exists('page_section') ? page_section('home', 'stats') : null;
$homeStatsRows = ($homeStats && class_exists('PageSectionRepository')) ? PageSectionRepository::getStats($homeStats['_id']) : [];
$homeProgramsIntro = function_exists('page_section') ? page_section('home', 'programs_intro') : null;
$homeEventsIntro = function_exists('page_section') ? page_section('home', 'events_intro') : null;
$homeNewsIntro = function_exists('page_section') ? page_section('home', 'news_intro') : null;
$homeGalleryIntro = function_exists('page_section') ? page_section('home', 'gallery_intro') : null;
$homePartnersIntro = function_exists('page_section') ? page_section('home', 'partners_intro') : null;
$homeStaffIntro = function_exists('page_section') ? page_section('home', 'staff_intro') : null;
$homeCta = function_exists('page_section') ? page_section('home', 'cta') : null;
$homeSuccess = function_exists('page_section') ? page_section('home', 'success_story') : null;
$successPick = function ($key, $en, $fr) use ($homeSuccess, $isFr) {
    if ($homeSuccess) {
        if ($isFr && !empty($homeSuccess[$key . '_fr'])) return $homeSuccess[$key . '_fr'];
        if (!empty($homeSuccess[$key])) return $homeSuccess[$key];
    }
    return $isFr ? $fr : $en;
};
$successImage = !empty($homeSuccess['image']) ? media_url($homeSuccess['image']) : media_url('assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg');

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('home', $pageTitle, $pageDescription);

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<!-- ========================================================================= -->
<!-- 1. HERO SLIDER (CMS-driven — Admin → Hero Slider) -->
<!-- ========================================================================= -->
<?php require_once INCLUDES_DIR . '/hero-slider.php'; ?>

<!-- ========================================================================= -->
<!-- 2. FLOATING IMPACT STATS DASHBOARD (Elevated NGO Metrics) -->
<!-- ========================================================================= -->
<?php if (!function_exists('page_section_hidden') || !page_section_hidden('home', 'stats')): ?>
<section class="vjn-stats-wrapper position-relative" style="z-index: 15; margin-top: -45px;">
    <div class="container">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
            <div class="card-body p-4 p-md-5">
                <div class="row g-4 text-center align-items-center">
                    <?php
                    $statsData = $homeStatsRows ?: [
                        ['number' => '5+', 'icon' => 'bi-mortarboard-fill', 'color' => '#0d47a1', 'label' => 'Core Focus Programs', 'label_fr' => 'Piliers d\'Intervention', 'sub' => 'Vocational, Peace, Sports, Arts, Health', 'sub_fr' => 'Formation, Paix, Sport, Arts, Santé'],
                        ['number' => '45+', 'icon' => 'bi-people-fill', 'color' => '#00695c', 'label' => 'Staff & Master Trainers', 'label_fr' => 'Formateurs & Éducateurs', 'sub' => 'Certified technical instructors', 'sub_fr' => 'Formateurs techniques certifiés'],
                        ['number' => '17+', 'icon' => 'bi-globe2', 'color' => '#f59e0b', 'label' => 'Partner Institutions', 'label_fr' => 'Partenaires & Bailleurs', 'sub' => 'UNHCR, Ministries, Global NGOs', 'sub_fr' => 'UNHCR, Ministères, ONG Mondiales'],
                        ['number' => '20+', 'icon' => 'bi-shield-check', 'color' => '#0284c7', 'label' => 'Years of Continuous Service', 'label_fr' => 'Années d\'Impact Continu', 'sub' => 'Transforming youth since 2002', 'sub_fr' => 'Au service des jeunes depuis 2002'],
                    ];
                    foreach ($statsData as $idx => $st):
                        $label = $isFr ? ($st['label_fr'] ?? $st['label']) : $st['label'];
                        $sub = $isFr ? ($st['sub_fr'] ?? $st['sub']) : $st['sub'];
                    ?>
                    <div class="col-6 col-lg-3 <?php echo $idx < 3 ? 'border-end-lg' : ''; ?>">
                        <div class="d-flex flex-column align-items-center px-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 52px; height: 52px; background-color: <?php echo $st['color']; ?>15; color: <?php echo $st['color']; ?>;">
                                <i class="bi <?php echo attr($st['icon']); ?> fs-4"></i>
                            </div>
                            <div class="display-6 fw-bold mb-0 lh-1" style="color: <?php echo $st['color']; ?>; font-family: 'Poppins', sans-serif;">
                                <?php echo e($st['number']); ?>
                            </div>
                            <div class="fw-bold text-dark mt-2" style="font-size: 0.95rem;">
                                <?php echo e($label); ?>
                            </div>
                            <div class="text-muted small mt-1 d-none d-sm-block" style="font-size: 0.78rem;">
                                <?php echo e($sub); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- 3. MISSION SPOTLIGHT / "WHO WE ARE & WHY WE EXIST" -->
<!-- ========================================================================= -->
<section class="py-5 bg-white position-relative overflow-hidden" style="padding-top: 5rem !important;">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <!-- Left Narrative -->
            <div class="col-lg-7">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold text-uppercase mb-3" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                    <i class="bi bi-heart-pulse-fill me-1 text-danger"></i>
                    <?php echo $isFr ? 'À Propos de Vision Jeunesse Nouvelle' : 'About Vision Jeunesse Nouvelle'; ?>
                </span>
                <h2 class="display-6 fw-bold text-dark mb-4 lh-sm">
                    <?php echo $isFr
                        ? 'Autonomiser les Jeunes Vulnérables pour Devenir les Bâtisseurs de Leur Avenir'
                        : 'Empowering Vulnerable Youth to Become Architects of Their Own Future'; ?>
                </h2>
                <p class="lead text-muted mb-4" style="line-height: 1.7;">
                    <?php echo $isFr
                        ? 'Fondée en 2002 à Gisenyi (District de Rubavu), Vision Jeunesse Nouvelle (VJN) est une organisation non gouvernementale rwandaise dédiée à l\'émancipation des jeunes vulnérables, des réfugiés et des communautés locales à travers la formation professionnelle, la paix, le sport et la culture.'
                        : 'Founded in 2002 in Gisenyi (Rubavu District), Vision Jeunesse Nouvelle (VJN) is a Rwandan non-profit organization dedicated to empowering vulnerable youth, refugee populations, and host communities through market-certified vocational education, peacebuilding, sports, and cultural entrepreneurship.'; ?>
                </p>

                <!-- 3 Pillars Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3 p-3 rounded-4 bg-light">
                            <div class="rounded-3 p-2 bg-primary text-white shadow-sm">
                                <i class="bi bi-tools fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1"><?php echo $isFr ? 'Formation Professionnelle (CFP)' : 'Accredited Vocational Trades'; ?></h6>
                                <p class="text-muted small mb-0"><?php echo $isFr ? 'Coupe-couture, électricité, menuiserie, arts culinaires.' : 'Tailoring, electrical, carpentry, culinary arts.'; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3 p-3 rounded-4 bg-light">
                            <div class="rounded-3 p-2 bg-success text-white shadow-sm">
                                <i class="bi bi-peace-fill fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1"><?php echo $isFr ? 'Paix & Cohésion Sociale' : 'Peacebuilding & Sports'; ?></h6>
                                <p class="text-muted small mb-0"><?php echo $isFr ? 'Tournois inter-camps, dialogue communautaire, réconciliation.' : 'Inter-camp championships, dialogue & youth cohesion.'; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3 p-3 rounded-4 bg-light">
                            <div class="rounded-3 p-2 bg-warning text-dark shadow-sm">
                                <i class="bi bi-cash-stack fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1"><?php echo $isFr ? 'Autonomie Économique' : 'Startup Kits & Cooperatives'; ?></h6>
                                <p class="text-muted small mb-0"><?php echo $isFr ? 'Trousses d\'outils de démarrage et coopératives de jeunes.' : 'Starter equipment and artisan micro-cooperatives.'; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3 p-3 rounded-4 bg-light">
                            <div class="rounded-3 p-2 bg-info text-white shadow-sm">
                                <i class="bi bi-camera-reels-fill fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1"><?php echo $isFr ? 'Studio & Entreprise Sociale' : 'Lamennais Creative Media'; ?></h6>
                                <p class="text-muted small mb-0"><?php echo $isFr ? 'Studio de musique, production vidéo et expression artistique.' : 'Professional audio/video studio and creative arts.'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo url('about'); ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm d-inline-flex align-items-center gap-2">
                        <span><?php echo $isFr ? 'Découvrir Notre Histoire' : 'Learn Our Story'; ?></span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="<?php echo url('staff'); ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                        <?php echo $isFr ? 'Notre Équipe & Leadership' : 'Meet Our Leadership'; ?>
                    </a>
                </div>
            </div>

            <!-- Right Visual Spotlight Card -->
            <div class="col-lg-5">
                <div class="position-relative">
                    <!-- Main Image with Rounded Frame -->
                    <div class="rounded-5 overflow-hidden shadow-lg border border-4 border-white position-relative" style="height: 480px;">
                        <img src="<?php echo media_url('assets/images/home-slider/educ.JPG'); ?>"
                             alt="VJN Vocational Apprentices"
                             class="w-100 h-100 object-fit-cover"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='<?php echo asset('images/hero/youth-1280.jpg'); ?>'">
                        <div class="position-absolute bottom-0 start-0 end-0 p-4" style="background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, transparent 100%);">
                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-2">Centre VJN Gisenyi</span>
                            <h5 class="text-white fw-bold mb-1"><?php echo $isFr ? 'Ateliers Pratiques d\'Apprentissage' : 'Hands-On Trade Apprenticeships'; ?></h5>
                            <p class="text-white-50 small mb-0"><?php echo $isFr ? 'Des formations adaptées aux demandes réelles du marché de l\'emploi.' : 'Aligning vocational curricula with real market opportunities.'; ?></p>
                        </div>
                    </div>

                    <!-- Floating Verified Data Card -->
                    <div class="position-absolute top-0 start-0 translate-middle-y bg-white rounded-4 p-3 shadow-lg border d-none d-sm-flex align-items-center gap-3 ms-4" style="max-width: 280px; z-index: 5;">
                        <div class="rounded-circle bg-success text-white p-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px;">
                            <i class="bi bi-graph-up-arrow fs-5"></i>
                        </div>
                        <div>
                            <div class="h5 fw-bold text-success mb-0">82% Emploi</div>
                            <div class="small text-muted" style="font-size: 0.75rem;">Diplômés en emploi ou en coopérative sous 6 mois</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 4. CORE FOCUS PROGRAMS ("OUR 5 PILLARS") -->
<!-- ========================================================================= -->
<?php if (!function_exists('page_section_hidden') || !page_section_hidden('home', 'programs_intro')): ?>
<section class="py-5 bg-light" id="programsSection">
    <div class="container py-lg-4">
        <!-- Section Header -->
        <div class="row align-items-end justify-content-between mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold text-uppercase mb-2" style="font-size: 0.8rem;">
                    <i class="bi bi-layers-fill me-1"></i>
                    <?php echo $isFr ? 'Nos Domaines d\'Intervention' : 'Core Focus Programs'; ?>
                </span>
                <h2 class="display-6 fw-bold text-dark mb-2">
                    <?php echo $isFr ? 'Des Réponses Concrètes aux Défis des Jeunes' : 'Targeted Programs Delivering Sustainable Impact'; ?>
                </h2>
                <p class="lead text-muted mb-0">
                    <?php echo $isFr
                        ? 'Cinq programmes complémentaires plus le Studio Lamennais comme entreprise sociale créative.'
                        : 'Five holistic pillars integrated with Lamennais Media & Studio as a creative social enterprise.'; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('programs'); ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                    <?php echo $isFr ? 'Tous les Programmes' : 'View All Programs'; ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <!-- Programs Grid -->
        <div class="row g-4">
            <?php
            $defaultPillars = [
                [
                    'slug' => 'vocational-training',
                    'title' => 'Vocational & Technical Education (VTC)',
                    'title_fr' => 'Formation Professionnelle & Métiers (CFP)',
                    'desc' => 'Market-aligned apprenticeships in tailoring, industrial carpentry, domestic electrical installation, and culinary hospitality with national trade certification.',
                    'desc_fr' => 'Apprentissages certifiés en coupe-couture, menuiserie, électricité et arts culinaires avec diplômes reconnus nationalement.',
                    'image' => 'assets/images/home-slider/educ.JPG',
                    'icon' => 'bi-tools',
                    'color' => '#0d47a1',
                    'badge' => 'Pillar 1'
                ],
                [
                    'slug' => 'sport-for-peace',
                    'title' => 'Sport for Peace & Youth Cohesion',
                    'title_fr' => 'Sport pour la Paix & Cohésion',
                    'desc' => 'Organizing regional inter-camp tournaments across Mahama, Kigali, and Western Rwanda, engaging 700+ young athletes in football, basketball, and unity building.',
                    'desc_fr' => 'Organisation de tournois sportifs régionaux rassemblant plus de 700 jeunes athlètes pour la paix, l\'esprit d\'équipe et l\'inclusion.',
                    'image' => 'assets/images/home-slider/sport.JPG',
                    'icon' => 'bi-trophy-fill',
                    'color' => '#16a34a',
                    'badge' => 'Pillar 2'
                ],
                [
                    'slug' => 'culture-and-arts',
                    'title' => 'Culture, Arts & Studio Lamennais',
                    'title_fr' => 'Culture, Arts & Studio Lamennais',
                    'desc' => 'Nurturing creative youth through traditional Rwandan dance troupes, music recording, and digital multimedia at Lamennais Media Studio social enterprise.',
                    'desc_fr' => 'Valorisation des talents artistiques, danses traditionnelles rwandaises et studio professionnel d\'enregistrement multimédia.',
                    'image' => 'assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg',
                    'icon' => 'bi-palette-fill',
                    'color' => '#9333ea',
                    'badge' => 'Pillar 3'
                ],
                [
                    'slug' => 'peacebuilding',
                    'title' => 'Peacebuilding & Mental Health Care',
                    'title_fr' => 'Consolidation de la Paix & Santé Mentale',
                    'desc' => 'Community dialogue, psychosocial trauma counseling, and youth conflict transformation clubs in refugee host communities.',
                    'desc_fr' => 'Dialogue communautaire, soutien psychosocial, écoute active et clubs de jeunes pour la réconciliation et la paix durable.',
                    'image' => 'assets/images/home-slider/peace.JPG',
                    'icon' => 'bi-peace-fill',
                    'color' => '#0d9488',
                    'badge' => 'Pillar 4'
                ],
                [
                    'slug' => 'economic-empowerment',
                    'title' => 'Economic Empowerment & Cooperatives',
                    'title_fr' => 'Autonomisation Économique & Épargne',
                    'desc' => 'Village savings and loan associations (VSLA), financial literacy, and starter toolkits enabling graduates to launch viable artisan micro-enterprises.',
                    'desc_fr' => 'Groupes d\'épargne et de crédit (AVEC), éducation financière et trousses d\'outils permettant de lancer des micro-entreprises viables.',
                    'image' => 'assets/images/home-slider/eco.JPG',
                    'icon' => 'bi-cash-coin',
                    'color' => '#d97706',
                    'badge' => 'Pillar 5'
                ],
                [
                    'slug' => 'youth-health',
                    'title' => 'Youth Health & Community Welfare',
                    'title_fr' => 'Santé des Jeunes & Bien-être',
                    'desc' => 'Promoting sexual and reproductive health rights (SRHR), hygiene awareness, and mutual health insurance access for vulnerable youth and families.',
                    'desc_fr' => 'Sensibilisation aux droits de santé reproductive, hygiène communautaire et facilitation d\'accès à l\'assurance maladie.',
                    'image' => 'assets/images/home/health.jpg',
                    'icon' => 'bi-heart-pulse-fill',
                    'color' => '#e11d48',
                    'badge' => 'Community Care'
                ],
            ];

            $pillarsToDisplay = !empty($featuredPrograms) ? array_map(function($p, $idx) use ($defaultPillars) {
                return [
                    'slug' => $p['slug'],
                    'title' => $p['title'],
                    'title_fr' => $p['title_fr'] ?? $p['title'],
                    'desc' => $p['short_description'] ?? ($defaultPillars[$idx % count($defaultPillars)]['desc']),
                    'desc_fr' => $p['description_fr'] ?? ($defaultPillars[$idx % count($defaultPillars)]['desc_fr']),
                    'image' => !empty($p['featured_image']) ? media_url($p['featured_image']) : media_url($defaultPillars[$idx % count($defaultPillars)]['image']),
                    'icon' => !empty($p['icon']) ? $p['icon'] : $defaultPillars[$idx % count($defaultPillars)]['icon'],
                    'color' => $defaultPillars[$idx % count($defaultPillars)]['color'],
                    'badge' => 'Pillar ' . ($idx + 1)
                ];
            }, $featuredPrograms, array_keys($featuredPrograms)) : $defaultPillars;

            foreach ($pillarsToDisplay as $pl):
                $pTitle = $isFr ? $pl['title_fr'] : $pl['title'];
                $pDesc = $isFr ? $pl['desc_fr'] : $pl['desc'];
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white hover-shadow transition d-flex flex-column">
                    <!-- Image with Badge -->
                    <div class="position-relative" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo attr($pl['image']); ?>"
                             alt="<?php echo attr($pTitle); ?>"
                             class="w-100 h-100 object-fit-cover transition-transform"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='<?php echo asset('images/hero/youth-1280.jpg'); ?>'">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge rounded-pill px-3 py-2 text-white shadow" style="background-color: <?php echo $pl['color']; ?>;">
                                <i class="bi <?php echo attr($pl['icon']); ?> me-1"></i> <?php echo e($pl['badge']); ?>
                            </span>
                        </div>
                    </div>
                    <!-- Body -->
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold text-dark mb-2"><?php echo e($pTitle); ?></h5>
                        <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">
                            <?php echo e(mb_strimwidth(strip_tags((string)$pDesc), 0, 140, '...')); ?>
                        </p>
                        <div class="mt-auto pt-2 border-top">
                            <a href="<?php echo url('programs/' . $pl['slug']); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1">
                                <span><?php echo $isFr ? 'En Savoir Plus' : 'Learn More'; ?></span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- 5. INTERACTIVE DONATION IMPACT TIERS (High-Converting NGO Standard) -->
<!-- ========================================================================= -->
<section class="py-5 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #061938 0%, #0a2e6b 100%);">
    <div class="container py-lg-4 position-relative" style="z-index: 2;">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-2" style="font-size: 0.8rem;">
                <i class="bi bi-heart-fill text-danger me-1"></i>
                <?php echo $isFr ? 'Faire un Don • Transformer des Vies' : 'Make a Donation • Change a Life'; ?>
            </span>
            <h2 class="display-6 fw-bold mb-3">
                <?php echo $isFr
                    ? 'Votre Générosité Finance Directement l\'Avenir d\'un Jeune'
                    : 'Your Generosity Directly Equips a Young Person with Lifelong Skills'; ?>
            </h2>
            <p class="lead text-white-50 mb-0">
                <?php echo $isFr
                    ? '100% de vos dons soutiennent les bourses d\'apprentissage, le matériel de formation et les soins de santé des jeunes vulnérables.'
                    : 'Every donation directly supports certified vocational apprenticeships, starter equipment kits, and youth welfare in Western Rwanda.'; ?>
            </p>
        </div>

        <!-- 4 Donation Tier Cards -->
        <div class="row g-4 justify-content-center mb-5">
            <!-- Tier 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 rounded-4 p-4 text-dark text-center bg-white shadow hover-shadow transition">
                    <span class="badge bg-light text-primary fw-bold text-uppercase rounded-pill py-2 px-3 mb-3 mx-auto" style="font-size: 0.75rem;">
                        <?php echo $isFr ? 'Trousses de Base' : 'Safety & Supplies'; ?>
                    </span>
                    <div class="h2 fw-bold text-primary mb-1">$25</div>
                    <div class="text-muted small mb-3">~ 30,000 RWF</div>
                    <p class="small text-muted flex-grow-1" style="line-height: 1.5;">
                        <?php echo $isFr ? 'Fournit les équipements de protection et les fournitures d\'atelier pour un apprenti tailleur ou menuisier.' : 'Provides protective safety gear and initial workshop training supplies for an apprentice.'; ?>
                    </p>
                    <a href="<?php echo url('donate?amount=25'); ?>" class="btn btn-outline-primary rounded-pill fw-bold w-100 mt-auto py-2">
                        <?php echo $isFr ? 'Donner $25' : 'Donate $25'; ?>
                    </a>
                </div>
            </div>

            <!-- Tier 2 (Highlighted) -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-2 border-warning rounded-4 p-4 text-dark text-center bg-white shadow-lg position-relative hover-shadow transition">
                    <span class="position-absolute top-0 start-50 translate-middle badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold shadow-sm">
                        <?php echo $isFr ? 'Le Plus Populaire' : 'Most Popular'; ?>
                    </span>
                    <span class="badge bg-light text-success fw-bold text-uppercase rounded-pill py-2 px-3 mb-3 mx-auto mt-2" style="font-size: 0.75rem;">
                        <?php echo $isFr ? 'Bourse d\'Études' : '1-Month Scholarship'; ?>
                    </span>
                    <div class="h2 fw-bold text-success mb-1">$50</div>
                    <div class="text-muted small mb-3">~ 60,000 RWF</div>
                    <p class="small text-muted flex-grow-1" style="line-height: 1.5;">
                        <?php echo $isFr ? 'Finance un mois complet de formation technique certifiée, matériel didactique et encadrement.' : 'Funds one full month of certified technical instruction, learning materials, and mentorship.'; ?>
                    </p>
                    <a href="<?php echo url('donate?amount=50'); ?>" class="btn btn-warning rounded-pill fw-bold text-dark w-100 mt-auto py-2 shadow-sm">
                        <?php echo $isFr ? 'Donner $50' : 'Donate $50'; ?>
                    </a>
                </div>
            </div>

            <!-- Tier 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 rounded-4 p-4 text-dark text-center bg-white shadow hover-shadow transition">
                    <span class="badge bg-light text-primary fw-bold text-uppercase rounded-pill py-2 px-3 mb-3 mx-auto" style="font-size: 0.75rem;">
                        <?php echo $isFr ? 'Kit d\'Installation' : 'Graduate Starter Kit'; ?>
                    </span>
                    <div class="h2 fw-bold text-primary mb-1">$100</div>
                    <div class="text-muted small mb-3">~ 120,000 RWF</div>
                    <p class="small text-muted flex-grow-1" style="line-height: 1.5;">
                        <?php echo $isFr ? 'Offre une machine à coudre ou une boîte à outils professionnelle permettant à un diplômé d\'ouvrir son atelier.' : 'Provides a sewing machine or professional toolset for a graduate to start an independent business.'; ?>
                    </p>
                    <a href="<?php echo url('donate?amount=100'); ?>" class="btn btn-outline-primary rounded-pill fw-bold w-100 mt-auto py-2">
                        <?php echo $isFr ? 'Donner $100' : 'Donate $100'; ?>
                    </a>
                </div>
            </div>

            <!-- Tier 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 rounded-4 p-4 text-dark text-center bg-white shadow hover-shadow transition">
                    <span class="badge bg-light text-secondary fw-bold text-uppercase rounded-pill py-2 px-3 mb-3 mx-auto" style="font-size: 0.75rem;">
                        <?php echo $isFr ? 'Montant Personnalisé' : 'Custom Contribution'; ?>
                    </span>
                    <div class="h2 fw-bold text-secondary mb-1"><?php echo $isFr ? 'Libre' : 'Custom'; ?></div>
                    <div class="text-muted small mb-3"><?php echo $isFr ? 'MoMo, Carte, Virement' : 'MoMo, Card, Bank'; ?></div>
                    <p class="small text-muted flex-grow-1" style="line-height: 1.5;">
                        <?php echo $isFr ? 'Soutenez les tournois sportifs de paix, les soins de santé ou les projets communautaires selon vos moyens.' : 'Choose any amount to support youth peace camps, athletics tournaments, or health assistance.'; ?>
                    </p>
                    <a href="<?php echo url('donate'); ?>" class="btn btn-outline-secondary rounded-pill fw-bold w-100 mt-auto py-2">
                        <?php echo $isFr ? 'Choisir un Montant' : 'Custom Donation'; ?>
                    </a>
                </div>
            </div>
        </div>

        <!-- Trust Note -->
        <div class="text-center text-white-50 small">
            <i class="bi bi-lock-fill text-warning me-1"></i>
            <?php echo $isFr
                ? 'Paiements sécurisés par Mobile Money (MTN / Airtel), Cartes Bancaires (Visa / Mastercard) ou PayPal.'
                : 'Secure online transactions via MTN MoMo, Airtel Money, Credit/Debit Cards, or PayPal.'; ?>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 6. GRADUATE SUCCESS STORY (Faces of Transformation) -->
<!-- ========================================================================= -->
<?php if (!function_exists('page_section_hidden') || !page_section_hidden('home', 'success_story')): ?>
<section class="py-5 bg-white border-bottom">
    <div class="container py-lg-4">
        <div class="card border-0 bg-light rounded-5 p-4 p-md-5 shadow-sm overflow-hidden position-relative">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-5 text-center">
                    <div class="position-relative d-inline-block">
                        <img src="<?php echo attr($successImage); ?>"
                             alt="<?php echo attr($successPick('author', 'Marie Claire M.', 'Marie Claire M.')); ?>"
                             class="rounded-4 shadow-lg object-fit-cover"
                             style="width: 100%; max-width: 380px; height: 340px;"
                             onerror="this.onerror=null; this.src='<?php echo asset('images/hero/youth-1280.jpg'); ?>'">
                        <div class="position-absolute bottom-0 start-50 translate-middle-x bg-primary text-white rounded-pill px-4 py-1 small fw-bold shadow mb-3 text-nowrap">
                            🎓 <?php echo e($successPick('photo_caption', 'Certified Graduate • Cohort 2026', 'Diplômée VJN • Promotion 2026')); ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold text-uppercase mb-3" style="font-size: 0.8rem;">
                        <i class="bi bi-star-fill text-warning me-1"></i>
                        <?php echo e($successPick('eyebrow', 'Story of Transformation', 'Témoignage de Réussite')); ?>
                    </span>
                    <h3 class="fw-bold mb-3">
                        <?php echo e($successPick('heading', '"From Apprentice Trainee to Workshop Owner"', '"De l\'Apprentissage à Propriétaire d\'Atelier"')); ?>
                    </h3>
                    <blockquote class="text-muted fst-italic lead mb-4" style="line-height: 1.8;">
                        <?php echo e($successPick('quote',
                            '"The training at VJN not only gave me industrial garment construction mastery, but also cooperative management skills and the confidence to launch my own workshop in Rubavu. Today, I employ two younger apprentice girls from my village."',
                            '« La formation au Centre VJN m\'a non seulement donné la maîtrise de la coupe-couture industrielle, mais aussi les compétences de gestion et la confiance nécessaires pour ouvrir mon propre atelier à Rubavu. Aujourd\'hui, j\'emploie deux jeunes apprenties issues de ma communauté. »')); ?>
                    </blockquote>
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <div class="fw-bold text-dark fs-5"><?php echo e($successPick('author', 'Marie Claire M.', 'Marie Claire M.')); ?></div>
                            <div class="text-muted small"><?php echo e($successPick('role', 'Artisan Tailor & Entrepreneur, VTC Graduate', 'Artisane Entrepreneure, Diplômée en Coupe-Couture VJN')); ?></div>
                        </div>
                        <a href="<?php echo url('stories'); ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                            <?php echo $isFr ? 'Lire Plus d\'Histoires' : 'More Success Stories'; ?> <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- 7. LATEST NEWS & FIELD STORIES -->
<!-- ========================================================================= -->
<?php if (!function_exists('page_section_hidden') || !page_section_hidden('home', 'news_intro')): ?>
<section class="py-5 bg-light">
    <div class="container py-lg-4">
        <div class="row align-items-end justify-content-between mb-5">
            <div class="col-lg-8">
                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill fw-semibold text-uppercase mb-2" style="font-size: 0.8rem;">
                    <i class="bi bi-newspaper me-1"></i>
                    <?php echo $isFr ? 'Actualités & Récits de Terrain' : 'Newsroom & Field Dispatches'; ?>
                </span>
                <h2 class="display-6 fw-bold text-dark mb-2">
                    <?php echo $isFr ? 'Les Dernières Nouvelles de Nos Actions' : 'Latest Stories from Our Communities'; ?>
                </h2>
                <p class="lead text-muted mb-0">
                    <?php echo $isFr
                        ? 'Découvrez nos initiatives récentes, diplômes et événements à travers le Rwanda.'
                        : 'Explore our latest project milestones, graduate stories, and community initiatives.'; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('news'); ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                    <?php echo $isFr ? 'Toutes les Actualités' : 'Browse All Stories'; ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <?php if (!empty($latestBlogs)): ?>
        <div class="row g-4">
            <?php foreach ($latestBlogs as $article):
                $articleImg = media_url($article['featured_image'] ?: 'assets/images/home-slider/sport.JPG');
                $articleUrl = url('news/' . $article['slug']);
                $articleExcerpt = $article['excerpt'] ? strip_tags((string)$article['excerpt']) : substr(strip_tags((string)$article['content']), 0, 130) . '...';
                $rawDate = !empty($article['published_at']) && $article['published_at'] !== '0000-00-00 00:00:00' ? $article['published_at'] : $article['created_at'];
            ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white hover-shadow transition d-flex flex-column">
                    <a href="<?php echo $articleUrl; ?>" class="d-block position-relative" style="height: 200px; overflow: hidden;">
                        <img src="<?php echo $articleImg; ?>"
                             alt="<?php echo attr($article['title']); ?>"
                             class="w-100 h-100 object-fit-cover transition-transform"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='<?php echo asset('images/hero/youth-1280.jpg'); ?>'">
                        <?php if (!empty($article['category_name'])): ?>
                            <span class="position-absolute top-0 start-0 m-3 badge bg-primary text-white rounded-pill px-3 py-1 shadow-sm small">
                                <?php echo e($article['category_name']); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center gap-2 text-muted small mb-2">
                            <span><i class="bi bi-calendar3 me-1"></i><?php echo e(localizedDate($rawDate, 'short', $lang)); ?></span>
                            <?php if (!empty($article['reading_time'])): ?>
                                <span>•</span>
                                <span><i class="bi bi-clock me-1"></i><?php echo (int)$article['reading_time']; ?> min</span>
                            <?php endif; ?>
                        </div>
                        <h5 class="fw-bold mb-2">
                            <a href="<?php echo $articleUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo e(mb_strimwidth($article['title'], 0, 75, '...')); ?>
                            </a>
                        </h5>
                        <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">
                            <?php echo e($articleExcerpt); ?>
                        </p>
                        <div class="mt-auto pt-2 border-top">
                            <a href="<?php echo $articleUrl; ?>" class="text-primary fw-semibold small text-decoration-none d-inline-flex align-items-center gap-1">
                                <span><?php echo $isFr ? 'Lire l\'Article' : 'Read Full Story'; ?></span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- 8. UPCOMING EVENTS & WORKSHOPS CALENDAR -->
<!-- ========================================================================= -->
<?php if (!empty($upcomingEvents) && (!function_exists('page_section_hidden') || !page_section_hidden('home', 'events_intro'))): ?>
<section class="py-5 bg-white border-top">
    <div class="container py-lg-4">
        <div class="row align-items-end justify-content-between mb-5">
            <div class="col-lg-8">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold text-uppercase mb-2" style="font-size: 0.8rem;">
                    <i class="bi bi-calendar-event-fill me-1"></i>
                    <?php echo $isFr ? 'Agenda Communautaire' : 'Community Calendar'; ?>
                </span>
                <h2 class="display-6 fw-bold text-dark mb-2">
                    <?php echo $isFr ? 'Prochains Événements & Ateliers' : 'Upcoming Gatherings, Seminars & Games'; ?>
                </h2>
                <p class="lead text-muted mb-0">
                    <?php echo $isFr
                        ? 'Participez à nos prochains sommets, ateliers de formation et célébrations.'
                        : 'Join our upcoming vocational graduations, peace dialogue forums, and athletic championships.'; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('events'); ?>" class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold">
                    <?php echo $isFr ? 'Tous les Événements' : 'Full Event Calendar'; ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($upcomingEvents as $ev):
                $dateObj = new DateTime($ev['event_date']);
                $imageUrl = !empty($ev['featured_image']) ? media_url($ev['featured_image']) : media_url('assets/images/home-slider/sport.JPG');
                $detailUrl = url('events/' . ($ev['slug'] ?: $ev['id']));
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white hover-shadow transition d-flex flex-column">
                    <div class="position-relative" style="height: 180px;">
                        <img src="<?php echo attr($imageUrl); ?>"
                             alt="<?php echo attr($ev['title']); ?>"
                             class="w-100 h-100 object-fit-cover"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='<?php echo asset('images/hero/youth-1280.jpg'); ?>'">
                        <div class="position-absolute top-0 start-0 m-3 bg-white text-dark rounded-4 px-3 py-2 text-center shadow">
                            <div class="small fw-bold text-primary text-uppercase" style="font-size: 0.72rem;"><?php echo e(localizedDate($ev['event_date'], 'month', $lang)); ?></div>
                            <div class="h4 fw-bold mb-0 lh-1"><?php echo $dateObj->format('d'); ?></div>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <div class="text-muted small mb-2">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                            <?php echo e($ev['venue'] ?: ($ev['location'] ?: 'Gisenyi, Rubavu')); ?>
                        </div>
                        <h5 class="fw-bold mb-2">
                            <a href="<?php echo $detailUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo e($ev['title']); ?>
                            </a>
                        </h5>
                        <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.5;">
                            <?php echo e(mb_strimwidth(strip_tags((string)$ev['description']), 0, 110, '...')); ?>
                        </p>
                        <div class="mt-auto pt-2 border-top">
                            <a href="<?php echo $detailUrl; ?>" class="btn btn-outline-success btn-sm rounded-pill w-100 fw-semibold py-2">
                                <?php echo $isFr ? 'Détails & Inscription' : 'View Details & RSVP'; ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- 9. PHOTO STORIES FROM THE FIELD (Visual Gallery Highlights) -->
<!-- ========================================================================= -->
<?php if (!empty($recentGalleryAlbums) && (!function_exists('page_section_hidden') || !page_section_hidden('home', 'gallery_intro'))): ?>
<section class="py-5 bg-light border-top">
    <div class="container py-lg-4">
        <div class="row align-items-end justify-content-between mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold text-uppercase mb-2" style="font-size: 0.8rem;">
                    <i class="bi bi-camera-fill me-1"></i>
                    <?php echo $isFr ? 'Récits en Images' : 'Photo Stories from the Field'; ?>
                </span>
                <h2 class="display-6 fw-bold text-dark mb-2">
                    <?php echo $isFr ? 'Moments d\'Impact sur le Terrain' : 'Moments of Action, Dignity & Hope'; ?>
                </h2>
                <p class="lead text-muted mb-0">
                    <?php echo $isFr
                        ? 'Découvrez en images la transformation des jeunes et de nos communautés à travers le Rwanda.'
                        : 'Visual journeys of young people mastering certified skills, building peace, and forging futures.'; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('gallery'); ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                    <?php echo $isFr ? 'Explorer Toute la Galerie' : 'View Full Photo Gallery'; ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($recentGalleryAlbums as $gal):
                $gCover = !empty($gal['cover_thumbnail']) ? media_url($gal['cover_thumbnail']) : (!empty($gal['cover_url']) ? media_url($gal['cover_url']) : asset('images/hero/youth-1280.jpg'));
                $gUrl = url('gallery/' . $gal['slug']);
                $gDate = !empty($gal['album_date']) ? localizedDate($gal['album_date'], 'month_year', $lang) : '';
            ?>
            <div class="col-6 col-md-3">
                <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white hover-shadow transition">
                    <a href="<?php echo $gUrl; ?>" class="d-block position-relative" style="aspect-ratio: 4/3; overflow: hidden; background: #e2e8f0;">
                        <img src="<?php echo attr($gCover); ?>"
                             alt="<?php echo attr($gal['title']); ?>"
                             class="w-100 h-100 object-fit-cover transition-transform"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='<?php echo asset('images/hero/youth-1280.jpg'); ?>'">
                        <?php if (!empty($gal['category'])): ?>
                            <span class="position-absolute top-0 start-0 m-2 badge bg-white text-dark shadow-sm rounded-pill px-2 py-1 small"><?php echo e($gal['category']); ?></span>
                        <?php endif; ?>
                        <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75 text-white rounded-pill px-2 py-1 small">
                            <i class="bi bi-images me-1"></i><?php echo (int)($gal['photo_count'] ?? 1); ?>
                        </span>
                    </a>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h6 class="fw-bold text-dark mb-1 lh-sm" style="font-size: 0.92rem;">
                            <a href="<?php echo $gUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo e(mb_strimwidth($gal['title'], 0, 50, '...')); ?>
                            </a>
                        </h6>
                        <div class="mt-auto pt-2 d-flex justify-content-between align-items-center small text-muted">
                            <span><?php echo $gDate; ?></span>
                            <a href="<?php echo $gUrl; ?>" class="text-primary fw-semibold text-decoration-none">
                                <?php echo $isFr ? 'Voir' : 'View'; ?> &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- 10. INSTITUTIONAL PARTNERS & DONORS TRUST SECTION -->
<!-- ========================================================================= -->
<?php if (!function_exists('page_section_hidden') || !page_section_hidden('home', 'partners_intro')): ?>
<section class="py-5 bg-white border-top">
    <div class="container py-lg-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill fw-semibold text-uppercase mb-2" style="font-size: 0.8rem;">
                <?php echo $isFr ? 'Nos Partenaires Institutionnels' : 'Institutional Alliances & Donors'; ?>
            </span>
            <h2 class="display-6 fw-bold mb-2">
                <?php echo $isFr ? 'Ils Nous Font Confiance au Service des Jeunes' : 'Supported by Leading National & Global Partners'; ?>
            </h2>
            <p class="text-muted mb-0">
                <?php echo $isFr
                    ? 'Nous collaborons avec des institutions engagées pour le développement durable et l\'émancipation de la jeunesse.'
                    : 'We collaborate with national ministries, UNHCR, and international organizations committed to sustainable youth development.'; ?>
            </p>
        </div>

        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-3 align-items-center justify-content-center">
            <?php foreach ($featuredPartners as $pt):
                $hasLogo = !empty($pt['logo']) && file_exists(PUBLIC_DIR . '/assets/images/partners/' . $pt['logo']);
                $logoUrl = $hasLogo ? asset('images/partners/' . rawurlencode($pt['logo'])) : null;
            ?>
            <div class="col text-center">
                <a href="<?php echo url('partners'); ?>" class="d-flex align-items-center justify-content-center p-3 rounded-4 bg-light border hover-shadow transition text-decoration-none" style="height: 100px;">
                    <?php if ($logoUrl): ?>
                        <img src="<?php echo attr($logoUrl); ?>" alt="<?php echo attr($pt['name']); ?>" style="max-height: 55px; max-width: 90%; object-fit: contain; filter: grayscale(100%); opacity: 0.75; transition: all 0.3s ease;" onmouseover="this.style.filter='none'; this.style.opacity='1';" onmouseout="this.style.filter='grayscale(100%)'; this.style.opacity='0.75';">
                    <?php else: ?>
                        <span class="small fw-bold text-muted"><?php echo e($pt['name']); ?></span>
                    <?php endif; ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="<?php echo url('partners'); ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                <?php echo $isFr ? 'Découvrir Tous Nos Partenaires' : 'Explore All Partners & Donors'; ?> <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- 11. HIGH-IMPACT FINAL CALL TO ACTION BANNER -->
<!-- ========================================================================= -->
<section class="py-5 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #0d47a1 0%, #00695c 100%);">
    <div class="container position-relative py-4" style="z-index: 2;">
        <div class="row align-items-center g-4 justify-content-between">
            <div class="col-lg-8">
                <span class="badge bg-white text-primary px-3 py-1 rounded-pill fw-bold text-uppercase mb-2" style="font-size: 0.78rem;">
                    <?php echo $isFr ? 'Rejoignez le Mouvement' : 'Join the Movement'; ?>
                </span>
                <h2 class="display-5 fw-bold mb-3">
                    <?php echo $isFr ? 'Prêt à Transformer la Vie des Jeunes au Rwanda ?' : 'Ready to Transform Young Lives in Rwanda?'; ?>
                </h2>
                <p class="lead text-white-50 mb-0" style="line-height: 1.7;">
                    <?php echo $isFr
                        ? 'Que ce soit par un don, un partenariat institutionnel ou du bénévolat, chaque contribution crée un impact durable pour la jeunesse rwandaise.'
                        : 'Whether through a donation, an institutional partnership, or volunteering your expertise, your support equips vulnerable youth with dignity and livelihood skills.'; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-column flex-sm-row flex-lg-column gap-3 justify-content-lg-end">
                    <a href="<?php echo url('donate'); ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-4 py-3 shadow hover-lift" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none;">
                        <i class="bi bi-heart-fill text-danger me-2"></i>
                        <span><?php echo $isFr ? 'Faire un Don Maintenant' : 'Make a Donation Now'; ?></span>
                    </a>
                    <a href="<?php echo url('contact'); ?>" class="btn btn-outline-light btn-lg rounded-pill fw-semibold px-4 py-3">
                        <?php echo $isFr ? 'Nous Contacter' : 'Partner / Contact Us'; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Additional Modern Styles for NGO Homepage -->
<style>
.transition-transform {
    transition: transform 0.4s ease;
}
.card:hover .transition-transform {
    transform: scale(1.05);
}
.hover-shadow {
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.hover-shadow:hover {
    box-shadow: 0 16px 32px -8px rgba(0, 0, 0, 0.12) !important;
    transform: translateY(-4px);
}
.hover-primary:hover {
    color: #0d47a1 !important;
}
@media (min-width: 992px) {
    .border-end-lg {
        border-right: 1px solid #e2e8f0;
    }
}
</style>

<?php
require_once INCLUDES_DIR . '/footer.php';
?>
