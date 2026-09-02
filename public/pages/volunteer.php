<?php
/**
 * Volunteer Application Page — Vision Jeunesse Nouvelle
 * Premium, interactive, and bilingual volunteer onboarding experience.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');
$pageHasVolunteer = true;

$pageTitle = $isFr
    ? 'Devenez Bénévole | Vision Jeunesse Nouvelle'
    : 'Become a Volunteer | Vision Jeunesse Nouvelle';

$pageDescription = $isFr
    ? 'Mettez vos compétences et votre passion au service des jeunes au Rwanda. Rejoignez Vision Jeunesse Nouvelle et transformez des vies.'
    : 'Dedicate your skills and passion to empowering Rwandan youth. Join Vision Jeunesse Nouvelle as a volunteer and transform lives.';

// Restore old input if validation failed on redirect
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);

$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);

$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

// Form interests definition with bilingual labels and icons
$interestOptions = [
    'education' => [
        'en'   => 'Youth Education & Tutoring',
        'fr'   => 'Éducation & Tutorat des Jeunes',
        'desc' => $isFr ? 'Soutien scolaire, alphabétisation et informatique' : 'Academic support, literacy & basic computer training',
        'icon' => 'bi-book-half',
        'img'  => 'assets/images/programs/education/hero-group-photo.jpg'
    ],
    'health' => [
        'en'   => 'Health & Mental Wellbeing',
        'fr'   => 'Santé & Bien-être Mental',
        'desc' => $isFr ? 'Sensibilisation santé, hygiène et soutien psycho-social' : 'Health awareness, hygiene & psycho-social guidance',
        'icon' => 'bi-heart-pulse-fill',
        'img'  => 'assets/images/programs/health/IMG_9501.JPG'
    ],
    'vocational' => [
        'en'   => 'Vocational Skills & Trades',
        'fr'   => 'Métiers & Formation Technique',
        'desc' => $isFr ? 'Menuiserie, couture, artisanat et entrepreneuriat' : 'Carpentry, tailoring, crafts & youth entrepreneurship',
        'icon' => 'bi-tools',
        'img'  => 'assets/images/programs/economic/IMG_9430.JPG'
    ],
    'peace' => [
        'en'   => 'Peacebuilding & Cohesion',
        'fr'   => 'Consolidation de la Paix',
        'desc' => $isFr ? 'Clubs de paix, dialogues communautaires et médiation' : 'Youth peace clubs, community dialogue & mediation',
        'icon' => 'bi-peace-fill',
        'img'  => 'assets/images/programs/peace/IMG_9336.JPG'
    ],
    'arts_sports' => [
        'en'   => 'Sports, Arts & Culture',
        'fr'   => 'Sports, Arts & Culture',
        'desc' => $isFr ? 'Football, danse traditionnelle, acrobatie et théâtre' : 'Football, traditional dance, acrobatics & creative arts',
        'icon' => 'bi-trophy-fill',
        'img'  => 'assets/images/programs/sport/sport-hero.jpg'
    ],
    'media_tech' => [
        'en'   => 'Media, Design & Tech',
        'fr'   => 'Médias, Design & Tech',
        'desc' => $isFr ? 'Photographie, vidéo, réseaux sociaux et développement web' : 'Photography, video editing, social media & web development',
        'icon' => 'bi-camera-reels-fill',
        'img'  => 'assets/images/programs/culture/culture-hero.jpg'
    ],
];

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<div class="volunteer-page">

    <!-- ── 1. HERO BANNER ── -->
    <section class="vol-hero">
        <div class="vol-hero__pattern"></div>
        <div class="vol-hero__glow-1"></div>
        <div class="vol-hero__glow-2"></div>

        <div class="container position-relative" style="z-index: 2;">
            <!-- Breadcrumbs -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0" style="font-size: 0.875rem;">
                    <li class="breadcrumb-item">
                        <a href="<?php echo url(''); ?>" class="text-white-50 text-decoration-none">
                            <i class="bi bi-house-door me-1"></i><?php echo $isFr ? 'Accueil' : 'Home'; ?>
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-white fw-semibold" aria-current="page">
                        <?php echo $isFr ? 'Bénévolat' : 'Volunteer'; ?>
                    </li>
                </ol>
            </nav>

            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="vol-hero__badge">
                        <i class="bi bi-stars"></i>
                        <span><?php echo $isFr ? 'Rejoignez le Mouvement VJN' : 'Join the VJN Movement'; ?></span>
                    </div>

                    <h1 class="vol-hero__title">
                        <?php if ($isFr): ?>
                            Mettez vos Talents au Service de la <span>Jeunesse Rwandaise</span>
                        <?php else: ?>
                            Be the Catalyst for <span>Youth Transformation</span> in Rwanda
                        <?php endif; ?>
                    </h1>

                    <p class="vol-hero__lead">
                        <?php echo $isFr
                            ? 'Partagez votre expertise, inspirez une nouvelle génération et participez activement à nos initiatives éducatives, sportives, économiques et sociales à Rubavu.'
                            : 'Share your skills, inspire the next generation, and drive lasting change across our educational, sports, vocational, and peacebuilding initiatives in Rubavu.'; ?>
                    </p>

                    <!-- CTAs -->
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="#application-form" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-3 shadow-lg d-inline-flex align-items-center gap-2">
                            <i class="bi bi-pencil-square"></i>
                            <span><?php echo $isFr ? 'Postuler Maintenant' : 'Apply to Volunteer'; ?></span>
                        </a>
                        <a href="#impact-areas" class="btn btn-outline-light rounded-pill px-4 py-3 fw-semibold d-inline-flex align-items-center gap-2">
                            <i class="bi bi-compass"></i>
                            <span><?php echo $isFr ? 'Découvrir nos Domaines' : 'Explore Impact Areas'; ?></span>
                        </a>
                    </div>

                    <!-- Trust Chips -->
                    <div class="vol-hero__chips">
                        <div class="vol-stat-chip">
                            <i class="bi bi-shield-check"></i>
                            <span><?php echo $isFr ? 'Certificat d\'engagement officiel' : 'Official Service Certificate'; ?></span>
                        </div>
                        <div class="vol-stat-chip">
                            <i class="bi bi-geo-alt"></i>
                            <span><?php echo $isFr ? 'Sur site (Rubavu) ou Hybride' : 'On-Site (Rubavu) & Hybrid'; ?></span>
                        </div>
                        <div class="vol-stat-chip">
                            <i class="bi bi-people-fill"></i>
                            <span><?php echo $isFr ? 'Communauté accueillante' : 'Inclusive & Supportive Team'; ?></span>
                        </div>
                    </div>
                </div>

                <!-- Right Side Visual Card -->
                <div class="col-lg-5">
                    <div class="vol-hero-card">
                        <img src="<?php echo asset('images/programs/education/hero-group-photo.jpg'); ?>" 
                             alt="VJN Volunteers & Youth" 
                             class="vol-hero-card__img"
                             onerror="this.src='<?php echo asset('images/og-image.png'); ?>'">
                        
                        <div class="vol-hero-card__quote">
                            <i class="bi bi-quote fs-4 text-warning opacity-75 me-1"></i>
                            <?php echo $isFr
                                ? '« Le bénévolat chez VJN m\'a permis de transmettre ma passion et de voir des jeunes retrouver confiance en leur avenir. »'
                                : '"Volunteering at VJN opened my eyes to the incredible potential of youth when given the right guidance and encouragement."'; ?>
                        </div>

                        <div class="d-flex align-items-center justify-content-between text-white-50 small pt-2">
                            <span><i class="bi bi-calendar3 me-1 text-warning"></i> <?php echo $isFr ? 'Missions flexibles' : 'Flexible schedules'; ?></span>
                            <span><i class="bi bi-check-circle-fill me-1 text-success"></i> <?php echo $isFr ? 'Candidatures ouvertes' : 'Applications open'; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── 2. WHY VOLUNTEER SECTION (VALUE PROPOSITION) ── -->
    <section class="vol-section bg-light">
        <div class="container">
            <div class="text-center max-w-700 mx-auto mb-5">
                <div class="vol-section-tag">
                    <i class="bi bi-heart-fill text-danger"></i>
                    <span><?php echo $isFr ? 'Pourquoi Nous Rejoindre ?' : 'Why Volunteer With Us?'; ?></span>
                </div>
                <h2 class="vol-section-title">
                    <?php echo $isFr
                        ? 'Une Expérience Humaine et Professionnelle Unique'
                        : 'A Rewarding Journey of Impact and Growth'; ?>
                </h2>
                <p class="text-muted fs-6">
                    <?php echo $isFr
                        ? 'Que vous soyez étudiant, professionnel, expatrié ou membre de la communauté locale, votre contribution a un impact direct et mesurable.'
                        : 'Whether you are a student, seasoned professional, expat, or community advocate, your presence creates life-changing opportunities.'; ?>
                </p>
            </div>

            <div class="row g-4">
                <!-- Benefit 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vol-benefit-card">
                        <div class="vol-benefit-icon vol-benefit-icon--blue">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <h3 class="vol-benefit-title">
                            <?php echo $isFr ? 'Impact Communautaire Direct' : 'Direct Grassroots Impact'; ?>
                        </h3>
                        <p class="vol-benefit-desc">
                            <?php echo $isFr
                                ? 'Participez à des actions concrètes : tutorat, ateliers de formation, activités sportives et campagnes de santé qui touchent plus de 1 200 jeunes par an.'
                                : 'Work hands-on with vulnerable youth in Rubavu, delivering academic tutoring, practical vocational coaching, and positive mentorship.'; ?>
                        </p>
                    </div>
                </div>

                <!-- Benefit 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vol-benefit-card">
                        <div class="vol-benefit-icon vol-benefit-icon--teal">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h3 class="vol-benefit-title">
                            <?php echo $isFr ? 'Développement des Compétences' : 'Professional Skill Growth'; ?>
                        </h3>
                        <p class="vol-benefit-desc">
                            <?php echo $isFr
                                ? 'Renforcez vos capacités en gestion de projet, animation d\'ateliers, communication interculturelle et leadership de terrain.'
                                : 'Gain practical NGO project management experience, leadership acumen, intercultural communication, and teamwork skills.'; ?>
                        </p>
                    </div>
                </div>

                <!-- Benefit 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vol-benefit-card">
                        <div class="vol-benefit-icon vol-benefit-icon--amber">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <h3 class="vol-benefit-title">
                            <?php echo $isFr ? 'Reconnaissance & Certification' : 'Verified Service Certificate'; ?>
                        </h3>
                        <p class="vol-benefit-desc">
                            <?php echo $isFr
                                ? 'Recevez une attestation officielle de bénévolat et des lettres de recommandation pour valoriser votre parcours académique et professionnel.'
                                : 'Earn an official certificate of volunteer service and personalized reference letters endorsed by VJN leadership for your CV or studies.'; ?>
                        </p>
                    </div>
                </div>

                <!-- Benefit 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vol-benefit-card">
                        <div class="vol-benefit-icon vol-benefit-icon--purple">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h3 class="vol-benefit-title">
                            <?php echo $isFr ? 'Réseau Inspirant' : 'Vibrant Community Network'; ?>
                        </h3>
                        <p class="vol-benefit-desc">
                            <?php echo $isFr
                                ? 'Intégrez une équipe passionnée de coordinateurs, éducateurs, partenaires locaux et internationaux partageant les mêmes valeurs humanistes.'
                                : 'Join a welcoming family of change-makers, local educators, and international development partners dedicated to youth empowerment.'; ?>
                        </p>
                    </div>
                </div>

                <!-- Benefit 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vol-benefit-card">
                        <div class="vol-benefit-icon vol-benefit-icon--emerald">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h3 class="vol-benefit-title">
                            <?php echo $isFr ? 'Flexibilité & Écoute' : 'Flexible Commitments'; ?>
                        </h3>
                        <p class="vol-benefit-desc">
                            <?php echo $isFr
                                ? 'Choisissez le rythme qui correspond à votre emploi du temps : quelques heures par semaine, fins de semaine ou missions intensives.'
                                : 'We offer schedule options tailored to your availability—from weekend workshops and weekday tutoring to short-term project sprints.'; ?>
                        </p>
                    </div>
                </div>

                <!-- Benefit 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="vol-benefit-card">
                        <div class="vol-benefit-icon vol-benefit-icon--rose">
                            <i class="bi bi-stars"></i>
                        </div>
                        <h3 class="vol-benefit-title">
                            <?php echo $isFr ? 'Liberté de Créativité' : 'Creative Initiatives'; ?>
                        </h3>
                        <p class="vol-benefit-desc">
                            <?php echo $isFr
                                ? 'Proposez vos propres ateliers, tournois, projets artistiques ou numériques. Nous encourageons l\'innovation au service des jeunes.'
                                : 'Have an exciting idea for a workshop, sports league, art exhibition, or tech boot camp? We provide the platform to bring it to life.'; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── 3. IMPACT AREAS (VOLUNTEER PATHWAYS) ── -->
    <section class="vol-section" id="impact-areas">
        <div class="container">
            <div class="text-center max-w-700 mx-auto mb-5">
                <div class="vol-section-tag">
                    <i class="bi bi-compass"></i>
                    <span><?php echo $isFr ? 'Opportunités d\'Engagement' : 'Volunteer Pathways'; ?></span>
                </div>
                <h2 class="vol-section-title">
                    <?php echo $isFr ? 'Où Pouvez-Vous Faire la Différence ?' : 'Find Your Impact Domain'; ?>
                </h2>
                <p class="text-muted fs-6">
                    <?php echo $isFr
                        ? 'Découvrez nos 6 piliers d\'intervention et choisissez celui qui résonne avec votre expertise et vos aspirations.'
                        : 'Explore our 6 core pillars and align your unique talents with where youth need you most.'; ?>
                </p>
            </div>

            <div class="row g-4">
                <?php foreach ($interestOptions as $key => $pillar): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="vol-pillar-card">
                        <div class="vol-pillar-card__img-wrap">
                            <img src="<?php echo asset($pillar['img']); ?>" 
                                 alt="<?php echo e($pillar[$lang] ?? $pillar['en']); ?>" 
                                 class="vol-pillar-card__img"
                                 onerror="this.src='<?php echo asset('images/og-image.png'); ?>'">
                            <span class="vol-pillar-card__badge">
                                <i class="bi <?php echo $pillar['icon']; ?> me-1 text-warning"></i>
                                <?php echo e($pillar[$lang] ?? $pillar['en']); ?>
                            </span>
                        </div>
                        <div class="vol-pillar-card__body">
                            <h3 class="vol-pillar-card__title">
                                <?php echo e($pillar[$lang] ?? $pillar['en']); ?>
                            </h3>
                            <p class="vol-pillar-card__text">
                                <?php echo e($pillar['desc']); ?>
                            </p>
                            <div class="mt-auto">
                                <a href="#application-form" 
                                   onclick="selectInterestOption('<?php echo $key; ?>')"
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                    <i class="bi bi-arrow-right-circle me-1"></i>
                                    <?php echo $isFr ? 'Choisir ce domaine' : 'Volunteer Here'; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ── 4. HOW IT WORKS (STEPPER) ── -->
    <section class="vol-section bg-light border-top border-bottom">
        <div class="container">
            <div class="text-center max-w-700 mx-auto mb-5">
                <div class="vol-section-tag">
                    <i class="bi bi-signpost-2"></i>
                    <span><?php echo $isFr ? 'Processus Simple' : 'Onboarding Journey'; ?></span>
                </div>
                <h2 class="vol-section-title">
                    <?php echo $isFr ? 'Comment Devenir Bénévole en 4 Étapes' : 'How It Works'; ?>
                </h2>
                <p class="text-muted fs-6">
                    <?php echo $isFr
                        ? 'Du premier formulaire jusqu\'à vos premières sessions sur le terrain, voici comment nous collaborons ensemble.'
                        : 'From your online application to your first day in the field, our onboarding process is transparent and welcoming.'; ?>
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="vol-step-card">
                        <div class="vol-step-number">1</div>
                        <h3 class="vol-step-title"><?php echo $isFr ? 'Candidature en Ligne' : '1. Submit Form'; ?></h3>
                        <p class="vol-step-desc">
                            <?php echo $isFr
                                ? 'Remplissez le formulaire ci-dessous avec vos intérêts, vos disponibilités et vos motivations.'
                                : 'Complete the online application form below highlighting your preferred areas and schedule.'; ?>
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="vol-step-card">
                        <div class="vol-step-number">2</div>
                        <h3 class="vol-step-title"><?php echo $isFr ? 'Échange & Découverte' : '2. Discovery Chat'; ?></h3>
                        <p class="vol-step-desc">
                            <?php echo $isFr
                                ? 'Notre équipe coordinatrice vous contacte pour un bref échange afin d\'accorder vos talents à nos besoins.'
                                : 'Our team reaches out for a brief conversation to align your skills with active program needs.'; ?>
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="vol-step-card">
                        <div class="vol-step-number">3</div>
                        <h3 class="vol-step-title"><?php echo $isFr ? 'Orientation & Intégration' : '3. Orientation'; ?></h3>
                        <p class="vol-step-desc">
                            <?php echo $isFr
                                ? 'Visite des centres VJN, présentation de l\'équipe et formation sur nos politiques de sauvegarde de l\'enfance.'
                                : 'Receive an orientation covering our centers, team culture, and child safeguarding policies.'; ?>
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="vol-step-card">
                        <div class="vol-step-number">4</div>
                        <h3 class="vol-step-title"><?php echo $isFr ? 'Action & Impact' : '4. Make an Impact'; ?></h3>
                        <p class="vol-step-desc">
                            <?php echo $isFr
                                ? 'Débutez votre mission, inspirez les jeunes, développez vos compétences et rejoignez la communauté VJN !'
                                : 'Commence your volunteer journey, inspire young minds, and create lasting memories.'; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── 5. PREMIUM APPLICATION FORM SECTION ── -->
    <section class="vol-section" id="application-form">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">

                    <!-- Flash Messages -->
                    <?php if ($flashSuccess || (isset($_GET['status']) && $_GET['status'] === 'success')): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-4 p-4 mb-4 shadow-sm border-0 d-flex align-items-center gap-3" role="alert" style="background: #ecfdf5; border-left: 5px solid #10b981 !important;">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; font-size: 20px;">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-success">
                                <?php echo $isFr ? 'Candidature Transmise avec Succès !' : 'Application Successfully Submitted!'; ?>
                            </h5>
                            <p class="mb-0 text-dark small">
                                <?php echo $flashSuccess ?: ($isFr 
                                    ? 'Merci ! Votre candidature a été transmise à l\'équipe de coordination de Vision Jeunesse Nouvelle. Nous vous contacterons rapidement.' 
                                    : 'Thank you! Your volunteer application has been sent to our administration team. We will be in touch shortly.'); ?>
                            </p>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <?php if ($flashError): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 p-4 mb-4 shadow-sm border-0 d-flex align-items-center gap-3" role="alert" style="background: #fef2f2; border-left: 5px solid #ef4444 !important;">
                        <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; font-size: 20px;">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-danger">
                                <?php echo $isFr ? 'Attention' : 'Submission Alert'; ?>
                            </h5>
                            <p class="mb-0 text-dark small"><?php echo e($flashError); ?></p>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?>

                    <!-- Form Card Container -->
                    <div class="vol-form-wrapper">
                        <!-- Form Header -->
                        <div class="vol-form-header">
                            <div class="vol-form-header__pattern"></div>
                            <div class="position-relative" style="z-index: 2;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold" style="font-size: 0.75rem;">
                                        <i class="bi bi-heart-fill me-1"></i> <?php echo $isFr ? 'Rejoignez-nous' : 'Join the Team'; ?>
                                    </span>
                                    <span class="text-white-50 small">• <?php echo $isFr ? 'Formulaire officiel' : 'Official Application'; ?></span>
                                </div>
                                <h2 class="mb-1 text-white">
                                    <?php echo $isFr ? 'Formulaire de Candidature Bénévole' : 'Volunteer Application Form'; ?>
                                </h2>
                                <p class="text-white-50 mb-0 small">
                                    <?php echo $isFr
                                        ? 'Veuillez remplir les informations ci-dessous. Les champs marqués d\'un astérisque (*) sont obligatoires.'
                                        : 'Please complete the details below. All fields marked with an asterisk (*) are required.'; ?>
                                </p>
                            </div>
                        </div>

                        <!-- Form Body -->
                        <div class="vol-form-body">
                            <form method="POST" action="<?php echo url('api/volunteer'); ?>" id="volunteerForm" novalidate>
                                <?php echo csrfField(); ?>

                                <!-- Anti-spam Honeypot -->
                                <div style="display: none !important;" aria-hidden="true">
                                    <label for="vjn_bot_field">Leave this empty</label>
                                    <input type="text" id="vjn_bot_field" name="website" tabindex="-1" autocomplete="off">
                                </div>

                                <!-- STEP 1: PERSONAL & CONTACT INFO -->
                                <div class="mb-5">
                                    <div class="vol-form-step-badge">
                                        <i class="bi bi-person-badge-fill"></i>
                                        <span><?php echo $isFr ? 'Étape 1 : Informations Personnelles' : 'Step 1: Personal & Contact Details'; ?></span>
                                    </div>

                                    <div class="row g-3">
                                        <!-- Full Name -->
                                        <div class="col-md-6">
                                            <label for="vol_name" class="vol-form-label">
                                                <span><?php echo $isFr ? 'Nom Complet' : 'Full Name'; ?> *</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control vol-form-control" 
                                                   id="vol_name" 
                                                   name="name" 
                                                   value="<?php echo attr($old['name'] ?? ''); ?>"
                                                   placeholder="<?php echo $isFr ? 'ex. Jean-Paul Hakizimana' : 'e.g. Diane Uwase'; ?>"
                                                   required 
                                                   minlength="2">
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-6">
                                            <label for="vol_email" class="vol-form-label">
                                                <span><?php echo $isFr ? 'Adresse Email' : 'Email Address'; ?> *</span>
                                            </label>
                                            <input type="email" 
                                                   class="form-control vol-form-control" 
                                                   id="vol_email" 
                                                   name="email" 
                                                   value="<?php echo attr($old['email'] ?? ''); ?>"
                                                   placeholder="votre.email@exemple.com"
                                                   required>
                                        </div>

                                        <!-- Phone / WhatsApp -->
                                        <div class="col-md-6">
                                            <label for="vol_phone" class="vol-form-label">
                                                <span><?php echo $isFr ? 'Téléphone / WhatsApp' : 'Phone / WhatsApp'; ?> *</span>
                                                <small class="text-muted fw-normal" style="font-size: 0.75rem;"><?php echo $isFr ? 'Avec indicatif' : 'With country code'; ?></small>
                                            </label>
                                            <input type="tel" 
                                                   class="form-control vol-form-control" 
                                                   id="vol_phone" 
                                                   name="phone" 
                                                   value="<?php echo attr($old['phone'] ?? ''); ?>"
                                                   placeholder="+250 788 000 000"
                                                   required>
                                        </div>

                                        <!-- Location / City -->
                                        <div class="col-md-6">
                                            <label for="vol_location" class="vol-form-label">
                                                <span><?php echo $isFr ? 'Ville / Localisation' : 'Current City / Location'; ?></span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control vol-form-control" 
                                                   id="vol_location" 
                                                   name="location" 
                                                   value="<?php echo attr($old['location'] ?? ''); ?>"
                                                   placeholder="<?php echo $isFr ? 'ex. Rubavu (Gisenyi), Kigali, International' : 'e.g. Rubavu, Kigali, International'; ?>">
                                        </div>
                                    </div>
                                </div>

                                <!-- STEP 2: AREAS OF INTEREST -->
                                <div class="mb-5">
                                    <div class="vol-form-step-badge">
                                        <i class="bi bi-grid-fill"></i>
                                        <span><?php echo $isFr ? 'Étape 2 : Domaines d\'Intérêt & Compétences' : 'Step 2: Areas of Interest & Superpowers'; ?></span>
                                    </div>

                                    <label class="vol-form-label mb-2">
                                        <span><?php echo $isFr ? 'Sélectionnez un ou plusieurs domaines où vous souhaitez contribuer :' : 'Select one or more areas you wish to contribute to:'; ?> *</span>
                                    </label>

                                    <!-- Interactive Checkbox Grid -->
                                    <div class="vol-interest-grid mb-4">
                                        <?php 
                                        $selectedInterests = (array)($old['interests'] ?? []);
                                        foreach ($interestOptions as $key => $opt): 
                                            $isChecked = in_array($key, $selectedInterests, true);
                                        ?>
                                        <label class="vol-interest-tile <?php echo $isChecked ? 'is-active' : ''; ?>" id="tile-<?php echo $key; ?>">
                                            <input type="checkbox" 
                                                   name="interests[]" 
                                                   value="<?php echo $key; ?>" 
                                                   <?php echo $isChecked ? 'checked' : ''; ?>
                                                   onchange="toggleTileActive(this)">
                                            <i class="bi <?php echo $opt['icon']; ?> vol-interest-tile__icon"></i>
                                            <div>
                                                <div class="vol-interest-tile__label">
                                                    <?php echo e($opt[$lang] ?? $opt['en']); ?>
                                                </div>
                                                <small class="text-muted d-block mt-1" style="font-size: 0.725rem; line-height: 1.25;">
                                                    <?php echo e($opt['desc']); ?>
                                                </small>
                                            </div>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>

                                    <!-- Specific Skills -->
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="vol_skills" class="vol-form-label">
                                                <span><?php echo $isFr ? 'Compétences Spécifiques' : 'Specific Skills'; ?></span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control vol-form-control" 
                                                   id="vol_skills" 
                                                   name="skills" 
                                                   value="<?php echo attr($old['skills'] ?? ''); ?>"
                                                   placeholder="<?php echo $isFr ? 'ex. Menuiserie, Photo, Anglais, Gestion, Football...' : 'e.g. Graphic Design, Mentoring, Carpentry, Web, Sports...'; ?>">
                                        </div>

                                        <div class="col-md-6">
                                            <label for="vol_languages" class="vol-form-label">
                                                <span><?php echo $isFr ? 'Langues Parlées' : 'Languages Spoken'; ?></span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control vol-form-control" 
                                                   id="vol_languages" 
                                                   name="languages" 
                                                   value="<?php echo attr($old['languages'] ?? ''); ?>"
                                                   placeholder="<?php echo $isFr ? 'ex. Kinyarwanda, Français, Anglais, Swahili...' : 'e.g. Kinyarwanda, English, French, Swahili...'; ?>">
                                        </div>
                                    </div>
                                </div>

                                <!-- STEP 3: AVAILABILITY & LOGISTICS -->
                                <div class="mb-5">
                                    <div class="vol-form-step-badge">
                                        <i class="bi bi-calendar3"></i>
                                        <span><?php echo $isFr ? 'Étape 3 : Disponibilités & Engagement' : 'Step 3: Availability & Logistics'; ?></span>
                                    </div>

                                    <div class="row g-3">
                                        <!-- Availability Frequency -->
                                        <div class="col-md-6">
                                            <label for="vol_availability" class="vol-form-label">
                                                <span><?php echo $isFr ? 'Disponibilité Générale' : 'General Availability'; ?> *</span>
                                            </label>
                                            <select class="form-select vol-form-select" id="vol_availability" name="availability" required>
                                                <option value="" disabled <?php echo empty($old['availability']) ? 'selected' : ''; ?>>
                                                    <?php echo $isFr ? '-- Choisir une option --' : '-- Choose an option --'; ?>
                                                </option>
                                                <option value="Weekdays" <?php echo ($old['availability'] ?? '') === 'Weekdays' ? 'selected' : ''; ?>>
                                                    <?php echo $isFr ? 'Jours de Semaine (Lundi - Vendredi)' : 'Weekdays (Monday - Friday)'; ?>
                                                </option>
                                                <option value="Weekends" <?php echo ($old['availability'] ?? '') === 'Weekends' ? 'selected' : ''; ?>>
                                                    <?php echo $isFr ? 'Fins de Semaine (Samedi - Dimanche)' : 'Weekends (Saturday - Sunday)'; ?>
                                                </option>
                                                <option value="Flexible" <?php echo ($old['availability'] ?? '') === 'Flexible' ? 'selected' : ''; ?>>
                                                    <?php echo $isFr ? 'Flexible / Selon les Besoins' : 'Flexible / On-Call'; ?>
                                                </option>
                                                <option value="Full-Time" <?php echo ($old['availability'] ?? '') === 'Full-Time' ? 'selected' : ''; ?>>
                                                    <?php echo $isFr ? 'Temps Plein (Stage / Mission Longue)' : 'Full-Time (Internship / Intensive)'; ?>
                                                </option>
                                                <option value="Remote" <?php echo ($old['availability'] ?? '') === 'Remote' ? 'selected' : ''; ?>>
                                                    <?php echo $isFr ? 'Bénévolat à Distance (Digital/Traduction)' : 'Remote / Virtual Volunteering'; ?>
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Weekly Commitment -->
                                        <div class="col-md-6">
                                            <label for="vol_time" class="vol-form-label">
                                                <span><?php echo $isFr ? 'Heures par Semaine' : 'Weekly Time Commitment'; ?></span>
                                            </label>
                                            <select class="form-select vol-form-select" id="vol_time" name="time_commitment">
                                                <option value="2-5 hours" <?php echo ($old['timeCommitment'] ?? '') === '2-5 hours' ? 'selected' : ''; ?>>
                                                    2 - 5 <?php echo $isFr ? 'heures / semaine' : 'hours / week'; ?>
                                                </option>
                                                <option value="5-10 hours" <?php echo ($old['timeCommitment'] ?? '') === '5-10 hours' ? 'selected' : ''; ?>>
                                                    5 - 10 <?php echo $isFr ? 'heures / semaine' : 'hours / week'; ?>
                                                </option>
                                                <option value="10-20 hours" <?php echo ($old['timeCommitment'] ?? '') === '10-20 hours' ? 'selected' : ''; ?>>
                                                    10 - 20 <?php echo $isFr ? 'heures / semaine' : 'hours / week'; ?>
                                                </option>
                                                <option value="20+ hours" <?php echo ($old['timeCommitment'] ?? '') === '20+ hours' ? 'selected' : ''; ?>>
                                                    20+ <?php echo $isFr ? 'heures / semaine (Immersif)' : 'hours / week (Full immersion)'; ?>
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- STEP 4: MOTIVATION & STORY -->
                                <div class="mb-4">
                                    <div class="vol-form-step-badge">
                                        <i class="bi bi-chat-quote-fill"></i>
                                        <span><?php echo $isFr ? 'Étape 4 : Vos Motivations & Expérience' : 'Step 4: Your Motivation & Story'; ?></span>
                                    </div>

                                    <div class="mb-3">
                                        <label for="vol_message" class="vol-form-label">
                                            <span><?php echo $isFr ? 'Parlez-nous de Vous & Pourquoi VJN ?' : 'Tell us about yourself & why you want to join VJN'; ?> *</span>
                                            <span id="charCount" class="text-muted fw-normal small">0 / 1000</span>
                                        </label>
                                        <textarea class="form-control vol-form-control" 
                                                  id="vol_message" 
                                                  name="message" 
                                                  rows="5"
                                                  placeholder="<?php echo $isFr
                                                      ? 'Partagez vos expériences passées, vos motivations pour soutenir la jeunesse rwandaise et ce que vous souhaitez apporter...'
                                                      : 'Share your background, what inspires you to empower youth in Rwanda, and what special qualities or projects you hope to contribute...'; ?>"
                                                  required
                                                  minlength="15"
                                                  maxlength="1000"><?php echo e($old['message'] ?? ''); ?></textarea>
                                    </div>

                                    <!-- LinkedIn or Portfolio -->
                                    <div class="mb-3">
                                        <label for="vol_linkedin" class="vol-form-label">
                                            <span><?php echo $isFr ? 'Profil LinkedIn, CV ou Portfolio (Optionnel)' : 'LinkedIn Profile, Portfolio or CV Link (Optional)'; ?></span>
                                        </label>
                                        <input type="url" 
                                               class="form-control vol-form-control" 
                                               id="vol_linkedin" 
                                               name="linkedin" 
                                               value="<?php echo attr($old['linkedin'] ?? ''); ?>"
                                               placeholder="https://linkedin.com/in/your-profile">
                                    </div>
                                </div>

                                <!-- TERMS & CONSENT -->
                                <div class="mb-4 p-3 rounded-3 bg-light border">
                                    <div class="form-check">
                                        <input class="form-check-input mt-1" type="checkbox" id="vol_terms" name="terms" value="1" required>
                                        <label class="form-check-label text-dark small" for="vol_terms">
                                            <?php if ($isFr): ?>
                                                J'accepte d'être contacté(e) par l'équipe de Vision Jeunesse Nouvelle et je m'engage à respecter les principes éthiques et la politique de protection et de sauvegarde des jeunes de l'organisation. *
                                            <?php else: ?>
                                                I agree to be contacted by Vision Jeunesse Nouvelle regarding volunteer opportunities and agree to adhere to VJN's code of conduct and child safeguarding policies. *
                                            <?php endif; ?>
                                        </label>
                                    </div>
                                </div>

                                <!-- SUBMIT BUTTON -->
                                <div>
                                    <button type="submit" class="vol-submit-btn" id="submitBtn">
                                        <i class="bi bi-send-fill"></i>
                                        <span><?php echo $isFr ? 'Soumettre ma Candidature' : 'Submit Volunteer Application'; ?></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ── 6. TESTIMONIALS & VOICES ── -->
    <section class="vol-section bg-light border-top">
        <div class="container">
            <div class="text-center max-w-700 mx-auto mb-5">
                <div class="vol-section-tag">
                    <i class="bi bi-chat-heart-fill text-danger"></i>
                    <span><?php echo $isFr ? 'Témoignages' : 'Volunteer Voices'; ?></span>
                </div>
                <h2 class="vol-section-title">
                    <?php echo $isFr ? 'Ce que Disent nos Bénévoles' : 'What Our Volunteers Say'; ?>
                </h2>
                <p class="text-muted fs-6">
                    <?php echo $isFr
                        ? 'Des histoires vécues au cœur de nos centres et ateliers à Rubavu.'
                        : 'Inspiring stories from those who have walked the path of service with VJN.'; ?>
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="vol-testimonial-card">
                        <p class="vol-testimonial-quote">
                            <?php echo $isFr
                                ? '« Animer les ateliers d\'informatique pour les jeunes de Nyundo a été l\'une des expériences les plus gratifiantes de ma vie. Leur soif d\'apprendre est inoubliable. »'
                                : '"Leading computer literacy sessions for youth in Nyundo was one of the most fulfilling experiences of my career. Their eagerness to learn was truly inspiring."'; ?>
                        </p>
                        <div class="vol-testimonial-author">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px;">
                                EN
                            </div>
                            <div>
                                <div class="vol-testimonial-name">Emmanuel N.</div>
                                <div class="vol-testimonial-role"><?php echo $isFr ? 'Bénévole Numérique (2025)' : 'Digital Skills Volunteer (2025)'; ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="vol-testimonial-card">
                        <p class="vol-testimonial-quote">
                            <?php echo $isFr
                                ? '« L\'encadrement des équipes de football et de danse traditionnelle montre comment le sport unit les communautés. L\'équipe VJN est d\'un soutien formidable. »'
                                : '"Coaching youth sports and traditional dance proved to me how teamwork builds peace. The staff and youth at VJN welcome you like family."'; ?>
                        </p>
                        <div class="vol-testimonial-author">
                            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px;">
                                CM
                            </div>
                            <div>
                                <div class="vol-testimonial-name">Claire M.</div>
                                <div class="vol-testimonial-role"><?php echo $isFr ? 'Animatrice Culturelle & Sport' : 'Sports & Culture Coach'; ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="vol-testimonial-card">
                        <p class="vol-testimonial-quote">
                            <?php echo $isFr
                                ? '« Participer à la Colonie de Vacances m\'a permis de développer mes compétences en leadership pédagogique. Je recommande cette expérience à 100%. »'
                                : '"Serving during the Colonie de Vacances holiday program strengthened my leadership and communication skills. I highly recommend volunteering here!"'; ?>
                        </p>
                        <div class="vol-testimonial-author">
                            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px;">
                                JK
                            </div>
                            <div>
                                <div class="vol-testimonial-name">Jean-Claude K.</div>
                                <div class="vol-testimonial-role"><?php echo $isFr ? 'Facilitateur Colonie de Vacances' : 'Youth Program Facilitator'; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── 7. FAQ SECTION ── -->
    <section class="vol-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-5">
                        <div class="vol-section-tag">
                            <i class="bi bi-question-circle"></i>
                            <span><?php echo $isFr ? 'Questions Fréquentes' : 'Frequently Asked Questions'; ?></span>
                        </div>
                        <h2 class="vol-section-title">
                            <?php echo $isFr ? 'Tout Ce Que Vous Devez Savoir' : 'Got Questions? We Have Answers'; ?>
                        </h2>
                    </div>

                    <div class="accordion vol-accordion" id="volFaqAccordion">
                        <!-- FAQ 1 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="true" aria-controls="faqCollapse1">
                                    <i class="bi bi-patch-question me-2 text-primary"></i>
                                    <?php echo $isFr ? 'Quelles sont les conditions pour devenir bénévole ?' : 'What are the basic qualifications to volunteer?'; ?>
                                </button>
                            </h2>
                            <div id="faqCollapse1" class="accordion-collapse collapse show" aria-labelledby="faqHeading1" data-bs-parent="#volFaqAccordion">
                                <div class="accordion-body">
                                    <?php echo $isFr
                                        ? 'Nous recherchons des personnes motivées, bienveillantes, ayant au moins 18 ans (ou accompagnées pour les groupes scolaires), prêtes à s\'engager dans le respect des valeurs de protection de l\'enfance et de solidarité de VJN.'
                                        : 'We welcome passionate and dependable individuals aged 18+ who share our dedication to youth development, community solidarity, and strict adherence to child safeguarding principles.'; ?>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2">
                                    <i class="bi bi-clock me-2 text-primary"></i>
                                    <?php echo $isFr ? 'Puis-je faire du bénévolat à temps partiel ou le week-end ?' : 'Can I volunteer part-time or exclusively on weekends?'; ?>
                                </button>
                            </h2>
                            <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#volFaqAccordion">
                                <div class="accordion-body">
                                    <?php echo $isFr
                                        ? 'Absolument ! Beaucoup de nos bénévoles sont étudiants ou professionnels en activité. Nous adaptons les missions (ateliers du samedi, tutorat périscolaire, événements ponctuels).'
                                        : 'Yes, absolutely. Many of our volunteers balance studies or full-time jobs. We have weekend sports leagues, Saturday art workshops, and flexible evening tutoring schedules.'; ?>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                                    <i class="bi bi-globe me-2 text-primary"></i>
                                    <?php echo $isFr ? 'Acceptez-vous les bénévoles internationaux ou à distance ?' : 'Do you accept international or remote volunteers?'; ?>
                                </button>
                            </h2>
                            <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#volFaqAccordion">
                                <div class="accordion-body">
                                    <?php echo $isFr
                                        ? 'Oui ! Nous accueillons avec plaisir des bénévoles internationaux pour des séjours sur place à Rubavu, ainsi que des bénévoles à distance pour la communication digitale, la traduction et la conception graphique.'
                                        : 'Yes! We host international volunteers for on-site immersion in Rubavu and also collaborate with remote volunteers worldwide for digital content, translation, and curriculum development.'; ?>
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 4 -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4">
                                    <i class="bi bi-award me-2 text-primary"></i>
                                    <?php echo $isFr ? 'Vais-je recevoir une attestation de service ?' : 'Will I receive an official certificate of service?'; ?>
                                </button>
                            </h2>
                            <div id="faqCollapse4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#volFaqAccordion">
                                <div class="accordion-body">
                                    <?php echo $isFr
                                        ? 'Oui, à l\'issue de votre mission de bénévolat, nous vous délivrons une attestation officielle certifiant vos heures, responsabilités et réalisations au sein de VJN.'
                                        : 'Yes! Upon completing your volunteer engagement, we provide an official signed Certificate of Volunteer Service detailing your hours, leadership roles, and community achievements.'; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── 8. BOTTOM INSPIRATIONAL CTA ── -->
    <section class="py-5">
        <div class="container">
            <div class="vol-cta-banner">
                <div class="vol-cta-banner__pattern"></div>
                <div class="row align-items-center position-relative" style="z-index: 2;">
                    <div class="col-lg-8">
                        <h2>
                            <?php echo $isFr ? 'Prêt(e) à Créer un Impact Durable ?' : 'Ready to Make a Lasting Difference?'; ?>
                        </h2>
                        <p class="mb-lg-0">
                            <?php echo $isFr
                                ? 'Rejoignez une équipe engagée, dynamique et découvrez la joie de voir des jeunes s\'épanouir grâce à votre soutien.'
                                : 'Step forward today. Your presence, mentorship, and energy will inspire hundreds of young Rwandans to reach their full potential.'; ?>
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="#application-form" class="btn btn-warning text-dark btn-lg rounded-pill px-4 fw-bold shadow-lg">
                            <i class="bi bi-pencil-square me-1"></i>
                            <?php echo $isFr ? 'Remplir le Formulaire' : 'Apply Now'; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<!-- Page Interactivity Scripts -->
<script>
    // Toggle active visual highlight on interest tiles
    function toggleTileActive(checkbox) {
        const tile = checkbox.closest('.vol-interest-tile');
        if (tile) {
            if (checkbox.checked) {
                tile.classList.add('is-active');
            } else {
                tile.classList.remove('is-active');
            }
        }
    }

    // Direct selection from impact pathway cards
    function selectInterestOption(key) {
        const tile = document.getElementById('tile-' + key);
        if (tile) {
            const cb = tile.querySelector('input[type="checkbox"]');
            if (cb) {
                cb.checked = true;
                tile.classList.add('is-active');
            }
        }
    }

    // Character counter for message
    document.addEventListener('DOMContentLoaded', () => {
        const msg = document.getElementById('vol_message');
        const counter = document.getElementById('charCount');
        if (msg && counter) {
            const updateCount = () => {
                counter.textContent = msg.value.length + ' / 1000';
            };
            msg.addEventListener('input', updateCount);
            updateCount();
        }

        // Form submission animation / loading state
        const form = document.getElementById('volunteerForm');
        const submitBtn = document.getElementById('submitBtn');
        if (form && submitBtn) {
            form.addEventListener('submit', function(e) {
                if (form.checkValidity()) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + 
                        '<?php echo $isFr ? "Envoi en cours..." : "Submitting Application..."; ?>';
                    // Re-enable after 8s fallback if network hangs
                    setTimeout(() => { submitBtn.disabled = false; }, 8000);
                }
            });
        }
    });
</script>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
