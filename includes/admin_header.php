<?php
/**
 * Unified Admin Header & Navigation Template
 * Modern, responsive sidebar layout for VJN Admin Console
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

requireEditor();

$lang = $_SESSION['language'] ?? 'en';
$currentUser = currentUser();
$currentPath = currentPath();

// Get live notification/badge counts
$pendingDonationsCount = 0;
$pendingVolunteersCount = 0;
$upcomingEventsCount = 0;
$newMessagesCount = 0;

try {
    $pendingDonationsCount = (int)(Database::fetchOne("SELECT COUNT(*) as c FROM donations WHERE status='pending'")['c'] ?? 0);
    $pendingVolunteersCount = (int)(Database::fetchOne("SELECT COUNT(*) as c FROM volunteer_applications WHERE status='pending'")['c'] ?? 0);
    $upcomingEventsCount = (int)(Database::fetchOne("SELECT COUNT(*) as c FROM events WHERE status='upcoming'")['c'] ?? 0);
    $newMessagesCount = (int)(Database::fetchOne("SELECT COUNT(*) as c FROM contact_messages WHERE status='new'")['c'] ?? 0);
} catch (Exception $e) {
    // Non-critical fallback
}

$pageTitle = $pageTitle ?? 'Admin Dashboard | VJN Rwanda';
$activeNav = $activeNav ?? '';

// Determine active section if not explicitly passed
if (empty($activeNav)) {
    if (str_contains($currentPath, 'admin/pages')) $activeNav = 'pages';
    elseif (str_contains($currentPath, 'admin/donations')) $activeNav = 'donations';
    elseif (str_contains($currentPath, 'admin/events')) $activeNav = 'events';
    elseif (str_contains($currentPath, 'admin/media')) $activeNav = 'media';
    elseif (str_contains($currentPath, 'admin/blog') || str_contains($currentPath, 'admin/news')) $activeNav = 'blog';
    elseif (str_contains($currentPath, 'admin/volunteers')) $activeNav = 'volunteers';
    elseif (str_contains($currentPath, 'admin/staff')) $activeNav = 'staff';
    elseif (str_contains($currentPath, 'admin/users')) $activeNav = 'users';
    elseif (str_contains($currentPath, 'admin/settings')) $activeNav = 'settings';
    elseif (str_contains($currentPath, 'admin/jobs')) $activeNav = 'jobs';
    else $activeNav = 'dashboard';
}
?>
<!DOCTYPE html>
<html lang="<?php echo e($lang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        window.SITE_URL = <?php echo json_encode(rtrim(SITE_URL, '/')); ?>;
        window.CSRF_TOKEN = <?php echo json_encode(generateCsrfToken()); ?>;
    </script>
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed: 72px;
            --sidebar-bg: #0f172a;
            --sidebar-hover: rgba(255, 255, 255, 0.07);
            --sidebar-active: rgba(99, 102, 241, 0.18);
            --sidebar-active-border: #6366f1;
            --accent: #6366f1;
            --accent-hover: #4f46e5;
            --accent-light: #818cf8;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #3b82f6;
            --body-bg: #f8fafc;
            --card-radius: 14px;
        }
        * { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        body {
            background: var(--body-bg);
            color: #1e293b;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── Sidebar ── */
        .admin-sidebar {
            position: fixed;
            left: 0; top: 0; bottom: 0;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }
        .admin-sidebar.collapsed { width: var(--sidebar-collapsed); }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 18px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            min-height: 68px;
            text-decoration: none;
        }
        .sidebar-brand img {
            width: 38px; height: 38px;
            border-radius: 9px;
            flex-shrink: 0;
            object-fit: cover;
            border: 1px solid rgba(255,255,255,0.15);
        }
        .sidebar-brand-text { white-space: nowrap; overflow: hidden; }
        .sidebar-brand-text strong { display: block; color: #fff; font-size: 14px; font-weight: 700; letter-spacing: -0.2px; }
        .sidebar-brand-text small { color: rgba(255, 255, 255, 0.45); font-size: 11px; }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 12px 0;
            scrollbar-width: none;
        }
        .sidebar-nav::-webkit-scrollbar { display: none; }

        .nav-section-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.3);
            padding: 14px 22px 6px;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            white-space: nowrap;
            border-left: 3px solid transparent;
            transition: all 0.18s ease;
            position: relative;
        }
        .sidebar-link:hover {
            color: #fff;
            background: var(--sidebar-hover);
        }
        .sidebar-link.active {
            color: #fff;
            background: var(--sidebar-active);
            border-left-color: var(--sidebar-active-border);
            font-weight: 600;
        }
        .sidebar-link .nav-icon {
            font-size: 18px;
            flex-shrink: 0;
            width: 22px;
            text-align: center;
            color: rgba(255, 255, 255, 0.55);
            transition: color 0.18s;
        }
        .sidebar-link:hover .nav-icon,
        .sidebar-link.active .nav-icon {
            color: var(--accent-light);
        }
        .sidebar-link .nav-label { overflow: hidden; text-overflow: ellipsis; }
        .sidebar-link .nav-badge {
            margin-left: auto;
            background: var(--danger-color);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            flex-shrink: 0;
            line-height: 1.2;
        }

        .sidebar-footer {
            padding: 14px 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
            background: rgba(0, 0, 0, 0.15);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 13.5px;
            flex-shrink: 0;
        }
        .sidebar-user-info { overflow: hidden; min-width: 0; }
        .sidebar-user-info strong { display: block; color: #fff; font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight: 600; }
        .sidebar-user-info small { color: rgba(255, 255, 255, 0.45); font-size: 11px; }

        /* ── Main Layout ── */
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .admin-main.expanded { margin-left: var(--sidebar-collapsed); }

        /* ── Topbar ── */
        .admin-topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }
        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .sidebar-toggle {
            width: 36px; height: 36px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #64748b;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.18s;
            font-size: 18px;
        }
        .sidebar-toggle:hover { background: #e2e8f0; color: #0f172a; }
        .topbar-breadcrumb { font-size: 13px; color: #64748b; display: flex; align-items: center; gap: 6px; }
        .topbar-breadcrumb strong { color: #0f172a; font-weight: 600; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }

        .topbar-view-site {
            display: flex; align-items: center; gap: 6px;
            padding: 6px 14px;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #475569;
            text-decoration: none;
            font-size: 13px; font-weight: 500;
            transition: all 0.18s;
        }
        .topbar-view-site:hover { background: #f8fafc; color: #0f172a; border-color: #cbd5e1; }

        .topbar-btn {
            width: 36px; height: 36px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.18s;
            position: relative;
            font-size: 16px;
            text-decoration: none;
        }
        .topbar-btn:hover { background: #f8fafc; color: #0f172a; border-color: #cbd5e1; }
        .topbar-btn .badge-dot {
            position: absolute;
            top: 6px; right: 6px;
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--danger-color);
            border: 1.5px solid #fff;
        }

        /* ── Page Body & Shared Cards ── */
        .admin-content {
            padding: 24px;
            flex: 1;
        }

        .dash-card {
            background: #fff;
            border-radius: var(--card-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            transition: box-shadow 0.2s ease;
        }
        .dash-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .dash-card-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            background: #fff;
        }
        .dash-card-title {
            font-size: 14px; font-weight: 700; color: #0f172a;
            display: flex; align-items: center; gap: 8px;
            letter-spacing: -0.1px;
        }
        .dash-card-title i { color: var(--accent); font-size: 16px; }

        /* Stat Cards */
        .stat-card {
            background: #fff;
            border-radius: var(--card-radius);
            padding: 20px 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }
        .stat-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 10px; }
        .stat-label { font-size: 11.5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.7px; color: #64748b; }
        .stat-icon {
            width: 42px; height: 42px;
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 19px;
        }
        .stat-value { font-size: 26px; font-weight: 800; color: #0f172a; line-height: 1; margin-bottom: 6px; letter-spacing: -0.5px; }
        .stat-delta { font-size: 11.5px; font-weight: 500; }
        .delta-up { color: var(--success-color); }
        .delta-neutral { color: #64748b; }
        .delta-warn { color: var(--warning-color); }

        /* Status Pills */
        .status-pill {
            font-size: 10.5px; font-weight: 700;
            padding: 3px 10px; border-radius: 20px;
            text-transform: uppercase; letter-spacing: 0.4px;
            display: inline-flex; align-items: center; gap: 4px;
            line-height: 1.3;
        }
        .status-completed, .status-active, .status-published, .status-approved { background: #d1fae5; color: #065f46; }
        .status-pending, .status-planned, .status-draft { background: #fef3c7; color: #92400e; }
        .status-failed, .status-inactive, .status-cancelled, .status-rejected { background: #fee2e2; color: #991b1b; }
        .status-upcoming { background: #ede9fe; color: #5b21b6; }
        .status-past { background: #f1f5f9; color: #64748b; }

        /* Modern Tables */
        .admin-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }
        .admin-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 12px 18px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        .admin-table td {
            padding: 14px 18px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .admin-table tbody tr:last-child td { border-bottom: none; }
        .admin-table tbody tr { transition: background 0.15s ease; }
        .admin-table tbody tr:hover { background: #f8fafc; }

        /* Search & Filter Bar */
        .admin-filter-bar {
            background: #fff;
            border-radius: var(--card-radius);
            padding: 14px 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            margin-bottom: 20px;
        }

        /* Mobile drawer */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(2px);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width) !important;
            }
            .admin-sidebar.mobile-open {
                transform: translateX(0);
            }
            .admin-main { margin-left: 0 !important; }
            .sidebar-backdrop.active { display: block; }
            .admin-content { padding: 18px 14px; }
        }
    </style>
</head>
<body>

<!-- Mobile Backdrop -->
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeMobileSidebar()"></div>

<!-- ══════════════════════════ SIDEBAR ══════════════════════════ -->
<aside class="admin-sidebar" id="adminSidebar">

    <!-- Brand Header -->
    <a href="<?php echo url('admin'); ?>" class="sidebar-brand">
        <img src="<?php echo asset('images/VJN_LOGO.jpg'); ?>" alt="VJN Logo">
        <div class="sidebar-brand-text">
            <strong>VJN Rwanda</strong>
            <small>Admin Console</small>
        </div>
    </a>

    <!-- Nav List -->
    <nav class="sidebar-nav">

        <div class="nav-section-label">Overview</div>
        <a href="<?php echo url('admin'); ?>" class="sidebar-link <?php echo $activeNav === 'dashboard' ? 'active' : ''; ?>">
            <i class="bi bi-speedometer2 nav-icon"></i>
            <span class="nav-label">Dashboard</span>
        </a>
        <a href="<?php echo url(''); ?>" class="sidebar-link" target="_blank">
            <i class="bi bi-globe2 nav-icon"></i>
            <span class="nav-label">View Live Site</span>
        </a>

        <div class="nav-section-label">Content</div>
        <a href="<?php echo url('admin/pages'); ?>" class="sidebar-link <?php echo $activeNav === 'pages' ? 'active' : ''; ?>">
            <i class="bi bi-file-earmark-richtext nav-icon"></i>
            <span class="nav-label">Pages</span>
        </a>
        <a href="<?php echo url('admin/media'); ?>" class="sidebar-link <?php echo $activeNav === 'media' ? 'active' : ''; ?>">
            <i class="bi bi-images nav-icon text-info"></i>
            <span class="nav-label">Media Library</span>
        </a>
        <a href="<?php echo url('admin/hero'); ?>" class="sidebar-link <?php echo $activeNav === 'hero' ? 'active' : ''; ?>">
            <i class="bi bi-card-image nav-icon"></i>
            <span class="nav-label">Hero Slider</span>
        </a>
        <a href="<?php echo url('admin/blog'); ?>" class="sidebar-link <?php echo $activeNav === 'blog' ? 'active' : ''; ?>">
            <i class="bi bi-newspaper nav-icon"></i>
            <span class="nav-label">News & Articles</span>
        </a>
        <a href="<?php echo url('admin/events'); ?>" class="sidebar-link <?php echo $activeNav === 'events' ? 'active' : ''; ?>">
            <i class="bi bi-calendar-event nav-icon"></i>
            <span class="nav-label">Events</span>
            <?php if ($upcomingEventsCount > 0): ?>
                <span class="nav-badge" style="background: var(--success-color);"><?php echo $upcomingEventsCount; ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo url('admin/programs'); ?>" class="sidebar-link <?php echo $activeNav === 'programs' ? 'active' : ''; ?>">
            <i class="bi bi-layers nav-icon"></i>
            <span class="nav-label">Programs</span>
        </a>
        <a href="<?php echo url('admin/publications'); ?>" class="sidebar-link <?php echo $activeNav === 'publications' ? 'active' : ''; ?>">
            <i class="bi bi-file-pdf nav-icon"></i>
            <span class="nav-label">Publications</span>
        </a>
        <a href="<?php echo url('admin/gallery'); ?>" class="sidebar-link <?php echo $activeNav === 'gallery' ? 'active' : ''; ?>">
            <i class="bi bi-camera-fill nav-icon"></i>
            <span class="nav-label">Gallery & Albums</span>
        </a>

        <div class="nav-section-label">Finance & Donations</div>
        <a href="<?php echo url('admin/donations'); ?>" class="sidebar-link <?php echo $activeNav === 'donations' ? 'active' : ''; ?>">
            <i class="bi bi-heart-fill nav-icon"></i>
            <span class="nav-label">Donations</span>
            <?php if ($pendingDonationsCount > 0): ?>
                <span class="nav-badge"><?php echo $pendingDonationsCount; ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo url('donate'); ?>" class="sidebar-link" target="_blank">
            <i class="bi bi-box-arrow-up-right nav-icon"></i>
            <span class="nav-label">Live Donation Page</span>
        </a>

        <div class="nav-section-label">Community & People</div>
        <a href="<?php echo url('admin/messages'); ?>" class="sidebar-link <?php echo $activeNav === 'messages' ? 'active' : ''; ?>">
            <i class="bi bi-envelope-fill nav-icon"></i>
            <span class="nav-label">Messages</span>
            <?php if ($newMessagesCount > 0): ?>
                <span class="nav-badge"><?php echo $newMessagesCount; ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo url('admin/volunteers'); ?>" class="sidebar-link <?php echo $activeNav === 'volunteers' ? 'active' : ''; ?>">
            <i class="bi bi-hand-thumbs-up nav-icon"></i>
            <span class="nav-label">Volunteer Apps</span>
            <?php if ($pendingVolunteersCount > 0): ?>
                <span class="nav-badge"><?php echo $pendingVolunteersCount; ?></span>
            <?php endif; ?>
        </a>
        <a href="<?php echo url('admin/staff'); ?>" class="sidebar-link <?php echo $activeNav === 'staff' ? 'active' : ''; ?>">
            <i class="bi bi-person-badge nav-icon"></i>
            <span class="nav-label">Staff Directory</span>
        </a>
        <a href="<?php echo url('admin/departments'); ?>" class="sidebar-link <?php echo $activeNav === 'departments' ? 'active' : ''; ?>" style="padding-left: 44px; font-size: 13px;">
            <i class="bi bi-diagram-3 nav-icon"></i>
            <span class="nav-label">Departments</span>
        </a>
        <a href="<?php echo url('admin/positions'); ?>" class="sidebar-link <?php echo $activeNav === 'positions' ? 'active' : ''; ?>" style="padding-left: 44px; font-size: 13px;">
            <i class="bi bi-briefcase nav-icon"></i>
            <span class="nav-label">Positions</span>
        </a>
        <a href="<?php echo url('admin/users'); ?>" class="sidebar-link <?php echo $activeNav === 'users' ? 'active' : ''; ?>">
            <i class="bi bi-people nav-icon"></i>
            <span class="nav-label">User Accounts</span>
        </a>

        <div class="nav-section-label">System</div>
        <a href="<?php echo url('admin/settings'); ?>" class="sidebar-link <?php echo $activeNav === 'settings' ? 'active' : ''; ?>">
            <i class="bi bi-gear nav-icon"></i>
            <span class="nav-label">Settings</span>
        </a>

    </nav>

    <!-- User Profile Footer -->
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar"><?php echo strtoupper(substr($currentUser['name'] ?? 'A', 0, 1)); ?></div>
            <div class="sidebar-user-info">
                <strong><?php echo e($currentUser['name'] ?? 'Admin'); ?></strong>
                <small><?php echo e(ucfirst($currentUser['role'] ?? 'admin')); ?></small>
            </div>
            <a href="<?php echo url('logout'); ?>" class="ms-auto text-white-50 p-1" title="Logout" style="font-size: 17px; text-decoration: none;">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>

</aside>

<!-- ══════════════════════════ MAIN WRAPPER ══════════════════════════ -->
<div class="admin-main" id="adminMain">

    <!-- Topbar -->
    <header class="admin-topbar">
        <div class="topbar-left">
            <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()" title="Toggle Sidebar">
                <i class="bi bi-list"></i>
            </button>
            <nav class="topbar-breadcrumb">
                <span>VJN Admin</span>
                <i class="bi bi-chevron-right text-muted" style="font-size: 11px;"></i>
                <strong><?php echo e($breadcrumbTitle ?? ucfirst($activeNav)); ?></strong>
            </nav>
        </div>
        <div class="topbar-right">
            <a href="<?php echo url('admin/donations'); ?>" class="topbar-btn" title="Pending Donations">
                <i class="bi bi-bell"></i>
                <?php if ($pendingDonationsCount > 0): ?><span class="badge-dot"></span><?php endif; ?>
            </a>
            <a href="<?php echo url(''); ?>" target="_blank" class="topbar-view-site">
                <i class="bi bi-box-arrow-up-right"></i>
                <span class="d-none d-sm-inline">Live Site</span>
            </a>
            <div class="dropdown">
                <button class="btn btn-sm btn-light border d-flex align-items-center gap-2 rounded-pill px-3 py-1 dropdown-toggle" data-bs-toggle="dropdown">
                    <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 11px; font-weight: 700;">
                        <?php echo strtoupper(substr($currentUser['name'] ?? 'A', 0, 1)); ?>
                    </span>
                    <span class="small fw-semibold d-none d-md-inline"><?php echo e($currentUser['name'] ?? 'Admin'); ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-2">
                    <li><h6 class="dropdown-header small"><?php echo e($currentUser['email'] ?? 'admin@vjn.org'); ?></h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2" href="<?php echo url('admin/settings'); ?>"><i class="bi bi-gear me-2 text-muted"></i>Settings</a></li>
                    <li><a class="dropdown-item py-2 text-danger" href="<?php echo url('logout'); ?>"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Page Content Container Starts -->
    <main class="admin-content">
