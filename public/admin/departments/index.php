<?php
/**
 * Admin - Department Management
 * Controlled list of VJN organizational departments, referenced by staff.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$pageTitle = 'Departments | VJN Admin';
$activeNav = 'departments';

$flashMessage = '';
$flashType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $flashMessage = 'Security token expired. Please try again.';
        $flashType = 'danger';
    } else {
        $action = $_POST['action'] ?? '';
        try {
            if ($action === 'save') {
                $id = (int)($_POST['id'] ?? 0);
                $data = [
                    'name'          => trim($_POST['name'] ?? ''),
                    'description'   => trim($_POST['description'] ?? '') ?: null,
                    'head_staff_id' => !empty($_POST['head_staff_id']) ? (int)$_POST['head_staff_id'] : null,
                    'display_order' => (int)($_POST['display_order'] ?? 0),
                ];
                if ($data['name'] === '') {
                    throw new Exception('Department name is required.');
                }
                if ($id) {
                    DepartmentRepository::update($id, $data);
                    $flashMessage = "Department '{$data['name']}' updated.";
                    logActivity('update', 'department', "Updated department: {$data['name']}", $id);
                } else {
                    $newId = DepartmentRepository::create($data);
                    $flashMessage = "Department '{$data['name']}' created.";
                    logActivity('create', 'department', "Created department: {$data['name']}", (int)$newId);
                }
            } elseif ($action === 'archive') {
                DepartmentRepository::archive((int)$_POST['id']);
                $flashMessage = 'Department archived. Staff members keep their record; the department is hidden from new assignments.';
            } elseif ($action === 'restore') {
                DepartmentRepository::restore((int)$_POST['id']);
                $flashMessage = 'Department restored.';
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $count = DepartmentRepository::staffCount($id);
                DepartmentRepository::delete($id);
                $flashMessage = $count > 0
                    ? "Department deleted. $count staff record(s) are now unassigned (their profiles are unaffected)."
                    : 'Department deleted.';
                logActivity('delete', 'department', 'Deleted department #' . $id, $id);
            }
        } catch (Exception $e) {
            $flashMessage = 'Error: ' . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

$departments = DepartmentRepository::getAll();
$staffForHead = Database::fetchAll("SELECT id, full_name FROM staff WHERE status = 'active' ORDER BY full_name");

require_once INCLUDES_DIR . '/admin_header.php';
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-diagram-3 text-primary me-2"></i>Departments
        </h1>
        <p class="text-muted mb-0 small">Organizational departments referenced by staff records. Renaming here updates every staff member's profile at once.</p>
    </div>
    <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#deptModal" onclick="openDeptModal()">
        <i class="bi bi-plus-lg me-1"></i> New Department
    </button>
</div>

<?php if ($flashMessage): ?>
<div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
    <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="dash-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Head</th>
                    <th>Staff</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($departments)): ?>
                    <?php foreach ($departments as $d): ?>
                    <tr>
                        <td>
                            <strong class="d-block text-dark" style="font-size: 13.5px;"><?php echo e($d['name']); ?></strong>
                            <?php if (!empty($d['description'])): ?>
                                <small class="text-muted d-block text-truncate" style="max-width: 320px;"><?php echo e($d['description']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="small text-muted"><?php echo e($d['head_name'] ?? '—'); ?></span></td>
                        <td>
                            <a href="<?php echo url('admin/staff?department_id=' . (int)$d['id']); ?>" class="badge bg-light text-dark border small text-decoration-none">
                                <?php echo (int)$d['staff_count']; ?> staff
                            </a>
                        </td>
                        <td>
                            <span class="status-pill <?php echo $d['status'] === 'active' ? 'status-active' : 'status-past'; ?>"><?php echo e($d['status']); ?></span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border rounded-pill px-2"
                                    onclick='openDeptModal(<?php echo json_encode($d, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                                    data-bs-toggle="modal" data-bs-target="#deptModal" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <?php if ($d['status'] === 'active'): ?>
                                <form method="post" class="d-inline">
                                    <?php echo csrfField(); ?>
                                    <input type="hidden" name="action" value="archive">
                                    <input type="hidden" name="id" value="<?php echo (int)$d['id']; ?>">
                                    <button class="btn btn-sm btn-light border rounded-pill px-2" title="Archive"><i class="bi bi-archive"></i></button>
                                </form>
                            <?php else: ?>
                                <form method="post" class="d-inline">
                                    <?php echo csrfField(); ?>
                                    <input type="hidden" name="action" value="restore">
                                    <input type="hidden" name="id" value="<?php echo (int)$d['id']; ?>">
                                    <button class="btn btn-sm btn-light border rounded-pill px-2" title="Restore"><i class="bi bi-arrow-counterclockwise"></i></button>
                                </form>
                            <?php endif; ?>
                            <form method="post" class="d-inline" onsubmit="return confirm('Permanently delete &quot;<?php echo addslashes($d['name']); ?>&quot;?<?php echo $d['staff_count'] > 0 ? ' ' . (int)$d['staff_count'] . ' staff record(s) will become unassigned (their profiles are kept).' : ''; ?>');">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int)$d['id']; ?>">
                                <button class="btn btn-sm btn-light border rounded-pill px-2 text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">No departments yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="deptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post">
                <?php echo csrfField(); ?>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="deptId" value="">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="deptModalTitle">New Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Name *</label>
                        <input type="text" name="name" id="deptName" class="form-control" required maxlength="150">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Description</label>
                        <textarea name="description" id="deptDescription" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Department Head</label>
                            <select name="head_staff_id" id="deptHead" class="form-select">
                                <option value="">— None —</option>
                                <?php foreach ($staffForHead as $s): ?>
                                    <option value="<?php echo (int)$s['id']; ?>"><?php echo e($s['full_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Display Order</label>
                            <input type="number" name="display_order" id="deptOrder" class="form-control" value="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openDeptModal(d) {
    document.getElementById('deptModalTitle').textContent = d ? 'Edit Department' : 'New Department';
    document.getElementById('deptId').value = d ? d.id : '';
    document.getElementById('deptName').value = d ? d.name : '';
    document.getElementById('deptDescription').value = d ? (d.description || '') : '';
    document.getElementById('deptHead').value = d ? (d.head_staff_id || '') : '';
    document.getElementById('deptOrder').value = d ? d.display_order : 0;
}
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
