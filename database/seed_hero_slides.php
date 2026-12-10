<?php
/**
 * Hero Slider Seeder — Vision Jeunesse Nouvelle
 * ============================================================================
 * Builds the five launch slides for the homepage hero: derives the responsive
 * image ladder from the original VJN photography, then upserts the slide rows.
 *
 * Run:  php database/seed_hero_slides.php
 *
 * Idempotent — matches on `title`, so re-running refreshes rather than
 * duplicating. Editors' later changes to copy will be overwritten, so this is
 * a seeding tool, not a sync tool.
 *
 * COPY POLICY: every claim below is grounded in content already in this
 * project — the `programs` table descriptions, the 2002 founding year recorded
 * in site_settings and about.php, and the Rubavu location in site_settings.
 * No statistics have been invented.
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
require_once INCLUDES_DIR . '/hero-image.php';

$IMG = PUBLIC_DIR . '/assets/images/';

/**
 * Slide definitions.
 * `focal` steers both the generated crop and the CSS object-position, keeping
 * faces clear of the headline — see the composition review in §6.
 */
$slides = [
    [
        'base'    => 'youth',
        'source'  => 'home/1O0A0818.JPG',
        'focal'   => ['x' => 58, 'y' => 40],
        'row' => [
            'eyebrow'     => 'YOUTH DEVELOPMENT',
            'title'       => "Empowering Young People.\nBuilding a Better Future.",
            'description' => 'Vision Jeunesse Nouvelle works alongside young Rwandans to develop their talents, capacities and opportunities for sustainable and inclusive development.',
            'eyebrow_fr'     => 'DÉVELOPPEMENT DES JEUNES',
            'title_fr'       => "Autonomiser les jeunes.\nBâtir un avenir meilleur.",
            'description_fr' => 'Vision Jeunesse Nouvelle accompagne les jeunes Rwandais dans le développement de leurs talents, de leurs capacités et de leurs opportunités, pour un développement durable et inclusif.',
            'alt_text'    => 'Young people at a Vision Jeunesse Nouvelle gathering cheering with their hands raised',
            'badge'       => 'SINCE 2002',
            'primary_cta_text'      => 'Explore Our Programs',
            'primary_cta_text_fr'   => 'Découvrir nos programmes',
            'primary_cta_url'       => 'programs',
            'secondary_cta_text'    => 'Discover Vision Jeunesse Nouvelle',
            'secondary_cta_text_fr' => 'À propos de Vision Jeunesse Nouvelle',
            'secondary_cta_url'     => 'about',
            'text_align'       => 'left',
            'overlay_strength' => 72,
        ],
    ],
    [
        'base'   => 'skills',
        'source' => 'home/mechanics.JPG',
        'focal'  => ['x' => 62, 'y' => 50],
        'row' => [
            'eyebrow'     => 'SKILLS & EDUCATION',
            'title'       => "Skills That Open Doors.\nOpportunities That Change Lives.",
            'description' => 'Through the VJN Vocational Training Centre, young people gain market-driven trades, certified technical qualifications and the business acumen to put them to work.',
            'eyebrow_fr'     => 'COMPÉTENCES & ÉDUCATION',
            'title_fr'       => "Des compétences qui ouvrent des portes.\nDes opportunités qui changent des vies.",
            'description_fr' => 'Au Centre de Formation Professionnelle de VJN, les jeunes acquièrent des métiers porteurs, des qualifications techniques certifiées et le sens des affaires.',
            'alt_text'    => 'Vocational training students in workwear observing an automotive repair session at the VJN training centre',
            'badge'       => null,
            'primary_cta_text'      => 'Explore Education',
            'primary_cta_text_fr'   => 'Découvrir l\'éducation',
            'primary_cta_url'       => 'programs/education',
            'secondary_cta_text'    => 'Download Brochure',
            'secondary_cta_text_fr' => 'Télécharger la brochure',
            'secondary_cta_url'     => 'programs/education/brochure',
            'text_align'       => 'left',
            'overlay_strength' => 70,
        ],
    ],
    [
        'base'   => 'talent',
        'source' => 'home-slider/karate.JPG',
        'focal'  => ['x' => 70, 'y' => 45],
        'row' => [
            'eyebrow'     => 'SPORTS • CULTURE • ARTS',
            'title'       => 'Talent Needs a Place to Grow.',
            'description' => 'From football, karate and swimming to traditional dance, theatre and the creative arts, Vision Jeunesse Nouvelle builds the spaces where young people discover and share their talent.',
            'eyebrow_fr'     => 'SPORT • CULTURE • ARTS',
            'title_fr'       => 'Le talent a besoin d\'un espace pour grandir.',
            'description_fr' => 'Du football au karaté et à la natation, en passant par la danse traditionnelle, le théâtre et les arts créatifs, Vision Jeunesse Nouvelle crée les espaces où les jeunes découvrent et partagent leur talent.',
            'alt_text'    => 'Young martial arts students in uniform performing a karate demonstration at a Vision Jeunesse Nouvelle event',
            'badge'       => null,
            'primary_cta_text'      => 'Explore the Program',
            'primary_cta_text_fr'   => 'Découvrir le programme',
            'primary_cta_url'       => 'programs/sports-culture-arts',
            'secondary_cta_text'    => 'All Programs',
            'secondary_cta_text_fr' => 'Tous les programmes',
            'secondary_cta_url'     => 'programs',
            'text_align'       => 'left',
            'overlay_strength' => 76,
        ],
    ],
    [
        'base'   => 'livelihoods',
        'source' => 'home-slider/economic.jpg',
        'focal'  => ['x' => 66, 'y' => 50],
        'row' => [
            'eyebrow'     => 'ECONOMIC EMPOWERMENT',
            'title'       => 'From Skills to Opportunity.',
            'description' => 'Village savings groups, start-up toolkits and cooperative business support help young people turn training into a livelihood they own.',
            'eyebrow_fr'     => 'AUTONOMISATION ÉCONOMIQUE',
            'title_fr'       => 'De la compétence à l\'opportunité.',
            'description_fr' => 'Groupes d\'épargne villageois, kits de démarrage et appui aux coopératives : les jeunes transforment leur formation en un métier qui leur appartient.',
            'alt_text'    => 'A young woman working at a sewing machine in her tailoring workshop supported by Vision Jeunesse Nouvelle',
            'badge'       => null,
            'primary_cta_text'      => 'Explore Economic Empowerment',
            'primary_cta_text_fr'   => 'Découvrir l\'autonomisation économique',
            'primary_cta_url'       => 'programs/economic-empowerment',
            'secondary_cta_text'    => 'All Programs',
            'secondary_cta_text_fr' => 'Tous les programmes',
            'secondary_cta_url'     => 'programs',
            'text_align'       => 'left',
            'overlay_strength' => 74,
        ],
    ],
    [
        'base'   => 'impact',
        'source' => 'home/certified.jpg',
        'focal'  => ['x' => 60, 'y' => 40],
        'row' => [
            'eyebrow'     => 'OUR IMPACT',
            'title'       => 'Together, We Turn Potential Into Possibility.',
            'description' => 'Across five integrated programs, Vision Jeunesse Nouvelle works with young people and communities in Rubavu to create opportunities for growth and participation.',
            'eyebrow_fr'     => 'NOTRE IMPACT',
            'title_fr'       => 'Ensemble, transformons le potentiel en possibilités.',
            'description_fr' => 'À travers cinq programmes intégrés, Vision Jeunesse Nouvelle travaille avec les jeunes et les communautés de Rubavu pour créer des opportunités de croissance et de participation.',
            'alt_text'    => 'Young graduates holding their certificates after completing a Vision Jeunesse Nouvelle training program',
            'badge'       => 'RUBAVU DISTRICT • RWANDA',
            'primary_cta_text'      => 'Discover Our Impact',
            'primary_cta_text_fr'   => 'Découvrir notre impact',
            'primary_cta_url'       => 'about',
            'secondary_cta_text'    => 'Publications',
            'secondary_cta_text_fr' => 'Publications',
            'secondary_cta_url'     => 'publications',
            'text_align'       => 'left',
            'overlay_strength' => 72,
        ],
    ],
];

echo "VJN Hero Slider — seeding " . count($slides) . " slides\n";
echo str_repeat('=', 66) . "\n\n";

$order = 1;
foreach ($slides as $slide) {
    $sourceAbs = $IMG . $slide['source'];
    printf("[%d] %s\n", $order, $slide['row']['eyebrow']);

    if (!is_file($sourceAbs)) {
        echo "    SKIPPED — source not found: {$slide['source']}\n\n";
        continue;
    }

    // Desktop: 16:9 ladder
    $d = generateHeroDerivatives($sourceAbs, $slide['base'], HERO_DESKTOP_WIDTHS, 16 / 9, $slide['focal']);
    if (!$d['ok']) {
        echo "    FAILED (desktop): {$d['error']}\n\n";
        continue;
    }
    printf("    desktop  %-58s\n", implode(', ', $d['written']));

    // Mobile: a taller 3:4 crop, not just a squeezed desktop frame (§8)
    $m = generateHeroDerivatives($sourceAbs, $slide['base'] . '-m', HERO_MOBILE_WIDTHS, 3 / 4, $slide['focal']);
    printf("    mobile   %-58s\n", $m['ok'] ? implode(', ', $m['written']) : 'FAILED: ' . $m['error']);

    $row = $slide['row'];
    $row['desktop_image'] = $d['stored'];
    $row['mobile_image']  = $m['ok'] ? $m['stored'] : null;
    $row['focal_x']       = $slide['focal']['x'];
    $row['focal_y']       = $slide['focal']['y'];
    $row['display_order'] = $order;
    $row['status']        = 'published';
    $row['start_at']      = null;
    $row['end_at']        = null;
    $row['updated_at']    = date('Y-m-d H:i:s');

    $existing = Database::fetchOne("SELECT id FROM hero_slides WHERE title = ? LIMIT 1", [$row['title']]);
    if ($existing) {
        Database::update('hero_slides', $row, 'id = ?', [$existing['id']]);
        printf("    row      updated (id %d)\n\n", $existing['id']);
    } else {
        $row['created_at'] = date('Y-m-d H:i:s');
        $id = Database::insert('hero_slides', $row);
        printf("    row      created (id %s)\n\n", $id);
    }

    $order++;
}

$live = Database::fetchAll("SELECT display_order, status, eyebrow FROM hero_slides ORDER BY display_order");
echo str_repeat('=', 66) . "\n";
echo "Slides now in the database:\n";
foreach ($live as $l) {
    printf("  %d. [%-9s] %s\n", $l['display_order'], $l['status'], $l['eyebrow']);
}
echo "\nDone.\n";
