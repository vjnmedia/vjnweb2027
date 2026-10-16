<?php
/**
 * Magazine Newsroom & Editorial Homepage — Vision Jeunesse Nouvelle (VJN)
 *
 * Professional magazine-grade news portal featuring:
 * - Top Breaking News Ticker with live animated stream & controls
 * - Magazine Masthead with live date, location, and edition metadata
 * - Magazine Hero Featured Slider with interactive story queue
 * - Category Filter Navigation & Search
 * - Multi-Column Responsive Masonry Grid
 * - Trending / Editor's Picks Spotlight Section
 * - Dispatch Gallery & Newsletter Subscription
 * - Schema.org JSON-LD Structured Data for NewsMediaOrganization
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');
$pageHasNews = true;

// Query parameters
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12; // Generous page count for masonry view
$searchQuery = trim($_GET['search'] ?? $_GET['q'] ?? '');
$categoryParam = trim($_GET['category'] ?? $_GET['cat'] ?? '');

// Category resolution
$activeCategory = null;
if (!empty($categoryParam)) {
    $activeCategory = NewsRepository::getCategoryBySlugOrId($categoryParam);
}

// Fetch categories with live counts
$allCategories = NewsRepository::getCategoriesWithCounts(true);
$totalPublishedArticles = NewsRepository::getPublishedCount();

// Fetch Ticker Headlines (Latest 8 published articles)
$tickerHeadlines = NewsRepository::getLatestForTicker(8);

// Fetch Hero Featured Slider Articles (Top 5 featured/latest)
$sliderArticles = NewsRepository::getFeaturedSlider(5);

// Fetch Trending / Most Viewed Articles for Spotlight
$trendingArticles = NewsRepository::getTrending(4);

// Fetch Articles for Masonry Grid
$articles = NewsRepository::getPublished($currentPage, $perPage, $searchQuery, $activeCategory['slug'] ?? $categoryParam);
$totalMatching = NewsRepository::getPublishedCount($searchQuery, $activeCategory['slug'] ?? $categoryParam);
$totalPages = max(1, (int)ceil($totalMatching / $perPage));

// Dynamic SEO
$pageTitle = $isFr 
    ? 'Actualités & Magazine de la Jeunesse | Vision Jeunesse Nouvelle' 
    : 'Newsroom & Youth Magazine | Vision Jeunesse Nouvelle';

if ($activeCategory) {
    $pageTitle = e($activeCategory['name']) . ' - ' . ($isFr ? 'Actualités' : 'News') . ' | Vision Jeunesse Nouvelle';
} elseif (!empty($searchQuery)) {
    $pageTitle = ($isFr ? 'Recherche: ' : 'Search: ') . e($searchQuery) . ' | Vision Jeunesse Nouvelle';
}

$pageDescription = $isFr
    ? 'Explorez le magazine officiel de Vision Jeunesse Nouvelle : actualités, récits inspirants, initiatives communautaires et événements jeunesse à Rubavu, Rwanda.'
    : 'Explore the official Vision Jeunesse Nouvelle magazine: breaking news, youth success stories, community initiatives, and field reports from Rubavu, Rwanda.';

$canonicalUrl = url('news');
if (!empty($categoryParam)) {
    $canonicalUrl .= '?category=' . urlencode($categoryParam);
}

// Date formatted in French or English
$todayFormatted = $isFr 
    ? date('l, d F Y') 
    : date('l, F j, Y');

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('news', $pageTitle, $pageDescription, $canonicalUrl);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';

// Editable copy — Admin → Pages → News
$newsMasthead = page_section('news', 'masthead');
$newsTrending = page_section('news', 'trending_heading');
$newsDispatches = page_section('news', 'photo_dispatches');
$newsNewsletter = page_section('news', 'newsletter');
?>

<div class="magazine-newsroom">

    <!-- ── 1. TOP BREAKING NEWS TICKER ── -->
    <?php if (!empty($tickerHeadlines)): ?>
    <section class="mag-ticker-bar">
        <div class="container">
            <div class="mag-ticker-inner">
                <!-- Badge -->
                <div class="mag-ticker-badge">
                    <span class="mag-ticker-badge__pulse"></span>
                    <span><?php echo $isFr ? 'Flash Info' : 'Breaking News'; ?></span>
                </div>

                <!-- Ticker Stream -->
                <div class="mag-ticker-carousel" id="magTicker">
                    <div class="mag-ticker-track" id="magTickerTrack">
                        <?php foreach ($tickerHeadlines as $tItem): ?>
                        <div class="mag-ticker-item">
                            <?php if (!empty($tItem['category_name'])): ?>
                            <span class="badge bg-primary-subtle text-white-50 border border-secondary small py-0 px-2" style="font-size: 10px;">
                                <?php echo e($tItem['category_name']); ?>
                            </span>
                            <?php endif; ?>
                            <a href="<?php echo url('news/' . $tItem['slug']); ?>" class="mag-ticker-link">
                                <?php echo e($tItem['title']); ?>
                            </a>
                            <span class="mag-ticker-time">• <?php echo date('M d, Y', strtotime($tItem['published_at'])); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Ticker Controls -->
                <div class="mag-ticker-ctrls">
                    <button type="button" class="mag-ticker-btn" onclick="prevTickerItem()" title="Previous" aria-label="Previous Headline">
                        <i class="bi bi-chevron-up"></i>
                    </button>
                    <button type="button" class="mag-ticker-btn" id="tickerToggleBtn" onclick="toggleTickerPause()" title="Pause/Play" aria-label="Pause or Play Ticker">
                        <i class="bi bi-pause-fill" id="tickerToggleIcon"></i>
                    </button>
                    <button type="button" class="mag-ticker-btn" onclick="nextTickerItem()" title="Next" aria-label="Next Headline">
                        <i class="bi bi-chevron-down"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ── 2. MAGAZINE MASTHEAD ── -->
    <header class="mag-masthead">
        <div class="container">
            <div class="mag-masthead__meta">
                <div>
                    <i class="bi bi-calendar3 me-1 text-primary"></i> <?php echo $todayFormatted; ?>
                    <span class="mx-2 text-muted">•</span>
                    <i class="bi bi-geo-alt me-1 text-danger"></i> Rubavu, Western Province, Rwanda
                </div>
                <div class="d-none d-md-flex align-items-center gap-3">
                    <span><i class="bi bi-newspaper me-1 text-primary"></i> <?php echo $totalPublishedArticles; ?> <?php echo $isFr ? 'Articles Publiés' : 'Published Articles'; ?></span>
                    <span class="text-muted">•</span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                        <i class="bi bi-broadcast me-1"></i> <?php echo $isFr ? 'Édition Quotidienne' : 'Daily Edition'; ?>
                    </span>
                </div>
            </div>

            <div class="mag-masthead__title-wrap">
                <span class="mag-masthead__edition">
                    <?php echo $isFr
                        ? e($newsMasthead['eyebrow_fr'] ?? $newsMasthead['eyebrow'] ?? 'La Tribune Officielle de la Jeunesse')
                        : e($newsMasthead['eyebrow'] ?? 'The Official Youth Gazette & Newsroom'); ?>
                </span>
                <h1 class="mag-masthead__title">
                    VISION JEUNESSE <span style="color: var(--mag-primary);">MAGAZINE</span>
                </h1>
                <p class="mag-masthead__tagline mb-0">
                    <?php echo $isFr
                        ? e($newsMasthead['heading_fr'] ?? $newsMasthead['heading'] ?? 'Éducation • Métiers • Cohésion Sociale • Sports & Culture • Récits de Transformation')
                        : e($newsMasthead['heading'] ?? 'Education • Vocational Skills • Social Cohesion • Sports & Arts • Impact Stories'); ?>
                </p>
            </div>
        </div>
    </header>

    <!-- ── 3. MAGAZINE HERO SLIDER (LATEST / FEATURED STORIES) ── -->
    <?php if ($currentPage === 1 && empty($searchQuery) && empty($categoryParam) && !empty($sliderArticles)): ?>
    <section class="mag-hero-slider-section">
        <div class="container">
            <div class="mag-slider-layout">

                <!-- Left: Big Stage Slider -->
                <div class="mag-stage" id="magHeroStage">
                    <?php foreach ($sliderArticles as $idx => $sArt): 
                        $isActive = ($idx === 0);
                        $imgUrl = media_url($sArt['featured_image'] ?: 'assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg');
                    ?>
                    <div class="mag-slide <?php echo $isActive ? 'is-active' : ''; ?>" data-slide-index="<?php echo $idx; ?>">
                        <img src="<?php echo attr($imgUrl); ?>" 
                             alt="<?php echo attr($sArt['title']); ?>" 
                             class="mag-slide__bg"
                             onerror="this.src='<?php echo asset('images/og-image.png'); ?>'">
                        <div class="mag-slide__overlay"></div>

                        <div class="position-relative" style="z-index: 3;">
                            <?php if (!empty($sArt['category_name'])): ?>
                            <span class="mag-slide__badge">
                                <i class="bi <?php echo $sArt['category_icon'] ?: 'bi-tag-fill'; ?> me-1"></i>
                                <?php echo e($sArt['category_name']); ?>
                            </span>
                            <?php endif; ?>

                            <h2 class="mag-slide__title">
                                <a href="<?php echo url('news/' . $sArt['slug']); ?>">
                                    <?php echo e($sArt['title']); ?>
                                </a>
                            </h2>

                            <p class="mag-slide__excerpt">
                                <?php echo e($sArt['excerpt'] ? strip_tags($sArt['excerpt']) : substr(strip_tags($sArt['content']), 0, 160) . '...'); ?>
                            </p>

                            <div class="mag-slide__meta">
                                <span class="mag-slide__author">
                                    <i class="bi bi-person-circle me-1 text-warning"></i>
                                    <?php echo e($sArt['author_name']); ?>
                                </span>
                                <span><i class="bi bi-calendar3 me-1"></i> <?php echo date('M d, Y', strtotime($sArt['published_at'])); ?></span>
                                <span><i class="bi bi-clock me-1"></i> <?php echo (int)$sArt['reading_time']; ?> min <?php echo $isFr ? 'de lecture' : 'read'; ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <!-- Slider Nav Arrows -->
                    <div class="mag-stage__nav">
                        <button type="button" class="mag-nav-btn" onclick="prevHeroSlide()" aria-label="Previous Slide">
                            <i class="bi bi-arrow-left"></i>
                        </button>
                        <button type="button" class="mag-nav-btn" onclick="nextHeroSlide()" aria-label="Next Slide">
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Right: Interactive Story Queue / Playlist -->
                <div class="mag-playlist">
                    <?php foreach ($sliderArticles as $idx => $sArt): 
                        $isActive = ($idx === 0);
                        $imgUrl = media_url($sArt['featured_image'] ?: 'assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg');
                    ?>
                    <div class="mag-playlist-item <?php echo $isActive ? 'is-active' : ''; ?>" 
                         onclick="switchHeroSlide(<?php echo $idx; ?>)" 
                         data-playlist-index="<?php echo $idx; ?>">
                        <img src="<?php echo attr($imgUrl); ?>" 
                             alt="<?php echo attr($sArt['title']); ?>" 
                             class="mag-playlist-thumb"
                             onerror="this.src='<?php echo asset('images/og-image.png'); ?>'">
                        <div style="flex-grow: 1; min-width: 0;">
                            <?php if (!empty($sArt['category_name'])): ?>
                            <span class="badge bg-light text-primary border mb-1" style="font-size: 10px;">
                                <?php echo e($sArt['category_name']); ?>
                            </span>
                            <?php endif; ?>
                            <div class="mag-playlist-title">
                                <?php echo e($sArt['title']); ?>
                            </div>
                            <div class="mag-playlist-meta">
                                <span><i class="bi bi-clock me-1"></i><?php echo (int)$sArt['reading_time']; ?> min</span>
                                <span class="ms-2"><?php echo date('M d', strtotime($sArt['published_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ── 4. CATEGORY FILTER NAVIGATION & LIVE SEARCH ── -->
    <nav class="mag-filter-bar" aria-label="Categories and Search">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <!-- Category Pills -->
                <div class="mag-pills">
                    <a href="<?php echo url('news'); ?>" 
                       class="mag-pill <?php echo empty($categoryParam) ? 'active' : ''; ?>">
                        <i class="bi bi-grid-fill"></i>
                        <span><?php echo $isFr ? 'Toutes les Actualités' : 'All Stories'; ?></span>
                        <span class="mag-pill-count"><?php echo $totalPublishedArticles; ?></span>
                    </a>

                    <?php foreach ($allCategories as $cat): 
                        $isCatActive = ($categoryParam === $cat['slug'] || $categoryParam === (string)$cat['id']);
                    ?>
                    <a href="<?php echo url('news?category=' . urlencode($cat['slug'])); ?>" 
                       class="mag-pill <?php echo $isCatActive ? 'active' : ''; ?>">
                        <?php if (!empty($cat['icon'])): ?>
                        <i class="bi <?php echo attr($cat['icon']); ?>"></i>
                        <?php endif; ?>
                        <span><?php echo e($cat['name']); ?></span>
                        <span class="mag-pill-count"><?php echo (int)($cat['article_count'] ?? 0); ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- Search Input Form -->
                <div style="min-width: 250px;">
                    <form method="GET" action="<?php echo url('news'); ?>" class="position-relative">
                        <?php if (!empty($categoryParam)): ?>
                        <input type="hidden" name="category" value="<?php echo attr($categoryParam); ?>">
                        <?php endif; ?>
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                        <input type="text" 
                               name="search" 
                               class="form-control mag-search-input w-100" 
                               placeholder="<?php echo $isFr ? 'Rechercher un article...' : 'Search articles, topics...'; ?>" 
                               value="<?php echo attr($searchQuery); ?>">
                        <?php if (!empty($searchQuery)): ?>
                        <a href="<?php echo url('news' . (!empty($categoryParam) ? '?category=' . urlencode($categoryParam) : '')); ?>" 
                           class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted text-decoration-none"
                           title="Clear search">
                            <i class="bi bi-x-circle-fill"></i>
                        </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- ── 5. MASONRY EDITORIAL GRID SECTION ── -->
    <main class="mag-masonry-section" id="stories-grid">
        <div class="container">

            <!-- Active Filter Bar Feedback -->
            <?php if (!empty($categoryParam) || !empty($searchQuery)): ?>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 p-3 bg-white border rounded-4 shadow-sm">
                <div>
                    <span class="text-muted small"><?php echo $isFr ? 'Résultats pour :' : 'Showing stories for:'; ?></span>
                    <?php if ($activeCategory): ?>
                        <span class="badge bg-primary fs-6 ms-2 px-3 py-1"><?php echo e($activeCategory['name']); ?></span>
                    <?php endif; ?>
                    <?php if (!empty($searchQuery)): ?>
                        <span class="badge bg-dark fs-6 ms-2 px-3 py-1">"<?php echo e($searchQuery); ?>"</span>
                    <?php endif; ?>
                    <span class="text-muted small ms-2">(<?php echo $totalMatching; ?> <?php echo $isFr ? 'trouvés' : 'found'; ?>)</span>
                </div>
                <a href="<?php echo url('news'); ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> <?php echo $isFr ? 'Réinitialiser les filtres' : 'Reset Filters'; ?>
                </a>
            </div>
            <?php endif; ?>

            <?php if (!empty($articles)): ?>
            <!-- ── Dynamic Masonry Columns ── -->
            <div class="mag-masonry-grid">
                <?php foreach ($articles as $index => $article): 
                    $cardImg = media_url($article['featured_image'] ?: 'assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg');
                    $isQuoteCard = ($index % 5 === 4); // Inject stylish quote card rhythm
                    $categoryColor = $article['category_color'] ?: '#0d47a1';
                ?>

                <?php if ($isQuoteCard): ?>
                <!-- Quote Spotlight Masonry Card -->
                <article class="mag-card mag-card--quote">
                    <div class="mag-card__body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-warning text-dark fw-bold px-2 py-1 rounded" style="font-size: 10px;">
                                <i class="bi bi-chat-quote-fill me-1"></i> <?php echo $isFr ? 'Récit Inspirant' : 'Story of Impact'; ?>
                            </span>
                            <i class="bi bi-quote fs-1 text-white-50 lh-1"></i>
                        </div>
                        <blockquote class="mag-card__quote-text">
                            "<?php echo e($article['excerpt'] ? strip_tags($article['excerpt']) : substr(strip_tags($article['content']), 0, 140) . '...'); ?>"
                        </blockquote>
                        <h3 class="mag-card__title fs-5 mb-3">
                            <a href="<?php echo url('news/' . $article['slug']); ?>">
                                <?php echo e($article['title']); ?>
                            </a>
                        </h3>
                        <div class="mag-card__footer">
                            <span class="text-white-50 small"><i class="bi bi-calendar3 me-1"></i> <?php echo date('M d, Y', strtotime($article['published_at'])); ?></span>
                            <a href="<?php echo url('news/' . $article['slug']); ?>" class="mag-card__read-link">
                                <span><?php echo $isFr ? 'Lire l\'histoire' : 'Read Story'; ?></span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>

                <?php else: ?>
                <!-- Standard Editorial Masonry Card -->
                <article class="mag-card">
                    <div class="mag-card__img-wrap">
                        <a href="<?php echo url('news/' . $article['slug']); ?>">
                            <img src="<?php echo attr($cardImg); ?>" 
                                 alt="<?php echo attr($article['title']); ?>" 
                                 class="mag-card__img"
                                 loading="lazy"
                                 onerror="this.src='<?php echo asset('images/og-image.png'); ?>'">
                        </a>
                        <?php if (!empty($article['category_name'])): ?>
                        <span class="mag-card__cat-badge" style="border-left: 3px solid <?php echo attr($categoryColor); ?>;">
                            <?php echo e($article['category_name']); ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <div class="mag-card__body">
                        <div class="mag-card__meta-top">
                            <span><i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($article['published_at'])); ?></span>
                            <span>•</span>
                            <span><i class="bi bi-clock me-1"></i><?php echo (int)$article['reading_time']; ?> min</span>
                        </div>

                        <h3 class="mag-card__title">
                            <a href="<?php echo url('news/' . $article['slug']); ?>">
                                <?php echo e($article['title']); ?>
                            </a>
                        </h3>

                        <p class="mag-card__excerpt">
                            <?php echo e($article['excerpt'] ? strip_tags($article['excerpt']) : substr(strip_tags($article['content']), 0, 120) . '...'); ?>
                        </p>

                        <div class="mag-card__footer">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-light text-primary d-inline-flex align-items-center justify-content-center fw-bold" style="width: 24px; height: 24px; font-size: 11px;">
                                    <?php echo strtoupper(substr($article['author_name'] ?? 'V', 0, 1)); ?>
                                </div>
                                <span class="text-truncate" style="max-width: 130px;"><?php echo e($article['author_name']); ?></span>
                            </div>
                            <a href="<?php echo url('news/' . $article['slug']); ?>" class="mag-card__read-link">
                                <span><?php echo $isFr ? 'Lire' : 'Read'; ?></span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
                <?php endif; ?>

                <?php endforeach; ?>
            </div>

            <!-- ── Pagination ── -->
            <?php if ($totalPages > 1): ?>
            <div class="d-flex justify-content-center mt-5">
                <nav aria-label="Newsroom Page Navigation">
                    <ul class="pagination pagination-md gap-1">
                        <?php if ($currentPage > 1): ?>
                        <li class="page-item">
                            <a class="page-link rounded-pill px-3" href="<?php echo url('news?page=' . ($currentPage - 1) . (!empty($categoryParam) ? '&category=' . urlencode($categoryParam) : '') . (!empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '')); ?>">
                                <i class="bi bi-chevron-left me-1"></i> <?php echo $isFr ? 'Précédent' : 'Previous'; ?>
                            </a>
                        </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $i === $currentPage ? 'active' : ''; ?>">
                            <a class="page-link rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;" href="<?php echo url('news?page=' . $i . (!empty($categoryParam) ? '&category=' . urlencode($categoryParam) : '') . (!empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '')); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link rounded-pill px-3" href="<?php echo url('news?page=' . ($currentPage + 1) . (!empty($categoryParam) ? '&category=' . urlencode($categoryParam) : '') . (!empty($searchQuery) ? '&search=' . urlencode($searchQuery) : '')); ?>">
                                <?php echo $isFr ? 'Suivant' : 'Next'; ?> <i class="bi bi-chevron-right ms-1"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
            <?php endif; ?>

            <?php else: ?>
            <!-- Empty State -->
            <div class="text-center py-5 my-5 bg-white border rounded-4 p-5 shadow-sm">
                <i class="bi bi-journal-x display-4 text-muted mb-3 d-block"></i>
                <h3 class="fw-bold mb-2"><?php echo $isFr ? 'Aucun article trouvé' : 'No articles found'; ?></h3>
                <p class="text-muted max-w-500 mx-auto mb-4">
                    <?php echo $isFr 
                        ? 'Aucun résultat ne correspond à vos critères de recherche. Essayez un autre mot-clé ou réinitialisez les filtres.' 
                        : 'We could not find any stories matching your filter. Try searching for different keywords or explore other categories.'; ?>
                </p>
                <a href="<?php echo url('news'); ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                    <?php echo $isFr ? 'Voir toutes les actualités' : 'View all articles'; ?>
                </a>
            </div>
            <?php endif; ?>

        </div>
    </main>

    <!-- ── 6. TRENDING / EDITOR'S PICKS SPOTLIGHT ── -->
    <?php if (!empty($trendingArticles) && !page_section_hidden('news', 'trending_heading')): ?>
    <section class="mag-trending-section">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-secondary">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold" style="font-size: 11px;">
                        <i class="bi bi-fire me-1 text-danger"></i>
                        <?php echo $isFr
                            ? e($newsTrending['eyebrow_fr'] ?? $newsTrending['eyebrow'] ?? 'À la Une')
                            : e($newsTrending['eyebrow'] ?? 'Trending Now'); ?>
                    </span>
                    <h2 class="h4 fw-bold mb-0 text-white">
                        <?php echo $isFr
                            ? e($newsTrending['heading_fr'] ?? $newsTrending['heading'] ?? 'Les Incontournables de la Rédaction')
                            : e($newsTrending['heading'] ?? "Editor's Essential Picks"); ?>
                    </h2>
                </div>
                <span class="text-white-50 small d-none d-md-inline">
                    <?php echo $isFr ? 'Les récits les plus lus cette semaine' : 'Most read stories this week'; ?>
                </span>
            </div>

            <div class="row g-4">
                <?php foreach ($trendingArticles as $tIdx => $trend): 
                    $rankNum = str_pad((string)($tIdx + 1), 2, '0', STR_PAD_LEFT);
                ?>
                <div class="col-md-6 col-lg-3">
                    <div class="mag-trending-item">
                        <div class="mag-trending-num"><?php echo $rankNum; ?></div>
                        <div class="mag-trending-content">
                            <?php if (!empty($trend['category_name'])): ?>
                            <span class="badge bg-white-subtle text-white-50 border border-secondary mb-1" style="font-size: 9.5px;">
                                <?php echo e($trend['category_name']); ?>
                            </span>
                            <?php endif; ?>
                            <h4>
                                <a href="<?php echo url('news/' . $trend['slug']); ?>">
                                    <?php echo e($trend['title']); ?>
                                </a>
                            </h4>
                            <small>
                                <i class="bi bi-clock me-1 text-warning"></i><?php echo (int)$trend['reading_time']; ?> min • <?php echo date('M d', strtotime($trend['published_at'])); ?>
                            </small>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ── 7. PHOTO DISPATCHES & NEWSLETTER ── -->
    <section class="py-5 bg-white border-top">
        <div class="container">
            <div class="row g-5 align-items-center">
                <!-- Left: Photo highlights -->
                <div class="col-lg-6">
                    <?php if (!page_section_hidden('news', 'photo_dispatches')): ?>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-primary text-white rounded-pill px-3 py-1" style="font-size: 11px;">
                            <i class="bi bi-camera-fill me-1"></i>
                            <?php echo $isFr
                                ? e($newsDispatches['eyebrow_fr'] ?? $newsDispatches['eyebrow'] ?? 'Galerie Reportage')
                                : e($newsDispatches['eyebrow'] ?? 'Field Dispatches'); ?>
                        </span>
                        <h3 class="h4 fw-bold mb-0 text-dark">
                            <?php echo $isFr
                                ? e($newsDispatches['heading_fr'] ?? $newsDispatches['heading'] ?? 'Moments Forts en Images')
                                : e($newsDispatches['heading'] ?? 'Moments in the Field'); ?>
                        </h3>
                    </div>
                    <div class="text-muted small mb-4">
                        <?php echo $isFr
                            ? ($newsDispatches['body_html_fr'] ?? $newsDispatches['body_html'] ?? "<p>Immersion au cœur des ateliers d'apprentissage, tournois sportifs et activités de la Colonie de Vacances à Rubavu.</p>")
                            : ($newsDispatches['body_html'] ?? '<p>Authentic captures from our vocational classrooms, sports tournaments, and holiday camp programs in Rubavu.</p>'); ?>
                    </div>
                    <?php endif; ?>

                    <div class="row g-2">
                        <div class="col-6">
                            <img src="<?php echo asset('images/programs/education/1O0A5105.JPG'); ?>" 
                                 alt="VJN Field Dispatch" 
                                 class="img-fluid rounded-3 shadow-sm w-100" 
                                 style="height: 140px; object-fit: cover;"
                                 onerror="this.src='<?php echo asset('images/og-image.png'); ?>'">
                        </div>
                        <div class="col-6">
                            <img src="<?php echo asset('images/programs/sport/sport-hero.jpg'); ?>" 
                                 alt="VJN Sports Field" 
                                 class="img-fluid rounded-3 shadow-sm w-100" 
                                 style="height: 140px; object-fit: cover;"
                                 onerror="this.src='<?php echo asset('images/og-image.png'); ?>'">
                        </div>
                        <div class="col-6">
                            <img src="<?php echo asset('images/programs/economic/IMG_9430.JPG'); ?>" 
                                 alt="VJN Vocational Workshop" 
                                 class="img-fluid rounded-3 shadow-sm w-100" 
                                 style="height: 140px; object-fit: cover;"
                                 onerror="this.src='<?php echo asset('images/og-image.png'); ?>'">
                        </div>
                        <div class="col-6">
                            <img src="<?php echo asset('images/programs/peace/IMG_9336.JPG'); ?>" 
                                 alt="VJN Peace Project" 
                                 class="img-fluid rounded-3 shadow-sm w-100" 
                                 style="height: 140px; object-fit: cover;"
                                 onerror="this.src='<?php echo asset('images/og-image.png'); ?>'">
                        </div>
                    </div>
                </div>

                <!-- Right: Magazine Newsletter Box -->
                <div class="col-lg-6">
                    <div class="mag-newsletter-box">
                        <div class="mag-newsletter-box__pattern"></div>
                        <div class="position-relative" style="z-index: 2;">
                            <?php if (!page_section_hidden('news', 'newsletter')): ?>
                            <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill mb-3" style="font-size: 11px;">
                                <i class="bi bi-envelope-paper-fill me-1"></i>
                                <?php echo $isFr
                                    ? e($newsNewsletter['eyebrow_fr'] ?? $newsNewsletter['eyebrow'] ?? 'Abonnement Gazette')
                                    : e($newsNewsletter['eyebrow'] ?? 'VJN Dispatch'); ?>
                            </span>
                            <h3 class="h3 fw-bold mb-2 text-white">
                                <?php echo $isFr
                                    ? e($newsNewsletter['heading_fr'] ?? $newsNewsletter['heading'] ?? 'Recevez le Magazine dans votre Boîte Mail')
                                    : e($newsNewsletter['heading'] ?? 'Stay Informed with the Youth Dispatch'); ?>
                            </h3>
                            <div class="text-white-50 small mb-4">
                                <?php echo $isFr
                                    ? ($newsNewsletter['body_html_fr'] ?? $newsNewsletter['body_html'] ?? '<p>Inscrivez-vous à notre synthèse mensuelle pour découvrir nos réussites, nos publications de recherche et les opportunités pour les jeunes.</p>')
                                    : ($newsNewsletter['body_html'] ?? '<p>Subscribe to our monthly editorial briefing for inspiring stories, research publications, and upcoming community initiatives.</p>'); ?>
                            </div>
                            <?php endif; ?>

                            <form action="<?php echo url('api/newsletter'); ?>" method="POST" class="d-flex flex-column flex-sm-row gap-2">
                                <?php echo csrfField(); ?>
                                <input type="email" 
                                       name="email" 
                                       class="form-control form-control-lg rounded-pill border-0 px-4" 
                                       placeholder="votre.email@exemple.com" 
                                       required 
                                       style="font-size: 0.95rem;">
                                <button type="submit" class="btn btn-warning text-dark btn-lg rounded-pill px-4 fw-bold flex-shrink-0">
                                    <i class="bi bi-send-fill me-1"></i> <?php echo $isFr ? 'S\'abonner' : 'Subscribe'; ?>
                                </button>
                            </form>
                            <div class="d-flex align-items-center gap-2 text-white-50 mt-3" style="font-size: 11px;">
                                <i class="bi bi-shield-lock-fill text-warning"></i>
                                <span><?php echo $isFr ? '100% Respect de la vie privée. Désabonnement à tout moment.' : '100% Privacy guaranteed. Unsubscribe at any time.'; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<!-- Interactive Scripts for Magazine Ticker & Hero Slider -->
<script>
    // ── 1. Top News Ticker Logic ──
    let tickerIndex = 0;
    let tickerInterval = null;
    let isTickerPaused = false;
    const tickerItems = document.querySelectorAll('.mag-ticker-item');
    const tickerTrack = document.getElementById('magTickerTrack');
    const itemHeight = 26;

    function updateTickerPosition() {
        if (!tickerTrack || tickerItems.length === 0) return;
        tickerTrack.style.transform = `translateY(-${tickerIndex * itemHeight}px)`;
    }

    function nextTickerItem() {
        if (tickerItems.length === 0) return;
        tickerIndex = (tickerIndex + 1) % tickerItems.length;
        updateTickerPosition();
    }

    function prevTickerItem() {
        if (tickerItems.length === 0) return;
        tickerIndex = (tickerIndex - 1 + tickerItems.length) % tickerItems.length;
        updateTickerPosition();
    }

    function toggleTickerPause() {
        const icon = document.getElementById('tickerToggleIcon');
        isTickerPaused = !isTickerPaused;
        if (isTickerPaused) {
            clearInterval(tickerInterval);
            if (icon) icon.className = 'bi bi-play-fill';
        } else {
            startTickerAuto();
            if (icon) icon.className = 'bi bi-pause-fill';
        }
    }

    function startTickerAuto() {
        clearInterval(tickerInterval);
        tickerInterval = setInterval(() => {
            if (!isTickerPaused) nextTickerItem();
        }, 4500);
    }

    // ── 2. Magazine Hero Slider Logic ──
    let heroSlideIndex = 0;
    let heroSlideInterval = null;
    const slides = document.querySelectorAll('.mag-slide');
    const playlistItems = document.querySelectorAll('.mag-playlist-item');

    function switchHeroSlide(targetIdx) {
        if (slides.length === 0) return;
        heroSlideIndex = (targetIdx + slides.length) % slides.length;

        slides.forEach((sl, idx) => {
            if (idx === heroSlideIndex) {
                sl.classList.add('is-active');
            } else {
                sl.classList.remove('is-active');
            }
        });

        playlistItems.forEach((pl, idx) => {
            if (idx === heroSlideIndex) {
                pl.classList.add('is-active');
            } else {
                pl.classList.remove('is-active');
            }
        });
    }

    function nextHeroSlide() {
        switchHeroSlide(heroSlideIndex + 1);
    }

    function prevHeroSlide() {
        switchHeroSlide(heroSlideIndex - 1);
    }

    function startHeroSliderAuto() {
        clearInterval(heroSlideInterval);
        heroSlideInterval = setInterval(() => {
            nextHeroSlide();
        }, 6500);
    }

    // Init on DOM Ready
    document.addEventListener('DOMContentLoaded', () => {
        if (tickerItems.length > 1) {
            startTickerAuto();
            const tickerElem = document.getElementById('magTicker');
            if (tickerElem) {
                tickerElem.addEventListener('mouseenter', () => clearInterval(tickerInterval));
                tickerElem.addEventListener('mouseleave', () => { if (!isTickerPaused) startTickerAuto(); });
            }
        }

        if (slides.length > 1) {
            startHeroSliderAuto();
            const heroStage = document.getElementById('magHeroStage');
            if (heroStage) {
                heroStage.addEventListener('mouseenter', () => clearInterval(heroSlideInterval));
                heroStage.addEventListener('mouseleave', () => startHeroSliderAuto());
            }
        }
    });
</script>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
