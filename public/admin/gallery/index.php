<?php
/**
 * Admin Gallery CMS — Album Management Overview
 * Provides album curation, status filtering, cover previews, and direct photo manager access.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

require_once APP_ROOT . '/repositories/GalleryRepository.php';

$pageTitle = 'Gallery Albums | VJN Admin';
$activeNav = 'gallery';

$flashMessage = '';
$flashType = 'success';

// Handle Album Deletion (POST or GET with CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_album') {
    $token = $_POST['csrf_token'] ?? '';
    if (!validateCsrfToken($token)) {
        $flashMessage = 'CSRF validation failed. Please try again.';
        $flashType = 'danger';
    } else {
        $delId = (int)($_POST['album_id'] ?? 0);
        if ($delId > 0) {
            if (GalleryRepository::deleteAlbum($delId, currentUserId())) {
                $flashMessage = 'Album deleted successfully. (All media assets in the Media Library remain safe and intact.)';
                $flashType = 'success';
            } else {
                $flashMessage = 'Could not delete album.';
                $flashType = 'danger';
            }
        }
    }
}

// Filters & Pagination
$statusFilter = isset($_GET['status']) ? trim($_GET['status']) : 'all';
$categoryFilter = isset($_GET['category']) ? trim($_GET['category']) : 'all';
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$sortOrder = isset($_GET['sort']) ? trim($_GET['sort']) : 'newest';
$page = isset($_GET['p']) && is_numeric($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
$perPage = 15;

// Data Fetching
$stats = GalleryRepository::getStats();
$categories = GalleryRepository::getCategoriesWithCount();
$albums = GalleryRepository::getAllForAdmin($page, $perPage, $statusFilter, $categoryFilter, $searchQuery, $sortOrder);
$totalCount = GalleryRepository::getTotalAdminCount($statusFilter, $categoryFilter, $searchQuery);
$totalPages = max(1, (int)ceil($totalCount / $perPage));

require_once INCLUDES_DIR . '/admin_header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Gallery & Photo Albums</h1>
        <p class="text-muted small mb-0">Create and curate editorial visual albums referencing central Media Library assets.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?php echo url('gallery'); ?>" class="btn btn-outline-secondary rounded-pill px-3 fw-medium" target="_blank">
            <i class="bi bi-box-arrow-up-right me-1"></i> View Live Gallery
        </a>
        <a href="<?php echo url('admin/media'); ?>" class="btn btn-outline-info rounded-pill px-3 fw-medium">
            <i class="bi bi-images me-1"></i> Media Library
        </a>
        <a href="<?php echo url('admin/gallery/editor'); ?>" class="btn btn-primary rounded-pill px-4 fw-semibold" style="background: var(--accent); border-color: var(--accent);">
            <i class="bi bi-plus-lg me-1"></i> Create Album
        </a>
    </div>
</div>

<?php if (!empty($flashMessage)): ?>
    <div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo e($flashMessage); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- ══════════════════════════════════════════════════════════════════════════
     STATISTICS CARDS
══════════════════════════════════════════════════════════════════════════ -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-collection-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">Total Albums</div>
                    <div class="h4 fw-bold mb-0 text-dark"><?php echo number_format($stats['total_albums']); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                    <i class="bi bi-check-circle-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">Published</div>
                    <div class="h4 fw-bold mb-0 text-success"><?php echo number_format($stats['published_albums']); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info">
                    <i class="bi bi-images fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">Photos Linked</div>
                    <div class="h4 fw-bold mb-0 text-dark"><?php echo number_format($stats['total_photos_linked']); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-3 p-3 bg-white h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-star-fill fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium">Featured Albums</div>
                    <div class="h4 fw-bold mb-0 text-dark"><?php echo number_format($stats['featured_albums']); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════════
     SEARCH & FILTER BAR
══════════════════════════════════════════════════════════════════════════ -->
<div class="admin-filter-bar mb-4">
    <form method="GET" action="<?php echo url('admin/gallery'); ?>" class="row g-2 align-items-center">
        <div class="col-12 col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" class="form-control border-start-0" placeholder="Search albums by title, location or slug..." value="<?php echo attr($searchQuery); ?>">
                <?php if (!empty($searchQuery)): ?>
                    <a href="<?php echo url('admin/gallery'); ?>" class="btn btn-outline-secondary border-start-0"><i class="bi bi-x"></i></a>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-6 col-md-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all">All Statuses</option>
                <option value="published" <?php echo $statusFilter === 'published' ? 'selected' : ''; ?>>Published</option>
                <option value="draft" <?php echo $statusFilter === 'draft' ? 'selected' : ''; ?>>Draft</option>
                <option value="archived" <?php echo $statusFilter === 'archived' ? 'selected' : ''; ?>>Archived</option>
            </select>
        </div>

        <div class="col-6 col-md-3">
            <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo attr($cat['category']); ?>" <?php echo $categoryFilter === $cat['category'] ? 'selected' : ''; ?>>
                        <?php echo e($cat['category']); ?> (<?php echo $cat['album_count']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12 col-md-2 text-md-end">
            <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="newest" <?php echo $sortOrder === 'newest' ? 'selected' : ''; ?>>Newest</option>
                <option value="oldest" <?php echo $sortOrder === 'oldest' ? 'selected' : ''; ?>>Oldest</option>
                <option value="title_asc" <?php echo $sortOrder === 'title_asc' ? 'selected' : ''; ?>>Title A-Z</option>
                <option value="photos_desc" <?php echo $sortOrder === 'photos_desc' ? 'selected' : ''; ?>>Most Photos</option>
                <option value="views_desc" <?php echo $sortOrder === 'views_desc' ? 'selected' : ''; ?>>Most Views</option>
            </select>
        </div>
    </form>
</div>

<!-- ══════════════════════════════════════════════════════════════════════════
     ALBUMS DATA TABLE
══════════════════════════════════════════════════════════════════════════ -->
<div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white mb-4">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 70px;">Cover</th>
                    <th>Album Details</th>
                    <th>Category</th>
                    <th>Photos</th>
                    <th>Date & Location</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Views</th>
                    <th class="text-end" style="width: 220px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($albums)): ?>
                    <?php foreach ($albums as $album): 
                        $cover = !empty($album['cover_thumbnail']) ? $album['cover_thumbnail'] : (!empty($album['cover_url']) ? $album['cover_url'] : asset('images/hero/youth-1280.jpg'));
                        $dateStr = !empty($album['album_date']) ? date('M d, Y', strtotime($album['album_date'])) : date('M d, Y', strtotime($album['created_at']));
                    ?>
                    <tr>
                        <td>
                            <div class="rounded-2 overflow-hidden border bg-light" style="width: 54px; height: 42px;">
                                <img src="<?php echo $cover; ?>" alt="" class="w-100 h-100 object-fit-cover" onerror="this.src='<?php echo asset('images/hero/youth-1280.jpg'); ?>'">
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">
                                <a href="<?php echo url('admin/gallery/photos?id=' . $album['id']); ?>" class="text-dark text-decoration-none hover-primary">
                                    <?php echo e($album['title']); ?>
                                </a>
                            </div>
                            <div class="small text-muted font-monospace d-flex align-items-center gap-2" style="font-size: 0.76rem;">
                                <span>/gallery/<?php echo e($album['slug']); ?></span>
                                <a href="<?php echo url('gallery/' . $album['slug']); ?>" target="_blank" class="text-muted" title="View live album">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        </td>
                        <td>
                            <?php if (!empty($album['category'])): ?>
                                <span class="badge bg-light text-secondary border px-2 py-1 rounded-pill small">
                                    <?php echo e($album['category']); ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted small">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?php echo url('admin/gallery/photos?id=' . $album['id']); ?>" class="badge <?php echo $album['photo_count'] > 0 ? 'bg-info text-dark' : 'bg-secondary'; ?> text-decoration-none rounded-pill px-2 py-1">
                                <i class="bi bi-images me-1"></i> <?php echo (int)$album['photo_count']; ?>
                            </a>
                        </td>
                        <td>
                            <div class="small fw-medium text-dark"><?php echo $dateStr; ?></div>
                            <?php if (!empty($album['location'])): ?>
                                <div class="small text-muted text-truncate" style="max-width: 140px;" title="<?php echo attr($album['location']); ?>">
                                    <i class="bi bi-geo-alt text-danger me-1"></i><?php echo e($album['location']); ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($album['status'] === 'published'): ?>
                                <span class="status-pill status-published"><i class="bi bi-check-circle-fill"></i> Published</span>
                            <?php elseif ($album['status'] === 'draft'): ?>
                                <span class="status-pill status-draft"><i class="bi bi-pencil-fill"></i> Draft</span>
                            <?php else: ?>
                                <span class="status-pill status-past"><i class="bi bi-archive-fill"></i> Archived</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm border-0 p-1 <?php echo $album['is_featured'] ? 'text-warning' : 'text-muted'; ?>" onclick="toggleFeatured(<?php echo $album['id']; ?>, this)" title="Toggle Featured">
                                <i class="bi <?php echo $album['is_featured'] ? 'bi-star-fill' : 'bi-star'; ?> fs-5"></i>
                            </button>
                        </td>
                        <td>
                            <span class="small text-muted"><?php echo number_format((int)$album['views']); ?></span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo url('admin/gallery/photos?id=' . $album['id']); ?>" class="btn btn-outline-primary" title="Manage Photos">
                                    <i class="bi bi-images me-1"></i> Photos
                                </a>
                                <a href="<?php echo url('admin/gallery/editor?id=' . $album['id']); ?>" class="btn btn-outline-secondary" title="Edit Album Details">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-outline-secondary" onclick="duplicateAlbum(<?php echo $album['id']; ?>)" title="Duplicate Album">
                                    <i class="bi bi-copy"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger" onclick="confirmDeleteAlbum(<?php echo $album['id']; ?>, '<?php echo addslashes($album['title']); ?>')" title="Delete Album">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-camera display-6 text-muted mb-2 d-block"></i>
                            <div class="fw-bold mb-1">No albums found matching criteria.</div>
                            <p class="small mb-3">Try clearing search filters or create a new visual album.</p>
                            <a href="<?php echo url('admin/gallery/editor'); ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                                <i class="bi bi-plus-lg me-1"></i> Create First Album
                            </a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Table Pagination Footer -->
    <?php if ($totalPages > 1): ?>
    <div class="d-flex align-items-center justify-content-between p-3 border-top bg-light flex-wrap gap-2">
        <span class="small text-muted">Showing <?php echo count($albums); ?> of <?php echo $totalCount; ?> albums</span>
        <div class="btn-group btn-group-sm">
            <?php for ($p = 1; $p <= $totalPages; $p++): 
                $pParams = array_filter(['p' => $p, 'status' => $statusFilter, 'category' => $categoryFilter, 'q' => $searchQuery, 'sort' => $sortOrder]);
            ?>
                <a href="<?php echo url('admin/gallery?' . http_build_query($pParams)); ?>" class="btn <?php echo $p === $page ? 'btn-primary' : 'btn-outline-secondary'; ?>">
                    <?php echo $p; ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Hidden Delete Form -->
<form id="deleteAlbumForm" method="POST" action="<?php echo url('admin/gallery'); ?>" class="d-none">
    <?php echo csrfField(); ?>
    <input type="hidden" name="action" value="delete_album">
    <input type="hidden" name="album_id" id="deleteAlbumId" value="">
</form>

<script>
function confirmDeleteAlbum(id, title) {
    if (confirm(`Are you sure you want to delete the album "${title}"?\n\nNote: Deleting an album only removes the album and grouping. All media files in the Media Library remain safe and intact.`)) {
        document.getElementById('deleteAlbumId').value = id;
        document.getElementById('deleteAlbumForm').submit();
    }
}

function toggleFeatured(albumId, btn) {
    const formData = new FormData();
    formData.append('album_id', albumId);
    formData.append('csrf_token', '<?php echo csrfToken(); ?>');

    fetch('<?php echo url("api/gallery/toggle_featured.php"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            const icon = btn.querySelector('i');
            if (res.is_featured) {
                btn.className = 'btn btn-sm border-0 p-1 text-warning';
                icon.className = 'bi bi-star-fill fs-5';
            } else {
                btn.className = 'btn btn-sm border-0 p-1 text-muted';
                icon.className = 'bi bi-star fs-5';
            }
        } else {
            alert(res.error || 'Could not toggle featured status.');
        }
    });
}

function duplicateAlbum(albumId) {
    if (!confirm('Duplicate this album and all its photo connections?')) return;

    const formData = new FormData();
    formData.append('album_id', albumId);
    formData.append('csrf_token', '<?php echo csrfToken(); ?>');

    fetch('<?php echo url("api/gallery/duplicate.php"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            window.location.href = '<?php echo url("admin/gallery/photos?id="); ?>' + res.album_id;
        } else {
            alert(res.error || 'Could not duplicate album.');
        }
    });
}
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
