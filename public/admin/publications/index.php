<?php
/**
 * Admin - Publications Management
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$pageTitle = 'Publications Management | VJN Admin';
$activeNav = 'publications';

$flashMessage = '';
$flashType = 'success';
$statusFilter = $_GET['status'] ?? null;
$search = $_GET['search'] ?? '';

// Handle Delete
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    try {
        PublicationRepository::delete($deleteId);
        $flashMessage = "Publication deleted.";
    } catch (Exception $e) {
        $flashMessage = "Error: " . $e->getMessage();
        $flashType = 'danger';
    }
}

// Handle Status Change
if (isset($_GET['set_status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['set_status'];
    if (in_array($status, ['published', 'draft', 'archived'])) {
        try {
            $data = ['status' => $status];
            if ($status === 'published') {
                $data['published_at'] = date('Y-m-d H:i:s');
            }
            PublicationRepository::update($id, $data);
            $flashMessage = "Publication status changed.";
        } catch (Exception $e) {
            $flashMessage = "Error: " . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

$stats = PublicationRepository::getStats();
$publications = PublicationRepository::getAllForAdmin(1, 50, $statusFilter, $search);

require_once INCLUDES_DIR . '/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-file-pdf text-primary me-2"></i>Publications & Documents
        </h1>
        <p class="text-muted mb-0 small">Manage official documents, reports, and publications</p>
    </div>
    <a href="<?php echo url('admin/publications/editor'); ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
        <i class="bi bi-plus-lg me-1"></i> New Publication
    </a>
</div>

<?php if (!empty($flashMessage)): ?>
<div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 mb-4" role="alert">
    <i class="bi bi-info-circle-fill me-2"></i> <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--success-color);">
            <div class="stat-header">
                <span class="stat-label">Published</span>
                <div class="stat-icon" style="background: #d1fae5; color: var(--success-color);"><i class="bi bi-check-circle"></i></div>
            </div>
            <div class="stat-value"><?php echo $stats['published']; ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--warning-color);">
            <div class="stat-header">
                <span class="stat-label">Drafts</span>
                <div class="stat-icon" style="background: #fef3c7; color: var(--warning-color);"><i class="bi bi-pencil"></i></div>
            </div>
            <div class="stat-value"><?php echo $stats['draft']; ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid #3b82f6;">
            <div class="stat-header">
                <span class="stat-label">Total Downloads</span>
                <div class="stat-icon" style="background: #dbeafe; color: #3b82f6;"><i class="bi bi-download"></i></div>
            </div>
            <div class="stat-value"><?php echo number_format($stats['total_downloads']); ?></div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="admin-filter-bar mb-4">
    <div class="btn-group btn-group-sm rounded-pill p-1 bg-light" role="group">
        <a href="<?php echo url('admin/publications'); ?>" class="btn rounded-pill px-3 <?php echo empty($statusFilter) ? 'btn-primary shadow-sm' : 'btn-light'; ?>">
            All (<?php echo $stats['total']; ?>)
        </a>
        <a href="<?php echo url('admin/publications?status=published'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'published' ? 'btn-success shadow-sm' : 'btn-light'; ?>">
            Published (<?php echo $stats['published']; ?>)
        </a>
        <a href="<?php echo url('admin/publications?status=draft'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'draft' ? 'btn-warning text-dark shadow-sm' : 'btn-light'; ?>">
            Drafts (<?php echo $stats['draft']; ?>)
        </a>
    </div>

    <form method="GET" class="ms-auto">
        <input type="hidden" name="status" value="<?php echo e($statusFilter); ?>">
        <div class="input-group input-group-sm" style="width: 280px;">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control border-start-0"
                   placeholder="Search publications..." value="<?php echo e($search); ?>">
        </div>
    </form>
</div>

<!-- Table -->
<div class="dash-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Downloads</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($publications)): ?>
                    <?php foreach ($publications as $pub):
                        $statusClass = match($pub['status']) {
                            'published' => 'status-published',
                            'draft' => 'status-draft',
                            'scheduled' => 'status-pending',
                            'archived' => 'status-past',
                            default => 'status-pending'
                        };
                    ?>
                    <tr>
                        <td>
                            <strong class="d-block text-dark"><?php echo e(substr($pub['title'], 0, 50)); ?></strong>
                            <small class="text-muted"><?php echo e($pub['type_name']); ?></small>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?php echo e($pub['type_name'] ?? 'Other'); ?></span></td>
                        <td><small class="text-muted"><?php echo date('M d, Y', strtotime($pub['publication_date'])); ?></small></td>
                        <td><span class="status-pill <?php echo $statusClass; ?>"><?php echo ucfirst($pub['status']); ?></span></td>
                        <td><span class="badge bg-light text-dark"><i class="bi bi-download me-1"></i><?php echo number_format($pub['download_count'] ?? 0); ?></span></td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                                    <li><a class="dropdown-item py-1 text-primary" href="<?php echo url('admin/publications/editor?id=' . $pub['id']); ?>"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                    <li><a class="dropdown-item py-1 text-info" href="<?php echo url('publications/' . $pub['slug']); ?>" target="_blank"><i class="bi bi-eye me-2"></i>View</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><h6 class="dropdown-header small">Status</h6></li>
                                    <li><a class="dropdown-item py-1 text-success" href="?set_status=published&id=<?php echo $pub['id']; ?>"><i class="bi bi-check-circle me-2"></i>Publish</a></li>
                                    <li><a class="dropdown-item py-1 text-warning" href="?set_status=draft&id=<?php echo $pub['id']; ?>"><i class="bi bi-pencil me-2"></i>Draft</a></li>
                                    <li><a class="dropdown-item py-1 text-secondary" href="?set_status=archived&id=<?php echo $pub['id']; ?>"><i class="bi bi-archive me-2"></i>Archive</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item py-1 text-danger" href="#" onclick="return confirm('Delete this publication?') && (window.location='?delete=<?php echo $pub['id']; ?>');"><i class="bi bi-trash me-2"></i>Delete</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            No publications found. <a href="<?php echo url('admin/publications/editor'); ?>">Create your first publication</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
