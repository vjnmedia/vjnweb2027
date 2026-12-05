<?php
/**
 * Single Reusable Program Detail Page - Vision Jeunesse Nouvelle
 * Dynamically loads and renders any of the 5 VJN programs with complete relational CMS connections.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

// Resolve slug or ID from router
$programSlug = $slug ?? $id ?? $_GET['slug'] ?? '';
$program = null;

if (!empty($programSlug)) {
    if (is_numeric($programSlug)) {
        $program = ProgramRepository::getById((int)$programSlug);
    } else {
        $program = ProgramRepository::getBySlug($programSlug, true);
    }
}

// 404 handler if program not found
if (!$program) {
    http_response_code(404);
    $pageTitle = $isFr ? 'Programme Non Trouvé' : 'Program Not Found';
    require_once INCLUDES_DIR . '/header.php';
    require_once INCLUDES_DIR . '/navbar.php';
    ?>
    <div class="container py-5 text-center min-vh-50 d-flex flex-column justify-content-center align-items-center">
        <i class="bi bi-exclamation-triangle display-1 text-warning mb-3"></i>
        <h1 class="fw-bold mb-3"><?php echo $isFr ? 'Programme Introuvable' : 'Program Not Found'; ?></h1>
        <p class="lead text-muted mb-4"><?php echo $isFr ? 'Le programme demandé n\'existe pas ou n\'est plus disponible.' : 'The requested program does not exist or is no longer active.'; ?></p>
        <a href="<?php echo url('programs'); ?>" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> <?php echo $isFr ? 'Retour aux Programmes' : 'Back to All Programs'; ?>
        </a>
    </div>
    <?php
    require_once INCLUDES_DIR . '/footer.php';
    exit;
}

// Set SEO Metadata
$pageTitle = !empty($program['seo_title']) ? $program['seo_title'] : $program['title'] . ' - ' . SITE_NAME;
$pageDescription = !empty($program['seo_description']) ? $program['seo_description'] : $program['short_description'];
$ogImage = media_url($program['og_image'] ?: $program['featured_image'], 'images/logo.png');

// Fetch all relational data dynamically
$programId = $program['id'];
$activities = ProgramRepository::getActivities($programId);
$impacts = ProgramRepository::getImpacts($programId);
$projects = ProgramRepository::getProjects($programId);
$stories = ProgramRepository::getStories($programId);
$newsList = ProgramRepository::getNews($programId);
$eventsList = ProgramRepository::getEvents($programId);
$publicationsList = ProgramRepository::getPublications($programId);
$brochure = ProgramRepository::getBrochure($programId);
$otherPrograms = ProgramRepository::getOtherPrograms($programId, 4);
$programTeam = class_exists('StaffRepository') ? StaffRepository::getByProgram($programId) : [];
$programGallery = class_exists('GalleryRepository') ? GalleryRepository::getAlbumsForProgram($programId, 4) : [];

$hasBrochure = !empty($brochure) && !empty($brochure['document_file']);
$brochureDownloadUrl = url('programs/' . $program['slug'] . '/brochure');

// Hero background photo
$heroPhoto = media_url($program['hero_image'] ?: $program['featured_image'], 'images/programs/education/hero-group-photo.jpg');

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<!-- Custom Styles for Program Detail -->
<style>
.program-hero {
    position: relative;
    min-height: 480px;
    background-color: #0f172a;
    background-image: linear-gradient(180deg, rgba(15, 23, 42, 0.4) 0%, rgba(15, 23, 42, 0.85) 100%), url('<?php echo $heroPhoto; ?>');
    background-size: cover;
    background-position: center;
    color: #ffffff;
    display: flex;
    align-items: center;
}
.program-nav-sticky {
    position: sticky;
    top: 70px;
    z-index: 100;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border-bottom: 1px solid #e2e8f0;
}
.nav-pill-link {
    color: #64748b;
    font-weight: 600;
    font-size: 0.9rem;
    padding: 8px 16px;
    border-radius: 100px;
    text-decoration: none;
    transition: all 0.2s ease;
}
.nav-pill-link:hover, .nav-pill-link.active {
    color: #0d47a1;
    background: #eff6ff;
}
.activity-card {
    border-radius: 1.25rem;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    overflow: hidden;
    height: 100%;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
}
.activity-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 30px rgba(13, 71, 161, 0.1);
    border-color: #93c5fd;
}
.activity-img-box {
    height: 200px;
    position: relative;
    overflow: hidden;
}
.activity-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.activity-card:hover .activity-img-box img {
    transform: scale(1.06);
}
.project-card {
    border-radius: 1.25rem;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    overflow: hidden;
    height: 100%;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
}
.project-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 28px rgba(0, 0, 0, 0.08);
}
.brochure-feature-box {
    background: linear-gradient(135deg, #092047 0%, #0d47a1 60%, #00695c 100%);
    border-radius: 1.5rem;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(13, 71, 161, 0.2);
}
.target-group-item {
    padding: 1rem 1.25rem;
    background: #f8fafc;
    border-radius: 1rem;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 500;
    color: #334155;
}
</style>

<!-- ========================================================================= -->
<!-- SECTION 1: HERO SECTION -->
<!-- ========================================================================= -->
<section class="program-hero py-5">
    <div class="container py-lg-5 position-relative" style="z-index: 2;">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb breadcrumb-light mb-0">
                <li class="breadcrumb-item"><a href="<?php echo url('/'); ?>" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i><?php echo $isFr ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item"><a href="<?php echo url('programs'); ?>" class="text-white-50 text-decoration-none"><?php echo $isFr ? 'Programmes' : 'Programs'; ?></a></li>
                <li class="breadcrumb-item active text-white fw-semibold" aria-current="page"><?php echo e($program['title']); ?></li>
            </ol>
        </nav>

        <div class="row align-items-center">
            <div class="col-lg-9">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white bg-opacity-20 backdrop-blur rounded-pill text-warning fw-bold small mb-3 border border-white border-opacity-25">
                    <i class="bi <?php echo $program['icon'] ?: 'bi-star-fill'; ?>"></i>
                    <span><?php echo $isFr ? 'PROGRAMME VISION JEUNESSE NOUVELLE' : 'VISION JEUNESSE NOUVELLE PROGRAM'; ?></span>
                </div>

                <h1 class="display-3 fw-bold text-white mb-3 lh-sm">
                    <?php echo e($program['title']); ?>
                </h1>

                <?php if (!empty($program['subtitle'])): ?>
                    <p class="lead text-white text-opacity-90 fs-4 mb-4 pe-lg-4" style="max-width: 850px;">
                        <?php echo e($program['subtitle']); ?>
                    </p>
                <?php else: ?>
                    <p class="lead text-white-50 fs-5 mb-4 pe-lg-4" style="max-width: 850px;">
                        <?php echo e($program['short_description']); ?>
                    </p>
                <?php endif; ?>

                <!-- CTAs -->
                <div class="d-flex flex-wrap align-items-center gap-3 pt-2">
                    <a href="#about-program" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-4 shadow">
                        <i class="bi bi-compass me-2"></i><?php echo $isFr ? 'Découvrir Nos Actions' : 'Explore Our Work'; ?>
                    </a>

                    <?php if ($hasBrochure): ?>
                        <a href="<?php echo $brochureDownloadUrl; ?>" class="btn btn-light btn-lg rounded-pill fw-semibold px-4 shadow-sm">
                            <i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i><?php echo $isFr ? 'Télécharger la Brochure' : 'Download Program Brochure'; ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($program['slug'] === 'education'): ?>
                        <a href="<?php echo url('education'); ?>" class="btn btn-outline-light btn-lg rounded-pill fw-semibold px-4">
                            <i class="bi bi-building-gear me-2"></i><?php echo $isFr ? 'Campus VJN VTC' : 'Explore VJN VTC'; ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Navigation Bar -->
<div class="program-nav-sticky shadow-sm py-2 d-none d-md-block">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="#about-program" class="nav-pill-link"><?php echo $isFr ? 'Présentation' : 'Overview'; ?></a>
            <?php if (!empty($program['areas_of_work_array'])): ?>
                <a href="#what-we-do" class="nav-pill-link"><?php echo $isFr ? 'Axes d\'Action' : 'What We Do'; ?></a>
            <?php endif; ?>
            <?php if (!empty($activities)): ?>
                <a href="#activities" class="nav-pill-link"><?php echo $isFr ? 'Activités Clés' : 'Key Activities'; ?></a>
            <?php endif; ?>
            <?php if (!empty($program['who_we_serve_array'])): ?>
                <a href="#who-we-serve" class="nav-pill-link"><?php echo $isFr ? 'Bénéficiaires' : 'Who We Serve'; ?></a>
            <?php endif; ?>
            <?php if (!empty($impacts)): ?>
                <a href="#impact" class="nav-pill-link"><?php echo $isFr ? 'Impact' : 'Impact'; ?></a>
            <?php endif; ?>
            <?php if (!empty($projects)): ?>
                <a href="#projects" class="nav-pill-link"><?php echo $isFr ? 'Projets' : 'Projects'; ?></a>
            <?php endif; ?>
            <?php if (!empty($publicationsList) || $hasBrochure): ?>
                <a href="#publications" class="nav-pill-link"><?php echo $isFr ? 'Documents & Brochure' : 'Publications & Brochure'; ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- SECTION 2: PROGRAM INTRODUCTION & ABOUT -->
<!-- ========================================================================= -->
<section class="py-5 bg-white" id="about-program">
    <div class="container py-lg-4">
        <div class="row g-5">
            <!-- Left: Rich Narrative -->
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-3">
                    <i class="bi bi-info-circle me-1"></i> <?php echo $isFr ? 'À Propos du Programme' : 'About the Program'; ?>
                </span>

                <h2 class="display-6 fw-bold text-dark mb-4">
                    <?php echo $isFr ? 'Notre Mission & Démarche d\'Intervention' : 'Our Mission, Philosophy & Approach'; ?>
                </h2>

                <div class="lead text-primary fw-semibold mb-4" style="line-height: 1.8;">
                    <?php echo e($program['short_description']); ?>
                </div>

                <div class="text-muted fs-6 program-rich-text" style="line-height: 1.85;">
                    <?php echo $program['full_description']; ?>
                </div>

                <?php if ($program['slug'] === 'education'): ?>
                <!-- Special VJN VTC Callout for Education -->
                <div class="p-4 rounded-4 bg-light border mt-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <i class="bi bi-building-gear fs-2 text-primary"></i>
                        <h4 class="fw-bold mb-0 text-dark"><?php echo $isFr ? 'Centre de Formation Professionnelle VJN (VTC)' : 'Vision Jeunesse Nouvelle Vocational Training Centre (VJN VTC)'; ?></h4>
                    </div>
                    <p class="text-muted mb-3">
                        <?php echo $isFr 
                            ? 'Notre centre technique accrédité à Rubavu forme des centaines d\'apprenants chaque année dans 6 filières professionnelles certifiées.' 
                            : 'Our accredited technical training campus in Rubavu equips youth with government-certified trade qualifications and direct internship linkages.'; ?>
                    </p>
                    <a href="<?php echo url('education'); ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                        <?php echo $isFr ? 'Voir les Cours & Admissions' : 'View Trades & Admissions'; ?> <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Right: Program Summary & Key Facts Card -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-light sticky-top" style="top: 140px;">
                    <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                        <i class="bi bi-card-checklist text-primary me-2"></i><?php echo $isFr ? 'Fiche Synthétique' : 'Program Overview'; ?>
                    </h5>

                    <ul class="list-unstyled mb-4">
                        <li class="mb-3">
                            <span class="text-muted small d-block"><?php echo $isFr ? 'Nom Officiel' : 'Program Name'; ?></span>
                            <strong class="text-dark"><?php echo e($program['title']); ?></strong>
                        </li>
                        <li class="mb-3">
                            <span class="text-muted small d-block"><?php echo $isFr ? 'Localisation Principale' : 'Primary Hub'; ?></span>
                            <strong class="text-dark">Rubavu District, Western Province</strong>
                        </li>
                        <li class="mb-3">
                            <span class="text-muted small d-block"><?php echo $isFr ? 'Statut du Programme' : 'Operating Status'; ?></span>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold">Active & Certified</span>
                        </li>
                        <?php if ($hasBrochure): ?>
                        <li class="mb-2">
                            <span class="text-muted small d-block"><?php echo $isFr ? 'Brochure Officielle' : 'Official Brochure'; ?></span>
                            <strong class="text-success"><i class="bi bi-check-circle-fill me-1"></i> Available (PDF)</strong>
                        </li>
                        <?php endif; ?>
                    </ul>

                    <?php if ($hasBrochure): ?>
                        <a href="<?php echo $brochureDownloadUrl; ?>" class="btn btn-warning w-100 rounded-pill fw-bold text-dark mb-2 shadow-sm">
                            <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> <?php echo $isFr ? 'Télécharger la Brochure' : 'Download Brochure'; ?>
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo url('contact'); ?>" class="btn btn-outline-primary w-100 rounded-pill fw-semibold">
                        <i class="bi bi-envelope me-1"></i> <?php echo $isFr ? 'Contacter l\'Équipe' : 'Contact Program Team'; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- SECTION 3: WHAT WE DO (AREAS OF WORK) -->
<!-- ========================================================================= -->
<?php if (!empty($program['areas_of_work_array'])): ?>
<section class="py-5 bg-light border-top" id="what-we-do">
    <div class="container py-lg-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-diagram-3 me-1"></i> <?php echo $isFr ? 'Domaines d\'Action' : 'Core Disciplines'; ?>
            </span>
            <h2 class="display-6 fw-bold text-dark mb-3">
                <?php echo $isFr ? 'Ce Que Nous Faisons' : 'What We Do'; ?>
            </h2>
            <p class="text-muted fs-5">
                <?php echo $isFr
                    ? 'Une gamme complète d\'interventions structurées pour répondre aux aspirations des jeunes.'
                    : 'A structured portfolio of practical interventions designed for sustainable youth growth.'; ?>
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($program['areas_of_work_array'] as $idx => $area): ?>
            <div class="col-md-6 col-lg-3">
                <div class="bg-white p-4 rounded-4 shadow-sm border h-100 text-center d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-circle mb-3 fs-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-0"><?php echo e($area); ?></h5>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- SECTION 4: KEY ACTIVITIES (DYNAMIC) -->
<!-- ========================================================================= -->
<?php if (!empty($activities)): ?>
<section class="py-5 bg-white border-top" id="activities">
    <div class="container py-lg-4">
        <div class="row align-items-end justify-content-between mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-lightning-charge me-1"></i> <?php echo $isFr ? 'Activités sur le Terrain' : 'Field Activities'; ?>
                </span>
                <h2 class="display-6 fw-bold text-dark mb-2">
                    <?php echo $isFr ? 'Activités Clés & Ateliers' : 'Key Activities & Components'; ?>
                </h2>
                <p class="text-muted fs-5 mb-0">
                    <?php echo $isFr
                        ? 'Des initiatives dynamiques encadrées par des formateurs et des éducateurs qualifiés.'
                        : 'Hands-on training, workshops, and community events run year-round by certified instructors.'; ?>
                </p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($activities as $act): 
                $actImg = media_url($act['image'] ?? '', 'images/home/graduation.jpg');
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="activity-card d-flex flex-column">
                    <div class="activity-img-box">
                        <img src="<?php echo $actImg; ?>" alt="<?php echo attr($act['title']); ?>" loading="lazy">
                        <span class="position-absolute top-0 start-0 m-3 badge bg-dark bg-opacity-75 text-white rounded-pill px-3 py-1">
                            <i class="bi <?php echo $act['icon'] ?: 'bi-activity'; ?> me-1"></i> <?php echo $isFr ? 'Activité' : 'Activity'; ?>
                        </span>
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold text-dark mb-2"><?php echo e($act['title']); ?></h5>
                        <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.6;">
                            <?php echo e($act['short_description']); ?>
                        </p>

                        <?php if (!empty($act['description'])): ?>
                            <div class="pt-3 border-top text-muted small">
                                <?php echo e($act['description']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- SECTION 5: WHO WE SERVE -->
<!-- ========================================================================= -->
<?php if (!empty($program['who_we_serve_array'])): ?>
<section class="py-5 bg-light border-top" id="who-we-serve">
    <div class="container py-lg-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-people me-1"></i> <?php echo $isFr ? 'Publics Cibles' : 'Target Beneficiaries'; ?>
                </span>
                <h2 class="display-6 fw-bold text-dark mb-3">
                    <?php echo $isFr ? 'Qui Nous Accompagnons' : 'Who We Serve'; ?>
                </h2>
                <p class="text-muted fs-6" style="line-height: 1.7;">
                    <?php echo $isFr
                        ? 'Nos programmes ciblent en priorité les jeunes confrontés à des défis d\'accès aux opportunités, en leur offrant un encadrement adapté et valorisant.'
                        : 'Our interventions are specifically structured to reach ambitious youth, marginalized adolescents, and community members seeking sustainable pathways forward.'; ?>
                </p>
            </div>

            <div class="col-lg-7">
                <div class="row g-3">
                    <?php foreach ($program['who_we_serve_array'] as $group): ?>
                    <div class="col-12">
                        <div class="target-group-item">
                            <i class="bi bi-check-circle-fill text-success fs-5 flex-shrink-0"></i>
                            <span><?php echo e($group); ?></span>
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
<!-- SECTION 6: VERIFIED IMPACT STATISTICS -->
<!-- ========================================================================= -->
<?php if (!empty($impacts)): ?>
<section class="py-5 bg-white border-top" id="impact">
    <div class="container py-lg-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-graph-up-arrow me-1"></i> <?php echo $isFr ? 'Résultats Vérifiés' : 'Verified Outcomes'; ?>
            </span>
            <h2 class="display-6 fw-bold text-dark mb-3">
                <?php echo $isFr ? 'Notre Impact Mesurable' : 'Our Program Impact'; ?>
            </h2>
            <p class="text-muted fs-5">
                <?php echo $isFr
                    ? 'Des indicateurs réels et vérifiés enregistrés par le suivi et évaluation de Vision Jeunesse Nouvelle.'
                    : 'Authentic metrics verified by Vision Jeunesse Nouvelle monitoring and reporting.'; ?>
            </p>
        </div>

        <div class="row g-4 justify-content-center text-center">
            <?php foreach ($impacts as $imp): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="p-4 rounded-4 bg-light border h-100 d-flex flex-column justify-content-center">
                    <div class="display-5 fw-bold text-primary mb-2"><?php echo e($imp['number']); ?></div>
                    <h6 class="fw-bold text-dark mb-1"><?php echo e($imp['label']); ?></h6>
                    <?php if (!empty($imp['description'])): ?>
                        <small class="text-muted"><?php echo e($imp['description']); ?></small>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- SECTION 7: PROJECTS (DATABASE-CONNECTED) -->
<!-- ========================================================================= -->
<?php if (!empty($projects)): ?>
<section class="py-5 bg-light border-top" id="projects">
    <div class="container py-lg-4">
        <div class="row align-items-end justify-content-between mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-folder-check me-1"></i> <?php echo $isFr ? 'Projets Rattachés' : 'Active Projects'; ?>
                </span>
                <h2 class="display-6 fw-bold text-dark mb-2">
                    <?php echo $isFr ? 'Projets en Cours & Initiatives' : 'Featured Projects & Initiatives'; ?>
                </h2>
                <p class="text-muted fs-5 mb-0">
                    <?php echo $isFr 
                        ? 'Découvrez les projets opérationnels menés dans le cadre de ce programme.' 
                        : 'Explore field projects executed with our national and international development partners.'; ?>
                </p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($projects as $prj): 
                $prjImg = media_url($prj['featured_image'] ?? '', 'images/home/graduation.jpg');
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="project-card d-flex flex-column">
                    <div style="height: 190px; overflow: hidden; position: relative;">
                        <img src="<?php echo $prjImg; ?>" alt="<?php echo attr($prj['name']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy">
                        <span class="position-absolute top-0 end-0 m-3 badge <?php echo $prj['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?> rounded-pill px-3 py-1 text-uppercase fw-bold small">
                            <?php echo e($prj['status']); ?>
                        </span>
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h5 class="fw-bold text-dark mb-2"><?php echo e($prj['name']); ?></h5>
                        <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.6;">
                            <?php echo e($prj['description']); ?>
                        </p>

                        <div class="pt-3 border-top small text-muted">
                            <?php if (!empty($prj['location'])): ?>
                                <div class="mb-1"><i class="bi bi-geo-alt text-danger me-1"></i> <?php echo e($prj['location']); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($prj['donor_partner_text'])): ?>
                                <div><i class="bi bi-buildings-fill text-primary me-1"></i> <?php echo e($prj['donor_partner_text']); ?></div>
                            <?php endif; ?>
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
<!-- SECTION 8: STORIES OF CHANGE -->
<!-- ========================================================================= -->
<?php if (!empty($stories)): ?>
<section class="py-5 bg-white border-top" id="stories">
    <div class="container py-lg-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-chat-quote-fill me-1"></i> <?php echo $isFr ? 'Témoignages' : 'Stories of Change'; ?>
            </span>
            <h2 class="display-6 fw-bold text-dark mb-3">
                <?php echo $isFr ? 'Des Vies Transformées' : 'Human Impact Stories'; ?>
            </h2>
        </div>

        <div class="row g-4">
            <?php foreach ($stories as $story): 
                $storyPhoto = media_url($story['photo'] ?? '', 'images/staff/avatar.png');
            ?>
            <div class="col-md-6">
                <div class="p-4 rounded-4 bg-light border h-100 d-flex gap-4 align-items-center">
                    <img src="<?php echo $storyPhoto; ?>" alt="<?php echo attr($story['person_name']); ?>" class="rounded-circle shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><?php echo e($story['story_title']); ?></h5>
                        <p class="text-muted small fst-italic mb-2">"<?php echo e($story['quote'] ?: $story['story']); ?>"</p>
                        <strong class="small text-primary">— <?php echo e($story['person_name']); ?></strong>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- SECTION 9: NEWS & EVENTS -->
<!-- ========================================================================= -->
<?php if (!empty($newsList)): ?>
<section class="py-5 bg-light border-top" id="news">
    <div class="container py-lg-4">
        <div class="row align-items-end justify-content-between mb-4">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-newspaper me-1"></i> <?php echo $isFr ? 'Actualités' : 'Latest News'; ?>
                </span>
                <h2 class="display-6 fw-bold text-dark mb-0">
                    <?php echo $isFr ? 'Nouvelles du Programme' : 'Recent Articles & Updates'; ?>
                </h2>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($newsList as $item): 
                $newsImg = media_url($item['featured_image'] ?? '', 'images/home/graduation.jpg');
            ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    <div style="height: 180px; overflow: hidden;">
                        <img src="<?php echo $newsImg; ?>" alt="<?php echo attr($item['title']); ?>" class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <small class="text-muted mb-2"><?php echo date('M d, Y', strtotime($item['publication_date'])); ?></small>
                        <h6 class="fw-bold text-dark mb-2"><?php echo e($item['title']); ?></h6>
                        <p class="text-muted small mb-3 flex-grow-1"><?php echo e(mb_strimwidth($item['excerpt'], 0, 100, '...')); ?></p>
                        <a href="<?php echo url('news/' . $item['slug']); ?>" class="text-decoration-none fw-semibold small text-primary">
                            <?php echo $isFr ? 'Lire l\'article' : 'Read More'; ?> <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- SECTION 10: PROGRAM PHOTO STORIES & VISUAL GALLERY (CMS-CONNECTED) -->
<!-- ========================================================================= -->
<?php if (!empty($programGallery)): ?>
<section class="py-5 bg-white border-top" id="gallery">
    <div class="container py-lg-4">
        <div class="row align-items-end justify-content-between mb-4">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-camera-fill me-1"></i> <?php echo $isFr ? 'Récits en Images' : 'Photo Stories'; ?>
                </span>
                <h2 class="display-6 fw-bold text-dark mb-0">
                    <?php echo $isFr ? 'Galerie du Programme' : 'Program Visual Gallery'; ?>
                </h2>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('gallery'); ?>" class="btn btn-outline-primary rounded-pill px-3 fw-semibold">
                    <?php echo $isFr ? 'Voir Toute la Galerie' : 'View All Gallery'; ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($programGallery as $pg): 
                $pgCover = !empty($pg['cover_url']) ? $pg['cover_url'] : asset('images/hero/youth-1280.jpg');
                $pgUrl = url('gallery/' . $pg['slug']);
            ?>
            <div class="col-md-6 col-lg-3">
                <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-light hover-shadow transition">
                    <a href="<?php echo $pgUrl; ?>" class="d-block position-relative" style="aspect-ratio: 4/3; overflow: hidden; background: #0f172a;">
                        <img src="<?php echo $pgCover; ?>" alt="<?php echo attr($pg['title']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy">
                        <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75 text-white rounded-pill px-2 py-1 small">
                            <i class="bi bi-images me-1"></i><?php echo (int)$pg['photo_count']; ?>
                        </span>
                    </a>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h6 class="fw-bold text-dark mb-1 lh-sm">
                            <a href="<?php echo $pgUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo e(mb_strimwidth($pg['title'], 0, 60, '...')); ?>
                            </a>
                        </h6>
                        <div class="mt-auto pt-2 d-flex justify-content-between align-items-center small text-muted">
                            <span><?php echo !empty($pg['album_date']) ? date('M Y', strtotime($pg['album_date'])) : ''; ?></span>
                            <a href="<?php echo $pgUrl; ?>" class="text-primary fw-semibold text-decoration-none">
                                <?php echo $isFr ? 'Voir Photos' : 'View Photos'; ?> &rarr;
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
<!-- SECTION 11 & 12: PROGRAM PUBLICATIONS & DEDICATED OFFICIAL BROCHURE -->
<!-- ========================================================================= -->
<section class="py-5 bg-white border-top" id="publications">
    <div class="container py-lg-4">
        <!-- Dedicated Official Brochure Showcase Card -->
        <?php if ($hasBrochure): ?>
        <div class="brochure-feature-box p-4 p-md-5 mb-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white bg-opacity-20 backdrop-blur rounded-pill text-warning fw-bold small mb-3">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                        <span><?php echo $isFr ? 'BROCHURE OFFICIELLE' : 'OFFICIAL BROCHURE'; ?></span>
                    </div>

                    <h3 class="display-6 fw-bold text-white mb-3">
                        <?php echo e($brochure['title']); ?>
                    </h3>

                    <p class="text-white-50 fs-6 mb-4" style="line-height: 1.7;">
                        <?php echo e($brochure['short_description'] ?: 'Download the official program overview to explore our pedagogical approach, field activities, verified achievements, and institutional partnerships.'); ?>
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="<?php echo $brochureDownloadUrl; ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-4 shadow">
                            <i class="bi bi-download me-2"></i><?php echo $isFr ? 'Télécharger la Brochure' : 'Download Brochure'; ?>
                        </a>
                        <a href="<?php echo url('publications/' . $brochure['slug']); ?>" class="btn btn-outline-light btn-lg rounded-pill fw-semibold px-4">
                            <i class="bi bi-eye me-2"></i><?php echo $isFr ? 'Voir en Ligne' : 'Read Online'; ?>
                        </a>
                        <?php if (!empty($brochure['document_size'])): ?>
                            <span class="text-white-50 small">
                                <i class="bi bi-file-earmark-check me-1"></i> PDF · <?php echo round($brochure['document_size'] / (1024 * 1024), 1); ?> MB
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-4 text-center">
                    <div class="bg-white bg-opacity-10 backdrop-blur rounded-4 p-4 border border-white border-opacity-25 text-center shadow">
                        <i class="bi bi-file-earmark-pdf-fill text-warning display-1 mb-2 d-block"></i>
                        <h6 class="text-white fw-bold mb-1"><?php echo e($program['title']); ?></h6>
                        <small class="text-white-50 d-block mb-0"><?php echo $isFr ? 'Document Institutionnel' : 'Official Document'; ?> · Version <?php echo e($brochure['version'] ?: '2024.1'); ?></small>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Related Program Publications (if any exist) -->
        <?php if (!empty($publicationsList)): ?>
        <div class="mt-4">
            <h4 class="fw-bold text-dark mb-3">
                <i class="bi bi-folder2-open text-primary me-2"></i><?php echo $isFr ? 'Rapports & Documents Associés' : 'Program Publications & Resources'; ?>
            </h4>

            <div class="row g-3">
                <?php foreach ($publicationsList as $pub): ?>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 bg-light border d-flex align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-file-earmark-text text-primary fs-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark"><?php echo e($pub['title']); ?></h6>
                                <small class="text-muted"><?php echo e($pub['publication_type_name'] ?: 'Report'); ?> · <?php echo e($pub['year'] ?: date('Y')); ?></small>
                            </div>
                        </div>
                        <a href="<?php echo url('publications/' . $pub['slug']); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <?php echo $isFr ? 'Consulter' : 'View'; ?>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ========================================================================= -->
<!-- PROGRAM TEAM (staff linked to this program) -->
<!-- ========================================================================= -->
<?php if (!empty($programTeam)): ?>
<section class="py-5 border-top">
    <div class="container py-lg-3">
        <div class="text-center max-w-700 mx-auto mb-4">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                <i class="bi bi-people-fill me-1"></i> <?php echo $isFr ? 'Équipe du Programme' : 'Program Team'; ?>
            </span>
            <h2 class="fw-bold text-dark mb-0"><?php echo $isFr ? 'L\'Équipe' : 'Our Team'; ?></h2>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($programTeam as $member):
                $memberPhoto = staffPhotoUrl($member['photo']);
            ?>
            <div class="col-6 col-md-3 col-lg-2 text-center">
                <a href="<?php echo url('staff/' . $member['slug']); ?>" class="text-decoration-none">
                    <div class="rounded-circle mx-auto mb-2 overflow-hidden bg-light" style="width: 96px; height: 96px;">
                        <?php if ($memberPhoto): ?>
                            <img src="<?php echo attr($memberPhoto); ?>" alt="<?php echo attr($member['full_name']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy">
                        <?php else: ?>
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-primary fw-bold fs-4"><?php echo e(mb_strtoupper(mb_substr($member['full_name'], 0, 1))); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="fw-semibold text-dark small"><?php echo e($member['full_name']); ?></div>
                    <?php if (!empty($member['position_title'])): ?><div class="text-muted" style="font-size: 12px;"><?php echo e($member['position_title']); ?></div><?php endif; ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- EXPLORE OTHER PROGRAMS (CROSS-NAVIGATION) -->
<!-- ========================================================================= -->
<?php if (!empty($otherPrograms)): ?>
<section class="py-5 bg-light border-top">
    <div class="container py-lg-3">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h4 class="fw-bold text-dark mb-2"><?php echo $isFr ? 'Explorer les Autres Programmes' : 'Explore Other Programs'; ?></h4>
            <p class="text-muted small mb-0"><?php echo $isFr ? 'Découvrez les autres piliers de Vision Jeunesse Nouvelle' : 'Discover the other four foundational pillars of Vision Jeunesse Nouvelle'; ?></p>
        </div>

        <div class="row g-4">
            <?php foreach ($otherPrograms as $op): 
                $opImg = media_url($op['featured_image'] ?? '', 'images/programs/education/hero-group-photo.jpg');
            ?>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    <div style="height: 140px; overflow: hidden;">
                        <img src="<?php echo $opImg; ?>" alt="<?php echo attr($op['title']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy">
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h6 class="fw-bold text-dark mb-2"><?php echo e($op['title']); ?></h6>
                        <p class="text-muted small mb-3 flex-grow-1"><?php echo e(mb_strimwidth($op['short_description'], 0, 80, '...')); ?></p>
                        <a href="<?php echo url('programs/' . $op['slug']); ?>" class="text-decoration-none fw-semibold small text-primary mt-auto">
                            <?php echo $isFr ? 'Voir le programme' : 'View Program'; ?> <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
