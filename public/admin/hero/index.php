<?php
/**
 * Admin — Hero Slider Management (Index)
 * Lists homepage hero slides with their live state, ordering and quick actions.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();
require_once INCLUDES_DIR . '/hero-image.php';

$pageTitle = 'Hero Slider | VJN Admin';
$activeNav = 'hero';

$flashMessage = '';
$flashType    = 'success';

$statusFilter = $_GET['status'] ?? null;
$search       = trim($_GET['search'] ?? '');

// --- Mutating actions (POST only, CSRF protected) --------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $flashMessage = 'Security token expired. Please try again.';
        $flashType    = 'danger';
    } else {
        $action = $_POST['action'] ?? '';

        try {
            if ($action === 'delete' && !empty($_POST['id'])) {
                HeroSlideRepository::delete((int)$_POST['id']);
                logActivity('delete', 'hero_slide', 'Deleted hero slide #' . (int)$_POST['id'], (int)$_POST['id']);
                $flashMessage = 'Slide deleted.';

            } elseif ($action === 'set_status' && !empty($_POST['id'])) {
                $new = $_POST['status'] ?? '';
                if (in_array($new, HeroSlideRepository::STATUSES, true)) {
                    HeroSlideRepository::update((int)$_POST['id'], ['status' => $new]);
                    logActivity('update', 'hero_slide', "Hero slide #{$_POST['id']} set to {$new}", (int)$_POST['id']);
                    $flashMessage = "Slide moved to '{$new}'.";
                }

            } elseif ($action === 'nudge' && !empty($_POST['id'])) {
                HeroSlideRepository::nudge((int)$_POST['id'], $_POST['direction'] ?? 'up');
                $flashMessage = 'Slide order updated.';

            } elseif ($action === 'reorder' && !empty($_POST['order'])) {
                HeroSlideRepository::reorder(explode(',', $_POST['order']));
                $flashMessage = 'Slide order saved.';
            }
        } catch (Exception $e) {
            $flashMessage = 'Action failed: ' . $e->getMessage();
            $flashType    = 'danger';
        }
    }
}

$slides = HeroSlideRepository::getAllForAdmin($search, $statusFilter);
$liveCount = count(array_filter($slides, fn($s) => $s['live_state']['state'] === 'live'));

require_once INCLUDES_DIR . '/admin_header.php';
?>

<style>
.hero-admin-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #fff;
    overflow: hidden;
    transition: box-shadow .2s ease, border-color .2s ease;
}
.hero-admin-card:hover { box-shadow: 0 8px 24px rgba(15,23,42,.07); border-color: #cbd5e1; }
.hero-admin-card.is-dragging { opacity: .5; }
.hero-admin-card.drag-over { border-color: #0d47a1; box-shadow: 0 0 0 2px rgba(13,71,161,.18); }
.hero-admin-thumb {
    width: 190px; height: 107px; flex-shrink: 0;
    background: #0f172a center/cover no-repeat;
    border-radius: 10px; position: relative; overflow: hidden;
}
.hero-admin-thumb .no-img {
    position: absolute; inset: 0; display: grid; place-items: center;
    color: #64748b; font-size: 12px;
}
.hero-admin-eyebrow {
    font-size: 11px; font-weight: 700; letter-spacing: .12em;
    text-transform: uppercase; color: #b45309;
}
.hero-drag-handle { cursor: grab; color: #94a3b8; }
.hero-drag-handle:active { cursor: grabbing; }
.hero-order-badge {
    width: 28px; height: 28px; display: grid; place-items: center;
    border-radius: 8px; background: #0f172a; color: #fff;
    font-size: 12px; font-weight: 700;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-images text-primary me-2"></i>Homepage Hero Slider
        </h1>
        <p class="text-muted mb-0 small">
            The first thing visitors see. <strong><?php echo $liveCount; ?></strong> slide<?php echo $liveCount === 1 ? '' : 's'; ?> currently live on the homepage.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo url(''); ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> View Homepage
        </a>
        <a href="<?php echo url('admin/hero/editor'); ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> New Slide
        </a>
    </div>
</div>

<?php if ($flashMessage): ?>
<div class="alert alert-<?php echo e($flashType); ?> alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
    <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if ($liveCount === 0): ?>
<div class="alert alert-warning rounded-3 border-0 shadow-sm d-flex align-items-start gap-2">
    <i class="bi bi-exclamation-triangle-fill mt-1"></i>
    <div>
        <strong>No slides are live right now.</strong>
        The homepage is showing the built-in fallback hero. Publish a slide (and check its schedule dates) to replace it.
    </div>
</div>
<?php endif; ?>

<!-- Filters -->
<form method="get" class="d-flex flex-wrap gap-2 mb-4">
    <input type="search" name="search" value="<?php echo attr($search); ?>" class="form-control form-control-sm rounded-3" style="max-width: 260px;" placeholder="Search title or eyebrow…">
    <select name="status" class="form-select form-select-sm rounded-3" style="max-width: 170px;">
        <option value="">All statuses</option>
        <?php foreach (HeroSlideRepository::STATUSES as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo $statusFilter === $s ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-sm btn-outline-primary rounded-3 px-3">Filter</button>
    <?php if ($search || $statusFilter): ?>
        <a href="<?php echo url('admin/hero'); ?>" class="btn btn-sm btn-link text-muted">Reset</a>
    <?php endif; ?>
</form>

<?php if (empty($slides)): ?>
    <div class="text-center py-5 bg-white rounded-3 border">
        <i class="bi bi-images display-4 text-muted d-block mb-3"></i>
        <h2 class="h5 fw-bold">No hero slides yet</h2>
        <p class="text-muted small mb-3">Create your first slide to take over the homepage hero.</p>
        <a href="<?php echo url('admin/hero/editor'); ?>" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> New Slide
        </a>
    </div>
<?php else: ?>

<form method="post" id="reorderForm">
    <?php echo csrfField(); ?>
    <input type="hidden" name="action" value="reorder">
    <input type="hidden" name="order" id="orderInput">
</form>

<p class="small text-muted mb-2">
    <i class="bi bi-arrows-move me-1"></i>Drag a slide by its handle to reorder, or use the arrows. Order here is the order on the homepage.
</p>

<div id="slideList" class="d-flex flex-column gap-3">
    <?php foreach ($slides as $idx => $slide):
        $state = $slide['live_state'];
        $thumb = heroImageSources($slide['desktop_image'] ?? '');
    ?>
    <div class="hero-admin-card p-3" draggable="true" data-id="<?php echo (int)$slide['id']; ?>">
        <div class="d-flex align-items-start gap-3 flex-wrap flex-md-nowrap">

            <div class="d-flex align-items-center gap-2 pt-1">
                <i class="bi bi-grip-vertical hero-drag-handle fs-5"></i>
                <span class="hero-order-badge"><?php echo str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT); ?></span>
            </div>

            <div class="hero-admin-thumb" <?php echo $thumb['fallback'] ? 'style="background-image:url(\'' . attr($thumb['fallback']) . '\'); background-position:' . (int)$slide['focal_x'] . '% ' . (int)$slide['focal_y'] . '%"' : ''; ?>>
                <?php if (!$thumb['fallback']): ?><span class="no-img"><i class="bi bi-image me-1"></i> No image</span><?php endif; ?>
            </div>

            <div class="flex-grow-1 min-width-0">
                <?php if (!empty($slide['eyebrow'])): ?>
                    <div class="hero-admin-eyebrow mb-1"><?php echo e($slide['eyebrow']); ?></div>
                <?php endif; ?>

                <div class="fw-bold text-dark mb-1" style="font-size: 15px;">
                    <?php echo e(str_replace(["\r\n", "\n"], ' ', $slide['title'])); ?>
                </div>

                <?php if (!empty($slide['description'])): ?>
                    <div class="text-muted small mb-2"><?php echo e(truncate($slide['description'], 120)); ?></div>
                <?php endif; ?>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge bg-<?php echo e($state['tone']); ?> rounded-pill"><?php echo e($state['label']); ?></span>

                    <?php if (!empty($slide['start_at']) || !empty($slide['end_at'])): ?>
                        <span class="badge bg-light text-dark border rounded-pill">
                            <i class="bi bi-calendar-event me-1"></i>
                            <?php
                            echo !empty($slide['start_at']) ? formatDate($slide['start_at'], 'j M Y') : '—';
                            echo ' → ';
                            echo !empty($slide['end_at']) ? formatDate($slide['end_at'], 'j M Y') : '—';
                            ?>
                        </span>
                    <?php endif; ?>

                    <?php if (empty($slide['mobile_image'])): ?>
                        <span class="badge bg-light text-secondary border rounded-pill" title="Desktop image will be reused on phones">
                            <i class="bi bi-phone me-1"></i>No mobile crop
                        </span>
                    <?php endif; ?>

                    <span class="badge bg-light text-secondary border rounded-pill">
                        <i class="bi bi-text-<?php echo $slide['text_align'] === 'right' ? 'right' : 'left'; ?> me-1"></i><?php echo e($slide['text_align']); ?>
                    </span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                <form method="post" class="d-inline">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="action" value="nudge">
                    <input type="hidden" name="id" value="<?php echo (int)$slide['id']; ?>">
                    <button name="direction" value="up" class="btn btn-sm btn-light border" title="Move up" <?php echo $idx === 0 ? 'disabled' : ''; ?>>
                        <i class="bi bi-chevron-up"></i>
                    </button>
                </form>
                <form method="post" class="d-inline">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="action" value="nudge">
                    <input type="hidden" name="id" value="<?php echo (int)$slide['id']; ?>">
                    <button name="direction" value="down" class="btn btn-sm btn-light border" title="Move down" <?php echo $idx === count($slides) - 1 ? 'disabled' : ''; ?>>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                </form>

                <a href="<?php echo url('admin/hero/editor?id=' . (int)$slide['id']); ?>" class="btn btn-sm btn-primary rounded-3 px-3">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>

                <div class="dropdown">
                    <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More actions">
                        <i class="bi bi-three-dots"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                        <?php foreach (HeroSlideRepository::STATUSES as $s): ?>
                            <?php if ($s !== $slide['status']): ?>
                            <li>
                                <form method="post">
                                    <?php echo csrfField(); ?>
                                    <input type="hidden" name="action" value="set_status">
                                    <input type="hidden" name="id" value="<?php echo (int)$slide['id']; ?>">
                                    <input type="hidden" name="status" value="<?php echo $s; ?>">
                                    <button class="dropdown-item small" type="submit">
                                        <i class="bi bi-arrow-right-short me-1"></i>Move to <?php echo ucfirst($s); ?>
                                    </button>
                                </form>
                            </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="post" onsubmit="return confirm('Delete this slide permanently? This cannot be undone.');">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int)$slide['id']; ?>">
                                <button class="dropdown-item small text-danger" type="submit">
                                    <i class="bi bi-trash me-1"></i>Delete
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>
/* Drag-and-drop reordering; the arrow buttons remain as a no-JS fallback. */
(function () {
    var list = document.getElementById('slideList');
    if (!list) return;
    var dragged = null;

    list.addEventListener('dragstart', function (e) {
        var card = e.target.closest('.hero-admin-card');
        if (!card) return;
        dragged = card;
        card.classList.add('is-dragging');
        e.dataTransfer.effectAllowed = 'move';
    });

    list.addEventListener('dragend', function () {
        if (dragged) dragged.classList.remove('is-dragging');
        list.querySelectorAll('.drag-over').forEach(function (el) { el.classList.remove('drag-over'); });
        dragged = null;
    });

    list.addEventListener('dragover', function (e) {
        e.preventDefault();
        var over = e.target.closest('.hero-admin-card');
        if (!over || over === dragged) return;
        list.querySelectorAll('.drag-over').forEach(function (el) { el.classList.remove('drag-over'); });
        over.classList.add('drag-over');
    });

    list.addEventListener('drop', function (e) {
        e.preventDefault();
        var over = e.target.closest('.hero-admin-card');
        if (!over || !dragged || over === dragged) return;

        var cards = Array.prototype.slice.call(list.children);
        if (cards.indexOf(dragged) < cards.indexOf(over)) {
            over.after(dragged);
        } else {
            over.before(dragged);
        }

        var ids = Array.prototype.map.call(list.children, function (c) { return c.getAttribute('data-id'); });
        document.getElementById('orderInput').value = ids.join(',');
        document.getElementById('reorderForm').submit();
    });
})();
</script>

<?php endif; ?>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
