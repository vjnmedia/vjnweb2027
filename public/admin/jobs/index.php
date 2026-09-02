<?php
/**
 * Admin - Career & Job Opportunities Management
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = 'Career & Job Opportunities | VJN Admin';
$breadcrumbTitle = 'Careers & Jobs';
$activeNav = 'jobs';

$db = Database::getInstance();
$flashMessage = '';

require_once INCLUDES_DIR . '/admin_header.php';
?>

<!-- Header Title Area -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-briefcase-fill text-primary me-2"></i>Career & Job Openings
        </h1>
        <p class="text-muted mb-0 small">Publish employment opportunities, internships, trainer openings, and youth apprenticeship vacancies.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);" data-bs-toggle="modal" data-bs-target="#createJobModal">
            <i class="bi bi-plus-lg me-1"></i> Post New Vacancy
        </button>
    </div>
</div>

<!-- ── KPI Summary Cards ── -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--success-color);">
            <div class="stat-header">
                <span class="stat-label">Active Openings</span>
                <div class="stat-icon" style="background: #d1fae5; color: var(--success-color);"><i class="bi bi-briefcase-fill"></i></div>
            </div>
            <div class="stat-value">2</div>
            <div class="stat-delta delta-up"><i class="bi bi-check-circle"></i> Open for applications</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--accent);">
            <div class="stat-header">
                <span class="stat-label">Internship Positions</span>
                <div class="stat-icon" style="background: #ede9fe; color: var(--accent);"><i class="bi bi-mortarboard-fill"></i></div>
            </div>
            <div class="stat-value">1</div>
            <div class="stat-delta delta-neutral"><i class="bi bi-person-workspace"></i> Youth vocational internships</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--info-color);">
            <div class="stat-header">
                <span class="stat-label">Total Applications</span>
                <div class="stat-icon" style="background: #dbeafe; color: var(--info-color);"><i class="bi bi-inbox-fill"></i></div>
            </div>
            <div class="stat-value">14</div>
            <div class="stat-delta delta-up"><i class="bi bi-arrow-up-short"></i> Received this cycle</div>
        </div>
    </div>
</div>

<!-- ── Job Listings Table ── -->
<div class="dash-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Position Title</th>
                    <th>Department</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Deadline</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong class="d-block text-dark" style="font-size: 13.5px;">Vocational Welding Instructor</strong>
                        <small class="text-muted">Ref: VJN-VTC-2026-01</small>
                    </td>
                    <td><span class="badge bg-light text-dark border">Vocational Training</span></td>
                    <td><span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill">Full-Time</span></td>
                    <td>Rubavu, Rwanda</td>
                    <td><span class="status-pill status-active">Active</span></td>
                    <td><small class="text-muted">Mar 31, 2026</small></td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                                <li><a class="dropdown-item py-1" href="#"><i class="bi bi-eye me-2"></i>View Applicants (8)</a></li>
                                <li><a class="dropdown-item py-1 text-warning" href="#"><i class="bi bi-pause-circle me-2"></i>Close Applications</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <strong class="d-block text-dark" style="font-size: 13.5px;">Youth Counselor & Peer Educator</strong>
                        <small class="text-muted">Ref: VJN-HLT-2026-02</small>
                    </td>
                    <td><span class="badge bg-light text-dark border">Youth Health & Wellness</span></td>
                    <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Part-Time</span></td>
                    <td>Rubavu, Rwanda</td>
                    <td><span class="status-pill status-active">Active</span></td>
                    <td><small class="text-muted">Apr 15, 2026</small></td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                                <li><a class="dropdown-item py-1" href="#"><i class="bi bi-eye me-2"></i>View Applicants (6)</a></li>
                                <li><a class="dropdown-item py-1 text-warning" href="#"><i class="bi bi-pause-circle me-2"></i>Close Applications</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- ── Post Vacancy Modal ── -->
<div class="modal fade" id="createJobModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-0 py-3 px-4">
                <h5 class="modal-title fw-bold" style="font-size: 16px;">
                    <i class="bi bi-plus-circle me-2 text-primary"></i>Post Job Opening
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Job Title *</label>
                            <input type="text" class="form-control" required placeholder="e.g. IT & Digital Skills Trainer">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Employment Type</label>
                            <select class="form-select">
                                <option value="full_time">Full-Time</option>
                                <option value="part_time">Part-Time</option>
                                <option value="internship">Internship</option>
                                <option value="contract">Contract</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Department</label>
                            <input type="text" class="form-control" placeholder="e.g. Vocational Training Center">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Application Deadline</label>
                            <input type="date" class="form-control" value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Job Description & Requirements</label>
                            <textarea class="form-control" rows="4" placeholder="Responsibilities, required qualifications, application process..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" style="background: var(--accent); border-color: var(--accent);" data-bs-dismiss="modal">Save Opening</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
