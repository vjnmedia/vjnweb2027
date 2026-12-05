<?php
/**
 * Home Page
 * Database-driven homepage featuring programs, latest news, upcoming events, and partner organizations
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

// Get current language
$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

// Tells header.php to load the hero stylesheet and skip the generic
// logo preload in favour of the hero's own above-the-fold image.
$pageHasHero = true;

$pageTitle = SITE_NAME . ' - ' . ($lang === 'fr' ? 'Autonomiser les jeunes pour un avenir meilleur au Rwanda' : 'Empowering Youth for a Better Future in Rwanda');
// Per-language default. An admin-entered SEO override (Admin → Pages → Home)
// still wins via resolvePageSeo(), but it is a single value shared by both
// languages, so leave it blank to keep these localized defaults.
$pageDescription = $lang === 'fr'
    ? 'Vision Jeunesse Nouvelle accompagne les jeunes Rwandais depuis 2002 à travers l\'éducation, la formation professionnelle, le sport, la paix, l\'autonomisation économique et la santé, dans le district de Rubavu.'
    : 'Vision Jeunesse Nouvelle has worked alongside young Rwandans since 2002 through education, vocational training, sport, peace building, economic empowerment and health in Rubavu District.';

// Dynamic database queries
$upcomingEvents = EventRepository::getUpcoming((int)getSetting('homepage_events_count', 3));
$featuredPartners = PartnerRepository::getFeatured(10);
$latestBlogs = NewsRepository::getPublished(1, (int)getSetting('homepage_news_count', 3));
$featuredStaff = class_exists('StaffRepository') ? StaffRepository::getFeatured((int)getSetting('homepage_staff_count', 6)) : [];
$recentGalleryAlbums = class_exists('GalleryRepository') ? GalleryRepository::getAllPublished(1, 4) : [];
$featuredPrograms = array_slice(ProgramRepository::getAllPublished(), 0, (int)getSetting('homepage_programs_count', 6));

// Editable copy — Admin → Pages → Home
$homeStats = page_section('home', 'stats');
$homeStatsRows = $homeStats ? PageSectionRepository::getStats($homeStats['_id']) : [];
$homeProgramsIntro = page_section('home', 'programs_intro');
$homeEventsIntro = page_section('home', 'events_intro');
$homeNewsIntro = page_section('home', 'news_intro');
$homeGalleryIntro = page_section('home', 'gallery_intro');
$homePartnersIntro = page_section('home', 'partners_intro');
$homeStaffIntro = page_section('home', 'staff_intro');
$homeCta = page_section('home', 'cta');

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots] = resolvePageSeo('home', $pageTitle, $pageDescription);
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<!-- Hero Slider (CMS-driven — Admin → Hero Slider) -->
<?php require_once INCLUDES_DIR . '/hero-slider.php'; ?>

<!-- Impact Stats Bar -->
<?php if (!page_section_hidden('home', 'stats')): ?>
<section class="py-4 bg-white border-bottom shadow-sm">
    <div class="container">
        <?php
        $homeStatsToShow = $homeStatsRows ?: [
            ['number' => '5+', 'label' => 'Core Focus Programs', 'label_fr' => 'Programmes principaux'],
            ['number' => '45+', 'label' => 'Staff & Trainers', 'label_fr' => 'Personnel et formateurs'],
            ['number' => '17+', 'label' => 'Partner Institutions', 'label_fr' => 'Partenaires et bailleurs'],
            ['number' => '20+', 'label' => 'Years of Community Service', 'label_fr' => "Années d'Impact"],
        ];
        $homeStatColors = ['primary', 'success', 'warning', 'info'];
        ?>
        <div class="row text-center g-4">
            <?php foreach ($homeStatsToShow as $i => $stat): ?>
            <div class="col-6 col-md-3">
                <div class="h2 fw-bold text-<?php echo $homeStatColors[$i % count($homeStatColors)]; ?> mb-1"><?php echo e($stat['number']); ?></div>
                <div class="small text-muted fw-semibold"><?php echo $lang === 'fr' ? e($stat['label_fr'] ?: $stat['label']) : e($stat['label']); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Featured Programs -->
<?php if (!page_section_hidden('home', 'programs_intro')): ?>
<section class="py-5 bg-light">
    <div class="container py-3">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                    <?php echo $lang === 'fr'
                        ? e($homeProgramsIntro['eyebrow_fr'] ?? $homeProgramsIntro['eyebrow'] ?? 'Programmes principaux')
                        : e($homeProgramsIntro['eyebrow'] ?? 'Core Programs'); ?>
                </span>
                <h2 class="display-5 fw-bold mb-2">
                    <?php echo $lang === 'fr'
                        ? e($homeProgramsIntro['heading_fr'] ?? $homeProgramsIntro['heading'] ?? 'Ce que nous faisons')
                        : e($homeProgramsIntro['heading'] ?? 'What We Do'); ?>
                </h2>
                <div class="lead text-muted mb-0">
                    <?php echo $lang === 'fr'
                        ? ($homeProgramsIntro['body_html_fr'] ?? $homeProgramsIntro['body_html'] ?? '<p>Cinq programmes majeurs plus Lamennais Media &amp; Studio comme entreprise sociale créative, favorisant l\'éducation, la santé, l\'autonomie économique, la paix et la culture.</p>')
                        : ($homeProgramsIntro['body_html'] ?? '<p>Five core programs plus Lamennais Media &amp; Studio as a creative social enterprise, tackling education, health, economic opportunity, peace, and culture.</p>'); ?>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('programs'); ?>" class="btn btn-outline-primary rounded-pill fw-semibold">
                    <?php echo $lang === 'fr' ? 'Voir tous les programmes' : 'View All Programs'; ?> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="row g-4" id="homeProgramsGrid">
            <?php
            $programColors = ['primary', 'success', 'danger', 'info', 'warning', 'dark'];
            foreach ($featuredPrograms as $pIndex => $p):
                $pImage = media_url($p['featured_image'] ?? '', 'images/programs/education/hero-group-photo.jpg');
                $pLink = url('programs/' . $p['slug']);
                $isMobileExtra = ($pIndex >= 3);
            ?>
                <div class="col-md-6 col-lg-4 <?php echo $isMobileExtra ? 'd-none d-md-block extra-program-card' : ''; ?>">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-shadow transition d-flex flex-column">
                        <div class="position-relative" style="height: 180px;">
                            <img src="<?php echo $pImage; ?>" alt="<?php echo attr($p['title']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy" onerror="this.onerror=null; this.src='<?php echo asset('images/programs/education/hero-group-photo.jpg'); ?>'">
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-<?php echo $programColors[$pIndex % count($programColors)]; ?> rounded-circle p-2 shadow">
                                    <i class="bi <?php echo e($p['icon'] ?: 'bi-star'); ?> fs-6"></i>
                                </span>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="fw-bold mb-2"><?php echo e($p['title']); ?></h5>
                            <p class="text-muted small flex-grow-1"><?php echo e($p['short_description'] ?? $p['subtitle'] ?? ''); ?></p>
                            <div class="mt-auto pt-2">
                                <a href="<?php echo $pLink; ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                    <?php echo $lang === 'fr' ? 'En savoir plus' : 'Learn More'; ?> <i class="bi bi-chevron-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Mobile Toggle / View All Programs Button (only when some cards are hidden) -->
        <?php
        $programCount = count($featuredPrograms);
        $viewAllLabel = $lang === 'fr' ? "Voir les {$programCount} programmes" : "View All {$programCount} Programs";
        ?>
        <?php if ($programCount > 3): ?>
        <div class="text-center d-md-none mt-4">
            <button type="button" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold shadow-sm" id="toggleAllProgramsBtn" onclick="document.querySelectorAll('.extra-program-card').forEach(function(el){ el.classList.toggle('d-none'); }); this.innerHTML = this.innerHTML.indexOf('chevron-down') !== -1 ? '<?php echo $lang === 'fr' ? 'Voir moins' : 'Show Fewer'; ?> <i class=\'bi bi-chevron-up ms-1\'></i>' : '<?php echo $viewAllLabel; ?> <i class=\'bi bi-chevron-down ms-1\'></i>';">
                <?php echo $viewAllLabel; ?> <i class="bi bi-chevron-down ms-1"></i>
            </button>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- Upcoming Events Section (Dynamic - only shown if upcoming events exist) -->
<?php if (!empty($upcomingEvents) && !page_section_hidden('home', 'events_intro')): ?>
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-calendar-event me-1"></i>
                    <?php echo $lang === 'fr'
                        ? e($homeEventsIntro['eyebrow_fr'] ?? $homeEventsIntro['eyebrow'] ?? 'Agenda')
                        : e($homeEventsIntro['eyebrow'] ?? 'Event Calendar'); ?>
                </span>
                <h2 class="display-5 fw-bold mb-2">
                    <?php echo $lang === 'fr'
                        ? e($homeEventsIntro['heading_fr'] ?? $homeEventsIntro['heading'] ?? 'Événements à venir')
                        : e($homeEventsIntro['heading'] ?? 'Upcoming Events & Workshops'); ?>
                </h2>
                <div class="lead text-muted mb-0">
                    <?php echo $lang === 'fr'
                        ? ($homeEventsIntro['body_html_fr'] ?? $homeEventsIntro['body_html'] ?? '<p>Participez à nos prochains sommets, ateliers de formation et célébrations.</p>')
                        : ($homeEventsIntro['body_html'] ?? '<p>Join our latest community seminars, vocational workshops, and youth leadership events.</p>'); ?>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('events'); ?>" class="btn btn-primary rounded-pill fw-semibold">
                    <?php echo $lang === 'fr' ? 'Tous les événements' : 'Full Event Calendar'; ?> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <?php if (!empty($upcomingEvents)): ?>
            <div class="row g-4">
                <?php foreach ($upcomingEvents as $ev): 
                    $dateObj = new DateTime($ev['event_date']);
                    $hasImage = !empty($ev['featured_image']) && file_exists(PUBLIC_DIR . '/assets/images/events/' . $ev['featured_image']);
                    $imageUrl = $hasImage 
                        ? asset('images/events/' . rawurlencode($ev['featured_image']))
                        : asset('images/home/graduation.jpg');
                    $detailUrl = url('events/' . ($ev['slug'] ?: $ev['id']));
                ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden d-flex flex-column hover-shadow transition">
                            <div class="position-relative" style="height: 190px;">
                                <img src="<?php echo $imageUrl; ?>" alt="<?php echo attr($ev['title']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy" onerror="this.onerror=null; this.src='<?php echo asset('images/home/graduation.jpg'); ?>'">
                                <div class="position-absolute top-0 start-0 m-3 bg-white text-dark rounded-3 px-3 py-1 text-center shadow">
                                    <div class="small fw-bold text-primary text-uppercase"><?php echo e(localizedDate($ev['event_date'], 'month', $lang)); ?></div>
                                    <div class="h4 fw-bold mb-0 lh-1"><?php echo $dateObj->format('d'); ?></div>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <div class="text-muted small mb-2">
                                    <i class="bi bi-clock me-1 text-primary"></i>
                                    <?php echo !empty($ev['start_time']) ? e(localizedTime($ev['start_time'], $lang)) : ($lang === 'fr' ? 'À confirmer' : 'TBD'); ?>
                                </div>
                                <h5 class="fw-bold mb-2">
                                    <a href="<?php echo $detailUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                        <?php echo e($ev['title']); ?>
                                    </a>
                                </h5>
                                <div class="text-muted small mb-3">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                    <?php echo e($ev['venue'] ?: ($ev['location'] ?: 'Gisenyi, Rubavu')); ?>
                                </div>
                                <p class="card-text text-muted small flex-grow-1 line-clamp-2">
                                    <?php echo e(strip_tags($ev['description'])); ?>
                                </p>
                                <div class="mt-auto pt-3 border-top">
                                    <a href="<?php echo $detailUrl; ?>" class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-semibold">
                                        <?php echo $lang === 'fr' ? 'Détails et inscription' : 'View Details & RSVP'; ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- Latest News / Stories Section -->
<?php if (!page_section_hidden('home', 'news_intro')): ?>
<section class="py-5 bg-light">
    <div class="container py-3">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-newspaper me-1"></i>
                    <?php echo $lang === 'fr'
                        ? e($homeNewsIntro['eyebrow_fr'] ?? $homeNewsIntro['eyebrow'] ?? 'Dernières nouvelles')
                        : e($homeNewsIntro['eyebrow'] ?? 'Latest Updates'); ?>
                </span>
                <h2 class="display-5 fw-bold mb-2">
                    <?php echo $lang === 'fr'
                        ? e($homeNewsIntro['heading_fr'] ?? $homeNewsIntro['heading'] ?? "Actualités et histoires d'impact")
                        : e($homeNewsIntro['heading'] ?? 'News & Impact Stories'); ?>
                </h2>
                <div class="lead text-muted mb-0">
                    <?php echo $lang === 'fr'
                        ? ($homeNewsIntro['body_html_fr'] ?? $homeNewsIntro['body_html'] ?? '<p>Découvrez nos dernières avancées, les diplômes remis à nos jeunes et les histoires de nos communautés.</p>')
                        : ($homeNewsIntro['body_html'] ?? '<p>Read about our latest milestones, graduations and community stories.</p>'); ?>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('news'); ?>" class="btn btn-outline-primary rounded-pill fw-semibold">
                    <?php echo $lang === 'fr' ? 'Toutes les actualités' : 'Browse All News'; ?> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <?php if (!empty($latestBlogs)): ?>
        <div class="row g-4">
            <?php foreach ($latestBlogs as $article):
                $articleImg = media_url($article['featured_image'] ?: 'assets/images/home-slider/FrLp7bNWIAEhxTe.jpeg');
                $articleUrl = url('news/' . $article['slug']);
                $articleExcerpt = $article['excerpt'] ? strip_tags($article['excerpt']) : substr(strip_tags($article['content']), 0, 140) . '...';
            ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-shadow transition">
                    <img src="<?php echo $articleImg; ?>" alt="<?php echo attr($article['title']); ?>" class="w-100" style="height: 180px; object-fit: cover;" loading="lazy" onerror="this.onerror=null; this.src='<?php echo asset('images/hero/youth-1280.jpg'); ?>'">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <?php if (!empty($article['category_name'])): ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary"><?php echo e($article['category_name']); ?></span>
                            <?php else: ?>
                                <span></span>
                            <?php endif; ?>
                            <span class="text-muted small">
                                <i class="bi bi-calendar3 me-1"></i>
                                <?php 
                                    $rawDate = !empty($article['published_at']) && $article['published_at'] !== '0000-00-00 00:00:00' 
                                        ? $article['published_at'] 
                                        : $article['created_at'];
                                    echo e(localizedDate($rawDate, 'short', $lang));
                                ?>
                            </span>
                        </div>
                        <h5 class="fw-bold mb-2">
                            <a href="<?php echo $articleUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo e($article['title']); ?>
                            </a>
                        </h5>
                        <p class="text-muted small flex-grow-1"><?php echo e($articleExcerpt); ?></p>
                        <div class="pt-2 mt-auto border-top">
                            <a href="<?php echo $articleUrl; ?>" class="text-primary fw-semibold small text-decoration-none d-inline-flex align-items-center">
                                <?php echo $lang === 'fr' ? 'Lire l\'article' : 'Read Article'; ?> <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
            <div class="text-center py-4 text-muted">
                <p><?php echo $lang === 'fr' ? 'Aucun article publié pour le moment.' : 'No articles published yet.'; ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ========================================================================= -->
<!-- VISUAL STORIES / GALLERY HIGHLIGHT (CMS-DRIVEN) -->
<!-- ========================================================================= -->
<?php if (!empty($recentGalleryAlbums) && !page_section_hidden('home', 'gallery_intro')): ?>
<section class="py-5 bg-white border-top">
    <div class="container py-3">
        <div class="row align-items-end justify-content-between mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-camera-fill me-1"></i>
                    <?php echo $lang === 'fr'
                        ? e($homeGalleryIntro['eyebrow_fr'] ?? $homeGalleryIntro['eyebrow'] ?? 'Récits en images')
                        : e($homeGalleryIntro['eyebrow'] ?? 'Stories in Pictures'); ?>
                </span>
                <h2 class="display-6 fw-bold mb-2">
                    <?php echo $lang === 'fr'
                        ? e($homeGalleryIntro['heading_fr'] ?? $homeGalleryIntro['heading'] ?? "Moments d'impact sur le terrain")
                        : e($homeGalleryIntro['heading'] ?? 'Moments from Our Field Initiatives'); ?>
                </h2>
                <div class="lead text-muted mb-0">
                    <?php echo $lang === 'fr'
                        ? ($homeGalleryIntro['body_html_fr'] ?? $homeGalleryIntro['body_html'] ?? '<p>Découvrez en images la transformation des jeunes et de nos communautés à travers le Rwanda.</p>')
                        : ($homeGalleryIntro['body_html'] ?? '<p>Explore photographic journeys of young people mastering skills, creating peace, and building futures.</p>'); ?>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('gallery'); ?>" class="btn btn-outline-primary rounded-pill fw-semibold px-4">
                    <?php echo $lang === 'fr' ? 'Explorer toute la galerie' : 'Explore Full Gallery'; ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($recentGalleryAlbums as $gal): 
                $fallbackCover = asset('images/hero/youth-1280.jpg');
                $gCover = !empty($gal['cover_thumbnail'])
                    ? media_url($gal['cover_thumbnail'], 'images/hero/youth-1280.jpg')
                    : (!empty($gal['cover_url']) ? media_url($gal['cover_url'], 'images/hero/youth-1280.jpg') : $fallbackCover);
                $gUrl = url('gallery/' . $gal['slug']);
                $gDate = !empty($gal['album_date']) ? localizedDate($gal['album_date'], 'month_year', $lang) : '';
            ?>
            <div class="col-6 col-md-3">
                <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-light transition hover-shadow">
                    <a href="<?php echo $gUrl; ?>" class="d-block position-relative" style="aspect-ratio: 4/3; overflow: hidden; background: #e2e8f0;">
                        <img src="<?php echo $gCover; ?>"
                             alt="<?php echo attr($gal['title']); ?>"
                             class="w-100 h-100 object-fit-cover"
                             loading="lazy"
                             onerror="this.onerror=null; this.src='<?php echo $fallbackCover; ?>'">
                        <?php if (!empty($gal['category'])): ?>
                            <span class="position-absolute top-0 start-0 m-2 badge bg-white text-dark shadow-sm rounded-pill px-2 py-1 small"><?php echo e($gal['category']); ?></span>
                        <?php endif; ?>
                        <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75 text-white rounded-pill px-2 py-1 small">
                            <i class="bi bi-images me-1"></i><?php echo (int)$gal['photo_count']; ?>
                        </span>
                    </a>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h6 class="fw-bold text-dark mb-1 lh-sm">
                            <a href="<?php echo $gUrl; ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo e(mb_strimwidth($gal['title'], 0, 55, '...')); ?>
                            </a>
                        </h6>
                        <div class="mt-auto pt-2 d-flex justify-content-between align-items-center small text-muted">
                            <span><?php echo $gDate; ?></span>
                            <a href="<?php echo $gUrl; ?>" class="text-primary fw-semibold text-decoration-none">
                                <?php echo $lang === 'fr' ? 'Voir' : 'View'; ?> &rarr;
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

<!-- Partners Section (Dynamic Logos) -->
<?php if (!page_section_hidden('home', 'partners_intro')): ?>
<section class="py-5 bg-white border-top">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                <?php echo $lang === 'fr'
                    ? e($homePartnersIntro['eyebrow_fr'] ?? $homePartnersIntro['eyebrow'] ?? 'Nos bailleurs et partenaires')
                    : e($homePartnersIntro['eyebrow'] ?? 'Our Institutional Partners'); ?>
            </span>
            <h2 class="display-6 fw-bold mb-2">
                <?php echo $lang === 'fr'
                    ? e($homePartnersIntro['heading_fr'] ?? $homePartnersIntro['heading'] ?? 'Ils nous font confiance')
                    : e($homePartnersIntro['heading'] ?? 'Supported by Leading Organizations'); ?>
            </h2>
            <div class="text-muted">
                <?php echo $lang === 'fr'
                    ? ($homePartnersIntro['body_html_fr'] ?? $homePartnersIntro['body_html'] ?? '<p>Nous travaillons avec des partenaires nationaux et internationaux pour un impact pérenne.</p>')
                    : ($homePartnersIntro['body_html'] ?? '<p>We collaborate with national and global partners committed to sustainable youth development.</p>'); ?>
            </div>
        </div>

        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4 align-items-center justify-content-center">
            <?php foreach ($featuredPartners as $pt): 
                $hasLogo = !empty($pt['logo']) && file_exists(PUBLIC_DIR . '/assets/images/partners/' . $pt['logo']);
                $logoUrl = $hasLogo ? asset('images/partners/' . rawurlencode($pt['logo'])) : null;
            ?>
                <div class="col text-center">
                    <a href="<?php echo url('partners'); ?>" class="d-block p-3 rounded-4 bg-light border hover-shadow transition text-decoration-none" style="height: 110px; display: flex; align-items: center; justify-content: center;">
                        <?php if ($hasLogo): ?>
                            <img src="<?php echo $logoUrl; ?>" alt="<?php echo attr($pt['name']); ?>" style="max-height: 65px; max-width: 100%; object-fit: contain;">
                        <?php else: ?>
                            <span class="small fw-bold text-dark"><?php echo e($pt['name']); ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="<?php echo url('partners'); ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                <?php echo $lang === 'fr' ? 'Voir tous les partenaires et bailleurs' : 'Explore All Partners & Donors'; ?>
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Meet Our Team (featured staff only — never the whole directory) -->
<?php if (!empty($featuredStaff) && !page_section_hidden('home', 'staff_intro')): ?>
<section class="py-5 bg-light border-top">
    <div class="container py-3">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-people-fill me-1"></i>
                    <?php echo $isFr
                        ? e($homeStaffIntro['eyebrow_fr'] ?? $homeStaffIntro['eyebrow'] ?? 'Notre équipe')
                        : e($homeStaffIntro['eyebrow'] ?? 'Meet Our Team'); ?>
                </span>
                <h2 class="display-6 fw-bold mb-2">
                    <?php echo $isFr
                        ? e($homeStaffIntro['heading_fr'] ?? $homeStaffIntro['heading'] ?? 'Les personnes derrière Vision Jeunesse Nouvelle')
                        : e($homeStaffIntro['heading'] ?? 'The People Behind Vision Jeunesse Nouvelle'); ?>
                </h2>
                <div class="text-muted mb-0">
                    <?php echo $isFr
                        ? ($homeStaffIntro['body_html_fr'] ?? $homeStaffIntro['body_html'] ?? '<p>Une équipe engagée au service des jeunes et des communautés.</p>')
                        : ($homeStaffIntro['body_html'] ?? '<p>A committed team working alongside young people and communities.</p>'); ?>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('staff'); ?>" class="btn btn-outline-primary rounded-pill fw-semibold">
                    <?php echo $isFr ? 'Voir toute l\'équipe' : 'Meet the Full Team'; ?> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($featuredStaff as $member):
                $memberPhoto = staffPhotoUrl($member['photo']);
            ?>
            <div class="col-6 col-md-4 col-lg-2 text-center">
                <a href="<?php echo url('staff/' . $member['slug']); ?>" class="text-decoration-none">
                    <div class="rounded-circle mx-auto mb-2 overflow-hidden bg-white shadow-sm" style="width: 110px; height: 110px;">
                        <?php if ($memberPhoto): ?>
                            <img src="<?php echo attr($memberPhoto); ?>" alt="<?php echo attr($member['full_name']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling ? this.nextElementSibling.style.display='flex' : null;">
                        <?php else: ?>
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-primary fw-bold fs-3"><?php echo e(mb_strtoupper(mb_substr($member['full_name'], 0, 1))); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="fw-semibold text-dark small"><?php echo e($member['full_name']); ?></div>
                    <?php if (!empty($member['position_title'])): ?><div class="text-muted" style="font-size: 12px;"><?php echo e($member['position_title']); ?></div><?php endif; ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Call to Action Banner -->
<?php if (!page_section_hidden('home', 'cta')): ?>
<section class="py-5 bg-primary text-white position-relative overflow-hidden">
    <div class="container position-relative py-3" style="z-index: 2;">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h2 class="display-5 fw-bold mb-2">
                    <?php echo $lang === 'fr'
                        ? e($homeCta['heading_fr'] ?? $homeCta['heading'] ?? 'Soutenez la jeunesse rwandaise')
                        : e($homeCta['heading'] ?? 'Support Rwandan Youth Today'); ?>
                </h2>
                <p class="lead text-white-50 mb-0">
                    <?php echo $lang === 'fr'
                        ? e($homeCta['description_fr'] ?? $homeCta['description'] ?? "Votre don finance directement des bourses de formation professionnelle, des kits de démarrage pour les diplômés et la santé des jeunes.")
                        : e($homeCta['description'] ?? 'Your donation directly funds vocational scholarships, starter toolkits for graduates, and youth healthcare.'); ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?php echo url($homeCta['primary_url'] ?? 'donate'); ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-5 py-3 shadow">
                    <i class="bi bi-heart-fill text-danger me-1"></i>
                    <?php echo $lang === 'fr'
                        ? e($homeCta['primary_text_fr'] ?? $homeCta['primary_text'] ?? 'Faire un don')
                        : e($homeCta['primary_text'] ?? 'Make a Donation'); ?>
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
require_once INCLUDES_DIR . '/footer.php';
?>
