<?php
/**
 * Admin - User Accounts Management
 * Real database integration with profiles, roles, add user modal, status switching
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireAdmin();

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = 'User Accounts Management | VJN Admin';
$breadcrumbTitle = 'Users & Roles';
$activeNav = 'users';

$flashMessage = '';
$flashType = 'success';

// Handle Create User POST
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_user') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = in_array($_POST['role'] ?? '', ['admin', 'editor', 'viewer']) ? $_POST['role'] : 'viewer';
    $password = $_POST['password'] ?? 'vjn2026';

    if (!empty($name) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $existing = Database::fetchOne("SELECT id FROM profiles WHERE email = ?", [$email]);
            if ($existing) {
                $flashMessage = "A user with email '$email' already exists.";
                $flashType = 'warning';
            } else {
                $id = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                    mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                    mt_rand(0, 0xffff),
                    mt_rand(0, 0x0fff) | 0x4000,
                    mt_rand(0, 0x3fff) | 0x8000,
                    mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
                );
                $hash = password_hash($password, PASSWORD_BCRYPT);
                Database::insert('profiles', [
                    'id' => $id,
                    'name' => $name,
                    'email' => $email,
                    'password_hash' => $hash,
                    'role' => $role,
                    'is_active' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
                $flashMessage = "User '$name' ($email) created successfully.";
            }
        } catch (Exception $e) {
            $flashMessage = "Error creating user: " . $e->getMessage();
            $flashType = 'danger';
        }
    } else {
        $flashMessage = "Please provide a valid name and email address.";
        $flashType = 'warning';
    }
}

// Handle Change Role
if (isset($_GET['set_role']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $role = $_GET['set_role'];
    if (in_array($role, ['admin', 'editor', 'viewer'])) {
        try {
            Database::update('profiles', ['role' => $role, 'updated_at' => date('Y-m-d H:i:s')], 'id = ?', [$id]);
            $flashMessage = "User role updated to " . strtoupper($role);
        } catch (Exception $e) {
            $flashMessage = "Error updating role: " . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

// Handle Toggle Active Status
if (isset($_GET['toggle_active']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $active = (int)$_GET['toggle_active'];
    try {
        Database::update('profiles', ['is_active' => $active, 'updated_at' => date('Y-m-d H:i:s')], 'id = ?', [$id]);
        $flashMessage = "User status updated.";
    } catch (Exception $e) {
        $flashMessage = "Error toggling status: " . $e->getMessage();
        $flashType = 'danger';
    }
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    try {
        Database::delete('profiles', 'id = ?', [$deleteId]);
        $flashMessage = "User account deleted.";
    } catch (Exception $e) {
        $flashMessage = "Error deleting user: " . $e->getMessage();
        $flashType = 'danger';
    }
}

// Fetch all profiles
$users = Database::fetchAll("SELECT * FROM profiles ORDER BY created_at DESC");

// Stats
$totalUsersCount = count($users);
$adminCount = 0;
$editorCount = 0;
foreach ($users as $u) {
    if (($u['role'] ?? '') === 'admin') $adminCount++;
    if (($u['role'] ?? '') === 'editor') $editorCount++;
}

require_once INCLUDES_DIR . '/admin_header.php';
?>

<!-- Header Title Area -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-people-fill text-primary me-2"></i>User Accounts & Access Control
        </h1>
        <p class="text-muted mb-0 small">Manage staff logins, assign permissions (Admin, Editor, Viewer), and oversee security access.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);" data-bs-toggle="modal" data-bs-target="#createUserModal">
            <i class="bi bi-person-plus-fill me-1"></i> Add New User
        </button>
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
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--danger-color);">
            <div class="stat-header">
                <span class="stat-label">Administrators</span>
                <div class="stat-icon" style="background: #fee2e2; color: var(--danger-color);"><i class="bi bi-shield-lock-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $adminCount; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-key-fill"></i> Full console access</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--accent);">
            <div class="stat-header">
                <span class="stat-label">Content Editors</span>
                <div class="stat-icon" style="background: #ede9fe; color: var(--accent);"><i class="bi bi-pencil-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $editorCount; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-file-earmark-text"></i> News & events management</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--info-color);">
            <div class="stat-header">
                <span class="stat-label">Total Accounts</span>
                <div class="stat-icon" style="background: #dbeafe; color: var(--info-color);"><i class="bi bi-people-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $totalUsersCount; ?></div>
            <div class="stat-delta delta-up"><i class="bi bi-check-circle"></i> Registered staff logins</div>
        </div>
    </div>
</div>

<!-- ── Filter & Search Toolbar ── -->
<div class="admin-filter-bar d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="small fw-semibold text-muted">
        <i class="bi bi-list-check me-1"></i> System Profiles Directory
    </div>
    <div style="min-width: 260px;">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="userSearch" class="form-control border-start-0" placeholder="Filter by name, email, role...">
        </div>
    </div>
</div>

<!-- ── Users Table ── -->
<div class="dash-card">
    <div class="table-responsive">
        <table class="admin-table" id="usersTable">
            <thead>
                <tr>
                    <th>User Profile</th>
                    <th>Email Address</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $usr):
                        $roleClass = match($usr['role'] ?? '') {
                            'admin' => 'bg-danger text-white',
                            'editor' => 'bg-primary text-white',
                            default => 'bg-secondary text-white'
                        };
                        $isActive = (bool)($usr['is_active'] ?? true);
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-light text-primary d-inline-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 13px;">
                                    <?php echo strtoupper(substr($usr['name'] ?? 'U', 0, 1)); ?>
                                </div>
                                <div>
                                    <strong class="d-block text-dark" style="font-size: 13.5px;"><?php echo e($usr['name'] ?? 'User'); ?></strong>
                                    <small class="text-muted" style="font-size: 11px;">ID: <?php echo substr($usr['id'] ?? '1', 0, 8); ?>...</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="small fw-semibold text-dark"><i class="bi bi-envelope me-1 text-muted"></i><?php echo e($usr['email']); ?></span>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-2 py-1 <?php echo $roleClass; ?> small fw-semibold">
                                <?php echo strtoupper($usr['role'] ?? 'VIEWER'); ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-pill <?php echo $isActive ? 'status-active' : 'status-inactive'; ?>">
                                <?php echo $isActive ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td>
                            <small class="text-muted"><?php echo date('M d, Y', strtotime($usr['created_at'] ?? 'now')); ?></small>
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                                    <li><h6 class="dropdown-header small">Change Role</h6></li>
                                    <li><a class="dropdown-item py-1 text-danger" href="?set_role=admin&id=<?php echo urlencode($usr['id']); ?>"><i class="bi bi-shield-lock me-2"></i>Set Admin</a></li>
                                    <li><a class="dropdown-item py-1 text-primary" href="?set_role=editor&id=<?php echo urlencode($usr['id']); ?>"><i class="bi bi-pencil me-2"></i>Set Editor</a></li>
                                    <li><a class="dropdown-item py-1 text-secondary" href="?set_role=viewer&id=<?php echo urlencode($usr['id']); ?>"><i class="bi bi-eye me-2"></i>Set Viewer</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item py-1 text-warning" href="?toggle_active=<?php echo $isActive ? 0 : 1; ?>&id=<?php echo urlencode($usr['id']); ?>">
                                            <i class="bi bi-power me-2"></i><?php echo $isActive ? 'Deactivate Account' : 'Activate Account'; ?>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item py-1 text-danger" href="#" onclick="return confirmAction('?delete=<?php echo urlencode($usr['id']); ?>', 'Permanently delete user account for <?php echo addslashes($usr['name'] ?? $usr['email']); ?>?');">
                                            <i class="bi bi-trash me-2"></i>Delete User
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ── Create User Modal ── -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-0 py-3 px-4">
                <h5 class="modal-title fw-bold" style="font-size: 16px;">
                    <i class="bi bi-person-plus-fill me-2 text-primary"></i>Create New User Account
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="create_user">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Jean Baptiste">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address *</label>
                        <input type="email" name="email" class="form-control" required placeholder="name@vjn.org">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Assign Role *</label>
                        <select name="role" class="form-select">
                            <option value="viewer">Viewer (Read Only)</option>
                            <option value="editor" selected>Editor (Can edit news & events)</option>
                            <option value="admin">Administrator (Full access)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Initial Password</label>
                        <input type="text" name="password" class="form-control" value="vjn2026" placeholder="Temporary password">
                        <small class="text-muted" style="font-size: 11px;">Default is <code>vjn2026</code>. User can change later.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold" style="background: var(--accent); border-color: var(--accent);">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        initTableFilter('userSearch', 'usersTable');
    });
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
