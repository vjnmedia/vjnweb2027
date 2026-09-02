<?php
/**
 * Modern Editorial Article Detail Page - Vision Jeunesse Nouvelle (VJN)
 *
 * Professional, international-NGO-level article reading experience:
 * - Real-time reading progress bar
 * - Editorial Hero with semantic breadcrumbs, category tag, date, reading time
 * - High-resolution responsive featured photography with caption
 * - Editorial typography with lead styling, blockquotes, and figure captions
 * - Accessible social sharing suite (Facebook, X/Twitter, LinkedIn, WhatsApp, Copy Link)
 * - Related Stories visual cards with categories
 * - Schema.org JSON-LD NewsArticle Structured Data
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');
$slug = $slug ?? $_GET['slug'] ?? null;

if (empty($slug)) {
    redirect(url('news'));
}

// Fetch article from database
$article = NewsRepository::getBySlug($slug);
if (!$article) {
    http_response_code(404);
    $pageTitle = $isFr ? 'Article Non Trouvé | Vision Jeunesse Nouvelle' : 'Article Not Found | Vision Jeunesse Nouvelle';
    require_once INCLUDES_DIR . '/header.php';
    require_once INCLUDES_DIR . '/navbar.php';
    ?>
    <div class="container py-5 my-5 text-center">
        <div class="p-5 bg-light rounded-4 border">
            <i class="bi bi-file-earmark-x display-1 text-muted"></i>
            <h1 class="h3 fw-bold mt-3"><?php echo $isFr ? 'Article non trouvé' : 'Article Not Found'; ?></h1>
            <p class="text-muted"><?php echo $isFr ? 'L\'article que vous recherchez a peut-être été déplacé ou archivé.' : 'The story you are looking for may have been moved or archived.'; ?></p>
            <a href="<?php echo url('news'); ?>" class="btn btn-primary rounded-pill px-4 fw-semibold mt-2">
                <i class="bi bi-arrow-left me-1"></i> <?php echo $isFr ? 'Retour à la Salle de Presse' : 'Back to Newsroom'; ?>
            </a>
        </div>
    </div>
    <?php
    require_once INCLUDES_DIR . '/footer.php';
    exit;
}

// Increment view count
NewsRepository::incrementViews($article['id']);

// Get related articles
$related = NewsRepository::getRelated($article['id'], 3);

// Get article tags
$tags = NewsRepository::getArticleTags($article['id']);

// Prepare metadata & display properties
$pageTitle = $article['seo_title'] ?: ($article['title'] . ' | Vision Jeunesse Nouvelle');
$pageDescription = $article['seo_description'] ?: ($article['excerpt'] ?: substr(strip_tags($article['content']), 0, 160));
$readingTime = $article['reading_time'] ?: NewsRepository::calculateReadingTime($article['content']);
$authorName = $article['author_name'] ?: 'Vision Jeunesse Nouvelle Editorial Team';
$categoryName = $article['category_name'] ?: 'News & Updates';
$categorySlug = $article['category_slug'] ?? 'news';
$categoryColor = $article['category_color'] ?: '#0d47a1';
$categoryIcon = $article['category_icon'] ?: 'bi-tag-fill';
$publishedDate = !empty($article['published_at']) ? strtotime($article['published_at']) : strtotime($article['created_at']);
$featuredImage = media_url($article['featured_image'] ?? '', 'images/news-classroom.jpg');
$articleUrl = url('news/' . $article['slug']);

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<!-- Reading Progress Bar -->
<div id="reading-progress-container" style="position: fixed; top: 0; left: 0; width: 100%; height: 4px; background: transparent; z-index: 1050;">
    <div id="reading-progress-bar" style="height: 100%; width: 0%; background: #0d47a1; transition: width 0.1s ease-out;"></div>
</div>

<style>
/* Article Reading Experience Styling */
.article-hero {
    background: linear-gradient(145deg, #092047 0%, #0d47a1 60%, #00695c 100%);
    color: #ffffff;
    position: relative;
    overflow: hidden;
}

.article-hero-pattern {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1.5px, transparent 1.5px);
    background-size: 28px 28px;
    opacity: 0.6;
    pointer-events: none;
}

.article-main-body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    font-size: 1.125rem;
    line-height: 1.85;
    color: #334155;
}

.article-main-body p {
    margin-bottom: 1.5rem;
}

.article-main-body h2 {
    font-size: 1.65rem;
    font-weight: 700;
    color: #0f172a;
    margin-top: 2.25rem;
    margin-bottom: 1rem;
    line-height: 1.35;
}

.article-main-body h3 {
    font-size: 1.35rem;
    font-weight: 700;
    color: #0f172a;
    margin-top: 1.75rem;
    margin-bottom: 0.75rem;
}

.article-main-body blockquote {
    margin: 2rem 0;
    padding: 1.5rem 1.75rem;
    background: #f8fafc;
    border-left: 4px solid #0d47a1;
    border-radius: 0 1rem 1rem 0;
    font-style: italic;
    font-size: 1.15rem;
    color: #1e293b;
    line-height: 1.7;
}

.article-main-body img {
    max-width: 100%;
    height: auto;
    border-radius: 1rem;
    margin: 1.5rem 0;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
}

.share-pill-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 9999px;
    font-size: 0.875rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
}
.share-pill-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
}
.share-fb:hover { background: #1877f2; color: #fff; border-color: #1877f2; }
.share-tw:hover { background: #000000; color: #fff; border-color: #000000; }
.share-li:hover { background: #0a66c2; color: #fff; border-color: #0a66c2; }
.share-wa:hover { background: #25d366; color: #fff; border-color: #25d366; }

.related-story-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    overflow: hidden;
    transition: all 0.25s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.related-story-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    border-color: #cbd5e1;
}
.related-story-card img {
    width: 100%;
    height: 170px;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.related-story-card:hover img {
    transform: scale(1.04);
}
</style>

<!-- ══════════════════════════════════════════════════════════════════════════
     1. ARTICLE HERO HEADER
══════════════════════════════════════════════════════════════════════════ -->
<header class="article-hero py-5">
    <div class="article-hero-pattern"></div>
    <div class="container position-relative py-lg-4 my-2" style="z-index: 2; max-width: 960px;">
        
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb breadcrumb-light mb-0 small">
                <li class="breadcrumb-item">
                    <a href="<?php echo url(''); ?>" class="text-white-50 text-decoration-none">
                        <i class="bi bi-house-door me-1"></i><?php echo $isFr ? 'Accueil' : 'Home'; ?>
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="<?php echo url('news'); ?>" class="text-white-50 text-decoration-none">
                        <?php echo $isFr ? 'Salle de Presse' : 'Newsroom'; ?>
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="<?php echo url('news?category=' . urlencode($categorySlug)); ?>" class="text-white-50 text-decoration-none">
                        <?php echo e($categoryName); ?>
                    </a>
                </li>
            </ol>
        </nav>

        <!-- Category Chip & Meta -->
        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
            <a href="<?php echo url('news?category=' . urlencode($categorySlug)); ?>" 
               class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold text-decoration-none shadow-sm" style="font-size: 0.8rem;">
                <i class="bi <?php echo attr($categoryIcon); ?> me-1"></i> <?php echo e($categoryName); ?>
            </a>
            <span class="text-white-50 small">·</span>
            <span class="text-white text-opacity-80 small"><i class="bi bi-calendar3 me-1"></i><?php echo date('F j, Y', $publishedDate); ?></span>
            <span class="text-white-50 small">·</span>
            <span class="text-white text-opacity-80 small"><i class="bi bi-clock me-1"></i><?php echo $readingTime; ?> min read</span>
        </div>

        <!-- Article Headline -->
        <h1 class="display-5 fw-bold text-white mb-4 lh-sm">
            <?php echo e($article['title']); ?>
        </h1>

        <!-- Author / Byline Row -->
        <div class="d-flex align-items-center gap-3 pt-3 border-top border-white border-opacity-20">
            <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 44px; height: 44px; font-size: 16px;">
                <i class="bi bi-person-fill"></i>
            </div>
            <div>
                <div class="text-white fw-semibold fs-6 mb-0"><?php echo e($authorName); ?></div>
                <div class="text-white text-opacity-75 small">Vision Jeunesse Nouvelle Communications</div>
            </div>
        </div>

    </div>
</header>

<!-- ══════════════════════════════════════════════════════════════════════════
     2. ARTICLE CONTENT & BODY
══════════════════════════════════════════════════════════════════════════ -->
<main class="py-5 bg-white">
    <div class="container" style="max-width: 960px;">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- Featured Photography -->
                <?php if (!empty($article['featured_image'])): ?>
                <figure class="mb-5">
                    <div class="rounded-4 overflow-hidden shadow-sm" style="max-height: 480px;">
                        <img src="<?php echo $featuredImage; ?>" 
                             alt="<?php echo attr($article['image_alt'] ?: $article['title']); ?>" 
                             class="w-100 h-100 object-fit-cover" loading="eager">
                    </div>
                    <?php if (!empty($article['image_caption'])): ?>
                    <figcaption class="text-muted text-center small mt-2 fst-italic">
                        <i class="bi bi-camera me-1"></i> <?php echo e($article['image_caption']); ?>
                    </figcaption>
                    <?php endif; ?>
                </figure>
                <?php endif; ?>

                <!-- Article Lead / Excerpt -->
                <?php if (!empty($article['excerpt'])): ?>
                <div class="p-4 rounded-4 mb-4" style="background: #f1f5f9; border-left: 5px solid #0d47a1;">
                    <p class="fs-5 fw-medium text-dark mb-0 lh-base">
                        <?php echo e($article['excerpt']); ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Article Main Content -->
                <div class="article-main-body mb-5">
                    <?php echo $article['content']; ?>
                </div>

                <!-- Tags Row -->
                <?php if (!empty($tags)): ?>
                <div class="d-flex flex-wrap align-items-center gap-2 pt-4 pb-4 border-top">
                    <span class="fw-bold small text-muted text-uppercase me-2"><i class="bi bi-tags-fill me-1"></i> Tags:</span>
                    <?php foreach ($tags as $t): ?>
                    <a href="<?php echo url('news?search=' . urlencode($t['name'])); ?>" class="badge bg-light text-dark border px-3 py-2 rounded-pill text-decoration-none">
                        #<?php echo e($t['name']); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- ══════════════════════════════════════════════════════════════
                     3. SOCIAL SHARING SUITE
                ══════════════════════════════════════════════════════════════ -->
                <div class="p-4 rounded-4 bg-light border my-4">
                    <div class="row align-items-center g-3">
                        <div class="col-md-5">
                            <h6 class="fw-bold mb-1 text-dark">
                                <i class="bi bi-share-fill text-primary me-2"></i><?php echo $isFr ? 'Partager cet article' : 'Share this story'; ?>
                            </h6>
                            <p class="small text-muted mb-0">
                                <?php echo $isFr ? 'Faites rayonner l\'impact de nos actions dans votre réseau.' : 'Spread community impact across your networks.'; ?>
                            </p>
                        </div>
                        <div class="col-md-7 text-md-end">
                            <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($articleUrl); ?>" target="_blank" rel="noopener noreferrer" class="share-pill-btn share-fb" aria-label="Share on Facebook">
                                    <i class="bi bi-facebook text-primary"></i> Facebook
                                </a>
                                <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($article['title']); ?>&url=<?php echo urlencode($articleUrl); ?>" target="_blank" rel="noopener noreferrer" class="share-pill-btn share-tw" aria-label="Share on Twitter / X">
                                    <i class="bi bi-twitter-x"></i> X
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode($articleUrl); ?>" target="_blank" rel="noopener noreferrer" class="share-pill-btn share-li" aria-label="Share on LinkedIn">
                                    <i class="bi bi-linkedin text-primary"></i> LinkedIn
                                </a>
                                <a href="https://wa.me/?text=<?php echo urlencode($article['title'] . ' ' . $articleUrl); ?>" target="_blank" rel="noopener noreferrer" class="share-pill-btn share-wa" aria-label="Share on WhatsApp">
                                    <i class="bi bi-whatsapp text-success"></i> WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Back to Newsroom -->
                <div class="d-flex justify-content-between align-items-center my-5 pt-3">
                    <a href="<?php echo url('news'); ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-arrow-left me-2"></i><?php echo $isFr ? 'Retour à la Salle de Presse' : 'Back to Newsroom'; ?>
                    </a>
                    <a href="<?php echo url('news?category=' . urlencode($categorySlug)); ?>" class="btn btn-light border rounded-pill px-4 fw-semibold">
                        <?php echo $isFr ? 'Plus dans ' : 'More in '; ?> <?php echo e($categoryName); ?> <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>
</main>

<!-- ══════════════════════════════════════════════════════════════════════════
     4. RELATED STORIES SECTION
══════════════════════════════════════════════════════════════════════════ -->
<?php if (!empty($related)): ?>
<section class="py-5 bg-light border-top">
    <div class="container" style="max-width: 960px;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-1 rounded-pill small mb-1">
                    <i class="bi bi-newspaper me-1"></i> <?php echo $isFr ? 'CONTINUER LA LECTURE' : 'KEEP READING'; ?>
                </span>
                <h3 class="h4 fw-bold text-dark mb-0"><?php echo $isFr ? 'Articles Similaires' : 'Related Stories'; ?></h3>
            </div>
            <a href="<?php echo url('news'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                <?php echo $isFr ? 'Tous les Récits' : 'View All Stories'; ?> <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($related as $rel): 
                $relImg = media_url($rel['featured_image'] ?? '', 'images/news-classroom.jpg');
                $relUrl = url('news/' . $rel['slug']);
                $relDate = !empty($rel['published_at']) ? date('M d, Y', strtotime($rel['published_at'])) : date('M d, Y', strtotime($rel['created_at']));
                $relReadingTime = $rel['reading_time'] ?? 4;
            ?>
            <div class="col-md-4">
                <div class="related-story-card">
                    <div class="overflow-hidden position-relative">
                        <a href="<?php echo $relUrl; ?>" tabindex="-1">
                            <img src="<?php echo $relImg; ?>" alt="<?php echo attr($rel['title']); ?>" loading="lazy">
                        </a>
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between small text-muted mb-2" style="font-size: 11px;">
                            <span><?php echo $relDate; ?></span>
                            <span><?php echo $relReadingTime; ?> min read</span>
                        </div>
                        <h4 class="h6 fw-bold mb-2 lh-sm">
                            <a href="<?php echo $relUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo e(substr($rel['title'], 0, 70)); ?><?php echo strlen($rel['title']) > 70 ? '...' : ''; ?>
                            </a>
                        </h4>
                        <div class="mt-auto pt-2">
                            <a href="<?php echo $relUrl; ?>" class="small text-primary fw-semibold text-decoration-none">
                                <?php echo $isFr ? 'Lire' : 'Read'; ?> <i class="bi bi-arrow-right"></i>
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

<!-- Client-side Reading Progress Bar Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const progressBar = document.getElementById('reading-progress-bar');
    if (!progressBar) return;

    window.addEventListener('scroll', () => {
        const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
        if (totalHeight > 0) {
            const progress = (window.scrollY / totalHeight) * 100;
            progressBar.style.width = Math.min(100, Math.max(0, progress)) + '%';
        }
    }, { passive: true });
});
</script>

<!-- ══════════════════════════════════════════════════════════════════════════
     5. STRUCTURED DATA: SCHEMA.ORG NEWSARTICLE JSON-LD
══════════════════════════════════════════════════════════════════════════ -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NewsArticle",
  "headline": "<?php echo addslashes($article['title']); ?>",
  "description": "<?php echo addslashes($pageDescription); ?>",
  "image": [
    "<?php echo $featuredImage; ?>"
  ],
  "datePublished": "<?php echo date('c', $publishedDate); ?>",
  "dateModified": "<?php echo date('c', strtotime($article['updated_at'] ?? $article['created_at'])); ?>",
  "author": [{
    "@type": "Person",
    "name": "<?php echo addslashes($authorName); ?>"
  }],
  "publisher": {
    "@type": "NGO",
    "name": "Vision Jeunesse Nouvelle",
    "url": "<?php echo url(''); ?>",
    "logo": {
      "@type": "ImageObject",
      "url": "<?php echo media_url(getSetting('primary_logo', 'assets/images/VJN_LOGO.jpg')); ?>"
    }
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "<?php echo $articleUrl; ?>"
  }
}
</script>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
