<?php
/**
 * Events Page (List)
 * Displays upcoming and past events with rich media and database integration
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = $lang === 'fr' ? 'Événements & Activités' : 'Events & Activities';
$pageDescription = $lang === 'fr'
    ? 'Découvrez nos événements, ateliers et activités pour les jeunes au Rwanda.'
    : 'Discover upcoming and past youth summits, vocational workshops, sports events, and community activities at Vision Jeunesse Nouvelle.';

// Fetch from database
$upcomingEvents = EventRepository::getUpcoming(20);
$pastEvents = EventRepository::getPast(20);

// Helper for Google Calendar Link
function getGoogleCalendarUrl($event) {
    $title = urlencode($event['title']);
    $details = urlencode(strip_tags($event['description'] ?? ''));
    $location = urlencode(($event['venue'] ? $event['venue'] . ', ' : '') . ($event['location'] ?? ''));
    $dateStr = str_replace('-', '', $event['event_date']);
    $startTimeStr = !empty($event['start_time']) ? str_replace(':', '', substr($event['start_time'], 0, 5)) . '00' : '090000';
    $endTimeStr = !empty($event['end_time']) ? str_replace(':', '', substr($event['end_time'], 0, 5)) . '00' : '170000';
    $dates = $dateStr . 'T' . $startTimeStr . '/' . $dateStr . 'T' . $endTimeStr;
    return "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$title}&dates={$dates}&details={$details}&location={$location}";
}

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('events', $pageTitle, $pageDescription);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';

// Editable copy — Admin → Pages → Events
$eventsHero = page_section('events', 'hero');
?>

<!-- Page Header Hero -->
<?php if (!page_section_hidden('events', 'hero')): ?>
<section class="bg-primary text-white py-5 position-relative overflow-hidden">
    <div class="container py-4 position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-semibold mb-3">
                    <i class="bi bi-calendar-event me-1"></i>
                    <?php echo $lang === 'fr'
                        ? e($eventsHero['eyebrow_fr'] ?? $eventsHero['eyebrow'] ?? 'Calendrier des Événements')
                        : e($eventsHero['eyebrow'] ?? 'Events Calendar'); ?>
                </span>
                <h1 class="display-4 fw-bold mb-3">
                    <?php echo $lang === 'fr'
                        ? e($eventsHero['heading_fr'] ?? $eventsHero['heading'] ?? 'Événements & Activités')
                        : e($eventsHero['heading'] ?? 'Events & Activities'); ?>
                </h1>
                <p class="lead text-white-50 mb-0">
                    <?php echo $lang === 'fr'
                        ? e($eventsHero['description_fr'] ?? $eventsHero['description'] ?? 'Rejoignez-nous pour des ateliers stimulants, des sommets de leadership et des célébrations communautaires.')
                        : e($eventsHero['description'] ?? 'Join us for empowering workshops, youth leadership summits, sports tournaments, and community gatherings.'); ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                <div class="d-inline-flex bg-white bg-opacity-10 backdrop-blur rounded-4 p-3 text-start border border-white border-opacity-25">
                    <div class="me-3">
                        <i class="bi bi-calendar2-check fs-1 text-warning"></i>
                    </div>
                    <div>
                        <div class="h3 fw-bold mb-0 text-white"><?php echo count($upcomingEvents); ?></div>
                        <div class="small text-white-50"><?php echo $lang === 'fr' ? 'Événements à Venir' : 'Upcoming Events'; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Filter Tabs -->
<section class="py-3 bg-light border-bottom sticky-top shadow-sm" style="top: 0; z-index: 1020;">
    <div class="container">
        <ul class="nav nav-pills" role="tablist">
            <li class="nav-item me-2" role="presentation">
                <button class="nav-link active rounded-pill px-4 fw-semibold" id="upcoming-tab" data-bs-toggle="pill" data-bs-target="#upcoming" type="button" role="tab">
                    <i class="bi bi-calendar-plus me-1"></i>
                    <?php echo $lang === 'fr' ? 'À Venir' : 'Upcoming Events'; ?>
                    <span class="badge bg-primary ms-1"><?php echo count($upcomingEvents); ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4 fw-semibold text-dark bg-white border" id="past-tab" data-bs-toggle="pill" data-bs-target="#past" type="button" role="tab">
                    <i class="bi bi-clock-history me-1"></i>
                    <?php echo $lang === 'fr' ? 'Événements Passés' : 'Past Events'; ?>
                    <span class="badge bg-secondary ms-1"><?php echo count($pastEvents); ?></span>
                </button>
            </li>
        </ul>
    </div>
</section>

<!-- Events Content -->
<section class="py-5 bg-light min-vh-50">
    <div class="container">
        <div class="tab-content">
            <!-- Upcoming Events Pane -->
            <div class="tab-pane fade show active" id="upcoming" role="tabpanel">
                <?php if (empty($upcomingEvents)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x display-1 text-muted"></i>
                        <h3 class="mt-3 text-secondary"><?php echo $lang === 'fr' ? 'Aucun événement à venir' : 'No upcoming events scheduled'; ?></h3>
                        <p class="text-muted"><?php echo $lang === 'fr' ? 'Restez à l\'écoute pour nos prochains programmes.' : 'Check back soon for new workshops and events.'; ?></p>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($upcomingEvents as $event): 
                            $dateObj = new DateTime($event['event_date']);
                            $month = $dateObj->format('M');
                            $day = $dateObj->format('d');
                            $year = $dateObj->format('Y');

                            $hasImage = !empty($event['featured_image']) && file_exists(PUBLIC_DIR . '/assets/images/events/' . $event['featured_image']);
                            $imageUrl = $hasImage 
                                ? asset('images/events/' . rawurlencode($event['featured_image']))
                                : asset('images/home/graduation.jpg');
                            
                            $detailUrl = url('events/' . ($event['slug'] ?: $event['id']));
                            $calUrl = getGoogleCalendarUrl($event);
                        ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-column hover-shadow transition">
                                <!-- Image with Date Badge Overlay -->
                                <div class="position-relative" style="height: 200px;">
                                    <img src="<?php echo $imageUrl; ?>" 
                                         alt="<?php echo attr($event['title']); ?>" 
                                         class="w-100 h-100 object-fit-cover"
                                         style="object-fit: cover;"
                                         loading="lazy">
                                    <div class="position-absolute top-0 start-0 m-3 bg-white text-dark rounded-3 text-center shadow px-3 py-1">
                                        <div class="text-uppercase fw-bold small text-primary" style="font-size: 0.75rem;"><?php echo $month; ?></div>
                                        <div class="h4 fw-bold mb-0 lh-1"><?php echo $day; ?></div>
                                    </div>
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <span class="badge bg-success rounded-pill px-3 py-1 shadow-sm">
                                            <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> Upcoming
                                        </span>
                                    </div>
                                </div>

                                <!-- Body -->
                                <div class="card-body d-flex flex-column p-4">
                                    <div class="text-muted small mb-2 d-flex align-items-center">
                                        <i class="bi bi-clock text-primary me-1"></i>
                                        <span><?php echo !empty($event['start_time']) ? date('g:i A', strtotime($event['start_time'])) : 'TBD'; ?></span>
                                        <?php if (!empty($event['end_time'])): ?>
                                            <span> - <?php echo date('g:i A', strtotime($event['end_time'])); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <h5 class="card-title fw-bold text-dark mb-2">
                                        <a href="<?php echo $detailUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                            <?php echo e($event['title']); ?>
                                        </a>
                                    </h5>

                                    <div class="text-muted small mb-3">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                        <span><?php echo e($event['venue'] ? $event['venue'] . ', ' . $event['location'] : ($event['location'] ?: 'Gisenyi, Rubavu')); ?></span>
                                    </div>

                                    <p class="card-text text-muted small flex-grow-1 line-clamp-3">
                                        <?php echo e(strip_tags($event['description'])); ?>
                                    </p>

                                    <!-- Action Buttons -->
                                    <div class="border-top pt-3 mt-3 d-flex align-items-center justify-content-between gap-2">
                                        <a href="<?php echo $detailUrl; ?>" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold flex-grow-1">
                                            <?php echo $lang === 'fr' ? 'Détails' : 'View Details'; ?>
                                            <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                        <a href="<?php echo $calUrl; ?>" target="_blank" rel="noopener noreferrer" 
                                           class="btn btn-outline-secondary btn-sm rounded-circle p-2 d-flex align-items-center justify-content-center" 
                                           title="<?php echo $lang === 'fr' ? 'Ajouter à Google Calendar' : 'Add to Google Calendar'; ?>"
                                           style="width: 34px; height: 34px;">
                                            <i class="bi bi-calendar-plus"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Past Events Pane -->
            <div class="tab-pane fade" id="past" role="tabpanel">
                <?php if (empty($pastEvents)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-clock-history display-1 text-muted"></i>
                        <h3 class="mt-3 text-secondary"><?php echo $lang === 'fr' ? 'Aucun événement passé' : 'No past events archived'; ?></h3>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($pastEvents as $event): 
                            $dateObj = new DateTime($event['event_date']);
                            $formattedDate = $dateObj->format('M d, Y');

                            $hasImage = !empty($event['featured_image']) && file_exists(PUBLIC_DIR . '/assets/images/events/' . $event['featured_image']);
                            $imageUrl = $hasImage 
                                ? asset('images/events/' . rawurlencode($event['featured_image']))
                                : asset('images/home/kids.JPG');
                            $detailUrl = url('events/' . ($event['slug'] ?: $event['id']));
                        ?>
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 hover-shadow transition">
                                <div class="row g-0 h-100">
                                    <div class="col-md-5 position-relative" style="min-height: 180px;">
                                        <img src="<?php echo $imageUrl; ?>" 
                                             alt="<?php echo attr($event['title']); ?>" 
                                             class="w-100 h-100 object-fit-cover"
                                             style="object-fit: cover; filter: grayscale(20%);"
                                             loading="lazy">
                                        <span class="badge bg-secondary position-absolute top-0 start-0 m-3 rounded-pill">
                                            Completed
                                        </span>
                                    </div>
                                    <div class="col-md-7 d-flex flex-column p-4">
                                        <div class="text-muted small mb-1">
                                            <i class="bi bi-calendar3 me-1 text-primary"></i> <?php echo $formattedDate; ?>
                                        </div>
                                        <h5 class="fw-bold mb-2">
                                            <a href="<?php echo $detailUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                                <?php echo e($event['title']); ?>
                                            </a>
                                        </h5>
                                        <div class="text-muted small mb-2">
                                            <i class="bi bi-geo-alt me-1 text-danger"></i> <?php echo e($event['location'] ?: 'Rubavu District'); ?>
                                        </div>
                                        <p class="text-muted small flex-grow-1 line-clamp-2 mb-3">
                                            <?php echo e(strip_tags($event['description'])); ?>
                                        </p>
                                        <div class="mt-auto">
                                            <a href="<?php echo $detailUrl; ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                <?php echo $lang === 'fr' ? 'Voir Récapitulatif' : 'Read Recap'; ?>
                                                <i class="bi bi-chevron-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
require_once INCLUDES_DIR . '/footer.php';
?>
