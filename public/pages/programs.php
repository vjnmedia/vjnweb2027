<?php
/**
 * Programs Listing Page - Vision Jeunesse Nouvelle
 * Professional, editorial presentation of VJN's 5 core youth development programs.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

$pageTitle = $isFr 
    ? 'Nos Programmes - Vision Jeunesse Nouvelle | 5 Piliers d\'Autonomisation' 
    : 'Our Programs - Vision Jeunesse Nouvelle | 5 Pillars of Youth Empowerment';

$pageDescription = $isFr
    ? 'Découvrez les cinq programmes majeurs de Vision Jeunesse Nouvelle : Sport, Culture & Arts, Éducation & TVET, Consolidation de la Paix, Autonomisation Économique et Santé.'
    : 'Explore Vision Jeunesse Nouvelle’s five core programs: Sports, Culture & Arts, Education & TVET, Peace Building, Economic Empowerment, and Youth Health in Rwanda.';

// Fetch dynamic programs from database
$programs = ProgramRepository::getAllPublished();

// Editable copy — Admin → Pages → Programs
$programsHero = page_section('programs', 'hero');
$programsIntro = page_section('programs', 'introduction');
$programsCta = page_section('programs', 'cta');

// Split into featured spotlight and full list
$featuredProgram = null;
foreach ($programs as $p) {
    if (!empty($p['is_featured'])) {
        $featuredProgram = $p;
        break;
    }
}
if (!$featuredProgram && !empty($programs)) {
    $featuredProgram = $programs[0];
}

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('programs', $pageTitle, $pageDescription);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<!-- Custom Styling for Programs Index -->
<style>
.programs-hero-banner {
    background: linear-gradient(135deg, #092047 0%, #0d47a1 50%, #00695c 100%);
    position: relative;
    overflow: hidden;
    color: #ffffff;
}
.programs-pattern-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1.5px, transparent 1.5px);
    background-size: 28px 28px;
    opacity: 0.6;
    pointer-events: none;
}
.editorial-program-row {
    border-radius: 1.5rem;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    overflow: hidden;
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    margin-bottom: 2.5rem;
}
.editorial-program-row:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px -10px rgba(13, 71, 161, 0.12);
    border-color: #bfdbfe;
}
.editorial-img-wrapper {
    position: relative;
    min-height: 340px;
    height: 100%;
    overflow: hidden;
}
.editorial-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}
.editorial-program-row:hover .editorial-img-wrapper img {
    transform: scale(1.05);
}
.area-tag-pill {
    background: #f1f5f9;
    color: #334155;
    font-size: 0.825rem;
    font-weight: 500;
    padding: 5px 12px;
    border-radius: 100px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid #e2e8f0;
}
.featured-spotlight-card {
    border-radius: 1.5rem;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: #ffffff;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.1);
}
</style>

<!-- 1. Hero Introduction -->
<?php if (!page_section_hidden('programs', 'hero')): ?>
<section class="programs-hero-banner py-5">
    <div class="programs-pattern-overlay"></div>
    <div class="container position-relative py-lg-5 my-3" style="z-index: 2;">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb breadcrumb-light mb-0">
                <li class="breadcrumb-item"><a href="<?php echo url('/'); ?>" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i><?php echo $isFr ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item active text-white fw-semibold" aria-current="page"><?php echo $isFr ? 'Nos Programmes' : 'Our Programs'; ?></li>
            </ol>
        </nav>

        <div class="row align-items-center g-5">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold shadow-sm mb-3">
                    <i class="bi bi-layers-fill me-1"></i>
                    <?php echo $isFr
                        ? e($programsHero['eyebrow_fr'] ?? $programsHero['eyebrow'] ?? "Cadre d'Intervention Holistique")
                        : e($programsHero['eyebrow'] ?? '5 Comprehensive Focus Pillars'); ?>
                </span>

                <h1 class="display-3 fw-bold mb-4 text-white lh-sm">
                    <?php echo $isFr
                        ? e($programsHero['heading_fr'] ?? $programsHero['heading'] ?? "Nos Programmes d'Autonomisation")
                        : e($programsHero['heading'] ?? 'Our Strategic Programs'); ?>
                </h1>

                <p class="lead text-white-50 mb-4 fs-5 pe-lg-4 lh-base">
                    <?php echo $isFr
                        ? e($programsHero['description_fr'] ?? $programsHero['description'] ?? 'À travers nos cinq programmes majeurs, Vision Jeunesse Nouvelle développe les talents, les capacités techniques, les valeurs civiques et les opportunités économiques des jeunes rwandais pour bâtir une société autonome et pacifique.')
                        : e($programsHero['description'] ?? 'Vision Jeunesse Nouvelle empowers young Rwandans through five integrated pillars—transforming untapped potential into marketable vocational mastery, athletic excellence, civic dialogue, cooperative enterprise, and healthy living.'); ?>
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo attr($programsHero['primary_url'] ?? '#all-programs'); ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-4 shadow">
                        <i class="bi bi-grid-3x3-gap-fill me-2"></i><?php echo $isFr
                            ? e($programsHero['primary_text_fr'] ?? $programsHero['primary_text'] ?? 'Explorer les 5 Programmes')
                            : e($programsHero['primary_text'] ?? 'Explore All 5 Programs'); ?>
                    </a>
                    <a href="<?php echo url($programsHero['secondary_url'] ?? 'publications'); ?>" class="btn btn-outline-light btn-lg rounded-pill fw-semibold px-4">
                        <i class="bi bi-file-earmark-pdf me-2"></i><?php echo $isFr
                            ? e($programsHero['secondary_text_fr'] ?? $programsHero['secondary_text'] ?? 'Bibliothèque de Documents')
                            : e($programsHero['secondary_text'] ?? 'Document Library'); ?>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex flex-column bg-white bg-opacity-10 backdrop-blur rounded-4 p-4 text-start border border-white border-opacity-25 shadow-lg max-w-350">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p-3 bg-warning text-dark rounded-circle fs-3">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <div>
                            <div class="h4 fw-bold text-white mb-0"><?php echo $isFr ? '5 Piliers' : '5 Pillars'; ?></div>
                            <small class="text-white-50"><?php echo $isFr ? 'Domaines d\'Action' : 'Core Disciplines'; ?></small>
                        </div>
                    </div>
                    <hr class="border-white border-opacity-25 my-2">
                    <p class="small text-white-50 mb-0">
                        <?php echo $isFr
                            ? 'Chaque programme dispose d\'une brochure officielle téléchargeable et de projets concrets sur le terrain.'
                            : 'Every program is backed by verified field projects, dedicated trainers, and downloadable official brochures.'; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 2. Main Programs Editorial Section -->
<section class="py-5 bg-light" id="all-programs">
    <div class="container py-lg-4">
        <?php if (!page_section_hidden('programs', 'introduction')): ?>
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-compass me-1"></i>
                <?php echo $isFr
                    ? e($programsIntro['eyebrow_fr'] ?? $programsIntro['eyebrow'] ?? "Nos Domaines d'Action")
                    : e($programsIntro['eyebrow'] ?? 'Core Areas of Intervention'); ?>
            </span>
            <h2 class="display-5 fw-bold text-dark mb-3">
                <?php echo $isFr
                    ? e($programsIntro['heading_fr'] ?? $programsIntro['heading'] ?? "Découvrez Nos 5 Programmes d'Impact")
                    : e($programsIntro['heading'] ?? 'Explore Our 5 Signature Programs'); ?>
            </h2>
            <div class="text-muted fs-5">
                <?php echo $isFr
                    ? ($programsIntro['body_html_fr'] ?? $programsIntro['body_html'] ?? '<p>Chaque programme répond aux besoins spécifiques de la jeunesse rwandaise avec des activités concrètes et des résultats mesurables.</p>')
                    : ($programsIntro['body_html'] ?? '<p>Each program is custom-tailored to equip Rwandan youth with dignity, resilience, and lifelong self-reliance.</p>'); ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Loop Over the 5 Programs with Rich Editorial Layout -->
        <?php foreach ($programs as $index => $program): 
            $isEven = ($index % 2 === 0);
            $areasOfWork = !empty($program['areas_of_work']) ? json_decode($program['areas_of_work'], true) : [];
            $hasBrochure = !empty($program['brochure_file']);
            $brochureUrl = url('programs/' . $program['slug'] . '/brochure');
            $detailUrl = url('programs/' . $program['slug']);
            
            // Image fallback
            $imageSrc = media_url($program['featured_image'] ?? '', 'images/programs/education/hero-group-photo.jpg');
        ?>
        <div class="editorial-program-row">
            <div class="row g-0 align-items-stretch">
                <!-- Image Column (Alternating Left/Right) -->
                <div class="col-lg-5 <?php echo $isEven ? 'order-lg-1' : 'order-lg-2'; ?>">
                    <div class="editorial-img-wrapper">
                        <img src="<?php echo $imageSrc; ?>" alt="<?php echo attr($program['title']); ?>" loading="lazy">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-primary text-white fw-bold rounded-pill px-3 py-2 shadow-sm">
                                <i class="bi <?php echo $program['icon'] ?: 'bi-star'; ?> me-1"></i> <?php echo $isFr ? 'Programme' : 'Program'; ?> 0<?php echo $index + 1; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Content Column -->
                <div class="col-lg-7 <?php echo $isEven ? 'order-lg-2' : 'order-lg-1'; ?> p-4 p-md-5 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <h3 class="fw-bold text-dark mb-0">
                                <a href="<?php echo $detailUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                    <?php echo e($program['title']); ?>
                                </a>
                            </h3>
                        </div>

                        <?php if (!empty($program['subtitle'])): ?>
                            <p class="text-primary fw-semibold mb-3 fs-6">
                                <?php echo e($program['subtitle']); ?>
                            </p>
                        <?php endif; ?>

                        <p class="text-muted mb-4" style="line-height: 1.7;">
                            <?php echo e($program['short_description']); ?>
                        </p>

                        <!-- Areas of Intervention Tags -->
                        <?php if (!empty($areasOfWork)): ?>
                        <div class="mb-4">
                            <div class="small fw-bold text-uppercase tracking-wider text-muted mb-2">
                                <i class="bi bi-check2-circle text-success me-1"></i> <?php echo $isFr ? 'Axes d\'Intervention :' : 'Key Focus Areas:'; ?>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach (array_slice($areasOfWork, 0, 5) as $area): ?>
                                    <span class="area-tag-pill">
                                        <i class="bi bi-dot text-primary"></i> <?php echo e($area); ?>
                                    </span>
                                <?php endforeach; ?>
                                <?php if (count($areasOfWork) > 5): ?>
                                    <span class="area-tag-pill text-primary fw-semibold">
                                        +<?php echo count($areasOfWork) - 5; ?> <?php echo $isFr ? 'de plus' : 'more'; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-3 border-top d-flex flex-wrap align-items-center gap-3">
                        <a href="<?php echo $detailUrl; ?>" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                            <?php echo $isFr ? 'Découvrir le Programme' : 'Explore Program'; ?> <i class="bi bi-arrow-right ms-1"></i>
                        </a>

                        <?php if ($hasBrochure): ?>
                            <a href="<?php echo $brochureUrl; ?>" class="btn btn-outline-dark rounded-pill px-3 fw-semibold">
                                <i class="bi bi-file-earmark-pdf text-danger me-1"></i> <?php echo $isFr ? 'Brochure PDF' : 'Download Brochure'; ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 3. High Impact Call to Action -->
<?php if (!page_section_hidden('programs', 'cta')): ?>
<section class="py-5 bg-primary text-white position-relative overflow-hidden">
    <div class="container position-relative py-lg-3 text-center" style="z-index: 2;">
        <div class="max-w-700 mx-auto">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                <i class="bi bi-hand-thumbs-up-fill me-1"></i>
                <?php echo $isFr
                    ? e($programsCta['label_fr'] ?? $programsCta['label'] ?? 'Partenariats & Soutien')
                    : e($programsCta['label'] ?? 'Partner with Our Programs'); ?>
            </span>
            <h2 class="display-5 fw-bold mb-3 text-white">
                <?php echo $isFr
                    ? e($programsCta['heading_fr'] ?? $programsCta['heading'] ?? "Investissez dans l'Avenir de la Jeunesse au Rwanda")
                    : e($programsCta['heading'] ?? "Invest in the Future of Rwanda's Youth"); ?>
            </h2>
            <p class="lead text-white-50 mb-4 fs-5">
                <?php echo $isFr
                    ? e($programsCta['description_fr'] ?? $programsCta['description'] ?? "Chaque contribution finance directement des kits d'outils professionnels, des ateliers de consolidation de la paix et des soins de santé essentiels pour les jeunes vulnérables.")
                    : e($programsCta['description'] ?? 'Support vocational scholarships, sports gear, health checkups, and peace camps that directly empower vulnerable adolescents.'); ?>
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="<?php echo url($programsCta['primary_url'] ?? 'donate'); ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-5 shadow">
                    <i class="bi bi-heart-fill text-danger me-2"></i><?php echo $isFr
                        ? e($programsCta['primary_text_fr'] ?? $programsCta['primary_text'] ?? 'Faire un Don')
                        : e($programsCta['primary_text'] ?? 'Donate Now'); ?>
                </a>
                <a href="<?php echo url($programsCta['secondary_url'] ?? 'contact'); ?>" class="btn btn-outline-light btn-lg rounded-pill fw-semibold px-4">
                    <i class="bi bi-envelope-fill me-2"></i><?php echo $isFr
                        ? e($programsCta['secondary_text_fr'] ?? $programsCta['secondary_text'] ?? 'Devenir Partenaire')
                        : e($programsCta['secondary_text'] ?? 'Partner With Us'); ?>
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
