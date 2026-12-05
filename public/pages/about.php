<?php
/**
 * About Page - Vision Jeunesse Nouvelle
 * Premium, modern, interactive about page showcasing VJN's story, mission, vision, core values, pillars, timeline, leadership, and impact.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

$pageTitle = $isFr 
    ? 'À Propos de Nous - Vision Jeunesse Nouvelle | 20+ Ans d\'Impact au Rwanda' 
    : 'About Us - Vision Jeunesse Nouvelle | 20+ Years of Youth Impact in Rwanda';

$pageDescription = $isFr
    ? 'Découvrez l\'histoire, la mission, la vision, les valeurs fondamentales, les piliers stratégiques et l\'équipe dirigeante de Vision Jeunesse Nouvelle (VJN) à Rubavu, Rwanda.'
    : 'Discover the story, mission, vision, core values, strategic pillars, and leadership team of Vision Jeunesse Nouvelle (VJN) empowering youth in Rubavu, Rwanda.';

// Fetch dynamic data for partners and senior leadership
$seniorTeam = StaffRepository::getLeadership();
if (empty($seniorTeam)) {
    $seniorTeam = array_slice(StaffRepository::getPublicDirectory(), 0, 4);
}
$featuredPartners = PartnerRepository::getFeatured(10);

// Editable copy — Admin → Pages → About. Each lookup falls back to the
// original hardcoded copy below if the section is missing or hidden.
$aboutHero        = page_section('about', 'hero');
$aboutStats       = page_section('about', 'stats');
$aboutStatsRows   = $aboutStats ? PageSectionRepository::getStats($aboutStats['_id']) : [];
$aboutIntro       = page_section('about', 'introduction');
$aboutMission     = page_section('about', 'mission_vision');
$aboutValues      = page_section('about', 'values');
$aboutApproach    = page_section('about', 'approach');
$aboutPartnersCta = page_section('about', 'partners_cta');
$aboutLocation    = page_section('about', 'location');
$aboutCta         = page_section('about', 'cta');

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('about', $pageTitle, $pageDescription);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<!-- Custom In-Page Styling for Premium Polish & Micro-Interactions -->
<style>
.about-hero-section {
    background: linear-gradient(135deg, #092047 0%, #0d47a1 45%, #00695c 100%);
    position: relative;
    overflow: hidden;
    color: #ffffff;
}
.about-hero-pattern {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1.5px, transparent 1.5px);
    background-size: 28px 28px;
    opacity: 0.6;
    pointer-events: none;
}
.about-hero-glow {
    position: absolute;
    width: 600px;
    height: 600px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(0, 212, 255, 0.18) 0%, rgba(13, 71, 161, 0) 70%);
    top: -150px;
    right: -100px;
    filter: blur(40px);
    pointer-events: none;
}
.glass-stat-chip {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 100px;
    padding: 8px 18px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    color: #ffffff;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}
.pillar-card {
    border-radius: 1.25rem;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
}
.pillar-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 35px -10px rgba(13, 71, 161, 0.15);
    border-color: #93c5fd;
}
.pillar-icon-box {
    width: 64px;
    height: 64px;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.85rem;
    margin-bottom: 1.25rem;
    transition: transform 0.3s ease;
}
.pillar-card:hover .pillar-icon-box {
    transform: scale(1.1) rotate(4deg);
}
.timeline-stepper {
    position: relative;
    padding-left: 2.5rem;
}
.timeline-stepper::before {
    content: '';
    position: absolute;
    top: 15px;
    bottom: 15px;
    left: 17px;
    width: 3px;
    background: linear-gradient(180deg, #0d47a1 0%, #00897b 100%);
    border-radius: 3px;
}
.timeline-item {
    position: relative;
    margin-bottom: 2.75rem;
}
.timeline-item:last-child {
    margin-bottom: 0;
}
.timeline-marker {
    position: absolute;
    left: -2.5rem;
    top: 0;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #0d47a1;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    box-shadow: 0 0 0 6px rgba(13, 71, 161, 0.15);
    z-index: 2;
}
.value-card {
    border-radius: 1.25rem;
    background: #ffffff;
    border: 1px solid #eef2f6;
    padding: 2rem 1.75rem;
    height: 100%;
    position: relative;
    transition: all 0.3s ease;
}
.value-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.07);
    border-color: #cbd5e1;
}
.impact-badge-counter {
    background: #ffffff;
    border-radius: 1.25rem;
    padding: 2rem 1.5rem;
    border: 1px solid #edf2f7;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
    transition: all 0.3s ease;
}
.impact-badge-counter:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 32px rgba(13, 71, 161, 0.08);
}
.quote-banner {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    border-radius: 1.5rem;
    color: #ffffff;
    position: relative;
    overflow: hidden;
}
.leadership-avatar-img {
    width: 100%;
    height: 280px;
    object-fit: cover;
    object-position: center top;
    transition: transform 0.4s ease;
}
.leadership-card:hover .leadership-avatar-img {
    transform: scale(1.04);
}
</style>

<!-- 1. Hero Section -->
<?php if (!page_section_hidden('about', 'hero')): ?>
<section class="about-hero-section py-5">
    <div class="about-hero-pattern"></div>
    <div class="about-hero-glow"></div>
    
    <div class="container position-relative py-lg-5 my-3" style="z-index: 3;">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb breadcrumb-light mb-0">
                <li class="breadcrumb-item"><a href="<?php echo url('/'); ?>" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i><?php echo $isFr ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item active text-white fw-semibold" aria-current="page"><?php echo $isFr ? 'À Propos de Nous' : 'About Vision Jeunesse Nouvelle'; ?></li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-shield-check me-1"></i>
                        <?php echo $isFr
                            ? e($aboutHero['eyebrow_fr'] ?? $aboutHero['eyebrow'] ?? 'ONG Enregistrée au Rwanda (RGB)')
                            : e($aboutHero['eyebrow'] ?? 'Official Registered Youth NGO (RGB)'); ?>
                    </span>
                    <span class="glass-stat-chip">
                        <i class="bi bi-geo-alt-fill text-danger"></i> Rubavu, Western Province
                    </span>
                </div>

                <h1 class="display-3 fw-bold mb-4 text-white lh-sm">
                    <?php echo $isFr
                        ? e($aboutHero['heading_fr'] ?? $aboutHero['heading'] ?? 'Donner des Ailes à la Jeunesse Rwandaise')
                        : e($aboutHero['heading'] ?? 'Igniting the Power & Potential of Rwandan Youth'); ?>
                </h1>

                <p class="lead text-white-50 mb-4 fs-5 pe-lg-4 lh-base">
                    <?php echo $isFr
                        ? e($aboutHero['description_fr'] ?? $aboutHero['description'] ?? 'Depuis plus de deux décennies, Vision Jeunesse Nouvelle (VJN) façonne un avenir prometteur pour des milliers de jeunes à travers la formation professionnelle, la paix, la santé intégrale, le sport et l\'entrepreneuriat.')
                        : e($aboutHero['description'] ?? 'For over two decades, Vision Jeunesse Nouvelle (VJN) has pioneered transformative youth empowerment in Rwanda through technical skills training, peacebuilding, reproductive healthcare, athletics, and social entrepreneurship.'); ?>
                </p>

                <div class="d-flex flex-wrap gap-3 pt-2">
                    <a href="<?php echo attr($aboutHero['primary_url'] ?? '#our-story'); ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-4 shadow">
                        <i class="bi bi-compass me-2"></i><?php echo $isFr
                            ? e($aboutHero['primary_text_fr'] ?? $aboutHero['primary_text'] ?? 'Découvrir Notre Histoire')
                            : e($aboutHero['primary_text'] ?? 'Explore Our Story'); ?>
                    </a>
                    <a href="<?php echo url($aboutHero['secondary_url'] ?? 'programs'); ?>" class="btn btn-outline-light btn-lg rounded-pill fw-semibold px-4">
                        <i class="bi bi-grid-fill me-2"></i><?php echo $isFr
                            ? e($aboutHero['secondary_text_fr'] ?? $aboutHero['secondary_text'] ?? 'Nos 5 Programmes')
                            : e($aboutHero['secondary_text'] ?? 'Our 5 Focus Areas'); ?>
                    </a>
                    <a href="<?php echo url('publications'); ?>" class="btn btn-light bg-opacity-20 text-white btn-lg rounded-pill fw-semibold px-3 border-0">
                        <i class="bi bi-file-earmark-pdf me-1"></i> <?php echo $isFr ? 'Rapports Annuels' : 'Annual Reports'; ?>
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="position-relative">
                    <!-- Layered Image Showcase -->
                    <div class="rounded-4 overflow-hidden shadow-lg border border-white border-opacity-25 position-relative" style="height: 420px;">
                        <img src="<?php echo asset('images/home-slider/meet.JPG'); ?>" 
                             alt="Vision Jeunesse Nouvelle Community Engagement" 
                             class="w-100 h-100 object-fit-cover">
                        <div class="position-absolute bottom-0 start-0 end-0 p-4 bg-gradient" style="background: linear-gradient(0deg, rgba(9, 32, 71, 0.95) 0%, transparent 100%);">
                            <span class="badge bg-success rounded-pill px-3 py-1 mb-2 fw-semibold">
                                <i class="bi bi-people-fill me-1"></i> Grassroots Impact
                            </span>
                            <h5 class="text-white fw-bold mb-1"><?php echo $isFr ? 'Centre d\'Excellence pour la Jeunesse' : 'Community Youth Hub & Academy'; ?></h5>
                            <small class="text-white-50"><?php echo $isFr ? 'Basé à Gisenyi / Rubavu au bord du Lac Kivu' : 'Based in Gisenyi / Rubavu on the shores of Lake Kivu'; ?></small>
                        </div>
                    </div>

                    <!-- Floating Metric Floating Card -->
                    <div class="position-absolute top-0 start-0 translate-middle-x ms-4 mt-n3 d-none d-md-block" style="z-index: 4;">
                        <div class="bg-white text-dark p-3 rounded-4 shadow-lg border d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle fs-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                                <i class="bi bi-calendar-check-fill"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-4 text-primary lh-1">2002</div>
                                <div class="small text-muted fw-semibold"><?php echo $isFr ? 'Fondation Officielle' : 'Year Established'; ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="position-absolute bottom-0 end-0 translate-middle-x me-n4 mb-n3 d-none d-md-block" style="z-index: 4;">
                        <div class="bg-white text-dark p-3 rounded-4 shadow-lg border d-flex align-items-center gap-3">
                            <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle fs-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-4 text-success lh-1">15,000+</div>
                                <div class="small text-muted fw-semibold"><?php echo $isFr ? 'Diplômés TVET' : 'Certified Graduates'; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php endif; ?>

<!-- 2. Fast Key Stats Ribbon -->
<?php if (!page_section_hidden('about', 'stats')): ?>
<section class="py-4 bg-white border-bottom shadow-sm position-relative" style="z-index: 5;">
    <div class="container">
        <?php
        // Falls back to the original fixed four if the stats section has no
        // rows yet (e.g. right after a fresh install, before seeding).
        $statsToShow = $aboutStatsRows ?: [
            ['number' => '15,000+', 'label' => 'Youth Empowered', 'label_fr' => 'Jeunes Autonomisés'],
            ['number' => '85%+', 'label' => 'Employment / Enterprise Rate', 'label_fr' => "Taux d'Emploi Post-Formation"],
            ['number' => '45+', 'label' => 'Staff & Field Instructors', 'label_fr' => 'Éducateurs & Formateurs'],
            ['number' => '20+', 'label' => 'Years of Trust & Service', 'label_fr' => "Ans d'Excellence"],
        ];
        $statColors = ['primary', 'success', 'warning', 'info'];
        $statCount = count($statsToShow);
        ?>
        <div class="row g-4 text-center">
            <?php foreach ($statsToShow as $i => $stat): ?>
            <div class="col-6 col-md-3<?php echo $i < $statCount - 1 ? ' border-end-md' : ''; ?>">
                <div class="p-2">
                    <div class="display-6 fw-bold text-<?php echo $statColors[$i % count($statColors)]; ?> mb-1"><?php echo e($stat['number']); ?></div>
                    <div class="text-muted small fw-semibold text-uppercase tracking-wider">
                        <?php echo $isFr ? e($stat['label_fr'] ?: $stat['label']) : e($stat['label']); ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php endif; ?>

<!-- 3. Who We Are & Our Story -->
<?php if (!page_section_hidden('about', 'introduction')): ?>
<section class="py-5 bg-light" id="our-story">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-3">
                    <i class="bi bi-book-half me-1"></i>
                    <?php echo $isFr
                        ? e($aboutIntro['eyebrow_fr'] ?? $aboutIntro['eyebrow'] ?? 'Notre Parcours & Origine')
                        : e($aboutIntro['eyebrow'] ?? 'Our Roots & Heritage'); ?>
                </span>
                <h2 class="display-5 fw-bold mb-4 text-dark lh-sm">
                    <?php echo $isFr
                        ? e($aboutIntro['heading_fr'] ?? $aboutIntro['heading'] ?? 'Une Réponse Concrète aux Défis de la Jeunesse au Rwanda')
                        : e($aboutIntro['heading'] ?? 'A Purpose-Driven Response to Youth Vulnerability in Rwanda'); ?>
                </h2>

                <div class="text-muted about-rich-copy" style="line-height: 1.8;">
                    <?php
                    $introDefault = '<p class="lead text-primary fw-semibold mb-3">Vision Jeunesse Nouvelle was established to rebuild social fabric, create job-ready skills, and provide vulnerable youth with dignity, hope, and marketable livelihoods.</p>'
                        . '<p class="mb-3">Initiated through the visionary leadership of the Brothers of Christian Instruction (FIC) alongside grassroots and international partners, Vision Jeunesse Nouvelle began with modest carpentry and literacy workshops in Rubavu. Today, it has grown into an accredited institution celebrated by the Rwanda Governance Board (RGB), TVET authorities, and international development agencies.</p>'
                        . '<p class="mb-0">Our 360-degree holistic approach blends market-driven vocational certifications with adolescent health, psychosocial healing, sportsmanship, and micro-savings cooperatives (VSLAs) ensuring lifelong self-reliance.</p>';
                    $introDefaultFr = '<p class="lead text-primary fw-semibold mb-3">Vision Jeunesse Nouvelle a été créée au lendemain des bouleversements socio-économiques pour offrir aux jeunes un refuge d\'apprentissage, de paix et d\'autonomie.</p>'
                        . '<p class="mb-3">Initiée par la congrégation des Frères de l\'Instruction Chrétienne (FIC) avec les partenaires locaux et internationaux, Vision Jeunesse Nouvelle a débuté avec des ateliers modestes d\'alphabétisation et d\'apprentissage manuel à Rubavu. Aujourd\'hui, notre organisation est devenue une référence nationale reconnue par le Rwanda Governance Board (RGB) et le Ministère de l\'Éducation.</p>'
                        . '<p class="mb-0">Notre approche holistique 360° intègre simultanément le savoir-faire technique, la santé mentale et reproductive, l\'expression artistique, la cohésion communautaire et l\'accès aux micro-financements coopératifs.</p>';
                    echo $isFr
                        ? ($aboutIntro['body_html_fr'] ?? $aboutIntro['body_html'] ?? $introDefaultFr)
                        : ($aboutIntro['body_html'] ?? $introDefault);
                    ?>
                </div>

                <div class="row g-3 pt-2">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3 p-3 bg-white rounded-3 shadow-sm border">
                            <i class="bi bi-check-circle-fill text-success fs-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0"><?php echo $isFr ? 'Accréditation TVET' : 'Accredited TVET'; ?></h6>
                                <small class="text-muted"><?php echo $isFr ? 'Diplômes reconnus par l\'État' : 'Certified national diplomas'; ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-3 p-3 bg-white rounded-3 shadow-sm border">
                            <i class="bi bi-gender-ambiguous text-primary fs-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0"><?php echo $isFr ? 'Inclusion & Genre' : 'Gender Inclusion'; ?></h6>
                                <small class="text-muted"><?php echo $isFr ? 'Priorité aux mères adolescentes' : 'Empowering young mothers'; ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="rounded-4 overflow-hidden shadow-sm mb-3" style="height: 260px;">
                            <img src="<?php echo asset('images/home/graduation.jpg'); ?>" 
                                 alt="Vision Jeunesse Nouvelle Graduation" 
                                 class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="rounded-4 overflow-hidden shadow-sm" style="height: 190px;">
                            <img src="<?php echo asset('images/home/teenmothers.jpg'); ?>" 
                                 alt="Teen Mothers Program" 
                                 class="w-100 h-100 object-fit-cover">
                        </div>
                    </div>
                    <div class="col-6 pt-lg-4">
                        <div class="rounded-4 overflow-hidden shadow-sm mb-3" style="height: 190px;">
                            <img src="<?php echo asset('images/home-slider/peace.jpg'); ?>" 
                                 alt="Peacebuilding Workshop" 
                                 class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="rounded-4 overflow-hidden shadow-sm" style="height: 260px;">
                            <img src="<?php echo asset('images/home/mechanics.JPG'); ?>" 
                                 alt="Vocational Training" 
                                 class="w-100 h-100 object-fit-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php endif; ?>

<!-- 4. Vision, Mission & Core Values (Interactive Cards) -->
<section class="py-5 bg-white">
    <div class="container py-lg-4">
        <?php if (!page_section_hidden('about', 'mission_vision')): ?>
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-compass me-1"></i>
                <?php echo $isFr
                    ? e($aboutMission['eyebrow_fr'] ?? $aboutMission['eyebrow'] ?? 'Notre Boussole')
                    : e($aboutMission['eyebrow'] ?? 'Our Guiding Principles'); ?>
            </span>
            <h2 class="display-5 fw-bold text-dark mb-3">
                <?php echo $isFr
                    ? e($aboutMission['heading_fr'] ?? $aboutMission['heading'] ?? 'Mission, Vision & Valeurs Fondamentales')
                    : e($aboutMission['heading'] ?? 'Mission, Vision & Core Values'); ?>
            </h2>
            <p class="text-muted fs-5">
                <?php echo $isFr
                    ? 'Les piliers éthiques et stratégiques officiels qui animent chacune de nos actions quotidiennes.'
                    : 'The official ethical and strategic principles anchoring our actions across Rwanda.'; ?>
            </p>
        </div>

        <!-- Vision & Mission Hero Cards -->
        <div class="row g-4 mb-5">
            <!-- Vision -->
            <div class="col-lg-6">
                <div class="p-4 p-md-5 rounded-4 h-100 text-white position-relative overflow-hidden shadow" style="background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);">
                    <div class="position-absolute end-0 bottom-0 opacity-10 p-3">
                        <i class="bi bi-eye" style="font-size: 10rem;"></i>
                    </div>
                    <div class="d-inline-flex align-items-center justify-content-center bg-white text-primary rounded-circle mb-4 shadow" style="width: 64px; height: 64px; font-size: 1.75rem;">
                        <i class="bi bi-eye-fill"></i>
                    </div>
                    <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold mb-3 d-inline-block">
                        <?php echo $isFr ? 'NOTRE VISION' : 'OUR VISION'; ?>
                    </span>
                    <h3 class="fw-bold mb-3">
                        <?php echo $isFr
                            ? e($aboutMission['vision_heading_fr'] ?? $aboutMission['vision_heading'] ?? 'Notre Vision')
                            : e($aboutMission['vision_heading'] ?? 'Our Vision'); ?>
                    </h3>
                    <div class="text-white fs-5 mb-0" style="line-height: 1.7;">
                        <?php echo $isFr
                            ? ($aboutMission['vision_body_fr'] ?? $aboutMission['vision_body'] ?? '<p>La jeunesse rwandaise est renouvelée physiquement, moralement et spirituellement, et est productive et dynamique pour un avenir meilleur.</p>')
                            : ($aboutMission['vision_body'] ?? '<p>Rwandan youth are physically, morally, spiritually renewed and are productive and dynamic for a better future.</p>'); ?>
                    </div>
                </div>
            </div>

            <!-- Mission -->
            <div class="col-lg-6">
                <div class="p-4 p-md-5 rounded-4 h-100 text-white position-relative overflow-hidden shadow" style="background: linear-gradient(135deg, #004d40 0%, #00897b 100%);">
                    <div class="position-absolute end-0 bottom-0 opacity-10 p-3">
                        <i class="bi bi-bullseye" style="font-size: 10rem;"></i>
                    </div>
                    <div class="d-inline-flex align-items-center justify-content-center bg-white text-success rounded-circle mb-4 shadow" style="width: 64px; height: 64px; font-size: 1.75rem;">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <span class="badge bg-white text-success rounded-pill px-3 py-1 fw-bold mb-3 d-inline-block">
                        <?php echo $isFr ? 'NOTRE MISSION' : 'OUR MISSION'; ?>
                    </span>
                    <h3 class="fw-bold mb-3">
                        <?php echo $isFr
                            ? e($aboutMission['mission_heading_fr'] ?? $aboutMission['mission_heading'] ?? 'Notre Mission')
                            : e($aboutMission['mission_heading'] ?? 'Our Mission'); ?>
                    </h3>
                    <div class="text-white fs-5 mb-0" style="line-height: 1.7;">
                        <?php echo $isFr
                            ? ($aboutMission['mission_body_fr'] ?? $aboutMission['mission_body'] ?? '<p>La mission de Vision Jeunesse Nouvelle est de développer les talents et les capacités des jeunes tout en promouvant des valeurs positives et spirituelles pour leur implication active dans le développement socio-économique durable.</p>')
                            : ($aboutMission['mission_body'] ?? '<p>The mission of Vision Jeunesse Nouvelle is to develop the talents and capacities of young people while promoting positive and spiritual values for their active involvement in sustainable socio-economic development.</p>'); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!page_section_hidden('about', 'values')): ?>
        <!-- 5 Core Values Grid -->
        <h4 class="fw-bold text-center mb-4 text-dark">
            <i class="bi bi-gem text-warning me-2"></i>
            <?php echo $isFr
                ? e($aboutValues['heading_fr'] ?? $aboutValues['heading'] ?? 'Nos 5 Valeurs Fondamentales')
                : e($aboutValues['heading'] ?? 'Our 5 Core Values'); ?>
        </h4>

        <div class="row g-4 justify-content-center">
            <!-- 1. Integrity and transparency -->
            <div class="col-md-6 col-lg-4">
                <div class="value-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-4 bg-primary bg-opacity-10 text-primary fs-3">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5 class="fw-bold mb-0"><?php echo $isFr ? 'Intégrité et Transparence' : 'Integrity and Transparency'; ?></h5>
                    </div>
                    <p class="text-muted mb-0 small">
                        <?php echo $isFr
                            ? 'Garantir une honnêteté rigoureuse, la redevabilité et une gouvernance éthique et transparente dans toutes nos actions et la gestion des ressources.'
                            : 'Upholding uncompromised honesty, accountability, and ethical governance across all institutional actions and resource management.'; ?>
                    </p>
                </div>
            </div>

            <!-- 2. Respect for cultural heritage -->
            <div class="col-md-6 col-lg-4">
                <div class="value-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-4 bg-success bg-opacity-10 text-success fs-3">
                            <i class="bi bi-flower1"></i>
                        </div>
                        <h5 class="fw-bold mb-0"><?php echo $isFr ? 'Respect du Patrimoine Culturel' : 'Respect for Cultural Heritage'; ?></h5>
                    </div>
                    <p class="text-muted mb-0 small">
                        <?php echo $isFr
                            ? 'Honorer, préserver et valoriser l\'identité culturelle rwandaise, les traditions et les valeurs positives dans le développement des jeunes.'
                            : 'Honoring, preserving, and drawing strength from Rwanda\'s rich cultural identity, positive traditions, and heritage.'; ?>
                    </p>
                </div>
            </div>

            <!-- 3. Youth participation and leadership -->
            <div class="col-md-6 col-lg-4">
                <div class="value-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-4 bg-warning bg-opacity-10 text-warning fs-3">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <h5 class="fw-bold mb-0"><?php echo $isFr ? 'Participation et Leadership des Jeunes' : 'Youth Participation and Leadership'; ?></h5>
                    </div>
                    <p class="text-muted mb-0 small">
                        <?php echo $isFr
                            ? 'Donner aux jeunes les moyens d\'agir en tant que décideurs actifs, innovateurs et leaders responsables d\'aujourd\'hui et de demain.'
                            : 'Empowering young people as active decision-makers, innovative change agents, and responsible leaders of today and tomorrow.'; ?>
                    </p>
                </div>
            </div>

            <!-- 4. Collaboration with communities -->
            <div class="col-md-6 col-lg-4">
                <div class="value-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-4 bg-info bg-opacity-10 text-info fs-3">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h5 class="fw-bold mb-0"><?php echo $isFr ? 'Collaboration avec les Communautés' : 'Collaboration with Communities'; ?></h5>
                    </div>
                    <p class="text-muted mb-0 small">
                        <?php echo $isFr
                            ? 'Bâtir des partenariats solides avec les familles, les autorités locales et les réseaux communautaires pour une appropriation partagée.'
                            : 'Fostering strong grassroots partnerships with families, local leaders, and community networks for shared ownership and lasting impact.'; ?>
                    </p>
                </div>
            </div>

            <!-- 5. Sustainability and long-term impact -->
            <div class="col-md-6 col-lg-4">
                <div class="value-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 rounded-4 bg-danger bg-opacity-10 text-danger fs-3">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h5 class="fw-bold mb-0"><?php echo $isFr ? 'Durabilité et Impact à Long Terme' : 'Sustainability and Long-term Impact'; ?></h5>
                    </div>
                    <p class="text-muted mb-0 small">
                        <?php echo $isFr
                            ? 'Créer des transformations positives durables qui favorisent l\'autonomie économique, la résilience et le progrès générationnel.'
                            : 'Creating enduring positive transformations that foster self-reliance, environmental stewardship, and generational progress.'; ?>
                    </p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- 5. Our 5 Pillars of Strategic Intervention -->
<?php if (!page_section_hidden('about', 'approach')): ?>
<section class="py-5 bg-light">
    <div class="container py-lg-4">
        <div class="row align-items-end justify-content-between mb-5">
            <div class="col-lg-7">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-diagram-3 me-1"></i>
                    <?php echo $isFr
                        ? e($aboutApproach['eyebrow_fr'] ?? $aboutApproach['eyebrow'] ?? 'Piliers Stratégiques')
                        : e($aboutApproach['eyebrow'] ?? 'Strategic Focus Areas'); ?>
                </span>
                <h2 class="display-5 fw-bold text-dark mb-2">
                    <?php echo $isFr
                        ? e($aboutApproach['heading_fr'] ?? $aboutApproach['heading'] ?? "Notre Écosystème d'Intervention")
                        : e($aboutApproach['heading'] ?? 'Our 5 Integrated Program Pillars'); ?>
                </h2>
                <div class="text-muted fs-5 mb-0">
                    <?php echo $isFr
                        ? ($aboutApproach['body_html_fr'] ?? $aboutApproach['body_html'] ?? "<p>Une synergie d'actions ciblées pour accompagner le jeune dans toutes les dimensions de sa vie.</p>")
                        : ($aboutApproach['body_html'] ?? '<p>A multi-dimensional methodology addressing skills, health, peace, athletics, and enterprise.</p>'); ?>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url($aboutApproach['button_url'] ?? 'programs'); ?>" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                    <?php echo $isFr
                        ? e($aboutApproach['button_text_fr'] ?? $aboutApproach['button_text'] ?? 'Voir Tous les Programmes')
                        : e($aboutApproach['button_text'] ?? 'Explore Detailed Programs'); ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Pillar 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="pillar-card p-4 h-100 d-flex flex-column">
                    <div class="pillar-icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-tools"></i>
                    </div>
                    <span class="badge bg-primary text-white rounded-pill px-3 py-1 mb-3 align-self-start fw-semibold">Pillar 01</span>
                    <h4 class="fw-bold text-dark mb-2"><?php echo $isFr ? 'Formation Technique & Professionnelle (TVET)' : 'Technical & Vocational Training (TVET)'; ?></h4>
                    <p class="text-muted small mb-4 flex-grow-1">
                        <?php echo $isFr
                            ? 'Filières accréditées : Mécanique automobile, Coupe & Couture, Soudure, Électricité, Hôtellerie et Informatique avec stages en entreprise.'
                            : 'Certified trades including Automotive Mechanics, Tailoring & Fashion, Welding, Electrical Installation, Culinary Arts, and ICT.'; ?>
                    </p>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-primary"><i class="bi bi-award me-1"></i> RTB Certified</span>
                        <a href="<?php echo url('programs/education'); ?>" class="text-decoration-none fw-semibold small text-dark hover-primary">
                            <?php echo $isFr ? 'Détails' : 'Learn more'; ?> <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pillar 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="pillar-card p-4 h-100 d-flex flex-column">
                    <div class="pillar-icon-box bg-success bg-opacity-10 text-success">
                        <i class="bi bi-peace"></i>
                    </div>
                    <span class="badge bg-success text-white rounded-pill px-3 py-1 mb-3 align-self-start fw-semibold">Pillar 02</span>
                    <h4 class="fw-bold text-dark mb-2"><?php echo $isFr ? 'Consolidation de la Paix & Cohésion' : 'Peacebuilding & Social Cohesion'; ?></h4>
                    <p class="text-muted small mb-4 flex-grow-1">
                        <?php echo $isFr
                            ? 'Clubs de dialogue intercommunautaire, éducation à la citoyenneté, résolution non-violente des conflits et guérison des traumatismes.'
                            : 'Community dialogue circles, active non-violence training, psychosocial healing, and civic leadership forums.'; ?>
                    </p>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-success"><i class="bi bi-people me-1"></i> 5,000+ Youth in Peace Clubs</span>
                        <a href="<?php echo url('programs/peace'); ?>" class="text-decoration-none fw-semibold small text-dark hover-primary">
                            <?php echo $isFr ? 'Détails' : 'Learn more'; ?> <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pillar 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="pillar-card p-4 h-100 d-flex flex-column">
                    <div class="pillar-icon-box bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <span class="badge bg-danger text-white rounded-pill px-3 py-1 mb-3 align-self-start fw-semibold">Pillar 03</span>
                    <h4 class="fw-bold text-dark mb-2"><?php echo $isFr ? 'Santé Reproductive & Mères Ados' : 'Adolescent Health & Well-being'; ?></h4>
                    <p class="text-muted small mb-4 flex-grow-1">
                        <?php echo $isFr
                            ? 'Conseil confidentiel, prévention du VIH/SIDA et des grossesses précoces, accompagnement médical et social des mères adolescentes.'
                            : 'Confidential sexual reproductive health counseling, HIV prevention, maternal nutrition, and rehabilitation for teen mothers.'; ?>
                    </p>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-danger"><i class="bi bi-heart-pulse-fill me-1"></i> Dedicated Youth Clinic</span>
                        <a href="<?php echo url('programs/health'); ?>" class="text-decoration-none fw-semibold small text-dark hover-primary">
                            <?php echo $isFr ? 'Détails' : 'Learn more'; ?> <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pillar 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="pillar-card p-4 h-100 d-flex flex-column">
                    <div class="pillar-icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-trophy"></i>
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 mb-3 align-self-start fw-semibold">Pillar 04</span>
                    <h4 class="fw-bold text-dark mb-2"><?php echo $isFr ? 'Sport, Culture & Arts' : 'Sports, Arts & Cultural Talent'; ?></h4>
                    <p class="text-muted small mb-4 flex-grow-1">
                        <?php echo $isFr
                            ? 'VJN Football Club, Dojo de Karaté champion, troupes de danses traditionnelles et contemporaines, musique et expression créative.'
                            : 'VJN Football Club Academy, Karate federation, traditional Intore dance troupes, modern arts, and athletic character building.'; ?>
                    </p>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-warning"><i class="bi bi-dribbble me-1"></i> VJN Football Academy</span>
                        <a href="<?php echo url('programs/sport'); ?>" class="text-decoration-none fw-semibold small text-dark hover-primary">
                            <?php echo $isFr ? 'Détails' : 'Learn more'; ?> <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pillar 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="pillar-card p-4 h-100 d-flex flex-column">
                    <div class="pillar-icon-box bg-info bg-opacity-10 text-info">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <span class="badge bg-info text-dark rounded-pill px-3 py-1 mb-3 align-self-start fw-semibold">Pillar 05</span>
                    <h4 class="fw-bold text-dark mb-2"><?php echo $isFr ? 'Entrepreneuriat & Micro-Finance' : 'Entrepreneurship & VSLA Inclusion'; ?></h4>
                    <p class="text-muted small mb-4 flex-grow-1">
                        <?php echo $isFr
                            ? 'Associations Villageoises d\'Épargne et de Crédit (AVEC), kits d\'installation professionnelle et incubation de micro-entreprises.'
                            : 'Village Savings and Loan Associations (VSLA), start-up toolkits for graduates, and incubation for youth cooperatives.'; ?>
                    </p>
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold text-info"><i class="bi bi-cash-stack me-1"></i> 120+ Micro-cooperatives</span>
                        <a href="<?php echo url('programs/economic'); ?>" class="text-decoration-none fw-semibold small text-dark hover-primary">
                            <?php echo $isFr ? 'Détails' : 'Learn more'; ?> <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pillar 6 (Highlight Banner) -->
            <div class="col-md-6 col-lg-4">
                <div class="pillar-card p-4 h-100 d-flex flex-column text-white justify-content-center" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                    <i class="bi bi-lightning-charge text-warning display-4 mb-3"></i>
                    <h4 class="fw-bold mb-2 text-white"><?php echo $isFr ? 'Rejoignez l\'Aventure Vision Jeunesse Nouvelle' : 'Become a Partner or Sponsor'; ?></h4>
                    <p class="text-white-50 small mb-4">
                        <?php echo $isFr 
                            ? 'Vous êtes une organisation, une entreprise ou un donateur passionné par l\'avenir de la jeunesse ? Construisons un partenariat solide.' 
                            : 'Are you an institution, CSR partner, or donor looking to make a measurable difference in youth lives?'; ?>
                    </p>
                    <div>
                        <a href="<?php echo url('contact'); ?>" class="btn btn-warning rounded-pill px-4 fw-bold text-dark">
                            <?php echo $isFr ? 'Nous Contacter' : 'Get in Touch'; ?> <i class="bi bi-envelope-fill ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php endif; ?>

<!-- 6. Our Milestone Timeline / 20+ Years Journey -->
<section class="py-5 bg-white">
    <div class="container py-lg-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-clock-history me-1"></i> <?php echo $isFr ? 'Notre Histoire' : 'Historical Timeline'; ?>
            </span>
            <h2 class="display-5 fw-bold text-dark mb-3">
                <?php echo $isFr ? 'Deux Décennies d\'Impact Continu' : 'Two Decades of Transformative Milestones'; ?>
            </h2>
            <p class="text-muted fs-5">
                <?php echo $isFr
                    ? 'De modestes ateliers communautaires à un centre de référence national.'
                    : 'From grassroots vocational rooms in Rubavu to an internationally recognized youth NGO.'; ?>
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="timeline-stepper">
                    <!-- 2002 -->
                    <div class="timeline-item">
                        <div class="timeline-marker"><i class="bi bi-flag-fill"></i></div>
                        <div class="bg-light p-4 rounded-4 shadow-sm border">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <h5 class="fw-bold mb-0 text-dark"><?php echo $isFr ? 'Création de Vision Jeunesse Nouvelle' : 'Establishment of Vision Jeunesse Nouvelle'; ?></h5>
                                <span class="badge bg-primary rounded-pill px-3 py-1">2002</span>
                            </div>
                            <p class="text-muted mb-0 small" style="line-height: 1.7;">
                                <?php echo $isFr
                                    ? 'Fondation par les Frères de l\'Instruction Chrétienne à Rubavu (Gisenyi) pour apporter une réponse éducative, humaine et spirituelle aux jeunes vulnérables après la période de crise.'
                                    : 'Founded by the Brothers of Christian Instruction in Rubavu to provide holistic shelter, literacy, and vocational hope for post-conflict youth.'; ?>
                            </p>
                        </div>
                    </div>

                    <!-- 2008 -->
                    <div class="timeline-item">
                        <div class="timeline-marker"><i class="bi bi-award-fill"></i></div>
                        <div class="bg-light p-4 rounded-4 shadow-sm border">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <h5 class="fw-bold mb-0 text-dark"><?php echo $isFr ? 'Accréditation Officielle TVET & VTC' : 'Official TVET & VTC Accreditation'; ?></h5>
                                <span class="badge bg-success rounded-pill px-3 py-1">2008</span>
                            </div>
                            <p class="text-muted mb-0 small" style="line-height: 1.7;">
                                <?php echo $isFr
                                    ? 'Inauguration des ateliers modernes de mécanique, soudure et couture certifiés par les instances nationales du Rwanda.'
                                    : 'Formal accreditation of modern workshop facilities in Automotive Mechanics, Tailoring, and Industrial Trades by national TVET regulatory bodies.'; ?>
                            </p>
                        </div>
                    </div>

                    <!-- 2014 -->
                    <div class="timeline-item">
                        <div class="timeline-marker"><i class="bi bi-trophy-fill"></i></div>
                        <div class="bg-light p-4 rounded-4 shadow-sm border">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <h5 class="fw-bold mb-0 text-dark"><?php echo $isFr ? 'Création de VJN Football Club & Clinique Jeunesse' : 'Launch of VJN Football Club & Youth Clinic'; ?></h5>
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-1">2014</span>
                            </div>
                            <p class="text-muted mb-0 small" style="line-height: 1.7;">
                                <?php echo $isFr
                                    ? 'Lancement de l\'académie de football VJN FC et mise en place du service de santé sexuelle et reproductive pour adolescents.'
                                    : 'Launch of VJN Football Club and dedicated adolescent reproductive counseling facility offering confidential healthcare and HIV testing.'; ?>
                            </p>
                        </div>
                    </div>

                    <!-- 2019 -->
                    <div class="timeline-item">
                        <div class="timeline-marker"><i class="bi bi-heart-fill"></i></div>
                        <div class="bg-light p-4 rounded-4 shadow-sm border">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <h5 class="fw-bold mb-0 text-dark"><?php echo $isFr ? 'Programme Pilote Mères Adolescentes & AVEC' : 'Teen Mothers Program & VSLA Micro-Finance'; ?></h5>
                                <span class="badge bg-danger rounded-pill px-3 py-1">2019</span>
                            </div>
                            <p class="text-muted mb-0 small" style="line-height: 1.7;">
                                <?php echo $isFr
                                    ? 'Déploiement à grande échelle du programme de réinsertion socio-économique des jeunes mères célibataires avec kits d\'installation.'
                                    : 'Scaling nationwide support for teen mothers with child daycare facilities, vocational grants, and village savings cooperatives.'; ?>
                            </p>
                        </div>
                    </div>

                    <!-- 2024+ -->
                    <div class="timeline-item">
                        <div class="timeline-marker"><i class="bi bi-cpu-fill"></i></div>
                        <div class="bg-light p-4 rounded-4 shadow-sm border">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <h5 class="fw-bold mb-0 text-dark"><?php echo $isFr ? 'Innovation Numérique, Énergie Verte & Avenir' : 'Digital Innovation, Green Trades & Regional Expansion'; ?></h5>
                                <span class="badge bg-info text-dark rounded-pill px-3 py-1">2024 - 2026+</span>
                            </div>
                            <p class="text-muted mb-0 small" style="line-height: 1.7;">
                                <?php echo $isFr
                                    ? 'Modernisation technologique des laboratoires informatiques, formation aux métiers de l\'énergie solaire et renforcement des partenariats internationaux.'
                                    : 'Integrating digital labs, renewable solar technologies, and pan-regional youth empowerment initiatives reaching over 5,000 youth annually.'; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. Executive Leadership & Governance (Dynamic Senior Management) -->
<section class="py-5 bg-light">
    <div class="container py-lg-4">
        <div class="row align-items-end justify-content-between mb-5">
            <div class="col-lg-7">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-person-badge me-1"></i> <?php echo $isFr ? 'Gouvernance & Direction' : 'Governance & Leadership'; ?>
                </span>
                <h2 class="display-5 fw-bold text-dark mb-2">
                    <?php echo $isFr ? 'Équipe Dirigeante & Conseil' : 'Senior Leadership & Management'; ?>
                </h2>
                <p class="text-muted fs-5 mb-0">
                    <?php echo $isFr
                        ? 'Des professionnels dévoués guidant l\'organisation avec rigueur, transparence et bienveillance.'
                        : 'A seasoned team of directors and educators steering Vision Jeunesse Nouvelle towards long-term sustainability.'; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('staff'); ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold shadow-sm">
                    <i class="bi bi-people-fill me-1"></i> <?php echo $isFr ? 'Voir Tout le Personnel (45+)' : 'View Full Staff Directory'; ?>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($seniorTeam as $member):
                $photoUrl = staffPhotoUrl($member['photo']);
                $nameParts = explode(' ', trim($member['full_name']));
                $initials = strtoupper(substr($nameParts[0] ?? 'V', 0, 1) . substr(end($nameParts) ?? 'J', 0, 1));
            ?>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden leadership-card bg-white">
                    <div class="position-relative bg-light text-center" style="height: 260px; overflow: hidden; background: linear-gradient(135deg, #f0f4f8 0%, #d9e2ec 100%);">
                        <?php if ($photoUrl): ?>
                            <img src="<?php echo attr($photoUrl); ?>"
                                 alt="<?php echo attr($member['full_name']); ?>"
                                 class="leadership-avatar-img w-100 h-100"
                                 loading="lazy">
                        <?php else: ?>
                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center pt-4">
                                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold fs-2 shadow-sm" style="width: 90px; height: 90px;">
                                    <?php echo e($initials); ?>
                                </div>
                                <span class="small text-muted mt-2 fw-semibold"><i class="bi bi-person-fill"></i> Leadership</span>
                            </div>
                        <?php endif; ?>
                        <span class="position-absolute top-0 end-0 m-3 badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 shadow-sm">
                            <i class="bi bi-star-fill me-1"></i> Senior Staff
                        </span>
                    </div>

                    <div class="card-body p-4 d-flex flex-column">
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold rounded-pill align-self-start mb-2 small">
                            <?php echo e($member['department_name'] ?: 'Executive Management'); ?>
                        </span>
                        <h5 class="fw-bold text-dark mb-1">
                            <a href="<?php echo url('staff/' . $member['slug']); ?>" class="text-dark text-decoration-none hover-primary"><?php echo e($member['full_name']); ?></a>
                        </h5>
                        <p class="text-muted small mb-3 flex-grow-1"><?php echo e($member['position_title'] ?? ''); ?></p>

                        <?php if (!empty($member['email'])): ?>
                        <div class="border-top pt-3 mt-auto">
                            <a href="mailto:<?php echo attr($member['email']); ?>" class="text-decoration-none text-muted small d-flex align-items-center text-truncate hover-primary">
                                <i class="bi bi-envelope text-primary me-2 flex-shrink-0"></i>
                                <span class="text-truncate"><?php echo e($member['email']); ?></span>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 8. Institutional Governance & Transparency Note -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="quote-banner p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-3">
                        <i class="bi bi-file-earmark-check-fill me-1"></i> <?php echo $isFr ? 'Transparence & Redevabilité' : 'Accountability & Compliance'; ?>
                    </span>
                    <h3 class="fw-bold mb-3 text-white">
                        <?php echo $isFr ? 'Une Gestion Rigoureuse et Régulièrement Auditée' : 'Transparent Governance & Annual Independent Audits'; ?>
                    </h3>
                    <p class="text-white-50 mb-4 fs-6" style="line-height: 1.7;">
                        <?php echo $isFr
                            ? 'Vision Jeunesse Nouvelle adhère aux normes éthiques les plus strictes. Nos rapports financiers et opérationnels annuels sont audités par des commissaires aux comptes indépendants et mis à disposition de nos partenaires et du grand public.'
                            : 'Vision Jeunesse Nouvelle operates under strict internal governance protocols overseen by our Board of Trustees. All project expenditures and donor funding are audited annually by certified audit firms in strict compliance with Rwandan law.'; ?>
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="<?php echo url('publications'); ?>" class="btn btn-warning rounded-pill px-4 fw-bold text-dark">
                            <i class="bi bi-folder2-open me-1"></i> <?php echo $isFr ? 'Consulter la Bibliothèque de Documents' : 'Access Public Document Library'; ?>
                        </a>
                        <a href="<?php echo url('contact'); ?>" class="btn btn-outline-light rounded-pill px-4 fw-semibold">
                            <i class="bi bi-info-circle me-1"></i> <?php echo $isFr ? 'Demander des Informations' : 'Request Official Audit Info'; ?>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="bg-white bg-opacity-10 backdrop-blur rounded-4 p-4 border border-white border-opacity-25 text-center">
                        <i class="bi bi-patch-check-fill text-warning display-3 mb-2 d-block"></i>
                        <h5 class="text-white fw-bold mb-1">RGB Registered</h5>
                        <p class="small text-white-50 mb-0"><?php echo $isFr ? 'Conformité légale intégrale en République du Rwanda' : 'Full legal compliance under Rwanda Governance Board regulations'; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. Featured Partners & Collaborators -->
<?php if (!empty($featuredPartners) && !page_section_hidden('about', 'partners_cta')): ?>
<section class="py-5 bg-light border-top border-bottom">
    <div class="container py-lg-3">
        <div class="text-center max-w-700 mx-auto mb-4">
            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-buildings-fill me-1"></i>
                <?php echo $isFr
                    ? e($aboutPartnersCta['eyebrow_fr'] ?? $aboutPartnersCta['eyebrow'] ?? 'Nos Alliés')
                    : e($aboutPartnersCta['eyebrow'] ?? 'Strategic Alliances'); ?>
            </span>
            <h3 class="fw-bold text-dark mb-2">
                <?php echo $isFr
                    ? e($aboutPartnersCta['heading_fr'] ?? $aboutPartnersCta['heading'] ?? 'Ils Nous Font Confiance')
                    : e($aboutPartnersCta['heading'] ?? 'Supported by Leading Partners & Donors'); ?>
            </h3>
            <div class="text-muted small mb-0">
                <?php echo $isFr
                    ? ($aboutPartnersCta['body_html_fr'] ?? $aboutPartnersCta['body_html'] ?? '<p>Partenaires institutionnels, fondations et agences de développement</p>')
                    : ($aboutPartnersCta['body_html'] ?? '<p>Institutional donors, international NGOs, and governmental bodies</p>'); ?>
            </div>
        </div>

        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4 align-items-center justify-content-center text-center">
            <?php foreach ($featuredPartners as $partner): 
                $hasLogo = !empty($partner['logo']) && file_exists(PUBLIC_DIR . '/assets/images/partners/' . $partner['logo']);
                $logoUrl = $hasLogo ? asset('images/partners/' . rawurlencode($partner['logo'])) : null;
            ?>
            <div class="col">
                <div class="bg-white p-3 rounded-4 shadow-sm border h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 110px; transition: transform 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='none'">
                    <?php if ($hasLogo): ?>
                        <img src="<?php echo $logoUrl; ?>" 
                             alt="<?php echo attr($partner['name']); ?>" 
                             class="img-fluid" 
                             style="max-height: 55px; max-width: 130px; object-fit: contain; filter: grayscale(100%); opacity: 0.8; transition: all 0.3s ease;"
                             onmouseover="this.style.filter='grayscale(0%)'; this.style.opacity='1';"
                             onmouseout="this.style.filter='grayscale(100%)'; this.style.opacity='0.8';">
                    <?php else: ?>
                        <span class="fw-bold small text-muted"><?php echo e($partner['name']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-4">
            <a href="<?php echo url($aboutPartnersCta['button_url'] ?? 'partners'); ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <?php echo $isFr
                    ? e($aboutPartnersCta['button_text_fr'] ?? $aboutPartnersCta['button_text'] ?? 'Voir Tous Nos Partenaires')
                    : e($aboutPartnersCta['button_text'] ?? 'View All Partner Organizations'); ?> <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 10. Visit Us / Campus Location Card -->
<?php if (!page_section_hidden('about', 'location')): ?>
<section class="py-5 bg-white">
    <div class="container py-lg-3">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="p-4 p-md-5 rounded-4 bg-light border h-100">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-3">
                        <i class="bi bi-pin-map-fill me-1"></i>
                        <?php echo $isFr
                            ? e($aboutLocation['eyebrow_fr'] ?? $aboutLocation['eyebrow'] ?? 'Venez Nous Rendre Visite')
                            : e($aboutLocation['eyebrow'] ?? 'Visit Our Center'); ?>
                    </span>
                    <h3 class="fw-bold text-dark mb-3">
                        <?php echo $isFr
                            ? e($aboutLocation['heading_fr'] ?? $aboutLocation['heading'] ?? 'Campus Principal de Rubavu')
                            : e($aboutLocation['heading'] ?? 'Main Youth Hub in Rubavu'); ?>
                    </h3>
                    <div class="text-muted mb-4" style="line-height: 1.8;">
                        <?php echo $isFr
                            ? ($aboutLocation['body_html_fr'] ?? $aboutLocation['body_html'] ?? '<p>Nos portes sont ouvertes aux jeunes, aux parents, aux chercheurs et à tous les visiteurs désireux de découvrir nos ateliers en direct.</p>')
                            : ($aboutLocation['body_html'] ?? '<p>Our doors are always open to youth, community members, researchers, and volunteers eager to see our workshops in action.</p>'); ?>
                    </div>

                    <ul class="list-unstyled mb-4">
                        <li class="d-flex align-items-start gap-3 mb-3">
                            <i class="bi bi-geo-alt-fill text-danger fs-5 mt-1"></i>
                            <div>
                                <strong class="d-block text-dark"><?php echo $isFr ? 'Adresse' : 'Address'; ?>:</strong>
                                <span class="text-muted">Gisenyi Sector, Rubavu District, Western Province, Rwanda</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3 mb-3">
                            <i class="bi bi-telephone-fill text-success fs-5 mt-1"></i>
                            <div>
                                <strong class="d-block text-dark"><?php echo $isFr ? 'Téléphone' : 'Phone Line'; ?>:</strong>
                                <span class="text-muted">+250 788 532 800 / +250 786 924 457</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="bi bi-envelope-fill text-primary fs-5 mt-1"></i>
                            <div>
                                <strong class="d-block text-dark"><?php echo $isFr ? 'Courriel Officiel' : 'Email Address'; ?>:</strong>
                                <span class="text-muted">info@visionjeunessenouvelle.org.rw</span>
                            </div>
                        </li>
                    </ul>

                    <a href="<?php echo url($aboutLocation['button_url'] ?? 'contact'); ?>" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-send me-1"></i>
                        <?php echo $isFr
                            ? e($aboutLocation['button_text_fr'] ?? $aboutLocation['button_text'] ?? 'Planifier une Visite')
                            : e($aboutLocation['button_text'] ?? 'Schedule a Campus Visit'); ?>
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="rounded-4 overflow-hidden shadow-sm border" style="min-height: 400px; height: 100%;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15951.365313936998!2d29.255!3d-1.702!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19dd0f5d0234c9c1%3A0x28bc3a598c199580!2sRubavu%2C%20Gisenyi%2C%20Rwanda!5e0!3m2!1sen!2srw!4v1690000000000!5m2!1sen!2srw" 
                            width="100%" 
                            height="420" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php endif; ?>

<!-- 11. Final High-Impact Call to Action -->
<?php if (!page_section_hidden('about', 'cta')): ?>
<section class="py-5 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #0d47a1 0%, #00897b 100%);">
    <div class="container position-relative py-lg-4 text-center" style="z-index: 2;">
        <div class="max-w-700 mx-auto">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                <i class="bi bi-heart-fill text-danger me-1"></i>
                <?php echo $isFr
                    ? e($aboutCta['label_fr'] ?? $aboutCta['label'] ?? 'Participez au Changement')
                    : e($aboutCta['label'] ?? 'Make an Impact Today'); ?>
            </span>
            <h2 class="display-5 fw-bold mb-3 text-white">
                <?php echo $isFr
                    ? e($aboutCta['heading_fr'] ?? $aboutCta['heading'] ?? 'Ensemble, Offrons un Avenir Digne à Chaque Jeune')
                    : e($aboutCta['heading'] ?? "Together, Let's Build a Future of Hope & Opportunity"); ?>
            </h2>
            <p class="lead text-white-50 mb-4 fs-5">
                <?php echo $isFr
                    ? e($aboutCta['description_fr'] ?? $aboutCta['description'] ?? 'Chaque don, chaque partenariat et chaque engagement contribue directement à former un jeune, soigner un adolescent et bâtir une communauté pacifique.')
                    : e($aboutCta['description'] ?? 'Your support funds vocational toolkits, health checkups, and peace workshops for vulnerable young people striving for a better tomorrow.'); ?>
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="<?php echo url($aboutCta['primary_url'] ?? 'donate'); ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-5 shadow">
                    <i class="bi bi-heart-fill text-danger me-2"></i><?php echo $isFr
                        ? e($aboutCta['primary_text_fr'] ?? $aboutCta['primary_text'] ?? 'Faire un Don')
                        : e($aboutCta['primary_text'] ?? 'Donate Now'); ?>
                </a>
                <a href="<?php echo url($aboutCta['secondary_url'] ?? 'volunteer'); ?>" class="btn btn-outline-light btn-lg rounded-pill fw-semibold px-4">
                    <i class="bi bi-hand-thumbs-up me-2"></i><?php echo $isFr
                        ? e($aboutCta['secondary_text_fr'] ?? $aboutCta['secondary_text'] ?? 'Devenir Bénévole')
                        : e($aboutCta['secondary_text'] ?? 'Volunteer With Us'); ?>
                </a>
                <a href="<?php echo url('contact'); ?>" class="btn btn-light bg-opacity-20 text-white btn-lg rounded-pill fw-semibold px-4 border-0">
                    <i class="bi bi-telephone me-2"></i><?php echo $isFr ? 'Nous Contacter' : 'Contact Team'; ?>
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
