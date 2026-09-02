<?php
/**
 * Admin Gallery CMS — Album Editor
 * Handles creation and editing of visual story albums with full relational connections.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

require_once APP_ROOT . '/repositories/GalleryRepository.php';
require_once APP_ROOT . '/repositories/ProgramRepository.php';
require_once APP_ROOT . '/repositories/EventRepository.php';

$albumId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = ($albumId > 0);

$album = null;
if ($isEdit) {
    $album = GalleryRepository::getById($albumId);
    if (!$album) {
        setFlash('error', 'Album not found.');
        redirect(url('admin/gallery'));
    }
}

$pageTitle = ($isEdit ? 'Edit Album: ' . $album['title'] : 'Create Gallery Album') . ' | VJN Admin';
$activeNav = 'gallery';

$flashError = '';
$flashSuccess = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!validateCsrfToken($token)) {
        $flashError = 'CSRF security token invalid. Please try again.';
    } else {
        $data = [
            'title'           => trim($_POST['title'] ?? ''),
            'slug'            => trim($_POST['slug'] ?? ''),
            'description'     => trim($_POST['description'] ?? ''),
            'category'        => trim($_POST['category'] ?? ''),
            'cover_media_id'  => !empty($_POST['cover_media_id']) ? (int)$_POST['cover_media_id'] : null,
            'program_id'      => !empty($_POST['program_id']) ? (int)$_POST['program_id'] : null,
            'project_id'      => !empty($_POST['project_id']) ? (int)$_POST['project_id'] : null,
            'event_id'        => !empty($_POST['event_id']) ? (int)$_POST['event_id'] : null,
            'album_date'      => !empty($_POST['album_date']) ? $_POST['album_date'] : null,
            'location'        => trim($_POST['location'] ?? ''),
            'photographer'    => trim($_POST['photographer'] ?? ''),
            'status'          => $_POST['status'] ?? 'published',
            'is_featured'     => isset($_POST['is_featured']) ? 1 : 0,
            'display_order'   => (int)($_POST['display_order'] ?? 0),
            'seo_title'       => trim($_POST['seo_title'] ?? ''),
            'seo_description' => trim($_POST['seo_description'] ?? '')
        ];

        if (empty($data['title'])) {
            $flashError = 'Please enter an album title.';
        } else {
            if ($isEdit) {
                $res = GalleryRepository::updateAlbum($albumId, $data, currentUserId());
                if ($res['success']) {
                    if (isset($_POST['save_and_manage_photos'])) {
                        redirect(url('admin/gallery/photos?id=' . $albumId));
                    }
                    $flashSuccess = 'Album updated successfully.';
                    $album = GalleryRepository::getById($albumId);
                } else {
                    $flashError = $res['error'] ?? 'Could not update album.';
                }
            } else {
                $res = GalleryRepository::createAlbum($data, currentUserId());
                if ($res['success']) {
                    $newId = $res['album_id'];
                    if (isset($_POST['save_and_manage_photos'])) {
                        redirect(url('admin/gallery/photos?id=' . $newId));
                    } else {
                        setFlash('success', 'Album created successfully.');
                        redirect(url('admin/gallery/editor?id=' . $newId));
                    }
                } else {
                    $flashError = $res['error'] ?? 'Could not create album.';
                }
            }
        }
    }
}

// Fetch Relations
$programs = Database::fetchAll("SELECT id, title FROM programs WHERE status = 'published' ORDER BY display_order ASC, title ASC");
$projects = Database::fetchAll("SELECT id, program_id, name FROM projects ORDER BY name ASC");
$events = Database::fetchAll("SELECT id, title, event_date FROM events ORDER BY event_date DESC LIMIT 30");

// Default Category Options
$standardCategories = [
    'Sports & Culture',
    'Education',
    'Economic Empowerment',
    'Peace Building',
    'Health',
    'Community',
    'Events',
    'Youth',
    'Projects'
];

require_once INCLUDES_DIR . '/admin_header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <a href="<?php echo url('admin/gallery'); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Back to Albums
            </a>
            <span class="text-muted">/</span>
            <span class="small text-muted fw-semibold"><?php echo $isEdit ? 'Edit Visual Story' : 'New Visual Story'; ?></span>
        </div>
        <h1 class="h3 fw-bold text-dark mb-0"><?php echo $isEdit ? e($album['title']) : 'Create Visual Album'; ?></h1>
    </div>

    <div class="d-flex gap-2">
        <?php if ($isEdit): ?>
            <a href="<?php echo url('gallery/' . $album['slug']); ?>" target="_blank" class="btn btn-outline-secondary rounded-pill px-3 fw-medium">
                <i class="bi bi-eye me-1"></i> Preview Live
            </a>
            <a href="<?php echo url('admin/gallery/photos?id=' . $album['id']); ?>" class="btn btn-outline-primary rounded-pill px-3 fw-semibold">
                <i class="bi bi-images me-1"></i> Manage Photos (<?php echo (int)($album['photo_count'] ?? 0); ?>)
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($flashError)): ?>
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo e($flashError); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (!empty($flashSuccess)): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?php echo e($flashSuccess); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<form method="POST" action="<?php echo $isEdit ? url('admin/gallery/editor?id=' . $albumId) : url('admin/gallery/editor'); ?>">
    <?php echo csrfField(); ?>

    <div class="row g-4">
        <!-- ══════════════════════════════════════════════════════════════════
             LEFT COLUMN: MAIN DETAILS
        ══════════════════════════════════════════════════════════════════ -->
        <div class="col-lg-8">
            <!-- Basic Information Card -->
            <div class="card border-0 shadow-sm rounded-3 p-4 bg-white mb-4">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-card-text me-2 text-primary"></i> Album Information</h5>

                <!-- Title -->
                <div class="mb-3">
                    <label for="albumTitle" class="form-label fw-semibold text-dark">Album Title <span class="text-danger">*</span></label>
                    <input type="text"
                           name="title"
                           id="albumTitle"
                           class="form-control form-control-lg"
                           placeholder="e.g. Youth Leadership & Peace Forum 2026"
                           value="<?php echo attr($album['title'] ?? ''); ?>"
                           required>
                </div>

                <!-- Slug -->
                <div class="mb-3">
                    <label for="albumSlug" class="form-label fw-semibold text-dark d-flex justify-content-between align-items-center">
                        <span>URL Slug <span class="text-danger">*</span></span>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" onclick="toggleSlugLock(this)">
                            <i class="bi bi-lock-fill text-muted" id="slugLockIcon"></i> Unlock
                        </button>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted small">/gallery/</span>
                        <input type="text"
                               name="slug"
                               id="albumSlug"
                               class="form-control font-monospace"
                               placeholder="youth-leadership-peace-forum-2026"
                               value="<?php echo attr($album['slug'] ?? ''); ?>"
                               <?php echo $isEdit ? 'readonly' : ''; ?>>
                    </div>
                    <div class="form-text small">Unique SEO URL path for the album.</div>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="albumDesc" class="form-label fw-semibold text-dark">Editorial Description</label>
                    <textarea name="description"
                              id="albumDesc"
                              rows="5"
                              class="form-control"
                              placeholder="Describe the context, participants, activities, and achievements captured in this photo album..."><?php echo e($album['description'] ?? ''); ?></textarea>
                    <div class="form-text small">Brief institutional narrative about these photographs.</div>
                </div>

                <!-- Category, Date & Location -->
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="albumCategory" class="form-label fw-semibold text-dark">Category</label>
                        <select name="category" id="albumCategory" class="form-select">
                            <option value="">Select Category</option>
                            <?php 
                            $currCat = $album['category'] ?? '';
                            foreach ($standardCategories as $sc): 
                            ?>
                                <option value="<?php echo attr($sc); ?>" <?php echo $currCat === $sc ? 'selected' : ''; ?>>
                                    <?php echo e($sc); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="albumDate" class="form-label fw-semibold text-dark">Album Date</label>
                        <input type="date"
                               name="album_date"
                               id="albumDate"
                               class="form-control"
                               value="<?php echo attr($album['album_date'] ?? date('Y-m-d')); ?>">
                    </div>

                    <div class="col-md-4">
                        <label for="albumLocation" class="form-label fw-semibold text-dark">Location</label>
                        <input type="text"
                               name="location"
                               id="albumLocation"
                               class="form-control"
                               placeholder="e.g. Rubavu, Rwanda"
                               value="<?php echo attr($album['location'] ?? 'Rubavu District, Rwanda'); ?>">
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label for="albumPhotographer" class="form-label fw-semibold text-dark">Photographer / Credit</label>
                        <input type="text"
                               name="photographer"
                               id="albumPhotographer"
                               class="form-control"
                               placeholder="e.g. VJN Media Office"
                               value="<?php echo attr($album['photographer'] ?? 'VJN Media Office'); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="displayOrder" class="form-label fw-semibold text-dark">Display Order</label>
                        <input type="number"
                               name="display_order"
                               id="displayOrder"
                               class="form-control"
                               value="<?php echo (int)($album['display_order'] ?? 0); ?>"
                               min="0">
                        <div class="form-text small">Lower numbers appear first.</div>
                    </div>
                </div>
            </div>

            <!-- Relational Content Connections Card -->
            <div class="card border-0 shadow-sm rounded-3 p-4 bg-white mb-4">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-link-45deg me-2 text-primary"></i> Content Relationships (Optional)</h5>
                <p class="small text-muted mb-3">Associate this album with programs, projects, or events to automatically display related photo stories across the website.</p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="relProgram" class="form-label fw-semibold text-dark">Related Program</label>
                        <select name="program_id" id="relProgram" class="form-select form-select-sm">
                            <option value="">None (General)</option>
                            <?php 
                            $selProg = $album['program_id'] ?? null;
                            foreach ($programs as $prg): 
                            ?>
                                <option value="<?php echo $prg['id']; ?>" <?php echo $selProg == $prg['id'] ? 'selected' : ''; ?>>
                                    <?php echo e($prg['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="relProject" class="form-label fw-semibold text-dark">Related Project</label>
                        <select name="project_id" id="relProject" class="form-select form-select-sm">
                            <option value="">None</option>
                            <?php 
                            $selPrj = $album['project_id'] ?? null;
                            foreach ($projects as $pj): 
                            ?>
                                <option value="<?php echo $pj['id']; ?>" <?php echo $selPrj == $pj['id'] ? 'selected' : ''; ?>>
                                    <?php echo e($pj['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="relEvent" class="form-label fw-semibold text-dark">Related Event</label>
                        <select name="event_id" id="relEvent" class="form-select form-select-sm">
                            <option value="">None</option>
                            <?php 
                            $selEv = $album['event_id'] ?? null;
                            foreach ($events as $ev): 
                            ?>
                                <option value="<?php echo $ev['id']; ?>" <?php echo $selEv == $ev['id'] ? 'selected' : ''; ?>>
                                    <?php echo e($ev['title']); ?> (<?php echo date('M Y', strtotime($ev['event_date'])); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- SEO & Meta Tags Card -->
            <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-search me-2 text-primary"></i> SEO & Social Metadata</h5>

                <div class="mb-3">
                    <label for="seoTitle" class="form-label fw-semibold text-dark">Custom SEO Title</label>
                    <input type="text"
                           name="seo_title"
                           id="seoTitle"
                           class="form-control"
                           placeholder="Leave empty to use Album Title automatically"
                           value="<?php echo attr($album['seo_title'] ?? ''); ?>">
                </div>

                <div>
                    <label for="seoDesc" class="form-label fw-semibold text-dark">SEO Meta Description</label>
                    <textarea name="seo_description"
                              id="seoDesc"
                              rows="3"
                              class="form-control"
                              placeholder="Brief summary for search engine snippet and social cards..."><?php echo e($album['seo_description'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════════════════════════════════
             RIGHT COLUMN: COVER PHOTO & PUBLISHING CONTROLS
        ══════════════════════════════════════════════════════════════════ -->
        <div class="col-lg-4">
            <!-- Publishing Controls Card -->
            <div class="card border-0 shadow-sm rounded-3 p-4 bg-white mb-4">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-gear-fill me-2 text-primary"></i> Publishing</h5>

                <!-- Status -->
                <div class="mb-3">
                    <label class="form-label fw-semibold text-dark">Status</label>
                    <select name="status" class="form-select">
                        <option value="published" <?php echo ($album['status'] ?? 'published') === 'published' ? 'selected' : ''; ?>>Published (Live)</option>
                        <option value="draft" <?php echo ($album['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft (Internal)</option>
                        <option value="archived" <?php echo ($album['status'] ?? '') === 'archived' ? 'selected' : ''; ?>>Archived</option>
                    </select>
                </div>

                <!-- Featured Switch -->
                <div class="form-check form-switch mb-4 p-3 bg-light rounded-3">
                    <input class="form-check-input ms-0 me-3"
                           type="checkbox"
                           name="is_featured"
                           id="isFeaturedSwitch"
                           value="1"
                           <?php echo !empty($album['is_featured']) ? 'checked' : ''; ?>>
                    <label class="form-check-label fw-semibold text-dark cursor-pointer" for="isFeaturedSwitch">
                        Feature this Album
                        <div class="small text-muted fw-normal">Highlight at top of public gallery</div>
                    </label>
                </div>

                <!-- Submission Actions -->
                <div class="d-grid gap-2">
                    <button type="submit" name="save" class="btn btn-primary btn-lg rounded-pill fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                        <i class="bi bi-check2-circle me-1"></i> <?php echo $isEdit ? 'Update Album' : 'Save Album'; ?>
                    </button>

                    <button type="submit" name="save_and_manage_photos" value="1" class="btn btn-outline-primary rounded-pill fw-semibold">
                        <i class="bi bi-images me-1"></i> <?php echo $isEdit ? 'Save & Manage Photos' : 'Save & Add Photos'; ?>
                    </button>

                    <a href="<?php echo url('admin/gallery'); ?>" class="btn btn-outline-secondary rounded-pill">
                        Cancel
                    </a>
                </div>
            </div>

            <!-- Cover Photo Card (Powered by Central Media Library) -->
            <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
                <h5 class="fw-bold text-dark mb-2"><i class="bi bi-image me-2 text-primary"></i> Album Cover Photo</h5>
                <p class="small text-muted mb-3">Select a representative photo from the central Media Library or upload a new one.</p>

                <input type="hidden" name="cover_media_id" id="coverMediaId" value="<?php echo attr($album['cover_media_id'] ?? ''); ?>">

                <div class="rounded-3 overflow-hidden border bg-light text-center mb-3 position-relative" style="aspect-ratio: 16/10;">
                    <?php 
                        $hasCover = !empty($album['cover_url']);
                        $coverUrl = $hasCover ? $album['cover_url'] : '';
                    ?>
                    <img src="<?php echo $coverUrl; ?>"
                         id="coverPreview"
                         alt="Cover Preview"
                         class="w-100 h-100 object-fit-cover <?php echo $hasCover ? '' : 'd-none'; ?>">
                    
                    <div id="coverFallback" class="d-flex flex-column align-items-center justify-content-center h-100 p-4 text-muted <?php echo $hasCover ? 'd-none' : ''; ?>">
                        <i class="bi bi-camera display-4 text-secondary mb-2"></i>
                        <span class="small">No cover photo selected</span>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="button"
                            class="btn btn-outline-primary btn-sm rounded-pill flex-grow-1 fw-semibold"
                            onclick="MediaPicker.open({
                                type: 'image',
                                title: 'Select Album Cover Photo',
                                onSelect: (m) => {
                                    document.getElementById('coverMediaId').value = m.id;
                                    const img = document.getElementById('coverPreview');
                                    const fb = document.getElementById('coverFallback');
                                    img.src = m.file_url;
                                    img.classList.remove('d-none');
                                    fb.classList.add('d-none');
                                }
                            })">
                        <i class="bi bi-folder2-open me-1"></i> Choose from Media Library
                    </button>

                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill" onclick="removeCoverPhoto()" title="Clear cover photo">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script src="<?php echo asset('js/media-picker.js'); ?>"></script>
<script>
// Auto Slug Generator
let isSlugLocked = <?php echo $isEdit ? 'true' : 'false'; ?>;
const titleInput = document.getElementById('albumTitle');
const slugInput = document.getElementById('albumSlug');

if (titleInput && slugInput) {
    titleInput.addEventListener('input', () => {
        if (!isSlugLocked) {
            slugInput.value = generateSlug(titleInput.value);
        }
    });
}

function generateSlug(text) {
    return text.toString().toLowerCase().trim()
        .replace(/\s+/g, '-')
        .replace(/[^\w\-]+/g, '')
        .replace(/\-\-+/g, '-')
        .replace(/^-+/, '')
        .replace(/-+$/, '');
}

function toggleSlugLock(btn) {
    isSlugLocked = !isSlugLocked;
    slugInput.readOnly = isSlugLocked;
    const icon = document.getElementById('slugLockIcon');
    if (isSlugLocked) {
        icon.className = 'bi bi-lock-fill text-muted';
        btn.innerHTML = '<i class="bi bi-lock-fill text-muted" id="slugLockIcon"></i> Unlock';
    } else {
        icon.className = 'bi bi-unlock-fill text-primary';
        btn.innerHTML = '<i class="bi bi-unlock-fill text-primary" id="slugLockIcon"></i> Lock';
        slugInput.focus();
    }
}

function removeCoverPhoto() {
    document.getElementById('coverMediaId').value = '';
    const img = document.getElementById('coverPreview');
    const fb = document.getElementById('coverFallback');
    img.src = '';
    img.classList.add('d-none');
    fb.classList.remove('d-none');
}
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
