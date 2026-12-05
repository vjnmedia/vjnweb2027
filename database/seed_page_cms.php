<?php
/**
 * Page CMS Seeder — Vision Jeunesse Nouvelle
 * ============================================================================
 * Creates the `pages` + `page_sections` (+ `impact_stats`, `seo_settings`)
 * rows for the Phase 1 pilot pages (About, Contact), pre-filled with the
 * exact copy already hardcoded in public/pages/about.php and contact.php —
 * so switching those templates over to page_section() lookups changes
 * nothing visually until an editor actually edits something.
 *
 * Run:  php database/seed_page_cms.php
 *
 * Idempotent — matches on page slug / section key, so re-running updates
 * rather than duplicating. Re-running after an editor has already changed
 * live content would overwrite their edits, so this is a one-time bootstrap,
 * not a sync tool (same caveat as seed_hero_slides.php).
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    die("This script must be run from the command line.\n");
}

define('APP_ROOT', dirname(__DIR__));
define('CONFIG_DIR', APP_ROOT . '/config');
define('INCLUDES_DIR', APP_ROOT . '/includes');
define('PUBLIC_DIR', APP_ROOT . '/public');
define('UPLOADS_DIR', APP_ROOT . '/uploads');

require_once CONFIG_DIR . '/config.php';

function upsertPage(string $title, string $slug, string $template): int {
    $existing = PageRepository::getBySlug($slug);
    if ($existing) {
        echo "  page '{$slug}' already exists (#{$existing['id']}) — reusing.\n";
        return (int)$existing['id'];
    }
    $id = PageRepository::create([
        'title'    => $title,
        'slug'     => $slug,
        'template' => $template,
        'status'   => 'published',
        'published_at' => now(),
    ]);
    echo "  created page '{$slug}' (#{$id}).\n";
    return $id;
}

function upsertSection(int $pageId, string $key, string $type, string $title, array $content, int $order): array {
    $existing = PageSectionRepository::getByKey($pageId, $key);
    if ($existing) {
        PageSectionRepository::update($existing['id'], ['content' => $content, 'title' => $title]);
        echo "    section '{$key}' already exists — content refreshed.\n";
        return $existing;
    }
    $id = PageSectionRepository::create($pageId, $key, $type, $title, $content, $order);
    echo "    created section '{$key}' (#{$id}).\n";
    return PageSectionRepository::getById($id);
}

// ============================================================================
// CONTACT PAGE
// ============================================================================
echo "Seeding Contact page...\n";
$contactId = upsertPage('Contact Us', 'contact', 'contact');

upsertSection($contactId, 'hero', 'hero', 'Hero', [
    'eyebrow'      => "Let's Talk",
    'eyebrow_fr'   => 'Parlons-en',
    'heading'      => 'Contact Us',
    'heading_fr'   => 'Nous Contacter',
    'description'  => "A question, a partnership idea, or just a word of encouragement — we'd love to hear from you.",
    'description_fr' => 'Une question, une idée de partenariat, ou simplement envie de nous encourager — nous aimerions avoir de vos nouvelles.',
], 0);

upsertSection($contactId, 'map_heading', 'text', 'Map section heading', [
    'eyebrow'    => 'Find Us',
    'eyebrow_fr' => 'Nous Trouver',
    'heading'    => 'Our Location',
    'heading_fr' => 'Notre Localisation',
], 1);

PageRepository::saveSeo('contact', [
    'meta_title'       => 'Contact Us - Vision Jeunesse Nouvelle',
    'meta_description' => 'Get in touch with Vision Jeunesse Nouvelle for any question, partnership or feedback. We would love to hear from you.',
    'robots'           => 'index, follow',
]);

// ============================================================================
// ABOUT PAGE
// ============================================================================
echo "Seeding About page...\n";
$aboutId = upsertPage('About Vision Jeunesse Nouvelle', 'about', 'about');

upsertSection($aboutId, 'hero', 'hero', 'Hero', [
    'eyebrow'         => 'Official Registered Youth NGO (RGB)',
    'eyebrow_fr'      => 'ONG Enregistrée au Rwanda (RGB)',
    'heading'         => 'Igniting the Power & Potential of Rwandan Youth',
    'heading_fr'      => 'Donner des Ailes à la Jeunesse Rwandaise',
    'description'     => 'For over two decades, Vision Jeunesse Nouvelle (VJN) has pioneered transformative youth empowerment in Rwanda through technical skills training, peacebuilding, reproductive healthcare, athletics, and social entrepreneurship.',
    'description_fr'  => 'Depuis plus de deux décennies, Vision Jeunesse Nouvelle (VJN) façonne un avenir prometteur pour des milliers de jeunes à travers la formation professionnelle, la paix, la santé intégrale, le sport et l\'entrepreneuriat.',
    'primary_text'    => 'Explore Our Story',
    'primary_text_fr' => 'Découvrir Notre Histoire',
    'primary_url'     => '#our-story',
    'secondary_text'    => 'Our 5 Focus Areas',
    'secondary_text_fr' => 'Nos 5 Programmes',
    'secondary_url'     => 'programs',
], 0);

$statsSection = upsertSection($aboutId, 'stats', 'stats', 'Key Impact Stats', [
    'heading'    => '',
    'heading_fr' => '',
], 1);
PageSectionRepository::saveStats($statsSection['id'], [
    ['number' => '15,000+', 'label' => 'Youth Empowered', 'label_fr' => 'Jeunes Autonomisés', 'is_active' => 1],
    ['number' => '85%+', 'label' => 'Employment / Enterprise Rate', 'label_fr' => "Taux d'Emploi Post-Formation", 'is_active' => 1],
    ['number' => '45+', 'label' => 'Staff & Field Instructors', 'label_fr' => 'Éducateurs & Formateurs', 'is_active' => 1],
    ['number' => '20+', 'label' => 'Years of Trust & Service', 'label_fr' => "Ans d'Excellence", 'is_active' => 1],
]);
echo "    seeded 4 stats rows for section #{$statsSection['id']}.\n";

upsertSection($aboutId, 'introduction', 'text', 'Our Story introduction', [
    'eyebrow'    => 'Our Roots & Heritage',
    'eyebrow_fr' => 'Notre Parcours & Origine',
    'heading'    => 'A Purpose-Driven Response to Youth Vulnerability in Rwanda',
    'heading_fr' => 'Une Réponse Concrète aux Défis de la Jeunesse au Rwanda',
    'body_html'  => "<p>Vision Jeunesse Nouvelle was established to rebuild social fabric, create job-ready skills, and provide vulnerable youth with dignity, hope, and marketable livelihoods.</p>"
        . "<p>Initiated through the visionary leadership of the Brothers of Christian Instruction (FIC) alongside grassroots and international partners, Vision Jeunesse Nouvelle began with modest carpentry and literacy workshops in Rubavu. Today, it has grown into an accredited institution celebrated by the Rwanda Governance Board (RGB), TVET authorities, and international development agencies.</p>"
        . "<p>Our 360-degree holistic approach blends market-driven vocational certifications with adolescent health, psychosocial healing, sportsmanship, and micro-savings cooperatives (VSLAs) ensuring lifelong self-reliance.</p>",
    'body_html_fr' => "<p>Vision Jeunesse Nouvelle a été créée au lendemain des bouleversements socio-économiques pour offrir aux jeunes un refuge d'apprentissage, de paix et d'autonomie.</p>"
        . "<p>Initiée par la congrégation des Frères de l'Instruction Chrétienne (FIC) avec les partenaires locaux et internationaux, Vision Jeunesse Nouvelle a débuté avec des ateliers modestes d'alphabétisation et d'apprentissage manuel à Rubavu. Aujourd'hui, notre organisation est devenue une référence nationale reconnue par le Rwanda Governance Board (RGB) et le Ministère de l'Éducation.</p>"
        . "<p>Notre approche holistique 360° intègre simultanément le savoir-faire technique, la santé mentale et reproductive, l'expression artistique, la cohésion communautaire et l'accès aux micro-financements coopératifs.</p>",
], 2);

upsertSection($aboutId, 'mission_vision', 'text', 'Mission & Vision', [
    'eyebrow'         => 'Our Guiding Principles',
    'eyebrow_fr'      => 'Notre Boussole',
    'heading'         => 'Mission, Vision & Core Values',
    'heading_fr'      => 'Mission, Vision & Valeurs Fondamentales',
    'vision_heading'    => 'Our Vision',
    'vision_heading_fr' => 'Notre Vision',
    'vision_body'       => '<p>Rwandan youth are physically, morally, spiritually renewed and are productive and dynamic for a better future.</p>',
    'vision_body_fr'    => '<p>La jeunesse rwandaise est renouvelée physiquement, moralement et spirituellement, et est productive et dynamique pour un avenir meilleur.</p>',
    'mission_heading'    => 'Our Mission',
    'mission_heading_fr' => 'Notre Mission',
    'mission_body'       => '<p>The mission of Vision Jeunesse Nouvelle is to develop the talents and capacities of young people while promoting positive and spiritual values for their active involvement in sustainable socio-economic development.</p>',
    'mission_body_fr'    => '<p>La mission de Vision Jeunesse Nouvelle est de développer les talents et les capacités des jeunes tout en promouvant des valeurs positives et spirituelles pour leur implication active dans le développement socio-économique durable.</p>',
], 3);

upsertSection($aboutId, 'values', 'text', 'Core Values heading', [
    'heading'    => 'Our 5 Core Values',
    'heading_fr' => 'Nos 5 Valeurs Fondamentales',
], 4);

upsertSection($aboutId, 'approach', 'text', 'Program Pillars introduction', [
    'eyebrow'         => 'Strategic Focus Areas',
    'eyebrow_fr'      => 'Piliers Stratégiques',
    'heading'         => 'Our 5 Integrated Program Pillars',
    'heading_fr'      => "Notre Écosystème d'Intervention",
    'body_html'       => '<p>A multi-dimensional methodology addressing skills, health, peace, athletics, and enterprise.</p>',
    'body_html_fr'    => '<p>Une synergie d\'actions ciblées pour accompagner le jeune dans toutes les dimensions de sa vie.</p>',
    'button_text'     => 'Explore Detailed Programs',
    'button_text_fr'  => 'Voir Tous les Programmes',
    'button_url'      => 'programs',
], 5);

upsertSection($aboutId, 'partners_cta', 'text', 'Partners callout', [
    'eyebrow'         => 'Strategic Alliances',
    'eyebrow_fr'      => 'Nos Alliés',
    'heading'         => 'Supported by Leading Partners & Donors',
    'heading_fr'      => 'Ils Nous Font Confiance',
    'body_html'       => '<p>Institutional donors, international NGOs, and governmental bodies.</p>',
    'body_html_fr'    => '<p>Partenaires institutionnels, fondations et agences de développement.</p>',
    'button_text'     => 'View All Partner Organizations',
    'button_text_fr'  => 'Voir Tous Nos Partenaires',
    'button_url'      => 'partners',
], 6);

upsertSection($aboutId, 'location', 'text_image', 'Campus location', [
    'eyebrow'         => 'Visit Our Center',
    'eyebrow_fr'      => 'Venez Nous Rendre Visite',
    'heading'         => 'Main Youth Hub in Rubavu',
    'heading_fr'      => 'Campus Principal de Rubavu',
    'body_html'       => '<p>Our doors are always open to youth, community members, researchers, and volunteers eager to see our workshops in action.</p>',
    'body_html_fr'    => "<p>Nos portes sont ouvertes aux jeunes, aux parents, aux chercheurs et à tous les visiteurs désireux de découvrir nos ateliers en direct.</p>",
    'button_text'     => 'Schedule a Campus Visit',
    'button_text_fr'  => 'Planifier une Visite',
    'button_url'      => 'contact',
], 7);

upsertSection($aboutId, 'cta', 'cta', 'Final call to action', [
    'label'             => 'Make an Impact Today',
    'label_fr'          => 'Participez au Changement',
    'heading'           => "Together, Let's Build a Future of Hope & Opportunity",
    'heading_fr'        => 'Ensemble, Offrons un Avenir Digne à Chaque Jeune',
    'description'       => 'Your support funds vocational toolkits, health checkups, and peace workshops for vulnerable young people striving for a better tomorrow.',
    'description_fr'    => 'Chaque don, chaque partenariat et chaque engagement contribue directement à former un jeune, soigner un adolescent et bâtir une communauté pacifique.',
    'primary_text'      => 'Donate Now',
    'primary_text_fr'   => 'Faire un Don',
    'primary_url'       => 'donate',
    'secondary_text'    => 'Volunteer With Us',
    'secondary_text_fr' => 'Devenir Bénévole',
    'secondary_url'     => 'volunteer',
], 8);

PageRepository::saveSeo('about', [
    'meta_title'       => 'About Us - Vision Jeunesse Nouvelle | 20+ Years of Youth Impact in Rwanda',
    'meta_description' => 'Discover the story, mission, vision, core values, strategic pillars, and leadership team of Vision Jeunesse Nouvelle (VJN) empowering youth in Rubavu, Rwanda.',
    'robots'           => 'index, follow',
]);

// ============================================================================
// PROGRAMS PAGE
// ============================================================================
echo "Seeding Programs page...\n";
$programsId = upsertPage('Our Programs', 'programs', 'programs');

upsertSection($programsId, 'hero', 'hero', 'Hero', [
    'eyebrow' => '5 Comprehensive Focus Pillars', 'eyebrow_fr' => "Cadre d'Intervention Holistique",
    'heading' => 'Our Strategic Programs', 'heading_fr' => "Nos Programmes d'Autonomisation",
    'description' => 'Vision Jeunesse Nouvelle empowers young Rwandans through five integrated pillars—transforming untapped potential into marketable vocational mastery, athletic excellence, civic dialogue, cooperative enterprise, and healthy living.',
    'description_fr' => 'À travers nos cinq programmes majeurs, Vision Jeunesse Nouvelle développe les talents, les capacités techniques, les valeurs civiques et les opportunités économiques des jeunes rwandais pour bâtir une société autonome et pacifique.',
    'primary_text' => 'Explore All 5 Programs', 'primary_text_fr' => 'Explorer les 5 Programmes', 'primary_url' => '#all-programs',
    'secondary_text' => 'Document Library', 'secondary_text_fr' => 'Bibliothèque de Documents', 'secondary_url' => 'publications',
], 0);

upsertSection($programsId, 'introduction', 'text', 'Program list introduction', [
    'eyebrow' => 'Core Areas of Intervention', 'eyebrow_fr' => "Nos Domaines d'Action",
    'heading' => 'Explore Our 5 Signature Programs', 'heading_fr' => "Découvrez Nos 5 Programmes d'Impact",
    'body_html' => '<p>Each program is custom-tailored to equip Rwandan youth with dignity, resilience, and lifelong self-reliance.</p>',
    'body_html_fr' => '<p>Chaque programme répond aux besoins spécifiques de la jeunesse rwandaise avec des activités concrètes et des résultats mesurables.</p>',
], 1);

upsertSection($programsId, 'cta', 'cta', 'Final call to action', [
    'label' => 'Partner with Our Programs', 'label_fr' => 'Partenariats & Soutien',
    'heading' => "Invest in the Future of Rwanda's Youth", 'heading_fr' => "Investissez dans l'Avenir de la Jeunesse au Rwanda",
    'description' => 'Support vocational scholarships, sports gear, health checkups, and peace camps that directly empower vulnerable adolescents.',
    'description_fr' => "Chaque contribution finance directement des kits d'outils professionnels, des ateliers de consolidation de la paix et des soins de santé essentiels pour les jeunes vulnérables.",
    'primary_text' => 'Donate Now', 'primary_text_fr' => 'Faire un Don', 'primary_url' => 'donate',
    'secondary_text' => 'Partner With Us', 'secondary_text_fr' => 'Devenir Partenaire', 'secondary_url' => 'contact',
], 2);

PageRepository::saveSeo('programs', [
    'meta_title' => 'Our Programs - Vision Jeunesse Nouvelle | 5 Pillars of Youth Empowerment',
    'meta_description' => "Explore Vision Jeunesse Nouvelle's five core programs: Sports, Culture & Arts, Education & TVET, Peace Building, Economic Empowerment, and Youth Health in Rwanda.",
]);

// ============================================================================
// PUBLICATIONS PAGE
// ============================================================================
echo "Seeding Publications page...\n";
$pubId = upsertPage('Publications & Resources', 'publications', 'publications');

upsertSection($pubId, 'hero', 'hero', 'Hero', [
    'heading' => 'Publications & Resources', 'heading_fr' => 'Publications & Ressources',
    'description' => 'Reports, policies, strategic plans and official guidelines from Vision Jeunesse Nouvelle — ready to view or download.',
    'description_fr' => 'Rapports, politiques, plans stratégiques et directives officielles — prêts à consulter ou télécharger.',
], 0);

PageRepository::saveSeo('publications', [
    'meta_title' => 'Publications & Resources - Vision Jeunesse Nouvelle',
    'meta_description' => 'Reports, policies, strategic plans, guidelines and official documents from Vision Jeunesse Nouvelle — ready to view or download.',
]);

// ============================================================================
// STAFF PAGE
// ============================================================================
echo "Seeding Staff page...\n";
$staffPageId = upsertPage('Meet Our Team', 'staff', 'staff');

upsertSection($staffPageId, 'hero', 'hero', 'Hero', [
    'heading' => 'Meet Our Team', 'heading_fr' => 'Rencontrez Notre Équipe',
    'description' => 'Behind Vision Jeunesse Nouvelle is a team of committed people working alongside young people and communities to create opportunities, develop talents and contribute to sustainable development.',
    'description_fr' => 'Derrière Vision Jeunesse Nouvelle se trouve une équipe engagée qui travaille aux côtés des jeunes et des communautés pour créer des opportunités, développer des talents et contribuer au développement durable.',
], 0);

upsertSection($staffPageId, 'cta', 'cta', 'Join our team callout', [
    'heading' => 'Want to join our mission?', 'heading_fr' => 'Vous souhaitez rejoindre notre mission ?',
    'description' => 'Explore volunteer opportunities at Vision Jeunesse Nouvelle.', 'description_fr' => 'Découvrez nos opportunités de bénévolat.',
    'primary_text' => 'Volunteer With Us', 'primary_text_fr' => 'Devenir Bénévole', 'primary_url' => 'volunteer',
    'secondary_text' => 'Contact Us', 'secondary_text_fr' => 'Nous Contacter', 'secondary_url' => 'contact',
], 1);

PageRepository::saveSeo('staff', [
    'meta_title' => 'Meet Our Team - Vision Jeunesse Nouvelle',
    'meta_description' => 'Behind Vision Jeunesse Nouvelle is a team of committed people working alongside young people and communities.',
]);

// ============================================================================
// PARTNERS PAGE
// ============================================================================
echo "Seeding Partners page...\n";
$partnersId = upsertPage('Our Partners & Donors', 'partners', 'partners');

upsertSection($partnersId, 'hero', 'hero', 'Hero', [
    'eyebrow' => 'Strategic Partnerships', 'eyebrow_fr' => 'Partenariats Stratégiques',
    'heading' => 'Our Partners & Donors', 'heading_fr' => 'Nos Partenaires & Bailleurs',
    'description' => 'Collaborating with government agencies, international organizations, and community partners to transform youth development in Rwanda.',
    'description_fr' => "Nous collaborons avec des institutions gouvernementales, des ONG internationales et des donateurs engagés pour maximiser l'impact auprès des jeunes.",
], 0);

upsertSection($partnersId, 'cta', 'cta', 'Partnership callout', [
    'label' => 'Partner With Us', 'label_fr' => 'Collaborez avec nous',
    'heading' => 'Become a Partner with Vision Jeunesse Nouvelle', 'heading_fr' => 'Devenez Partenaire de Vision Jeunesse Nouvelle',
    'description' => 'Join our growing network of donors, technical partners, and community leaders working together to build a brighter future for the youth.',
    'description_fr' => "Ensemble, créons des opportunités durables d'éducation, d'emploi et de paix pour la jeunesse rwandaise.",
    'primary_text' => 'Inquire About Partnership', 'primary_text_fr' => 'Initier un Partenariat', 'primary_url' => 'contact',
    'secondary_text' => 'Support Our Programs', 'secondary_text_fr' => 'Faire un Don', 'secondary_url' => 'donate',
], 1);

PageRepository::saveSeo('partners', [
    'meta_title' => 'Our Partners & Donors - Vision Jeunesse Nouvelle',
    'meta_description' => 'Discover the institutional partners, NGOs, and donors supporting Vision Jeunesse Nouvelle in Rwanda.',
]);

// ============================================================================
// EVENTS PAGE
// ============================================================================
echo "Seeding Events page...\n";
$eventsId = upsertPage('Events & Activities', 'events', 'events');

upsertSection($eventsId, 'hero', 'hero', 'Hero', [
    'eyebrow' => 'Events Calendar', 'eyebrow_fr' => 'Calendrier des Événements',
    'heading' => 'Events & Activities', 'heading_fr' => 'Événements & Activités',
    'description' => 'Join us for empowering workshops, youth leadership summits, sports tournaments, and community gatherings.',
    'description_fr' => 'Rejoignez-nous pour des ateliers stimulants, des sommets de leadership et des célébrations communautaires.',
], 0);

PageRepository::saveSeo('events', [
    'meta_title' => 'Events & Activities - Vision Jeunesse Nouvelle',
    'meta_description' => 'Discover upcoming and past youth summits, vocational workshops, sports events, and community activities at Vision Jeunesse Nouvelle.',
]);

// ============================================================================
// HOME PAGE
// ============================================================================
echo "Seeding Home page...\n";
$homeId = upsertPage('Homepage', 'home', 'home');

$homeStatsSection = upsertSection($homeId, 'stats', 'stats', 'Impact Stats Bar', [], 0);
PageSectionRepository::saveStats($homeStatsSection['id'], [
    ['number' => '5+', 'label' => 'Core Focus Programs', 'label_fr' => 'Programmes principaux', 'is_active' => 1],
    ['number' => '45+', 'label' => 'Staff & Trainers', 'label_fr' => 'Personnel et formateurs', 'is_active' => 1],
    ['number' => '17+', 'label' => 'Partner Institutions', 'label_fr' => 'Partenaires et bailleurs', 'is_active' => 1],
    ['number' => '20+', 'label' => 'Years of Community Service', 'label_fr' => "Années d'Impact", 'is_active' => 1],
]);
echo "    seeded 4 stats rows for section #{$homeStatsSection['id']}.\n";

upsertSection($homeId, 'programs_intro', 'text', 'Featured Programs introduction', [
    'eyebrow' => 'Core Programs', 'eyebrow_fr' => 'Programmes principaux',
    'heading' => 'What We Do', 'heading_fr' => 'Ce que nous faisons',
    'body_html' => '<p>Integrated initiatives tackling education, health, economic opportunity, peace, and culture.</p>',
    'body_html_fr' => '<p>Des initiatives intégrées en faveur de l\'éducation, de la santé, de l\'opportunité économique, de la paix et de la culture.</p>',
], 1);

upsertSection($homeId, 'events_intro', 'text', 'Upcoming Events introduction', [
    'eyebrow' => 'Event Calendar', 'eyebrow_fr' => 'Agenda',
    'heading' => 'Upcoming Events & Workshops', 'heading_fr' => 'Événements à venir',
    'body_html' => '<p>Join our latest community seminars, vocational workshops, and youth leadership events.</p>',
    'body_html_fr' => '<p>Rejoignez nos prochains séminaires communautaires, ateliers professionnels et événements de leadership pour les jeunes.</p>',
], 2);

upsertSection($homeId, 'news_intro', 'text', 'Latest News introduction', [
    'eyebrow' => 'Latest Updates', 'eyebrow_fr' => 'Dernières nouvelles',
    'heading' => 'News & Impact Stories', 'heading_fr' => "Actualités et histoires d'impact",
    'body_html' => '<p>Read about our latest milestones, graduations and community stories.</p>',
    'body_html_fr' => '<p>Découvrez nos dernières avancées, les diplômes remis à nos jeunes et les histoires de nos communautés.</p>',
], 3);

upsertSection($homeId, 'gallery_intro', 'text', 'Gallery highlight introduction', [
    'eyebrow' => 'Stories in Pictures', 'eyebrow_fr' => 'Récits en images',
    'heading' => 'Moments from Our Field Initiatives', 'heading_fr' => "Moments d'impact sur le terrain",
    'body_html' => '<p>Explore photographic journeys of young people mastering skills, creating peace, and building futures.</p>',
    'body_html_fr' => '<p>Découvrez en images la transformation des jeunes et de nos communautés à travers le Rwanda.</p>',
], 4);

upsertSection($homeId, 'partners_intro', 'text', 'Partners introduction', [
    'eyebrow' => 'Our Institutional Partners', 'eyebrow_fr' => 'Nos bailleurs et partenaires',
    'heading' => 'Supported by Leading Organizations', 'heading_fr' => 'Ils nous font confiance',
    'body_html' => '<p>We collaborate with national and global partners committed to sustainable youth development.</p>',
    'body_html_fr' => '<p>Nous travaillons avec des partenaires nationaux et internationaux pour un impact pérenne.</p>',
], 5);

upsertSection($homeId, 'staff_intro', 'text', 'Featured Staff introduction', [
    'eyebrow' => 'Meet Our Team', 'eyebrow_fr' => 'Notre équipe',
    'heading' => 'The People Behind Vision Jeunesse Nouvelle', 'heading_fr' => 'Les personnes derrière Vision Jeunesse Nouvelle',
    'body_html' => '<p>A committed team working alongside young people and communities.</p>',
    'body_html_fr' => '<p>Une équipe engagée au service des jeunes et des communautés.</p>',
], 6);

upsertSection($homeId, 'cta', 'cta', 'Final call to action', [
    'heading' => 'Support Rwandan Youth Today', 'heading_fr' => 'Soutenez la jeunesse rwandaise',
    'description' => 'Your donation directly funds vocational scholarships, starter toolkits for graduates, and youth healthcare.',
    'description_fr' => 'Votre don finance directement des bourses de formation professionnelle, des kits de démarrage pour les diplômés et la santé des jeunes.',
    'primary_text' => 'Make a Donation', 'primary_text_fr' => 'Faire un don', 'primary_url' => 'donate',
], 7);

// No SEO override for Home on purpose. seo_settings holds ONE title and ONE
// description shared by both languages, so seeding English text here forced
// English into the French page's <title> and meta description. home.php
// supplies per-language defaults instead; an admin can still set an override
// in Admin → Pages → Home if they accept it applies to both languages.

// ============================================================================
// NEWS PAGE
// ============================================================================
echo "Seeding News page...\n";
$newsId = upsertPage('Newsroom & Magazine', 'news', 'news');

upsertSection($newsId, 'masthead', 'text', 'Masthead edition label & tagline', [
    'eyebrow' => 'The Official Youth Gazette & Newsroom', 'eyebrow_fr' => 'La Tribune Officielle de la Jeunesse',
    'heading' => 'Education • Vocational Skills • Social Cohesion • Sports & Arts • Impact Stories',
    'heading_fr' => 'Éducation • Métiers • Cohésion Sociale • Sports & Culture • Récits de Transformation',
], 0);

upsertSection($newsId, 'trending_heading', 'text', 'Trending section heading', [
    'eyebrow' => 'Trending Now', 'eyebrow_fr' => 'À la Une',
    'heading' => "Editor's Essential Picks", 'heading_fr' => 'Les Incontournables de la Rédaction',
], 1);

upsertSection($newsId, 'photo_dispatches', 'text', 'Photo dispatches intro', [
    'eyebrow' => 'Field Dispatches', 'eyebrow_fr' => 'Galerie Reportage',
    'heading' => 'Moments in the Field', 'heading_fr' => 'Moments Forts en Images',
    'body_html' => '<p>Authentic captures from our vocational classrooms, sports tournaments, and holiday camp programs in Rubavu.</p>',
    'body_html_fr' => "<p>Immersion au cœur des ateliers d'apprentissage, tournois sportifs et activités de la Colonie de Vacances à Rubavu.</p>",
], 2);

upsertSection($newsId, 'newsletter', 'text', 'Newsletter box heading', [
    'eyebrow' => 'VJN Dispatch', 'eyebrow_fr' => 'Abonnement Gazette',
    'heading' => 'Stay Informed with the Youth Dispatch', 'heading_fr' => 'Recevez le Magazine dans votre Boîte Mail',
    'body_html' => '<p>Subscribe to our monthly editorial briefing for inspiring stories, research publications, and upcoming community initiatives.</p>',
    'body_html_fr' => '<p>Inscrivez-vous à notre synthèse mensuelle pour découvrir nos réussites, nos publications de recherche et les opportunités pour les jeunes.</p>',
], 3);

PageRepository::saveSeo('news', [
    'meta_title' => 'Newsroom & Youth Magazine | Vision Jeunesse Nouvelle',
    'meta_description' => 'Explore the official Vision Jeunesse Nouvelle magazine: breaking news, youth success stories, community initiatives, and field reports from Rubavu, Rwanda.',
]);

// ============================================================================
// GALLERY PAGE
// ============================================================================
echo "Seeding Gallery page...\n";
$galleryId = upsertPage('Photo Gallery & Visual Stories', 'gallery', 'gallery');

upsertSection($galleryId, 'hero', 'hero', 'Hero', [
    'eyebrow' => 'Stories in Pictures', 'eyebrow_fr' => 'Récits en Images',
    'heading' => 'Our Visual Stories', 'heading_fr' => 'Notre Galerie Visuelle',
    'description' => "Explore moments from Vision Jeunesse Nouvelle's impactful work empowering young people, families, and communities across Rwanda.",
    'description_fr' => "Explorez en images les moments forts, les réussites et le travail quotidien de Vision Jeunesse Nouvelle auprès des jeunes et des communautés au Rwanda.",
], 0);

PageRepository::saveSeo('gallery', [
    'meta_title' => 'Photo Gallery & Visual Stories | Vision Jeunesse Nouvelle',
    'meta_description' => "Explore moments and visual stories from Vision Jeunesse Nouvelle's transformative work empowering youth and communities across Rwanda.",
]);

// ============================================================================
// DONATE PAGE
// ============================================================================
echo "Seeding Donate page...\n";
$donateId = upsertPage('Make a Donation', 'donate', 'donate');

upsertSection($donateId, 'hero', 'hero', 'Hero', [
    'eyebrow' => 'Every Gift Changes Lives', 'eyebrow_fr' => 'Chaque Don Compte',
    'heading' => 'Invest in the Future of Rwandan Youth', 'heading_fr' => "Investissez dans l'Avenir de la Jeunesse",
    'description' => 'Your generous contribution provides vocational scholarships, healthcare, and starter toolkits to help vulnerable youth transition from poverty to financial independence.',
    'description_fr' => "Votre contribution offre des bourses d'études techniques, des soins médicaux et des kits d'outils professionnels pour aider les jeunes vulnérables à devenir autonomes.",
], 0);

$donateStatsSection = upsertSection($donateId, 'hero_stats', 'stats', 'Hero impact stats', [], 1);
PageSectionRepository::saveStats($donateStatsSection['id'], [
    ['number' => '1,250+', 'label' => 'Youth Empowered', 'label_fr' => 'Bénéficiaires Soutenus', 'is_active' => 1],
    ['number' => '100%', 'label' => 'Direct Impact', 'label_fr' => 'Affectation Directe', 'is_active' => 1],
]);
echo "    seeded 2 stats rows for section #{$donateStatsSection['id']}.\n";

upsertSection($donateId, 'tiers_intro', 'text', 'Impact tiers introduction', [
    'eyebrow' => 'Your Impact in Action', 'eyebrow_fr' => 'Transparence & Impact',
    'heading' => 'How Your Gift Makes a Concrete Difference', 'heading_fr' => 'Ce Que Permet Votre Don',
    'body_html' => '<p>Every dollar and Rwandan Franc directly fuels on-the-ground youth transformation.</p>',
    'body_html_fr' => '<p>Chaque dollar et franc rwandais contribue directement aux programmes de terrain.</p>',
], 2);

PageRepository::saveSeo('donate', [
    'meta_title' => 'Make a Donation | Empower Rwandan Youth',
    'meta_description' => 'Make a secure online donation via MTN Mobile Money, Airtel Money, PayPal, or Bank Transfer to support Vision Jeunesse Nouvelle youth programs in Rwanda.',
]);

echo "Done.\n";
