<?php
/**
 * Admin - Staff Position Management
 * A controlled, department-agnostic list of job titles (see PositionRepository
 * for why positions are not scoped to a single department).
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$pageTitle = 'Positions | VJN Admin';
$activeNav = 'positions';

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
                    'title'         => trim($_POST['title'] ?? ''),
                    'description'   => trim($_POST['description'] ?? '') ?: null,
                    'display_order' => (int)($_POST['display_order'] ?? 0),
                ];
                if ($data['title'] === '') {
                    throw new Exception('Position title is required.');
                }
                if ($id) {
                    PositionRepository::update($id, $data);
                    $flashMessage = "Position '{$data['title']}' updated.";
                    logActivity('update', 'staff_position', "Updated position: {$data['title']}", $id);
                } else {
                    $newId = PositionRepository::create($data);
                    $flashMessage = "Position '{$data['title']}' created.";
                    logActivity('create', 'staff_position', "Created position: {$data['title']}", (int)$newId);
                }
            } elseif ($action === 'archive') {
                PositionRepository::archive((int)$_POST['id']);
                $flashMessage = 'Position archived.';
            } elseif ($action === 'restore') {
                PositionRepository::restore((int)$_POST['id']);
                $flashMessage = 'Position restored.';
            } elseif ($action === 'delete') {
                $id = (int)$_POST['id'];
                $count = PositionRepository::staffCount($id);
                PositionRepository::delete($id);
                $flashMessage = $count > 0
                    ? "Position deleted. $count staff record(s) are now unassigned (their profiles are unaffected)."
                    : 'Position deleted.';
                logActivity('delete', 'staff_position', 'Deleted position #' . $id, $id);
            }
        } catch (Exception $e) {
            $flashMessage = 'Error: ' . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

$positions = PositionRepository::getAll();

require_once INCLUDES_DIR . '/admin_header.php';
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-briefcase text-primary me-2"></i>Positions
        </h1>
        <p class="text-muted mb-0 small">A controlled list of job titles, shared across all departments — keeps spelling consistent (e.g. one "Field Officer", not three variants).</p>
    </div>
    <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#posModal" onclick="openPosModal()">
        <i class="bi bi-plus-lg me-1"></i> New Position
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
                    <th>Position</th>
                    <th>Staff</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($positions)): ?>
                    <?php foreach ($positions as $p): ?>
                    <tr>
                        <td>
                            <strong class="d-block text-dark" style="font-size: 13.5px;"><?php echo e($p['title']); ?></strong>
                            <?php if (!empty($p['description'])): ?>
                                <small class="text-muted d-block text-truncate" style="max-width: 360px;"><?php echo e($p['description']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?php echo url('admin/staff?position_id=' . (int)$p['id']); ?>" class="badge bg-light text-dark border small text-decoration-none">
                                <?php echo (int)$p['staff_count']; ?> staff
                            </a>
                        </td>
                        <td>
                            <span class="status-pill <?php echo $p['status'] === 'active' ? 'status-active' : 'status-past'; ?>"><?php echo e($p['status']); ?></span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border rounded-pill px-2"
                                    onclick='openPosModal(<?php echo json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                                    data-bs-toggle="modal" data-bs-target="#posModal" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <?php if ($p['status'] === 'active'): ?>
                                <form method="post" class="d-inline">
                                    <?php echo csrfField(); ?>
                                    <input type="hidden" name="action" value="archive">
                                    <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                    <button class="btn btn-sm btn-light border rounded-pill px-2" title="Archive"><i class="bi bi-archive"></i></button>
                                </form>
                            <?php else: ?>
                                <form method="post" class="d-inline">
                                    <?php echo csrfField(); ?>
                                    <input type="hidden" name="action" value="restore">
                                    <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                    <button class="btn btn-sm btn-light border rounded-pill px-2" title="Restore"><i class="bi bi-arrow-counterclockwise"></i></button>
                                </form>
                            <?php endif; ?>
                            <form method="post" class="d-inline" onsubmit="return confirm('Permanently delete &quot;<?php echo addslashes($p['title']); ?>&quot;?<?php echo $p['staff_count'] > 0 ? ' ' . (int)$p['staff_count'] . ' staff record(s) will become unassigned (their profiles are kept).' : ''; ?>');">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                <button class="btn btn-sm btn-light border rounded-pill px-2 text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center py-5 text-muted">No positions yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Create/Edit Modal -->
<div class="modal fade" id="posModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post">
                <?php echo csrfField(); ?>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="posId" value="">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="posModalTitle">New Position</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Title *</label>
                        <input type="text" name="title" id="posTitle" class="form-control" required maxlength="150">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Description</label>
                        <textarea name="description" id="posDescription" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Display Order</label>
                        <input type="number" name="display_order" id="posOrder" class="form-control" value="0">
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
function openPosModal(p) {
    document.getElementById('posModalTitle').textContent = p ? 'Edit Position' : 'New Position';
    document.getElementById('posId').value = p ? p.id : '';
    document.getElementById('posTitle').value = p ? p.title : '';
    document.getElementById('posDescription').value = p ? (p.description || '') : '';
    document.getElementById('posOrder').value = p ? p.display_order : 0;
}
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
