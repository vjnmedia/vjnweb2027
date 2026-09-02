<?php
/**
 * Admin Programs Management — Index
 * Lists all VJN Programs with status, activities, projects, and brochure info.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$pageTitle = 'Programs Management | VJN Admin';
$activeNav = 'programs';

$flashMessage = '';
$flashType = 'success';
$statusFilter = $_GET['status'] ?? null;
$search = $_GET['search'] ?? '';

// Handle Status Toggle
if (isset($_GET['set_status']) && isset($_GET['id'])) {
    $toggleId = (int)$_GET['id'];
    $newStatus = $_GET['set_status'];
    if (in_array($newStatus, ['published', 'draft', 'archived'])) {
        ProgramRepository::update($toggleId, ['status' => $newStatus]);
        $flashMessage = "Program status updated to '$newStatus'.";
    }
}

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];
    if ($deleteId > 0) {
        try {
            ProgramRepository::delete($deleteId);
            $flashMessage = "Program deleted successfully.";
        } catch (Exception $e) {
            $flashMessage = "Error deleting program: " . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

$programs = ProgramRepository::getAllForAdmin($search, $statusFilter);

$totalPrograms = count($programs);
$publishedCount = count(array_filter($programs, fn($p) => $p['status'] === 'published'));
$draftCount     = count(array_filter($programs, fn($p) => $p['status'] === 'draft'));

require_once INCLUDES_DIR . '/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-layers text-primary me-2"></i>Programs Management
        </h1>
        <p class="text-muted mb-0 small">Manage VJN's 5 core programs, activities, impact metrics, and official brochures</p>
    </div>
    <a href="<?php echo url('admin/programs/editor'); ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> New Program
    </a>
</div>

<?php if (!empty($flashMessage)): ?>
<div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 mb-4" role="alert">
    <i class="bi bi-info-circle-fill me-2"></i> <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid #3b82f6;">
            <div class="stat-header">
                <span class="stat-label">Total Programs</span>
                <div class="stat-icon" style="background: #dbeafe; color: #3b82f6;"><i class="bi bi-layers"></i></div>
            </div>
            <div class="stat-value"><?php echo $totalPrograms; ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--success-color);">
            <div class="stat-header">
                <span class="stat-label">Published</span>
                <div class="stat-icon" style="background: #d1fae5; color: var(--success-color);"><i class="bi bi-check-circle"></i></div>
            </div>
            <div class="stat-value"><?php echo $publishedCount; ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--warning-color);">
            <div class="stat-header">
                <span class="stat-label">Drafts</span>
                <div class="stat-icon" style="background: #fef3c7; color: var(--warning-color);"><i class="bi bi-pencil"></i></div>
            </div>
            <div class="stat-value"><?php echo $draftCount; ?></div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="admin-filter-bar mb-4">
    <form method="get" class="row g-3 align-items-end">
        <div class="col-md-6">
            <label class="small fw-semibold text-muted mb-1">Search Programs</label>
            <input type="text" name="search" value="<?php echo attr($search); ?>" class="form-control form-control-sm rounded-pill" placeholder="Search by title or subtitle...">
        </div>
        <div class="col-md-3">
            <label class="small fw-semibold text-muted mb-1">Status</label>
            <select name="status" class="form-select form-select-sm rounded-pill">
                <option value="">All Status</option>
                <option value="published" <?php echo $statusFilter === 'published' ? 'selected' : ''; ?>>Published</option>
                <option value="draft" <?php echo $statusFilter === 'draft' ? 'selected' : ''; ?>>Draft</option>
                <option value="archived" <?php echo $statusFilter === 'archived' ? 'selected' : ''; ?>>Archived</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">
                <i class="bi bi-search me-1"></i>Filter
            </button>
            <?php if ($search || $statusFilter): ?>
                <a href="<?php echo url('admin/programs'); ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 ms-1">Clear</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Programs Table -->
<div class="dash-card">
    <div class="dash-card-header">
        <span class="dash-card-title">
            <i class="bi bi-list-ul"></i> All Programs
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill ms-2 fw-semibold" style="font-size: 11px;"><?php echo $totalPrograms; ?> total</span>
        </span>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Program</th>
                    <th>Status</th>
                    <th>Activities</th>
                    <th>Projects</th>
                    <th>Publications</th>
                    <th>Brochure</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($programs)): ?>
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">No programs found.</td>
                </tr>
                <?php else: ?>
                <?php foreach ($programs as $prog): ?>
                <tr>
                    <td class="fw-semibold text-muted"><?php echo (int)$prog['display_order']; ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <?php if (!empty($prog['featured_image'])): ?>
                                <img src="<?php echo media_url($prog['featured_image']); ?>" class="rounded-2" style="width: 44px; height: 44px; object-fit: cover;" alt="">
                            <?php else: ?>
                                <div class="rounded-2 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 18px;">
                                    <i class="bi <?php echo $prog['icon'] ?: 'bi-star'; ?>"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <strong class="text-dark" style="font-size: 13.5px;"><?php echo e($prog['title']); ?></strong>
                                <div class="small text-muted">/programs/<?php echo e($prog['slug']); ?></div>
                                <?php if (!empty($prog['subtitle'])): ?>
                                    <div class="small text-muted mt-1" style="max-width: 260px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo e($prog['subtitle']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="status-pill status-<?php echo $prog['status']; ?>">
                            <?php echo ucfirst($prog['status']); ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border rounded-pill px-2 fw-semibold"><?php echo (int)$prog['activities_count']; ?></span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border rounded-pill px-2 fw-semibold"><?php echo (int)$prog['projects_count']; ?></span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border rounded-pill px-2 fw-semibold"><?php echo (int)$prog['publications_count']; ?></span>
                    </td>
                    <td>
                        <?php if (!empty($prog['brochure_file'])): ?>
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2">
                                <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                            </span>
                        <?php else: ?>
                            <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="<?php echo url('programs/' . $prog['slug']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="View on site">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?php echo url('admin/programs/editor?id=' . $prog['id']); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Edit program">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ($prog['status'] === 'published'): ?>
                                <a href="<?php echo url('admin/programs?set_status=draft&id=' . $prog['id']); ?>" class="btn btn-sm btn-outline-warning rounded-pill px-2" title="Set to draft">
                                    <i class="bi bi-archive"></i>
                                </a>
                            <?php else: ?>
                                <a href="<?php echo url('admin/programs?set_status=published&id=' . $prog['id']); ?>" class="btn btn-sm btn-outline-success rounded-pill px-2" title="Publish">
                                    <i class="bi bi-check-lg"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
