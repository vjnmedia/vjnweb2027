<?php
/**
 * Admin - Events Management
 * Full events CRUD, status toggling, date tracking, and new event creation modal
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = 'Events Management | VJN Admin';
$breadcrumbTitle = 'Events';
$activeNav = 'events';

$flashMessage = '';
$flashType = 'success';

// Handle Add Event POST
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create_event') {
    $title = trim($_POST['title'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $startTime = trim($_POST['start_time'] ?? '');
    $endTime = trim($_POST['end_time'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $location = trim($_POST['location'] ?? 'Rubavu, Rwanda');
    $description = trim($_POST['description'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['upcoming', 'past', 'cancelled']) ? $_POST['status'] : 'upcoming';

    if (!empty($title) && !empty($eventDate)) {
        try {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
            $existing = Database::fetchOne("SELECT id FROM events WHERE slug = ?", [$slug]);
            if ($existing) {
                $slug .= '-' . time();
            }

            Database::insert('events', [
                'title' => $title,
                'slug' => $slug,
                'description' => $description,
                'event_date' => $eventDate,
                'start_time' => $startTime ?: null,
                'end_time' => $endTime ?: null,
                'venue' => $venue,
                'location' => $location,
                'status' => $status,
                'lang' => $lang,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $flashMessage = "Event '$title' successfully created!";
        } catch (Exception $e) {
            $flashMessage = "Error creating event: " . $e->getMessage();
            $flashType = 'danger';
        }
    } else {
        $flashMessage = "Please enter an event title and date.";
        $flashType = 'warning';
    }
}

// Handle Delete Event GET
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    try {
        Database::delete('events', 'id = ?', [$deleteId]);
        $flashMessage = "Event successfully deleted.";
    } catch (Exception $e) {
        $flashMessage = "Error deleting event: " . $e->getMessage();
        $flashType = 'danger';
    }
}

// Handle Quick Status Change GET
if (isset($_GET['toggle_status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $newStatus = $_GET['toggle_status'];
    if (in_array($newStatus, ['upcoming', 'past', 'cancelled'])) {
        try {
            Database::update('events', ['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')], 'id = ?', [$id]);
            $flashMessage = "Event status updated to " . strtoupper($newStatus);
        } catch (Exception $e) {
            $flashMessage = "Error updating status: " . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

// Fetch Events
$statusFilter = $_GET['status'] ?? null;
$whereClause = "";
$params = [];

if ($statusFilter && in_array($statusFilter, ['upcoming', 'past', 'cancelled'])) {
    $whereClause = "WHERE status = ?";
    $params[] = $statusFilter;
}

$events = Database::fetchAll("SELECT * FROM events $whereClause ORDER BY event_date DESC", $params);

// Stats
$totalEventsCount = (int)(Database::fetchOne("SELECT COUNT(*) as c FROM events")['c'] ?? 0);
$upcomingCount = (int)(Database::fetchOne("SELECT COUNT(*) as c FROM events WHERE status='upcoming'")['c'] ?? 0);
$pastCount = (int)(Database::fetchOne("SELECT COUNT(*) as c FROM events WHERE status='past'")['c'] ?? 0);

require_once INCLUDES_DIR . '/admin_header.php';
?>

<!-- Header Title Area -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-calendar-event-fill text-primary me-2"></i>Events Management
        </h1>
        <p class="text-muted mb-0 small">Create, schedule and oversee community workshops, trainings, and sports youth events.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);" data-bs-toggle="modal" data-bs-target="#createEventModal">
            <i class="bi bi-plus-lg me-1"></i> Add New Event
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
        <div class="stat-card" style="border-top: 3px solid var(--accent);">
            <div class="stat-header">
                <span class="stat-label">Upcoming Scheduled</span>
                <div class="stat-icon" style="background: #ede9fe; color: var(--accent);"><i class="bi bi-calendar-check"></i></div>
            </div>
            <div class="stat-value"><?php echo $upcomingCount; ?></div>
            <div class="stat-delta delta-up"><i class="bi bi-arrow-up-short"></i> Active public registrations</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid #64748b;">
            <div class="stat-header">
                <span class="stat-label">Past Events</span>
                <div class="stat-icon" style="background: #f1f5f9; color: #64748b;"><i class="bi bi-clock-history"></i></div>
            </div>
            <div class="stat-value"><?php echo $pastCount; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-archive"></i> Archived records</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-top: 3px solid var(--info-color);">
            <div class="stat-header">
                <span class="stat-label">Total Events</span>
                <div class="stat-icon" style="background: #dbeafe; color: var(--info-color);"><i class="bi bi-collection"></i></div>
            </div>
            <div class="stat-value"><?php echo $totalEventsCount; ?></div>
            <div class="stat-delta delta-neutral"><i class="bi bi-globe"></i> Across all categories</div>
        </div>
    </div>
</div>

<!-- ── Filter & Search Toolbar ── -->
<div class="admin-filter-bar d-flex flex-wrap align-items-center justify-content-between gap-3">
    <!-- Status Tabs -->
    <div class="btn-group btn-group-sm rounded-pill p-1 bg-light" role="group">
        <a href="<?php echo url('admin/events'); ?>" class="btn rounded-pill px-3 <?php echo empty($statusFilter) ? 'btn-primary shadow-sm' : 'btn-light'; ?>">
            All (<?php echo $totalEventsCount; ?>)
        </a>
        <a href="<?php echo url('admin/events?status=upcoming'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'upcoming' ? 'btn-primary shadow-sm' : 'btn-light'; ?>">
            Upcoming (<?php echo $upcomingCount; ?>)
        </a>
        <a href="<?php echo url('admin/events?status=past'); ?>" class="btn rounded-pill px-3 <?php echo $statusFilter === 'past' ? 'btn-primary shadow-sm' : 'btn-light'; ?>">
            Past (<?php echo $pastCount; ?>)
        </a>
    </div>

    <!-- Live Search -->
    <div style="min-width: 260px;">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="eventSearch" class="form-control border-start-0" placeholder="Filter by event title, venue...">
        </div>
    </div>
</div>

<!-- ── Events Table ── -->
<div class="dash-card">
    <div class="table-responsive">
        <table class="admin-table" id="eventsTable">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Event Details</th>
                    <th>Time & Venue</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($events)): ?>
                    <?php foreach ($events as $ev):
                        $d = new DateTime($ev['event_date']);
                        $statusClass = match($ev['status']) {
                            'upcoming' => 'status-upcoming',
                            'past' => 'status-past',
                            'cancelled' => 'status-failed',
                            default => 'status-pending'
                        };
                    ?>
                    <tr>
                        <td style="width: 100px;">
                            <div class="text-center rounded-3 p-2 text-white flex-shrink-0" style="background: linear-gradient(135deg, var(--accent), var(--accent-light)); width: 48px;">
                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; line-height: 1;"><?php echo $d->format('M'); ?></div>
                                <div style="font-size: 18px; font-weight: 800; line-height: 1.1;"><?php echo $d->format('d'); ?></div>
                                <div style="font-size: 9px; opacity: 0.8;"><?php echo $d->format('Y'); ?></div>
                            </div>
                        </td>
                        <td>
                            <strong class="d-block text-dark" style="font-size: 14px;"><?php echo e($ev['title']); ?></strong>
                            <small class="text-muted text-truncate d-block" style="max-width: 320px; font-size: 11.5px;">
                                <?php echo e(strip_tags($ev['description'] ?? 'No description')); ?>
                            </small>
                        </td>
                        <td>
                            <div class="small fw-semibold text-dark"><i class="bi bi-geo-alt me-1 text-danger"></i><?php echo e($ev['venue'] ?: 'VJN Center'); ?></div>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                <?php echo !empty($ev['start_time']) ? date('g:i A', strtotime($ev['start_time'])) : 'TBD'; ?>
                                <?php if (!empty($ev['end_time'])): ?>
                                    - <?php echo date('g:i A', strtotime($ev['end_time'])); ?>
                                <?php endif; ?>
                            </small>
                        </td>
                        <td>
                            <span class="status-pill <?php echo $statusClass; ?>"><?php echo e($ev['status']); ?></span>
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border rounded-pill px-2" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                                    <li><a class="dropdown-item py-1 text-primary" href="<?php echo url('events/' . $ev['id']); ?>" target="_blank"><i class="bi bi-eye me-2"></i>View Public</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><h6 class="dropdown-header small">Change Status</h6></li>
                                    <li><a class="dropdown-item py-1 text-success" href="?toggle_status=upcoming&id=<?php echo $ev['id']; ?>"><i class="bi bi-calendar-check me-2"></i>Mark as Upcoming</a></li>
                                    <li><a class="dropdown-item py-1 text-secondary" href="?toggle_status=past&id=<?php echo $ev['id']; ?>"><i class="bi bi-clock-history me-2"></i>Mark as Past</a></li>
                                    <li><a class="dropdown-item py-1 text-warning" href="?toggle_status=cancelled&id=<?php echo $ev['id']; ?>"><i class="bi bi-x-circle me-2"></i>Mark as Cancelled</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item py-1 text-danger" href="#" onclick="return confirmAction('?delete=<?php echo $ev['id']; ?>', 'Delete event \'<?php echo addslashes($ev['title']); ?>\'?');">
                                            <i class="bi bi-trash me-2"></i>Delete Event
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x display-6 d-block mb-2 text-secondary opacity-50"></i>
                            No events found matching the filter criteria.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ── Create Event Modal ── -->
<div class="modal fade" id="createEventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-0 py-3 px-4">
                <h5 class="modal-title fw-bold" style="font-size: 16px;">
                    <i class="bi bi-calendar-plus me-2 text-primary"></i>Add New Event
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="create_event">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Event Title *</label>
                            <input type="text" name="title" class="form-control" required placeholder="e.g. Youth Empowerment Workshop 2026">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Event Date *</label>
                            <input type="date" name="event_date" class="form-control" required value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Start Time</label>
                            <input type="time" name="start_time" class="form-control" value="09:00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">End Time</label>
                            <input type="time" name="end_time" class="form-control" value="16:00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Venue</label>
                            <input type="text" name="venue" class="form-control" placeholder="e.g. VJN Youth Center Hall A">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Location / District</label>
                            <input type="text" name="location" class="form-control" value="Rubavu, Rwanda">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="status" class="form-select">
                                <option value="upcoming" selected>Upcoming (Open)</option>
                                <option value="past">Past (Archived)</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Description & Schedule</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Brief outline of the event, agenda, target youth participants..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3 px-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold" style="background: var(--accent); border-color: var(--accent);">Create Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        initTableFilter('eventSearch', 'eventsTable');
    });
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
