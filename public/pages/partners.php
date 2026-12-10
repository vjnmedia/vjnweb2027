<?php
/**
 * Partners Page
 * Displays partner organizations, international donors, and collaborators
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = $lang === 'fr' ? 'Nos Partenaires' : 'Our Partners & Donors';
$pageDescription = $lang === 'fr'
    ? 'Découvrez les organisations et bailleurs de fonds qui soutiennent Vision Jeunesse Nouvelle.'
    : 'Discover the institutional partners, NGOs, and donors supporting Vision Jeunesse Nouvelle in Rwanda.';

$selectedCategory = $_GET['cat'] ?? 'All';

// Fetch from database
$categories = PartnerRepository::getCategories();
$partners = PartnerRepository::getAll(true, $selectedCategory !== 'All' ? $selectedCategory : null);

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('partners', $pageTitle, $pageDescription);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';

// Editable copy — Admin → Pages → Partners
$partnersHero = page_section('partners', 'hero');
$partnersCta = page_section('partners', 'cta');
?>

<!-- Page Header Hero -->
<?php if (!page_section_hidden('partners', 'hero')): ?>
<section class="bg-primary text-white py-5 position-relative overflow-hidden">
    <div class="container py-4 position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-semibold mb-3">
                    <i class="bi bi-buildings-fill me-1"></i>
                    <?php echo $lang === 'fr'
                        ? e($partnersHero['eyebrow_fr'] ?? $partnersHero['eyebrow'] ?? 'Partenariats Stratégiques')
                        : e($partnersHero['eyebrow'] ?? 'Strategic Partnerships'); ?>
                </span>
                <h1 class="display-4 fw-bold mb-3">
                    <?php echo $lang === 'fr'
                        ? e($partnersHero['heading_fr'] ?? $partnersHero['heading'] ?? 'Nos Partenaires & Bailleurs')
                        : e($partnersHero['heading'] ?? 'Our Partners & Donors'); ?>
                </h1>
                <p class="lead text-white-50 mb-0">
                    <?php echo $lang === 'fr'
                        ? e($partnersHero['description_fr'] ?? $partnersHero['description'] ?? "Nous collaborons avec des institutions gouvernementales, des ONG internationales et des donateurs engagés pour maximiser l'impact auprès des jeunes.")
                        : e($partnersHero['description'] ?? 'Collaborating with government agencies, international organizations, and community partners to transform youth development in Rwanda.'); ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                <div class="d-inline-flex bg-white bg-opacity-10 backdrop-blur rounded-4 p-3 text-start border border-white border-opacity-25">
                    <div class="me-3">
                        <i class="bi bi-buildings fs-1 text-warning"></i>
                    </div>
                    <div>
                        <div class="h3 fw-bold mb-0 text-white"><?php echo count($partners); ?>+</div>
                        <div class="small text-white-50"><?php echo $lang === 'fr' ? 'Partenaires Actifs' : 'Active Collaborators'; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Category Filter Tabs -->
<section class="py-3 bg-light border-bottom sticky-top shadow-sm" style="top: 0; z-index: 1020;">
    <div class="container">
        <ul class="nav nav-pills flex-nowrap overflow-auto py-1" role="tablist">
            <li class="nav-item me-2">
                <a class="nav-link rounded-pill px-4 fw-semibold <?php echo $selectedCategory === 'All' ? 'active' : 'text-dark bg-white border'; ?>" 
                   href="<?php echo url('partners'); ?>">
                    <?php echo $lang === 'fr' ? 'Tous' : 'All Partners'; ?>
                </a>
            </li>
            <?php foreach ($categories as $cat): ?>
                <li class="nav-item me-2">
                    <a class="nav-link rounded-pill px-4 fw-semibold <?php echo $selectedCategory === $cat ? 'active' : 'text-dark bg-white border'; ?>" 
                       href="<?php echo url('partners?cat=' . urlencode($cat)); ?>">
                        <?php echo e($cat); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- Partners Grid Section -->
<section class="py-5 bg-light min-vh-50">
    <div class="container">
        <?php if (empty($partners)): ?>
            <div class="text-center py-5">
                <i class="bi bi-building-slash display-1 text-muted"></i>
                <h3 class="mt-3 text-secondary"><?php echo $lang === 'fr' ? 'Aucun partenaire trouvé' : 'No partners found'; ?></h3>
                <p class="text-muted"><?php echo $lang === 'fr' ? 'Aucun partenaire dans cette catégorie pour le moment.' : 'No partner organizations found in this category.'; ?></p>
                <a href="<?php echo url('partners'); ?>" class="btn btn-outline-primary">
                    <?php echo $lang === 'fr' ? 'Voir tous les partenaires' : 'View all partners'; ?>
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($partners as $partner): 
                    $hasLogo = !empty($partner['logo']) && file_exists(PUBLIC_DIR . '/assets/images/partners/' . $partner['logo']);
                    $logoUrl = $hasLogo ? asset('images/partners/' . rawurlencode($partner['logo'])) : null;
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-column hover-shadow transition">
                        <!-- Partner Logo Container -->
                        <div class="bg-white p-4 text-center d-flex align-items-center justify-content-center border-bottom" style="height: 150px;">
                            <?php if ($hasLogo): ?>
                                <img src="<?php echo $logoUrl; ?>" 
                                     alt="<?php echo attr($partner['name']); ?>" 
                                     class="img-fluid" 
                                     style="max-height: 90px; max-width: 100%; object-fit: contain;"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="text-center">
                                    <i class="bi bi-building fs-1 text-primary opacity-50"></i>
                                    <div class="small fw-bold text-dark mt-1"><?php echo e($partner['name']); ?></div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Card Body -->
                        <div class="card-body d-flex flex-column p-4">
                            <?php if (!empty($partner['category'])): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold rounded-pill align-self-start mb-2 small">
                                    <?php echo e($partner['category']); ?>
                                </span>
                            <?php endif; ?>

                            <h5 class="card-title fw-bold text-dark mb-2">
                                <?php echo e($partner['name']); ?>
                            </h5>

                            <p class="card-text text-muted small flex-grow-1 line-clamp-3">
                                <?php echo e($partner['description'] ?: 'Collaborating with Vision Jeunesse Nouvelle to deliver sustainable community development and youth empowering programs in Rwanda.'); ?>
                            </p>

                            <div class="border-top pt-3 mt-3">
                                <?php if (!empty($partner['website'])): ?>
                                    <a href="<?php echo attr($partner['website']); ?>" 
                                       target="_blank" 
                                       rel="noopener noreferrer" 
                                       class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-semibold d-flex align-items-center justify-content-center">
                                        <span><?php echo $lang === 'fr' ? 'Visiter le site' : 'Visit Website'; ?></span>
                                        <i class="bi bi-box-arrow-up-right ms-2 small"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small d-inline-flex align-items-center">
                                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                                        <?php echo $lang === 'fr' ? 'Partenaire vérifié' : 'Verified Partner'; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Partnership CTA Banner -->
<?php if (!page_section_hidden('partners', 'cta')): ?>
<section class="py-5 bg-white border-top">
    <div class="container text-center py-3">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-3">
                    <?php echo $lang === 'fr'
                        ? e($partnersCta['label_fr'] ?? $partnersCta['label'] ?? 'Collaborez avec nous')
                        : e($partnersCta['label'] ?? 'Partner With Us'); ?>
                </span>
                <h2 class="fw-bold mb-3">
                    <?php echo $lang === 'fr'
                        ? e($partnersCta['heading_fr'] ?? $partnersCta['heading'] ?? 'Devenez Partenaire de Vision Jeunesse Nouvelle')
                        : e($partnersCta['heading'] ?? 'Become a Partner with Vision Jeunesse Nouvelle'); ?>
                </h2>
                <p class="text-muted mb-4 lead fs-6">
                    <?php echo $lang === 'fr'
                        ? e($partnersCta['description_fr'] ?? $partnersCta['description'] ?? "Ensemble, créons des opportunités durables d'éducation, d'emploi et de paix pour la jeunesse rwandaise.")
                        : e($partnersCta['description'] ?? 'Join our growing network of donors, technical partners, and community leaders working together to build a brighter future for the youth.'); ?>
                </p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="<?php echo url($partnersCta['primary_url'] ?? 'contact'); ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-envelope-fill me-1"></i>
                        <?php echo $lang === 'fr'
                            ? e($partnersCta['primary_text_fr'] ?? $partnersCta['primary_text'] ?? 'Initier un Partenariat')
                            : e($partnersCta['primary_text'] ?? 'Inquire About Partnership'); ?>
                    </a>
                    <a href="<?php echo url($partnersCta['secondary_url'] ?? 'donate'); ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-heart-fill me-1"></i>
                        <?php echo $lang === 'fr'
                            ? e($partnersCta['secondary_text_fr'] ?? $partnersCta['secondary_text'] ?? 'Faire un Don')
                            : e($partnersCta['secondary_text'] ?? 'Support Our Programs'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
require_once INCLUDES_DIR . '/footer.php';
?>
