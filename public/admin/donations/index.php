<?php
/**
 * Admin - Donations Management
 * Complete transaction tracker, live status updates, search and filter
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = 'Donations Management | VJN Admin';
$breadcrumbTitle = 'Donations';
$activeNav = 'donations';

// Handle status update POST
$flashMessage = '';
$flashType = 'success';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $donationId = trim($_POST['donation_id'] ?? '');
    $newStatus = trim($_POST['status'] ?? '');
    if (!verifyCsrfToken()) {
        // A status change can email the donor a receipt, so it must be a deliberate click.
        $flashMessage = "Your session expired. Please reload the page and try again.";
        $flashType = 'danger';
    } elseif (!empty($donationId) && in_array($newStatus, ['pending', 'completed', 'failed', 'refunded'])) {
        try {
            $before = DonationRepository::getById($donationId);
            DonationRepository::update($donationId, ['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')]);
            $flashMessage = "Donation status successfully updated to " . strtoupper($newStatus);

            // First time a donation is confirmed: email the donor their receipt.
            if ($newStatus === 'completed' && $before && ($before['status'] ?? '') !== 'completed'
                && filter_var($before['donor_email'] ?? '', FILTER_VALIDATE_EMAIL)) {
                $receipt = sendDonationReceipt(array_merge($before, ['status' => 'completed', 'updated_at' => date('Y-m-d H:i:s')]));
                if (!empty($receipt['success'])) {
                    $flashMessage .= ". A receipt was emailed to " . $before['donor_email'] . ".";
                } else {
                    $flashMessage .= ". The receipt email could not be sent (" . ($receipt['message'] ?? 'unknown error') . ").";
                    $flashType = 'warning';
                }
            }
        } catch (Exception $e) {
            $flashMessage = "Error updating donation: " . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

// Handle Export CSV
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="vjn_donations_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Transaction ID', 'Donor Name', 'Email', 'Phone', 'Amount', 'Currency', 'Payment Method', 'Status', 'Date']);
    $allDonations = DonationRepository::getAll(1000, 0, null);
    foreach ($allDonations as $row) {
        fputcsv($out, [
            $row['id'],
            $row['transaction_id'],
            $row['donor_name'],
            $row['donor_email'],
            $row['donor_phone'],
            $row['amount'],
            $row['currency'],
            $row['payment_method'],
            $row['status'],
            $row['created_at']
        ]);
    }
    fclose($out);
    exit;
}

$statusFilter = $_GET['status'] ?? null;
$donations = DonationRepository::getAll(150, 0, $statusFilter);
$stats = DonationRepository::getStats();

require_once INCLUDES_DIR . '/admin_header.php';
?>

<!-- Header Title Area -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-heart-fill text-danger me-2"></i>Donations Management
        </h1>
        <p class="text-muted mb-0 small">Track, verify and manage incoming donor contributions across mobile money and online channels.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="?export=csv" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
            <i class="bi bi-download me-1"></i> Export CSV
        </a>
        <a href="<?php echo url('donate'); ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" style="background: var(--accent); border-color: var(--accent);">
            <i class="bi bi-box-arrow-up-right me-1"></i> Public Form
        </a>
    </div>
</div>

<?php if (!empty($flashMessage)): ?>
<div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i> <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- ── KPI Summary Cards ── -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="border-top: 3px solid var(--success-color);">
            <div class="stat-header">
                <span class="stat-label">Total Verified</span>
                <div class="stat-icon" style="background: #d1fae5; color: var(--success-color);"><i class="bi bi-cash-stack"></i></div>
            </div>
            <div class="stat-value">$<?php echo number_format($stats['total_raised'], 2); ?></div>
            <div class="stat-delta delta-up"><i class="bi bi-check-all"></i> <?php echo number_format($stats['total_donations']); ?> completed</div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="border-top: 3px solid var(--warning-color);">
            <div class="stat-header">
                <span class="stat-label">Pending Verification</span>
                <div class="stat-icon" style="background: #fef3c7; color: var(--warning-color);"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <div class="stat-value"><?php echo number_format($stats['pending_count']); ?></div>
            <div class="stat-delta <?php echo $stats['pending_count'] > 0 ? 'delta-warn' : 'delta-neutral'; ?>">
                <i class="bi bi-exclamation-triangle"></i> Requires action
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="border-top: 3px solid var(--accent);">
            <div class="stat-header">
                <span class="stat-label">Total Volume</span>
                <div class="stat-icon" style="background: #ede9fe; color: var(--accent);"><i class="bi bi-activity"></i></div>
            </div>
            <div class="stat-value"><?php echo count($donations); ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-list"></i> Filtered records</div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="border-top: 3px solid var(--info-color);">
            <div class="stat-header">
                <span class="stat-label">Currency Breakdown</span>
                <div class="stat-icon" style="background: #dbeafe; color: var(--info-color);"><i class="bi bi-pie-chart"></i></div>
            </div>
            <div class="stat-value" style="font-size: 20px; line-height: 1.3;">USD, RWF, EUR</div>
            <div class="stat-delta delta-neutral"><i class="bi bi-globe"></i> Multi-currency gateway</div>
        </div>
    </div>
</div>

<!-- ── Filter & Search Toolbar ── -->
<div class="admin-filter-bar d-flex flex-wrap align-items-center justify-content-between gap-3">
    <!-- Status Tabs -->
    <div class="btn-group btn-group-sm rounded-pill p-1 bg-light" role="group">
        <a href="<?php echo url('admin/donations'); ?>" class="btn rounded-pill px-3 <?php echo empty($statusFilter) ? 'btn-primary shadow-sm' : 'btn-light'; ?>">
            All (<?php echo $stats['total_donations'] + $stats['pending_count']; ?>)
        </a>
        <a href="<?php echo url('admin/donations?status=pending'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'pending' ? 'btn-warning text-dark fw-bold shadow-sm' : 'btn-light'; ?>">
            Pending (<?php echo $stats['pending_count']; ?>)
        </a>
        <a href="<?php echo url('admin/donations?status=completed'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'completed' ? 'btn-success shadow-sm' : 'btn-light'; ?>">
            Completed (<?php echo $stats['total_donations']; ?>)
        </a>
        <a href="<?php echo url('admin/donations?status=failed'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'failed' ? 'btn-danger shadow-sm' : 'btn-light'; ?>">
            Failed
        </a>
    </div>

    <!-- Live Search -->
    <div style="min-width: 260px;">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="donationSearch" class="form-control border-start-0" placeholder="Filter by donor, ID, phone...">
        </div>
    </div>
</div>

<!-- ── Donations Table ── -->
<div class="dash-card">
    <div class="table-responsive">
        <table class="admin-table" id="donationsTable">
            <thead>
                <tr>
                    <th>Ref / TX ID</th>
                    <th>Donor Details</th>
                    <th>Payment Method</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($donations)): ?>
                    <?php foreach ($donations as $don):
                        $symbol = ($don['currency'] === 'RWF') ? 'Frw ' : (($don['currency'] === 'EUR') ? '€' : '$');
                        $statusClass = match($don['status']) {
                            'completed' => 'status-completed',
                            'failed' => 'status-failed',
                            'refunded' => 'status-failed',
                            default => 'status-pending'
                        };
                        $methodIcon = match($don['payment_method']) {
                            'mtn_momo' => 'bi-phone text-warning',
                            'airtel_money' => 'bi-broadcast text-danger',
                            'paypal' => 'bi-paypal text-primary',
                            default => 'bi-bank text-secondary'
                        };
                    ?>
                    <tr>
                        <td>
                            <code class="fw-bold small text-dark"><?php echo e($don['transaction_id'] ?? ('#'.$don['id'])); ?></code>
                            <?php if (!empty($don['designation'])): ?>
                                <span class="d-block text-muted" style="font-size: 11px;"><?php echo e($don['designation']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-light text-primary d-inline-flex align-items-center justify-content-center fw-bold" style="width: 34px; height: 34px; font-size: 12px;">
                                    <?php echo strtoupper(substr($don['donor_name'] ?: 'D', 0, 1)); ?>
                                </div>
                                <div>
                                    <strong class="d-block text-dark" style="font-size: 13px;"><?php echo e($don['donor_name'] ?: 'Anonymous'); ?></strong>
                                    <small class="text-muted d-block" style="font-size: 11px;"><?php echo e($don['donor_email'] ?: 'No email'); ?></small>
                                    <?php if (!empty($don['donor_phone'])): ?>
                                        <small class="text-secondary" style="font-size: 11px;"><i class="bi bi-telephone me-1"></i><?php echo e($don['donor_phone']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="small text-muted"><i class="bi <?php echo $methodIcon; ?> me-1"></i><?php echo e(strtoupper(str_replace('_', ' ', $don['payment_method'] ?? 'manual'))); ?></span>
                        </td>
                        <td>
                            <strong style="font-size: 14px; color: #0f172a;">
                                <?php echo $symbol . number_format($don['amount'], ($don['currency'] === 'RWF' ? 0 : 2)); ?>
                            </strong>
                            <small class="text-muted d-block" style="font-size: 10.5px;"><?php echo strtoupper($don['currency']); ?></small>
                        </td>
                        <td>
                            <span class="status-pill <?php echo $statusClass; ?>"><?php echo e($don['status']); ?></span>
                        </td>
                        <td>
                            <div style="font-size: 12.5px;"><?php echo date('M d, Y', strtotime($don['created_at'])); ?></div>
                            <small class="text-muted" style="font-size: 11px;"><?php echo date('H:i', strtotime($don['created_at'])); ?></small>
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                                    <li><h6 class="dropdown-header small">Change Status</h6></li>
                                    <li>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                            <input type="hidden" name="donation_id" value="<?php echo e($don['id']); ?>">
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="dropdown-item py-1 text-success"><i class="bi bi-check-circle me-2"></i>Mark as Completed</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                            <input type="hidden" name="donation_id" value="<?php echo e($don['id']); ?>">
                                            <input type="hidden" name="status" value="pending">
                                            <button type="submit" class="dropdown-item py-1 text-warning"><i class="bi bi-hourglass me-2"></i>Mark as Pending</button>
                                        </form>
                                    </li>
                                    <li>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                            <input type="hidden" name="donation_id" value="<?php echo e($don['id']); ?>">
                                            <input type="hidden" name="status" value="failed">
                                            <button type="submit" class="dropdown-item py-1 text-danger"><i class="bi bi-x-circle me-2"></i>Mark as Failed</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-6 d-block mb-2 text-secondary opacity-50"></i>
                            No donation transactions found matching the filter.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        initTableFilter('donationSearch', 'donationsTable');
    });
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
