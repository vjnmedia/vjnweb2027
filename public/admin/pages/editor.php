<?php
/**
 * Admin — Page Editor
 * Edits the curated content sections of one page (fixed-template pages like
 * About/Contact have a developer-defined set of allowed sections; a custom
 * page created via Admin → Pages → New Page can add any of the shared
 * section types freely).
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();
require_once INCLUDES_DIR . '/upload.php';

/** Section keys/types a fixed-template page's PHP is built to render. */
const PAGE_TEMPLATE_SECTIONS = [
    'about' => [
        'hero'           => ['type' => 'hero',       'label' => 'Hero'],
        'stats'          => ['type' => 'stats',      'label' => 'Key Impact Stats'],
        'introduction'   => ['type' => 'text',       'label' => 'Our Story Introduction'],
        'mission_vision' => ['type' => 'text',       'label' => 'Mission & Vision'],
        'values'         => ['type' => 'text',       'label' => 'Core Values Heading'],
        'approach'       => ['type' => 'text',       'label' => 'Program Pillars Introduction'],
        'partners_cta'   => ['type' => 'text',       'label' => 'Partners Callout'],
        'location'       => ['type' => 'text_image', 'label' => 'Campus Location'],
        'cta'            => ['type' => 'cta',        'label' => 'Final Call to Action'],
    ],
    'contact' => [
        'hero'        => ['type' => 'hero', 'label' => 'Hero'],
        'map_heading' => ['type' => 'text', 'label' => 'Map Section Heading'],
    ],
    'programs' => [
        'hero'         => ['type' => 'hero', 'label' => 'Hero'],
        'introduction' => ['type' => 'text', 'label' => 'Program List Introduction'],
        'cta'          => ['type' => 'cta',  'label' => 'Final Call to Action'],
    ],
    'publications' => [
        'hero' => ['type' => 'hero', 'label' => 'Hero'],
    ],
    'staff' => [
        'hero' => ['type' => 'hero', 'label' => 'Hero'],
        'cta'  => ['type' => 'cta',  'label' => 'Join Our Team Callout'],
    ],
    'partners' => [
        'hero' => ['type' => 'hero', 'label' => 'Hero'],
        'cta'  => ['type' => 'cta',  'label' => 'Partnership Callout'],
    ],
    'events' => [
        'hero' => ['type' => 'hero', 'label' => 'Hero'],
    ],
    'gallery' => [
        'hero' => ['type' => 'hero', 'label' => 'Hero'],
    ],
    'donate' => [
        'hero'        => ['type' => 'hero',  'label' => 'Hero'],
        'hero_stats'  => ['type' => 'stats', 'label' => 'Hero Impact Stats'],
        'tiers_intro' => ['type' => 'text',  'label' => 'Impact Tiers Introduction'],
    ],
    'news' => [
        'masthead'          => ['type' => 'text', 'label' => 'Masthead Edition Label & Tagline'],
        'trending_heading'  => ['type' => 'text', 'label' => 'Trending Section Heading'],
        'photo_dispatches'  => ['type' => 'text', 'label' => 'Photo Dispatches Introduction'],
        'newsletter'        => ['type' => 'text', 'label' => 'Newsletter Box Heading'],
    ],
    'home' => [
        'stats'          => ['type' => 'stats', 'label' => 'Impact Stats Bar'],
        'programs_intro' => ['type' => 'text',  'label' => 'Featured Programs Introduction'],
        'events_intro'   => ['type' => 'text',  'label' => 'Upcoming Events Introduction'],
        'news_intro'     => ['type' => 'text',  'label' => 'Latest News Introduction'],
        'gallery_intro'  => ['type' => 'text',  'label' => 'Gallery Highlight Introduction'],
        'partners_intro' => ['type' => 'text',  'label' => 'Partners Introduction'],
        'staff_intro'    => ['type' => 'text',  'label' => 'Featured Staff Introduction'],
        'success_story'  => ['type' => 'quote', 'label' => 'Graduate Success Story (photo & testimonial)'],
        'cta'            => ['type' => 'cta',   'label' => 'Final Call to Action'],
    ],
];

$pageId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$pageId) {
    redirect('admin/pages');
}
$page = PageRepository::getById($pageId);
if (!$page) {
    redirect('admin/pages');
}

$isFixedTemplate = isset(PAGE_TEMPLATE_SECTIONS[$page['template']]);
$templateBlueprint = PAGE_TEMPLATE_SECTIONS[$page['template']] ?? null;

$flashMessage = '';
$flashType    = 'success';

// ── Save ────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
           || isset($_POST['is_ajax'])
           || (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'));

    if (!verifyCsrfToken()) {
        if ($isAjax) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Security token expired. Please reload the page.']);
            exit;
        }
        $flashMessage = 'Security token expired. Please try again.';
        $flashType    = 'danger';
    } else {
        $action = $_POST['action'] ?? '';
        try {
            switch ($action) {

                case 'save_title': {
                    $title = trim($_POST['title'] ?? '');
                    if ($title === '') {
                        throw new Exception('Title cannot be empty.');
                    }
                    $data = ['title' => $title, 'updated_by' => currentUserId()];
                    if (!$isFixedTemplate) {
                        $newSlug = trim($_POST['slug'] ?? '') ?: slugify($title);
                        $data['slug'] = PageRepository::ensureUniqueSlug(slugify($newSlug), $pageId);
                    }
                    PageRepository::update($pageId, $data);
                    logActivity('update', 'page', "Updated page title: {$title}", $pageId);
                    if ($isAjax) {
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success' => true,
                            'action'  => 'save_title',
                            'title'   => $title,
                            'slug'    => $data['slug'] ?? $page['slug'],
                            'message' => 'Page title saved.',
                            'time'    => date('H:i')
                        ]);
                        exit;
                    }
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');
                }

                case 'publish':
                    PageRepository::publish($pageId, currentUserId());
                    PageRepository::saveRevision($pageId, currentUserId());
                    logActivity('update', 'page', "Published page #{$pageId}", $pageId);
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');

                case 'unpublish':
                    PageRepository::unpublish($pageId, currentUserId());
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');

                case 'archive':
                    PageRepository::archive($pageId, currentUserId());
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');

                case 'restore_page':
                    PageRepository::restore($pageId, currentUserId());
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');

                case 'add_section': {
                    if ($isFixedTemplate) {
                        $key = $_POST['section_key'] ?? '';
                        if (!isset($templateBlueprint[$key])) {
                            throw new Exception('Unknown section for this page template.');
                        }
                        if (PageSectionRepository::getByKey($pageId, $key)) {
                            throw new Exception('That section already exists on this page.');
                        }
                        PageSectionRepository::create($pageId, $key, $templateBlueprint[$key]['type'], $templateBlueprint[$key]['label'], []);
                    } else {
                        $type = $_POST['section_type'] ?? '';
                        $title = trim($_POST['section_title'] ?? '');
                        if (!in_array($type, PageSectionRepository::TYPES, true) || $title === '') {
                            throw new Exception('Choose a section type and give it a title.');
                        }
                        $key = slugify($title) . '-' . substr(bin2hex(random_bytes(3)), 0, 5);
                        PageSectionRepository::create($pageId, $key, $type, $title, []);
                    }
                    logActivity('create', 'page', "Added section to page #{$pageId}", $pageId);
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');
                }

                case 'save_section': {
                    $section = requireOwnedSection($_POST['section_id'] ?? 0, $pageId);
                    $sectionId = $section['id'];
                    $content = buildSectionContentFromPost($section, $_POST);
                    PageSectionRepository::update($sectionId, ['content' => $content]);
                    if ($section['section_type'] === 'stats') {
                        PageSectionRepository::saveStats($sectionId, $_POST['stats'] ?? []);
                    }
                    logActivity('update', 'page', "Updated section '{$section['section_key']}' on page #{$pageId}", $pageId);
                    if ($isAjax) {
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success'    => true,
                            'action'     => 'save_section',
                            'section_id' => $sectionId,
                            'message'    => 'Section saved.',
                            'time'       => date('H:i')
                        ]);
                        exit;
                    }
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');
                }

                case 'toggle_visibility': {
                    $section = requireOwnedSection($_POST['section_id'] ?? 0, $pageId);
                    PageSectionRepository::toggleVisibility($section['id']);
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');
                }

                case 'nudge_section': {
                    $section = requireOwnedSection($_POST['section_id'] ?? 0, $pageId);
                    PageSectionRepository::nudge($pageId, $section['id'], $_POST['direction'] ?? 'up');
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');
                }

                case 'duplicate_section': {
                    $section = requireOwnedSection($_POST['section_id'] ?? 0, $pageId);
                    PageSectionRepository::duplicate($section['id']);
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');
                }

                case 'delete_section': {
                    $section = requireOwnedSection($_POST['section_id'] ?? 0, $pageId);
                    PageSectionRepository::delete($section['id']);
                    logActivity('delete', 'page', "Deleted section '{$section['section_key']}' from page #{$pageId}", $pageId);
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1');
                }

                case 'save_seo':
                    PageRepository::saveSeo($page['slug'], $_POST);
                    if ($isAjax) {
                        header('Content-Type: application/json');
                        echo json_encode([
                            'success' => true,
                            'action'  => 'save_seo',
                            'message' => 'SEO settings saved.',
                            'time'    => date('H:i')
                        ]);
                        exit;
                    }
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1#seo');

                case 'restore_revision':
                    PageRepository::restoreRevision($pageId, (int)($_POST['version'] ?? 0), currentUserId());
                    redirect('admin/pages/editor?id=' . $pageId . '&saved=1#history');

                default:
                    throw new Exception('Unknown action.');
            }
        } catch (Exception $e) {
            if ($isAjax) {
                http_response_code(400);
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => false,
                    'error'   => $e->getMessage()
                ]);
                exit;
            }
            $flashMessage = 'Could not save: ' . $e->getMessage();
            $flashType    = 'danger';
        }
    }
}

if (isset($_GET['saved'])) {
    $flashMessage = 'Saved.';
}

/**
 * A URL text input paired with a "Browse" button that opens the Link
 * Picker (Admin → Pages → section URL fields) so an editor can select a
 * real internal destination instead of hand-typing a path that might 404.
 */
function urlFieldWithPicker($name, $sid, $value, $placeholder = 'programs or https://…') {
    $id = 'url-' . $sid . '-' . $name;
    ob_start();
    ?>
    <div class="input-group input-group-sm">
        <input type="text" name="<?php echo e($name); ?>" id="<?php echo e($id); ?>" class="form-control" value="<?php echo attr($value); ?>" placeholder="<?php echo attr($placeholder); ?>">
        <button type="button" class="btn btn-outline-secondary" onclick="LinkPicker.open({onSelect:(item)=>{var el=document.getElementById('<?php echo e($id); ?>'); if(el){el.value = item.url; el.dispatchEvent(new Event('input', {bubbles:true})); el.dispatchEvent(new Event('change', {bubbles:true}));}}})" title="Browse internal pages">
            <i class="bi bi-link-45deg"></i>
        </button>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Fetch a section and confirm it actually belongs to this page before any
 * mutating action touches it — a submitted section_id is only ever supposed
 * to come from this same page's rendered form, but a stale form (or a
 * tampered one) must not be able to affect another page's content.
 */
function requireOwnedSection($sectionId, int $pageId): array {
    $section = PageSectionRepository::getById((int)$sectionId);
    if (!$section || (int)$section['page_id'] !== $pageId) {
        throw new Exception('Section not found on this page.');
    }
    return $section;
}

/**
 * Build a section's content array from POSTed fields, sanitizing every
 * rich-text field server-side regardless of what the client sent.
 */
function buildSectionContentFromPost(array $section, array $post): array {
    $t = function ($key) use ($post) {
        return trim((string)($post[$key] ?? ''));
    };
    $rich = function ($key) use ($post) {
        return sanitizePageHtml($post[$key] ?? '');
    };

    if ($section['section_key'] === 'mission_vision') {
        return [
            'eyebrow' => $t('eyebrow'), 'eyebrow_fr' => $t('eyebrow_fr'),
            'heading' => $t('heading'), 'heading_fr' => $t('heading_fr'),
            'vision_heading' => $t('vision_heading'), 'vision_heading_fr' => $t('vision_heading_fr'),
            'vision_body' => $rich('vision_body'), 'vision_body_fr' => $rich('vision_body_fr'),
            'mission_heading' => $t('mission_heading'), 'mission_heading_fr' => $t('mission_heading_fr'),
            'mission_body' => $rich('mission_body'), 'mission_body_fr' => $rich('mission_body_fr'),
        ];
    }

    switch ($section['section_type']) {
        case 'hero':
            return [
                'eyebrow' => $t('eyebrow'), 'eyebrow_fr' => $t('eyebrow_fr'),
                'heading' => $t('heading'), 'heading_fr' => $t('heading_fr'),
                'description' => $t('description'), 'description_fr' => $t('description_fr'),
                'primary_text' => $t('primary_text'), 'primary_text_fr' => $t('primary_text_fr'), 'primary_url' => $t('primary_url'),
                'secondary_text' => $t('secondary_text'), 'secondary_text_fr' => $t('secondary_text_fr'), 'secondary_url' => $t('secondary_url'),
            ];

        case 'text':
            return [
                'eyebrow' => $t('eyebrow'), 'eyebrow_fr' => $t('eyebrow_fr'),
                'heading' => $t('heading'), 'heading_fr' => $t('heading_fr'),
                'body_html' => $rich('body_html'), 'body_html_fr' => $rich('body_html_fr'),
                'button_text' => $t('button_text'), 'button_text_fr' => $t('button_text_fr'), 'button_url' => $t('button_url'),
            ];

        case 'text_image':
            return [
                'eyebrow' => $t('eyebrow'), 'eyebrow_fr' => $t('eyebrow_fr'),
                'heading' => $t('heading'), 'heading_fr' => $t('heading_fr'),
                'body_html' => $rich('body_html'), 'body_html_fr' => $rich('body_html_fr'),
                'image' => $t('image'), 'image_position' => $t('image_position') === 'left' ? 'left' : 'right',
                'button_text' => $t('button_text'), 'button_text_fr' => $t('button_text_fr'), 'button_url' => $t('button_url'),
            ];

        case 'stats':
            return ['heading' => $t('heading'), 'heading_fr' => $t('heading_fr')];

        case 'cta':
            return [
                'label' => $t('label'), 'label_fr' => $t('label_fr'),
                'heading' => $t('heading'), 'heading_fr' => $t('heading_fr'),
                'description' => $t('description'), 'description_fr' => $t('description_fr'),
                'primary_text' => $t('primary_text'), 'primary_text_fr' => $t('primary_text_fr'), 'primary_url' => $t('primary_url'),
                'secondary_text' => $t('secondary_text'), 'secondary_text_fr' => $t('secondary_text_fr'), 'secondary_url' => $t('secondary_url'),
                'background_image' => $t('background_image'),
            ];

        case 'quote':
            return [
                'eyebrow' => $t('eyebrow'), 'eyebrow_fr' => $t('eyebrow_fr'),
                'heading' => $t('heading'), 'heading_fr' => $t('heading_fr'),
                'photo_caption' => $t('photo_caption'), 'photo_caption_fr' => $t('photo_caption_fr'),
                'quote' => $t('quote'), 'quote_fr' => $t('quote_fr'),
                'author' => $t('author'), 'role' => $t('role'), 'role_fr' => $t('role_fr'),
                'image' => $t('image'),
            ];
    }

    return [];
}

$sections  = PageSectionRepository::getForPage($pageId);
$seo       = PageRepository::getSeo($page['slug']);
$revisions = PageRepository::getRevisions($pageId);

$existingKeys = array_column($sections, 'section_key');
$availableToAdd = $isFixedTemplate
    ? array_diff_key($templateBlueprint, array_flip($existingKeys))
    : [];

$statusTone = ['draft' => 'warning', 'published' => 'success', 'archived' => 'secondary'][$page['status']] ?? 'secondary';
$pageTitle  = 'Edit: ' . $page['title'] . ' | VJN Admin';
$activeNav  = 'pages';

require_once INCLUDES_DIR . '/admin_header.php';
?>

<style>
.hero-ed-toolbar {
    position: sticky; top: 64px; z-index: 90;
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
    padding: 12px 16px; box-shadow: 0 2px 8px rgba(15,23,42,.05);
}
.hero-ed-toolbar__title { display: flex; align-items: center; gap: 12px; min-width: 0; }
.hero-ed-back {
    display: flex; align-items: center; justify-content: center;
    width: 34px; height: 34px; flex-shrink: 0; border-radius: 9px;
    background: #f1f5f9; color: #475569; text-decoration: none; font-size: 15px;
}
.hero-ed-back:hover { background: #e2e8f0; color: #0f172a; }
.hero-ed-toolbar__actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

.pg-autosave-indicator {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 12px; border-radius: 999px;
    font-size: 11.5px; font-weight: 500;
    background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b;
    transition: all .2s ease;
    user-select: none;
}
.pg-autosave-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #10b981; flex-shrink: 0;
    transition: background .2s ease;
}
.pg-autosave-indicator.is-dirty {
    background: #fffbeb; border-color: #fde68a; color: #b45309;
}
.pg-autosave-indicator.is-dirty .pg-autosave-dot {
    background: #f59e0b;
}
.pg-autosave-indicator.is-saving {
    background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8;
}
.pg-autosave-indicator.is-saving .pg-autosave-dot {
    background: #3b82f6;
    animation: pgPulse 1s infinite alternate;
}
.pg-autosave-indicator.is-error {
    background: #fef2f2; border-color: #fecaca; color: #b91c1c;
}
.pg-autosave-indicator.is-error .pg-autosave-dot {
    background: #ef4444;
}
@keyframes pgPulse {
    0% { opacity: 0.3; transform: scale(0.8); }
    100% { opacity: 1; transform: scale(1.2); }
}
.sec-dirty-badge { font-size: 10px; font-weight: 600; padding: 2px 7px; }

.pg-section-card { border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; margin-bottom: 16px; overflow: hidden; }
.pg-section-card__head {
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
    padding: 12px 16px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; cursor: pointer;
}
.pg-section-card.is-collapsed .pg-section-card__body { display: none; }
.pg-section-card__body { padding: 18px; }
.pg-section-card.is-hidden .pg-section-card__head { opacity: .55; }
.pg-field-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.pg-lang-row { background: #f8fafc; border-left: 3px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-top: 10px; }
</style>

<div class="hero-ed-toolbar mb-4">
    <div class="hero-ed-toolbar__title">
        <a href="<?php echo url('admin/pages'); ?>" class="hero-ed-back" title="Back to pages"><i class="bi bi-arrow-left"></i></a>
        <div class="min-width-0">
            <h1 class="fw-bold mb-0 text-truncate" style="font-size: 19px; color: #0f172a;"><?php echo e($page['title']); ?></h1>
            <p class="text-muted mb-0" style="font-size: 12px;">/<?php echo e($page['slug']); ?> · <?php echo (int)count($sections); ?> sections</p>
        </div>
    </div>
    <div class="hero-ed-toolbar__actions">
        <!-- Autosave Indicator -->
        <div id="autosaveIndicator" class="pg-autosave-indicator" title="Autosave status">
            <span class="pg-autosave-dot"></span>
            <span class="pg-autosave-label">All changes saved</span>
        </div>
        <span class="badge bg-<?php echo e($statusTone); ?> rounded-pill text-uppercase" style="font-size: 10.5px; letter-spacing: .04em; padding: 6px 11px;"><?php echo ucfirst($page['status']); ?></span>
        <?php if ($isFixedTemplate): ?>
            <a href="<?php echo url($page['slug']); ?>" target="_blank" class="btn btn-light border rounded-3"><i class="bi bi-box-arrow-up-right me-1"></i>View Live</a>
        <?php endif; ?>
        <?php if ($page['status'] === 'archived'): ?>
            <form method="post"><?php echo csrfField(); ?><input type="hidden" name="action" value="restore_page">
                <button class="btn btn-outline-secondary rounded-3 fw-semibold" type="submit"><i class="bi bi-arrow-counterclockwise me-1"></i>Restore</button>
            </form>
        <?php elseif ($page['status'] === 'published'): ?>
            <form method="post"><?php echo csrfField(); ?><input type="hidden" name="action" value="unpublish">
                <button class="btn btn-light border rounded-3" type="submit">Move to Draft</button>
            </form>
            <form method="post" onsubmit="return confirm('Archive this page? Its editable sections stop showing on the live site until restored.');">
                <?php echo csrfField(); ?><input type="hidden" name="action" value="archive">
                <button class="btn btn-outline-danger rounded-3" type="submit">Archive</button>
            </form>
        <?php else: ?>
            <form method="post"><?php echo csrfField(); ?><input type="hidden" name="action" value="publish">
                <button class="btn btn-primary rounded-3 fw-semibold px-4" type="submit"><i class="bi bi-check-lg me-1"></i>Publish</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php if ($flashMessage): ?>
<div class="alert alert-<?php echo e($flashType); ?> alert-dismissible fade show rounded-3 border-0 shadow-sm">
    <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Unsaved local draft recovery alert -->
<div id="vjnDraftAlert" class="alert alert-warning border-warning d-none mb-4 shadow-sm" role="alert">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-clock-history fs-5 text-warning-emphasis"></i>
            <div>
                <strong class="text-warning-emphasis">Unsaved local draft detected:</strong>
                <span class="text-muted small ms-1" id="vjnDraftTimeText">An auto-saved local draft was recovered from a previous session.</span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="button" id="btnRestoreDraft" class="btn btn-sm btn-primary rounded-3 fw-semibold px-3"><i class="bi bi-arrow-counterclockwise me-1"></i>Restore Draft</button>
            <button type="button" id="btnDiscardDraft" class="btn btn-sm btn-outline-secondary rounded-3 px-3">Discard</button>
        </div>
    </div>
</div>

<?php if ($page['status'] === 'archived'): ?>
<div class="alert alert-secondary border-0 shadow-sm">
    <i class="bi bi-archive me-1"></i> This page is archived — the public template is showing its built-in default copy, not the sections below. Restore to make these edits live again.
</div>
<?php endif; ?>

<!-- Title -->
<div class="pg-section-card" id="card-title">
    <div class="pg-section-card__body">
        <form method="post" class="row g-3 align-items-end" id="form-page-title">
            <?php echo csrfField(); ?>
            <input type="hidden" name="action" value="save_title">
            <div class="col-md-<?php echo $isFixedTemplate ? '10' : '6'; ?>">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="pg-field-label mb-0">Page Title</div>
                    <span class="badge bg-warning bg-opacity-25 text-warning-emphasis border border-warning-subtle rounded-pill d-none sec-dirty-badge" id="sec-dirty-title"><i class="bi bi-pencil-fill me-1" style="font-size: 8px;"></i>Unsaved</span>
                </div>
                <input type="text" name="title" class="form-control" value="<?php echo attr($page['title']); ?>" required>
            </div>
            <?php if (!$isFixedTemplate): ?>
            <div class="col-md-4">
                <div class="pg-field-label">Slug</div>
                <input type="text" name="slug" class="form-control" value="<?php echo attr($page['slug']); ?>">
            </div>
            <?php endif; ?>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary rounded-3 w-100 sec-save-btn">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Sections -->
<?php foreach ($sections as $section):
    $c = $section['content'];
    $sid = (int)$section['id'];
?>
<div class="pg-section-card <?php echo $section['is_visible'] ? '' : 'is-hidden'; ?>" id="section-<?php echo $sid; ?>">
    <div class="pg-section-card__head" data-toggle-section="<?php echo $sid; ?>">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-chevron-down pg-caret" data-caret="<?php echo $sid; ?>"></i>
            <strong><?php echo e($section['title'] ?: $section['section_key']); ?></strong>
            <span class="badge bg-light text-dark border small"><?php echo e($section['section_type']); ?></span>
            <span class="badge bg-warning bg-opacity-25 text-warning-emphasis border border-warning-subtle rounded-pill d-none sec-dirty-badge" id="sec-dirty-<?php echo $sid; ?>"><i class="bi bi-pencil-fill me-1" style="font-size: 8px;"></i>Unsaved</span>
            <?php if (!$section['is_visible']): ?><span class="badge bg-secondary small">Hidden</span><?php endif; ?>
        </div>
        <div class="d-flex align-items-center gap-1" onclick="event.stopPropagation();">
            <form method="post" class="d-inline"><?php echo csrfField(); ?><input type="hidden" name="action" value="nudge_section"><input type="hidden" name="section_id" value="<?php echo $sid; ?>"><button name="direction" value="up" class="btn btn-sm btn-light border" title="Move up"><i class="bi bi-chevron-up"></i></button></form>
            <form method="post" class="d-inline"><?php echo csrfField(); ?><input type="hidden" name="action" value="nudge_section"><input type="hidden" name="section_id" value="<?php echo $sid; ?>"><button name="direction" value="down" class="btn btn-sm btn-light border" title="Move down"><i class="bi bi-chevron-down"></i></button></form>
            <form method="post" class="d-inline"><?php echo csrfField(); ?><input type="hidden" name="action" value="duplicate_section"><input type="hidden" name="section_id" value="<?php echo $sid; ?>"><button class="btn btn-sm btn-light border" title="Duplicate"><i class="bi bi-copy"></i></button></form>
            <form method="post" class="d-inline"><?php echo csrfField(); ?><input type="hidden" name="action" value="toggle_visibility"><input type="hidden" name="section_id" value="<?php echo $sid; ?>"><button class="btn btn-sm btn-light border" title="<?php echo $section['is_visible'] ? 'Hide' : 'Show'; ?>"><i class="bi bi-eye<?php echo $section['is_visible'] ? '-slash' : ''; ?>"></i></button></form>
            <form method="post" class="d-inline" onsubmit="return confirm('Delete this section? This cannot be undone (though a page revision can restore it).');"><?php echo csrfField(); ?><input type="hidden" name="action" value="delete_section"><input type="hidden" name="section_id" value="<?php echo $sid; ?>"><button class="btn btn-sm btn-light border text-danger" title="Delete"><i class="bi bi-trash"></i></button></form>
        </div>
    </div>
    <div class="pg-section-card__body">
        <form method="post" enctype="multipart/form-data">
            <?php echo csrfField(); ?>
            <input type="hidden" name="action" value="save_section">
            <input type="hidden" name="section_id" value="<?php echo $sid; ?>">

            <?php if ($section['section_key'] === 'mission_vision'): ?>
                <div class="row g-3">
                    <div class="col-md-6"><div class="pg-field-label">Eyebrow</div><input type="text" name="eyebrow" class="form-control" value="<?php echo attr($c['eyebrow'] ?? ''); ?>"></div>
                    <div class="col-md-6"><div class="pg-field-label">Heading</div><input type="text" name="heading" class="form-control" value="<?php echo attr($c['heading'] ?? ''); ?>"></div>
                </div>
                <div class="row g-3 mt-1">
                    <div class="col-md-6"><div class="pg-field-label">Vision heading</div><input type="text" name="vision_heading" class="form-control" value="<?php echo attr($c['vision_heading'] ?? ''); ?>"></div>
                    <div class="col-md-6"><div class="pg-field-label">Mission heading</div><input type="text" name="mission_heading" class="form-control" value="<?php echo attr($c['mission_heading'] ?? ''); ?>"></div>
                    <div class="col-md-6"><div class="pg-field-label">Vision text</div><textarea name="vision_body" class="form-control page-richtext"><?php echo $c['vision_body'] ?? ''; ?></textarea></div>
                    <div class="col-md-6"><div class="pg-field-label">Mission text</div><textarea name="mission_body" class="form-control page-richtext"><?php echo $c['mission_body'] ?? ''; ?></textarea></div>
                </div>
                <div class="pg-lang-row">
                    <div class="fw-semibold small text-muted mb-2">French</div>
                    <div class="row g-3">
                        <div class="col-md-6"><div class="pg-field-label">Eyebrow (FR)</div><input type="text" name="eyebrow_fr" class="form-control" value="<?php echo attr($c['eyebrow_fr'] ?? ''); ?>"></div>
                        <div class="col-md-6"><div class="pg-field-label">Heading (FR)</div><input type="text" name="heading_fr" class="form-control" value="<?php echo attr($c['heading_fr'] ?? ''); ?>"></div>
                        <div class="col-md-6"><div class="pg-field-label">Vision heading (FR)</div><input type="text" name="vision_heading_fr" class="form-control" value="<?php echo attr($c['vision_heading_fr'] ?? ''); ?>"></div>
                        <div class="col-md-6"><div class="pg-field-label">Mission heading (FR)</div><input type="text" name="mission_heading_fr" class="form-control" value="<?php echo attr($c['mission_heading_fr'] ?? ''); ?>"></div>
                        <div class="col-md-6"><div class="pg-field-label">Vision text (FR)</div><textarea name="vision_body_fr" class="form-control page-richtext"><?php echo $c['vision_body_fr'] ?? ''; ?></textarea></div>
                        <div class="col-md-6"><div class="pg-field-label">Mission text (FR)</div><textarea name="mission_body_fr" class="form-control page-richtext"><?php echo $c['mission_body_fr'] ?? ''; ?></textarea></div>
                    </div>
                </div>

            <?php elseif ($section['section_type'] === 'hero'): ?>
                <div class="row g-3">
                    <div class="col-md-6"><div class="pg-field-label">Eyebrow / label</div><input type="text" name="eyebrow" class="form-control" value="<?php echo attr($c['eyebrow'] ?? ''); ?>"></div>
                    <div class="col-md-6"><div class="pg-field-label">Main heading</div><input type="text" name="heading" class="form-control" value="<?php echo attr($c['heading'] ?? ''); ?>"></div>
                    <div class="col-12"><div class="pg-field-label">Description</div><textarea name="description" rows="3" class="form-control"><?php echo e($c['description'] ?? ''); ?></textarea></div>
                    <div class="col-md-4"><div class="pg-field-label">Primary button text</div><input type="text" name="primary_text" class="form-control" value="<?php echo attr($c['primary_text'] ?? ''); ?>"></div>
                    <div class="col-md-4"><div class="pg-field-label">Primary button URL</div><?php echo urlFieldWithPicker('primary_url', $sid, $c['primary_url'] ?? ''); ?></div>
                    <div class="col-md-4"></div>
                    <div class="col-md-4"><div class="pg-field-label">Secondary button text</div><input type="text" name="secondary_text" class="form-control" value="<?php echo attr($c['secondary_text'] ?? ''); ?>"></div>
                    <div class="col-md-4"><div class="pg-field-label">Secondary button URL</div><?php echo urlFieldWithPicker('secondary_url', $sid, $c['secondary_url'] ?? ''); ?></div>
                </div>
                <div class="pg-lang-row">
                    <div class="fw-semibold small text-muted mb-2">French</div>
                    <div class="row g-3">
                        <div class="col-md-6"><div class="pg-field-label">Eyebrow (FR)</div><input type="text" name="eyebrow_fr" class="form-control" value="<?php echo attr($c['eyebrow_fr'] ?? ''); ?>"></div>
                        <div class="col-md-6"><div class="pg-field-label">Heading (FR)</div><input type="text" name="heading_fr" class="form-control" value="<?php echo attr($c['heading_fr'] ?? ''); ?>"></div>
                        <div class="col-12"><div class="pg-field-label">Description (FR)</div><textarea name="description_fr" rows="3" class="form-control"><?php echo e($c['description_fr'] ?? ''); ?></textarea></div>
                        <div class="col-md-6"><div class="pg-field-label">Primary text (FR)</div><input type="text" name="primary_text_fr" class="form-control" value="<?php echo attr($c['primary_text_fr'] ?? ''); ?>"></div>
                        <div class="col-md-6"><div class="pg-field-label">Secondary text (FR)</div><input type="text" name="secondary_text_fr" class="form-control" value="<?php echo attr($c['secondary_text_fr'] ?? ''); ?>"></div>
                    </div>
                </div>

            <?php elseif ($section['section_type'] === 'stats'): ?>
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><div class="pg-field-label">Framing heading <span class="text-muted fw-normal">(optional)</span></div><input type="text" name="heading" class="form-control" value="<?php echo attr($c['heading'] ?? ''); ?>"></div>
                    <div class="col-md-6"><div class="pg-field-label">Framing heading (FR)</div><input type="text" name="heading_fr" class="form-control" value="<?php echo attr($c['heading_fr'] ?? ''); ?>"></div>
                </div>
                <div class="pg-field-label mb-2">Stats</div>
                <?php
                $statRows = PageSectionRepository::getStats($sid);
                $blankRows = 2;
                for ($i = 0; $i < $blankRows; $i++) { $statRows[] = ['number' => '', 'label' => '', 'label_fr' => '', 'icon' => '', 'is_active' => 1]; }
                ?>
                <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th style="width:110px;">Number</th><th>Label</th><th>Label (FR)</th><th style="width:130px;">Icon</th><th style="width:60px;">Active</th></tr></thead>
                    <tbody>
                    <?php foreach ($statRows as $idx => $row): ?>
                        <tr>
                            <td><input type="text" name="stats[<?php echo $idx; ?>][number]" class="form-control form-control-sm" value="<?php echo attr($row['number'] ?? ''); ?>" placeholder="15,000+"></td>
                            <td><input type="text" name="stats[<?php echo $idx; ?>][label]" class="form-control form-control-sm" value="<?php echo attr($row['label'] ?? ''); ?>"></td>
                            <td><input type="text" name="stats[<?php echo $idx; ?>][label_fr]" class="form-control form-control-sm" value="<?php echo attr($row['label_fr'] ?? ''); ?>"></td>
                            <td><input type="text" name="stats[<?php echo $idx; ?>][icon]" class="form-control form-control-sm" value="<?php echo attr($row['icon'] ?? ''); ?>" placeholder="bi-people"></td>
                            <td class="text-center"><input type="checkbox" name="stats[<?php echo $idx; ?>][is_active]" value="1" <?php echo !empty($row['is_active']) ? 'checked' : ''; ?>></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <div class="hero-ed-hint text-muted small">Leave a row blank to skip it. Numbers are free text ("50,000+", "85%") since they aren't always plain integers.</div>

            <?php elseif ($section['section_type'] === 'text_image'): ?>
                <div class="row g-3">
                    <div class="col-md-6"><div class="pg-field-label">Eyebrow</div><input type="text" name="eyebrow" class="form-control" value="<?php echo attr($c['eyebrow'] ?? ''); ?>"></div>
                    <div class="col-md-6"><div class="pg-field-label">Heading</div><input type="text" name="heading" class="form-control" value="<?php echo attr($c['heading'] ?? ''); ?>"></div>
                    <div class="col-12"><div class="pg-field-label">Body</div><textarea name="body_html" class="form-control page-richtext"><?php echo $c['body_html'] ?? ''; ?></textarea></div>
                    <div class="col-md-6">
                        <div class="pg-field-label">Image</div>
                        <div class="input-group input-group-sm mb-2">
                            <input type="text" name="image" id="img-<?php echo $sid; ?>" class="form-control" value="<?php echo attr($c['image'] ?? ''); ?>" placeholder="Select from Media Library…">
                            <button type="button" class="btn btn-outline-primary" onclick="MediaPicker.open({type:'image', title:'Select Image', onSelect:(m)=>{var inp=document.getElementById('img-<?php echo $sid; ?>'); if(inp){inp.value=m.file_path||m.file_url; inp.dispatchEvent(new Event('input', {bubbles:true})); inp.dispatchEvent(new Event('change', {bubbles:true}));}}})"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="pg-field-label">Image position</div>
                        <select name="image_position" class="form-select form-select-sm">
                            <option value="right" <?php echo ($c['image_position'] ?? 'right') === 'right' ? 'selected' : ''; ?>>Right</option>
                            <option value="left" <?php echo ($c['image_position'] ?? '') === 'left' ? 'selected' : ''; ?>>Left</option>
                        </select>
                    </div>
                    <div class="col-md-6"><div class="pg-field-label">Button text</div><input type="text" name="button_text" class="form-control" value="<?php echo attr($c['button_text'] ?? ''); ?>"></div>
                    <div class="col-md-6"><div class="pg-field-label">Button URL</div><?php echo urlFieldWithPicker('button_url', $sid, $c['button_url'] ?? ''); ?></div>
                </div>
                <div class="pg-lang-row">
                    <div class="fw-semibold small text-muted mb-2">French</div>
                    <div class="row g-3">
                        <div class="col-md-6"><div class="pg-field-label">Eyebrow (FR)</div><input type="text" name="eyebrow_fr" class="form-control" value="<?php echo attr($c['eyebrow_fr'] ?? ''); ?>"></div>
                        <div class="col-md-6"><div class="pg-field-label">Heading (FR)</div><input type="text" name="heading_fr" class="form-control" value="<?php echo attr($c['heading_fr'] ?? ''); ?>"></div>
                        <div class="col-12"><div class="pg-field-label">Body (FR)</div><textarea name="body_html_fr" class="form-control page-richtext"><?php echo $c['body_html_fr'] ?? ''; ?></textarea></div>
                        <div class="col-md-6"><div class="pg-field-label">Button text (FR)</div><input type="text" name="button_text_fr" class="form-control" value="<?php echo attr($c['button_text_fr'] ?? ''); ?>"></div>
                    </div>
                </div>

            <?php elseif ($section['section_type'] === 'cta'): ?>
                <div class="row g-3">
                    <div class="col-md-6"><div class="pg-field-label">Small label</div><input type="text" name="label" class="form-control" value="<?php echo attr($c['label'] ?? ''); ?>"></div>
                    <div class="col-md-6"><div class="pg-field-label">Heading</div><input type="text" name="heading" class="form-control" value="<?php echo attr($c['heading'] ?? ''); ?>"></div>
                    <div class="col-12"><div class="pg-field-label">Description</div><textarea name="description" rows="3" class="form-control"><?php echo e($c['description'] ?? ''); ?></textarea></div>
                    <div class="col-md-3"><div class="pg-field-label">Primary button text</div><input type="text" name="primary_text" class="form-control" value="<?php echo attr($c['primary_text'] ?? ''); ?>"></div>
                    <div class="col-md-3"><div class="pg-field-label">Primary URL</div><?php echo urlFieldWithPicker('primary_url', $sid, $c['primary_url'] ?? ''); ?></div>
                    <div class="col-md-3"><div class="pg-field-label">Secondary button text</div><input type="text" name="secondary_text" class="form-control" value="<?php echo attr($c['secondary_text'] ?? ''); ?>"></div>
                    <div class="col-md-3"><div class="pg-field-label">Secondary URL</div><?php echo urlFieldWithPicker('secondary_url', $sid, $c['secondary_url'] ?? ''); ?></div>
                </div>
                <div class="pg-lang-row">
                    <div class="fw-semibold small text-muted mb-2">French</div>
                    <div class="row g-3">
                        <div class="col-md-6"><div class="pg-field-label">Label (FR)</div><input type="text" name="label_fr" class="form-control" value="<?php echo attr($c['label_fr'] ?? ''); ?>"></div>
                        <div class="col-md-6"><div class="pg-field-label">Heading (FR)</div><input type="text" name="heading_fr" class="form-control" value="<?php echo attr($c['heading_fr'] ?? ''); ?>"></div>
                        <div class="col-12"><div class="pg-field-label">Description (FR)</div><textarea name="description_fr" rows="3" class="form-control"><?php echo e($c['description_fr'] ?? ''); ?></textarea></div>
                        <div class="col-md-6"><div class="pg-field-label">Primary text (FR)</div><input type="text" name="primary_text_fr" class="form-control" value="<?php echo attr($c['primary_text_fr'] ?? ''); ?>"></div>
                        <div class="col-md-6"><div class="pg-field-label">Secondary text (FR)</div><input type="text" name="secondary_text_fr" class="form-control" value="<?php echo attr($c['secondary_text_fr'] ?? ''); ?>"></div>
                    </div>
                </div>

            <?php elseif ($section['section_type'] === 'quote'): ?>
                <div class="row g-3">
                    <div class="col-md-4"><div class="pg-field-label">Badge <span class="text-muted fw-normal">(optional)</span></div><input type="text" name="eyebrow" class="form-control" value="<?php echo attr($c['eyebrow'] ?? ''); ?>"></div>
                    <div class="col-md-4"><div class="pg-field-label">Heading <span class="text-muted fw-normal">(optional)</span></div><input type="text" name="heading" class="form-control" value="<?php echo attr($c['heading'] ?? ''); ?>"></div>
                    <div class="col-md-4"><div class="pg-field-label">Photo caption <span class="text-muted fw-normal">(optional)</span></div><input type="text" name="photo_caption" class="form-control" value="<?php echo attr($c['photo_caption'] ?? ''); ?>"></div>
                    <div class="col-12"><div class="pg-field-label">Quote</div><textarea name="quote" rows="3" class="form-control"><?php echo e($c['quote'] ?? ''); ?></textarea></div>
                    <div class="col-md-4"><div class="pg-field-label">Author</div><input type="text" name="author" class="form-control" value="<?php echo attr($c['author'] ?? ''); ?>"></div>
                    <div class="col-md-4"><div class="pg-field-label">Role</div><input type="text" name="role" class="form-control" value="<?php echo attr($c['role'] ?? ''); ?>"></div>
                    <div class="col-md-4">
                        <div class="pg-field-label">Author Photo <span class="text-muted fw-normal">(optional)</span></div>
                        <div class="input-group input-group-sm">
                            <input type="text" name="image" id="quote-img-<?php echo $sid; ?>" class="form-control" value="<?php echo attr($c['image'] ?? ''); ?>" placeholder="Photo URL…">
                            <button type="button" class="btn btn-outline-primary" onclick="MediaPicker.open({type:'image', title:'Select Author Photo', onSelect:(m)=>{var inp=document.getElementById('quote-img-<?php echo $sid; ?>'); if(inp){inp.value=m.file_path||m.file_url; inp.dispatchEvent(new Event('input', {bubbles:true})); inp.dispatchEvent(new Event('change', {bubbles:true}));}}})"><i class="bi bi-folder2-open"></i></button>
                        </div>
                    </div>
                </div>
                <div class="pg-lang-row">
                    <div class="fw-semibold small text-muted mb-2">French</div>
                    <div class="row g-3">
                        <div class="col-md-4"><div class="pg-field-label">Badge (FR)</div><input type="text" name="eyebrow_fr" class="form-control" value="<?php echo attr($c['eyebrow_fr'] ?? ''); ?>"></div>
                        <div class="col-md-4"><div class="pg-field-label">Heading (FR)</div><input type="text" name="heading_fr" class="form-control" value="<?php echo attr($c['heading_fr'] ?? ''); ?>"></div>
                        <div class="col-md-4"><div class="pg-field-label">Photo caption (FR)</div><input type="text" name="photo_caption_fr" class="form-control" value="<?php echo attr($c['photo_caption_fr'] ?? ''); ?>"></div>
                        <div class="col-12"><div class="pg-field-label">Quote (FR)</div><textarea name="quote_fr" rows="3" class="form-control"><?php echo e($c['quote_fr'] ?? ''); ?></textarea></div>
                        <div class="col-md-6"><div class="pg-field-label">Role (FR)</div><input type="text" name="role_fr" class="form-control" value="<?php echo attr($c['role_fr'] ?? ''); ?>"></div>
                    </div>
                </div>

            <?php else: /* generic 'text' */ ?>
                <div class="row g-3">
                    <div class="col-md-6"><div class="pg-field-label">Eyebrow <span class="text-muted fw-normal">(optional)</span></div><input type="text" name="eyebrow" class="form-control" value="<?php echo attr($c['eyebrow'] ?? ''); ?>"></div>
                    <div class="col-md-6"><div class="pg-field-label">Heading</div><input type="text" name="heading" class="form-control" value="<?php echo attr($c['heading'] ?? ''); ?>"></div>
                    <div class="col-12"><div class="pg-field-label">Body <span class="text-muted fw-normal">(optional)</span></div><textarea name="body_html" class="form-control page-richtext"><?php echo $c['body_html'] ?? ''; ?></textarea></div>
                    <div class="col-md-6"><div class="pg-field-label">Button text <span class="text-muted fw-normal">(optional)</span></div><input type="text" name="button_text" class="form-control" value="<?php echo attr($c['button_text'] ?? ''); ?>"></div>
                    <div class="col-md-6"><div class="pg-field-label">Button URL</div><?php echo urlFieldWithPicker('button_url', $sid, $c['button_url'] ?? ''); ?></div>
                </div>
                <div class="pg-lang-row">
                    <div class="fw-semibold small text-muted mb-2">French</div>
                    <div class="row g-3">
                        <div class="col-md-6"><div class="pg-field-label">Eyebrow (FR)</div><input type="text" name="eyebrow_fr" class="form-control" value="<?php echo attr($c['eyebrow_fr'] ?? ''); ?>"></div>
                        <div class="col-md-6"><div class="pg-field-label">Heading (FR)</div><input type="text" name="heading_fr" class="form-control" value="<?php echo attr($c['heading_fr'] ?? ''); ?>"></div>
                        <div class="col-12"><div class="pg-field-label">Body (FR)</div><textarea name="body_html_fr" class="form-control page-richtext"><?php echo $c['body_html_fr'] ?? ''; ?></textarea></div>
                        <div class="col-md-6"><div class="pg-field-label">Button text (FR)</div><input type="text" name="button_text_fr" class="form-control" value="<?php echo attr($c['button_text_fr'] ?? ''); ?>"></div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="mt-3 pt-3 border-top d-flex justify-content-end">
                <button type="submit" class="btn btn-primary rounded-3 fw-semibold px-4 sec-save-btn"><i class="bi bi-check-lg me-1"></i>Save Section</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<!-- Add section -->
<div class="pg-section-card">
    <div class="pg-section-card__body">
        <?php if ($isFixedTemplate): ?>
            <?php if ($availableToAdd): ?>
            <form method="post" class="d-flex flex-wrap gap-2 align-items-end">
                <?php echo csrfField(); ?>
                <input type="hidden" name="action" value="add_section">
                <div>
                    <div class="pg-field-label">Add a section this template supports</div>
                    <select name="section_key" class="form-select form-select-sm" style="min-width: 260px;">
                        <?php foreach ($availableToAdd as $key => $def): ?>
                            <option value="<?php echo e($key); ?>"><?php echo e($def['label']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="btn btn-sm btn-outline-primary rounded-3 px-3"><i class="bi bi-plus-lg me-1"></i>Add Section</button>
            </form>
            <?php else: ?>
                <p class="text-muted small mb-0">Every section this page's template supports is already here.</p>
            <?php endif; ?>
        <?php else: ?>
            <form method="post" class="d-flex flex-wrap gap-2 align-items-end">
                <?php echo csrfField(); ?>
                <input type="hidden" name="action" value="add_section">
                <div>
                    <div class="pg-field-label">Section type</div>
                    <select name="section_type" class="form-select form-select-sm">
                        <?php foreach (PageSectionRepository::TYPES as $t): ?><option value="<?php echo e($t); ?>"><?php echo e(ucwords(str_replace('_', ' ', $t))); ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <div class="pg-field-label">Internal label</div>
                    <input type="text" name="section_title" class="form-control form-control-sm" placeholder="e.g. Our Mission" required>
                </div>
                <button class="btn btn-sm btn-outline-primary rounded-3 px-3"><i class="bi bi-plus-lg me-1"></i>Add Section</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<!-- SEO -->
<div class="pg-section-card" id="seo">
    <div class="pg-section-card__head" data-toggle-section="seo">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-chevron-down pg-caret" data-caret="seo"></i>
            <strong>SEO</strong>
            <span class="badge bg-warning bg-opacity-25 text-warning-emphasis border border-warning-subtle rounded-pill d-none sec-dirty-badge" id="sec-dirty-seo"><i class="bi bi-pencil-fill me-1" style="font-size: 8px;"></i>Unsaved</span>
        </div>
    </div>
    <div class="pg-section-card__body">
        <form method="post" id="form-seo">
            <?php echo csrfField(); ?>
            <input type="hidden" name="action" value="save_seo">
            <div class="row g-3">
                <div class="col-md-6"><div class="pg-field-label">SEO Title</div><input type="text" name="meta_title" id="seoTitleInput" class="form-control" value="<?php echo attr($seo['meta_title'] ?? ''); ?>"></div>
                <div class="col-md-6"><div class="pg-field-label">Canonical URL <span class="text-muted fw-normal">(optional)</span></div><input type="text" name="canonical_url" class="form-control" value="<?php echo attr($seo['canonical_url'] ?? ''); ?>"></div>
                <div class="col-12"><div class="pg-field-label">Meta Description</div><textarea name="meta_description" id="seoDescInput" rows="2" maxlength="300" class="form-control"><?php echo e($seo['meta_description'] ?? ''); ?></textarea></div>
                <div class="col-md-6"><div class="pg-field-label">OG Title</div><input type="text" name="og_title" class="form-control" value="<?php echo attr($seo['og_title'] ?? ''); ?>"></div>
                <div class="col-md-6"><div class="pg-field-label">Robots</div>
                    <select name="robots" class="form-select">
                        <option value="index, follow" <?php echo ($seo['robots'] ?? '') === 'index, follow' ? 'selected' : ''; ?>>index, follow</option>
                        <option value="noindex, nofollow" <?php echo ($seo['robots'] ?? '') === 'noindex, nofollow' ? 'selected' : ''; ?>>noindex, nofollow</option>
                    </select>
                </div>
                <div class="col-12"><div class="pg-field-label">OG Description</div><textarea name="og_description" rows="2" class="form-control"><?php echo e($seo['og_description'] ?? ''); ?></textarea></div>
                <div class="col-md-6">
                    <div class="pg-field-label">OG Image</div>
                    <div class="input-group input-group-sm">
                        <input type="text" name="og_image" id="seoOgImage" class="form-control" value="<?php echo attr($seo['og_image'] ?? ''); ?>">
                        <button type="button" class="btn btn-outline-primary" onclick="MediaPicker.open({type:'image', title:'Select OG Image', onSelect:(m)=>{var inp=document.getElementById('seoOgImage'); if(inp){inp.value=m.file_path||m.file_url; inp.dispatchEvent(new Event('input', {bubbles:true})); inp.dispatchEvent(new Event('change', {bubbles:true}));}}})"><i class="bi bi-folder2-open"></i></button>
                    </div>
                </div>
            </div>

            <div class="mt-3 p-3 border rounded-3 bg-light">
                <div class="small text-muted mb-1">Google preview</div>
                <div style="font-family: arial, sans-serif;">
                    <div style="color:#1a0dab; font-size: 18px; line-height: 1.3;" id="serpTitle"><?php echo e($seo['meta_title'] ?: $page['title']); ?></div>
                    <div style="color:#006621; font-size: 13px;"><?php echo e(rtrim(SITE_URL, '/') . '/' . $page['slug']); ?></div>
                    <div style="color:#545454; font-size: 13px;" id="serpDesc"><?php echo e($seo['meta_description'] ?? ''); ?></div>
                </div>
            </div>

            <div class="mt-3 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary rounded-3 fw-semibold px-4 sec-save-btn">Save SEO</button>
            </div>
        </form>
    </div>
</div>

<!-- Revision history -->
<div class="pg-section-card" id="history">
    <div class="pg-section-card__head" data-toggle-section="history"><div class="d-flex align-items-center gap-2"><i class="bi bi-chevron-down pg-caret" data-caret="history"></i><strong>Revision History</strong></div></div>
    <div class="pg-section-card__body">
        <?php if (empty($revisions)): ?>
            <p class="text-muted small mb-0">No revisions yet — one is saved automatically every time this page is published.</p>
        <?php else: ?>
        <table class="admin-table">
            <thead><tr><th>Version</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                <?php foreach ($revisions as $rev): ?>
                <tr>
                    <td>v<?php echo (int)$rev['version']; ?></td>
                    <td class="text-muted small"><?php echo formatDate($rev['created_at'], 'j M Y, g:i a'); ?></td>
                    <td class="text-end">
                        <form method="post" onsubmit="return confirm('Restore version <?php echo (int)$rev['version']; ?>? This will replace the current sections and SEO with that snapshot.');">
                            <?php echo csrfField(); ?>
                            <input type="hidden" name="action" value="restore_revision">
                            <input type="hidden" name="version" value="<?php echo (int)$rev['version']; ?>">
                            <button class="btn btn-sm btn-outline-secondary rounded-3">Restore</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<script>
document.querySelectorAll('[data-toggle-section]').forEach(function (head) {
    head.addEventListener('click', function () {
        var card = head.closest('.pg-section-card');
        card.classList.toggle('is-collapsed');
        var caret = head.querySelector('.pg-caret');
        if (caret) caret.className = 'bi pg-caret ' + (card.classList.contains('is-collapsed') ? 'bi-chevron-right' : 'bi-chevron-down');
    });
});

var seoTitle = document.getElementById('seoTitleInput');
var seoDesc = document.getElementById('seoDescInput');
if (seoTitle) seoTitle.addEventListener('input', function () { document.getElementById('serpTitle').textContent = this.value; });
if (seoDesc) seoDesc.addEventListener('input', function () { document.getElementById('serpDesc').textContent = this.value; });
</script>
<script src="<?php echo asset('js/media-picker.js'); ?>"></script>
<script src="<?php echo asset('js/link-picker.js'); ?>"></script>
<script src="<?php echo asset('vendor/tinymce/tinymce.min.js'); ?>"></script>
<script>
(function () {
    var pageId = <?php echo (int)$pageId; ?>;
    var editorUrl = window.location.pathname + window.location.search;
    var storageKey = 'vjn_page_draft_' + pageId;
    var dirtyForms = new Set();
    var autosaveTimer = null;
    var isSaving = false;
    var isNavigatingAway = false;

    var indicator = document.getElementById('autosaveIndicator');
    var indLabel = indicator ? indicator.querySelector('.pg-autosave-label') : null;

    function setStatus(state, text) {
        if (!indicator) return;
        indicator.className = 'pg-autosave-indicator' + (state ? ' is-' + state : '');
        if (text && indLabel) indLabel.textContent = text;
    }

    // ── LocalStorage Draft Storage & Recovery ──────────────────────────────
    function saveDraftToStorage() {
        try {
            var draft = {
                timestamp: Date.now(),
                forms: {}
            };
            dirtyForms.forEach(function (form) {
                var action = form.querySelector('[name="action"]') ? form.querySelector('[name="action"]').value : '';
                var sid = form.querySelector('[name="section_id"]') ? form.querySelector('[name="section_id"]').value : '';
                var key = action + (sid ? '_' + sid : '');
                var data = {};
                var fd = new FormData(form);
                fd.forEach(function (val, k) {
                    if (k !== 'csrf_token' && k !== 'is_ajax') {
                        data[k] = val;
                    }
                });
                draft.forms[key] = data;
            });
            if (Object.keys(draft.forms).length > 0) {
                localStorage.setItem(storageKey, JSON.stringify(draft));
            } else {
                localStorage.removeItem(storageKey);
            }
        } catch (e) {}
    }

    function checkExistingDraft() {
        try {
            var raw = localStorage.getItem(storageKey);
            if (!raw) return;
            var draft = JSON.parse(raw);
            if (!draft || !draft.forms || Object.keys(draft.forms).length === 0) return;

            var alertEl = document.getElementById('vjnDraftAlert');
            var timeText = document.getElementById('vjnDraftTimeText');
            if (alertEl) {
                var dateStr = new Date(draft.timestamp).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                if (timeText) timeText.textContent = 'Auto-saved local edits from ' + dateStr + ' are available.';
                alertEl.classList.remove('d-none');
            }
        } catch (e) {}
    }

    var btnRestore = document.getElementById('btnRestoreDraft');
    if (btnRestore) {
        btnRestore.addEventListener('click', function () {
            try {
                var raw = localStorage.getItem(storageKey);
                if (!raw) return;
                var draft = JSON.parse(raw);
                if (!draft.forms) return;

                document.querySelectorAll('form').forEach(function (form) {
                    var action = form.querySelector('[name="action"]') ? form.querySelector('[name="action"]').value : '';
                    var sid = form.querySelector('[name="section_id"]') ? form.querySelector('[name="section_id"]').value : '';
                    var key = action + (sid ? '_' + sid : '');

                    if (draft.forms[key]) {
                        var data = draft.forms[key];
                        Object.keys(data).forEach(function (name) {
                            var el = form.querySelector('[name="' + CSS.escape(name) + '"]');
                            if (el) {
                                if (el.type === 'checkbox') {
                                    el.checked = data[name] == 1;
                                } else {
                                    el.value = data[name];
                                }
                                if (window.tinymce && el.classList.contains('page-richtext')) {
                                    var ed = tinymce.get(el.id);
                                    if (ed) ed.setContent(data[name]);
                                }
                            }
                        });
                        markFormDirty(form);
                    }
                });
                document.getElementById('vjnDraftAlert').classList.add('d-none');
                triggerAutosave();
            } catch (err) {
                console.error('Draft restore failed:', err);
            }
        });
    }

    var btnDiscard = document.getElementById('btnDiscardDraft');
    if (btnDiscard) {
        btnDiscard.addEventListener('click', function () {
            localStorage.removeItem(storageKey);
            document.getElementById('vjnDraftAlert').classList.add('d-none');
        });
    }

    // ── Dirty State & Autosave ─────────────────────────────────────────────
    function getSectionDirtyBadge(form) {
        var sidInput = form.querySelector('[name="section_id"]');
        if (sidInput) {
            return document.getElementById('sec-dirty-' + sidInput.value);
        }
        var actionInput = form.querySelector('[name="action"]');
        if (actionInput) {
            if (actionInput.value === 'save_title') return document.getElementById('sec-dirty-title');
            if (actionInput.value === 'save_seo') return document.getElementById('sec-dirty-seo');
        }
        return null;
    }

    function markFormDirty(form) {
        if (!form) return;
        dirtyForms.add(form);
        setStatus('dirty', 'Unsaved changes');

        var badge = getSectionDirtyBadge(form);
        if (badge) badge.classList.remove('d-none');

        saveDraftToStorage();

        clearTimeout(autosaveTimer);
        autosaveTimer = setTimeout(triggerAutosave, 2500);
    }

    function triggerAutosave() {
        if (dirtyForms.size === 0 || isSaving) return;
        var formsToSave = Array.from(dirtyForms);
        saveNextForm(formsToSave, 0);
    }

    function saveNextForm(forms, index) {
        if (index >= forms.length) {
            isSaving = false;
            if (dirtyForms.size === 0) {
                var now = new Date();
                var timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                setStatus('', 'Saved at ' + timeStr);
                localStorage.removeItem(storageKey);
            } else {
                setStatus('dirty', 'Unsaved changes');
            }
            return;
        }

        var form = forms[index];
        if (window.tinymce) {
            form.querySelectorAll('.page-richtext').forEach(function (ta) {
                var ed = tinymce.get(ta.id);
                if (ed) ed.save();
            });
        }

        var fd = new FormData(form);
        fd.append('is_ajax', '1');

        isSaving = true;
        setStatus('saving', 'Autosaving…');

        fetch(editorUrl, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: fd
        })
        .then(function (res) {
            if (!res.ok) throw new Error('Server returned ' + res.status);
            return res.json();
        })
        .then(function (data) {
            if (data.success) {
                dirtyForms.delete(form);
                var badge = getSectionDirtyBadge(form);
                if (badge) badge.classList.add('d-none');
                saveDraftToStorage();
                saveNextForm(forms, index + 1);
            } else {
                throw new Error(data.error || 'Autosave error');
            }
        })
        .catch(function (err) {
            console.warn('Autosave notice:', err.message);
            isSaving = false;
            setStatus('error', 'Autosave paused');
        });
    }

    // Manual Save Button Handler (Instant Save without reload)
    function handleManualSave(form, submitBtn) {
        if (window.tinymce) {
            form.querySelectorAll('.page-richtext').forEach(function (ta) {
                var ed = tinymce.get(ta.id);
                if (ed) ed.save();
            });
        }

        var originalHtml = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Saving…';
        }

        var fd = new FormData(form);
        fd.append('is_ajax', '1');
        setStatus('saving', 'Saving…');

        fetch(editorUrl, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: fd
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data.success) {
                dirtyForms.delete(form);
                var badge = getSectionDirtyBadge(form);
                if (badge) badge.classList.add('d-none');
                saveDraftToStorage();

                var now = new Date();
                var timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                setStatus('', 'Saved at ' + timeStr);

                if (submitBtn) {
                    submitBtn.classList.remove('btn-primary', 'btn-outline-primary');
                    submitBtn.classList.add('btn-success');
                    submitBtn.innerHTML = '<i class="bi bi-check2 me-1"></i> Saved!';
                    setTimeout(function () {
                        submitBtn.classList.remove('btn-success');
                        submitBtn.classList.add(form.id === 'form-page-title' ? 'btn-outline-primary' : 'btn-primary');
                        submitBtn.innerHTML = originalHtml;
                        submitBtn.disabled = false;
                    }, 1800);
                }
            } else {
                alert('Save failed: ' + (data.error || 'Unknown error'));
                if (submitBtn) {
                    submitBtn.innerHTML = originalHtml;
                    submitBtn.disabled = false;
                }
                setStatus('error', 'Save failed');
            }
        })
        .catch(function (err) {
            alert('Save failed: ' + err.message);
            if (submitBtn) {
                submitBtn.innerHTML = originalHtml;
                submitBtn.disabled = false;
            }
            setStatus('error', 'Save failed');
        });
    }

    // Attach form listeners
    var editableActions = ['save_title', 'save_section', 'save_seo'];
    document.querySelectorAll('form').forEach(function (form) {
        var actionInput = form.querySelector('[name="action"]');
        var action = actionInput ? actionInput.value : '';

        if (editableActions.indexOf(action) !== -1) {
            form.addEventListener('input', function () { markFormDirty(form); });
            form.addEventListener('change', function () { markFormDirty(form); });

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var btn = form.querySelector('button[type="submit"]');
                handleManualSave(form, btn);
            });
        } else {
            // Publishing or state actions
            form.addEventListener('submit', function () {
                isNavigatingAway = true;
            });
        }
    });

    // Hook for external input changes (MediaPicker, LinkPicker, TinyMCE)
    window.vjnOnEditorChange = function (ed) {
        var el = ed.getElement();
        if (el) {
            var form = el.closest('form');
            if (form) markFormDirty(form);
        }
    };

    // ── Unsaved-Changes Browser Warning ───────────────────────────────────
    window.addEventListener('beforeunload', function (e) {
        if (isNavigatingAway) return;
        if (dirtyForms.size > 0 || isSaving) {
            var msg = 'You have unsaved changes on this page. Are you sure you want to leave?';
            e.preventDefault();
            e.returnValue = msg;
            return msg;
        }
    });

    // Check for draft recovery on initial page load
    checkExistingDraft();

    // ── TinyMCE Initialization ────────────────────────────────────────────
    if (window.tinymce) {
        tinymce.init({
            selector: '.page-richtext',
            license_key: 'gpl',
            base_url: (window.SITE_URL || '') + '/assets/vendor/tinymce',
            height: 220,
            menubar: false,
            plugins: 'lists link',
            toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link blockquote | removeformat',
            block_formats: 'Paragraph=p; Heading 3=h3; Heading 4=h4',
            entity_encoding: 'raw',
            images_upload_handler: function (blobInfo) {
                return new Promise(function (resolve, reject) {
                    var formData = new FormData();
                    formData.append('file', blobInfo.blob(), blobInfo.filename());
                    formData.append('csrf_token', window.CSRF_TOKEN || '');
                    fetch((window.SITE_URL || '') + '/api/media/upload.php', { method: 'POST', body: formData })
                        .then(function (r) { return r.json(); })
                        .then(function (data) {
                            if (data.success && data.file_url) { resolve(data.file_url); }
                            else { reject(data.error || 'Image upload failed.'); }
                        })
                        .catch(function () { reject('Image upload failed.'); });
                });
            },
            setup: function (editor) {
                editor.on('change input keyup NodeChange undo redo', function () {
                    editor.save();
                    if (window.vjnOnEditorChange) {
                        window.vjnOnEditorChange(editor);
                    }
                });
            }
        });

        // Collapse sections after TinyMCE initializes visible, except the first
        setTimeout(function () {
            document.querySelectorAll('.pg-section-card').forEach(function (card, i) {
                if (i > 1 && card.querySelector('[data-toggle-section]')) {
                    card.classList.add('is-collapsed');
                    var caret = card.querySelector('.pg-caret');
                    if (caret) caret.className = 'bi pg-caret bi-chevron-right';
                }
            });
        }, 400);
    }
})();
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
