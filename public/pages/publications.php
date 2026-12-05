<?php
/**
 * Publications Repository — Vision Jeunesse Nouvelle
 * A scannable, filterable library of downloadable documents: reports,
 * policies, strategic plans, guidelines and other official resources.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');
$pageHasPublications = true;

$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;

$filters = [
    'search' => trim($_GET['search'] ?? ''),
    'bucket' => $_GET['category'] ?? 'all',
    'type'   => $_GET['type'] ?? null,
    'year'   => $_GET['year'] ?? null,
];

// A specific type is a deep-link (e.g. from a program page) — it always wins
// over the broad bucket tab, but the matching tab still highlights below.
$activeBucketSlug = !empty($filters['type'])
    ? (PublicationRepository::getBucketForTypeId((int)$filters['type'])['slug'] ?? 'other')
    : $filters['bucket'];

$publications = PublicationRepository::getPublished($page, $perPage, $filters);
$totalCount   = PublicationRepository::getPublishedCount($filters);
$totalPages   = max(1, (int)ceil($totalCount / $perPage));
$types        = PublicationRepository::getTypes();
$years        = PublicationRepository::getAvailableYears();
$buckets      = PublicationRepository::getCategoryBuckets();

$pageTitle = $isFr
    ? 'Publications & Ressources - Vision Jeunesse Nouvelle'
    : 'Publications & Resources - Vision Jeunesse Nouvelle';
$pageDescription = $isFr
    ? 'Rapports, politiques, plans stratégiques et directives officielles de Vision Jeunesse Nouvelle, prêts à consulter ou télécharger.'
    : 'Reports, policies, strategic plans, guidelines and official documents from Vision Jeunesse Nouvelle — ready to view or download.';

/** Preserve the current filters while overriding one query param. */
function pubUrl(array $overrides = []) {
    $params = array_merge($_GET, $overrides);
    foreach ($params as $k => $v) {
        if ($v === null || $v === '') {
            unset($params[$k]);
        }
    }
    $qs = http_build_query($params);
    return url('publications') . ($qs ? '?' . $qs : '');
}

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('publications', $pageTitle, $pageDescription);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';

// Editable copy — Admin → Pages → Publications
$pubHero = page_section('publications', 'hero');
?>

<div class="pub-repo" data-pub-repo data-view="grid">

<!-- Intro band -->
<?php if (!page_section_hidden('publications', 'hero')): ?>
<section class="pub-hero py-5">
    <div class="pub-hero__pattern"></div>
    <div class="container position-relative py-lg-4" style="z-index: 2;">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-light mb-0">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>" class="text-white-50 text-decoration-none"><i class="bi bi-house-door me-1"></i><?php echo $isFr ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item active text-white fw-semibold" aria-current="page"><?php echo $isFr ? 'Publications' : 'Publications'; ?></li>
            </ol>
        </nav>

        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-2 text-white">
                    <?php echo $isFr
                        ? e($pubHero['heading_fr'] ?? $pubHero['heading'] ?? 'Publications & Ressources')
                        : e($pubHero['heading'] ?? 'Publications & Resources'); ?>
                </h1>
                <p class="lead text-white-50 mb-0 fs-6">
                    <?php echo $isFr
                        ? e($pubHero['description_fr'] ?? $pubHero['description'] ?? 'Rapports, politiques, plans stratégiques et directives officielles — prêts à consulter ou télécharger.')
                        : e($pubHero['description'] ?? 'Reports, policies, strategic plans and official guidelines from Vision Jeunesse Nouvelle — ready to view or download.'); ?>
                </p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Filters & repository -->
<section class="py-5 bg-light">
    <div class="container">

        <!-- Category tabs -->
        <div class="pub-tabs-rail mb-4" data-pub-tabs-rail>
            <ul class="pub-tabs">
                <li>
                    <a href="<?php echo pubUrl(['category' => null, 'type' => null, 'page' => null]); ?>"
                       class="pub-tab <?php echo ($activeBucketSlug === 'all') ? 'is-active' : ''; ?>">
                        <i class="bi bi-collection"></i>
                        <?php echo $isFr ? 'Toutes les Publications' : 'All Publications'; ?>
                    </a>
                </li>
                <?php foreach ($buckets as $slug => $bucket): ?>
                <li>
                    <a href="<?php echo pubUrl(['category' => $slug, 'type' => null, 'page' => null]); ?>"
                       class="pub-tab <?php echo ($activeBucketSlug === $slug) ? 'is-active' : ''; ?>">
                        <i class="bi <?php echo e($bucket['icon']); ?>"></i>
                        <?php echo e($isFr ? $bucket['label_fr'] : $bucket['label']); ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Toolbar -->
        <div class="pub-toolbar mb-4">
            <div class="pub-count">
                <?php if ($totalCount > 0): ?>
                    <strong><?php echo number_format($totalCount); ?></strong> <?php echo $isFr ? 'PUBLICATION' . ($totalCount > 1 ? 'S TROUVÉES' : ' TROUVÉE') : 'PUBLICATION' . ($totalCount !== 1 ? 'S' : '') . ' FOUND'; ?>
                <?php else: ?>
                    <?php echo $isFr ? 'AUCUNE PUBLICATION TROUVÉE' : 'NO PUBLICATIONS FOUND'; ?>
                <?php endif; ?>
            </div>

            <div class="pub-toolbar-controls">
                <form method="get" class="pub-search" role="search">
                    <?php foreach ($_GET as $k => $v) : if ($k === 'search' || $k === 'page') continue; ?>
                        <input type="hidden" name="<?php echo attr($k); ?>" value="<?php echo attr($v); ?>">
                    <?php endforeach; ?>
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" value="<?php echo attr($filters['search']); ?>"
                           placeholder="<?php echo attr($isFr ? 'Rechercher…' : 'Search documents…'); ?>"
                           aria-label="<?php echo attr($isFr ? 'Rechercher des publications' : 'Search publications'); ?>">
                </form>

                <select class="pub-select" aria-label="<?php echo attr($isFr ? 'Filtrer par catégorie' : 'Filter by category'); ?>"
                        onchange="window.location.href=this.value">
                    <option value="<?php echo attr(pubUrl(['type' => null, 'page' => null])); ?>" <?php echo empty($filters['type']) ? 'selected' : ''; ?>>
                        <?php echo $isFr ? 'Toutes les Catégories' : 'All Categories'; ?>
                    </option>
                    <?php foreach ($types as $t): ?>
                        <option value="<?php echo attr(pubUrl(['type' => $t['id'], 'category' => null, 'page' => null])); ?>" <?php echo (string)$filters['type'] === (string)$t['id'] ? 'selected' : ''; ?>>
                            <?php echo e($t['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if (!empty($years)): ?>
                <select class="pub-select" aria-label="<?php echo attr($isFr ? 'Filtrer par année' : 'Filter by year'); ?>"
                        onchange="window.location.href=this.value">
                    <option value="<?php echo attr(pubUrl(['year' => null, 'page' => null])); ?>" <?php echo empty($filters['year']) ? 'selected' : ''; ?>>
                        <?php echo $isFr ? 'Toutes les Années' : 'All Years'; ?>
                    </option>
                    <?php foreach ($years as $y): ?>
                        <option value="<?php echo attr(pubUrl(['year' => $y, 'page' => null])); ?>" <?php echo (string)$filters['year'] === (string)$y ? 'selected' : ''; ?>><?php echo e($y); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php endif; ?>

                <div class="pub-view-switch" role="group" aria-label="<?php echo attr($isFr ? 'Mode d\'affichage' : 'View mode'); ?>">
                    <button type="button" class="pub-view-btn is-active" data-pub-view="grid" aria-pressed="true" title="<?php echo attr($isFr ? 'Vue grille' : 'Grid view'); ?>">
                        <i class="bi bi-grid-3x3-gap-fill"></i>
                    </button>
                    <button type="button" class="pub-view-btn" data-pub-view="list" aria-pressed="false" title="<?php echo attr($isFr ? 'Vue liste' : 'List view'); ?>">
                        <i class="bi bi-list-ul"></i>
                    </button>
                </div>
            </div>
        </div>

        <?php if (!empty($publications)): ?>

        <div class="pub-grid">
            <?php foreach ($publications as $pub):
                $bucket = PublicationRepository::getBucketForTypeId($pub['publication_type_id']);
                $kind   = PublicationRepository::fileKind($pub['document_mime_type'], $pub['document_name'] ?? $pub['document_file'] ?? '');
                $detailUrl   = url('publications/' . $pub['slug']);
                $downloadUrl = url('publications/' . $pub['slug'] . '/download');
                $openUrl     = $downloadUrl . '?view=1';
                $hasFile     = !empty($pub['document_file']);
            ?>
            <article class="pub-card <?php echo !empty($pub['is_featured']) ? 'is-featured' : ''; ?>">
                <div class="pub-card__icon-wrap">
                    <div class="pub-card__icon pub-card__icon--<?php echo e($kind['color']); ?>">
                        <i class="bi <?php echo e($kind['icon']); ?>"></i>
                    </div>
                    <?php if (!empty($pub['is_featured'])): ?>
                        <span class="pub-card__star" title="<?php echo attr($isFr ? 'Publication en vedette' : 'Featured publication'); ?>">
                            <i class="bi bi-star-fill"></i>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="pub-card__body">
                    <div class="pub-card__main">
                        <div class="pub-card__top">
                            <span class="pub-badge pub-badge--<?php echo e($bucket['color']); ?>"><?php echo e($pub['type_name'] ?? ($isFr ? 'Document' : 'Document')); ?></span>
                            <?php if (!empty($pub['publication_date'])): ?>
                                <span class="pub-card__date"><i class="bi bi-calendar3"></i><?php echo formatDate($pub['publication_date'], 'j M Y'); ?></span>
                            <?php endif; ?>
                        </div>

                        <h2 class="pub-card__title">
                            <a href="<?php echo $detailUrl; ?>"><?php echo e(PublicationRepository::formatTitle($pub['title'])); ?></a>
                        </h2>

                        <?php if (!empty($pub['short_description'])): ?>
                            <p class="pub-card__desc"><?php echo e($pub['short_description']); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="pub-card__foot">
                        <span class="pub-card__meta">
                            <?php echo e($kind['ext']); ?><?php if (!empty($pub['document_size'])): ?> &middot; <?php echo e(readableFileSize($pub['document_size'])); ?><?php endif; ?>
                        </span>

                        <?php if ($hasFile): ?>
                        <div class="pub-card__actions">
                            <a href="<?php echo attr($openUrl); ?>" target="_blank" rel="noopener" class="pub-btn pub-btn--ghost" aria-label="<?php echo attr(($isFr ? 'Ouvrir : ' : 'Open: ') . PublicationRepository::formatTitle($pub['title'])); ?>">
                                <i class="bi bi-box-arrow-up-right"></i><span><?php echo $isFr ? 'Ouvrir' : 'Open'; ?></span>
                            </a>
                            <a href="<?php echo attr($downloadUrl); ?>" class="pub-btn pub-btn--solid" aria-label="<?php echo attr(($isFr ? 'Télécharger : ' : 'Download: ') . PublicationRepository::formatTitle($pub['title'])); ?>">
                                <i class="bi bi-download"></i><span><?php echo $isFr ? 'Télécharger' : 'Download'; ?></span>
                            </a>
                        </div>
                        <?php else: ?>
                        <div class="pub-card__actions">
                            <a href="<?php echo $detailUrl; ?>" class="pub-btn pub-btn--ghost">
                                <i class="bi bi-eye"></i><span><?php echo $isFr ? 'Voir' : 'View'; ?></span>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav class="pub-pagination mt-5" aria-label="<?php echo attr($isFr ? 'Pagination des publications' : 'Publications pagination'); ?>">
            <a href="<?php echo attr(pubUrl(['page' => max(1, $page - 1)])); ?>" class="pub-page-link <?php echo $page <= 1 ? 'is-disabled' : ''; ?>" aria-label="<?php echo attr($isFr ? 'Page précédente' : 'Previous page'); ?>">
                <i class="bi bi-chevron-left"></i>
            </a>

            <?php
            $start = max(1, $page - 2);
            $end   = min($totalPages, $start + 4);
            $start = max(1, $end - 4);
            for ($i = $start; $i <= $end; $i++):
            ?>
                <a href="<?php echo attr(pubUrl(['page' => $i])); ?>" class="pub-page-link <?php echo $i === $page ? 'is-active' : ''; ?>" <?php echo $i === $page ? 'aria-current="page"' : ''; ?>><?php echo $i; ?></a>
            <?php endfor; ?>

            <a href="<?php echo attr(pubUrl(['page' => min($totalPages, $page + 1)])); ?>" class="pub-page-link <?php echo $page >= $totalPages ? 'is-disabled' : ''; ?>" aria-label="<?php echo attr($isFr ? 'Page suivante' : 'Next page'); ?>">
                <i class="bi bi-chevron-right"></i>
            </a>
        </nav>
        <?php endif; ?>

        <?php else: ?>

        <div class="pub-empty">
            <i class="bi bi-folder2-open display-4 text-secondary d-block mb-3 opacity-50"></i>
            <h2 class="h5 fw-bold mb-1"><?php echo $isFr ? 'Aucune publication trouvée' : 'No publications found'; ?></h2>
            <p class="text-muted mb-3">
                <?php echo $isFr
                    ? 'Essayez d\'ajuster vos filtres ou revenez bientôt pour de nouvelles ressources.'
                    : 'Try adjusting your filters, or check back soon for new resources.'; ?>
            </p>
            <?php if (!empty($filters['search']) || $activeBucketSlug !== 'all' || !empty($filters['type']) || !empty($filters['year'])): ?>
                <a href="<?php echo url('publications'); ?>" class="pub-btn pub-btn--solid d-inline-flex">
                    <i class="bi bi-arrow-counterclockwise"></i><span><?php echo $isFr ? 'Réinitialiser les filtres' : 'Reset filters'; ?></span>
                </a>
            <?php endif; ?>
        </div>

        <?php endif; ?>
    </div>
</section>

</div><!-- /.pub-repo -->

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
