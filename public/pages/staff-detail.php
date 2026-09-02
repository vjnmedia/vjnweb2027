<?php
/**
 * Staff Profile — Vision Jeunesse Nouvelle
 * Editorial single-person profile: photo, role, biography, and whatever
 * related content genuinely exists (programs/projects) — sections with
 * nothing to show are simply omitted.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');
$pageHasStaff = true;

$staffSlug = isset($slug) ? $slug : ($_GET['slug'] ?? '');
$member = $staffSlug ? StaffRepository::getBySlugPublic($staffSlug) : null;

if (!$member) {
    http_response_code(404);
    $pageTitle = $isFr ? 'Profil Introuvable' : 'Profile Not Found';
    require_once INCLUDES_DIR . '/header.php';
    require_once INCLUDES_DIR . '/navbar.php';
    ?>
    <div class="container py-5 text-center" style="min-height: 50vh; display:flex; flex-direction:column; justify-content:center; align-items:center;">
        <i class="bi bi-person-x display-1 text-warning mb-3"></i>
        <h1 class="fw-bold mb-3"><?php echo $isFr ? 'Profil Introuvable' : 'Profile Not Found'; ?></h1>
        <p class="lead text-muted mb-4"><?php echo $isFr ? 'Ce membre de l\'équipe n\'existe pas ou n\'est plus publié.' : 'This team member does not exist or is no longer published.'; ?></p>
        <a href="<?php echo url('staff'); ?>" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> <?php echo $isFr ? 'Retour à l\'Équipe' : 'Back to Our Team'; ?>
        </a>
    </div>
    <?php
    require_once INCLUDES_DIR . '/footer.php';
    exit;
}

// SEO — admin-set values win; otherwise a plain, honest default (no invented claims)
$pageTitle = !empty($member['seo_title']) ? $member['seo_title'] : $member['full_name'] . ' | ' . SITE_NAME;
$pageDescription = !empty($member['seo_description'])
    ? $member['seo_description']
    : trim(strip_tags($member['short_bio'] ?: ($member['position_title'] ?? '') . ' at Vision Jeunesse Nouvelle'));
$ogImage = staffPhotoUrl($member['photo']) ?: (SITE_URL . '/assets/images/logo.png');

$programs = StaffRepository::getProgramsForStaff($member['id']);
$projects = StaffRepository::getProjectsForStaff($member['id']);
$photoUrl = staffPhotoUrl($member['photo']);

$initials = mb_strtoupper(mb_substr(($first = preg_split('/\s+/', trim($member['full_name'])))[0] ?? '', 0, 1)
    . (count($first) > 1 ? mb_substr(end($first), 0, 1) : ''));

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<div class="staff-page">

<!-- Profile hero -->
<section class="profile-hero py-5">
    <div class="profile-hero__pattern"></div>
    <div class="container position-relative py-lg-3" style="z-index: 2;">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb breadcrumb-light mb-0">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>" class="text-white-50 text-decoration-none"><?php echo $isFr ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item"><a href="<?php echo url('staff'); ?>" class="text-white-50 text-decoration-none"><?php echo $isFr ? 'Notre Équipe' : 'Our Team'; ?></a></li>
                <li class="breadcrumb-item active text-white fw-semibold" aria-current="page"><?php echo e($member['full_name']); ?></li>
            </ol>
        </nav>

        <div class="d-flex flex-column flex-md-row align-items-md-end gap-4">
            <?php if ($photoUrl): ?>
                <img src="<?php echo attr($photoUrl); ?>" alt="<?php echo attr($member['full_name']); ?>" class="profile-photo">
            <?php else: ?>
                <div class="profile-photo-fallback"><?php echo e($initials); ?></div>
            <?php endif; ?>

            <div class="flex-grow-1">
                <?php if ($member['is_leadership']): ?>
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold shadow-sm mb-2">
                        <i class="bi bi-star-fill me-1"></i> <?php echo $isFr ? 'Direction' : 'Leadership'; ?>
                    </span>
                <?php endif; ?>
                <h1 class="display-6 fw-bold mb-1 text-white"><?php echo e($member['full_name']); ?></h1>
                <?php if (!empty($member['position_title'])): ?>
                    <p class="fs-5 text-white mb-0"><?php echo e($member['position_title']); ?></p>
                <?php endif; ?>
                <?php if (!empty($member['department_name'])): ?>
                    <p class="text-white-50 mb-3"><?php echo e($member['department_name']); ?></p>
                <?php endif; ?>

                <?php
                $hasContact = !empty($member['email']) || !empty($member['linkedin_url']) || !empty($member['website_url']) || (!empty($member['show_phone_publicly']) && !empty($member['phone']));
                ?>
                <?php if ($hasContact): ?>
                <div class="profile-links mt-3">
                    <?php if (!empty($member['email'])): ?>
                        <a href="mailto:<?php echo attr($member['email']); ?>" class="profile-link-btn"><i class="bi bi-envelope-fill"></i> <?php echo $isFr ? 'Email' : 'Email'; ?></a>
                    <?php endif; ?>
                    <?php if (!empty($member['show_phone_publicly']) && !empty($member['phone'])): ?>
                        <a href="tel:<?php echo attr($member['phone']); ?>" class="profile-link-btn"><i class="bi bi-telephone-fill"></i> <?php echo e($member['phone']); ?></a>
                    <?php endif; ?>
                    <?php if (!empty($member['linkedin_url'])): ?>
                        <a href="<?php echo attr($member['linkedin_url']); ?>" target="_blank" rel="noopener" class="profile-link-btn"><i class="bi bi-linkedin"></i> LinkedIn</a>
                    <?php endif; ?>
                    <?php if (!empty($member['website_url'])): ?>
                        <a href="<?php echo attr($member['website_url']); ?>" target="_blank" rel="noopener" class="profile-link-btn"><i class="bi bi-globe"></i> <?php echo $isFr ? 'Site Web' : 'Website'; ?></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="container overflow-hidden">
    <div class="row g-4 g-lg-5">
        <div class="col-lg-8">

            <?php if (!empty($member['biography'])): ?>
            <section class="profile-section">
                <h2 class="profile-section__title"><i class="bi bi-person-lines-fill"></i> <?php echo $isFr ? 'À Propos' : 'About'; ?></h2>
                <div class="profile-bio"><?php echo $member['biography']; ?></div>
            </section>
            <?php elseif (!empty($member['short_bio'])): ?>
            <section class="profile-section">
                <h2 class="profile-section__title"><i class="bi bi-person-lines-fill"></i> <?php echo $isFr ? 'À Propos' : 'About'; ?></h2>
                <p class="profile-bio"><?php echo e($member['short_bio']); ?></p>
            </section>
            <?php endif; ?>

            <?php if (!empty($programs)): ?>
            <section class="profile-section">
                <h2 class="profile-section__title"><i class="bi bi-layers-fill"></i> <?php echo $isFr ? 'Programmes' : 'Programs'; ?></h2>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($programs as $p): ?>
                        <a href="<?php echo url('programs/' . $p['slug']); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            <i class="bi <?php echo attr($p['icon'] ?: 'bi-star'); ?> me-1"></i><?php echo e($p['title']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <?php if (!empty($projects)): ?>
            <section class="profile-section">
                <h2 class="profile-section__title"><i class="bi bi-kanban-fill"></i> <?php echo $isFr ? 'Projets Associés' : 'Related Projects'; ?></h2>
                <div class="row g-3">
                    <?php foreach ($projects as $proj):
                        $projImg = !empty($proj['featured_image']) ? media_url($proj['featured_image']) : null;
                        $projProgram = Database::fetchOne("SELECT slug FROM programs WHERE id = ?", [$proj['program_id']]);
                    ?>
                        <div class="col-md-6">
                            <?php if ($projProgram): ?>
                                <a href="<?php echo url('programs/' . $projProgram['slug']); ?>" class="related-project-card">
                            <?php else: ?>
                                <div class="related-project-card">
                            <?php endif; ?>
                                <?php if ($projImg): ?>
                                    <img src="<?php echo attr($projImg); ?>" alt="" class="related-project-card__img" loading="lazy">
                                <?php else: ?>
                                    <div class="related-project-card__img d-flex align-items-center justify-content-center text-primary"><i class="bi bi-kanban fs-3"></i></div>
                                <?php endif; ?>
                                <div class="min-width-0">
                                    <div class="fw-bold text-dark text-truncate"><?php echo e($proj['name']); ?></div>
                                    <?php if (!empty($proj['role'])): ?><div class="small text-primary"><?php echo e($proj['role']); ?></div><?php endif; ?>
                                    <span class="badge bg-light text-dark border small mt-1"><?php echo e(ucfirst($proj['status'])); ?></span>
                                </div>
                            <?php if ($projProgram): ?></a><?php else: ?></div><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="profile-section">
                <div class="profile-meta-card">
                    <?php if (!empty($member['department_name'])): ?>
                        <div class="profile-meta-row">
                            <i class="bi bi-diagram-3"></i>
                            <div>
                                <div class="small text-muted"><?php echo $isFr ? 'Département' : 'Department'; ?></div>
                                <div class="fw-semibold"><?php echo e($member['department_name']); ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($member['position_title'])): ?>
                        <div class="profile-meta-row">
                            <i class="bi bi-briefcase"></i>
                            <div>
                                <div class="small text-muted"><?php echo $isFr ? 'Poste' : 'Position'; ?></div>
                                <div class="fw-semibold"><?php echo e($member['position_title']); ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="profile-meta-row">
                        <i class="bi bi-person-workspace"></i>
                        <div>
                            <div class="small text-muted"><?php echo $isFr ? 'Statut' : 'Employment'; ?></div>
                            <div class="fw-semibold"><?php echo e(ucwords(str_replace('_', ' ', $member['employment_status']))); ?></div>
                        </div>
                    </div>
                </div>

                <a href="<?php echo url('staff'); ?>" class="btn btn-outline-primary w-100 rounded-pill mt-3 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> <?php echo $isFr ? 'Retour à l\'Équipe' : 'Back to Staff Directory'; ?>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="py-5"></div>

</div><!-- /.staff-page -->

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
