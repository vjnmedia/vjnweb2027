<?php
/**
 * Admin — Pages (Page Content CMS)
 * Lists every editable page (the fixed-template pages seeded by the
 * platform, plus any custom pages an editor has created) with quick
 * publish/duplicate/archive actions.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$pageTitle = 'Pages | VJN Admin';
$activeNav = 'pages';

$flashMessage = '';
$flashType    = 'success';

$statusFilter = $_GET['status'] ?? null;
$search       = trim($_GET['search'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $flashMessage = 'Security token expired. Please try again.';
        $flashType    = 'danger';
    } else {
        $action = $_POST['action'] ?? '';
        $id     = (int)($_POST['id'] ?? 0);

        try {
            if ($action === 'publish' && $id) {
                PageRepository::publish($id, currentUserId());
                PageRepository::saveRevision($id, currentUserId());
                logActivity('update', 'page', "Published page #{$id}", $id);
                $flashMessage = 'Page published.';

            } elseif ($action === 'unpublish' && $id) {
                PageRepository::unpublish($id, currentUserId());
                logActivity('update', 'page', "Unpublished page #{$id}", $id);
                $flashMessage = 'Page moved back to draft.';

            } elseif ($action === 'archive' && $id) {
                PageRepository::archive($id, currentUserId());
                logActivity('update', 'page', "Archived page #{$id}", $id);
                $flashMessage = 'Page archived — its live sections now fall back to the template defaults.';

            } elseif ($action === 'restore' && $id) {
                PageRepository::restore($id, currentUserId());
                logActivity('update', 'page', "Restored page #{$id} from archive", $id);
                $flashMessage = 'Page restored to draft.';

            } elseif ($action === 'duplicate' && $id) {
                $newId = PageRepository::duplicate($id, currentUserId());
                $flashMessage = 'Page duplicated. Editing the copy now.';
                redirect('admin/pages/editor?id=' . $newId . '&saved=1');

            } elseif ($action === 'create') {
                $title = trim($_POST['title'] ?? '');
                if ($title === '') {
                    throw new Exception('A title is required.');
                }
                $slug = PageRepository::ensureUniqueSlug(slugify($title));
                $newId = PageRepository::create([
                    'title'      => $title,
                    'slug'       => $slug,
                    'template'   => 'default',
                    'status'     => 'draft',
                    'created_by' => currentUserId(),
                    'updated_by' => currentUserId(),
                ]);
                logActivity('create', 'page', "Created page: {$title}", $newId);
                redirect('admin/pages/editor?id=' . $newId . '&saved=1');
            }
        } catch (Exception $e) {
            $flashMessage = 'Action failed: ' . $e->getMessage();
            $flashType    = 'danger';
        }
    }
}

$pages = PageRepository::getAllForAdmin($search, $statusFilter);

require_once INCLUDES_DIR . '/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-file-earmark-richtext text-primary me-2"></i>Pages
        </h1>
        <p class="text-muted mb-0 small">Editorial copy for the site's public pages — hero text, section headings, CTAs, stats.</p>
    </div>
    <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#newPageModal">
        <i class="bi bi-plus-lg me-1"></i> New Page
    </button>
</div>

<?php if ($flashMessage): ?>
<div class="alert alert-<?php echo e($flashType); ?> alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
    <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="alert alert-light border small mb-4">
    <i class="bi bi-info-circle me-1"></i>
    <strong>About</strong> and <strong>Contact</strong> are the site's fixed-template pages — their sections map to specific
    spots already built into those page designs. A page you create here with <strong>New Page</strong> is a custom
    page: fully editable now, and will get its own public template in an upcoming phase.
</div>

<!-- Filters -->
<form method="get" class="d-flex flex-wrap gap-2 mb-4">
    <input type="search" name="search" value="<?php echo attr($search); ?>" class="form-control form-control-sm rounded-3" style="max-width: 260px;" placeholder="Search title or slug…">
    <select name="status" class="form-select form-select-sm rounded-3" style="max-width: 170px;">
        <option value="">All statuses</option>
        <?php foreach (PageRepository::STATUSES as $s): ?>
            <option value="<?php echo $s; ?>" <?php echo $statusFilter === $s ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-sm btn-outline-primary rounded-3 px-3">Filter</button>
    <?php if ($search || $statusFilter): ?>
        <a href="<?php echo url('admin/pages'); ?>" class="btn btn-sm btn-link text-muted">Reset</a>
    <?php endif; ?>
</form>

<?php if (empty($pages)): ?>
    <div class="text-center py-5 bg-white rounded-3 border">
        <i class="bi bi-file-earmark-richtext display-4 text-muted d-block mb-3"></i>
        <h2 class="h5 fw-bold">No pages match this filter</h2>
    </div>
<?php else: ?>

<div class="dash-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Template</th>
                <th>Sections</th>
                <th>Last Updated</th>
                <th>Updated By</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pages as $p):
                $statusTone = ['draft' => 'warning', 'published' => 'success', 'archived' => 'secondary'][$p['status']] ?? 'secondary';
            ?>
            <tr>
                <td class="fw-semibold text-dark"><?php echo e($p['title']); ?></td>
                <td><code class="small">/<?php echo e($p['slug']); ?></code></td>
                <td><span class="status-pill status-<?php echo e($p['status']); ?>"><?php echo ucfirst($p['status']); ?></span></td>
                <td><span class="badge bg-light text-dark border"><?php echo e($p['template']); ?></span></td>
                <td><?php echo (int)$p['section_count']; ?></td>
                <td class="text-muted small"><?php echo formatDate($p['updated_at'], 'j M Y, g:i a'); ?></td>
                <td class="text-muted small"><?php echo e($p['updated_by_name'] ?? '—'); ?></td>
                <td class="text-end">
                    <div class="d-inline-flex align-items-center gap-1">
                        <a href="<?php echo url('admin/pages/editor?id=' . (int)$p['id']); ?>" class="btn btn-sm btn-primary rounded-3 px-3">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <?php if ($p['template'] !== 'default'): ?>
                        <a href="<?php echo url($p['slug']); ?>" target="_blank" class="btn btn-sm btn-light border" title="View live page">
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                        <?php endif; ?>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More actions">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                <li>
                                    <form method="post">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="action" value="duplicate">
                                        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                        <button class="dropdown-item small" type="submit"><i class="bi bi-copy me-1"></i>Duplicate</button>
                                    </form>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <?php if ($p['status'] !== 'published'): ?>
                                <li>
                                    <form method="post">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="action" value="publish">
                                        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                        <button class="dropdown-item small" type="submit"><i class="bi bi-arrow-up-circle me-1"></i>Publish</button>
                                    </form>
                                </li>
                                <?php else: ?>
                                <li>
                                    <form method="post">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="action" value="unpublish">
                                        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                        <button class="dropdown-item small" type="submit"><i class="bi bi-arrow-down-circle me-1"></i>Move to Draft</button>
                                    </form>
                                </li>
                                <?php endif; ?>
                                <?php if ($p['status'] !== 'archived'): ?>
                                <li>
                                    <form method="post" onsubmit="return confirm('Archive this page? Its editable sections will stop showing on the live site until restored.');">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="action" value="archive">
                                        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                        <button class="dropdown-item small text-danger" type="submit"><i class="bi bi-archive me-1"></i>Archive</button>
                                    </form>
                                </li>
                                <?php else: ?>
                                <li>
                                    <form method="post">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="action" value="restore">
                                        <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                        <button class="dropdown-item small" type="submit"><i class="bi bi-arrow-counterclockwise me-1"></i>Restore</button>
                                    </form>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php endif; ?>

<!-- New Page modal -->
<div class="modal fade" id="newPageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post">
                <?php echo csrfField(); ?>
                <input type="hidden" name="action" value="create">
                <div class="modal-body p-4">
                    <h5 class="fw-bold mb-3">New custom page</h5>
                    <label class="form-label small fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Our Partners Network" required autofocus>
                    <div class="form-text">The URL slug is generated from this automatically.</div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 fw-semibold">Create Page</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
