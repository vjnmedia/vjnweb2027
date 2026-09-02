<?php
/**
 * Admin Gallery CMS — Album Photos Manager
 * Drag-and-drop reordering, bulk MediaPicker selection, caption editing, and cover photo assignment.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

require_once APP_ROOT . '/repositories/GalleryRepository.php';

$albumId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
if ($albumId <= 0) {
    setFlash('error', 'Invalid album ID.');
    redirect(url('admin/gallery'));
}

$album = GalleryRepository::getById($albumId);
if (!$album) {
    setFlash('error', 'Album not found.');
    redirect(url('admin/gallery'));
}

$photos = GalleryRepository::getAlbumPhotos($albumId, 1, 300);
$photoCount = count($photos);

$pageTitle = 'Manage Photos: ' . $album['title'] . ' | VJN Admin';
$activeNav = 'gallery';

require_once INCLUDES_DIR . '/admin_header.php';
?>

<style>
.photo-sortable-grid .sortable-card {
    position: relative;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.photo-sortable-grid .sortable-card:hover {
    box-shadow: 0 8px 20px -4px rgba(15, 23, 42, 0.12);
}
.sortable-thumb-wrap {
    position: relative;
    aspect-ratio: 4 / 3;
    background: #0f172a;
    overflow: hidden;
}
.sortable-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.drag-handle {
    cursor: grab;
    position: absolute;
    top: 8px;
    left: 8px;
    background: rgba(15, 23, 42, 0.75);
    color: #ffffff;
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 0.8rem;
    z-index: 3;
}
.drag-handle:active {
    cursor: grabbing;
}
.cover-badge-corner {
    position: absolute;
    top: 8px;
    right: 8px;
    background: #eab308;
    color: #0f172a;
    font-weight: 700;
    font-size: 0.72rem;
    padding: 3px 8px;
    border-radius: 20px;
    z-index: 3;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
.sortable-ghost {
    opacity: 0.4;
    border: 2px dashed #0d47a1 !important;
}
</style>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <a href="<?php echo url('admin/gallery'); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Albums
            </a>
            <span class="text-muted">/</span>
            <span class="small text-muted fw-semibold"><?php echo e($album['title']); ?></span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <h1 class="h3 fw-bold text-dark mb-0"><?php echo e($album['title']); ?></h1>
            <span class="badge bg-primary rounded-pill px-3 py-2" id="headerPhotoCounter">
                <i class="bi bi-images me-1"></i> <span id="photoCountDisplay"><?php echo $photoCount; ?></span> Photos
            </span>
        </div>
    </div>

    <div class="d-flex gap-2">
        <a href="<?php echo url('gallery/' . $album['slug']); ?>" target="_blank" class="btn btn-outline-secondary rounded-pill px-3 fw-medium">
            <i class="bi bi-eye me-1"></i> Preview Live
        </a>
        <a href="<?php echo url('admin/gallery/editor?id=' . $album['id']); ?>" class="btn btn-outline-secondary rounded-pill px-3 fw-medium">
            <i class="bi bi-pencil me-1"></i> Edit Details
        </a>
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);" onclick="openMediaPickerForAlbum()">
            <i class="bi bi-plus-lg me-1"></i> Add Photos from Media Library
        </button>
    </div>
</div>

<!-- Helpful Info Banner -->
<div class="alert alert-info border-0 shadow-sm rounded-3 py-2 px-3 mb-4 d-flex align-items-center justify-content-between small">
    <div>
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>Tip:</strong> Drag and drop photo cards to reorder. Removing a photo from an album <em>only removes the relationship</em> — the image remains safe in the Media Library.
    </div>
    <span class="text-muted small">Auto-saves order</span>
</div>

<!-- ══════════════════════════════════════════════════════════════════════════
     PHOTOS REORDERABLE GRID
══════════════════════════════════════════════════════════════════════════ -->
<div id="albumPhotosContainer">
    <?php if (!empty($photos)): ?>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 photo-sortable-grid" id="sortablePhotoList">
            <?php foreach ($photos as $p): 
                $thumb = !empty($p['thumbnail_url']) ? $p['thumbnail_url'] : $p['file_url'];
                $isCover = ($album['cover_media_id'] == $p['media_id'] || !empty($p['is_cover']));
                $caption = $p['custom_caption'] ?: ($p['media_caption'] ?: $p['media_title']);
            ?>
            <div class="col photo-item" data-media-id="<?php echo $p['media_id']; ?>" id="photo-card-<?php echo $p['media_id']; ?>">
                <div class="sortable-card h-100 d-flex flex-column">
                    <div class="sortable-thumb-wrap">
                        <div class="drag-handle" title="Drag to reorder"><i class="bi bi-grip-vertical"></i></div>
                        
                        <span class="cover-badge-corner cover-indicator <?php echo $isCover ? '' : 'd-none'; ?>">
                            <i class="bi bi-star-fill me-1"></i> Cover
                        </span>

                        <img src="<?php echo $thumb; ?>" alt="<?php echo attr($p['display_alt']); ?>" class="sortable-thumb" loading="lazy">
                    </div>

                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="small fw-semibold text-truncate text-dark mb-1" title="<?php echo attr($p['original_name']); ?>">
                            <?php echo e($p['original_name']); ?>
                        </div>
                        
                        <div class="small text-muted text-truncate mb-3 caption-text" id="caption-preview-<?php echo $p['media_id']; ?>" title="<?php echo attr($caption); ?>">
                            <?php echo !empty($caption) ? e($caption) : '<span class="fst-italic text-black-50">No caption</span>'; ?>
                        </div>

                        <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between">
                            <!-- Action Buttons -->
                            <div class="btn-group btn-group-sm">
                                <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        onclick="setCover(<?php echo $p['media_id']; ?>)"
                                        title="Set as album cover photo">
                                    <i class="bi bi-star"></i> Cover
                                </button>
                                <button type="button"
                                        class="btn btn-outline-secondary btn-sm"
                                        onclick="editCaption(<?php echo $p['media_id']; ?>, '<?php echo addslashes($p['custom_caption'] ?? ''); ?>')"
                                        title="Edit Caption">
                                    <i class="bi bi-chat-text"></i>
                                </button>
                            </div>

                            <button type="button"
                                    class="btn btn-outline-danger btn-sm rounded-circle p-1 d-flex align-items-center justify-content-center"
                                    style="width: 28px; height: 28px;"
                                    onclick="removePhoto(<?php echo $p['media_id']; ?>)"
                                    title="Remove from album">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5 bg-white rounded-4 border p-5 shadow-sm" id="emptyPhotosState">
            <div class="rounded-circle bg-light d-inline-flex p-4 mb-3 text-secondary">
                <i class="bi bi-images display-4 text-muted"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">No photos in this album yet</h4>
            <p class="text-muted mb-4" style="max-width: 480px; margin: 0 auto;">
                Select photos from the VJN Central Media Library or upload new photographs to populate this album.
            </p>
            <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);" onclick="openMediaPickerForAlbum()">
                <i class="bi bi-plus-lg me-1"></i> Add Photos from Media Library
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Caption Modal -->
<div class="modal fade" id="captionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border-0 shadow-lg">
            <div class="modal-header border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold text-dark"><i class="bi bi-chat-text me-2 text-primary"></i> Edit Photo Caption</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="captionMediaId" value="">
                <div class="mb-3">
                    <label for="captionTextInput" class="form-label fw-semibold text-dark">Album-Specific Caption</label>
                    <textarea id="captionTextInput" class="form-control" rows="3" placeholder="e.g. Young participants during vocational training in Rubavu..."></textarea>
                    <div class="form-text small">This caption will be displayed in this album's lightbox.</div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top py-3 px-4">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" onclick="saveCaption()">Save Caption</button>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo asset('js/media-picker.js'); ?>"></script>
<!-- Include HTML5 Drag & Drop or SortableJS if available, with robust native drag & drop fallback -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
const albumId = <?php echo $albumId; ?>;
const csrfToken = '<?php echo csrfToken(); ?>';

document.addEventListener('DOMContentLoaded', () => {
    initSortable();
});

function initSortable() {
    const grid = document.getElementById('sortablePhotoList');
    if (grid && typeof Sortable !== 'undefined') {
        new Sortable(grid, {
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'sortable-ghost',
            onEnd: () => {
                saveOrder();
            }
        });
    }
}

function saveOrder() {
    const items = document.querySelectorAll('#sortablePhotoList .photo-item');
    const orderedIds = Array.from(items).map(el => el.getAttribute('data-media-id'));

    const formData = new FormData();
    formData.append('album_id', albumId);
    formData.append('ordered_ids', JSON.stringify(orderedIds));
    formData.append('csrf_token', csrfToken);

    fetch('<?php echo url("api/gallery/reorder_photos.php"); ?>', {
        method: 'POST',
        body: formData
    });
}

function openMediaPickerForAlbum() {
    MediaPicker.open({
        type: 'image',
        multiple: true,
        title: 'Select Photos for "<?php echo addslashes($album['title']); ?>"',
        onSelect: (selectedItems) => {
            const mediaIds = selectedItems.map(item => item.id);
            if (!mediaIds.length) return;

            const formData = new FormData();
            formData.append('album_id', albumId);
            formData.append('media_ids', JSON.stringify(mediaIds));
            formData.append('csrf_token', csrfToken);

            fetch('<?php echo url("api/gallery/add_photos.php"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    window.location.reload();
                } else {
                    alert(res.error || 'Could not add photos to album.');
                }
            });
        }
    });
}

function setCover(mediaId) {
    const formData = new FormData();
    formData.append('album_id', albumId);
    formData.append('media_id', mediaId);
    formData.append('csrf_token', csrfToken);

    fetch('<?php echo url("api/gallery/set_cover.php"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            // Update cover badges in UI
            document.querySelectorAll('.cover-indicator').forEach(el => el.classList.add('d-none'));
            const activeCard = document.getElementById('photo-card-' + mediaId);
            if (activeCard) {
                const b = activeCard.querySelector('.cover-indicator');
                if (b) b.classList.remove('d-none');
            }
        } else {
            alert(res.error || 'Could not set cover.');
        }
    });
}

function editCaption(mediaId, currentCaption) {
    document.getElementById('captionMediaId').value = mediaId;
    document.getElementById('captionTextInput').value = currentCaption || '';
    const modal = new bootstrap.Modal(document.getElementById('captionModal'));
    modal.show();
}

function saveCaption() {
    const mediaId = document.getElementById('captionMediaId').value;
    const caption = document.getElementById('captionTextInput').value;

    const formData = new FormData();
    formData.append('album_id', albumId);
    formData.append('media_id', mediaId);
    formData.append('caption', caption);
    formData.append('csrf_token', csrfToken);

    fetch('<?php echo url("api/gallery/update_caption.php"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            const preview = document.getElementById('caption-preview-' + mediaId);
            if (preview) {
                preview.textContent = caption || 'No caption';
            }
            bootstrap.Modal.getInstance(document.getElementById('captionModal')).hide();
        } else {
            alert(res.error || 'Could not save caption.');
        }
    });
}

function removePhoto(mediaId) {
    if (!confirm('Remove this photo from the album?\n\nNote: This removes the photo from this album only. The file in the Media Library will NOT be deleted.')) {
        return;
    }

    const formData = new FormData();
    formData.append('album_id', albumId);
    formData.append('media_id', mediaId);
    formData.append('csrf_token', csrfToken);

    fetch('<?php echo url("api/gallery/remove_photo.php"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            const card = document.getElementById('photo-card-' + mediaId);
            if (card) {
                card.remove();
                const remaining = document.querySelectorAll('#sortablePhotoList .photo-item').length;
                document.getElementById('photoCountDisplay').textContent = remaining;
                if (remaining === 0) {
                    window.location.reload();
                }
            }
        } else {
            alert(res.error || 'Could not remove photo.');
        }
    });
}
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
