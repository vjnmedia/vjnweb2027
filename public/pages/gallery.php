<?php
/**
 * Public Gallery — VJN Visual Stories
 * Premium, editorial-grade visual gallery showcasing Vision Jeunesse Nouvelle's field impact across Rwanda.
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) die('Configuration not loaded.');

require_once APP_ROOT . '/repositories/GalleryRepository.php';

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

// Filters & Pagination Parameters
$currentCategory = isset($_GET['category']) ? trim($_GET['category']) : null;
$currentYear = isset($_GET['year']) && is_numeric($_GET['year']) ? (int)$_GET['year'] : null;
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$currentSort = isset($_GET['sort']) ? trim($_GET['sort']) : 'newest';
$page = isset($_GET['p']) && is_numeric($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
$perPage = 12;

// Fetch Available Taxonomies for Dynamic Filtering (only what exists)
$categoriesWithCount = GalleryRepository::getCategoriesWithCount();
$yearsWithCount = GalleryRepository::getYearsWithCount();

// Featured Album (for top highlight when on page 1 with no restrictive filters)
$featuredAlbum = null;
$showFeatured = ($page === 1 && empty($currentCategory) && empty($currentYear) && empty($searchQuery));
if ($showFeatured) {
    $featuredAlbum = GalleryRepository::getFeaturedAlbum();
}

// Fetch Paginated Albums
$albums = GalleryRepository::getAllPublished($page, $perPage, $currentCategory, $currentYear, $searchQuery, $currentSort);
$totalAlbums = GalleryRepository::getTotalPublishedCount($currentCategory, $currentYear, $searchQuery);
$totalPages = max(1, (int)ceil($totalAlbums / $perPage));

// SEO Metadata
$pageTitle = ($isFr ? 'Galerie Photo & Récits Visuels' : 'Photo Gallery & Visual Stories') . ' | ' . SITE_NAME;
$pageDescription = $isFr 
    ? 'Découvrez en images l\'impact de Vision Jeunesse Nouvelle auprès des jeunes et des communautés au Rwanda : éducation, sport, paix, santé et entrepreneuriat.'
    : 'Explore moments and visual stories from Vision Jeunesse Nouvelle\'s transformative work empowering youth and communities across Rwanda.';

$canonicalUrl = url('gallery');
$ogImage = !empty($featuredAlbum['cover_url']) ? $featuredAlbum['cover_url'] : media_url(getSetting('primary_logo', 'assets/images/VJN_LOGO.jpg'));

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('gallery', $pageTitle, $pageDescription, $canonicalUrl, $ogImage);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';

// Editable copy — Admin → Pages → Gallery
$galleryHero = page_section('gallery', 'hero');
?>

<style>
/* ==========================================================================
   VJN PREMIUM GALLERY STYLES
   ========================================================================== */
.gallery-hero {
    background: linear-gradient(135deg, #0b2545 0%, #134074 50%, #001f3f 100%);
    position: relative;
    overflow: hidden;
    color: #ffffff;
}
.gallery-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
    background-size: 24px 24px;
    opacity: 0.6;
    pointer-events: none;
}

.gallery-breadcrumb .breadcrumb-item a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: color 0.18s ease;
}
.gallery-breadcrumb .breadcrumb-item a:hover {
    color: #ffffff;
}
.gallery-breadcrumb .breadcrumb-item.active {
    color: rgba(255, 255, 255, 0.95);
    font-weight: 500;
}
.gallery-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, 0.4);
}

/* Filter Pills */
.category-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 18px;
    border-radius: 100px;
    font-size: 0.86rem;
    font-weight: 600;
    text-decoration: none;
    color: #475569;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    white-space: nowrap;
}
.category-pill:hover {
    color: var(--accent, #0d47a1);
    border-color: #cbd5e1;
    background: #f8fafc;
    transform: translateY(-1px);
}
.category-pill.active {
    background: var(--accent, #0d47a1);
    color: #ffffff;
    border-color: var(--accent, #0d47a1);
    box-shadow: 0 4px 12px rgba(13, 71, 161, 0.25);
}
.category-pill .pill-count {
    font-size: 0.75rem;
    opacity: 0.8;
    background: rgba(0, 0, 0, 0.08);
    padding: 1px 7px;
    border-radius: 10px;
}
.category-pill.active .pill-count {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
}

/* Featured Album Card */
.featured-album-card {
    background: #ffffff;
    border-radius: 1.25rem;
    border: 1px solid rgba(226, 232, 240, 0.8);
    overflow: hidden;
    box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.featured-album-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.14);
}
.featured-cover-wrapper {
    position: relative;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    background: #0f172a;
}
.featured-cover-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}
.featured-album-card:hover .featured-cover-img {
    transform: scale(1.035);
}

/* Regular Album Card */
.album-card {
    background: #ffffff;
    border-radius: 1rem;
    border: 1px solid #eef2f6;
    overflow: hidden;
    box-shadow: 0 4px 16px -4px rgba(15, 23, 42, 0.05);
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, border-color 0.25s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.album-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 30px -8px rgba(13, 71, 161, 0.12);
    border-color: #cbd5e1;
}
.album-cover-wrapper {
    position: relative;
    aspect-ratio: 4 / 3;
    overflow: hidden;
    background: #0f172a;
}
.album-cover-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
}
.album-card:hover .album-cover-img {
    transform: scale(1.045);
}

/* Photo Count Badge */
.photo-count-badge {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: rgba(15, 23, 42, 0.78);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    color: #ffffff;
    font-size: 0.78rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    letter-spacing: 0.3px;
    border: 1px solid rgba(255, 255, 255, 0.15);
    z-index: 2;
}

/* Category Badge on Image */
.album-category-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    color: #0f172a;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding: 4px 10px;
    border-radius: 20px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    z-index: 2;
}

/* Search and Filter Bar */
.gallery-toolbar {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    padding: 12px 18px;
    box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.04);
}

/* Pagination */
.gallery-pagination .page-link {
    color: #334155;
    border: 1px solid #e2e8f0;
    padding: 8px 16px;
    margin: 0 3px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.18s ease;
}
.gallery-pagination .page-link:hover {
    background: #f1f5f9;
    color: var(--accent, #0d47a1);
    border-color: #cbd5e1;
}
.gallery-pagination .page-item.active .page-link {
    background: var(--accent, #0d47a1);
    border-color: var(--accent, #0d47a1);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(13, 71, 161, 0.25);
}
</style>

<!-- ══════════════════════════════════════════════════════════════════════════
     1. GALLERY COMPACT EDITORIAL HERO
══════════════════════════════════════════════════════════════════════════ -->
<?php if (!page_section_hidden('gallery', 'hero')): ?>
<header class="gallery-hero py-4 py-md-5">
    <div class="container position-relative">
        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb" class="gallery-breadcrumb mb-3">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>"><?php echo $isFr ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $isFr ? 'Galerie Photo' : 'Gallery'; ?></li>
            </ol>
        </nav>

        <div class="row align-items-center justify-content-between g-4">
            <div class="col-lg-8">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-white bg-opacity-15 backdrop-blur rounded-pill text-warning fw-bold small mb-2">
                    <i class="bi bi-camera-fill"></i>
                    <span>
                        <?php echo $isFr
                            ? mb_strtoupper(e($galleryHero['eyebrow_fr'] ?? $galleryHero['eyebrow'] ?? 'Récits en Images'))
                            : mb_strtoupper(e($galleryHero['eyebrow'] ?? 'Stories in Pictures')); ?>
                    </span>
                </div>
                <h1 class="display-5 fw-bold text-white mb-2 tracking-tight">
                    <?php echo $isFr
                        ? e($galleryHero['heading_fr'] ?? $galleryHero['heading'] ?? 'Notre Galerie Visuelle')
                        : e($galleryHero['heading'] ?? 'Our Visual Stories'); ?>
                </h1>
                <p class="lead text-white-50 mb-0 fs-6" style="max-width: 640px; line-height: 1.6;">
                    <?php echo $isFr
                        ? e($galleryHero['description_fr'] ?? $galleryHero['description'] ?? "Explorez en images les moments forts, les réussites et le travail quotidien de Vision Jeunesse Nouvelle auprès des jeunes et des communautés au Rwanda.")
                        : e($galleryHero['description'] ?? "Explore moments from Vision Jeunesse Nouvelle's impactful work empowering young people, families, and communities across Rwanda."); ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-inline-flex flex-column align-items-lg-end gap-1 text-white-50 small">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-collection-fill text-warning fs-5"></i>
                        <span class="text-white fw-bold fs-5"><?php echo number_format($totalAlbums); ?></span>
                        <span><?php echo $isFr ? 'Albums Publiés' : 'Photo Albums'; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<?php endif; ?>

<main class="py-5 bg-light" id="galleryContent">
    <div class="container">

        <!-- ══════════════════════════════════════════════════════════════════════
             2. FEATURED ALBUM SHOWCASE (Page 1 default)
        ══════════════════════════════════════════════════════════════════════ -->
        <?php if ($showFeatured && $featuredAlbum): 
            $fFallback = asset('images/hero/youth-1280.jpg');
            $fCover = !empty($featuredAlbum['cover_url']) ? media_url($featuredAlbum['cover_url'], 'images/hero/youth-1280.jpg') : $fFallback;
            $fUrl = url('gallery/' . $featuredAlbum['slug']);
            $fDate = !empty($featuredAlbum['album_date']) ? date('M j, Y', strtotime($featuredAlbum['album_date'])) : date('M j, Y', strtotime($featuredAlbum['created_at']));
        ?>
        <section class="mb-5" aria-labelledby="featuredHeading">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold small">
                        <i class="bi bi-star-fill me-1"></i> <?php echo $isFr ? 'À LA UNE' : 'FEATURED STORY'; ?>
                    </span>
                    <h2 id="featuredHeading" class="h5 fw-bold text-dark mb-0 d-none d-sm-inline">
                        <?php echo $isFr ? 'Récit Photographique en Vedette' : 'Featured Visual Story'; ?>
                    </h2>
                </div>
            </div>

            <article class="featured-album-card">
                <div class="row g-0 align-items-stretch">
                    <div class="col-lg-7">
                        <a href="<?php echo $fUrl; ?>" class="featured-cover-wrapper d-block text-decoration-none">
                            <img src="<?php echo $fCover; ?>"
                                 alt="<?php echo attr($featuredAlbum['cover_alt'] ?: $featuredAlbum['title']); ?>"
                                 class="featured-cover-img"
                                 loading="eager"
                                 onerror="this.onerror=null; this.src='<?php echo $fFallback; ?>'">
                            <?php if (!empty($featuredAlbum['category'])): ?>
                                <span class="album-category-badge"><?php echo e($featuredAlbum['category']); ?></span>
                            <?php endif; ?>
                            <span class="photo-count-badge">
                                <i class="bi bi-images"></i> <?php echo (int)$featuredAlbum['photo_count']; ?> <?php echo $isFr ? 'Photos' : 'Photos'; ?>
                            </span>
                        </a>
                    </div>
                    <div class="col-lg-5 p-4 p-md-5 d-flex flex-column justify-content-between bg-white">
                        <div>
                            <div class="d-flex align-items-center gap-3 text-muted small mb-2">
                                <span><i class="bi bi-calendar3 me-1 text-primary"></i><?php echo $fDate; ?></span>
                                <?php if (!empty($featuredAlbum['location'])): ?>
                                    <span><i class="bi bi-geo-alt-fill me-1 text-danger"></i><?php echo e($featuredAlbum['location']); ?></span>
                                <?php endif; ?>
                            </div>

                            <h3 class="h3 fw-bold text-dark mb-3 lh-sm">
                                <a href="<?php echo $fUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                    <?php echo e($featuredAlbum['title']); ?>
                                </a>
                            </h3>

                            <p class="text-muted mb-4" style="line-height: 1.65;">
                                <?php echo e(mb_strimwidth($featuredAlbum['description'] ?? '', 0, 220, '...')); ?>
                            </p>
                        </div>

                        <div class="pt-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <?php if (!empty($featuredAlbum['program_title'])): ?>
                                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill small">
                                    <i class="bi bi-layers me-1 text-primary"></i><?php echo e($featuredAlbum['program_title']); ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted small">
                                    <i class="bi bi-camera me-1"></i><?php echo e($featuredAlbum['photographer'] ?: 'VJN Visual Story'); ?>
                                </span>
                            <?php endif; ?>

                            <a href="<?php echo $fUrl; ?>" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                <?php echo $isFr ? 'Explorer l\'Album' : 'Explore Album'; ?> <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        </section>
        <?php endif; ?>

        <!-- ══════════════════════════════════════════════════════════════════════
             3. CATEGORY PILL TABS (Dynamic, only existing categories)
        ══════════════════════════════════════════════════════════════════════ -->
        <?php if (!empty($categoriesWithCount)): ?>
        <div class="mb-4 d-flex align-items-center gap-2 overflow-x-auto pb-2" style="scrollbar-width: thin;">
            <?php 
                $allUrl = url('gallery') . ($searchQuery ? '?q=' . urlencode($searchQuery) : '');
            ?>
            <a href="<?php echo $allUrl; ?>" class="category-pill <?php echo empty($currentCategory) ? 'active' : ''; ?>">
                <span><?php echo $isFr ? 'Tous les Albums' : 'All Stories'; ?></span>
                <span class="pill-count"><?php echo number_format($totalAlbums); ?></span>
            </a>

            <?php foreach ($categoriesWithCount as $cat): 
                $catParams = ['category' => $cat['category']];
                if ($searchQuery) $catParams['q'] = $searchQuery;
                if ($currentYear) $catParams['year'] = $currentYear;
                if ($currentSort !== 'newest') $catParams['sort'] = $currentSort;
                $catUrl = url('gallery?' . http_build_query($catParams));
                $isActive = ($currentCategory === $cat['category']);
            ?>
            <a href="<?php echo $catUrl; ?>" class="category-pill <?php echo $isActive ? 'active' : ''; ?>">
                <span><?php echo e($cat['category']); ?></span>
                <span class="pill-count"><?php echo (int)$cat['album_count']; ?></span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- ══════════════════════════════════════════════════════════════════════
             4. TOOLBAR: SEARCH, YEAR FILTER, SORTING
        ══════════════════════════════════════════════════════════════════════ -->
        <div class="gallery-toolbar mb-4">
            <form method="GET" action="<?php echo url('gallery'); ?>" class="row g-2 align-items-center">
                <?php if ($currentCategory): ?>
                    <input type="hidden" name="category" value="<?php echo attr($currentCategory); ?>">
                <?php endif; ?>

                <!-- Search Input -->
                <div class="col-12 col-md-5 col-lg-6">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text"
                               name="q"
                               class="form-control border-start-0"
                               placeholder="<?php echo $isFr ? 'Rechercher par titre, lieu ou mot-clé...' : 'Search albums by title, location or keyword...'; ?>"
                               value="<?php echo attr($searchQuery); ?>">
                        <?php if (!empty($searchQuery)): ?>
                            <a href="<?php echo url('gallery' . ($currentCategory ? '?category=' . urlencode($currentCategory) : '')); ?>" class="btn btn-outline-secondary border-start-0" title="Clear search">
                                <i class="bi bi-x"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Year Filter Dropdown -->
                <?php if (!empty($yearsWithCount)): ?>
                <div class="col-6 col-md-3 col-lg-3">
                    <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value=""><?php echo $isFr ? 'Toutes les années' : 'All Years'; ?></option>
                        <?php foreach ($yearsWithCount as $yr): ?>
                            <option value="<?php echo $yr['album_year']; ?>" <?php echo $currentYear == $yr['album_year'] ? 'selected' : ''; ?>>
                                <?php echo $yr['album_year']; ?> (<?php echo $yr['album_count']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <!-- Sort Dropdown -->
                <div class="col-6 col-md-4 col-lg-3">
                    <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="newest" <?php echo $currentSort === 'newest' ? 'selected' : ''; ?>><?php echo $isFr ? 'Plus Récents' : 'Newest First'; ?></option>
                        <option value="oldest" <?php echo $currentSort === 'oldest' ? 'selected' : ''; ?>><?php echo $isFr ? 'Plus Anciens' : 'Oldest First'; ?></option>
                        <option value="most_photos" <?php echo $currentSort === 'most_photos' ? 'selected' : ''; ?>><?php echo $isFr ? 'Plus de Photos' : 'Most Photos'; ?></option>
                        <option value="a-z" <?php echo $currentSort === 'a-z' ? 'selected' : ''; ?>>A — Z</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- ══════════════════════════════════════════════════════════════════════
             5. ALBUM GRID (Responsive & Editorial)
        ══════════════════════════════════════════════════════════════════════ -->
        <?php if (!empty($albums)): ?>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 mb-5">
                <?php foreach ($albums as $index => $album): 
                    $fallbackCover = asset('images/hero/youth-1280.jpg');
                    $coverUrl = !empty($album['cover_thumbnail'])
                        ? media_url($album['cover_thumbnail'], 'images/hero/youth-1280.jpg')
                        : (!empty($album['cover_url']) ? media_url($album['cover_url'], 'images/hero/youth-1280.jpg') : $fallbackCover);
                    $albumUrl = url('gallery/' . $album['slug']);
                    $dateFormatted = !empty($album['album_date']) ? date('M j, Y', strtotime($album['album_date'])) : date('M j, Y', strtotime($album['created_at']));
                    $isEager = ($index < 3 && !$showFeatured);
                ?>
                <div class="col">
                    <article class="album-card">
                        <a href="<?php echo $albumUrl; ?>" class="album-cover-wrapper d-block text-decoration-none">
                            <img src="<?php echo $coverUrl; ?>"
                                 alt="<?php echo attr($album['cover_alt'] ?: $album['title']); ?>"
                                 class="album-cover-img"
                                 loading="<?php echo $isEager ? 'eager' : 'lazy'; ?>"
                                 onerror="this.onerror=null; this.src='<?php echo $fallbackCover; ?>'">
                            
                            <?php if (!empty($album['category'])): ?>
                                <span class="album-category-badge"><?php echo e($album['category']); ?></span>
                            <?php endif; ?>

                            <span class="photo-count-badge">
                                <i class="bi bi-images"></i> <?php echo (int)$album['photo_count']; ?>
                            </span>
                        </a>

                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between text-muted small mb-2" style="font-size: 0.8rem;">
                                <span><i class="bi bi-calendar3 me-1 text-primary"></i><?php echo $dateFormatted; ?></span>
                                <?php if (!empty($album['location'])): ?>
                                    <span class="text-truncate" style="max-width: 140px;" title="<?php echo attr($album['location']); ?>">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i><?php echo e($album['location']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h4 class="h5 fw-bold text-dark mb-2 lh-sm">
                                <a href="<?php echo $albumUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                    <?php echo e($album['title']); ?>
                                </a>
                            </h4>

                            <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">
                                <?php echo e(mb_strimwidth($album['description'] ?? '', 0, 130, '...')); ?>
                            </p>

                            <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                                <?php if (!empty($album['program_title'])): ?>
                                    <span class="badge bg-light text-secondary border px-2 py-1 rounded small text-truncate" style="max-width: 150px;">
                                        <?php echo e($album['program_title']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small" style="font-size: 0.78rem;">
                                        <?php echo e($album['photographer'] ?: 'VJN Media'); ?>
                                    </span>
                                <?php endif; ?>

                                <a href="<?php echo $albumUrl; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                    <?php echo $isFr ? 'Voir l\'album' : 'View Album'; ?> <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- ══════════════════════════════════════════════════════════════════
                 6. PAGINATION CONTROLS
            ══════════════════════════════════════════════════════════════════ -->
            <?php if ($totalPages > 1): ?>
            <nav aria-label="Gallery navigation" class="d-flex justify-content-center mb-5">
                <ul class="pagination gallery-pagination">
                    <!-- Prev -->
                    <?php if ($page > 1): 
                        $prevParams = array_filter(['p' => $page - 1, 'category' => $currentCategory, 'year' => $currentYear, 'q' => $searchQuery, 'sort' => $currentSort]);
                    ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo url('gallery?' . http_build_query($prevParams)); ?>" aria-label="Previous">
                                &laquo; <?php echo $isFr ? 'Précédent' : 'Previous'; ?>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                    <?php endif; ?>

                    <!-- Page Numbers -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): 
                        $pageParams = array_filter(['p' => $i, 'category' => $currentCategory, 'year' => $currentYear, 'q' => $searchQuery, 'sort' => $currentSort]);
                    ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="<?php echo url('gallery?' . http_build_query($pageParams)); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <!-- Next -->
                    <?php if ($page < $totalPages): 
                        $nextParams = array_filter(['p' => $page + 1, 'category' => $currentCategory, 'year' => $currentYear, 'q' => $searchQuery, 'sort' => $currentSort]);
                    ?>
                        <li class="page-item">
                            <a class="page-link" href="<?php echo url('gallery?' . http_build_query($nextParams)); ?>" aria-label="Next">
                                <?php echo $isFr ? 'Suivant' : 'Next'; ?> &raquo;
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>

        <?php else: ?>
            <!-- ══════════════════════════════════════════════════════════════════
                 7. EMPTY STATE
            ══════════════════════════════════════════════════════════════════ -->
            <div class="text-center py-5 my-4 bg-white rounded-4 border p-5 shadow-sm">
                <div class="rounded-circle bg-light d-inline-flex p-4 mb-3 text-secondary">
                    <i class="bi bi-camera-fill display-4 text-muted"></i>
                </div>
                <h3 class="h4 fw-bold text-dark mb-2">
                    <?php echo $isFr ? 'Aucun album photo trouvé' : 'No Photo Albums Found'; ?>
                </h3>
                <p class="text-muted mb-4" style="max-width: 500px; margin: 0 auto;">
                    <?php echo !empty($searchQuery) || !empty($currentCategory) || !empty($currentYear)
                        ? ($isFr ? 'Aucun album ne correspond à vos critères de recherche. Essayez de réinitialiser les filtres.' : 'No albums match your active search filters. Try clearing your filters.')
                        : ($isFr ? 'Les récits photographiques seront bientôt disponibles.' : 'Gallery visual stories are coming soon.'); ?>
                </p>
                <?php if (!empty($searchQuery) || !empty($currentCategory) || !empty($currentYear)): ?>
                    <a href="<?php echo url('gallery'); ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> <?php echo $isFr ? 'Réinitialiser les filtres' : 'Clear All Filters'; ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</main>

<!-- ══════════════════════════════════════════════════════════════════════════
     8. STRUCTURED DATA: SCHEMA.ORG COLLECTIONPAGE JSON-LD
══════════════════════════════════════════════════════════════════════════ -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "<?php echo addslashes($pageTitle); ?>",
  "description": "<?php echo addslashes($pageDescription); ?>",
  "url": "<?php echo $canonicalUrl; ?>",
  "publisher": {
    "@type": "NGO",
    "name": "Vision Jeunesse Nouvelle",
    "url": "<?php echo url(''); ?>",
    "logo": {
      "@type": "ImageObject",
      "url": "<?php echo media_url(getSetting('primary_logo', 'assets/images/VJN_LOGO.jpg')); ?>"
    }
  }
}
</script>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
