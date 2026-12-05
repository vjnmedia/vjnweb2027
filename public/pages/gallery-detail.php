<?php
/**
 * Album Detail View — VJN Visual Stories
 * High-resolution responsive photo grid with editorial typography, social sharing, and accessible lightbox.
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) die('Configuration not loaded.');

require_once APP_ROOT . '/repositories/GalleryRepository.php';

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

// Resolve Album Slug
$albumSlug = $slug ?? $id ?? $_GET['slug'] ?? '';
if (empty($albumSlug)) {
    redirect(url('gallery'));
}

// Fetch Album Details
$album = is_numeric($albumSlug) 
    ? GalleryRepository::getById((int)$albumSlug) 
    : GalleryRepository::getBySlug((string)$albumSlug, true);

if (!$album) {
    http_response_code(404);
    $pageTitle = ($isFr ? 'Album Non Trouvé' : 'Album Not Found') . ' | ' . SITE_NAME;
    require_once INCLUDES_DIR . '/header.php';
    require_once INCLUDES_DIR . '/navbar.php';
    ?>
    <div class="container py-5 my-5 text-center">
        <div class="p-5 bg-white rounded-4 border shadow-sm max-w-600 mx-auto">
            <i class="bi bi-images display-1 text-muted"></i>
            <h1 class="h3 fw-bold mt-3"><?php echo $isFr ? 'Album introuvable' : 'Photo Album Not Found'; ?></h1>
            <p class="text-muted"><?php echo $isFr ? 'L\'album que vous recherchez n\'existe pas ou a été déplacé.' : 'The visual story or photo album you are looking for is unavailable or has been archived.'; ?></p>
            <a href="<?php echo url('gallery'); ?>" class="btn btn-primary rounded-pill px-4 fw-semibold mt-2">
                <i class="bi bi-arrow-left me-1"></i> <?php echo $isFr ? 'Retour à la Galerie' : 'Back to Gallery'; ?>
            </a>
        </div>
    </div>
    <?php
    require_once INCLUDES_DIR . '/footer.php';
    exit;
}

// Increment View Count
GalleryRepository::incrementViews((int)$album['id']);

// Fetch Photos in Album
$photos = GalleryRepository::getAlbumPhotos((int)$album['id'], 1, 200);
$photoCount = count($photos);

// Related Albums
$relatedAlbums = GalleryRepository::getRelatedAlbums((int)$album['id'], $album['category'] ?? null, !empty($album['program_id']) ? (int)$album['program_id'] : null, 3);

// Dates & Meta
$dateFormatted = !empty($album['album_date']) ? date('F j, Y', strtotime($album['album_date'])) : date('F j, Y', strtotime($album['created_at']));
$albumUrl = url('gallery/' . $album['slug']);

// SEO Meta
$pageTitle = !empty($album['seo_title']) ? $album['seo_title'] : ($album['title'] . ' | ' . SITE_NAME . ' Photo Gallery');
$pageDescription = !empty($album['seo_description']) ? $album['seo_description'] : ($album['description'] ?: "Explore {$photoCount} photographs from {$album['title']} by Vision Jeunesse Nouvelle.");
$ogImage = !empty($album['cover_url']) ? $album['cover_url'] : media_url(getSetting('primary_logo', 'assets/images/VJN_LOGO.jpg'));

// Social Sharing URLs
$encodedUrl = urlencode($albumUrl);
$encodedTitle = urlencode($album['title'] . ' — Vision Jeunesse Nouvelle');
$shareLinks = [
    'whatsapp' => "https://api.whatsapp.com/send?text={$encodedTitle}%20{$encodedUrl}",
    'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$encodedUrl}",
    'x'        => "https://twitter.com/intent/tweet?text={$encodedTitle}&url={$encodedUrl}",
    'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url={$encodedUrl}",
];

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<style>
/* ==========================================================================
   ALBUM DETAIL & PHOTO GRID STYLES
   ========================================================================== */
.album-header-hero {
    background: #ffffff;
    border-bottom: 1px solid #e2e8f0;
}

.gallery-photo-card {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    background: #0f172a;
    aspect-ratio: 4 / 3;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
    transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.28s ease;
}
.gallery-photo-card:hover {
    transform: scale(1.025);
    box-shadow: 0 12px 24px -4px rgba(13, 71, 161, 0.2);
    z-index: 2;
}
.gallery-photo-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease, opacity 0.3s ease;
}
.gallery-photo-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0) 40%, rgba(15, 23, 42, 0.85) 100%);
    opacity: 0;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 14px;
    color: #ffffff;
    transition: opacity 0.25s ease;
}
.gallery-photo-card:hover .gallery-photo-overlay {
    opacity: 1;
}

/* Lightbox Modal Custom Styles */
.vjn-lightbox-modal .modal-content {
    background: rgba(10, 15, 29, 0.96);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #ffffff;
    min-height: 92vh;
}
.lightbox-main-img-wrap {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    max-height: 75vh;
    position: relative;
    overflow: hidden;
}
.lightbox-main-img {
    max-width: 100%;
    max-height: 72vh;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
    transition: transform 0.25s ease, opacity 0.2s ease;
}
.lightbox-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    transition: all 0.2s ease;
    z-index: 10;
}
.lightbox-nav-btn:hover {
    background: rgba(255, 255, 255, 0.35);
    color: #ffffff;
    transform: translateY(-50%) scale(1.1);
}
.lightbox-nav-btn.prev-btn { left: 16px; }
.lightbox-nav-btn.next-btn { right: 16px; }

/* Share Buttons */
.share-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    color: #ffffff;
    text-decoration: none;
    font-size: 0.95rem;
    transition: transform 0.18s ease, opacity 0.18s ease;
}
.share-btn:hover {
    transform: translateY(-2px);
    opacity: 0.9;
    color: #ffffff;
}
.share-whatsapp { background: #25D366; }
.share-facebook { background: #1877F2; }
.share-x { background: #000000; }
.share-linkedin { background: #0A66C2; }
.share-copy { background: #64748B; cursor: pointer; }
</style>

<!-- ══════════════════════════════════════════════════════════════════════════
     1. ALBUM EDITORIAL HEADER & BREADCRUMBS
══════════════════════════════════════════════════════════════════════════ -->
<header class="album-header-hero py-4 py-md-5">
    <div class="container">
        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>" class="text-decoration-none text-muted"><?php echo $isFr ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item"><a href="<?php echo url('gallery'); ?>" class="text-decoration-none text-muted"><?php echo $isFr ? 'Galerie Photo' : 'Gallery'; ?></a></li>
                <?php if (!empty($album['category'])): ?>
                    <li class="breadcrumb-item"><a href="<?php echo url('gallery?category=' . urlencode($album['category'])); ?>" class="text-decoration-none text-muted"><?php echo e($album['category']); ?></a></li>
                <?php endif; ?>
                <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page"><?php echo e($album['title']); ?></li>
            </ol>
        </nav>

        <div class="row align-items-start justify-content-between g-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <?php if (!empty($album['category'])): ?>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-bold small">
                            <?php echo e($album['category']); ?>
                        </span>
                    <?php endif; ?>
                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-1 rounded-pill fw-bold small">
                        <i class="bi bi-images me-1"></i> <?php echo $photoCount; ?> <?php echo $isFr ? 'Photos' : 'Photos'; ?>
                    </span>
                    <?php if (!empty($album['is_featured'])): ?>
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold small">
                            <i class="bi bi-star-fill me-1"></i> <?php echo $isFr ? 'À la Une' : 'Featured'; ?>
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="display-6 fw-bold text-dark mb-3 tracking-tight">
                    <?php echo e($album['title']); ?>
                </h1>

                <?php if (!empty($album['description'])): ?>
                    <p class="lead text-muted fs-6 mb-4" style="line-height: 1.7; max-width: 760px;">
                        <?php echo nl2br(e($album['description'])); ?>
                    </p>
                <?php endif; ?>

                <!-- Metadata Row -->
                <div class="d-flex flex-wrap align-items-center gap-4 text-muted small pt-2 border-top">
                    <div>
                        <i class="bi bi-calendar3 me-1 text-primary"></i>
                        <span><?php echo $dateFormatted; ?></span>
                    </div>

                    <?php if (!empty($album['location'])): ?>
                        <div>
                            <i class="bi bi-geo-alt-fill me-1 text-danger"></i>
                            <span><?php echo e($album['location']); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($album['photographer'])): ?>
                        <div>
                            <i class="bi bi-camera-fill me-1 text-info"></i>
                            <span><?php echo $isFr ? 'Photographe : ' : 'Photography: '; ?><?php echo e($album['photographer']); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($album['views'])): ?>
                        <div>
                            <i class="bi bi-eye me-1 text-secondary"></i>
                            <span><?php echo number_format((int)$album['views']); ?> <?php echo $isFr ? 'vues' : 'views'; ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Social Share & Connected Entities -->
            <div class="col-lg-4 text-lg-end">
                <!-- Social Sharing Suite -->
                <div class="p-3 bg-light rounded-3 border d-inline-block text-start mb-3">
                    <div class="small fw-bold text-dark mb-2"><?php echo $isFr ? 'Partager cet album :' : 'Share this Visual Story:'; ?></div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?php echo $shareLinks['whatsapp']; ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-whatsapp" title="Share on WhatsApp" aria-label="Share on WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <a href="<?php echo $shareLinks['facebook']; ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-facebook" title="Share on Facebook" aria-label="Share on Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="<?php echo $shareLinks['x']; ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-x" title="Share on X" aria-label="Share on X">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="<?php echo $shareLinks['linkedin']; ?>" target="_blank" rel="noopener noreferrer" class="share-btn share-linkedin" title="Share on LinkedIn" aria-label="Share on LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <button type="button" class="share-btn share-copy border-0" onclick="copyAlbumLink()" title="Copy Link" aria-label="Copy Link">
                            <i class="bi bi-link-45deg"></i>
                        </button>
                    </div>
                </div>

                <!-- Related Program / Project / Event badges if present -->
                <?php if (!empty($album['program_title'])): ?>
                    <div>
                        <a href="<?php echo url('programs/' . $album['program_slug']); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                            <i class="bi bi-layers me-1"></i> <?php echo e($album['program_title']); ?> &rarr;
                        </a>
                    </div>
                <?php endif; ?>
                <?php if (!empty($album['event_title'])): ?>
                    <div class="mt-2">
                        <a href="<?php echo url('events/' . $album['event_slug']); ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                            <i class="bi bi-calendar-event me-1"></i> <?php echo e($album['event_title']); ?> &rarr;
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>

<!-- ══════════════════════════════════════════════════════════════════════════
     2. PHOTO GRID (Desktop: 4 cols, Tablet: 3 cols, Mobile: 2 cols)
══════════════════════════════════════════════════════════════════════════ -->
<main class="py-5 bg-light">
    <div class="container">
        <?php if (!empty($photos)): ?>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4" id="albumPhotoGrid">
                <?php foreach ($photos as $idx => $photo): 
                    $fallbackPhoto = asset('images/hero/youth-1280.jpg');
                    $thumb = !empty($photo['thumbnail_url']) ? media_url($photo['thumbnail_url'], 'images/hero/youth-1280.jpg') : (!empty($photo['file_url']) ? media_url($photo['file_url'], 'images/hero/youth-1280.jpg') : $fallbackPhoto);
                    $full = !empty($photo['file_url']) ? media_url($photo['file_url'], 'images/hero/youth-1280.jpg') : $fallbackPhoto;
                    $caption = $photo['display_caption'] ?? '';
                    $alt = $photo['display_alt'] ?? $album['title'];
                    $isEager = ($idx < 4);
                ?>
                <div class="col">
                    <div class="gallery-photo-card"
                         onclick="openLightbox(<?php echo $idx; ?>)"
                         role="button"
                         tabindex="0"
                         aria-label="View photo <?php echo $idx + 1; ?> of <?php echo $photoCount; ?>"
                         onkeydown="if(event.key === 'Enter' || event.key === ' ') { openLightbox(<?php echo $idx; ?>); event.preventDefault(); }">
                        <img src="<?php echo $thumb; ?>"
                             data-full="<?php echo $full; ?>"
                             data-caption="<?php echo attr($caption); ?>"
                             data-alt="<?php echo attr($alt); ?>"
                             alt="<?php echo attr($alt); ?>"
                             class="gallery-photo-img"
                             loading="<?php echo $isEager ? 'eager' : 'lazy'; ?>"
                             onerror="this.onerror=null; this.src='<?php echo $fallbackPhoto; ?>'">
                        
                        <div class="gallery-photo-overlay">
                            <?php if (!empty($caption)): ?>
                                <div class="small text-truncate fw-medium"><?php echo e($caption); ?></div>
                            <?php endif; ?>
                            <div class="d-flex align-items-center justify-content-between mt-1 text-white-50" style="font-size: 0.72rem;">
                                <span><i class="bi bi-arrows-fullscreen me-1"></i><?php echo $isFr ? 'Agrandir' : 'Expand'; ?></span>
                                <span>#<?php echo $idx + 1; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5 my-4 bg-white rounded-4 border p-5 shadow-sm">
                <i class="bi bi-images display-3 text-muted mb-3 d-block"></i>
                <h4 class="fw-bold text-dark"><?php echo $isFr ? 'Aucune photo pour le moment' : 'No photos added to this album yet.'; ?></h4>
                <p class="text-muted"><?php echo $isFr ? 'Revenez très bientôt pour découvrir les clichés de cet événement.' : 'Photographs for this album are being processed and will appear shortly.'; ?></p>
                <?php if (canEdit()): ?>
                    <a href="<?php echo url('admin/gallery/photos?id=' . $album['id']); ?>" class="btn btn-primary rounded-pill px-4 fw-semibold mt-2">
                        <i class="bi bi-plus-circle me-1"></i> Add Photos in Admin CMS
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- ══════════════════════════════════════════════════════════════════════
             3. MORE VISUAL STORIES SECTION
        ══════════════════════════════════════════════════════════════════════ -->
        <?php if (!empty($relatedAlbums)): ?>
        <section class="mt-5 pt-5 border-top" aria-labelledby="moreStoriesHeading">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-bold small mb-1">
                        <i class="bi bi-collection-fill me-1"></i> <?php echo $isFr ? 'DÉCOUVRIR AUSSI' : 'MORE VISUAL STORIES'; ?>
                    </span>
                    <h3 id="moreStoriesHeading" class="h4 fw-bold text-dark mb-0">
                        <?php echo $isFr ? 'Autres Albums Recommandés' : 'Related Photo Stories'; ?>
                    </h3>
                </div>
                <a href="<?php echo url('gallery'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                    <?php echo $isFr ? 'Tous les Albums' : 'View All Gallery'; ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php foreach ($relatedAlbums as $relAlb): 
                    $rCover = !empty($relAlb['cover_url']) ? $relAlb['cover_url'] : asset('images/hero/youth-1280.jpg');
                    $rUrl = url('gallery/' . $relAlb['slug']);
                ?>
                <div class="col">
                    <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <a href="<?php echo $rUrl; ?>" class="d-block position-relative" style="aspect-ratio: 16/10; overflow: hidden; background: #0f172a;">
                            <img src="<?php echo $rCover; ?>" alt="<?php echo attr($relAlb['title']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy">
                            <?php if (!empty($relAlb['category'])): ?>
                                <span class="position-absolute top-0 start-0 m-2 badge bg-white text-dark shadow-sm rounded-pill px-2 py-1 small"><?php echo e($relAlb['category']); ?></span>
                            <?php endif; ?>
                            <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75 text-white rounded-pill px-2 py-1 small">
                                <i class="bi bi-images me-1"></i><?php echo (int)$relAlb['photo_count']; ?>
                            </span>
                        </a>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <h5 class="fw-bold text-dark mb-2 lh-sm">
                                <a href="<?php echo $rUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                    <?php echo e($relAlb['title']); ?>
                                </a>
                            </h5>
                            <p class="text-muted small mb-3 flex-grow-1"><?php echo e(mb_strimwidth($relAlb['description'] ?? '', 0, 100, '...')); ?></p>
                            <div class="pt-2 border-top d-flex justify-content-between align-items-center">
                                <span class="small text-muted"><?php echo !empty($relAlb['album_date']) ? date('M Y', strtotime($relAlb['album_date'])) : ''; ?></span>
                                <a href="<?php echo $rUrl; ?>" class="text-primary fw-semibold small text-decoration-none">
                                    <?php echo $isFr ? 'Explorer' : 'Explore'; ?> &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

    </div>
</main>

<!-- ══════════════════════════════════════════════════════════════════════════
     4. ACCESSIBLE PHOTO LIGHTBOX MODAL
══════════════════════════════════════════════════════════════════════════ -->
<div class="modal fade vjn-lightbox-modal" id="vjnPhotoLightbox" tabindex="-1" aria-modal="true" role="dialog" aria-label="Photo Lightbox" style="z-index: 1090;">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered p-0 m-0">
        <div class="modal-content rounded-0">
            <!-- Header Bar -->
            <div class="modal-header border-0 py-3 px-4 d-flex align-items-center justify-content-between bg-transparent">
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-white bg-opacity-15 backdrop-blur px-3 py-2 rounded-pill font-monospace" id="lightboxCounter">
                        01 / <?php echo str_pad((string)$photoCount, 2, '0', STR_PAD_LEFT); ?>
                    </span>
                    <span class="small text-white-50 text-truncate d-none d-md-inline" style="max-width: 400px;" id="lightboxAlbumTitle">
                        <?php echo e($album['title']); ?>
                    </span>
                </div>

                <!-- Actions: Zoom, Share, Download, Close -->
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" id="lightboxZoomBtn" onclick="toggleZoom()" title="Zoom toggle" aria-label="Toggle zoom">
                        <i class="bi bi-zoom-in" id="lightboxZoomIcon"></i>
                    </button>
                    <a href="#" class="btn btn-sm btn-outline-light rounded-pill px-3 d-none d-sm-inline-flex align-items-center gap-1" id="lightboxDownloadBtn" download title="Download photo" aria-label="Download image">
                        <i class="bi bi-download"></i>
                    </a>
                    <button type="button" class="btn btn-sm btn-light rounded-circle p-2 d-flex align-items-center justify-content-center" data-bs-dismiss="modal" aria-label="Close lightbox" style="width: 36px; height: 36px;">
                        <i class="bi bi-x-lg text-dark"></i>
                    </button>
                </div>
            </div>

            <!-- Main Body with Image & Navigation -->
            <div class="modal-body p-0 d-flex flex-column justify-content-center position-relative">
                <button type="button" class="lightbox-nav-btn prev-btn" onclick="prevPhoto()" aria-label="Previous photo">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="lightbox-main-img-wrap px-3" id="lightboxImgContainer">
                    <img src="" alt="" id="lightboxActiveImg" class="lightbox-main-img">
                </div>

                <button type="button" class="lightbox-nav-btn next-btn" onclick="nextPhoto()" aria-label="Next photo">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            <!-- Footer Caption Bar -->
            <div class="modal-footer border-0 py-3 px-4 bg-black bg-opacity-40 d-flex flex-column align-items-center text-center">
                <div class="fw-medium text-white fs-6 mb-1" id="lightboxActiveCaption"></div>
                <div class="small text-white-50" id="lightboxActiveMeta">
                    <?php echo e($album['location'] ?: 'Vision Jeunesse Nouvelle'); ?> · <?php echo $dateFormatted; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════════
     5. LIGHTBOX JAVASCRIPT LOGIC
══════════════════════════════════════════════════════════════════════════ -->
<script>
const albumPhotosData = <?php echo json_encode(array_map(function($p) {
    return [
        'full'     => media_url($p['file_url'], 'images/hero/youth-1280.jpg'),
        'thumb'    => !empty($p['thumbnail_url']) ? media_url($p['thumbnail_url'], 'images/hero/youth-1280.jpg') : media_url($p['file_url'], 'images/hero/youth-1280.jpg'),
        'caption'  => $p['display_caption'] ?? '',
        'alt'      => $p['display_alt'] ?? ''
    ];
}, $photos)); ?>;

let currentPhotoIndex = 0;
let lightboxModalInstance = null;
let currentZoomLevel = 1;

document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('vjnPhotoLightbox');
    if (modalEl) {
        lightboxModalInstance = new bootstrap.Modal(modalEl);

        modalEl.addEventListener('hidden.bs.modal', () => {
            currentZoomLevel = 1;
            applyZoom();
        });
    }

    // Keyboard Navigation
    document.addEventListener('keydown', (e) => {
        const modalEl = document.getElementById('vjnPhotoLightbox');
        if (modalEl && modalEl.classList.contains('show')) {
            if (e.key === 'ArrowLeft') {
                prevPhoto();
            } else if (e.key === 'ArrowRight') {
                nextPhoto();
            } else if (e.key === 'Escape') {
                lightboxModalInstance.hide();
            }
        }
    });

    // Touch Swipe Support for Mobile
    let touchStartX = 0;
    let touchEndX = 0;
    const imgContainer = document.getElementById('lightboxImgContainer');
    if (imgContainer) {
        imgContainer.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        imgContainer.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });
    }

    function handleSwipe() {
        const threshold = 45;
        if (touchEndX < touchStartX - threshold) {
            nextPhoto();
        } else if (touchEndX > touchStartX + threshold) {
            prevPhoto();
        }
    }
});

function openLightbox(index) {
    if (!albumPhotosData || !albumPhotosData.length) return;
    currentPhotoIndex = Math.max(0, Math.min(index, albumPhotosData.length - 1));
    currentZoomLevel = 1;
    applyZoom();
    updateLightboxUI();
    if (lightboxModalInstance) {
        lightboxModalInstance.show();
    }
}

function updateLightboxUI() {
    const photo = albumPhotosData[currentPhotoIndex];
    if (!photo) return;

    const img = document.getElementById('lightboxActiveImg');
    const counter = document.getElementById('lightboxCounter');
    const caption = document.getElementById('lightboxActiveCaption');
    const downloadBtn = document.getElementById('lightboxDownloadBtn');

    if (img) {
        img.style.opacity = '0.3';
        img.src = photo.full;
        img.alt = photo.alt || 'VJN Photo';
        img.onload = () => { img.style.opacity = '1'; };
    }

    if (counter) {
        const cur = String(currentPhotoIndex + 1).padStart(2, '0');
        const tot = String(albumPhotosData.length).padStart(2, '0');
        counter.textContent = `${cur} / ${tot}`;
    }

    if (caption) {
        caption.textContent = photo.caption || photo.alt || '';
    }

    if (downloadBtn) {
        downloadBtn.href = photo.full;
    }
}

function nextPhoto() {
    if (currentPhotoIndex < albumPhotosData.length - 1) {
        currentPhotoIndex++;
    } else {
        currentPhotoIndex = 0; // loop to start
    }
    currentZoomLevel = 1;
    applyZoom();
    updateLightboxUI();
}

function prevPhoto() {
    if (currentPhotoIndex > 0) {
        currentPhotoIndex--;
    } else {
        currentPhotoIndex = albumPhotosData.length - 1; // loop to end
    }
    currentZoomLevel = 1;
    applyZoom();
    updateLightboxUI();
}

function toggleZoom() {
    if (currentZoomLevel === 1) {
        currentZoomLevel = 1.5;
    } else if (currentZoomLevel === 1.5) {
        currentZoomLevel = 2;
    } else {
        currentZoomLevel = 1;
    }
    applyZoom();
}

function applyZoom() {
    const img = document.getElementById('lightboxActiveImg');
    const icon = document.getElementById('lightboxZoomIcon');
    if (img) {
        img.style.transform = `scale(${currentZoomLevel})`;
        img.style.cursor = currentZoomLevel > 1 ? 'zoom-out' : 'zoom-in';
    }
    if (icon) {
        icon.className = currentZoomLevel > 1 ? 'bi bi-zoom-out' : 'bi bi-zoom-in';
    }
}

function copyAlbumLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        alert('<?php echo $isFr ? "Lien de l\'album copié dans le presse-papiers !" : "Album link copied to clipboard!"; ?>');
    });
}
</script>

<!-- ══════════════════════════════════════════════════════════════════════════
     6. STRUCTURED DATA: SCHEMA.ORG IMAGEGALLERY JSON-LD
══════════════════════════════════════════════════════════════════════════ -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ImageGallery",
  "name": "<?php echo addslashes($album['title']); ?>",
  "description": "<?php echo addslashes($pageDescription); ?>",
  "url": "<?php echo $albumUrl; ?>",
  "datePublished": "<?php echo date('c', strtotime($album['album_date'] ?? $album['created_at'])); ?>",
  "publisher": {
    "@type": "NGO",
    "name": "Vision Jeunesse Nouvelle",
    "url": "<?php echo url(''); ?>"
  },
  "image": [
    <?php 
    $schemaImages = [];
    foreach (array_slice($photos, 0, 10) as $p) {
        $schemaImages[] = json_encode([
            "@type" => "ImageObject",
            "contentUrl" => $p['file_url'],
            "caption" => $p['display_caption'] ?? $album['title'],
            "name" => $p['display_alt'] ?? $album['title']
        ], JSON_UNESCAPED_SLASHES);
    }
    echo implode(",\n    ", $schemaImages);
    ?>
  ]
}
</script>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
