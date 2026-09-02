<?php
/**
 * Admin - X (Twitter) Content Discovery & Article Update System
 *
 * Route: /admin/blog/x-updates or /admin/news/x-updates
 * Allows the communications team to discover official VJN X dispatches,
 * preview source posts, and generate factual news article drafts without hallucination.
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

require_once APP_ROOT . '/services/XDiscoveryService.php';
require_once APP_ROOT . '/repositories/XPostRepository.php';

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = 'X Updates & Content Discovery | VJN Admin';
$activeNav = 'blog';
$currentUserId = currentUserId();

$flashMessage = '';
$flashType = 'success';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $flashMessage = "Security token validation failed. Please try again.";
        $flashType = 'danger';
    } else {
        $action = $_POST['action'] ?? '';

        // 1. Check X for New Posts via API
        if ($action === 'sync_api') {
            $fetchCount = (int)($_POST['fetch_count'] ?? 20);
            $result = XDiscoveryService::fetchRecentPosts($fetchCount, $currentUserId);
            $flashMessage = $result['message'];
            $flashType = $result['success'] ? 'success' : ($result['status'] === 'rate_limited' ? 'warning' : 'danger');
        }

        // 2. Manual URL Import Fallback
        elseif ($action === 'manual_import') {
            $postUrl = trim($_POST['post_url'] ?? '');
            $postText = trim($_POST['post_text'] ?? '');
            $result = XDiscoveryService::importFromUrl($postUrl, $postText, $currentUserId);
            $flashMessage = $result['message'];
            $flashType = $result['success'] ? 'success' : 'warning';
        }

        // 3. Create News Draft from X Post
        elseif ($action === 'create_draft') {
            $xPostId = (int)($_POST['x_post_id'] ?? 0);
            $overrideTitle = trim($_POST['override_title'] ?? '');
            $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
            $programId = !empty($_POST['program_id']) ? (int)$_POST['program_id'] : null;

            $result = XPostRepository::createDraftArticleFromPost($xPostId, $currentUserId, [
                'title_override' => $overrideTitle ?: null,
                'category_id' => $categoryId,
                'program_id' => $programId
            ]);

            if ($result['success']) {
                $flashMessage = "Draft article created: \"" . htmlspecialchars($result['title']) . "\". <a href='" . url('admin/blog/editor?id=' . $result['article_id']) . "' class='alert-link fw-bold'>Open in Article Editor &rarr;</a>";
                $flashType = 'success';
            } else {
                $flashMessage = $result['message'];
                $flashType = 'warning';
            }
        }

        // 4. Update Status (Mark Reviewed, Ignore, etc.)
        elseif ($action === 'update_status') {
            $xPostId = (int)($_POST['x_post_id'] ?? 0);
            $newStatus = trim($_POST['status'] ?? 'reviewed');
            if (XPostRepository::updateStatus($xPostId, $newStatus)) {
                $flashMessage = "Post status updated to " . ucfirst(str_replace('_', ' ', $newStatus));
                $flashType = 'success';
            }
        }
    }
}

// Read query parameters
$statusFilter = $_GET['status'] ?? 'all';
$searchQuery = trim($_GET['search'] ?? '');
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

// Fetch metrics & posts
$metrics = XPostRepository::getMetrics();
$posts = XPostRepository::getAll($currentPage, $perPage, $statusFilter, $searchQuery);
$totalPosts = XPostRepository::getTotalCount($statusFilter, $searchQuery);
$totalPages = max(1, (int)ceil($totalPosts / $perPage));

// Categories for draft generation modal
$categories = NewsRepository::getCategories();
$programs = Database::fetchAll("SELECT id, title as name FROM programs WHERE status = 'published' ORDER BY display_order ASC");

// Check configuration status
$isConfigured = XDiscoveryService::isConfigured();
$cooldown = XDiscoveryService::getRateLimitCooldownRemaining();
$officialHandle = XDiscoveryService::getAccountHandle();
$officialUrl = XDiscoveryService::getProfileUrl();

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<div class="admin-wrapper py-4 bg-light min-vh-100">
    <div class="container-fluid px-lg-5">
        
        <!-- Header & Breadcrumb -->
        <div class="row align-items-center mb-4">
            <div class="col-md-7">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-1">
                        <li class="breadcrumb-item"><a href="<?php echo url('admin/dashboard'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo url('admin/blog'); ?>">News Management</a></li>
                        <li class="breadcrumb-item active" aria-current="page">X Updates & Discovery</li>
                    </ol>
                </nav>
                <h1 class="h3 fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-twitter-x text-dark"></i> X (Twitter) Content Discovery
                </h1>
                <p class="text-muted small mb-0 mt-1">
                    Discover dispatches from <strong>@<?php echo htmlspecialchars($officialHandle); ?></strong> and transform them into verified VJN news drafts.
                </p>
            </div>
            <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
                <button type="button" class="btn btn-outline-dark btn-sm rounded-pill fw-semibold" data-bs-toggle="modal" data-bs-target="#manualImportModal">
                    <i class="bi bi-link-45deg me-1"></i> Import X Post by URL
                </button>

                <form method="POST" class="d-inline m-0">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="action" value="sync_api">
                    <input type="hidden" name="fetch_count" value="20">
                    <button type="submit" class="btn btn-dark btn-sm rounded-pill fw-semibold shadow-sm" <?php echo ($cooldown > 0 || !$isConfigured) ? 'disabled' : ''; ?> title="<?php echo !$isConfigured ? 'Configure X API in Settings first' : ($cooldown > 0 ? "Wait {$cooldown}s cooldown" : 'Check X for new posts'); ?>">
                        <i class="bi bi-arrow-repeat me-1"></i> Check X for Updates <?php echo $cooldown > 0 ? "({$cooldown}s)" : ''; ?>
                    </button>
                </form>

                <a href="<?php echo url('admin/settings?tab=social'); ?>" class="btn btn-outline-secondary btn-sm rounded-circle" title="Configure X Integration Settings">
                    <i class="bi bi-gear-fill"></i>
                </a>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php if (!empty($flashMessage)): ?>
        <div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
            <?php echo $flashMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <!-- Configuration Banner (if not configured) -->
        <?php if (!$isConfigured): ?>
        <div class="alert alert-warning border-0 rounded-4 p-4 mb-4 shadow-sm">
            <div class="d-flex align-items-start gap-3">
                <i class="bi bi-exclamation-triangle-fill fs-3 text-warning flex-shrink-0"></i>
                <div class="flex-grow-1">
                    <h5 class="fw-bold mb-1">X API Integration is not configured</h5>
                    <p class="small text-muted mb-2">
                        Automatic synchronization requires an authorized X Bearer Token. You can still use the <strong>Import X Post by URL</strong> button to manually add posts, or configure official API credentials in Settings.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="<?php echo url('admin/settings?tab=social'); ?>" class="btn btn-warning btn-sm fw-bold rounded-pill">
                            <i class="bi bi-key-fill me-1"></i> Configure X Integration
                        </a>
                        <button type="button" class="btn btn-outline-dark btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#manualImportModal">
                            <i class="bi bi-plus-circle me-1"></i> Use Manual URL Import
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Metric Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center">
                    <div class="text-muted small fw-bold text-uppercase">Total Discovered</div>
                    <div class="fs-3 fw-bold text-dark"><?php echo $metrics['total']; ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center border-start border-4 border-warning">
                    <div class="text-muted small fw-bold text-uppercase">New / Unreviewed</div>
                    <div class="fs-3 fw-bold text-warning"><?php echo $metrics['new']; ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center border-start border-4 border-info">
                    <div class="text-muted small fw-bold text-uppercase">Reviewed</div>
                    <div class="fs-3 fw-bold text-info"><?php echo $metrics['reviewed']; ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center border-start border-4 border-primary">
                    <div class="text-muted small fw-bold text-uppercase">Drafts Created</div>
                    <div class="fs-3 fw-bold text-primary"><?php echo $metrics['draft_created']; ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center border-start border-4 border-success">
                    <div class="text-muted small fw-bold text-uppercase">Published</div>
                    <div class="fs-3 fw-bold text-success"><?php echo $metrics['published']; ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white text-center border-start border-4 border-secondary">
                    <div class="text-muted small fw-bold text-uppercase">Ignored</div>
                    <div class="fs-3 fw-bold text-secondary"><?php echo $metrics['ignored']; ?></div>
                </div>
            </div>
        </div>

        <!-- Filter Bar & Search -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <div class="row align-items-center g-3">
                    
                    <!-- Filter Pills -->
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <span class="small fw-bold text-muted me-1">Status:</span>
                            <?php
                            $filterOptions = [
                                'all' => 'All Posts',
                                'new' => 'New (' . $metrics['new'] . ')',
                                'reviewed' => 'Reviewed',
                                'draft_created' => 'Draft Created',
                                'ignored' => 'Ignored',
                                'imported' => 'Imported'
                            ];
                            foreach ($filterOptions as $val => $label):
                                $isActive = ($statusFilter === $val);
                                $url = url('admin/blog/x-updates?' . http_build_query(array_merge($_GET, ['status' => $val, 'page' => 1])));
                            ?>
                            <a href="<?php echo $url; ?>" class="btn btn-sm rounded-pill px-3 fw-semibold <?php echo $isActive ? 'btn-dark' : 'btn-light border text-muted'; ?>">
                                <?php echo $label; ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Search Form -->
                    <div class="col-lg-4">
                        <form method="GET" action="<?php echo url('admin/blog/x-updates'); ?>" class="m-0">
                            <?php if ($statusFilter !== 'all'): ?>
                                <input type="hidden" name="status" value="<?php echo htmlspecialchars($statusFilter); ?>">
                            <?php endif; ?>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="search" name="search" class="form-control bg-light border-start-0" 
                                       placeholder="Search post text, ID..." 
                                       value="<?php echo htmlspecialchars($searchQuery); ?>">
                                <?php if (!empty($searchQuery)): ?>
                                    <a href="<?php echo url('admin/blog/x-updates' . ($statusFilter !== 'all' ? '?status=' . urlencode($statusFilter) : '')); ?>" class="btn btn-light border text-muted">
                                        <i class="bi bi-x-circle"></i>
                                    </a>
                                <?php endif; ?>
                                <button class="btn btn-dark" type="submit">Filter</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <!-- Discovered Posts Feed -->
        <?php if (!empty($posts)): ?>
        <div class="row g-4 mb-4">
            <?php foreach ($posts as $post): 
                $statusBadgeClass = match($post['status']) {
                    'new' => 'bg-warning text-dark',
                    'reviewed' => 'bg-info text-white',
                    'draft_created' => 'bg-primary text-white',
                    'ignored' => 'bg-secondary text-white',
                    'imported' => 'bg-success text-white',
                    default => 'bg-light text-dark'
                };
                $mediaList = !empty($post['media_data']) ? json_decode($post['media_data'], true) : [];
            ?>
            <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4 bg-white position-relative">
                    
                    <!-- Top Meta Row -->
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 14px;">
                                <i class="bi bi-twitter-x"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark small mb-0">
                                    <?php echo htmlspecialchars($post['author_name'] ?: 'Vision Jeunesse Nouvelle'); ?>
                                    <span class="text-muted fw-normal">@<?php echo htmlspecialchars($post['account_handle']); ?></span>
                                </div>
                                <div class="text-muted" style="font-size: 11px;">
                                    <i class="bi bi-calendar3 me-1"></i><?php echo date('M j, Y - H:i', strtotime($post['published_at'] ?: $post['created_at'])); ?> · ID: <code><?php echo htmlspecialchars($post['external_post_id']); ?></code>
                                </div>
                            </div>
                        </div>

                        <div>
                            <span class="badge <?php echo $statusBadgeClass; ?> px-3 py-1 rounded-pill fw-bold text-uppercase" style="font-size: 11px;">
                                <?php echo str_replace('_', ' ', $post['status']); ?>
                            </span>
                        </div>
                    </div>

                    <!-- Post Body Text -->
                    <div class="post-text-content mb-3 text-dark fs-6" style="line-height: 1.6;">
                        <?php echo nl2br(htmlspecialchars($post['post_text'])); ?>
                    </div>

                    <!-- Media Preview (if available) -->
                    <?php if (!empty($mediaList)): ?>
                    <div class="mb-3">
                        <div class="rounded-3 overflow-hidden border bg-light" style="max-height: 220px;">
                            <img src="<?php echo htmlspecialchars($mediaList[0]['url']); ?>" alt="Media Preview" class="w-100 h-100 object-fit-cover">
                        </div>
                        <small class="text-muted fst-italic mt-1 d-block" style="font-size: 11px;">
                            <i class="bi bi-image me-1"></i> Attached media from source post
                        </small>
                    </div>
                    <?php endif; ?>

                    <!-- Intelligent Suggestions & Link Info -->
                    <div class="p-3 bg-light rounded-3 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2 small">
                        <div>
                            <span class="text-muted">Suggested Category:</span>
                            <span class="badge bg-white text-dark border ms-1 fw-bold">
                                <?php echo htmlspecialchars($post['category_name'] ?: 'Updates'); ?>
                            </span>
                        </div>
                        <?php if (!empty($post['generated_article_title'])): ?>
                        <div>
                            <span class="text-muted">Linked Article:</span>
                            <a href="<?php echo url('admin/blog/editor?id=' . $post['article_id']); ?>" class="fw-bold text-primary text-decoration-none ms-1">
                                #<?php echo $post['article_id']; ?> (<?php echo htmlspecialchars(substr($post['generated_article_title'], 0, 30)); ?>...) &rarr;
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Card Actions Footer -->
                    <div class="mt-auto pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <a href="<?php echo htmlspecialchars($post['post_url']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                <i class="bi bi-box-arrow-up-right me-1"></i> View on X
                            </a>
                        </div>

                        <div class="d-flex gap-2">
                            <?php if ($post['status'] !== 'draft_created'): ?>
                            <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#createDraftModal"
                                    data-post-id="<?php echo $post['id']; ?>"
                                    data-post-id-ext="<?php echo htmlspecialchars($post['external_post_id']); ?>"
                                    data-post-text="<?php echo htmlspecialchars($post['post_text']); ?>"
                                    data-category-id="<?php echo $post['suggested_category_id']; ?>">
                                <i class="bi bi-file-earmark-plus me-1"></i> Create News Draft
                            </button>

                            <form method="POST" class="d-inline m-0">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="x_post_id" value="<?php echo $post['id']; ?>">
                                <input type="hidden" name="status" value="<?php echo $post['status'] === 'ignored' ? 'new' : 'ignored'; ?>">
                                <button type="submit" class="btn btn-sm btn-light border rounded-pill px-2 text-muted" title="<?php echo $post['status'] === 'ignored' ? 'Unignore' : 'Ignore this post'; ?>">
                                    <i class="bi <?php echo $post['status'] === 'ignored' ? 'bi-eye' : 'bi-eye-slash'; ?>"></i>
                                </button>
                            </form>
                            <?php else: ?>
                            <a href="<?php echo url('admin/blog/editor?id=' . $post['article_id']); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                                <i class="bi bi-pencil-square me-1"></i> Edit Draft in CMS &rarr;
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <nav class="my-4" aria-label="X Posts Pagination">
            <ul class="pagination justify-content-center flex-wrap">
                <li class="page-item <?php echo $currentPage <= 1 ? 'disabled' : ''; ?>">
                    <a class="page-link rounded-pill px-3 me-1" href="<?php echo url('admin/blog/x-updates?' . http_build_query(array_merge($_GET, ['page' => $currentPage - 1]))); ?>">Previous</a>
                </li>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <li class="page-item <?php echo $p === $currentPage ? 'active' : ''; ?>">
                    <a class="page-link rounded-circle mx-1" style="width: 36px; height: 36px; text-align: center; line-height: 20px;" href="<?php echo url('admin/blog/x-updates?' . http_build_query(array_merge($_GET, ['page' => $p]))); ?>"><?php echo $p; ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?php echo $currentPage >= $totalPages ? 'disabled' : ''; ?>">
                    <a class="page-link rounded-pill px-3 ms-1" href="<?php echo url('admin/blog/x-updates?' . http_build_query(array_merge($_GET, ['page' => $currentPage + 1]))); ?>">Next</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>

        <?php else: ?>
        <!-- Empty State -->
        <div class="card border-0 shadow-sm rounded-4 text-center py-5 my-3 p-5">
            <div class="d-inline-flex align-items-center justify-content-center bg-light text-muted rounded-circle mb-3 mx-auto" style="width: 64px; height: 64px; font-size: 28px;">
                <i class="bi bi-twitter-x"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">No X Dispatches Found</h4>
            <p class="text-muted small mb-4" style="max-width: 480px; margin: 0 auto;">
                <?php if (!empty($searchQuery) || $statusFilter !== 'all'): ?>
                    No posts matched your current filter criteria. Try resetting filters.
                <?php else: ?>
                    Click <strong>"Check X for Updates"</strong> to fetch recent dispatches from @<?php echo htmlspecialchars($officialHandle); ?> or import a specific post URL.
                <?php endif; ?>
            </p>
            <div class="d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-dark btn-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#manualImportModal">
                    <i class="bi bi-link-45deg me-1"></i> Import X Post by URL
                </button>
                <a href="<?php echo url('admin/blog/x-updates'); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-4">
                    Reset Filters
                </a>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════════
     MODAL 1: MANUAL X URL IMPORT FALLBACK
══════════════════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="manualImportModal" tabindex="-1" aria-labelledby="manualImportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="POST">
                <?php echo csrfField(); ?>
                <input type="hidden" name="action" value="manual_import">
                
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="manualImportModalLabel">
                        <i class="bi bi-twitter-x me-1"></i> Import X Post by URL
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Official X Post URL <span class="text-danger">*</span></label>
                        <input type="url" name="post_url" class="form-control rounded-3" 
                               placeholder="https://x.com/visionjeunesse2/status/123456789" required>
                        <small class="text-muted" style="font-size: 11px;">Must be a direct public post URL from the VJN account or authorized partner.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Source Post Text Content <span class="text-danger">*</span></label>
                        <textarea name="post_text" class="form-control rounded-3" rows="4" 
                                  placeholder="Paste the exact text of the X post here..." required></textarea>
                        <small class="text-muted" style="font-size: 11px;">Text will be stored separately for source verification.</small>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark rounded-pill px-4 fw-bold">
                        <i class="bi bi-plus-circle me-1"></i> Import into Discovery Feed
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════════
     MODAL 2: CREATE DRAFT CONFIRMATION & CATEGORY SELECTION
══════════════════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="createDraftModal" tabindex="-1" aria-labelledby="createDraftModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="POST">
                <?php echo csrfField(); ?>
                <input type="hidden" name="action" value="create_draft">
                <input type="hidden" name="x_post_id" id="modalDraftPostId" value="">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="createDraftModalLabel">
                        <i class="bi bi-file-earmark-text text-primary me-1"></i> Create Article Draft from X Post
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body py-4">
                    <div class="alert alert-info border-0 rounded-3 p-3 mb-3 small d-flex gap-2">
                        <i class="bi bi-shield-check fs-5 text-primary flex-shrink-0"></i>
                        <div>
                            <strong>Editorial Notice:</strong> This creates a <strong>DRAFT</strong>. The article will NOT be published automatically. Always verify names, dates, and numbers before human approval.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Source Post Snippet</label>
                        <div class="p-3 bg-light rounded-3 small text-muted fst-italic" id="modalPostPreviewText"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Optional Headline Override</label>
                        <input type="text" name="override_title" class="form-control rounded-3" placeholder="Leave empty for auto-generated factual headline">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Assign Category</label>
                            <select name="category_id" id="modalCategoryId" class="form-select rounded-3">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Related Program (Optional)</label>
                            <select name="program_id" class="form-select rounded-3">
                                <option value="">None / General</option>
                                <?php foreach ($programs as $prog): ?>
                                    <option value="<?php echo $prog['id']; ?>"><?php echo htmlspecialchars($prog['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-magic me-1"></i> Generate News Draft
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const draftModal = document.getElementById('createDraftModal');
    if (draftModal) {
        draftModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            const postId = button.getAttribute('data-post-id');
            const postText = button.getAttribute('data-post-text');
            const categoryId = button.getAttribute('data-category-id');

            draftModal.querySelector('#modalDraftPostId').value = postId;
            draftModal.querySelector('#modalPostPreviewText').textContent = postText;
            if (categoryId) {
                const select = draftModal.querySelector('#modalCategoryId');
                if (select) select.value = categoryId;
            }
        });
    }
});
</script>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
