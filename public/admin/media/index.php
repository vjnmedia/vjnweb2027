<?php
/**
 * VJN CMS — Central Media Library Dashboard
 * URL: /admin/media
 */

require_once dirname(dirname(dirname(__DIR__))) . '/config/config.php';
require_once APP_ROOT . '/repositories/MediaRepository.php';
require_once APP_ROOT . '/services/MediaUploadService.php';

requireEditor();

$pageTitle = "Media Library";

// Query parameters
$activeTab = $_GET['tab'] ?? 'all'; // 'all', 'image', 'document', 'video', 'audio', 'trash'
$currentFolder = isset($_GET['folder']) && $_GET['folder'] !== '' ? (int)$_GET['folder'] : null;
$search = trim($_GET['search'] ?? '');
$sort = trim($_GET['sort'] ?? 'newest');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 24;

$isTrash = ($activeTab === 'trash');
$typeFilter = ($activeTab !== 'all' && $activeTab !== 'trash') ? $activeTab : null;

// Fetch statistics
$stats = MediaRepository::getStatistics();
$folders = MediaRepository::getFolders();

// Fetch media items
$mediaItems = MediaRepository::getAll($page, $perPage, $typeFilter, $currentFolder, $search, $sort, $isTrash);
$totalItems = MediaRepository::getTotalCount($typeFilter, $currentFolder, $search, $isTrash);
$totalPages = max(1, (int)ceil($totalItems / $perPage));

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<div class="admin-wrapper py-4 bg-light min-vh-100">
    <div class="container-fluid px-lg-5">

        <!-- Page Header & Statistics -->
        <div class="row align-items-center mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1 small text-muted">
                        <li class="breadcrumb-item"><a href="<?php echo url('admin'); ?>" class="text-decoration-none">Admin</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Media Library</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-images text-primary"></i> Media Library
                </h1>
                <p class="text-muted small mb-0">Manage images, documents, and digital assets used across the VJN website.</p>
            </div>
            <div class="col-md-6 text-md-end d-flex flex-wrap justify-content-md-end gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-3 shadow-sm fw-medium" data-bs-toggle="modal" data-bs-target="#folderManagerModal">
                    <i class="bi bi-folder-plus me-1"></i> Manage Folders
                </button>
                <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold" style="background: var(--accent); border-color: var(--accent);" data-bs-toggle="modal" data-bs-target="#uploadModal">
                    <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Media
                </button>
            </div>
        </div>

        <!-- Real-Time Metrics Bar -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-primary">
                    <div class="small text-muted text-uppercase fw-bold">Total Files</div>
                    <div class="fs-4 fw-bold text-dark mt-1"><?php echo number_format($stats['total_files']); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-info">
                    <div class="small text-muted text-uppercase fw-bold">Images</div>
                    <div class="fs-4 fw-bold text-dark mt-1"><?php echo number_format($stats['images_count']); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-warning">
                    <div class="small text-muted text-uppercase fw-bold">Documents</div>
                    <div class="fs-4 fw-bold text-dark mt-1"><?php echo number_format($stats['documents_count']); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-danger">
                    <div class="small text-muted text-uppercase fw-bold">Videos</div>
                    <div class="fs-4 fw-bold text-dark mt-1"><?php echo number_format($stats['videos_count']); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-success">
                    <div class="small text-muted text-uppercase fw-bold">Audio</div>
                    <div class="fs-4 fw-bold text-dark mt-1"><?php echo number_format($stats['audio_count']); ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100 border-start border-4 border-secondary">
                    <div class="small text-muted text-uppercase fw-bold">Storage Used</div>
                    <div class="fs-4 fw-bold text-dark mt-1"><?php echo htmlspecialchars($stats['storage_used_formatted']); ?></div>
                </div>
            </div>
        </div>

        <!-- Main Media Card -->
        <div class="card border-0 shadow-sm rounded-3 bg-white overflow-hidden mb-4">
            
            <!-- Type Tabs Navigation -->
            <div class="border-bottom px-3 pt-3 bg-light d-flex align-items-center justify-content-between flex-wrap gap-2">
                <ul class="nav nav-tabs border-0 flex-nowrap overflow-auto" id="mediaTypeTabs" style="white-space: nowrap;">
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold <?php echo $activeTab === 'all' ? 'active bg-white border-bottom-0' : ''; ?>" href="<?php echo url('admin/media?tab=all' . ($currentFolder ? "&folder={$currentFolder}" : '')); ?>">
                            <i class="bi bi-grid-fill me-1 text-primary"></i> All Media
                            <span class="badge bg-light text-dark rounded-pill ms-1"><?php echo number_format($stats['total_files']); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold <?php echo $activeTab === 'image' ? 'active bg-white border-bottom-0' : ''; ?>" href="<?php echo url('admin/media?tab=image' . ($currentFolder ? "&folder={$currentFolder}" : '')); ?>">
                            <i class="bi bi-image me-1 text-info"></i> Images
                            <span class="badge bg-light text-dark rounded-pill ms-1"><?php echo number_format($stats['images_count']); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold <?php echo $activeTab === 'document' ? 'active bg-white border-bottom-0' : ''; ?>" href="<?php echo url('admin/media?tab=document' . ($currentFolder ? "&folder={$currentFolder}" : '')); ?>">
                            <i class="bi bi-file-earmark-pdf me-1 text-warning"></i> Documents
                            <span class="badge bg-light text-dark rounded-pill ms-1"><?php echo number_format($stats['documents_count']); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold <?php echo $activeTab === 'video' ? 'active bg-white border-bottom-0' : ''; ?>" href="<?php echo url('admin/media?tab=video' . ($currentFolder ? "&folder={$currentFolder}" : '')); ?>">
                            <i class="bi bi-film me-1 text-danger"></i> Videos
                            <span class="badge bg-light text-dark rounded-pill ms-1"><?php echo number_format($stats['videos_count']); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-semibold <?php echo $activeTab === 'audio' ? 'active bg-white border-bottom-0' : ''; ?>" href="<?php echo url('admin/media?tab=audio' . ($currentFolder ? "&folder={$currentFolder}" : '')); ?>">
                            <i class="bi bi-music-note-beamed me-1 text-success"></i> Audio
                            <span class="badge bg-light text-dark rounded-pill ms-1"><?php echo number_format($stats['audio_count']); ?></span>
                        </a>
                    </li>
                    <li class="nav-item ms-auto">
                        <a class="nav-link text-danger fw-semibold <?php echo $activeTab === 'trash' ? 'active bg-white border-bottom-0 text-danger' : ''; ?>" href="<?php echo url('admin/media?tab=trash'); ?>">
                            <i class="bi bi-trash3 me-1"></i> Trash
                            <?php if ($stats['trash_count'] > 0): ?>
                                <span class="badge bg-danger rounded-pill ms-1"><?php echo number_format($stats['trash_count']); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Toolbar & Filter Controls -->
            <div class="p-3 border-bottom bg-white">
                <form method="GET" action="<?php echo url('admin/media'); ?>" id="filterForm" class="row g-2 align-items-center">
                    <input type="hidden" name="tab" value="<?php echo htmlspecialchars($activeTab); ?>">

                    <!-- Search Input -->
                    <div class="col-12 col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" id="mediaSearchInput" class="form-control form-control-sm border-start-0" placeholder="Search by title, filename, alt text..." value="<?php echo htmlspecialchars($search); ?>">
                            <?php if (!empty($search)): ?>
                                <a href="<?php echo url('admin/media?tab=' . $activeTab . ($currentFolder ? "&folder={$currentFolder}" : '')); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Folder Filter -->
                    <div class="col-6 col-md-3">
                        <select name="folder" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Folders</option>
                            <?php foreach ($folders as $f): ?>
                                <option value="<?php echo $f['id']; ?>" <?php echo $currentFolder === (int)$f['id'] ? 'selected' : ''; ?>>
                                    📁 <?php echo htmlspecialchars($f['name']); ?> (<?php echo (int)$f['media_count']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Sort Filter -->
                    <div class="col-6 col-md-3">
                        <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Sort: Newest First</option>
                            <option value="oldest" <?php echo $sort === 'oldest' ? 'selected' : ''; ?>>Sort: Oldest First</option>
                            <option value="name_asc" <?php echo $sort === 'name_asc' ? 'selected' : ''; ?>>Sort: Name (A-Z)</option>
                            <option value="name_desc" <?php echo $sort === 'name_desc' ? 'selected' : ''; ?>>Sort: Name (Z-A)</option>
                            <option value="size_desc" <?php echo $sort === 'size_desc' ? 'selected' : ''; ?>>Sort: Largest Size</option>
                            <option value="size_asc" <?php echo $sort === 'size_asc' ? 'selected' : ''; ?>>Sort: Smallest Size</option>
                        </select>
                    </div>

                    <!-- Grid / List Switcher -->
                    <div class="col-12 col-md-2 text-md-end d-flex justify-content-end align-items-center gap-1">
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-outline-secondary active" id="btnViewGrid" title="Grid View" onclick="setViewMode('grid')">
                                <i class="bi bi-grid-3x3-gap-fill"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="btnViewList" title="List View" onclick="setViewMode('list')">
                                <i class="bi bi-list-ul"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Bulk Action Toolbar (Appears when items are selected) -->
            <div id="bulkActionBar" class="p-2 px-3 bg-dark text-white d-none align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2 small">
                    <span class="badge bg-primary" id="selectedCountBadge">0</span> items selected
                </div>
                <div class="d-flex align-items-center gap-2">
                    <select id="bulkFolderSelect" class="form-select form-select-sm bg-secondary text-white border-0" style="width: auto;">
                        <option value="">Move to Folder...</option>
                        <?php foreach ($folders as $f): ?>
                            <option value="<?php echo $f['id']; ?>"><?php echo htmlspecialchars($f['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" class="btn btn-sm btn-outline-light" onclick="applyBulkMove()">
                        <i class="bi bi-folder-symlink me-1"></i> Move
                    </button>
                    <?php if ($isTrash): ?>
                        <button type="button" class="btn btn-sm btn-danger" onclick="applyBulkDelete(true)">
                            <i class="bi bi-trash3-fill me-1"></i> Delete Permanently
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn btn-sm btn-warning text-dark" onclick="applyBulkDelete(false)">
                            <i class="bi bi-trash3 me-1"></i> Move to Trash
                        </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-sm btn-link text-white-50 p-0 ms-2" onclick="deselectAllMedia()">Cancel</button>
                </div>
            </div>

            <!-- Media Content Area -->
            <div class="p-4" id="mediaContainer">
                
                <?php if (empty($mediaItems)): ?>
                    <!-- Empty State -->
                    <div class="text-center py-5">
                        <div class="rounded-circle bg-light d-inline-flex p-4 mb-3 text-muted">
                            <i class="bi bi-images fs-1 text-primary"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-1">
                            <?php echo $isTrash ? 'Trash is empty' : 'Your Media Library is empty'; ?>
                        </h4>
                        <p class="text-muted small mb-3 max-w-md mx-auto" style="max-width: 420px;">
                            <?php echo $isTrash ? 'No deleted files found in the trash.' : 'Upload images, documents, and other digital assets to use across the VJN website.'; ?>
                        </p>
                        <?php if (!$isTrash): ?>
                            <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" style="background: var(--accent); border-color: var(--accent);" data-bs-toggle="modal" data-bs-target="#uploadModal">
                                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Media
                            </button>
                        <?php endif; ?>
                    </div>
                <?php else: ?>

                    <!-- 1. GRID VIEW -->
                    <div id="mediaGridView" class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-6 g-3">
                        <?php foreach ($mediaItems as $item): ?>
                            <?php
                            $isImg = ($item['file_type'] === 'image');
                            $isPdf = ($item['extension'] === 'pdf');
                            $isVideo = ($item['file_type'] === 'video');
                            $isAudio = ($item['file_type'] === 'audio');
                            $thumbUrl = $item['thumbnail_url'] ?: $item['file_url'];
                            ?>
                            <div class="col media-card-wrapper" data-media-id="<?php echo $item['id']; ?>">
                                <div class="card h-100 border border-light shadow-sm rounded-3 overflow-hidden position-relative media-grid-card">
                                    
                                    <!-- Selection Checkbox -->
                                    <div class="position-absolute top-0 start-0 p-2 z-2">
                                        <input class="form-check-input media-checkbox shadow-sm" type="checkbox" value="<?php echo $item['id']; ?>" onchange="updateBulkBar()">
                                    </div>

                                    <!-- Media Preview Frame -->
                                    <div class="ratio ratio-1x1 bg-light d-flex align-items-center justify-content-center cursor-pointer overflow-hidden" onclick="openMediaDetails(<?php echo $item['id']; ?>)">
                                        <?php if ($isImg): ?>
                                            <img src="<?php echo htmlspecialchars($thumbUrl); ?>" alt="<?php echo htmlspecialchars($item['alt_text'] ?: $item['title']); ?>" class="w-100 h-100 object-fit-cover transition-scale" loading="lazy">
                                        <?php elseif ($isPdf): ?>
                                            <div class="text-center p-3">
                                                <i class="bi bi-file-earmark-pdf-fill text-danger display-4"></i>
                                                <div class="badge bg-danger text-white mt-1">PDF</div>
                                            </div>
                                        <?php elseif ($isVideo): ?>
                                            <div class="text-center p-3">
                                                <i class="bi bi-camera-reels-fill text-danger display-4"></i>
                                                <div class="badge bg-dark text-white mt-1">VIDEO</div>
                                            </div>
                                        <?php elseif ($isAudio): ?>
                                            <div class="text-center p-3">
                                                <i class="bi bi-music-note-beamed text-success display-4"></i>
                                                <div class="badge bg-success text-white mt-1">AUDIO</div>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-center p-3">
                                                <i class="bi bi-file-earmark-text text-secondary display-4"></i>
                                                <div class="badge bg-secondary text-white mt-1"><?php echo strtoupper($item['extension']); ?></div>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Card Info Body -->
                                    <div class="p-2 d-flex flex-column justify-content-between bg-white border-top">
                                        <div class="fw-semibold text-truncate small text-dark mb-1" title="<?php echo htmlspecialchars($item['title'] ?: $item['original_name']); ?>">
                                            <?php echo htmlspecialchars($item['title'] ?: $item['original_name']); ?>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between text-muted" style="font-size: 0.75rem;">
                                            <span class="text-uppercase fw-bold"><?php echo htmlspecialchars($item['extension']); ?></span>
                                            <span><?php echo MediaRepository::formatBytes((int)$item['file_size']); ?></span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- 2. LIST VIEW (Hidden by default, switched via JS) -->
                    <div id="mediaListView" class="table-responsive d-none">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th style="width: 40px;">
                                        <input class="form-check-input" type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)">
                                    </th>
                                    <th style="width: 70px;">Asset</th>
                                    <th>Title / Original Name</th>
                                    <th>Folder</th>
                                    <th>Type / Size</th>
                                    <th>Uploaded</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mediaItems as $item): ?>
                                    <tr data-media-id="<?php echo $item['id']; ?>">
                                        <td>
                                            <input class="form-check-input media-checkbox" type="checkbox" value="<?php echo $item['id']; ?>" onchange="updateBulkBar()">
                                        </td>
                                        <td>
                                            <div class="ratio ratio-1x1 rounded-2 overflow-hidden bg-light border cursor-pointer" style="width: 48px; height: 48px;" onclick="openMediaDetails(<?php echo $item['id']; ?>)">
                                                <?php if ($item['file_type'] === 'image'): ?>
                                                    <img src="<?php echo htmlspecialchars($item['thumbnail_url'] ?: $item['file_url']); ?>" alt="" class="w-100 h-100 object-fit-cover">
                                                <?php elseif ($item['extension'] === 'pdf'): ?>
                                                    <div class="d-flex align-items-center justify-content-center h-100"><i class="bi bi-file-earmark-pdf-fill text-danger fs-4"></i></div>
                                                <?php else: ?>
                                                    <div class="d-flex align-items-center justify-content-center h-100"><i class="bi bi-file-earmark text-secondary fs-4"></i></div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark cursor-pointer" onclick="openMediaDetails(<?php echo $item['id']; ?>)">
                                                <?php echo htmlspecialchars($item['title'] ?: $item['original_name']); ?>
                                            </div>
                                            <div class="small text-muted font-monospace" style="font-size: 0.75rem;">
                                                <?php echo htmlspecialchars($item['original_name']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if (!empty($item['folder_name'])): ?>
                                                <span class="badge rounded-pill bg-light text-dark border">
                                                    📁 <?php echo htmlspecialchars($item['folder_name']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary text-uppercase"><?php echo htmlspecialchars($item['extension']); ?></span>
                                            <span class="small text-muted ms-1"><?php echo MediaRepository::formatBytes((int)$item['file_size']); ?></span>
                                        </td>
                                        <td class="small text-muted">
                                            <?php echo date('M d, Y', strtotime($item['created_at'])); ?>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3" onclick="openMediaDetails(<?php echo $item['id']; ?>)">
                                                <i class="bi bi-eye me-1"></i> Inspect
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-4 border-top mt-4">
                            <span class="text-muted small">
                                Showing <strong><?php echo number_format(count($mediaItems)); ?></strong> of <strong><?php echo number_format($totalItems); ?></strong> assets
                            </span>
                            <nav aria-label="Media pagination">
                                <ul class="pagination pagination-sm mb-0">
                                    <?php if ($page > 1): ?>
                                        <li class="page-item"><a class="page-link" href="<?php echo url('admin/media?page=' . ($page - 1) . '&tab=' . $activeTab . ($currentFolder ? "&folder={$currentFolder}" : '') . ($search ? "&search=" . urlencode($search) : '') . '&sort=' . $sort); ?>">Previous</a></li>
                                    <?php endif; ?>

                                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                            <a class="page-link" href="<?php echo url('admin/media?page=' . $i . '&tab=' . $activeTab . ($currentFolder ? "&folder={$currentFolder}" : '') . ($search ? "&search=" . urlencode($search) : '') . '&sort=' . $sort); ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>

                                    <?php if ($page < $totalPages): ?>
                                        <li class="page-item"><a class="page-link" href="<?php echo url('admin/media?page=' . ($page + 1) . '&tab=' . $activeTab . ($currentFolder ? "&folder={$currentFolder}" : '') . ($search ? "&search=" . urlencode($search) : '') . '&sort=' . $sort); ?>">Next</a></li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        </div>
                    <?php endif; ?>

                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- ============================================================================ -->
<!-- 1. UPLOAD MEDIA MODAL (Drag & Drop + AJAX Progress) -->
<!-- ============================================================================ -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-light border-0 py-3 px-4">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="uploadModalLabel">
                    <i class="bi bi-cloud-arrow-up-fill text-primary"></i> Upload Media Assets
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                <!-- Destination Folder Select -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Target Destination Folder</label>
                    <select id="uploadFolderSelect" class="form-select">
                        <option value="">General (Root Library)</option>
                        <?php foreach ($folders as $f): ?>
                            <option value="<?php echo $f['id']; ?>" <?php echo $currentFolder === (int)$f['id'] ? 'selected' : ''; ?>>
                                📁 <?php echo htmlspecialchars($f['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Drag & Drop Dropzone -->
                <div id="mediaDropzone" class="border border-2 border-dashed rounded-3 p-5 text-center bg-light cursor-pointer transition-all">
                    <input type="file" id="mediaFileInput" multiple class="d-none" accept="image/*,application/pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,video/mp4,video/webm,audio/mpeg,audio/wav,audio/mp4">
                    <div class="rounded-circle bg-white shadow-sm d-inline-flex p-3 mb-3 text-primary">
                        <i class="bi bi-cloud-upload display-6"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">Drag and drop files here</h5>
                    <p class="text-muted small mb-3">or browse from your device</p>
                    <button type="button" class="btn btn-outline-primary rounded-pill px-4 fw-semibold" onclick="document.getElementById('mediaFileInput').click()">
                        <i class="bi bi-folder2-open me-1"></i> Browse Files
                    </button>
                    <div class="text-muted small mt-3" style="font-size: 0.75rem;">
                        Supported: JPG, PNG, WebP, GIF, PDF, DOC, DOCX, XLS, MP4, MP3 (Max: Images 10MB, Docs 25MB)
                    </div>
                </div>

                <!-- Live Upload Progress Queue -->
                <div id="uploadProgressQueue" class="mt-4 d-none">
                    <h6 class="fw-bold text-dark small mb-2"><i class="bi bi-arrow-repeat me-1"></i> Upload Queue</h6>
                    <div id="uploadQueueList" class="d-flex flex-column gap-2" style="max-height: 220px; overflow-y: auto;">
                        <!-- Items dynamically injected via JS -->
                    </div>
                </div>

            </div>
            <div class="modal-footer border-0 bg-light py-3 px-4">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================================ -->
<!-- 2. MEDIA DETAILS OFFCANVAS / DRAWER -->
<!-- ============================================================================ -->
<div class="offcanvas offcanvas-end border-0 shadow-lg" tabindex="-1" id="mediaDetailsDrawer" style="width: 520px;">
    <div class="offcanvas-header bg-light border-bottom py-3 px-4">
        <h5 class="offcanvas-title fw-bold text-dark d-flex align-items-center gap-2">
            <i class="bi bi-info-circle-fill text-primary"></i> Media Inspector
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-4" id="mediaDetailsBody">
        <!-- Content loaded dynamically via AJAX -->
        <div class="text-center py-5 text-muted">
            <div class="spinner-border text-primary mb-2" role="status"></div>
            <div>Loading media metadata...</div>
        </div>
    </div>
</div>

<!-- ============================================================================ -->
<!-- 3. FOLDER MANAGER MODAL -->
<!-- ============================================================================ -->
<div class="modal fade" id="folderManagerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-light border-0 py-3 px-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-folder-fill text-primary me-2"></i>Manage Folders</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Create Folder Form -->
                <form id="createFolderForm" class="mb-4 p-3 bg-light rounded-3 border">
                    <h6 class="fw-bold text-dark small mb-2"><i class="bi bi-plus-circle me-1"></i> Create New Folder</h6>
                    <div class="input-group input-group-sm mb-2">
                        <input type="text" id="newFolderName" class="form-control" placeholder="Folder name..." required>
                        <input type="color" id="newFolderColor" class="form-control form-control-color" value="#0d47a1" title="Choose folder color">
                        <button type="submit" class="btn btn-primary fw-semibold"><i class="bi bi-check-lg"></i> Create</button>
                    </div>
                </form>

                <!-- Existing Folders List -->
                <h6 class="fw-bold text-dark small mb-2">Existing Folders</h6>
                <div class="list-group list-group-flush border rounded-3 overflow-hidden">
                    <?php foreach ($folders as $f): ?>
                        <div class="list-group-item d-flex align-items-center justify-content-between py-2 px-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-folder-fill fs-5" style="color: <?php echo htmlspecialchars($f['color'] ?: '#0d47a1'); ?>;"></i>
                                <span class="fw-medium text-dark"><?php echo htmlspecialchars($f['name']); ?></span>
                                <span class="badge bg-light text-muted border rounded-pill"><?php echo (int)$f['media_count']; ?> assets</span>
                            </div>
                            <div>
                                <?php if ((int)$f['media_count'] === 0): ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger border-0 p-1" onclick="deleteFolder(<?php echo $f['id']; ?>)" title="Delete Empty Folder">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================================ -->
<!-- 4. DELETE PROTECTION / USAGE WARNING MODAL -->
<!-- ============================================================================ -->
<div class="modal fade" id="deleteUsageWarningModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-danger text-white border-0 py-3 px-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Active Usage Warning</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-warning border-0 rounded-3 small mb-3">
                    <strong id="warningUsageCount">This media file is currently in use.</strong> Deleting it may result in broken images or missing documents on live public pages.
                </div>
                <h6 class="fw-bold text-dark small mb-2">Referenced in the following modules:</h6>
                <div id="usageListContainer" class="list-group list-group-flush border rounded-3 mb-3" style="max-height: 180px; overflow-y: auto;">
                    <!-- Dynamically populated via JS -->
                </div>
                <p class="text-muted small mb-0">Are you sure you want to proceed?</p>
            </div>
            <div class="modal-footer border-0 bg-light py-3 px-4">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="btnConfirmDeleteAnyway" class="btn btn-danger rounded-pill px-4 fw-semibold">Delete Anyway</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Feedback Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
    <div id="mediaToast" class="toast align-items-center text-white bg-dark border-0 rounded-3 shadow" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center gap-2" id="mediaToastMessage">
                <i class="bi bi-check-circle-fill text-success fs-5"></i> Notification message
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Page Custom Styles -->
<style>
.cursor-pointer { cursor: pointer; }
.transition-all { transition: all 0.2s ease-in-out; }
.transition-scale { transition: transform 0.25s ease; }
.media-grid-card:hover .transition-scale { transform: scale(1.05); }
.media-grid-card:hover { border-color: var(--accent) !important; }
#mediaDropzone.dragover { background-color: #e0f2fe !important; border-color: #0284c7 !important; }
.object-fit-cover { object-fit: cover; }
</style>

<!-- JavaScript Application Logic -->
<script>
const CSRF_TOKEN = '<?php echo generateCsrfToken(); ?>';
const API_BASE = '<?php echo url('api/media'); ?>';

// Initialize View Mode from LocalStorage
function initViewMode() {
    const saved = localStorage.getItem('vjn_media_view_mode') || 'grid';
    setViewMode(saved);
}

function setViewMode(mode) {
    const grid = document.getElementById('mediaGridView');
    const list = document.getElementById('mediaListView');
    const btnGrid = document.getElementById('btnViewGrid');
    const btnList = document.getElementById('btnViewList');

    if (!grid || !list) return;

    if (mode === 'list') {
        grid.classList.add('d-none');
        list.classList.remove('d-none');
        btnGrid.classList.remove('active');
        btnList.classList.add('active');
    } else {
        list.classList.add('d-none');
        grid.classList.remove('d-none');
        btnList.classList.remove('active');
        btnGrid.classList.add('active');
    }
    localStorage.setItem('vjn_media_view_mode', mode);
}

// Toast helper
function showToast(msg, isSuccess = true) {
    const toastEl = document.getElementById('mediaToast');
    const msgEl = document.getElementById('mediaToastMessage');
    msgEl.innerHTML = `<i class="bi bi-${isSuccess ? 'check-circle-fill text-success' : 'exclamation-triangle-fill text-danger'} fs-5"></i> ${msg}`;
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}

// Bulk Selection Handling
function updateBulkBar() {
    const checkboxes = document.querySelectorAll('.media-checkbox:checked');
    const bar = document.getElementById('bulkActionBar');
    const countBadge = document.getElementById('selectedCountBadge');
    
    if (checkboxes.length > 0) {
        bar.classList.remove('d-none');
        bar.classList.add('d-flex');
        countBadge.textContent = checkboxes.length;
    } else {
        bar.classList.add('d-none');
        bar.classList.remove('d-flex');
    }
}

function toggleSelectAll(masterCheckbox) {
    const checkboxes = document.querySelectorAll('.media-checkbox');
    checkboxes.forEach(cb => cb.checked = masterCheckbox.checked);
    updateBulkBar();
}

function deselectAllMedia() {
    const checkboxes = document.querySelectorAll('.media-checkbox');
    checkboxes.forEach(cb => cb.checked = false);
    const master = document.getElementById('selectAllCheckbox');
    if (master) master.checked = false;
    updateBulkBar();
}

// Drag & Drop Upload
const dropzone = document.getElementById('mediaDropzone');
const fileInput = document.getElementById('mediaFileInput');

if (dropzone && fileInput) {
    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('dragover');
        }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('dragover');
        }, false);
    });

    dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        if (files.length) {
            handleUploadFiles(files);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
            handleUploadFiles(e.target.files);
        }
    });
}

function handleUploadFiles(files) {
    const folderId = document.getElementById('uploadFolderSelect').value;
    const queue = document.getElementById('uploadProgressQueue');
    const queueList = document.getElementById('uploadQueueList');

    queue.classList.remove('d-none');

    Array.from(files).forEach((file, index) => {
        const itemRow = document.createElement('div');
        itemRow.className = 'p-2 bg-white border rounded-2 d-flex align-items-center justify-content-between gap-3';
        itemRow.innerHTML = `
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <i class="bi bi-file-earmark fs-5 text-primary"></i>
                <div class="text-truncate small fw-medium text-dark" style="max-width: 220px;">${file.name}</div>
            </div>
            <div class="flex-grow-1 mx-2" style="max-width: 160px;">
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" id="pb-${index}" style="width: 0%;"></div>
                </div>
            </div>
            <div id="status-${index}" class="small text-muted" style="min-width: 60px; text-align: right;">0%</div>
        `;
        queueList.appendChild(itemRow);

        // Perform AJAX upload via FormData
        const formData = new FormData();
        formData.append('file', file);
        formData.append('csrf_token', CSRF_TOKEN);
        if (folderId) formData.append('folder_id', folderId);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', `${API_BASE}/upload.php`, true);

        xhr.upload.onprogress = (e) => {
            if (e.lengthComputable) {
                const percent = Math.round((e.loaded / e.total) * 100);
                document.getElementById(`pb-${index}`).style.width = percent + '%';
                document.getElementById(`status-${index}`).textContent = percent + '%';
            }
        };

        xhr.onload = () => {
            const pb = document.getElementById(`pb-${index}`);
            const st = document.getElementById(`status-${index}`);
            try {
                const res = JSON.parse(xhr.responseText);
                if (xhr.status === 200 && res.success) {
                    pb.classList.remove('progress-bar-animated', 'bg-primary');
                    pb.classList.add('bg-success');
                    pb.style.width = '100%';
                    st.innerHTML = '<span class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> Done</span>';
                    showToast(`Uploaded: ${file.name}`);
                    setTimeout(() => window.location.reload(), 1200);
                } else if (xhr.status === 409) {
                    pb.classList.add('bg-warning');
                    st.innerHTML = '<span class="text-warning fw-bold"><i class="bi bi-exclamation-circle-fill"></i> Duplicate</span>';
                    showToast(`Duplicate: ${file.name} already exists`, false);
                } else {
                    pb.classList.add('bg-danger');
                    st.innerHTML = '<span class="text-danger fw-bold"><i class="bi bi-x-circle-fill"></i> Failed</span>';
                    showToast(res.error || 'Upload error', false);
                }
            } catch (err) {
                pb.classList.add('bg-danger');
                st.innerHTML = '<span class="text-danger">Error</span>';
            }
        };

        xhr.onerror = () => {
            document.getElementById(`pb-${index}`).classList.add('bg-danger');
            document.getElementById(`status-${index}`).innerHTML = '<span class="text-danger">Network Error</span>';
        };

        xhr.send(formData);
    });
}

// Media Details Inspector Drawer
function openMediaDetails(mediaId) {
    const drawerEl = document.getElementById('mediaDetailsDrawer');
    const drawer = new bootstrap.Offcanvas(drawerEl);
    const body = document.getElementById('mediaDetailsBody');

    body.innerHTML = `
        <div class="text-center py-5 text-muted">
            <div class="spinner-border text-primary mb-2" role="status"></div>
            <div>Loading media metadata...</div>
        </div>
    `;
    drawer.show();

    fetch(`${API_BASE}/details.php?id=${mediaId}`)
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                body.innerHTML = `<div class="alert alert-danger">${data.error || 'Failed to load details'}</div>`;
                return;
            }

            const m = data.media;
            const usages = data.usage || [];
            const isImg = (m.file_type === 'image');
            const isVideo = (m.file_type === 'video');
            const isAudio = (m.file_type === 'audio');
            const isPdf = (m.extension === 'pdf');

            let previewHtml = '';
            if (isImg) {
                previewHtml = `
                    <div class="rounded-3 overflow-hidden border bg-light mb-3 text-center">
                        <img src="${m.file_url}" class="img-fluid" style="max-height: 240px; object-fit: contain;" alt="${m.alt_text || ''}">
                    </div>
                `;
            } else if (isVideo) {
                previewHtml = `
                    <div class="rounded-3 overflow-hidden border bg-dark mb-3">
                        <video src="${m.file_url}" controls preload="metadata" class="w-100" style="max-height: 240px;"></video>
                    </div>
                `;
            } else if (isAudio) {
                previewHtml = `
                    <div class="p-3 rounded-3 border bg-light mb-3 text-center">
                        <i class="bi bi-music-note-beamed text-success display-4 mb-2 d-block"></i>
                        <audio src="${m.file_url}" controls class="w-100"></audio>
                    </div>
                `;
            } else {
                previewHtml = `
                    <div class="p-4 rounded-3 border bg-light mb-3 text-center">
                        <i class="bi bi-file-earmark-pdf-fill text-danger display-3 mb-2 d-block"></i>
                        <span class="badge bg-danger text-uppercase">${m.extension}</span>
                    </div>
                `;
            }

            // Usage List HTML
            let usageHtml = '';
            if (usages.length > 0) {
                usageHtml = `
                    <div class="mb-3 p-3 bg-light rounded-3 border">
                        <div class="small fw-bold text-dark mb-2 d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-link-45deg me-1 text-primary"></i> Used in ${usages.length} places:</span>
                        </div>
                        <div class="list-group list-group-flush border rounded-2 bg-white small" style="max-height: 140px; overflow-y: auto;">
                            ${usages.map(u => `
                                <a href="${u.url}" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-2 px-3 text-decoration-none">
                                    <div class="overflow-hidden me-2">
                                        <span class="badge bg-dark text-white rounded-pill px-2 py-1 me-1">${u.module}</span>
                                        <span class="text-dark fw-medium">${u.title}</span>
                                    </div>
                                    <i class="bi bi-box-arrow-up-right text-muted" style="font-size: 0.8rem;"></i>
                                </a>
                            `).join('')}
                        </div>
                    </div>
                `;
            } else {
                usageHtml = `
                    <div class="mb-3 p-2 px-3 bg-light rounded-3 border small text-muted">
                        <i class="bi bi-info-circle me-1"></i> This media asset is currently not referenced in active content.
                    </div>
                `;
            }

            body.innerHTML = `
                ${previewHtml}

                <!-- Quick Action Buttons -->
                <div class="d-flex gap-2 mb-3">
                    <button type="button" class="btn btn-sm btn-outline-dark rounded-pill flex-grow-1" onclick="copyToClipboard('${m.file_url}')">
                        <i class="bi bi-clipboard me-1"></i> Copy Public URL
                    </button>
                    <a href="${m.file_url}" download class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-download"></i>
                    </a>
                </div>

                <!-- Technical Metadata Table -->
                <div class="table-responsive mb-3">
                    <table class="table table-sm table-borderless small mb-0">
                        <tr><td class="text-muted" style="width: 110px;">Filename:</td><td class="text-dark font-monospace text-truncate" style="max-width: 260px;" title="${m.original_name}">${m.original_name}</td></tr>
                        <tr><td class="text-muted">Type / Size:</td><td class="text-dark">${m.file_type.toUpperCase()} · ${m.formatted_size}</td></tr>
                        ${m.width ? `<tr><td class="text-muted">Dimensions:</td><td class="text-dark">${m.width} × ${m.height} px</td></tr>` : ''}
                        <tr><td class="text-muted">Uploaded:</td><td class="text-dark">${m.formatted_date}</td></tr>
                    </table>
                </div>

                ${usageHtml}

                <!-- Editable Metadata Form -->
                <form id="mediaMetadataForm" onsubmit="saveMediaMetadata(event, ${m.id})">
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Human-Readable Title</label>
                        <input type="text" name="title" class="form-control form-control-sm" value="${escapeHtml(m.title || '')}" placeholder="Descriptive title...">
                    </div>

                    ${isImg ? `
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-dark">Alt Text (Accessibility)</label>
                            <input type="text" name="alt_text" class="form-control form-control-sm" value="${escapeHtml(m.alt_text || '')}" placeholder="Describe image for screen readers...">
                            <div class="form-text small" style="font-size: 0.75rem;">Describe the visual content for users with screen readers.</div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-dark">Caption</label>
                            <textarea name="caption" class="form-control form-control-sm" rows="2" placeholder="Optional editorial caption...">${escapeHtml(m.caption || '')}</textarea>
                        </div>
                    ` : ''}

                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark">Internal Description</label>
                        <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Context or usage notes...">${escapeHtml(m.description || '')}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">Folder Assignment</label>
                        <select name="folder_id" class="form-select form-select-sm">
                            <option value="">General (Root Library)</option>
                            <?php foreach ($folders as $f): ?>
                                <option value="<?php echo $f['id']; ?>" ${m.folder_id == <?php echo $f['id']; ?> ? 'selected' : ''}>
                                    📁 <?php echo htmlspecialchars($f['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        ${m.deleted_at ? `
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" onclick="restoreMedia(${m.id})">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                            </button>
                            <button type="button" class="btn btn-sm btn-danger rounded-pill px-3" onclick="promptDeleteMedia(${m.id}, true, ${usages.length})">
                                <i class="bi bi-trash3-fill me-1"></i> Delete Forever
                            </button>
                        ` : `
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="promptDeleteMedia(${m.id}, false, ${usages.length})">
                                <i class="bi bi-trash3 me-1"></i> Trash
                            </button>
                            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold" style="background: var(--accent); border-color: var(--accent);">
                                <i class="bi bi-save me-1"></i> Save Changes
                            </button>
                        `}
                    </div>
                </form>
            `;
        })
        .catch(err => {
            body.innerHTML = `<div class="alert alert-danger">Error fetching metadata: ${err.message}</div>`;
        });
}

// Copy URL to Clipboard
function copyToClipboard(text) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => showToast('URL copied to clipboard!'));
    } else {
        const temp = document.createElement('input');
        temp.value = text;
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
        showToast('URL copied to clipboard!');
    }
}

// Save Metadata
function saveMediaMetadata(e, id) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    formData.append('id', id);
    formData.append('csrf_token', CSRF_TOKEN);

    fetch(`${API_BASE}/update.php`, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            showToast('Metadata updated successfully.');
            setTimeout(() => window.location.reload(), 800);
        } else {
            showToast(res.error || 'Failed to save changes', false);
        }
    });
}

// Delete / Trash with Usage Protection
function promptDeleteMedia(id, force = false, usageCount = 0) {
    if (usageCount > 0) {
        // Show usage warning modal
        fetch(`${API_BASE}/details.php?id=${id}`)
            .then(r => r.json())
            .then(data => {
                const modalEl = document.getElementById('deleteUsageWarningModal');
                const listEl = document.getElementById('usageListContainer');
                const warnCount = document.getElementById('warningUsageCount');
                const btnConfirm = document.getElementById('btnConfirmDeleteAnyway');

                warnCount.textContent = `This media file is currently in use across ${data.usage.length} places.`;
                listEl.innerHTML = data.usage.map(u => `
                    <div class="list-group-item py-2 px-3 small">
                        <strong>${u.module}:</strong> ${u.title}
                    </div>
                `).join('');

                btnConfirm.onclick = () => {
                    executeDelete(id, force);
                    bootstrap.Modal.getInstance(modalEl).hide();
                };

                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            });
    } else {
        if (confirm(force ? 'Permanently delete this file? This cannot be undone.' : 'Move this media asset to Trash?')) {
            executeDelete(id, force);
        }
    }
}

function executeDelete(id, force = false) {
    const formData = new FormData();
    formData.append('action', force ? 'force_delete' : 'trash');
    formData.append('id', id);
    formData.append('csrf_token', CSRF_TOKEN);

    fetch(`${API_BASE}/delete.php`, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            showToast(res.message);
            setTimeout(() => window.location.reload(), 600);
        } else {
            showToast(res.error || 'Delete failed', false);
        }
    });
}

function restoreMedia(id) {
    const formData = new FormData();
    formData.append('action', 'restore');
    formData.append('id', id);
    formData.append('csrf_token', CSRF_TOKEN);

    fetch(`${API_BASE}/delete.php`, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            showToast('Media restored from Trash.');
            setTimeout(() => window.location.reload(), 600);
        } else {
            showToast(res.error || 'Restore failed', false);
        }
    });
}

// Bulk Actions
function applyBulkMove() {
    const folderId = document.getElementById('bulkFolderSelect').value;
    const checkboxes = document.querySelectorAll('.media-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);

    if (!ids.length) return;

    const formData = new FormData();
    formData.append('action', 'bulk_move');
    ids.forEach(id => formData.append('ids[]', id));
    formData.append('folder_id', folderId);
    formData.append('csrf_token', CSRF_TOKEN);

    fetch(`${API_BASE}/delete.php`, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        showToast(res.message);
        setTimeout(() => window.location.reload(), 800);
    });
}

function applyBulkDelete(force = false) {
    const checkboxes = document.querySelectorAll('.media-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);

    if (!ids.length) return;
    if (!confirm(force ? `Permanently delete ${ids.length} selected assets?` : `Move ${ids.length} assets to Trash?`)) return;

    const formData = new FormData();
    formData.append('action', force ? 'bulk_force_delete' : 'bulk_trash');
    ids.forEach(id => formData.append('ids[]', id));
    formData.append('csrf_token', CSRF_TOKEN);

    fetch(`${API_BASE}/delete.php`, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        showToast(res.message);
        setTimeout(() => window.location.reload(), 800);
    });
}

// Folder Management Form
const folderForm = document.getElementById('createFolderForm');
if (folderForm) {
    folderForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('newFolderName').value;
        const color = document.getElementById('newFolderColor').value;

        const formData = new FormData();
        formData.append('action', 'create');
        formData.append('name', name);
        formData.append('color', color);
        formData.append('csrf_token', CSRF_TOKEN);

        fetch(`${API_BASE}/folders.php`, {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                showToast(`Folder "${name}" created!`);
                setTimeout(() => window.location.reload(), 800);
            } else {
                showToast(res.error || 'Failed to create folder', false);
            }
        });
    });
}

function deleteFolder(id) {
    if (!confirm('Delete this empty folder?')) return;
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);
    formData.append('csrf_token', CSRF_TOKEN);

    fetch(`${API_BASE}/folders.php`, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            showToast('Folder deleted.');
            setTimeout(() => window.location.reload(), 800);
        } else {
            showToast(res.error || 'Delete failed', false);
        }
    });
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

document.addEventListener('DOMContentLoaded', initViewMode);
</script>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
