<?php
/**
 * Event Detail Page
 * Dynamic database-driven event view with full details, Google Calendar integration, and registration
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$eventIdentifier = $id ?? '';

// Fetch from database by slug or ID
$event = is_numeric($eventIdentifier) 
    ? EventRepository::getById((int)$eventIdentifier) 
    : EventRepository::getBySlug($eventIdentifier);

if (!$event && is_numeric($eventIdentifier)) {
    $event = EventRepository::getById((int)$eventIdentifier);
}

if (!$event) {
    // Fallback: load latest upcoming event if not found
    $upcoming = EventRepository::getUpcoming(1);
    $event = $upcoming[0] ?? null;
}

if (!$event) {
    http_response_code(404);
    $pageTitle = 'Event Not Found';
    require_once INCLUDES_DIR . '/header.php';
    require_once INCLUDES_DIR . '/navbar.php';
    echo '<div class="container py-5 text-center"><h2 class="text-danger">Event Not Found</h2><p>The requested event could not be found.</p><a href="' . url('events') . '" class="btn btn-primary">Back to Events</a></div>';
    require_once INCLUDES_DIR . '/footer.php';
    exit;
}

$pageTitle = $event['title'] . ' | ' . SITE_NAME;
$pageDescription = truncate(strip_tags($event['description']), 160);

$eventGallery = class_exists('GalleryRepository') ? GalleryRepository::getAlbumsForEvent((int)$event['id'], 4) : [];

$hasImage = !empty($event['featured_image']) && file_exists(PUBLIC_DIR . '/assets/images/events/' . $event['featured_image']);
$imageUrl = $hasImage 
    ? asset('images/events/' . rawurlencode($event['featured_image']))
    : asset('images/home/graduation.jpg');

$dateObj = new DateTime($event['event_date']);
$formattedDate = $dateObj->format('l, F j, Y');

// Google Calendar URL
$gTitle = urlencode($event['title']);
$gDetails = urlencode(strip_tags($event['description'] ?? ''));
$gLocation = urlencode(($event['venue'] ? $event['venue'] . ', ' : '') . ($event['location'] ?? ''));
$dateStr = str_replace('-', '', $event['event_date']);
$startTimeStr = !empty($event['start_time']) ? str_replace(':', '', substr($event['start_time'], 0, 5)) . '00' : '090000';
$endTimeStr = !empty($event['end_time']) ? str_replace(':', '', substr($event['end_time'], 0, 5)) . '00' : '170000';
$dates = $dateStr . 'T' . $startTimeStr . '/' . $dateStr . 'T' . $endTimeStr;
$googleCalendarUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$gTitle}&dates={$dates}&details={$gDetails}&location={$gLocation}";

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<!-- Breadcrumbs -->
<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo url(''); ?>"><?php echo $lang === 'fr' ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item"><a href="<?php echo url('events'); ?>"><?php echo $lang === 'fr' ? 'Événements' : 'Events'; ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo e($event['title']); ?></li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main Event View -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column: Details -->
            <div class="col-lg-8">
                <div class="rounded-4 overflow-hidden shadow-sm mb-4" style="max-height: 440px;">
                    <img src="<?php echo $imageUrl; ?>" 
                         alt="<?php echo attr($event['title']); ?>" 
                         class="w-100 h-100 object-fit-cover" 
                         style="object-fit: cover; max-height: 440px;">
                </div>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-primary px-3 py-2 rounded-pill">
                        <i class="bi bi-tag-fill me-1"></i> <?php echo e($event['status'] ?: 'Upcoming'); ?>
                    </span>
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i> <?php echo e($event['location'] ?: 'Rubavu, Rwanda'); ?>
                    </span>
                </div>

                <h1 class="display-5 fw-bold mb-4 text-dark"><?php echo e($event['title']); ?></h1>

                <div class="lead text-muted mb-4">
                    <?php echo nl2br(e($event['description'])); ?>
                </div>

                <hr class="my-5">

                <!-- Share & Calendar -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-4 bg-light rounded-4 border">
                    <div>
                        <h5 class="fw-bold mb-1"><?php echo $lang === 'fr' ? 'Enregistrez cet événement' : 'Save This Event'; ?></h5>
                        <p class="text-muted small mb-0"><?php echo $lang === 'fr' ? 'Ajoutez-le directement à votre agenda Google.' : 'Add it directly to your personal Google Calendar.'; ?></p>
                    </div>
                    <a href="<?php echo $googleCalendarUrl; ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-calendar-plus me-2"></i> <?php echo $lang === 'fr' ? 'Ajouter au Calendrier' : 'Add to Google Calendar'; ?>
                    </a>
                </div>
            </div>

            <!-- Right Column: Event Info Card & Registration -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-lg rounded-4 p-4 sticky-top" style="top: 2rem;">
                    <h4 class="fw-bold mb-4 border-bottom pb-3">
                        <i class="bi bi-info-circle text-primary me-2"></i><?php echo $lang === 'fr' ? 'Détails de l\'Événement' : 'Event Information'; ?>
                    </h4>

                    <div class="mb-4 d-flex align-items-start">
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3 me-3">
                            <i class="bi bi-calendar-event fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase"><?php echo $lang === 'fr' ? 'Date' : 'Date'; ?></div>
                            <div class="fw-bold text-dark"><?php echo $formattedDate; ?></div>
                        </div>
                    </div>

                    <div class="mb-4 d-flex align-items-start">
                        <div class="rounded-3 bg-success bg-opacity-10 text-success p-3 me-3">
                            <i class="bi bi-clock fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase"><?php echo $lang === 'fr' ? 'Horaire' : 'Time'; ?></div>
                            <div class="fw-bold text-dark">
                                <?php echo !empty($event['start_time']) ? date('g:i A', strtotime($event['start_time'])) : 'TBD'; ?>
                                <?php if (!empty($event['end_time'])): ?>
                                    <span> - <?php echo date('g:i A', strtotime($event['end_time'])); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 d-flex align-items-start">
                        <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-3 me-3">
                            <i class="bi bi-geo-alt fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase"><?php echo $lang === 'fr' ? 'Lieu' : 'Venue & Location'; ?></div>
                            <div class="fw-bold text-dark"><?php echo e($event['venue'] ?: 'VJN Center'); ?></div>
                            <div class="text-muted small"><?php echo e($event['location'] ?: 'Gisenyi, Rubavu District'); ?></div>
                        </div>
                    </div>

                    <div class="border-top pt-4">
                        <a href="<?php echo url('contact?subject=' . urlencode('Inquiry about event: ' . $event['title'])); ?>" class="btn btn-primary w-100 rounded-pill py-3 fw-bold mb-2">
                            <i class="bi bi-envelope-fill me-2"></i> <?php echo $lang === 'fr' ? 'S\'inscrire / Contacter' : 'Register / Inquire'; ?>
                        </a>
                        <a href="<?php echo url('events'); ?>" class="btn btn-outline-secondary w-100 rounded-pill py-2 small">
                            <i class="bi bi-arrow-left me-1"></i> <?php echo $lang === 'fr' ? 'Tous les événements' : 'Back to All Events'; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Event Photo Gallery (if albums exist) -->
<?php if (!empty($eventGallery)): ?>
<section class="py-5 bg-light border-top" id="event-gallery">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-bold small mb-1">
                    <i class="bi bi-camera-fill me-1"></i> <?php echo $lang === 'fr' ? 'GALERIE PHOTOS' : 'EVENT GALLERY'; ?>
                </span>
                <h3 class="h4 fw-bold text-dark mb-0"><?php echo $lang === 'fr' ? 'Photos de l\'Événement' : 'Event Photo Stories'; ?></h3>
            </div>
            <a href="<?php echo url('gallery'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                <?php echo $lang === 'fr' ? 'Toute la Galerie' : 'View Full Gallery'; ?> &rarr;
            </a>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <?php foreach ($eventGallery as $eg): 
                $egCover = !empty($eg['cover_url']) ? $eg['cover_url'] : asset('images/hero/youth-1280.jpg');
                $egUrl = url('gallery/' . $eg['slug']);
            ?>
            <div class="col">
                <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-white hover-shadow transition">
                    <a href="<?php echo $egUrl; ?>" class="d-block position-relative" style="aspect-ratio: 4/3; overflow: hidden; background: #0f172a;">
                        <img src="<?php echo $egCover; ?>" alt="<?php echo attr($eg['title']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy">
                        <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75 text-white rounded-pill px-2 py-1 small">
                            <i class="bi bi-images me-1"></i><?php echo (int)$eg['photo_count']; ?>
                        </span>
                    </a>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h6 class="fw-bold text-dark mb-1 lh-sm">
                            <a href="<?php echo $egUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo e(mb_strimwidth($eg['title'], 0, 55, '...')); ?>
                            </a>
                        </h6>
                        <div class="mt-auto pt-2 d-flex justify-content-between align-items-center small text-muted">
                            <span><?php echo !empty($eg['album_date']) ? date('M Y', strtotime($eg['album_date'])) : ''; ?></span>
                            <a href="<?php echo $egUrl; ?>" class="text-primary fw-semibold text-decoration-none">
                                <?php echo $lang === 'fr' ? 'Voir Photos' : 'View Photos'; ?> &rarr;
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

<?php
require_once INCLUDES_DIR . '/footer.php';
?>
