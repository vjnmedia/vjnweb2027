<?php
/**
 * Publications Editor
 * Professional interface for managing documents and publications
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = 'Publication Editor | VJN Admin';
$activeNav = 'publications';

$isNew = !isset($_GET['id']);
$publicationId = $isNew ? null : (int)$_GET['id'];
$publication = null;
$types = PublicationRepository::getTypes();
$allTags = PublicationRepository::getTags();
$pubTags = [];
$flashMessage = '';
$flashType = 'success';

// Load existing publication if editing
if (!$isNew && $publicationId) {
    $publication = PublicationRepository::getById($publicationId);
    if (!$publication) {
        $flashMessage = "Publication not found.";
        $flashType = 'danger';
    } else {
        $pubTags = PublicationRepository::getPublicationTags($publicationId);
    }
}

// Handle publication save/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save_draft';
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $shortDesc = trim($_POST['short_description'] ?? '');
    $description = $_POST['description'] ?? '';
    $typeId = !empty($_POST['publication_type_id']) ? (int)$_POST['publication_type_id'] : null;
    $program = trim($_POST['program'] ?? '');
    $project = trim($_POST['project'] ?? '');
    $author = trim($_POST['author'] ?? $_SESSION['user_name'] ?? 'VJN');
    $pubDate = trim($_POST['publication_date'] ?? date('Y-m-d'));
    $year = trim($_POST['year'] ?? date('Y'));
    $version = trim($_POST['version'] ?? '1.0');
    $refNumber = trim($_POST['reference_number'] ?? '');
    $language = trim($_POST['language'] ?? 'en');
    $featuredImage = trim($_POST['featured_image'] ?? '');
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $tagIds = !empty($_POST['tags']) ? (array)$_POST['tags'] : [];
    $seoTitle = trim($_POST['seo_title'] ?? '');
    $seoDesc = trim($_POST['seo_description'] ?? '');

    if (empty($title)) {
        $flashMessage = "Publication title is required.";
        $flashType = 'danger';
    } elseif (empty($typeId)) {
        $flashMessage = "Publication type is required.";
        $flashType = 'danger';
    } elseif (empty($pubDate)) {
        $flashMessage = "Publication date is required.";
        $flashType = 'danger';
    } else {
        try {
            $pubData = [
                'title' => $title,
                'slug' => $slug,
                'short_description' => $shortDesc,
                'description' => $description,
                'publication_type_id' => $typeId,
                'program' => $program,
                'project' => $project,
                'author' => $author,
                'publication_date' => $pubDate,
                'year' => $year,
                'version' => $version,
                'reference_number' => $refNumber,
                'language' => $language,
                'featured_image' => $featuredImage,
                'is_featured' => $isFeatured,
                'seo_title' => $seoTitle,
                'seo_description' => $seoDesc
            ];

            // Handle file from MediaPicker or direct upload
            if (!empty($_FILES['document_file']['name'])) {
                PublicationRepository::validateFileUpload($_FILES['document_file']);

                $uploadDir = APP_ROOT . '/uploads/publications/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $safeFilename = PublicationRepository::generateSafeFilename(
                    $_FILES['document_file']['name'],
                    $publicationId ?: 'new'
                );

                if (move_uploaded_file($_FILES['document_file']['tmp_name'], $uploadDir . $safeFilename)) {
                    $pubData['document_file'] = 'publications/' . $safeFilename;
                    $pubData['document_name'] = $_FILES['document_file']['name'];
                    $pubData['document_size'] = $_FILES['document_file']['size'];
                    $pubData['document_mime_type'] = mime_content_type($uploadDir . $safeFilename);
                }
            } elseif (!empty($_POST['document_file_path'])) {
                $pubData['document_file'] = trim($_POST['document_file_path']);
                $pubData['document_name'] = basename($pubData['document_file']);
            }

            if ($isNew) {
                // Create new publication
                if ($action === 'publish') {
                    $pubData['status'] = 'published';
                    $pubData['visibility'] = 'public';
                    $pubData['published_at'] = date('Y-m-d H:i:s');
                } else {
                    $pubData['status'] = 'draft';
                }

                $publicationId = PublicationRepository::create($pubData);
                if (!empty($tagIds)) {
                    PublicationRepository::updateTags($publicationId, $tagIds);
                }
                $flashMessage = "Publication created successfully!";
                redirect(url("admin/publications/editor?id=$publicationId"));
            } else {
                // Update existing publication
                if ($action === 'publish') {
                    $pubData['status'] = 'published';
                    $pubData['visibility'] = 'public';
                    if (empty($publication['published_at'])) {
                        $pubData['published_at'] = date('Y-m-d H:i:s');
                    }
                } elseif ($action === 'save_draft') {
                    $pubData['status'] = 'draft';
                }

                PublicationRepository::update($publicationId, $pubData);
                PublicationRepository::updateTags($publicationId, $tagIds);
                $flashMessage = "Publication updated successfully!";
                $publication = PublicationRepository::getById($publicationId);
                $pubTags = PublicationRepository::getPublicationTags($publicationId);
            }
        } catch (Exception $e) {
            $flashMessage = "Error: " . $e->getMessage();
            $flashType = 'danger';
        }
    }
}

require_once INCLUDES_DIR . '/admin_header.php';
?>

<div class="mb-4">
    <a href="<?php echo url('admin/publications'); ?>" class="btn btn-sm btn-light border mb-3">
        <i class="bi bi-arrow-left"></i> Back
    </a>
    <h1 class="fw-bold" style="font-size: 28px; color: #0f172a; margin-bottom: 0.5rem;">
        <?php echo $isNew ? 'Create New Publication' : 'Edit Publication'; ?>
    </h1>
</div>

<?php if (!empty($flashMessage)): ?>
<div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 mb-4" role="alert">
    <i class="bi bi-info-circle-fill me-2"></i> <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" id="pubForm">
    <input type="hidden" name="action" id="formAction" value="save_draft">

    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Title -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <label class="form-label fw-bold">Publication Title *</label>
                    <input type="text" name="title" id="pubTitle" class="form-control form-control-lg fw-bold"
                           placeholder="Enter publication title..." value="<?php echo e($publication['title'] ?? ''); ?>" required>
                    <small class="text-muted">This will appear in listings and search results</small>
                </div>
            </div>

            <!-- Slug -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <label class="form-label fw-bold">URL Slug</label>
                    <div class="input-group">
                        <span class="input-group-text small" style="background: #f1f5f9;">/publications/</span>
                        <input type="text" name="slug" id="pubSlug" class="form-control"
                               value="<?php echo e($publication['slug'] ?? ''); ?>" placeholder="auto-generated">
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" onclick="generateSlug()">
                        <i class="bi bi-arrow-repeat"></i> Auto-generate
                    </button>
                </div>
            </div>

            <!-- Description -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <label class="form-label fw-bold">Short Description</label>
                    <textarea name="short_description" class="form-control" rows="2"
                              placeholder="Brief 1-2 sentence description..."><?php echo e($publication['short_description'] ?? ''); ?></textarea>
                    <small class="text-muted">Used in listings and previews</small>
                </div>
            </div>

            <!-- Full Description -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <label class="form-label fw-bold">Full Description</label>
                    <textarea name="description" id="pubDescription" class="form-control" rows="6"
                              placeholder="Full description of the publication..."><?php echo e($publication['description'] ?? ''); ?></textarea>
                </div>
            </div>

            <!-- Featured Image -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <label class="form-label fw-bold">Featured Image / Cover</label>
                    <div class="input-group mb-2">
                        <input type="text" name="featured_image" id="pubCoverImage" class="form-control"
                               placeholder="Select cover image or paste URL" value="<?php echo e($publication['featured_image'] ?? ''); ?>">
                        <button type="button" class="btn btn-outline-primary" onclick="MediaPicker.open({type: 'image', title: 'Select Publication Cover Image', onSelect: (m) => { document.getElementById('pubCoverImage').value = m.file_url; const p = document.getElementById('pubCoverPreview'); if (p) { p.src = m.file_url; p.classList.remove('d-none'); } }})">
                            <i class="bi bi-folder2-open me-1"></i> Browse Library
                        </button>
                    </div>
                    <img src="<?php echo media_url($publication['featured_image'] ?? ''); ?>" id="pubCoverPreview" alt="Cover"
                         class="img-fluid rounded-2 border <?php echo empty($publication['featured_image']) ? 'd-none' : ''; ?>" style="max-height: 180px; object-fit: cover;">
                </div>
            </div>

            <!-- Document Upload -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <label class="form-label fw-bold">Document File (PDF, Word, Excel, etc.)</label>
                    <div class="input-group mb-3">
                        <input type="text" name="document_file_path" id="pubDocPath" class="form-control font-monospace" placeholder="Select document from Media Library..." value="<?php echo e($publication['document_file'] ?? ''); ?>">
                        <button type="button" class="btn btn-outline-warning text-dark fw-medium" onclick="MediaPicker.open({type: 'document', title: 'Select Publication Document', onSelect: (m) => { document.getElementById('pubDocPath').value = m.file_path; }})">
                            <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Browse Library
                        </button>
                    </div>
                    <div class="small text-muted mb-2">Or upload a new file from your device:</div>
                    <input type="file" name="document_file" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip">
                    <small class="text-muted d-block mt-2">
                        Allowed: PDF, Word, Excel, PowerPoint, ZIP (max 50MB)<br>
                        <?php if (!empty($publication['document_file'])): ?>
                        Current: <?php echo e($publication['document_name'] ?? basename($publication['document_file'])); ?> <?php if (!empty($publication['document_size'])): ?>(<?php echo round($publication['document_size'] / 1048576, 2); ?>MB)<?php endif; ?>
                        <?php endif; ?>
                    </small>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Publishing -->
            <div class="card shadow-sm border-0 rounded-3 mb-4 position-sticky" style="top: 100px;">
                <div class="card-body p-4">
                    <h6 class="card-title fw-bold mb-3">
                        <i class="bi bi-send-fill me-2"></i>Publish
                    </h6>

                    <?php if (!$isNew && $publication): ?>
                    <div class="mb-3">
                        <span class="badge bg-<?php echo $publication['status'] === 'published' ? 'success' : 'warning'; ?>">
                            <?php echo ucfirst($publication['status']); ?>
                        </span>
                    </div>
                    <?php endif; ?>

                    <div class="d-grid gap-2 mb-3">
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                                onclick="setAction('save_draft'); document.getElementById('pubForm').submit();">
                            <i class="bi bi-pencil"></i> Save Draft
                        </button>
                        <button type="button" class="btn btn-primary btn-sm"
                                onclick="setAction('publish'); document.getElementById('pubForm').submit();">
                            <i class="bi bi-check-circle"></i> Publish
                        </button>
                    </div>
                </div>
            </div>

            <!-- Publication Info -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <h6 class="card-title fw-bold mb-3">
                        <i class="bi bi-info-circle me-2"></i>Publication Info
                    </h6>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Publication Type *</label>
                        <select name="publication_type_id" class="form-select" required>
                            <option value="">— Select Type —</option>
                            <?php foreach ($types as $t): ?>
                            <option value="<?php echo $t['id']; ?>" <?php echo ($publication['publication_type_id'] ?? null) == $t['id'] ? 'selected' : ''; ?>>
                                <?php echo e($t['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Publication Date *</label>
                        <input type="date" name="publication_date" class="form-control"
                               value="<?php echo e($publication['publication_date'] ?? date('Y-m-d')); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Year</label>
                        <input type="number" name="year" class="form-control" min="1900" max="2099"
                               value="<?php echo e($publication['year'] ?? date('Y')); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Author / Organization</label>
                        <input type="text" name="author" class="form-control"
                               value="<?php echo e($publication['author'] ?? $_SESSION['user_name'] ?? 'VJN'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Program</label>
                        <input type="text" name="program" class="form-control"
                               value="<?php echo e($publication['program'] ?? ''); ?>" placeholder="e.g. Education, Health">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Project</label>
                        <input type="text" name="project" class="form-control"
                               value="<?php echo e($publication['project'] ?? ''); ?>" placeholder="Optional project name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Reference Number</label>
                        <input type="text" name="reference_number" class="form-control"
                               value="<?php echo e($publication['reference_number'] ?? ''); ?>" placeholder="e.g. VJN-2026-001">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Version</label>
                        <input type="text" name="version" class="form-control"
                               value="<?php echo e($publication['version'] ?? '1.0'); ?>" placeholder="1.0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Language</label>
                        <select name="language" class="form-select">
                            <option value="en" <?php echo ($publication['language'] ?? 'en') === 'en' ? 'selected' : ''; ?>>English</option>
                            <option value="fr" <?php echo ($publication['language'] ?? 'en') === 'fr' ? 'selected' : ''; ?>>Français</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tags -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <h6 class="card-title fw-bold mb-3">
                        <i class="bi bi-tag me-2"></i>Tags
                    </h6>
                    <div style="max-height: 150px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px; padding: 0.75rem;">
                        <?php foreach ($allTags as $tag):
                            $isSelected = in_array($tag['id'], array_column($pubTags, 'id'));
                        ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tags" value="<?php echo $tag['id']; ?>"
                                   id="tag_<?php echo $tag['id']; ?>" <?php echo $isSelected ? 'checked' : ''; ?>>
                            <label class="form-check-label small" for="tag_<?php echo $tag['id']; ?>">
                                <?php echo e($tag['name']); ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Featured -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured"
                               value="1" id="isFeatured" <?php echo ($publication['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                        <label class="form-check-label fw-bold small" for="isFeatured">
                            <i class="bi bi-star-fill text-warning"></i> Featured Publication
                        </label>
                    </div>
                </div>
            </div>

            <!-- SEO -->
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body p-4">
                    <h6 class="card-title fw-bold mb-3">
                        <i class="bi bi-search me-2"></i>SEO Settings
                    </h6>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">SEO Title</label>
                        <input type="text" name="seo_title" class="form-control" maxlength="60"
                               value="<?php echo e($publication['seo_title'] ?? ''); ?>" placeholder="Leave empty to use title">
                        <small class="text-muted">Under 60 characters</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Meta Description</label>
                        <textarea name="seo_description" class="form-control" rows="2" maxlength="160"
                                  placeholder="Leave empty to use short description"><?php echo e($publication['seo_description'] ?? ''); ?></textarea>
                        <small class="text-muted">150-160 characters</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    function generateSlug() {
        const title = document.getElementById('pubTitle').value;
        const slug = title
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_]+/g, '-')
            .replace(/^-+|-+$/g, '');
        document.getElementById('pubSlug').value = slug;
    }

    function setAction(action) {
        document.getElementById('formAction').value = action;
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('pubTitle').addEventListener('input', function() {
            if (document.getElementById('pubSlug').value === '') {
                generateSlug();
            }
        });
    });
</script>
<script src="<?php echo asset('js/media-picker.js'); ?>"></script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
