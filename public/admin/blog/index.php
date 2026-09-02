<?php
/**
 * Admin - News & Blog Management
 * Professional article list with status, categories, tags, and quick actions
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = 'News & Articles Management | VJN Admin';
$breadcrumbTitle = 'News & Articles';
$activeNav = 'blog';

$flashMessage = '';
$flashType = 'success';
$statusFilter = $_GET['status'] ?? null;
$categoryFilter = $_GET['category'] ?? null;
$search = $_GET['search'] ?? '';
$page = (int)($_GET['page'] ?? 1);
$perPage = 20;

// Handle Delete Article
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    try {
        NewsRepository::delete($deleteId);
        $flashMessage = "Article deleted successfully.";
    } catch (Exception $e) {
        $flashMessage = "Error deleting article: " . $e->getMessage();
        $flashType = 'danger';
    }
}

// Handle Toggle Status
if (isset($_GET['set_status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['set_status'];
    if (in_array($status, ['published', 'draft', 'archived', 'scheduled'])) {
        try {
            $data = ['status' => $status];
            if ($status === 'published') {
                $data['visibility'] = 'public';
                $data['published_at'] = date('Y-m-d H:i:s');
            }
            NewsRepository::update($id, $data);
            $flashMessage = "Article status changed to " . ucfirst($status);
        } catch (Exception $e) {
            $flashMessage = "Error updating article: " . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

// Get statistics
$stats = NewsRepository::getStats();
$categories = NewsRepository::getCategories();

// Fetch articles
$articles = NewsRepository::getAllForAdmin($page, $perPage, $statusFilter, $search);
$totalCount = NewsRepository::getTotalCount($statusFilter);

// Fetch X new posts count for badge
$newXCount = 0;
try {
    $xRow = Database::fetchOne("SELECT COUNT(*) as c FROM x_social_posts WHERE status = 'new'");
    $newXCount = (int)($xRow['c'] ?? 0);
} catch (Exception $e) {}

require_once INCLUDES_DIR . '/admin_header.php';
?>

<!-- Header Title Area -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-newspaper text-primary me-2"></i>News & Articles
        </h1>
        <p class="text-muted mb-0 small">Create, edit, publish, and manage articles with professional editorial tools.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?php echo url('admin/blog/x-updates'); ?>" class="btn btn-sm btn-dark rounded-pill px-3 fw-semibold shadow-sm">
            <i class="bi bi-twitter-x me-1"></i> X Updates
            <?php if ($newXCount > 0): ?>
                <span class="badge bg-warning text-dark ms-1"><?php echo $newXCount; ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo url('news'); ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
            <i class="bi bi-box-arrow-up-right me-1"></i> View Public
        </a>
        <a href="<?php echo url('admin/blog/editor'); ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
            <i class="bi bi-pencil-square me-1"></i> Create Article
        </a>
    </div>
</div>

<?php if (!empty($flashMessage)): ?>
<div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
    <i class="bi bi-info-circle-fill me-2"></i> <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- ── KPI Summary Cards ── -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="border-top: 3px solid var(--success-color);">
            <div class="stat-header">
                <span class="stat-label">Published</span>
                <div class="stat-icon" style="background: #d1fae5; color: var(--success-color);"><i class="bi bi-check2-circle"></i></div>
            </div>
            <div class="stat-value"><?php echo $stats['published']; ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-top: 3px solid var(--warning-color);">
            <div class="stat-header">
                <span class="stat-label">Drafts</span>
                <div class="stat-icon" style="background: #fef3c7; color: var(--warning-color);"><i class="bi bi-pencil"></i></div>
            </div>
            <div class="stat-value"><?php echo $stats['draft']; ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-top: 3px solid #3b82f6;">
            <div class="stat-header">
                <span class="stat-label">Scheduled</span>
                <div class="stat-icon" style="background: #dbeafe; color: #3b82f6;"><i class="bi bi-calendar-event"></i></div>
            </div>
            <div class="stat-value"><?php echo $stats['scheduled']; ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="border-top: 3px solid var(--info-color);">
            <div class="stat-header">
                <span class="stat-label">Total Views</span>
                <div class="stat-icon" style="background: #dbeafe; color: var(--info-color);"><i class="bi bi-eye"></i></div>
            </div>
            <div class="stat-value"><?php echo number_format($stats['total_views']); ?></div>
        </div>
    </div>
</div>

<!-- ── Filter & Search Toolbar ── -->
<div class="admin-filter-bar d-flex flex-wrap align-items-center justify-content-between gap-3">
    <!-- Status Tabs -->
    <div class="btn-group btn-group-sm rounded-pill p-1 bg-light" role="group">
        <a href="<?php echo url('admin/blog'); ?>" class="btn rounded-pill px-3 <?php echo empty($statusFilter) ? 'btn-primary shadow-sm' : 'btn-light'; ?>">
            All (<?php echo $stats['total']; ?>)
        </a>
        <a href="<?php echo url('admin/blog?status=published'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'published' ? 'btn-success shadow-sm' : 'btn-light'; ?>">
            Published (<?php echo $stats['published']; ?>)
        </a>
        <a href="<?php echo url('admin/blog?status=draft'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'draft' ? 'btn-warning text-dark fw-bold shadow-sm' : 'btn-light'; ?>">
            Drafts (<?php echo $stats['draft']; ?>)
        </a>
        <a href="<?php echo url('admin/blog?status=scheduled'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'scheduled' ? 'btn-info shadow-sm' : 'btn-light'; ?>">
            Scheduled (<?php echo $stats['scheduled']; ?>)
        </a>
    </div>

    <!-- Live Search -->
    <div style="min-width: 280px;">
        <form method="GET" class="d-flex">
            <input type="hidden" name="status" value="<?php echo e($statusFilter); ?>">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0"
                       placeholder="Search articles..." value="<?php echo e($search); ?>">
            </div>
        </form>
    </div>
</div>

<!-- ── Articles Table ── -->
<div class="dash-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 35%;">Article</th>
                    <th style="width: 15%;">Category</th>
                    <th style="width: 12%;">Status</th>
                    <th style="width: 12%;">Views</th>
                    <th style="width: 15%;">Published</th>
                    <th class="text-end" style="width: 11%;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($articles)): ?>
                    <?php foreach ($articles as $art):
                        $statusClass = match($art['status']) {
                            'published' => 'status-published',
                            'draft' => 'status-draft',
                            'scheduled' => 'status-pending',
                            'archived' => 'status-past',
                            default => 'status-pending'
                        };
                        $categoryName = $art['category_name'] ?? 'Uncategorized';
                        $publishedDate = $art['published_at'] ? date('M d, Y', strtotime($art['published_at'])) : '—';
                    ?>
                    <tr>
                        <td>
                            <div>
                                <strong class="d-block text-dark" style="font-size: 13.5px;">
                                    <?php echo e($art['title']); ?>
                                    <?php if (!empty($art['is_featured'])): ?>
                                        <span class="badge bg-warning text-dark ms-1" style="font-size: 9px;">
                                            <i class="bi bi-star-fill me-1"></i>Featured
                                        </span>
                                    <?php endif; ?>
                                </strong>
                                <small class="text-muted text-truncate d-block" style="max-width: 350px; font-size: 11px;">
                                    <?php echo e(substr($art['excerpt'] ?: strip_tags($art['content'] ?? ''), 0, 80)); ?>
                                </small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border small">
                                <?php echo e($categoryName); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-pill <?php echo $statusClass; ?>">
                                <?php echo ucfirst($art['status']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-eye me-1"></i><?php echo number_format($art['views'] ?? 0); ?>
                            </span>
                        </td>
                        <td>
                            <small class="text-muted"><?php echo $publishedDate; ?></small>
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                                    <li>
                                        <a class="dropdown-item py-1 text-primary" href="<?php echo url('admin/blog/editor?id=' . $art['id']); ?>">
                                            <i class="bi bi-pencil me-2"></i>Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-1 text-info" href="<?php echo url('news/' . ($art['slug'] ?: $art['id'])); ?>" target="_blank">
                                            <i class="bi bi-eye me-2"></i>View
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><h6 class="dropdown-header small">Change Status</h6></li>
                                    <li>
                                        <a class="dropdown-item py-1 text-success" href="?set_status=published&id=<?php echo $art['id']; ?>">
                                            <i class="bi bi-check-circle me-2"></i>Publish
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-1 text-warning" href="?set_status=draft&id=<?php echo $art['id']; ?>">
                                            <i class="bi bi-pencil me-2"></i>Draft
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-1 text-secondary" href="?set_status=archived&id=<?php echo $art['id']; ?>">
                                            <i class="bi bi-archive me-2"></i>Archive
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item py-1 text-danger" href="#" onclick="return confirmAction('?delete=<?php echo $art['id']; ?>', 'Delete \'<?php echo addslashes($art['title']); ?>\'? This cannot be undone.');">
                                            <i class="bi bi-trash me-2"></i>Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-newspaper display-6 d-block mb-2 text-secondary opacity-50"></i>
                            <?php echo empty($search) ? 'No articles found. ' : 'No articles match your search. '; ?>
                            <a href="<?php echo url('admin/blog/editor'); ?>" class="btn btn-sm btn-primary mt-3">
                                Create your first article
                            </a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function confirmAction(url, message) {
        if (confirm(message)) {
            window.location.href = url;
        }
        return false;
    }
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
