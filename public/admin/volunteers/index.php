<?php
/**
 * Admin - Volunteer Applications Management
 * Applicant review, status approvals, details modal, and direct candidate contact
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = 'Volunteer Applications | VJN Admin';
$breadcrumbTitle = 'Volunteers';
$activeNav = 'volunteers';

$flashMessage = '';
$flashType = 'success';

// Handle status change
if (isset($_GET['set_status']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = $_GET['set_status'];
    if (in_array($status, VolunteerRepository::STATUSES, true)) {
        try {
            VolunteerRepository::updateStatus($id, $status);
            $flashMessage = "Application status changed to " . strtoupper($status);
        } catch (Exception $e) {
            $flashMessage = "Error updating status: " . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    try {
        VolunteerRepository::delete($deleteId);
        $flashMessage = "Volunteer application deleted.";
    } catch (Exception $e) {
        $flashMessage = "Error deleting application: " . $e->getMessage();
        $flashType = 'danger';
    }
}

// Handle Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="vjn_volunteers_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    // Add UTF-8 BOM for Excel compatibility
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($out, ['ID', 'Candidate Name', 'Email', 'Phone', 'Interests', 'Availability', 'Status', 'Applied Date', 'Full Motivation & Details']);
    
    $allVolunteers = VolunteerRepository::getAll();
    foreach ($allVolunteers as $row) {
        $interestsList = !empty($row['interests_array']) ? implode(', ', $row['interests_array']) : (string)$row['interests'];
        fputcsv($out, [
            $row['id'],
            $row['name'],
            $row['email'],
            $row['phone'],
            $interestsList,
            $row['availability'],
            strtoupper($row['status']),
            $row['created_at'],
            $row['bio']
        ]);
    }
    fclose($out);
    exit;
}

// Status Filter & Search
$statusFilter = $_GET['status'] ?? null;
$searchTerm = trim($_GET['q'] ?? '');

$volunteers = VolunteerRepository::getAll($statusFilter, $searchTerm);
$stats = VolunteerRepository::countByStatus();

$totalCount = $stats['total'];
$pendingCount = $stats['pending'];
$approvedCount = $stats['approved'];
$rejectedCount = $stats['rejected'];

require_once INCLUDES_DIR . '/admin_header.php';
?>

<!-- Header Title Area -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-hand-thumbs-up-fill text-danger me-2"></i>Volunteer Applications
        </h1>
        <p class="text-muted mb-0 small">Review, approve, and mobilize volunteer candidates for community education, sports, and health programs.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="?export=csv" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
            <i class="bi bi-download me-1"></i> Export CSV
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
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--warning-color);">
            <div class="stat-header">
                <span class="stat-label">Pending Review</span>
                <div class="stat-icon" style="background: #fef3c7; color: var(--warning-color);"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <div class="stat-value"><?php echo $pendingCount; ?></div>
            <div class="stat-delta <?php echo $pendingCount > 0 ? 'delta-warn' : 'delta-neutral'; ?>">
                <i class="bi bi-info-circle"></i> Requires evaluation
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--success-color);">
            <div class="stat-header">
                <span class="stat-label">Approved Volunteers</span>
                <div class="stat-icon" style="background: #d1fae5; color: var(--success-color);"><i class="bi bi-person-check-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $approvedCount; ?></div>
            <div class="stat-delta delta-up"><i class="bi bi-check-all"></i> Ready for deployment</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--accent);">
            <div class="stat-header">
                <span class="stat-label">Total Submissions</span>
                <div class="stat-icon" style="background: #ede9fe; color: var(--accent);"><i class="bi bi-people-fill"></i></div>
            </div>
            <div class="stat-value"><?php echo $totalCount; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-list"></i> Lifetime applicants</div>
        </div>
    </div>
</div>

<!-- ── Filter & Search Toolbar ── -->
<div class="admin-filter-bar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
    <!-- Status Tabs -->
    <div class="btn-group btn-group-sm rounded-pill p-1 bg-light" role="group">
        <a href="<?php echo url('admin/volunteers'); ?>" class="btn rounded-pill px-3 <?php echo empty($statusFilter) ? 'btn-primary shadow-sm' : 'btn-light'; ?>">
            All (<?php echo $totalCount; ?>)
        </a>
        <a href="<?php echo url('admin/volunteers?status=pending'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'pending' ? 'btn-warning text-dark fw-bold shadow-sm' : 'btn-light'; ?>">
            Pending (<?php echo $pendingCount; ?>)
        </a>
        <a href="<?php echo url('admin/volunteers?status=approved'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'approved' ? 'btn-success shadow-sm' : 'btn-light'; ?>">
            Approved (<?php echo $approvedCount; ?>)
        </a>
        <a href="<?php echo url('admin/volunteers?status=rejected'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'rejected' ? 'btn-danger shadow-sm' : 'btn-light'; ?>">
            Rejected (<?php echo $rejectedCount; ?>)
        </a>
    </div>

    <!-- Live Search -->
    <div style="min-width: 280px;">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="volunteerSearch" class="form-control border-start-0" placeholder="Filter by name, email, interests, bio...">
        </div>
    </div>
</div>

<!-- ── Volunteers Table ── -->
<div class="dash-card">
    <div class="table-responsive">
        <table class="admin-table" id="volunteersTable">
            <thead>
                <tr>
                    <th>Candidate</th>
                    <th>Contact Info</th>
                    <th>Interests & Availability</th>
                    <th>Status</th>
                    <th>Applied Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($volunteers)): ?>
                    <?php foreach ($volunteers as $vol):
                        $statusClass = match($vol['status']) {
                            'approved' => 'status-approved',
                            'rejected' => 'status-rejected',
                            default => 'status-pending'
                        };

                        $cleanPhone = preg_replace('/[^0-9]/', '', (string)$vol['phone']);
                        $waUrl = !empty($cleanPhone) ? "https://wa.me/{$cleanPhone}" : null;

                        // Modal payload data
                        $detailsJson = json_encode([
                            'id'           => $vol['id'],
                            'name'         => $vol['name'],
                            'email'        => $vol['email'],
                            'phone'        => $vol['phone'] ?: 'None',
                            'waUrl'        => $waUrl,
                            'interests'    => !empty($vol['interests_array']) ? $vol['interests_array'] : [$vol['interests'] ?: 'General'],
                            'availability' => $vol['availability'] ?: 'Flexible',
                            'bio'          => $vol['bio'] ?: 'No message provided.',
                            'status'       => $vol['status'],
                            'created_at'   => date('F d, Y - H:i', strtotime($vol['created_at'])),
                        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-light text-primary d-inline-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; font-size: 14px;">
                                    <?php echo strtoupper(substr($vol['name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <a href="javascript:void(0)" 
                                       onclick='openVolunteerModal(<?php echo $detailsJson; ?>)'
                                       class="text-decoration-none fw-bold text-dark d-block hover-primary" 
                                       style="font-size: 14px;">
                                        <?php echo e($vol['name']); ?>
                                    </a>
                                    <small class="text-muted d-block text-truncate" style="max-width: 220px; font-size: 11px;">
                                        <?php echo e($vol['bio'] ? substr(strip_tags($vol['bio']), 0, 48) . '...' : 'No details provided'); ?>
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 12.5px;">
                                <a href="mailto:<?php echo e($vol['email']); ?>" class="text-decoration-none text-dark">
                                    <i class="bi bi-envelope me-1 text-muted"></i><?php echo e($vol['email']); ?>
                                </a>
                            </div>
                            <?php if (!empty($vol['phone'])): ?>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <small class="text-muted"><i class="bi bi-telephone me-1"></i><?php echo e($vol['phone']); ?></small>
                                    <?php if ($waUrl): ?>
                                    <a href="<?php echo $waUrl; ?>" target="_blank" rel="noopener" class="badge bg-success-subtle text-success border border-success-subtle text-decoration-none" title="Chat on WhatsApp" style="font-size: 10px;">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1 mb-1">
                                <?php 
                                $interestsArr = !empty($vol['interests_array']) ? $vol['interests_array'] : (array)($vol['interests'] ?: 'General');
                                foreach (array_slice($interestsArr, 0, 2) as $int): 
                                ?>
                                <span class="badge bg-light text-dark border small" style="font-size: 11px; font-weight: 500;">
                                    <?php echo e(ucfirst($int)); ?>
                                </span>
                                <?php endforeach; ?>
                                <?php if (count($interestsArr) > 2): ?>
                                <span class="badge bg-light text-muted border small" style="font-size: 10px;">
                                    +<?php echo count($interestsArr) - 2; ?> more
                                </span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($vol['availability'])): ?>
                                <small class="text-muted d-block" style="font-size: 11px;"><i class="bi bi-calendar3 me-1"></i><?php echo e($vol['availability']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status-pill <?php echo $statusClass; ?>"><?php echo strtoupper(e($vol['status'])); ?></span>
                        </td>
                        <td>
                            <small class="text-muted"><?php echo date('M d, Y', strtotime($vol['created_at'])); ?></small>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" 
                                        class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1"
                                        onclick='openVolunteerModal(<?php echo $detailsJson; ?>)'
                                        title="View Full Profile">
                                    <i class="bi bi-eye"></i>
                                </button>
                                
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border rounded-pill px-2 py-1" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                                        <li><h6 class="dropdown-header small">Change Status</h6></li>
                                        <li>
                                            <a class="dropdown-item py-1 text-success" href="?set_status=approved&id=<?php echo urlencode($vol['id']); ?>">
                                                <i class="bi bi-check-circle me-2"></i>Approve Candidate
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-1 text-warning" href="?set_status=pending&id=<?php echo urlencode($vol['id']); ?>">
                                                <i class="bi bi-hourglass me-2"></i>Mark as Pending
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-1 text-danger" href="?set_status=rejected&id=<?php echo urlencode($vol['id']); ?>">
                                                <i class="bi bi-x-circle me-2"></i>Reject Application
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item py-1 text-danger" href="#" onclick="return confirmAction('?delete=<?php echo urlencode($vol['id']); ?>', 'Delete volunteer application from <?php echo addslashes($vol['name']); ?>?');">
                                                <i class="bi bi-trash me-2"></i>Delete Record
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
                            <i class="bi bi-hand-thumbs-up display-6 d-block mb-2 text-secondary opacity-50"></i>
                            No volunteer applications found for this filter.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ── Candidate Details Modal ── -->
<div class="modal fade" id="volunteerDetailModal" tabindex="-1" aria-labelledby="volunteerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge fs-4"></i>
                    <h5 class="modal-title fw-bold" id="volunteerModalLabel">Candidate Profile</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 11px;">Candidate Name</small>
                            <span class="fs-5 fw-bold text-dark d-block" id="modalCandidateName">-</span>
                            <small class="text-muted" id="modalAppliedDate">-</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3">
                            <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 11px;">Status</small>
                            <div class="d-flex align-items-center justify-content-between mt-1">
                                <span class="badge" id="modalStatusBadge" style="font-size: 13px;">-</span>
                                <div class="btn-group btn-group-sm">
                                    <a href="#" id="modalApproveBtn" class="btn btn-sm btn-outline-success">Approve</a>
                                    <a href="#" id="modalRejectBtn" class="btn btn-sm btn-outline-danger">Reject</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <!-- Contact shortcuts -->
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-envelope-at me-2 text-primary"></i>Contact Channels</h6>
                            <div class="mb-2">
                                <small class="text-muted d-block" style="font-size: 11px;">Email Address</small>
                                <a href="#" id="modalEmailLink" class="text-primary text-decoration-none fw-semibold"></a>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 11px;">Phone / WhatsApp</small>
                                <div class="d-flex align-items-center gap-2">
                                    <span id="modalPhoneText" class="fw-semibold"></span>
                                    <a href="#" id="modalWaLink" target="_blank" rel="noopener" class="btn btn-sm btn-success rounded-pill px-2 py-0" style="font-size: 11px;">
                                        <i class="bi bi-whatsapp me-1"></i> WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Logistics -->
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 h-100">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-calendar-check me-2 text-primary"></i>Interests & Availability</h6>
                            <div class="mb-2">
                                <small class="text-muted d-block" style="font-size: 11px;">Selected Pathways</small>
                                <div id="modalInterestsPills" class="d-flex flex-wrap gap-1 mt-1"></div>
                            </div>
                            <div>
                                <small class="text-muted d-block" style="font-size: 11px;">Availability Schedule</small>
                                <span id="modalAvailability" class="fw-semibold text-dark"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bio & Experience -->
                <div class="border rounded-3 p-3">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-chat-left-quote me-2 text-primary"></i>Motivation, Background & Information</h6>
                    <div id="modalBioContent" class="p-3 bg-light rounded-3 small text-dark" style="white-space: pre-wrap; line-height: 1.6; max-height: 250px; overflow-y: auto;">
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 px-4 justify-content-between">
                <span class="text-muted small">Application ID: <code id="modalAppId"></code></span>
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        initTableFilter('volunteerSearch', 'volunteersTable');
    });

    function openVolunteerModal(data) {
        document.getElementById('modalCandidateName').textContent = data.name;
        document.getElementById('modalAppliedDate').textContent = 'Applied: ' + data.created_at;
        document.getElementById('modalAppId').textContent = data.id;

        // Email
        const emailLink = document.getElementById('modalEmailLink');
        emailLink.textContent = data.email;
        emailLink.href = 'mailto:' + data.email;

        // Phone & WhatsApp
        const phoneText = document.getElementById('modalPhoneText');
        const waLink = document.getElementById('modalWaLink');
        phoneText.textContent = data.phone;
        if (data.waUrl) {
            waLink.href = data.waUrl;
            waLink.style.display = 'inline-flex';
        } else {
            waLink.style.display = 'none';
        }

        // Availability
        document.getElementById('modalAvailability').textContent = data.availability;

        // Interests Pills
        const pillsContainer = document.getElementById('modalInterestsPills');
        pillsContainer.innerHTML = '';
        if (Array.isArray(data.interests)) {
            data.interests.forEach(int => {
                const pill = document.createElement('span');
                pill.className = 'badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1';
                pill.textContent = int.charAt(0).toUpperCase() + int.slice(1);
                pillsContainer.appendChild(pill);
            });
        }

        // Bio
        document.getElementById('modalBioContent').textContent = data.bio;

        // Status Badge
        const statusBadge = document.getElementById('modalStatusBadge');
        statusBadge.textContent = data.status.toUpperCase();
        if (data.status === 'approved') {
            statusBadge.className = 'badge bg-success';
        } else if (data.status === 'rejected') {
            statusBadge.className = 'badge bg-danger';
        } else {
            statusBadge.className = 'badge bg-warning text-dark';
        }

        // Action Buttons
        document.getElementById('modalApproveBtn').href = '?set_status=approved&id=' + encodeURIComponent(data.id);
        document.getElementById('modalRejectBtn').href = '?set_status=rejected&id=' + encodeURIComponent(data.id);

        // Show Modal
        const modal = new bootstrap.Modal(document.getElementById('volunteerDetailModal'));
        modal.show();
    }
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
