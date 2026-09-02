<?php
/**
 * Admin - Staff Directory Management
 * Full CRUD over the CMS-driven staff module: search, filter, sort, bulk
 * actions, archive/restore, and per-record navigation to the editor.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$pageTitle = 'Staff Directory | VJN Admin';
$activeNav = 'staff';

$flashMessage = '';
$flashType = 'success';

// ── Mutating actions (POST, CSRF-protected) ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $flashMessage = 'Security token expired. Please try again.';
        $flashType = 'danger';
    } else {
        $action = $_POST['action'] ?? '';
        try {
            if ($action === 'archive') {
                StaffRepository::archive((int)$_POST['id']);
                $flashMessage = 'Staff member archived and removed from the public directory. The record and its history are kept.';
            } elseif ($action === 'restore') {
                StaffRepository::restore((int)$_POST['id']);
                $flashMessage = 'Staff member restored to Active.';
            } elseif ($action === 'delete') {
                $s = StaffRepository::getById((int)$_POST['id']);
                StaffRepository::delete((int)$_POST['id']);
                $flashMessage = 'Staff record for ' . ($s['full_name'] ?? 'member') . ' permanently deleted.';
                logActivity('delete', 'staff', 'Deleted staff #' . (int)$_POST['id']);
            } elseif ($action === 'duplicate') {
                $newId = StaffRepository::duplicate((int)$_POST['id']);
                $flashMessage = 'Duplicated. Edit the copy to publish it.';
                redirect('admin/staff/editor?id=' . (int)$newId);
            } elseif ($action === 'nudge') {
                StaffRepository::nudge((int)$_POST['id'], $_POST['direction'] ?? 'up');
                $flashMessage = 'Order updated.';
            } elseif ($action === 'bulk') {
                $ids = array_filter(array_map('intval', explode(',', $_POST['ids'] ?? '')));
                $bulkAction = $_POST['bulk_action'] ?? '';
                if (empty($ids)) {
                    throw new Exception('No staff selected.');
                }
                switch ($bulkAction) {
                    case 'publish':
                        $n = StaffRepository::bulkTogglePublic($ids, true);
                        $flashMessage = "$n record(s) published to the public directory.";
                        break;
                    case 'unpublish':
                        $n = StaffRepository::bulkTogglePublic($ids, false);
                        $flashMessage = "$n record(s) hidden from the public directory.";
                        break;
                    case 'archive':
                        $n = StaffRepository::bulkSetStatus($ids, 'archived');
                        $flashMessage = "$n record(s) archived.";
                        break;
                    default:
                        throw new Exception('Unknown bulk action.');
                }
            }
        } catch (Exception $e) {
            $flashMessage = 'Error: ' . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

// ── Filters ──────────────────────────────────────────────────────────────
$filters = [
    'status'        => $_GET['status'] ?? null,
    'department_id' => $_GET['department_id'] ?? null,
    'position_id'   => $_GET['position_id'] ?? null,
    'is_leadership' => $_GET['is_leadership'] ?? '',
    'search'        => trim($_GET['search'] ?? ''),
    'sort'          => $_GET['sort'] ?? 'display_order',
];
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;

$staffList = StaffRepository::getAllForAdmin($filters, $page, $perPage);
$totalCount = StaffRepository::countForAdmin($filters);
$totalPages = max(1, (int)ceil($totalCount / $perPage));
$stats = StaffRepository::getStats();
$departments = DepartmentRepository::getAll();
$positions = PositionRepository::getAll();

function staffAdminUrl(array $overrides = []) {
    $params = array_merge($_GET, $overrides);
    foreach ($params as $k => $v) {
        if ($v === null || $v === '') unset($params[$k]);
    }
    return url('admin/staff') . (count($params) ? '?' . http_build_query($params) : '');
}

require_once INCLUDES_DIR . '/admin_header.php';
?>

<style>
.staff-thumb {
    width: 38px; height: 38px; border-radius: 50%; object-fit: cover;
    border: 1px solid #e2e8f0; flex-shrink: 0;
}
.staff-thumb-fallback {
    width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    background: #eff6ff; color: #0d47a1; font-weight: 700; font-size: 13px;
}
</style>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-person-badge-fill text-primary me-2"></i>Staff Directory
        </h1>
        <p class="text-muted mb-0 small">Manage every profile behind the public /staff directory — CRUD, publishing, and organization.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo url('staff'); ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
            <i class="bi bi-box-arrow-up-right me-1"></i> Public Page
        </a>
        <a href="<?php echo url('admin/staff/editor'); ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Add Staff Member
        </a>
    </div>
</div>

<?php if ($flashMessage): ?>
<div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
    <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- ── KPI cards ── -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-top: 3px solid var(--success-color);">
            <div class="stat-header">
                <span class="stat-label">Active</span>
                <div class="stat-icon" style="background: #d1fae5; color: var(--success-color);"><i class="bi bi-person-check-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $stats['active']; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-people"></i> of <?php echo $stats['total']; ?> total</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-top: 3px solid var(--accent);">
            <div class="stat-header">
                <span class="stat-label">Leadership</span>
                <div class="stat-icon" style="background: #ede9fe; color: var(--accent);"><i class="bi bi-award-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $stats['leadership']; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-star-fill text-warning"></i> Shown in Leadership band</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-top: 3px solid var(--warning-color);">
            <div class="stat-header">
                <span class="stat-label">Featured</span>
                <div class="stat-icon" style="background: #fef3c7; color: var(--warning-color);"><i class="bi bi-star-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $stats['featured']; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-house"></i> Eligible for homepage</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-top: 3px solid #64748b;">
            <div class="stat-header">
                <span class="stat-label">Archived</span>
                <div class="stat-icon" style="background: #f1f5f9; color: #64748b;"><i class="bi bi-archive-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $stats['archived']; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-eye-slash"></i> Hidden, restorable</div>
        </div>
    </div>
</div>

<!-- ── Filters ── -->
<div class="admin-filter-bar">
    <form method="get" class="row g-2 align-items-center">
        <div class="col-md-3">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="<?php echo attr($filters['search']); ?>" class="form-control border-start-0" placeholder="Search name or email...">
            </div>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All statuses</option>
                <?php foreach (StaffRepository::STATUSES as $st): ?>
                    <option value="<?php echo $st; ?>" <?php echo $filters['status'] === $st ? 'selected' : ''; ?>><?php echo ucwords(str_replace('_', ' ', $st)); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All departments</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?php echo (int)$d['id']; ?>" <?php echo (string)$filters['department_id'] === (string)$d['id'] ? 'selected' : ''; ?>><?php echo e($d['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="position_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">All positions</option>
                <?php foreach ($positions as $p): ?>
                    <option value="<?php echo (int)$p['id']; ?>" <?php echo (string)$filters['position_id'] === (string)$p['id'] ? 'selected' : ''; ?>><?php echo e($p['title']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="display_order" <?php echo $filters['sort'] === 'display_order' ? 'selected' : ''; ?>>Sort: Display order</option>
                <option value="name" <?php echo $filters['sort'] === 'name' ? 'selected' : ''; ?>>Sort: Name</option>
                <option value="department" <?php echo $filters['sort'] === 'department' ? 'selected' : ''; ?>>Sort: Department</option>
                <option value="updated" <?php echo $filters['sort'] === 'updated' ? 'selected' : ''; ?>>Sort: Recently updated</option>
            </select>
        </div>
        <?php if ($filters['search'] || $filters['status'] || $filters['department_id'] || $filters['position_id']): ?>
            <div class="col-12"><a href="<?php echo url('admin/staff'); ?>" class="small text-muted">Reset filters</a></div>
        <?php endif; ?>
    </form>
</div>

<!-- ── Bulk action bar ── -->
<form method="post" id="bulkForm" class="mt-3">
    <?php echo csrfField(); ?>
    <input type="hidden" name="action" value="bulk">
    <input type="hidden" name="ids" id="bulkIds" value="">
    <div class="d-flex align-items-center gap-2 mb-2" id="bulkBar" style="display:none !important;">
        <span class="small text-muted"><span id="bulkCount">0</span> selected</span>
        <button type="submit" name="bulk_action" value="publish" class="btn btn-sm btn-outline-success rounded-pill px-3"><i class="bi bi-eye me-1"></i>Publish</button>
        <button type="submit" name="bulk_action" value="unpublish" class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="bi bi-eye-slash me-1"></i>Unpublish</button>
        <button type="submit" name="bulk_action" value="archive" class="btn btn-sm btn-outline-warning rounded-pill px-3" onclick="return confirm('Archive the selected staff? They will be removed from the public directory; records are kept.');"><i class="bi bi-archive me-1"></i>Archive</button>
    </div>
</form>

<!-- ── Staff Table ── -->
<div class="dash-card">
    <div class="table-responsive">
        <table class="admin-table" id="staffTable">
            <thead>
                <tr>
                    <th style="width: 34px;"><input type="checkbox" id="checkAll"></th>
                    <th>Staff Member</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Visibility</th>
                    <th>Order</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($staffList)): ?>
                    <?php foreach ($staffList as $s):
                        $photoUrl = staffPhotoUrl($s['photo']);
                        $statusClass = match ($s['status']) {
                            'active'   => 'status-active',
                            'archived' => 'status-past',
                            'former'   => 'status-inactive',
                            'on_leave' => 'status-pending',
                            default    => 'status-inactive',
                        };
                    ?>
                    <tr>
                        <td><input type="checkbox" class="rowCheck" value="<?php echo (int)$s['id']; ?>"></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <?php if ($photoUrl): ?>
                                    <img src="<?php echo attr($photoUrl); ?>" alt="" class="staff-thumb">
                                <?php else: ?>
                                    <div class="staff-thumb-fallback"><?php echo e(strtoupper(substr($s['full_name'], 0, 1))); ?></div>
                                <?php endif; ?>
                                <div class="min-width-0">
                                    <strong class="d-block text-dark text-truncate" style="font-size: 13.5px; max-width: 180px;">
                                        <?php echo e($s['full_name']); ?>
                                        <?php if ($s['is_leadership']): ?><i class="bi bi-award-fill text-warning ms-1" title="Leadership"></i><?php endif; ?>
                                        <?php if ($s['is_featured']): ?><i class="bi bi-star-fill text-primary ms-1" title="Featured"></i><?php endif; ?>
                                    </strong>
                                </div>
                            </div>
                        </td>
                        <td><span class="small text-secondary"><?php echo e($s['position_title'] ?? '—'); ?></span></td>
                        <td><span class="badge bg-light text-dark border small"><?php echo e($s['department_name'] ?? '—'); ?></span></td>
                        <td><span class="status-pill <?php echo $statusClass; ?>"><?php echo str_replace('_', ' ', $s['status']); ?></span></td>
                        <td>
                            <?php if ($s['is_public']): ?>
                                <span class="small text-success"><i class="bi bi-eye-fill me-1"></i>Public</span>
                            <?php else: ?>
                                <span class="small text-muted"><i class="bi bi-eye-slash me-1"></i>Hidden</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <form method="post"><?php echo csrfField(); ?><input type="hidden" name="action" value="nudge"><input type="hidden" name="direction" value="up"><input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>"><button class="btn btn-sm btn-light border" style="padding:2px 6px;" title="Move up"><i class="bi bi-chevron-up small"></i></button></form>
                                <form method="post"><?php echo csrfField(); ?><input type="hidden" name="action" value="nudge"><input type="hidden" name="direction" value="down"><input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>"><button class="btn btn-sm btn-light border" style="padding:2px 6px;" title="Move down"><i class="bi bi-chevron-down small"></i></button></form>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="dropdown" aria-label="Actions">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                                    <li><a class="dropdown-item py-1" href="<?php echo url('admin/staff/editor?id=' . (int)$s['id']); ?>"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                    <li><a class="dropdown-item py-1" href="<?php echo url('staff/' . $s['slug']); ?>" target="_blank"><i class="bi bi-eye me-2"></i>View Public Profile</a></li>
                                    <li>
                                        <form method="post"><?php echo csrfField(); ?><input type="hidden" name="action" value="duplicate"><input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
                                            <button class="dropdown-item py-1" type="submit"><i class="bi bi-copy me-2"></i>Duplicate</button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <?php if ($s['status'] === 'archived'): ?>
                                        <li>
                                            <form method="post"><?php echo csrfField(); ?><input type="hidden" name="action" value="restore"><input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
                                                <button class="dropdown-item py-1 text-success" type="submit"><i class="bi bi-arrow-counterclockwise me-2"></i>Restore</button>
                                            </form>
                                        </li>
                                    <?php else: ?>
                                        <li>
                                            <form method="post"><?php echo csrfField(); ?><input type="hidden" name="action" value="archive"><input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
                                                <button class="dropdown-item py-1 text-warning" type="submit"><i class="bi bi-archive me-2"></i>Archive</button>
                                            </form>
                                        </li>
                                    <?php endif; ?>
                                    <li>
                                        <a class="dropdown-item py-1 text-danger" href="#" onclick="return confirmDelete(<?php echo (int)$s['id']; ?>, <?php echo json_encode($s['full_name']); ?>, <?php echo json_encode($s['position_title'] ?? ''); ?>, <?php echo json_encode($s['department_name'] ?? ''); ?>);">
                                            <i class="bi bi-trash me-2"></i>Delete Permanently
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center py-5 text-muted">No staff members match this filter.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($totalPages > 1): ?>
<nav class="mt-4" aria-label="Staff pagination">
    <ul class="pagination pagination-sm justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                <a class="page-link" href="<?php echo attr(staffAdminUrl(['page' => $i])); ?>"><?php echo $i; ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

<!-- Permanent-delete confirmation -->
<form method="post" id="deleteForm">
    <?php echo csrfField(); ?>
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="deleteId">
</form>

<script>
function confirmDelete(id, name, position, department) {
    const msg = `Permanently delete this staff record?\n\n${name}\n${position || ''}${position && department ? ' — ' : ''}${department || ''}\n\nThis cannot be undone. If this person may return, use Archive instead.`;
    if (confirm(msg)) {
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteForm').submit();
    }
    return false;
}

document.addEventListener('DOMContentLoaded', function () {
    const checkAll = document.getElementById('checkAll');
    const rowChecks = () => Array.from(document.querySelectorAll('.rowCheck'));
    const bulkBar = document.getElementById('bulkBar');
    const bulkCount = document.getElementById('bulkCount');
    const bulkIds = document.getElementById('bulkIds');

    function refresh() {
        const checked = rowChecks().filter(c => c.checked);
        bulkIds.value = checked.map(c => c.value).join(',');
        bulkCount.textContent = checked.length;
        bulkBar.style.setProperty('display', checked.length ? 'flex' : 'none', 'important');
    }

    checkAll?.addEventListener('change', function () {
        rowChecks().forEach(c => c.checked = checkAll.checked);
        refresh();
    });
    rowChecks().forEach(c => c.addEventListener('change', refresh));

    initTableFilter('__noop__', '__noop__'); // no-op guard if helper absent
});
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
