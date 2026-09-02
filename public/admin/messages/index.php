<?php
/**
 * Admin - Contact Messages Inbox
 * Every submission from the public /contact form lands here.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$pageTitle = 'Contact Messages | VJN Admin';
$activeNav = 'messages';

$flashMessage = '';
$flashType = 'success';

// Handle status change
if (isset($_GET['set_status']) && isset($_GET['id'])) {
    try {
        ContactRepository::updateStatus((int)$_GET['id'], $_GET['set_status']);
        $flashMessage = "Message marked as " . strtoupper($_GET['set_status']) . ".";
    } catch (Exception $e) {
        $flashMessage = "Error updating status: " . $e->getMessage();
        $flashType = 'danger';
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    try {
        ContactRepository::delete((int)$_GET['delete']);
        $flashMessage = "Message deleted.";
    } catch (Exception $e) {
        $flashMessage = "Error deleting message: " . $e->getMessage();
        $flashType = 'danger';
    }
}

// Opening a message from the inbox marks it read, the way an email client does
if (isset($_GET['open'])) {
    $openId = (int)$_GET['open'];
    $openMsg = ContactRepository::getById($openId);
    if ($openMsg && $openMsg['status'] === 'new') {
        ContactRepository::updateStatus($openId, 'read');
        $openMsg['status'] = 'read';
    }
} else {
    $openMsg = null;
}

$statusFilter = $_GET['status'] ?? null;
$search = trim($_GET['search'] ?? '');
$messages = ContactRepository::getAllForAdmin($statusFilter, $search);
$counts = ContactRepository::countByStatus();

$subjectLabels = [
    'general'     => 'General Inquiry',
    'partnership' => 'Partnership',
    'feedback'    => 'Feedback',
    'volunteer'   => 'Volunteering',
    'other'       => 'Other',
];

require_once INCLUDES_DIR . '/admin_header.php';
?>

<style>
.msg-row-new { position: relative; }
.msg-row-new td:first-child::before {
    content: '';
    position: absolute; left: 0; top: 0; bottom: 0; width: 3px;
    background: var(--accent, #7c3aed);
}
.msg-preview { max-width: 320px; }
</style>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-envelope-fill text-primary me-2"></i>Contact Messages
        </h1>
        <p class="text-muted mb-0 small">Everything submitted through the public Contact Us form.</p>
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
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-top: 3px solid #7c3aed;">
            <div class="stat-header">
                <span class="stat-label">New</span>
                <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;"><i class="bi bi-envelope-exclamation-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $counts['new']; ?></div>
            <div class="stat-delta <?php echo $counts['new'] > 0 ? 'delta-warn' : 'delta-neutral'; ?>">
                <i class="bi bi-info-circle"></i> Needs a first look
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-top: 3px solid var(--warning-color);">
            <div class="stat-header">
                <span class="stat-label">Read</span>
                <div class="stat-icon" style="background: #fef3c7; color: var(--warning-color);"><i class="bi bi-envelope-open-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $counts['read']; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-hourglass-split"></i> Awaiting reply</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-top: 3px solid var(--success-color);">
            <div class="stat-header">
                <span class="stat-label">Replied</span>
                <div class="stat-icon" style="background: #d1fae5; color: var(--success-color);"><i class="bi bi-reply-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $counts['replied']; ?></div>
            <div class="stat-delta delta-up"><i class="bi bi-check-all"></i> Resolved</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="border-top: 3px solid #64748b;">
            <div class="stat-header">
                <span class="stat-label">Total</span>
                <div class="stat-icon" style="background: #f1f5f9; color: #64748b;"><i class="bi bi-inbox-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $counts['all']; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-list"></i> Lifetime submissions</div>
        </div>
    </div>
</div>

<!-- ── Filter & Search Toolbar ── -->
<div class="admin-filter-bar d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="btn-group btn-group-sm rounded-pill p-1 bg-light" role="group">
        <a href="<?php echo url('admin/messages'); ?>" class="btn rounded-pill px-3 <?php echo empty($statusFilter) ? 'btn-primary shadow-sm' : 'btn-light'; ?>">
            All (<?php echo $counts['all']; ?>)
        </a>
        <a href="<?php echo url('admin/messages?status=new'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'new' ? 'shadow-sm' : 'btn-light'; ?>" <?php echo $statusFilter === 'new' ? 'style="background:#7c3aed;color:#fff;"' : ''; ?>>
            New (<?php echo $counts['new']; ?>)
        </a>
        <a href="<?php echo url('admin/messages?status=read'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'read' ? 'btn-warning text-dark fw-bold shadow-sm' : 'btn-light'; ?>">
            Read (<?php echo $counts['read']; ?>)
        </a>
        <a href="<?php echo url('admin/messages?status=replied'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'replied' ? 'btn-success shadow-sm' : 'btn-light'; ?>">
            Replied
        </a>
        <a href="<?php echo url('admin/messages?status=archived'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'archived' ? 'btn-secondary shadow-sm' : 'btn-light'; ?>">
            Archived
        </a>
    </div>

    <form method="get" style="min-width: 260px;">
        <?php if ($statusFilter): ?><input type="hidden" name="status" value="<?php echo attr($statusFilter); ?>"><?php endif; ?>
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" name="search" value="<?php echo attr($search); ?>" class="form-control border-start-0" placeholder="Search name, email, message...">
        </div>
    </form>
</div>

<!-- ── Messages Table ── -->
<div class="dash-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Received</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg):
                        $statusClass = match ($msg['status']) {
                            'replied'  => 'status-approved',
                            'read'     => 'status-pending',
                            'archived' => 'status-past',
                            default    => 'status-upcoming',
                        };
                    ?>
                    <tr class="<?php echo $msg['status'] === 'new' ? 'msg-row-new' : ''; ?>">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-light text-primary d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 34px; height: 34px; font-size: 13px;">
                                    <?php echo strtoupper(substr($msg['name'], 0, 1)); ?>
                                </div>
                                <div class="min-width-0">
                                    <strong class="d-block text-dark text-truncate" style="font-size: 13.5px; max-width: 160px;"><?php echo e($msg['name']); ?></strong>
                                    <a href="mailto:<?php echo attr($msg['email']); ?>" class="text-muted text-decoration-none text-truncate d-block" style="font-size: 11px; max-width: 160px;"><?php echo e($msg['email']); ?></a>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border small"><?php echo e($subjectLabels[$msg['subject']] ?? $msg['subject']); ?></span>
                        </td>
                        <td class="msg-preview">
                            <span class="text-muted text-truncate d-block" style="font-size: 12.5px;" title="<?php echo attr($msg['message']); ?>">
                                <?php echo e(truncate($msg['message'], 70)); ?>
                            </span>
                        </td>
                        <td><span class="status-pill <?php echo $statusClass; ?>"><?php echo e($msg['status']); ?></span></td>
                        <td><small class="text-muted"><?php echo formatDate($msg['created_at'], 'M d, Y'); ?></small></td>
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="?<?php echo http_build_query(array_filter(['status' => $statusFilter, 'search' => $search])); ?>&open=<?php echo (int)$msg['id']; ?>#msgModal"
                                   class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="modal" data-bs-target="#msgModal"
                                   onclick="showMessage(<?php echo (int)$msg['id']; ?>)" title="View message">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="dropdown" aria-label="More actions">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                                        <li><h6 class="dropdown-header small">Change Status</h6></li>
                                        <li><a class="dropdown-item py-1" href="?set_status=new&id=<?php echo (int)$msg['id']; ?>"><i class="bi bi-envelope-exclamation me-2"></i>Mark as New</a></li>
                                        <li><a class="dropdown-item py-1" href="?set_status=read&id=<?php echo (int)$msg['id']; ?>"><i class="bi bi-envelope-open me-2"></i>Mark as Read</a></li>
                                        <li><a class="dropdown-item py-1 text-success" href="?set_status=replied&id=<?php echo (int)$msg['id']; ?>"><i class="bi bi-reply me-2"></i>Mark as Replied</a></li>
                                        <li><a class="dropdown-item py-1 text-secondary" href="?set_status=archived&id=<?php echo (int)$msg['id']; ?>"><i class="bi bi-archive me-2"></i>Archive</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item py-1 text-danger" href="#" onclick="return confirmAction('?delete=<?php echo (int)$msg['id']; ?>', 'Delete message from <?php echo addslashes($msg['name']); ?>? This cannot be undone.');">
                                                <i class="bi bi-trash me-2"></i>Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-envelope display-6 d-block mb-2 text-secondary opacity-50"></i>
                            No messages found for this filter.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Message Detail Modal -->
<div class="modal fade" id="msgModal" tabindex="-1" aria-labelledby="msgModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="msgModalLabel">Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-2" id="msgModalBody">
                <p class="text-muted small">Loading…</p>
            </div>
        </div>
    </div>
</div>

<script>
const VJN_MESSAGES = <?php echo json_encode(array_map(function ($m) use ($subjectLabels) {
    return [
        'id' => (int)$m['id'],
        'name' => $m['name'],
        'email' => $m['email'],
        'phone' => $m['phone'],
        'subject' => $subjectLabels[$m['subject']] ?? $m['subject'],
        'message' => $m['message'],
        'date' => formatDateTime($m['created_at'], 'F j, Y \a\t g:i A'),
    ];
}, $messages), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

function escapeHtml(s) {
    return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function showMessage(id) {
    const m = VJN_MESSAGES.find(x => x.id === id);
    const body = document.getElementById('msgModalBody');
    if (!m) { body.innerHTML = '<p class="text-danger">Message not found.</p>'; return; }

    document.getElementById('msgModalLabel').textContent = m.subject + ' — ' + m.name;

    let phoneRow = '';
    if (m.phone) {
        phoneRow = `<a href="tel:${escapeHtml(m.phone)}" class="btn btn-sm btn-light border rounded-pill px-3"><i class="bi bi-telephone me-1"></i>${escapeHtml(m.phone)}</a>`;
    }

    body.innerHTML = `
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="mailto:${escapeHtml(m.email)}" class="btn btn-sm btn-primary rounded-pill px-3"><i class="bi bi-envelope me-1"></i>${escapeHtml(m.email)}</a>
            ${phoneRow}
        </div>
        <p class="text-muted small mb-3"><i class="bi bi-clock me-1"></i>${escapeHtml(m.date)}</p>
        <div class="p-3 bg-light rounded-3" style="white-space: pre-wrap; font-size: 14px; line-height: 1.6;">${escapeHtml(m.message)}</div>
    `;
}

<?php if ($openMsg): ?>
document.addEventListener('DOMContentLoaded', function () {
    showMessage(<?php echo (int)$openMsg['id']; ?>);
    new bootstrap.Modal(document.getElementById('msgModal')).show();
});
<?php endif; ?>
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
