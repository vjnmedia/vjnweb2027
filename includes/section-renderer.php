<?php
/**
 * Generic Section Renderer
 *
 * Renders one page_sections row as public-facing HTML, for a custom page
 * built entirely from CMS sections (template = 'default' — a page with no
 * bespoke hand-built layout of its own). Fixed-template pages (About,
 * Contact, ...) do NOT use this: their own PHP templates read individual
 * fields via page_section() and lay them out inside a purpose-built design.
 *
 * This is the one place "admin picks a section type, gets a component" is
 * literally true — the controlled component library referenced throughout
 * the Page CMS, kept intentionally small (the six types already used
 * elsewhere) rather than a general-purpose page-builder widget set.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

/**
 * @param array $section A decoded page_sections row (from PageSectionRepository),
 *                        i.e. it has a 'content' array already json_decode()'d.
 * @param bool  $isFr
 */
function renderSection(array $section, $isFr) {
    if (empty($section['is_visible'])) {
        return;
    }
    $c = $section['content'];
    $pick = function ($key) use ($c, $isFr) {
        if ($isFr && !empty($c[$key . '_fr'])) {
            return $c[$key . '_fr'];
        }
        return $c[$key] ?? '';
    };

    switch ($section['section_type']) {
        case 'hero':
            renderHeroSection($pick);
            break;
        case 'text':
            if (($section['section_key'] ?? '') === 'mission_vision' || !empty($c['mission_heading']) || !empty($c['vision_heading'])) {
                renderMissionVisionSection($pick);
                break;
            }
            renderTextSection($pick);
            break;
        case 'mission_vision':
            renderMissionVisionSection($pick);
            break;
        case 'text_image':
            renderTextImageSection($pick, $c);
            break;
        case 'stats':
            renderStatsSection($pick, PageSectionRepository::getStats($section['id']), $isFr);
            break;
        case 'cta':
            renderCtaSection($pick);
            break;
        case 'quote':
            renderQuoteSection($pick, $c);
            break;
    }
}

function renderHeroSection($pick) { ?>
<section class="py-5 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #0d47a1 0%, #00695c 100%);">
    <div class="container position-relative py-4" style="z-index: 2;">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <?php if ($pick('eyebrow')): ?>
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm"><?php echo e($pick('eyebrow')); ?></span>
                <?php endif; ?>
                <?php if ($pick('heading')): ?><h1 class="display-4 fw-bold mb-3"><?php echo e($pick('heading')); ?></h1><?php endif; ?>
                <?php if ($pick('description')): ?><p class="lead text-white-50 mb-4"><?php echo e($pick('description')); ?></p><?php endif; ?>
                <?php if ($pick('primary_text') && $pick('primary_url')): ?>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?php echo url($pick('primary_url')); ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-4 shadow"><?php echo e($pick('primary_text')); ?></a>
                    <?php if ($pick('secondary_text') && $pick('secondary_url')): ?>
                    <a href="<?php echo url($pick('secondary_url')); ?>" class="btn btn-outline-light btn-lg rounded-pill fw-semibold px-4"><?php echo e($pick('secondary_text')); ?></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php }

function renderTextSection($pick) { ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-lg-8">
                <?php if ($pick('eyebrow')): ?>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2"><?php echo e($pick('eyebrow')); ?></span>
                <?php endif; ?>
                <?php if ($pick('heading')): ?><h2 class="display-5 fw-bold text-dark mb-3"><?php echo e($pick('heading')); ?></h2><?php endif; ?>
            </div>
        </div>
        <?php if ($pick('body_html')): ?>
        <div class="row justify-content-center">
            <div class="col-lg-8 text-muted" style="line-height: 1.8;"><?php echo $pick('body_html'); ?></div>
        </div>
        <?php endif; ?>
        <?php if ($pick('button_text') && $pick('button_url')): ?>
        <div class="text-center mt-4">
            <a href="<?php echo url($pick('button_url')); ?>" class="btn btn-primary rounded-pill px-4 fw-semibold"><?php echo e($pick('button_text')); ?></a>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php }

function renderTextImageSection($pick, $c) {
    $imagePosition = ($c['image_position'] ?? 'right') === 'left' ? 'left' : 'right';
    $imageUrl = !empty($c['image']) ? media_url($c['image']) : '';
    ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <?php if ($imageUrl): ?>
            <div class="col-lg-6 <?php echo $imagePosition === 'left' ? 'order-lg-1' : 'order-lg-2'; ?>">
                <img src="<?php echo attr($imageUrl); ?>" alt="<?php echo attr($pick('heading')); ?>" class="img-fluid rounded-4 shadow-sm w-100" style="aspect-ratio: 4/3; object-fit: cover;">
            </div>
            <?php endif; ?>
            <div class="col-lg-<?php echo $imageUrl ? '6' : '12'; ?> <?php echo $imagePosition === 'left' ? 'order-lg-2' : 'order-lg-1'; ?>">
                <?php if ($pick('eyebrow')): ?>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2"><?php echo e($pick('eyebrow')); ?></span>
                <?php endif; ?>
                <?php if ($pick('heading')): ?><h2 class="display-6 fw-bold text-dark mb-3"><?php echo e($pick('heading')); ?></h2><?php endif; ?>
                <?php if ($pick('body_html')): ?><div class="text-muted mb-3" style="line-height: 1.8;"><?php echo $pick('body_html'); ?></div><?php endif; ?>
                <?php if ($pick('button_text') && $pick('button_url')): ?>
                <a href="<?php echo url($pick('button_url')); ?>" class="btn btn-primary rounded-pill px-4 fw-semibold"><?php echo e($pick('button_text')); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php }

function renderStatsSection($pick, array $stats, $isFr) { ?>
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <?php if ($pick('heading')): ?>
        <h2 class="display-6 fw-bold text-dark text-center mb-5"><?php echo e($pick('heading')); ?></h2>
        <?php endif; ?>
        <?php $colors = ['primary', 'success', 'warning', 'info', 'danger']; ?>
        <div class="row text-center g-4">
            <?php foreach ($stats as $i => $stat): ?>
            <div class="col-6 col-md-3">
                <div class="display-6 fw-bold text-<?php echo $colors[$i % count($colors)]; ?> mb-1"><?php echo e($stat['number']); ?></div>
                <div class="small text-muted fw-semibold text-uppercase"><?php echo $isFr ? e($stat['label_fr'] ?: $stat['label']) : e($stat['label']); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php }

function renderCtaSection($pick) { ?>
<section class="py-5 text-white text-center position-relative overflow-hidden" style="background: linear-gradient(135deg, #0d47a1 0%, #00897b 100%);">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php if ($pick('label')): ?>
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm"><?php echo e($pick('label')); ?></span>
                <?php endif; ?>
                <?php if ($pick('heading')): ?><h2 class="display-5 fw-bold mb-3"><?php echo e($pick('heading')); ?></h2><?php endif; ?>
                <?php if ($pick('description')): ?><p class="lead text-white-50 mb-4"><?php echo e($pick('description')); ?></p><?php endif; ?>
                <?php if ($pick('primary_text') && $pick('primary_url')): ?>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?php echo url($pick('primary_url')); ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark px-5 shadow"><?php echo e($pick('primary_text')); ?></a>
                    <?php if ($pick('secondary_text') && $pick('secondary_url')): ?>
                    <a href="<?php echo url($pick('secondary_url')); ?>" class="btn btn-outline-light btn-lg rounded-pill fw-semibold px-4"><?php echo e($pick('secondary_text')); ?></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php }

function renderQuoteSection($pick, $c) {
    $imageUrl = !empty($c['image']) ? media_url($c['image']) : '';
    ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-7">
                <?php if ($imageUrl): ?>
                <img src="<?php echo attr($imageUrl); ?>" alt="<?php echo attr($pick('author')); ?>" class="rounded-circle mb-3 shadow-sm" style="width: 88px; height: 88px; object-fit: cover;">
                <?php endif; ?>
                <?php if ($pick('quote')): ?>
                <blockquote class="fs-4 fst-italic text-dark mb-3">&ldquo;<?php echo e($pick('quote')); ?>&rdquo;</blockquote>
                <?php endif; ?>
                <?php if ($pick('author')): ?>
                <div class="fw-bold text-dark"><?php echo e($pick('author')); ?></div>
                <?php endif; ?>
                <?php if ($pick('role')): ?>
                <div class="small text-muted"><?php echo e($pick('role')); ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php }

function renderMissionVisionSection($pick) { ?>
<section class="py-5 bg-white">
    <div class="container py-lg-4">
        <div class="text-center max-w-700 mx-auto mb-5">
            <?php if ($pick('eyebrow')): ?>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="bi bi-compass me-1"></i><?php echo e($pick('eyebrow')); ?>
            </span>
            <?php endif; ?>
            <?php if ($pick('heading')): ?><h2 class="display-5 fw-bold text-dark mb-3"><?php echo e($pick('heading')); ?></h2><?php endif; ?>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="p-4 p-md-5 rounded-4 h-100 text-white shadow" style="background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-eye-fill fs-2 text-warning"></i>
                        <h3 class="h4 fw-bold mb-0 text-white"><?php echo e($pick('vision_heading') ?: 'Vision'); ?></h3>
                    </div>
                    <div class="text-white-50" style="line-height: 1.8;"><?php echo $pick('vision_body'); ?></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-4 p-md-5 rounded-4 h-100 text-white shadow" style="background: linear-gradient(135deg, #004d40 0%, #00897b 100%);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-bullseye fs-2 text-warning"></i>
                        <h3 class="h4 fw-bold mb-0 text-white"><?php echo e($pick('mission_heading') ?: 'Mission'); ?></h3>
                    </div>
                    <div class="text-white-50" style="line-height: 1.8;"><?php echo $pick('mission_body'); ?></div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php }
