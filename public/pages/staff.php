<?php
/**
 * Staff Directory — Vision Jeunesse Nouvelle
 * Editorial team directory: leadership band, then staff grouped by
 * department. Search/filter collapses to a flat result grid.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');
$pageHasStaff = true;

$pageTitle = $isFr
    ? 'Notre Équipe - Vision Jeunesse Nouvelle'
    : 'Meet Our Team - Vision Jeunesse Nouvelle';
$pageDescription = $isFr
    ? 'Derrière Vision Jeunesse Nouvelle se trouve une équipe engagée qui travaille aux côtés des jeunes et des communautés.'
    : 'Behind Vision Jeunesse Nouvelle is a team of committed people working alongside young people and communities.';

$search = trim($_GET['search'] ?? '');
$departmentId = $_GET['department_id'] ?? '';
$programId = $_GET['program_id'] ?? '';
$hasFilter = ($search !== '' || $departmentId !== '' || $programId !== '');

$departments = DepartmentRepository::getWithPublicStaff();
$programsWithStaff = Database::fetchAll(
    "SELECT DISTINCT p.id, p.title FROM programs p
     INNER JOIN staff_programs sp ON sp.program_id = p.id
     INNER JOIN staff s ON s.id = sp.staff_id AND s.is_public = 1 AND s.status = 'active'
     WHERE p.status = 'published' ORDER BY p.display_order"
);

if ($hasFilter) {
    $filterResults = StaffRepository::getPublicDirectory([
        'search' => $search,
        'department_id' => $departmentId ?: null,
        'program_id' => $programId ?: null,
    ]);
    $leadership = [];
    $groups = [];
} else {
    $leadership = StaffRepository::getLeadership();
    $groups = StaffRepository::getGroupedByDepartment();
    $filterResults = [];
}

/** Card-friendly initials, e.g. "Vital RINGUYENEZA" -> "VR". */
function staffInitials($name) {
    $parts = preg_split('/\s+/', trim($name));
    $first = mb_substr($parts[0] ?? '', 0, 1);
    $last = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';
    return mb_strtoupper($first . $last);
}

function staffFilterUrl(array $overrides = []) {
    $params = array_merge($_GET, $overrides);
    foreach ($params as $k => $v) {
        if ($v === null || $v === '') unset($params[$k]);
    }
    return url('staff') . (count($params) ? '?' . http_build_query($params) : '');
}

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('staff', $pageTitle, $pageDescription);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';

// Editable copy — Admin → Pages → Staff
$staffHero = page_section('staff', 'hero');
$staffCta = page_section('staff', 'cta');
?>

<div class="staff-page">

<!-- Intro band -->
<?php if (!page_section_hidden('staff', 'hero')): ?>
<section class="staff-hero py-5">
    <div class="staff-hero__pattern"></div>
    <div class="container position-relative py-lg-4" style="z-index: 2;">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-light mb-0">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i><?php echo $isFr ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item active text-white fw-semibold" aria-current="page"><?php echo $isFr ? 'Notre Équipe' : 'Our Team'; ?></li>
            </ol>
        </nav>

        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-2 text-white">
                    <?php echo $isFr
                        ? e($staffHero['heading_fr'] ?? $staffHero['heading'] ?? 'Rencontrez Notre Équipe')
                        : e($staffHero['heading'] ?? 'Meet Our Team'); ?>
                </h1>
                <p class="lead text-white-50 mb-0 fs-6">
                    <?php echo $isFr
                        ? e($staffHero['description_fr'] ?? $staffHero['description'] ?? 'Derrière Vision Jeunesse Nouvelle se trouve une équipe engagée qui travaille aux côtés des jeunes et des communautés pour créer des opportunités, développer des talents et contribuer au développement durable.')
                        : e($staffHero['description'] ?? 'Behind Vision Jeunesse Nouvelle is a team of committed people working alongside young people and communities to create opportunities, develop talents and contribute to sustainable development.'); ?>
                </p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="py-5 bg-light">
    <div class="container">

        <!-- Toolbar -->
        <form method="get" class="staff-toolbar mb-5">
            <div class="staff-search">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="<?php echo attr($search); ?>" placeholder="<?php echo attr($isFr ? 'Rechercher par nom, poste...' : 'Search by name, role, department...'); ?>">
            </div>
            <select name="department_id" class="staff-select" onchange="this.form.submit()">
                <option value=""><?php echo $isFr ? 'Tous les Départements' : 'All Departments'; ?></option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?php echo (int)$d['id']; ?>" <?php echo (string)$departmentId === (string)$d['id'] ? 'selected' : ''; ?>><?php echo e($d['name']); ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($programsWithStaff)): ?>
            <select name="program_id" class="staff-select" onchange="this.form.submit()">
                <option value=""><?php echo $isFr ? 'Tous les Programmes' : 'All Programs'; ?></option>
                <?php foreach ($programsWithStaff as $p): ?>
                    <option value="<?php echo (int)$p['id']; ?>" <?php echo (string)$programId === (string)$p['id'] ? 'selected' : ''; ?>><?php echo e($p['title']); ?></option>
                <?php endforeach; ?>
            </select>
            <?php endif; ?>
            <button type="submit" class="staff-select bg-white border-0 shadow-sm fw-semibold text-primary"><i class="bi bi-funnel me-1"></i><?php echo $isFr ? 'Filtrer' : 'Filter'; ?></button>
            <?php if ($hasFilter): ?>
                <a href="<?php echo url('staff'); ?>" class="small text-muted ms-1"><?php echo $isFr ? 'Réinitialiser' : 'Reset'; ?></a>
            <?php endif; ?>
        </form>

        <?php if ($hasFilter): ?>

            <!-- Filtered flat result grid -->
            <?php if (!empty($filterResults)): ?>
                <p class="text-muted small mb-4"><?php echo count($filterResults); ?> <?php echo $isFr ? 'résultat(s)' : 'result(s)'; ?></p>
                <div class="staff-grid">
                    <?php foreach ($filterResults as $s):
                        $photoUrl = staffPhotoUrl($s['photo']);
                    ?>
                        <a href="<?php echo url('staff/' . $s['slug']); ?>" class="staff-card">
                            <div class="staff-card__photo">
                                <?php if ($photoUrl): ?>
                                    <img src="<?php echo attr($photoUrl); ?>" alt="<?php echo attr($s['full_name']); ?>" loading="lazy">
                                <?php else: ?>
                                    <span class="staff-card__initials"><?php echo e(staffInitials($s['full_name'])); ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="staff-card__name"><?php echo e($s['full_name']); ?></p>
                            <?php if (!empty($s['position_title'])): ?><p class="staff-card__role"><?php echo e($s['position_title']); ?></p><?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="staff-empty">
                    <i class="bi bi-person-x display-4 text-secondary d-block mb-3 opacity-50"></i>
                    <h2 class="h5 fw-bold mb-1"><?php echo $isFr ? 'Aucun membre trouvé' : 'No staff members found'; ?></h2>
                    <p class="text-muted mb-3"><?php echo $isFr ? 'Essayez d\'ajuster vos filtres.' : 'Try adjusting your search or filters.'; ?></p>
                    <a href="<?php echo url('staff'); ?>" class="btn btn-primary rounded-pill px-4"><?php echo $isFr ? 'Réinitialiser' : 'Reset filters'; ?></a>
                </div>
            <?php endif; ?>

        <?php else: ?>

            <?php if (empty($leadership) && empty($groups)): ?>
                <!-- Empty state: no staff published yet (§49) -->
                <div class="staff-empty">
                    <i class="bi bi-people display-4 text-secondary d-block mb-3 opacity-50"></i>
                    <h2 class="h5 fw-bold mb-1"><?php echo $isFr ? 'Notre équipe' : 'Meet Our Team'; ?></h2>
                    <p class="text-muted mb-0"><?php echo $isFr ? 'Les informations sur notre équipe seront bientôt disponibles.' : 'Our team information will be available soon.'; ?></p>
                </div>
            <?php else: ?>

                <!-- Leadership band -->
                <?php if (!empty($leadership)): ?>
                <div class="mb-5">
                    <span class="staff-section-label"><i class="bi bi-award-fill"></i> <?php echo $isFr ? 'Direction' : 'Leadership'; ?></span>
                    <div class="leadership-grid mt-3">
                        <?php foreach ($leadership as $s):
                            $photoUrl = staffPhotoUrl($s['photo']);
                        ?>
                            <a href="<?php echo url('staff/' . $s['slug']); ?>" class="lead-card">
                                <div class="lead-card__photo">
                                    <?php if ($photoUrl): ?>
                                        <img src="<?php echo attr($photoUrl); ?>" alt="<?php echo attr($s['full_name']); ?>" loading="lazy">
                                    <?php else: ?>
                                        <span class="lead-card__initials"><?php echo e(staffInitials($s['full_name'])); ?></span>
                                    <?php endif; ?>
                                    <span class="lead-card__badge"><i class="bi bi-star-fill"></i> <?php echo $isFr ? 'Direction' : 'Leadership'; ?></span>
                                </div>
                                <p class="lead-card__name"><?php echo e($s['full_name']); ?></p>
                                <?php if (!empty($s['position_title'])): ?><p class="lead-card__role"><?php echo e($s['position_title']); ?></p><?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Department-grouped staff -->
                <?php foreach ($groups as $group): if (empty($group['staff'])) continue; ?>
                    <div class="dept-block">
                        <div class="dept-block__head">
                            <h2 class="dept-block__title"><?php echo e($group['name'] ?? ($isFr ? 'Autres membres' : 'Other Team Members')); ?></h2>
                            <span class="dept-block__count"><?php echo count($group['staff']); ?></span>
                        </div>
                        <div class="staff-grid">
                            <?php foreach ($group['staff'] as $s):
                                $photoUrl = staffPhotoUrl($s['photo']);
                            ?>
                                <a href="<?php echo url('staff/' . $s['slug']); ?>" class="staff-card">
                                    <div class="staff-card__photo">
                                        <?php if ($photoUrl): ?>
                                            <img src="<?php echo attr($photoUrl); ?>" alt="<?php echo attr($s['full_name']); ?>" loading="lazy">
                                        <?php else: ?>
                                            <span class="staff-card__initials"><?php echo e(staffInitials($s['full_name'])); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="staff-card__name"><?php echo e($s['full_name']); ?></p>
                                    <?php if (!empty($s['position_title'])): ?><p class="staff-card__role"><?php echo e($s['position_title']); ?></p><?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php endif; ?>

        <?php endif; ?>
    </div>
</section>

<!-- Join Our Team -->
<?php if (!page_section_hidden('staff', 'cta')): ?>
<section class="py-5 bg-white border-top">
    <div class="container text-center py-3">
        <h2 class="fw-bold mb-2">
            <?php echo $isFr
                ? e($staffCta['heading_fr'] ?? $staffCta['heading'] ?? 'Vous souhaitez rejoindre notre mission ?')
                : e($staffCta['heading'] ?? 'Want to join our mission?'); ?>
        </h2>
        <p class="text-muted mb-4">
            <?php echo $isFr
                ? e($staffCta['description_fr'] ?? $staffCta['description'] ?? 'Découvrez nos opportunités de bénévolat.')
                : e($staffCta['description'] ?? 'Explore volunteer opportunities at Vision Jeunesse Nouvelle.'); ?>
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="<?php echo url($staffCta['primary_url'] ?? 'volunteer'); ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                <i class="bi bi-heart me-1"></i>
                <?php echo $isFr
                    ? e($staffCta['primary_text_fr'] ?? $staffCta['primary_text'] ?? 'Devenir Bénévole')
                    : e($staffCta['primary_text'] ?? 'Volunteer With Us'); ?>
            </a>
            <a href="<?php echo url($staffCta['secondary_url'] ?? 'contact'); ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                <i class="bi bi-envelope me-1"></i>
                <?php echo $isFr
                    ? e($staffCta['secondary_text_fr'] ?? $staffCta['secondary_text'] ?? 'Nous Contacter')
                    : e($staffCta['secondary_text'] ?? 'Contact Us'); ?>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

</div><!-- /.staff-page -->

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
