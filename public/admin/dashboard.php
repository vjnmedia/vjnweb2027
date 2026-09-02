<?php
/**
 * Admin Dashboard — VJN Digital Operations Center
 * Every figure on this page is derived from the live database.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$lang = $_SESSION['language'] ?? 'en';
$user = currentUser();

$pageTitle = 'Dashboard | VJN Admin';
$activeNav = 'dashboard';

// === Live data — every value below comes from a real query or repository call ===
$newsStats = ['total' => 0, 'published' => 0, 'draft' => 0, 'scheduled' => 0, 'archived' => 0, 'total_views' => 0];
$eventStats = ['total' => 0, 'upcoming' => 0, 'past' => 0, 'cancelled' => 0];
$programStats = ['total' => 0, 'published' => 0];
$pubStats = ['total' => 0, 'published' => 0, 'draft' => 0, 'scheduled' => 0, 'archived' => 0, 'total_downloads' => 0];
$staffStats = ['total' => 0, 'active' => 0, 'leadership' => 0, 'featured' => 0, 'archived' => 0];
$mediaStats = ['total_files' => 0, 'images_count' => 0, 'documents_count' => 0, 'videos_count' => 0, 'audio_count' => 0, 'storage_used_bytes' => 0, 'storage_used_formatted' => '0 B', 'trash_count' => 0];
$missingAltCount = 0;
$donationStats = ['total_raised' => 0, 'total_donations' => 0, 'pending_count' => 0, 'month_raised' => 0];
$donationsByCurrency = [];
$volunteerTotal = 0;
$recentActivity = [];
$recentNews = [];
$nextEvents = [];
$recentPubs = [];
$programs = [];
$activeProjects = [];
$totalProjectsCount = 0;
$dbConnected = false;
$diagnostics = [];
$latestBackup = null;
$diskFree = 0;
$diskTotal = 0;

try {
    Database::fetchOne("SELECT 1");
    $dbConnected = true;

    $newsStats = NewsRepository::getStats();
    $eventStats = EventRepository::getStats();

    $programRow = Database::fetchOne("SELECT COUNT(*) AS total, SUM(status = 'published') AS published FROM programs");
    $programStats = [
        'total' => (int)($programRow['total'] ?? 0),
        'published' => (int)($programRow['published'] ?? 0),
    ];

    $pubStats = PublicationRepository::getStats();
    $staffStats = StaffRepository::getStats();
    $mediaStats = MediaRepository::getStatistics();
    $missingAltCount = MediaRepository::getMissingAltTextCount();
    $galleryStats = class_exists('GalleryRepository') ? GalleryRepository::getStats() : ['total_albums' => 0, 'published_albums' => 0, 'total_photos_linked' => 0];

    $donationStats = DonationRepository::getStats();
    $donationsByCurrency = Database::fetchAll("
        SELECT currency, COALESCE(SUM(amount), 0) AS total
        FROM donations WHERE status = 'completed'
        GROUP BY currency ORDER BY total DESC
    ");

    $volunteerTotal = (int)(Database::fetchOne("SELECT COUNT(*) AS c FROM volunteer_applications")['c'] ?? 0);

    $recentActivity = ActivityLogRepository::getRecent(8);
    $recentNews = NewsRepository::getAllForAdmin(1, 5);
    $nextEvents = EventRepository::getUpcoming(5);
    $recentPubs = PublicationRepository::getAllForAdmin(1, 5);
    $programs = ProgramRepository::getAllForAdmin();

    $activeProjects = Database::fetchAll("
        SELECT proj.id, proj.name, proj.status, proj.location, proj.start_date, proj.program_id,
               pr.title AS program_title
        FROM projects proj
        LEFT JOIN programs pr ON proj.program_id = pr.id
        ORDER BY FIELD(proj.status, 'active', 'planned', 'completed', 'archived'), proj.start_date DESC
        LIMIT 5
    ");
    $totalProjectsCount = (int)(Database::fetchOne("SELECT COUNT(*) AS c FROM projects")['c'] ?? 0);

    $diagnostics = SettingRepository::getDiagnostics();
    $backups = SettingRepository::listBackups();
    $latestBackup = $backups[0] ?? null;

    $diskFree = @disk_free_space(APP_ROOT) ?: 0;
    $diskTotal = @disk_total_space(APP_ROOT) ?: 0;
} catch (Exception $e) {
    error_log("Dashboard stats error: " . $e->getMessage());
}

$totalNews = $newsStats['total'];
$totalPrograms = $programStats['total'];
$pubTotal = $pubStats['total'];

require_once INCLUDES_DIR . '/admin_header.php';

// Attention Required — only real, actionable items, each conditional on count > 0
$attentionItems = [];

$diskCritical = $diskTotal > 0 && $diskFree < 104857600; // < 100MB free
if ($diskCritical) {
    $attentionItems[] = [
        'severity' => 'danger',
        'icon' => 'bi-hdd-fill',
        'title' => 'Server storage is critically low',
        'desc' => 'Only ' . MediaRepository::formatBytes($diskFree) . ' free — uploads and backups may start failing.',
        'href' => url('admin/settings'),
        'cta' => 'View System Status',
    ];
}
if ($pendingDonationsCount > 0) {
    $attentionItems[] = [
        'severity' => 'warning',
        'icon' => 'bi-hourglass-split',
        'title' => $pendingDonationsCount . ' donation' . ($pendingDonationsCount !== 1 ? 's' : '') . ' awaiting verification',
        'desc' => 'Confirm pending donor contributions.',
        'href' => url('admin/donations'),
        'cta' => 'Review Donations',
    ];
}
if ($pendingVolunteersCount > 0) {
    $attentionItems[] = [
        'severity' => 'warning',
        'icon' => 'bi-person-check',
        'title' => $pendingVolunteersCount . ' volunteer application' . ($pendingVolunteersCount !== 1 ? 's' : '') . ' pending review',
        'desc' => 'Approve or decline new applicants.',
        'href' => url('admin/volunteers'),
        'cta' => 'Review Applications',
    ];
}
if ($newMessagesCount > 0) {
    $attentionItems[] = [
        'severity' => 'info',
        'icon' => 'bi-envelope-exclamation',
        'title' => $newMessagesCount . ' unread contact message' . ($newMessagesCount !== 1 ? 's' : ''),
        'desc' => 'Someone reached out through the public site.',
        'href' => url('admin/messages'),
        'cta' => 'View Inbox',
    ];
}
if (($newsStats['draft'] ?? 0) > 0) {
    $attentionItems[] = [
        'severity' => 'info',
        'icon' => 'bi-file-earmark-text',
        'title' => $newsStats['draft'] . ' news draft' . ($newsStats['draft'] !== 1 ? 's' : '') . ' not yet published',
        'desc' => 'Finish and publish when ready.',
        'href' => url('admin/blog'),
        'cta' => 'Review Drafts',
    ];
}

// Quick Actions — only modules with a real create/edit page, gated by role
$quickActions = [
    ['label' => 'News & Blog', 'sub' => $totalNews . ' articles', 'icon' => 'bi-newspaper', 'bg' => '#ede9fe', 'fg' => '#6366f1', 'href' => url('admin/blog/editor')],
    ['label' => 'Events', 'sub' => 'Add new', 'icon' => 'bi-calendar-plus', 'bg' => '#fef3c7', 'fg' => '#f59e0b', 'href' => url('admin/events')],
    ['label' => 'Publications', 'sub' => $pubTotal . ' documents', 'icon' => 'bi-file-earmark-pdf', 'bg' => '#d1fae5', 'fg' => '#10b981', 'href' => url('admin/publications/editor')],
    ['label' => 'Gallery Albums', 'sub' => ($galleryStats['total_albums'] ?? 0) . ' albums', 'icon' => 'bi-camera-fill', 'bg' => '#fce7f3', 'fg' => '#db2777', 'href' => url('admin/gallery')],
    ['label' => 'Programs', 'sub' => $totalPrograms . ' programs', 'icon' => 'bi-diagram-3', 'bg' => '#dbeafe', 'fg' => '#3b82f6', 'href' => url('admin/programs/editor')],
    ['label' => 'Staff Directory', 'sub' => 'Add member', 'icon' => 'bi-person-badge', 'bg' => '#f1f5f9', 'fg' => '#64748b', 'href' => url('admin/staff/editor')],
    ['label' => 'Media Library', 'sub' => 'Upload', 'icon' => 'bi-cloud-arrow-up-fill', 'bg' => '#e0e7ff', 'fg' => '#4338ca', 'href' => url('admin/media')],
];
if (isAdmin()) {
    $quickActions[] = ['label' => 'User Accounts', 'sub' => 'Manage', 'icon' => 'bi-people', 'bg' => '#f1f5f9', 'fg' => '#64748b', 'href' => url('admin/users')];
    $quickActions[] = ['label' => 'Settings', 'sub' => 'Config & SEO', 'icon' => 'bi-gear-fill', 'bg' => '#f1f5f9', 'fg' => '#64748b', 'href' => url('admin/settings')];
}

// Activity feed icon/color per action
$activityIconFor = function ($action) {
    return match ($action) {
        'login' => ['bi-box-arrow-in-right', '#3b82f6'],
        'login_failed' => ['bi-exclamation-triangle', '#ef4444'],
        'logout' => ['bi-box-arrow-right', '#64748b'],
        'create' => ['bi-plus-circle', '#10b981'],
        'update' => ['bi-pencil-square', '#3b82f6'],
        'delete', 'permanent_delete' => ['bi-trash', '#ef4444'],
        'restore' => ['bi-arrow-counterclockwise', '#10b981'],
        'upload' => ['bi-cloud-arrow-up', '#6366f1'],
        'publish' => ['bi-check-circle', '#10b981'],
        'import' => ['bi-download', '#6366f1'],
        default => ['bi-activity', '#64748b'],
    };
};
?>

<style>
    .quick-action-tile {
        background: #fff;
        border-radius: var(--card-radius);
        border: 1px solid #e2e8f0;
        padding: 1rem;
        text-align: center;
        text-decoration: none;
        display: block;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .quick-action-tile:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }
    .quick-action-icon {
        width: 44px; height: 44px;
        border-radius: 11px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 19px;
        margin: 0 auto 0.6rem;
    }
    .quick-action-tile strong { display: block; color: #1e293b; font-size: 13px; }
    .quick-action-tile small { color: #64748b; font-size: 11px; }

    .attention-item {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 14px 18px;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s ease;
    }
    .attention-item:last-child { border-bottom: none; }
    .attention-item:hover { background: #f8fafc; }
    .attention-icon {
        width: 36px; height: 36px; flex-shrink: 0;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 16px;
    }
    .attention-icon.sev-danger { background: #fee2e2; color: var(--danger-color); }
    .attention-icon.sev-warning { background: #fef3c7; color: var(--warning-color); }
    .attention-icon.sev-info { background: #dbeafe; color: var(--info-color); }

    .activity-feed-scroll { max-height: 420px; overflow-y: auto; }
    .activity-feed-item { display: flex; gap: 12px; padding: 12px 18px; border-bottom: 1px solid #f8fafc; }
    .activity-feed-item:last-child { border-bottom: none; }
    .activity-feed-icon {
        width: 32px; height: 32px; flex-shrink: 0;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px;
    }

    .status-scheduled { background: #dbeafe; color: #0c4a6e; }
    .status-archived { background: #f1f5f9; color: #475569; }

    .donation-currency-chip {
        display: inline-flex; align-items: center;
        background: #f1f5f9; color: #1e293b;
        font-weight: 700; font-size: 13px;
        padding: 5px 12px; border-radius: 20px;
        margin: 2px 4px 2px 0;
    }

    .empty-state { text-align: center; padding: 2.25rem 1rem; color: #94a3b8; }
    .empty-state i { font-size: 2rem; display: block; margin-bottom: 0.5rem; opacity: 0.6; }
    .empty-state p { font-size: 12.5px; margin-bottom: 0.75rem; }

    .status-row { display: flex; align-items: center; justify-content: space-between; padding: 9px 0; border-bottom: 1px solid #f1f5f9; font-size: 12.5px; }
    .status-row:last-child { border-bottom: none; }
</style>

<!-- Welcome Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 24px; color: #0f172a; letter-spacing: -0.4px;">
            Good <?php echo date('H') < 12 ? 'Morning' : (date('H') < 17 ? 'Afternoon' : 'Evening'); ?>, <?php echo e(explode(' ', $user['name'] ?? 'Admin')[0]); ?> 👋
        </h1>
        <p class="text-muted mb-0" style="font-size: 13px;">
            <?php echo date('l, F j, Y'); ?> &mdash; Signed in as <?php echo e(USER_ROLES[$user['role'] ?? ''] ?? 'Team Member'); ?>.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo url('admin/blog/editor'); ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
            <i class="bi bi-plus-lg me-1"></i> New Article
        </a>
    </div>
</div>

<!-- ── Attention Required ── -->
<div class="dash-card mb-4">
    <div class="dash-card-header">
        <span class="dash-card-title"><i class="bi bi-exclamation-diamond-fill" style="color: var(--warning-color);"></i> Attention Required</span>
    </div>
    <?php if (!empty($attentionItems)): ?>
        <div>
            <?php foreach ($attentionItems as $item): ?>
                <div class="attention-item">
                    <div class="attention-icon sev-<?php echo $item['severity']; ?>"><i class="bi <?php echo $item['icon']; ?>"></i></div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold" style="font-size: 13.5px; color: #1e293b;"><?php echo e($item['title']); ?></div>
                        <div class="text-muted" style="font-size: 12px;"><?php echo e($item['desc']); ?></div>
                    </div>
                    <a href="<?php echo $item['href']; ?>" class="btn btn-sm btn-light border rounded-pill px-3 flex-shrink-0" style="font-size: 11.5px;"><?php echo e($item['cta']); ?></a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state py-4">
            <i class="bi bi-check-circle" style="color: var(--success-color); opacity: 1;"></i>
            <p class="mb-0" style="color: #475569;">All caught up — nothing needs your attention right now.</p>
        </div>
    <?php endif; ?>
</div>

<!-- ── Content Overview ── -->
<div class="mb-4">
    <h6 class="fw-bold mb-3" style="color: #0f172a; font-size: 13.5px; text-transform: uppercase; letter-spacing: 0.6px;">
        <i class="bi bi-grid-1x2-fill me-1" style="color: var(--accent);"></i> Content Overview
    </h6>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-6 g-3">
        <div class="col">
            <div class="stat-card h-100" style="border-top: 3px solid var(--accent);">
                <div class="stat-header">
                    <span class="stat-label">News</span>
                    <div class="stat-icon" style="background: #ede9fe; color: var(--accent);"><i class="bi bi-newspaper"></i></div>
                </div>
                <div class="stat-value"><?php echo $newsStats['total']; ?></div>
                <div class="stat-delta delta-neutral"><?php echo $newsStats['published']; ?> published · <?php echo $newsStats['draft']; ?> drafts</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card h-100" style="border-top: 3px solid var(--warning-color);">
                <div class="stat-header">
                    <span class="stat-label">Events</span>
                    <div class="stat-icon" style="background: #fef3c7; color: var(--warning-color);"><i class="bi bi-calendar-check"></i></div>
                </div>
                <div class="stat-value"><?php echo $eventStats['total']; ?></div>
                <div class="stat-delta delta-neutral"><?php echo $eventStats['upcoming']; ?> upcoming</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card h-100" style="border-top: 3px solid var(--info-color);">
                <div class="stat-header">
                    <span class="stat-label">Programs</span>
                    <div class="stat-icon" style="background: #dbeafe; color: var(--info-color);"><i class="bi bi-diagram-3"></i></div>
                </div>
                <div class="stat-value"><?php echo $programStats['total']; ?></div>
                <div class="stat-delta delta-neutral"><?php echo $programStats['published']; ?> published</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card h-100" style="border-top: 3px solid var(--success-color);">
                <div class="stat-header">
                    <span class="stat-label">Publications</span>
                    <div class="stat-icon" style="background: #d1fae5; color: var(--success-color);"><i class="bi bi-file-earmark-text"></i></div>
                </div>
                <div class="stat-value"><?php echo $pubStats['total']; ?></div>
                <div class="stat-delta delta-neutral"><?php echo $pubStats['published']; ?> published</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card h-100" style="border-top: 3px solid #64748b;">
                <div class="stat-header">
                    <span class="stat-label">Staff</span>
                    <div class="stat-icon" style="background: #f1f5f9; color: #64748b;"><i class="bi bi-people"></i></div>
                </div>
                <div class="stat-value"><?php echo $staffStats['total']; ?></div>
                <div class="stat-delta delta-neutral"><?php echo $staffStats['active']; ?> active</div>
            </div>
        </div>
        <div class="col">
            <div class="stat-card h-100" style="border-top: 3px solid #4338ca;">
                <div class="stat-header">
                    <span class="stat-label">Media</span>
                    <div class="stat-icon" style="background: #e0e7ff; color: #4338ca;"><i class="bi bi-images"></i></div>
                </div>
                <div class="stat-value"><?php echo $mediaStats['total_files']; ?></div>
                <div class="stat-delta delta-neutral"><?php echo $mediaStats['storage_used_formatted']; ?></div>
            </div>
        </div>
    </div>
</div>

<!-- ── Quick Actions ── -->
<div class="mb-4">
    <h6 class="fw-bold mb-3" style="color: #0f172a; font-size: 13.5px; text-transform: uppercase; letter-spacing: 0.6px;">
        <i class="bi bi-lightning-charge-fill me-1 text-warning"></i> Quick Actions
    </h6>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-6 g-3">
        <?php foreach ($quickActions as $action): ?>
            <div class="col">
                <a href="<?php echo $action['href']; ?>" class="quick-action-tile">
                    <div class="quick-action-icon" style="background: <?php echo $action['bg']; ?>; color: <?php echo $action['fg']; ?>;">
                        <i class="bi <?php echo $action['icon']; ?>"></i>
                    </div>
                    <strong><?php echo e($action['label']); ?></strong>
                    <small><?php echo e($action['sub']); ?></small>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ── Row A: Recent News + Upcoming Events ── -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-newspaper"></i> Recent News</span>
                <a href="<?php echo url('admin/blog'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 12px;">Manage</a>
            </div>
            <?php if (!empty($recentNews)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($recentNews as $art):
                        $pillClass = match ($art['status']) {
                            'published' => 'status-published',
                            'archived' => 'status-archived',
                            default => 'status-draft',
                        };
                    ?>
                    <a href="<?php echo url('admin/blog/editor?id=' . $art['id']); ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between p-3 text-decoration-none">
                        <div class="me-2 text-truncate">
                            <div class="fw-semibold text-truncate" style="font-size: 13px; color: #1e293b;"><?php echo e($art['title']); ?></div>
                            <small class="text-muted"><?php echo formatDate($art['created_at']); ?></small>
                        </div>
                        <span class="status-pill <?php echo $pillClass; ?> flex-shrink-0"><?php echo e($art['status']); ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-newspaper"></i>
                    <p>No articles published yet.</p>
                    <a href="<?php echo url('admin/blog/editor'); ?>" class="btn btn-sm btn-primary rounded-pill px-3">New Article</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-calendar-event-fill"></i> Upcoming Events</span>
                <a href="<?php echo url('admin/events'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 12px;">All Events</a>
            </div>
            <?php if (!empty($nextEvents)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($nextEvents as $ev):
                        $d = new DateTime($ev['event_date']);
                    ?>
                    <div class="list-group-item d-flex align-items-center gap-3 p-3">
                        <div class="text-center rounded-3 p-2 text-white flex-shrink-0" style="background: linear-gradient(135deg, var(--accent), var(--accent-light)); width: 46px;">
                            <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; line-height: 1;"><?php echo $d->format('M'); ?></div>
                            <div style="font-size: 18px; font-weight: 800; line-height: 1.1;"><?php echo $d->format('d'); ?></div>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate" style="font-size: 13.5px; color: #1e293b;"><?php echo e($ev['title']); ?></div>
                            <div class="text-muted small">
                                <i class="bi bi-geo-alt me-1 text-danger"></i><?php echo e($ev['venue'] ?: 'VJN Center'); ?>
                                <?php if (!empty($ev['start_time'])): ?>
                                    &bull; <?php echo date('g:i A', strtotime($ev['start_time'])); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <span class="status-pill status-upcoming flex-shrink-0"><?php echo e($ev['status']); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <p>No upcoming events scheduled.</p>
                    <a href="<?php echo url('admin/events'); ?>" class="btn btn-sm btn-primary rounded-pill px-3">Add Event</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ── Row B: Recent Publications + Programs Overview ── -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-file-earmark-pdf-fill"></i> Recent Publications</span>
                <a href="<?php echo url('admin/publications'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 12px;">View All</a>
            </div>
            <?php if (!empty($recentPubs)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($recentPubs as $pub):
                        $pillClass = match ($pub['status']) {
                            'published' => 'status-published',
                            'scheduled' => 'status-scheduled',
                            'archived' => 'status-archived',
                            default => 'status-draft',
                        };
                    ?>
                    <a href="<?php echo url('admin/publications/editor?id=' . $pub['id']); ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between p-3 text-decoration-none">
                        <div class="me-2 text-truncate">
                            <div class="fw-semibold text-truncate" style="font-size: 13px; color: #1e293b;"><?php echo e($pub['title']); ?></div>
                            <small class="text-muted"><?php echo e($pub['type_name'] ?? 'Document'); ?> &bull; <?php echo formatDate($pub['created_at']); ?></small>
                        </div>
                        <span class="status-pill <?php echo $pillClass; ?> flex-shrink-0"><?php echo e($pub['status']); ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-file-earmark-pdf"></i>
                    <p>No publications uploaded yet.</p>
                    <a href="<?php echo url('admin/publications/editor'); ?>" class="btn btn-sm btn-primary rounded-pill px-3">New Publication</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-diagram-3-fill"></i> VJN Programs</span>
                <a href="<?php echo url('admin/programs'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 12px;">Manage</a>
            </div>
            <?php if (!empty($programs)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($programs as $prog):
                        $pillClass = match ($prog['status']) {
                            'published' => 'status-published',
                            'archived' => 'status-archived',
                            default => 'status-draft',
                        };
                    ?>
                    <a href="<?php echo url('admin/programs/editor?id=' . $prog['id']); ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between p-3 text-decoration-none">
                        <div class="me-2 text-truncate">
                            <div class="fw-semibold text-truncate" style="font-size: 13px; color: #1e293b;"><?php echo e($prog['title']); ?></div>
                            <small class="text-muted"><?php echo (int)$prog['activities_count']; ?> activities &bull; <?php echo (int)$prog['projects_count']; ?> projects &bull; <?php echo (int)$prog['publications_count']; ?> publications</small>
                        </div>
                        <span class="status-pill <?php echo $pillClass; ?> flex-shrink-0"><?php echo e($prog['status']); ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-diagram-3"></i>
                    <p>No programs defined yet.</p>
                    <a href="<?php echo url('admin/programs/editor'); ?>" class="btn btn-sm btn-primary rounded-pill px-3">Add Program</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ── Row C: Active Projects + Staff + Media ── -->
<div class="row g-4 mb-4">
    <div class="col-lg-4 col-md-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-kanban-fill"></i> Active Projects</span>
                <span class="text-muted" style="font-size: 11.5px;"><?php echo $totalProjectsCount; ?> total</span>
            </div>
            <?php if (!empty($activeProjects)): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($activeProjects as $proj):
                        $pillClass = match ($proj['status']) {
                            'active', 'completed' => 'status-completed',
                            'planned' => 'status-planned',
                            default => 'status-archived',
                        };
                    ?>
                    <a href="<?php echo url('admin/programs/editor?id=' . $proj['program_id']); ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between p-3 text-decoration-none">
                        <div class="me-2 text-truncate">
                            <div class="fw-semibold text-truncate" style="font-size: 13px; color: #1e293b;"><?php echo e($proj['name']); ?></div>
                            <small class="text-muted text-truncate d-block"><?php echo e($proj['program_title'] ?? 'Unassigned program'); ?></small>
                        </div>
                        <span class="status-pill <?php echo $pillClass; ?> flex-shrink-0"><?php echo e($proj['status']); ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <div class="px-3 py-2 border-top" style="font-size: 11px; color: #94a3b8;">Projects are managed from within their parent Program.</div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-kanban"></i>
                    <p class="mb-0">No projects recorded yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-people-fill"></i> Staff & Team</span>
                <a href="<?php echo url('admin/staff'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 12px;">Directory</a>
            </div>
            <div class="p-3">
                <div class="status-row"><span class="text-muted">Active</span><strong><?php echo $staffStats['active']; ?></strong></div>
                <div class="status-row"><span class="text-muted">Leadership</span><strong><?php echo $staffStats['leadership']; ?></strong></div>
                <div class="status-row"><span class="text-muted">Total members</span><strong><?php echo $staffStats['total']; ?></strong></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-images"></i> Media Library</span>
                <a href="<?php echo url('admin/media'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 12px;">Open</a>
            </div>
            <div class="p-3">
                <div class="status-row"><span class="text-muted">Images</span><strong><?php echo $mediaStats['images_count']; ?></strong></div>
                <div class="status-row"><span class="text-muted">Documents</span><strong><?php echo $mediaStats['documents_count']; ?></strong></div>
                <div class="status-row"><span class="text-muted">Storage used</span><strong><?php echo $mediaStats['storage_used_formatted']; ?></strong></div>
                <div class="pt-2" style="font-size: 12px;">
                    <?php if ($missingAltCount > 0): ?>
                        <span class="text-warning"><i class="bi bi-exclamation-triangle me-1"></i><?php echo $missingAltCount; ?> image<?php echo $missingAltCount !== 1 ? 's' : ''; ?> missing alt text</span>
                    <?php else: ?>
                        <span class="text-success"><i class="bi bi-check-circle me-1"></i>All images have alt text</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Row D: Recent Activity + System Status ── -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-clock-history"></i> Recent Activity</span>
            </div>
            <?php if (!empty($recentActivity)): ?>
                <div class="activity-feed-scroll">
                    <?php foreach ($recentActivity as $log):
                        [$icon, $color] = $activityIconFor($log['action']);
                        $desc = $log['description'] ?: (ucfirst(str_replace('_', ' ', $log['action'])) . ($log['entity_type'] ? ' · ' . ucfirst($log['entity_type']) : ''));
                    ?>
                    <div class="activity-feed-item">
                        <div class="activity-feed-icon" style="background: <?php echo $color; ?>1a; color: <?php echo $color; ?>;"><i class="bi <?php echo $icon; ?>"></i></div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="text-truncate" style="font-size: 12.5px; color: #1e293b;">
                                <strong><?php echo e($log['user_name'] ?? 'System'); ?></strong> <?php echo e($desc); ?>
                            </div>
                            <small class="text-muted"><?php echo relativeTime($log['created_at']); ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-clock-history"></i>
                    <p class="mb-0">No recorded activity yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-hdd-network-fill"></i> System Status</span>
            </div>
            <div class="p-3">
                <div class="status-row">
                    <span class="text-muted"><i class="bi bi-database me-2 text-primary"></i>Database</span>
                    <?php if ($dbConnected): ?>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Connected</span>
                    <?php else: ?>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">Unavailable</span>
                    <?php endif; ?>
                </div>
                <div class="status-row">
                    <span class="text-muted"><i class="bi bi-hdd me-2 text-secondary"></i>Storage</span>
                    <?php if ($diskTotal > 0): ?>
                        <span class="<?php echo $diskCritical ? 'text-danger fw-bold' : 'text-muted'; ?>">
                            <?php echo MediaRepository::formatBytes($diskFree); ?> free of <?php echo MediaRepository::formatBytes($diskTotal); ?>
                        </span>
                    <?php else: ?>
                        <span class="text-muted">Unknown</span>
                    <?php endif; ?>
                </div>
                <div class="status-row">
                    <span class="text-muted"><i class="bi bi-globe me-2 text-warning"></i>Environment</span>
                    <span class="badge bg-secondary-subtle text-secondary border rounded-pill text-uppercase"><?php echo e($GLOBALS['APP_ENV'] ?? 'development'); ?></span>
                </div>
                <div class="status-row">
                    <span class="text-muted"><i class="bi bi-cpu me-2 text-info"></i>PHP / MySQL</span>
                    <span class="text-muted"><?php echo e($diagnostics['php_version'] ?? PHP_VERSION); ?> / <?php echo e($diagnostics['mysql_version'] ?? '—'); ?></span>
                </div>
                <div class="status-row">
                    <span class="text-muted"><i class="bi bi-archive me-2 text-secondary"></i>Last Backup</span>
                    <?php if ($latestBackup): ?>
                        <span class="text-muted"><?php echo relativeTime($latestBackup['created_at']); ?> &bull; <?php echo e($latestBackup['formatted_size']); ?></span>
                    <?php else: ?>
                        <a href="<?php echo url('admin/settings'); ?>" class="text-decoration-none" style="font-size: 11.5px;">No backups yet — create one</a>
                    <?php endif; ?>
                </div>
                <div class="status-row">
                    <span class="text-muted"><i class="bi bi-shield-check me-2 text-info"></i>Your Role</span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill"><?php echo e(strtoupper($user['role'] ?? 'EDITOR')); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Small Widgets: Donations + Volunteers ── -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-heart-fill text-danger"></i> Donations</span>
                <a href="<?php echo url('admin/donations'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 12px;">View All</a>
            </div>
            <div class="p-3">
                <?php if (!empty($donationsByCurrency)): ?>
                    <div class="mb-2">
                        <?php foreach ($donationsByCurrency as $row):
                            $symbol = ($row['currency'] === 'RWF') ? 'Frw ' : (($row['currency'] === 'EUR') ? '€' : '$');
                            $precision = $row['currency'] === 'RWF' ? 0 : 2;
                        ?>
                        <span class="donation-currency-chip"><?php echo $symbol . number_format((float)$row['total'], $precision); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-muted" style="font-size: 12px;">
                        <?php echo $donationStats['total_donations']; ?> completed transaction<?php echo $donationStats['total_donations'] !== 1 ? 's' : ''; ?>
                        <?php if ($donationStats['pending_count'] > 0): ?>
                            &bull; <span class="text-warning fw-semibold"><?php echo $donationStats['pending_count']; ?> pending</span>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="text-muted" style="font-size: 12.5px;">No completed donations yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-person-hearts" style="color: var(--accent);"></i> Volunteers</span>
                <a href="<?php echo url('admin/volunteers'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1" style="font-size: 12px;">View All</a>
            </div>
            <div class="p-3">
                <?php if ($volunteerTotal === 0): ?>
                    <div class="d-flex align-items-center gap-3">
                        <div class="fw-bold text-secondary" style="font-size: 26px;">0</div>
                        <div class="text-muted" style="font-size: 12px;">No volunteer applications yet. Once someone applies through the public site, they'll appear here for review.</div>
                    </div>
                <?php else: ?>
                    <div class="text-muted" style="font-size: 12px;">
                        <span class="fw-bold text-dark" style="font-size: 20px;"><?php echo $volunteerTotal; ?></span> total applications
                        <?php if ($pendingVolunteersCount > 0): ?>
                            &bull; <span class="text-warning fw-semibold"><?php echo $pendingVolunteersCount; ?> pending</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
