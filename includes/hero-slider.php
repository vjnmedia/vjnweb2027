<?php
/**
 * Homepage Hero Slider
 *
 * CMS-driven editorial hero. Renders whatever `hero_slides` says is live right
 * now; if nothing is, falls back to a static hero so the homepage can never
 * come up broken.
 *
 * Expects: $lang / $isFr from the including page.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

require_once INCLUDES_DIR . '/hero-image.php';

$isFr = $isFr ?? (($_SESSION['language'] ?? 'en') === 'fr');

// Never let a slider query take down the homepage
$heroSlides = [];
try {
    if (class_exists('HeroSlideRepository')) {
        $heroSlides = HeroSlideRepository::getActive();
    }
} catch (Throwable $e) {
    error_log('Hero slider lookup failed: ' . $e->getMessage());
}

/** Render a headline, honouring editor line breaks without allowing markup. */
$heroHeadline = function ($text) {
    $lines = preg_split('/\r\n|\r|\n/', trim((string)$text));
    $out = [];
    foreach ($lines as $line) {
        if (trim($line) !== '') {
            $out[] = '<span class="hero-slide__line">' . e(trim($line)) . '</span>';
        }
    }
    return implode('', $out);
};

/** CTA hrefs may be a site path or an absolute URL. */
$heroHref = function ($value) {
    $value = trim((string)$value);
    if ($value === '') {
        return '';
    }
    if (preg_match('#^(https?://|mailto:|tel:|/)#i', $value)) {
        return $value;
    }
    return url($value);
};

// ---------------------------------------------------------------------------
// Fallback hero (§25) — used when no slide is live
// ---------------------------------------------------------------------------
if (empty($heroSlides)) {
    $heroSlides = [[
        'id'               => 0,
        'eyebrow'          => 'VISION JEUNESSE NOUVELLE',
        'title'            => $isFr
            ? "Autonomiser les jeunes.\nBâtir un avenir meilleur."
            : "Empowering Young People.\nBuilding a Better Future.",
        'description'      => $isFr
            ? 'Vision Jeunesse Nouvelle accompagne les jeunes Rwandais à travers l\'éducation, le sport, la paix, l\'entrepreneuriat et la santé.'
            : 'Vision Jeunesse Nouvelle works alongside young Rwandans through education, sport, peace building, enterprise and health.',
        'desktop_image'    => 'assets/images/hero/youth-1920.jpg',
        'mobile_image'     => 'assets/images/hero/youth-m-900.jpg',
        'alt_text'         => $isFr
            ? 'Des jeunes lors d\'un rassemblement de Vision Jeunesse Nouvelle'
            : 'Young people at a Vision Jeunesse Nouvelle gathering',
        'focal_x'          => 58,
        'focal_y'          => 40,
        'text_align'       => 'left',
        'overlay_strength' => 72,
        'badge'            => null,
        'primary_cta_text'   => $isFr ? 'Découvrir nos programmes' : 'Explore Our Programs',
        'primary_cta_url'    => 'programs',
        'secondary_cta_text' => $isFr ? 'À propos' : 'About Us',
        'secondary_cta_url'  => 'about',
    ]];
}

$slideCount = count($heroSlides);
$isSingle   = ($slideCount === 1);

// Preload only the first slide's art (§26)
$heroPreload = heroPreloadTag($heroSlides[0]);
?>
<?php if ($heroPreload): ?>
<?php /* Emitted here rather than in <head> so the hero stays self-contained */ ?>
<?php echo $heroPreload; ?>
<?php endif; ?>

<section class="hero<?php echo $isSingle ? ' hero--single' : ''; ?><?php echo $slideCount > 4 ? ' hero--many' : ''; ?>"
         data-hero
         data-hero-interval="6500"
         aria-roledescription="carousel"
         aria-label="<?php echo attr($isFr ? 'Diaporama de présentation' : 'Featured highlights'); ?>">

    <div class="hero__viewport" data-hero-viewport>
        <?php foreach ($heroSlides as $i => $slideRow):
            $slide   = HeroSlideRepository::localize($slideRow, $isFr);
            $active  = ($i === 0);
            $align   = ($slide['text_align'] ?? 'left') === 'right' ? 'right' : 'left';
            $overlay = max(0, min(100, (int)($slide['overlay_strength'] ?? 70))) / 100;

            $primaryHref   = $heroHref($slide['primary_cta_url'] ?? '');
            $secondaryHref = $heroHref($slide['secondary_cta_url'] ?? '');
            $primaryText   = trim((string)($slide['l_primary_text'] ?? ''));
            $secondaryText = trim((string)($slide['l_secondary_text'] ?? ''));
        ?>
        <article class="hero-slide hero-slide--<?php echo $align; ?><?php echo $active ? ' is-active' : ''; ?>"
                 data-hero-slide
                 role="group"
                 aria-roledescription="<?php echo attr($isFr ? 'diapositive' : 'slide'); ?>"
                 aria-label="<?php echo $i + 1; ?> / <?php echo $slideCount; ?><?php echo !empty($slide['l_eyebrow']) ? ' — ' . attr($slide['l_eyebrow']) : ''; ?>"
                 style="--hero-overlay: <?php echo $overlay; ?>;"
                 <?php echo $active ? '' : 'aria-hidden="true" inert'; ?>>

            <div class="hero-slide__media">
                <?php echo heroPicture($slide, $active); ?>
            </div>

            <div class="hero-slide__scrim" aria-hidden="true"></div>

            <div class="container hero-slide__inner">
                <div class="hero-slide__content">

                    <?php if (!empty($slide['l_eyebrow'])): ?>
                        <p class="hero-slide__eyebrow"><?php echo e($slide['l_eyebrow']); ?></p>
                    <?php endif; ?>

                    <?php
                    // Exactly one H1 on the page: the first slide carries the
                    // homepage's primary message, the rest are section headings.
                    $tag = $active ? 'h1' : 'h2';
                    ?>
                    <<?php echo $tag; ?> class="hero-slide__title"><?php echo $heroHeadline($slide['l_title']); ?></<?php echo $tag; ?>>

                    <?php if (!empty($slide['l_description'])): ?>
                        <p class="hero-slide__desc"><?php echo e($slide['l_description']); ?></p>
                    <?php endif; ?>

                    <?php
                    // Key facts, typed as "One | Two | Three"; at most three are shown.
                    $facts = array_slice(array_filter(array_map('trim', explode('|', (string)($slide['l_highlights'] ?? '')))), 0, 3);
                    ?>
                    <?php if ($facts): ?>
                        <ul class="hero-slide__facts">
                            <?php foreach ($facts as $fact): ?>
                                <li><?php echo e($fact); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if (($primaryText !== '' && $primaryHref !== '') || ($secondaryText !== '' && $secondaryHref !== '')): ?>
                        <div class="hero-slide__ctas">
                            <?php if ($primaryText !== '' && $primaryHref !== ''): ?>
                                <a class="hero-btn hero-btn--primary" href="<?php echo attr($primaryHref); ?>">
                                    <span><?php echo e($primaryText); ?></span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                            <?php if ($secondaryText !== '' && $secondaryHref !== ''): ?>
                                <a class="hero-btn hero-btn--ghost" href="<?php echo attr($secondaryHref); ?>">
                                    <span><?php echo e($secondaryText); ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($slide['badge'])): ?>
                        <p class="hero-slide__badge">
                            <span class="hero-slide__badge-rule" aria-hidden="true"></span>
                            <?php echo e($slide['badge']); ?>
                        </p>
                    <?php endif; ?>

                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <?php if (!$isSingle): ?>
    <div class="hero__controls">
        <div class="container hero__controls-inner">

            <ol class="hero__tabs" data-hero-tabs>
                <?php foreach ($heroSlides as $i => $slideRow):
                    $s = HeroSlideRepository::localize($slideRow, $isFr);
                ?>
                    <li>
                        <button type="button"
                                class="hero__tab<?php echo $i === 0 ? ' is-active' : ''; ?>"
                                data-hero-goto="<?php echo $i; ?>"
                                aria-label="<?php echo attr(($isFr ? 'Aller à la diapositive ' : 'Go to slide ') . ($i + 1) . ($s['l_eyebrow'] ? ': ' . $s['l_eyebrow'] : '')); ?>"
                                <?php echo $i === 0 ? 'aria-current="true"' : ''; ?>>
                            <span class="hero__tab-num"><?php echo str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
                            <span class="hero__tab-track" aria-hidden="true">
                                <span class="hero__tab-fill"></span>
                            </span>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ol>

            <div class="hero__nav">
                <button type="button" class="hero__nav-btn" data-hero-prev
                        aria-label="<?php echo attr($isFr ? 'Diapositive précédente' : 'Previous slide'); ?>">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                </button>

                <button type="button" class="hero__nav-btn hero__nav-btn--play" data-hero-toggle
                        aria-label="<?php echo attr($isFr ? 'Mettre en pause le diaporama' : 'Pause slideshow'); ?>"
                        data-label-play="<?php echo attr($isFr ? 'Lancer le diaporama' : 'Play slideshow'); ?>"
                        data-label-pause="<?php echo attr($isFr ? 'Mettre en pause le diaporama' : 'Pause slideshow'); ?>">
                    <i class="bi bi-pause-fill" aria-hidden="true" data-hero-toggle-icon></i>
                </button>

                <button type="button" class="hero__nav-btn" data-hero-next
                        aria-label="<?php echo attr($isFr ? 'Diapositive suivante' : 'Next slide'); ?>">
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </button>
            </div>

        </div>
    </div>
    <?php endif; ?>

    <p class="visually-hidden" aria-live="polite" data-hero-status></p>
</section>
