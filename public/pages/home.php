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

$pageTitle = SITE_NAME . ' - ' . ($lang === 'fr' ? 'Autonomiser les jeunes pour un avenir meilleur' : 'Empowering Youth for a Better Future in Rwanda');
$pageDescription = SITE_DESCRIPTION;

// Dynamic database queries
$upcomingEvents = EventRepository::getUpcoming(3);
$featuredPartners = PartnerRepository::getFeatured(10);
$newsRepo = new NewsRepository();
$latestBlogs = $newsRepo->getPublished(1, 3);
$featuredStaff = class_exists('StaffRepository') ? StaffRepository::getFeatured(6) : [];
$recentGalleryAlbums = class_exists('GalleryRepository') ? GalleryRepository::getAllPublished(1, 4) : [];

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<!-- Hero Slider (CMS-driven — Admin → Hero Slider) -->
<?php require_once INCLUDES_DIR . '/hero-slider.php'; ?>

<!-- Impact Stats Bar -->
<section class="py-4 bg-white border-bottom shadow-sm">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3">
                <div class="h2 fw-bold text-primary mb-1">5+</div>
                <div class="small text-muted fw-semibold"><?php echo $lang === 'fr' ? 'Piliers d\'Intervention' : 'Core Focus Programs'; ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="h2 fw-bold text-success mb-1">45+</div>
                <div class="small text-muted fw-semibold"><?php echo $lang === 'fr' ? 'Personnel & Formateurs' : 'Staff & Trainers'; ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="h2 fw-bold text-warning mb-1">17+</div>
                <div class="small text-muted fw-semibold"><?php echo $lang === 'fr' ? 'Partenaires & Bailleurs' : 'Partner Institutions'; ?></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="h2 fw-bold text-info mb-1">20+</div>
                <div class="small text-muted fw-semibold"><?php echo $lang === 'fr' ? 'Années d\'Impact' : 'Years of Community Service'; ?></div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Programs -->
<section class="py-5 bg-light">
    <div class="container py-3">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                    <?php echo $lang === 'fr' ? 'Champs d\'Action' : 'Core Programs'; ?>
                </span>
                <h2 class="display-5 fw-bold mb-2">
                    <?php echo $lang === 'fr' ? 'Nos Domaines d\'Intervention' : 'What We Do'; ?>
                </h2>
                <p class="lead text-muted mb-0">
                    <?php echo $lang === 'fr'
                        ? 'Des programmes intégrés conçus pour répondre aux défis multidimensionnels des jeunes.'
                        : 'Integrated initiatives tackling education, health, economic opportunity, peace, and culture.'; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('programs'); ?>" class="btn btn-outline-primary rounded-pill fw-semibold">
                    <?php echo $lang === 'fr' ? 'Voir tous les programmes' : 'View All Programs'; ?> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php
            $programsList = [
                [
                    'name' => 'Education & Vocational Training',
                    'name_fr' => 'Éducation & Formation Professionnelle',
                    'desc' => 'Tailoring, automobile mechanics, welding, beauty, and culinary arts at VJN Technical Vocational Center.',
                    'desc_fr' => 'Couture, mécanique automobile, soudure, esthétique et arts culinaires au Centre Professionnel VJN.',
                    'icon' => 'tools',
                    'color' => 'primary',
                    'link' => url('programs'),
                    'image' => asset('images/programs/education/hero-group-photo.jpg')
                ],
                [
                    'name' => 'Economic Empowerment & Entrepreneurship',
                    'name_fr' => 'Autonomisation Économique',
                    'desc' => 'Seed funding, cooperative mentorship, financial literacy, and startup incubation for youth and teen mothers.',
                    'desc_fr' => 'Micro-financement, encadrement des coopératives, éducation financière et incubation pour les jeunes mères.',
                    'icon' => 'cash-coin',
                    'color' => 'success',
                    'link' => url('programs'),
                    'image' => asset('images/programs/economic/Gh-xLWqWAAAmBDa.jpg')
                ],
                [
                    'name' => 'Health & Psychosocial Support',
                    'name_fr' => 'Santé & Soutien Psychosocial',
                    'desc' => 'Adolescent reproductive health, nutrition education, mental counseling, and community wellness clinics.',
                    'desc_fr' => 'Santé sexuelle et reproductive des adolescents, nutrition, conseil psychologique et cliniques de santé.',
                    'icon' => 'heart-pulse-fill',
                    'color' => 'danger',
                    'link' => url('programs'),
                    'image' => asset('images/programs/health/IMG_5140.JPG')
                ],
                [
                    'name' => 'Peacebuilding & Social Cohesion',
                    'name_fr' => 'Consolidation de la Paix & Cohésion',
                    'desc' => 'Inter-community dialogue, youth conflict resolution workshops, and regional cross-border peace forums.',
                    'desc_fr' => 'Dialogue intercommunautaire, ateliers de résolution pacifique des conflits et forums transfrontaliers.',
                    'icon' => 'peace-fill',
                    'color' => 'info',
                    'link' => url('programs'),
                    'image' => asset('images/programs/peace/IMG_9084.JPG')
                ],
                [
                    'name' => 'Sports, Culture & Arts',
                    'name_fr' => 'Sport, Culture & Arts',
                    'desc' => 'VJN Football Club, Karate Academy, music studio production, traditional dance troupes, and art studios.',
                    'desc_fr' => 'VJN FC, Académie de Karaté, studio d\'enregistrement Lamennais, troupes de danse et ateliers artistiques.',
                    'icon' => 'trophy-fill',
                    'color' => 'warning',
                    'link' => url('programs'),
                    'image' => asset('images/programs/sport/GqE-RSwWkAEVncq.jpg')
                ],
                [
                    'name' => 'Lamennais Media & Studio',
                    'name_fr' => 'Lamennais Média & Production',
                    'desc' => 'Professional audio recording, video production, photography, and digital marketing training for creative youth.',
                    'desc_fr' => 'Enregistrement audio professionnel, production vidéo, photographie et formation au multimédia.',
                    'icon' => 'mic-fill',
                    'color' => 'dark',
                    'link' => url('programs'),
                    'image' => asset('images/home/IMG_0852.jpg')
                ]
            ];

            foreach ($programsList as $p): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-shadow transition d-flex flex-column">
                        <div class="position-relative" style="height: 180px;">
                            <img src="<?php echo $p['image']; ?>" alt="<?php echo attr($p['name']); ?>" class="w-100 h-100 object-fit-cover">
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-<?php echo $p['color']; ?> rounded-circle p-2 shadow">
                                    <i class="bi bi-<?php echo $p['icon']; ?> fs-6"></i>
                                </span>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="fw-bold mb-2"><?php echo $lang === 'fr' ? $p['name_fr'] : $p['name']; ?></h5>
                            <p class="text-muted small flex-grow-1"><?php echo $lang === 'fr' ? $p['desc_fr'] : $p['desc']; ?></p>
                            <div class="mt-auto pt-2">
                                <a href="<?php echo $p['link']; ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                                    <?php echo $lang === 'fr' ? 'En savoir plus' : 'Learn More'; ?> <i class="bi bi-chevron-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Upcoming Events Section (Dynamic) -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-calendar-event me-1"></i> <?php echo $lang === 'fr' ? 'Agenda' : 'Event Calendar'; ?>
                </span>
                <h2 class="display-5 fw-bold mb-2">
                    <?php echo $lang === 'fr' ? 'Événements à Venir' : 'Upcoming Events & Workshops'; ?>
                </h2>
                <p class="lead text-muted mb-0">
                    <?php echo $lang === 'fr'
                        ? 'Participez à nos prochains sommets, ateliers de formation et célébrations.'
                        : 'Join our latest community seminars, vocational workshops, and youth leadership events.'; ?>
                </p>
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
                                <img src="<?php echo $imageUrl; ?>" alt="<?php echo attr($ev['title']); ?>" class="w-100 h-100 object-fit-cover">
                                <div class="position-absolute top-0 start-0 m-3 bg-white text-dark rounded-3 px-3 py-1 text-center shadow">
                                    <div class="small fw-bold text-primary text-uppercase"><?php echo $dateObj->format('M'); ?></div>
                                    <div class="h4 fw-bold mb-0 lh-1"><?php echo $dateObj->format('d'); ?></div>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <div class="text-muted small mb-2">
                                    <i class="bi bi-clock me-1 text-primary"></i>
                                    <?php echo !empty($ev['start_time']) ? date('g:i A', strtotime($ev['start_time'])) : 'TBD'; ?>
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
                                        <?php echo $lang === 'fr' ? 'Détails & Inscription' : 'View Details & RSVP'; ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-4 text-muted">
                <p><?php echo $lang === 'fr' ? 'Aucun événement à venir pour le moment.' : 'No upcoming events currently scheduled.'; ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Latest News / Stories Section -->
<section class="py-5 bg-light">
    <div class="container py-3">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-newspaper me-1"></i> <?php echo $lang === 'fr' ? 'Nouvelles' : 'Latest Updates'; ?>
                </span>
                <h2 class="display-5 fw-bold mb-2">
                    <?php echo $lang === 'fr' ? 'Actualités & Histoires d\'Impact' : 'News & Impact Stories'; ?>
                </h2>
                <p class="lead text-muted mb-0">
                    <?php echo $lang === 'fr'
                        ? 'Découvrez les histoires inspirantes de nos jeunes diplômés et bénéficiaires.'
                        : 'Read about our latest milestones, student graduation success, and community stories.'; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('news'); ?>" class="btn btn-outline-primary rounded-pill fw-semibold">
                    <?php echo $lang === 'fr' ? 'Toutes les actualités' : 'Browse All News'; ?> <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-shadow transition">
                    <img src="<?php echo asset('images/home/graduation.jpg'); ?>" alt="Graduation" class="w-100" style="height: 180px; object-fit: cover;">
                    <div class="card-body p-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-2">Education</span>
                        <h5 class="fw-bold mb-2">
                            <a href="<?php echo url('news'); ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo $lang === 'fr' ? 'Cérémonie de remise des diplômes VTC 2026' : '100+ Youth Graduate from VJN Technical College'; ?>
                            </a>
                        </h5>
                        <p class="text-muted small">
                            <?php echo $lang === 'fr' ? 'Célébration des nouveaux diplômés prêts pour le marché du travail.' : 'Celebrating certified graduates entering the Rwandan job market in technical trades.'; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-shadow transition">
                    <img src="<?php echo asset('images/home/mechanics.JPG'); ?>" alt="Mechanics" class="w-100" style="height: 180px; object-fit: cover;">
                    <div class="card-body p-4">
                        <span class="badge bg-success bg-opacity-10 text-success mb-2">Vocational</span>
                        <h5 class="fw-bold mb-2">
                            <a href="<?php echo url('news'); ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo $lang === 'fr' ? 'Atelier de Mécanique Automobile Avancée' : 'Modern Auto-Mechanics & Welding Innovations'; ?>
                            </a>
                        </h5>
                        <p class="text-muted small">
                            <?php echo $lang === 'fr' ? 'Nouveaux équipements techniques pour former les jeunes aux métiers d\'avenir.' : 'Equipping youth with modern diagnostic tools and hands-on mechanical training.'; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-shadow transition">
                    <img src="<?php echo asset('images/home/kids sweemer.jpg'); ?>" alt="Peace" class="w-100" style="height: 180px; object-fit: cover;">
                    <div class="card-body p-4">
                        <span class="badge bg-info bg-opacity-10 text-info mb-2">Peace & Sports</span>
                        <h5 class="fw-bold mb-2">
                            <a href="<?php echo url('news'); ?>" class="text-dark text-decoration-none hover-primary">
                                <?php echo $lang === 'fr' ? 'Tournoi Sportif pour la Paix & Cohésion' : 'Youth Swimming & Sports Tournament for Peace'; ?>
                            </a>
                        </h5>
                        <p class="text-muted small">
                            <?php echo $lang === 'fr' ? 'Le sport comme vecteur de réconciliation et de dialogue chez les jeunes.' : 'Using athletic programs to foster friendship, teamwork, and social cohesion in Rubavu.'; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- VISUAL STORIES / GALLERY HIGHLIGHT (CMS-DRIVEN) -->
<!-- ========================================================================= -->
<?php if (!empty($recentGalleryAlbums)): ?>
<section class="py-5 bg-white border-top">
    <div class="container py-3">
        <div class="row align-items-end justify-content-between mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-camera-fill me-1"></i> <?php echo $lang === 'fr' ? 'Récits en Images' : 'Stories in Pictures'; ?>
                </span>
                <h2 class="display-6 fw-bold mb-2">
                    <?php echo $lang === 'fr' ? 'Moments d\'Impact sur le Terrain' : 'Moments from Our Field Initiatives'; ?>
                </h2>
                <p class="lead text-muted mb-0">
                    <?php echo $lang === 'fr'
                        ? 'Découvrez en images la transformation des jeunes et de nos communautés à travers le Rwanda.'
                        : 'Explore photographic journeys of young people mastering skills, creating peace, and building futures.'; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('gallery'); ?>" class="btn btn-outline-primary rounded-pill fw-semibold px-4">
                    <?php echo $lang === 'fr' ? 'Explorer Toute la Galerie' : 'Explore Full Gallery'; ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($recentGalleryAlbums as $gal): 
                $gCover = !empty($gal['cover_url']) ? $gal['cover_url'] : asset('images/hero/youth-1280.jpg');
                $gUrl = url('gallery/' . $gal['slug']);
                $gDate = !empty($gal['album_date']) ? date('M Y', strtotime($gal['album_date'])) : '';
            ?>
            <div class="col-6 col-md-3">
                <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-light transition hover-shadow">
                    <a href="<?php echo $gUrl; ?>" class="d-block position-relative" style="aspect-ratio: 4/3; overflow: hidden; background: #0f172a;">
                        <img src="<?php echo $gCover; ?>" alt="<?php echo attr($gal['title']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy">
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
<section class="py-5 bg-white border-top">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                <?php echo $lang === 'fr' ? 'Nos Bailleurs & Partenaires' : 'Our Institutional Partners'; ?>
            </span>
            <h2 class="display-6 fw-bold mb-2">
                <?php echo $lang === 'fr' ? 'Ils Nous Font Confiance' : 'Supported by Leading Organizations'; ?>
            </h2>
            <p class="text-muted">
                <?php echo $lang === 'fr'
                    ? 'Nous travaillons avec des partenaires nationaux et internationaux pour un impact pérenne.'
                    : 'We collaborate with national and global partners committed to sustainable youth development.'; ?>
            </p>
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
                <?php echo $lang === 'fr' ? 'Voir tous les partenaires' : 'Explore All Partners & Donors'; ?>
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- Meet Our Team (featured staff only — never the whole directory) -->
<?php if (!empty($featuredStaff)): ?>
<section class="py-5 bg-light border-top">
    <div class="container py-3">
        <div class="row align-items-end mb-5">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-2">
                    <i class="bi bi-people-fill me-1"></i> <?php echo $isFr ? 'Notre Équipe' : 'Meet Our Team'; ?>
                </span>
                <h2 class="display-6 fw-bold mb-2"><?php echo $isFr ? 'Les Personnes Derrière Vision Jeunesse Nouvelle' : 'The People Behind Vision Jeunesse Nouvelle'; ?></h2>
                <p class="text-muted mb-0"><?php echo $isFr ? 'Une équipe engagée au service des jeunes et des communautés.' : 'A committed team working alongside young people and communities.'; ?></p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="<?php echo url('staff'); ?>" class="btn btn-outline-primary rounded-pill fw-semibold">
                    <?php echo $isFr ? 'Voir Toute l\'Équipe' : 'Meet the Full Team'; ?> <i class="bi bi-arrow-right"></i>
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
                            <img src="<?php echo attr($memberPhoto); ?>" alt="<?php echo attr($member['full_name']); ?>" class="w-100 h-100 object-fit-cover" loading="lazy">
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
<section class="py-5 bg-primary text-white position-relative overflow-hidden">
    <div class="container position-relative py-3" style="z-index: 2;">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h2 class="display-5 fw-bold mb-2">
                    <?php echo $lang === 'fr' ? 'Soutenez la Jeunesse Rwandaise' : 'Support Rwandan Youth Today'; ?>
                </h2>
                <p class="lead text-white-50 mb-0">
                    <?php echo $lang === 'fr'
                        ? 'Votre générosité finance des bourses d\'études, des trousses d\'outils professionnels et des soins de santé.'
                        : 'Your donation directly funds vocational scholarships, starter toolkits for graduates, and youth healthcare.'; ?>
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?php echo url('donate'); ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-5 py-3 shadow">
                    <i class="bi bi-heart-fill text-danger me-1"></i>
                    <?php echo $lang === 'fr' ? 'Faire un Don' : 'Make a Donation'; ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php
require_once INCLUDES_DIR . '/footer.php';
?>
