<?php
/**
 * Admin - Staff Editor
 * Create or edit a single staff profile: identity, position/department,
 * photo, biography, contact, program/project associations, publishing & SEO.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();
require_once INCLUDES_DIR . '/upload.php';

$staffId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isNew = ($staffId === 0);

$flashMessage = '';
$flashType = 'success';

$defaults = [
    'id' => 0, 'first_name' => '', 'middle_name' => '', 'last_name' => '', 'full_name' => '',
    'slug' => '', 'position_id' => '', 'department_id' => '', 'short_bio' => '', 'biography' => '',
    'photo' => '', 'email' => '', 'phone' => '', 'show_phone_publicly' => 0,
    'linkedin_url' => '', 'website_url' => '', 'employment_status' => 'full_time',
    'is_leadership' => 0, 'is_featured' => 0, 'is_public' => 1, 'status' => 'active',
    'seo_title' => '', 'seo_description' => '', 'og_image' => '',
];
$staff = $defaults;
$linkedProgramIds = [];
$linkedProjectIds = [];

if (!$isNew) {
    $found = StaffRepository::getById($staffId);
    if (!$found) {
        redirect('admin/staff');
    }
    $staff = array_merge($defaults, $found);
    $linkedProgramIds = array_column(StaffRepository::getProgramsForStaff($staffId), 'id');
    $linkedProjectIds = array_column(StaffRepository::getProjectsForStaff($staffId), 'id');
}

$pageTitle = ($isNew ? 'Add Staff Member' : 'Edit Staff Member') . ' | VJN Admin';
$activeNav = 'staff';

// ── Save ────────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $flashMessage = 'Security token expired. Please try again.';
        $flashType = 'danger';
    } else {
        $first  = trim($_POST['first_name'] ?? '');
        $middle = trim($_POST['middle_name'] ?? '');
        $last   = trim($_POST['last_name'] ?? '');
        $fullNameInput = trim($_POST['full_name'] ?? '');

        // If the admin filled the split name fields, generate full_name from
        // them; otherwise fall back to whatever was typed directly (keeps
        // legacy single-field records editable without forcing a split).
        $fullName = ($first !== '' || $last !== '')
            ? StaffRepository::buildFullName($first, $middle, $last)
            : $fullNameInput;

        $data = [
            'first_name'  => $first ?: null,
            'middle_name' => $middle ?: null,
            'last_name'   => $last ?: null,
            'full_name'   => $fullName,
            'name'        => $fullName, // legacy column kept in sync for any code still reading it
            'slug'        => trim($_POST['slug'] ?? ''),
            'position_id' => !empty($_POST['position_id']) ? (int)$_POST['position_id'] : null,
            'department_id' => !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null,
            'short_bio'   => trim($_POST['short_bio'] ?? '') ?: null,
            'biography'   => sanitizeRichText($_POST['biography'] ?? ''),
            'email'       => trim($_POST['email'] ?? '') ?: null,
            'phone'       => trim($_POST['phone'] ?? '') ?: null,
            'show_phone_publicly' => isset($_POST['show_phone_publicly']) ? 1 : 0,
            'linkedin_url' => trim($_POST['linkedin_url'] ?? '') ?: null,
            'website_url'  => trim($_POST['website_url'] ?? '') ?: null,
            'employment_status' => in_array($_POST['employment_status'] ?? '', StaffRepository::EMPLOYMENT_STATUSES, true) ? $_POST['employment_status'] : 'full_time',
            'is_leadership' => isset($_POST['is_leadership']) ? 1 : 0,
            'is_featured'   => isset($_POST['is_featured']) ? 1 : 0,
            'is_public'     => isset($_POST['is_public']) ? 1 : 0,
            'status'        => in_array($_POST['status'] ?? '', StaffRepository::STATUSES, true) ? $_POST['status'] : 'active',
            'seo_title'        => trim($_POST['seo_title'] ?? '') ?: null,
            'seo_description'  => trim($_POST['seo_description'] ?? '') ?: null,
        ];

        // Photo: keep current unless replaced, selected from MediaPicker, or explicitly removed
        $data['photo'] = !empty($_POST['remove_photo']) ? null : (!empty($_POST['photo_path']) ? trim($_POST['photo_path']) : ($staff['photo'] ?: null));

        $uploadError = '';
        if (!empty($_FILES['photo_upload']['name']) && $_FILES['photo_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
            $result = handleStaffPhotoUpload($_FILES['photo_upload']);
            if (!empty($result['success'])) {
                $data['photo'] = $result['stored'];
            } else {
                $uploadError = $result['error'] ?? 'Upload failed.';
            }
        }

        $programIds = array_map('intval', $_POST['program_ids'] ?? []);
        $projectIds = array_map('intval', $_POST['project_ids'] ?? []);

        if ($fullName === '') {
            $flashMessage = 'A full name (or first/last name) is required.';
            $flashType = 'danger';
        } elseif ($uploadError !== '') {
            $flashMessage = 'Photo upload failed: ' . $uploadError;
            $flashType = 'danger';
        } else {
            try {
                if ($isNew) {
                    $currentUser = currentUser();
                    $data['created_by'] = $currentUser['id'] ?? null;
                    $data['updated_by'] = $currentUser['id'] ?? null;
                    $newId = StaffRepository::create($data, $programIds, $projectIds);
                    logActivity('create', 'staff', 'Created staff record: ' . $fullName, (int)$newId);
                    redirect('admin/staff/editor?id=' . (int)$newId . '&saved=1');
                } else {
                    $currentUser = currentUser();
                    $data['updated_by'] = $currentUser['id'] ?? null;
                    StaffRepository::update($staffId, $data, $programIds, $projectIds);
                    logActivity('update', 'staff', 'Updated staff record: ' . $fullName, $staffId);
                    redirect('admin/staff/editor?id=' . $staffId . '&saved=1');
                }
            } catch (Exception $e) {
                $flashMessage = 'Could not save: ' . $e->getMessage();
                $flashType = 'danger';
            }
        }

        $staff = array_merge($staff, $data);
        $linkedProgramIds = $programIds;
        $linkedProjectIds = $projectIds;
    }
}

if (isset($_GET['saved'])) {
    $flashMessage = 'Saved.';
}

$departments = DepartmentRepository::getAll(true);
$positions = PositionRepository::getAll(true);
$allPrograms = Database::fetchAll("SELECT id, title FROM programs WHERE status = 'published' ORDER BY display_order");
$allProjects = Database::fetchAll("SELECT id, name, status FROM projects ORDER BY status, name");
$photoUrl = staffPhotoUrl($staff['photo']);

require_once INCLUDES_DIR . '/admin_header.php';
?>

<style>
.stf-panel { border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; }
.stf-panel > h2 { font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #475569; margin: 0; padding: 14px 18px; border-bottom: 1px solid #e2e8f0; }
.stf-body { padding: 18px; }
.stf-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.stf-hint { font-size: 11.5px; color: #64748b; }
.stf-photo-preview { width: 140px; height: 140px; border-radius: 50%; object-fit: cover; border: 3px solid #f1f5f9; }
.stf-photo-fallback { width: 140px; height: 140px; border-radius: 50%; background: #eff6ff; color: #0d47a1; display: flex; align-items: center; justify-content: center; font-size: 42px; font-weight: 700; border: 3px solid #f1f5f9; }
.stf-check-grid { max-height: 220px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px; }
.stf-check-grid .form-check { padding-top: 4px; padding-bottom: 4px; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-person-badge text-primary me-2"></i><?php echo $isNew ? 'Add Staff Member' : 'Edit Staff Member'; ?>
        </h1>
        <p class="text-muted mb-0 small">Appears in the public Staff Directory once Status is Active and Public Profile is on.</p>
    </div>
    <div class="d-flex gap-2">
        <?php if (!$isNew && $staff['is_public'] && $staff['status'] === 'active'): ?>
            <a href="<?php echo url('staff/' . $staff['slug']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-eye me-1"></i> Preview Public Profile
            </a>
        <?php endif; ?>
        <a href="<?php echo url('admin/staff'); ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to list
        </a>
    </div>
</div>

<?php if ($flashMessage): ?>
<div class="alert alert-<?php echo e($flashType); ?> alert-dismissible fade show rounded-3 border-0 shadow-sm">
    <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" id="staffForm">
    <?php echo csrfField(); ?>

    <div class="row g-4">
        <!-- ============================ Main column ============================ -->
        <div class="col-lg-8">

            <div class="stf-panel mb-4">
                <h2>Identity</h2>
                <div class="stf-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="stf-label">First Name</div>
                            <input type="text" name="first_name" class="form-control form-control-sm rounded-3" value="<?php echo attr($staff['first_name']); ?>" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <div class="stf-label">Middle Name</div>
                            <input type="text" name="middle_name" class="form-control form-control-sm rounded-3" value="<?php echo attr($staff['middle_name']); ?>" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <div class="stf-label">Last Name</div>
                            <input type="text" name="last_name" class="form-control form-control-sm rounded-3" value="<?php echo attr($staff['last_name']); ?>" maxlength="100">
                        </div>
                    </div>
                    <div class="mb-1">
                        <div class="stf-label">Full Name (display name) <span class="text-danger">*</span></div>
                        <input type="text" name="full_name" id="fullNameInput" class="form-control form-control-sm rounded-3" value="<?php echo attr($staff['full_name']); ?>" required maxlength="255">
                        <div class="stf-hint mt-1">Auto-fills from First/Last above. Legacy records may only have this field set — that's fine, it stays editable directly.</div>
                    </div>
                </div>
            </div>

            <div class="stf-panel mb-4">
                <h2>Role</h2>
                <div class="stf-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="stf-label">Position</div>
                            <select name="position_id" class="form-select form-select-sm rounded-3">
                                <option value="">— None —</option>
                                <?php foreach ($positions as $p): ?>
                                    <option value="<?php echo (int)$p['id']; ?>" <?php echo (string)$staff['position_id'] === (string)$p['id'] ? 'selected' : ''; ?>><?php echo e($p['title']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="stf-hint mt-1">Not listed? Add it under <a href="<?php echo url('admin/positions'); ?>" target="_blank">Admin → Positions</a>.</div>
                        </div>
                        <div class="col-md-6">
                            <div class="stf-label">Department</div>
                            <select name="department_id" class="form-select form-select-sm rounded-3">
                                <option value="">— None —</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?php echo (int)$d['id']; ?>" <?php echo (string)$staff['department_id'] === (string)$d['id'] ? 'selected' : ''; ?>><?php echo e($d['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="stf-label">Employment Status</div>
                            <select name="employment_status" class="form-select form-select-sm rounded-3">
                                <?php foreach (StaffRepository::EMPLOYMENT_STATUSES as $es): ?>
                                    <option value="<?php echo $es; ?>" <?php echo $staff['employment_status'] === $es ? 'selected' : ''; ?>><?php echo ucwords(str_replace('_', ' ', $es)); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stf-panel mb-4">
                <h2>Programs &amp; Projects</h2>
                <div class="stf-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="stf-label">Programs</div>
                            <div class="stf-check-grid">
                                <?php if (empty($allPrograms)): ?>
                                    <div class="stf-hint">No published programs yet.</div>
                                <?php endif; ?>
                                <?php foreach ($allPrograms as $prog): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="program_ids[]" value="<?php echo (int)$prog['id']; ?>" id="prog<?php echo (int)$prog['id']; ?>" <?php echo in_array($prog['id'], $linkedProgramIds) ? 'checked' : ''; ?>>
                                        <label class="form-check-label small" for="prog<?php echo (int)$prog['id']; ?>"><?php echo e($prog['title']); ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="stf-hint mt-1">Leave all unchecked for organization-wide staff.</div>
                        </div>
                        <div class="col-md-6">
                            <div class="stf-label">Projects</div>
                            <div class="stf-check-grid">
                                <?php if (empty($allProjects)): ?>
                                    <div class="stf-hint">No projects yet.</div>
                                <?php endif; ?>
                                <?php foreach ($allProjects as $proj): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="project_ids[]" value="<?php echo (int)$proj['id']; ?>" id="proj<?php echo (int)$proj['id']; ?>" <?php echo in_array($proj['id'], $linkedProjectIds) ? 'checked' : ''; ?>>
                                        <label class="form-check-label small" for="proj<?php echo (int)$proj['id']; ?>"><?php echo e($proj['name']); ?> <span class="text-muted">(<?php echo e($proj['status']); ?>)</span></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stf-panel mb-4">
                <h2>Biography</h2>
                <div class="stf-body">
                    <div class="mb-3">
                        <div class="stf-label">Short Bio <span class="text-muted fw-normal">— one or two sentences, used on the directory card</span></div>
                        <textarea name="short_bio" class="form-control form-control-sm rounded-3" rows="2" maxlength="300"><?php echo e($staff['short_bio']); ?></textarea>
                    </div>
                    <div class="mb-0">
                        <div class="stf-label">Full Biography <span class="text-muted fw-normal">— shown on the profile page</span></div>
                        <textarea name="biography" id="biographyEditor"><?php echo $staff['biography']; ?></textarea>
                        <div class="stf-hint mt-1">Only VJN-provided information — nothing here is auto-generated.</div>
                    </div>
                </div>
            </div>

            <div class="stf-panel mb-4">
                <h2>Photo</h2>
                <div class="stf-body">
                    <div class="d-flex align-items-center gap-4 flex-wrap">
                        <div id="staffPhotoPreviewWrapper">
                            <?php if ($photoUrl): ?>
                                <img src="<?php echo attr($photoUrl); ?>" id="staffPhotoPreview" alt="" class="stf-photo-preview">
                            <?php else: ?>
                                <div class="stf-photo-fallback" id="staffPhotoFallback"><?php echo e(strtoupper(substr($staff['full_name'] ?: '?', 0, 1))); ?></div>
                                <img src="" id="staffPhotoPreview" alt="" class="stf-photo-preview d-none">
                            <?php endif; ?>
                        </div>
                        <div class="flex-grow-1" style="min-width: 240px;">
                            <input type="hidden" name="photo_path" id="staffPhotoPath" value="<?php echo attr($staff['photo']); ?>">
                            <div class="d-flex gap-2 mb-2">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold" onclick="MediaPicker.open({type: 'image', title: 'Select Staff Portrait Photo', onSelect: (m) => { document.getElementById('staffPhotoPath').value = m.file_path; const img = document.getElementById('staffPhotoPreview'); const fb = document.getElementById('staffPhotoFallback'); if (img) { img.src = m.file_url; img.classList.remove('d-none'); } if (fb) fb.classList.add('d-none'); }})">
                                    <i class="bi bi-folder2-open me-1"></i> Choose from Media Library
                                </button>
                            </div>
                            <div class="small text-muted mb-1">Or upload new portrait file:</div>
                            <input type="file" name="photo_upload" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm rounded-3 mb-2">
                            <?php if ($staff['photo']): ?>
                                <div class="form-check form-check-sm">
                                    <input class="form-check-input" type="checkbox" name="remove_photo" value="1" id="rmPhoto">
                                    <label class="form-check-label small text-danger" for="rmPhoto">Remove current photo</label>
                                </div>
                            <?php endif; ?>
                            <div class="stf-hint mt-1">JPG, PNG or WebP up to <?php echo readableFileSize(UPLOAD_MAX_SIZE_IMAGE); ?>.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stf-panel mb-4">
                <h2>Contact <span class="text-muted fw-normal text-lowercase">— optional, professional only</span></h2>
                <div class="stf-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="stf-label">Email</div>
                            <input type="email" name="email" class="form-control form-control-sm rounded-3" value="<?php echo attr($staff['email']); ?>">
                        </div>
                        <div class="col-md-6">
                            <div class="stf-label">Phone</div>
                            <input type="tel" name="phone" class="form-control form-control-sm rounded-3" value="<?php echo attr($staff['phone']); ?>">
                            <div class="form-check form-check-sm mt-1">
                                <input class="form-check-input" type="checkbox" name="show_phone_publicly" value="1" id="showPhone" <?php echo $staff['show_phone_publicly'] ? 'checked' : ''; ?>>
                                <label class="form-check-label small" for="showPhone">Show phone number on the public profile</label>
                            </div>
                            <div class="stf-hint">Off by default — personal mobile numbers are not shown publicly unless explicitly enabled.</div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="stf-label">LinkedIn URL</div>
                            <input type="url" name="linkedin_url" class="form-control form-control-sm rounded-3" value="<?php echo attr($staff['linkedin_url']); ?>" placeholder="https://linkedin.com/in/...">
                        </div>
                        <div class="col-md-6">
                            <div class="stf-label">Other Professional Link</div>
                            <input type="url" name="website_url" class="form-control form-control-sm rounded-3" value="<?php echo attr($staff['website_url']); ?>" placeholder="https://...">
                        </div>
                    </div>
                </div>
            </div>

            <div class="stf-panel">
                <h2>SEO</h2>
                <div class="stf-body">
                    <div class="mb-3">
                        <div class="stf-label">SEO Title</div>
                        <input type="text" name="seo_title" class="form-control form-control-sm rounded-3" value="<?php echo attr($staff['seo_title']); ?>" placeholder="<?php echo attr(($staff['full_name'] ?: 'Name') . ' | Vision Jeunesse Nouvelle'); ?>" maxlength="255">
                    </div>
                    <div class="mb-0">
                        <div class="stf-label">Meta Description</div>
                        <textarea name="seo_description" class="form-control form-control-sm rounded-3" rows="2" maxlength="500"><?php echo e($staff['seo_description']); ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================ Side column ============================ -->
        <div class="col-lg-4">
            <div class="stf-panel mb-4" style="position: sticky; top: 20px;">
                <h2>Publishing</h2>
                <div class="stf-body">
                    <div class="mb-3">
                        <div class="stf-label">Status</div>
                        <select name="status" class="form-select form-select-sm rounded-3">
                            <?php foreach (StaffRepository::STATUSES as $st): ?>
                                <option value="<?php echo $st; ?>" <?php echo $staff['status'] === $st ? 'selected' : ''; ?>><?php echo ucwords(str_replace('_', ' ', $st)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_public" id="isPublic" <?php echo $staff['is_public'] ? 'checked' : ''; ?>>
                        <label class="form-check-label small fw-semibold" for="isPublic">Public Profile</label>
                        <div class="stf-hint">Separate from Status — a record can stay Active in the system while hidden from the public directory.</div>
                    </div>

                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_leadership" id="isLeadership" <?php echo $staff['is_leadership'] ? 'checked' : ''; ?>>
                        <label class="form-check-label small fw-semibold" for="isLeadership">Leadership</label>
                        <div class="stf-hint">Shows in the Leadership band, separate from the department groups. Set explicitly — never inferred from job title.</div>
                    </div>

                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_featured" id="isFeatured" <?php echo $staff['is_featured'] ? 'checked' : ''; ?>>
                        <label class="form-check-label small fw-semibold" for="isFeatured">Featured</label>
                        <div class="stf-hint">Eligible for the homepage "Meet the Team" section.</div>
                    </div>
                </div>
            </div>

            <div class="stf-panel mb-4">
                <h2>URL Slug</h2>
                <div class="stf-body">
                    <input type="text" name="slug" class="form-control form-control-sm rounded-3" value="<?php echo attr($staff['slug']); ?>" placeholder="auto-generated from name">
                    <div class="stf-hint mt-1">
                        <?php if (!$isNew): ?>
                            Live at: <code><?php echo attr(url('staff/' . ($staff['slug'] ?: '…'))); ?></code><br>
                        <?php endif; ?>
                        Leave blank to auto-generate from the full name.
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary rounded-3 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Save
                </button>
                <a href="<?php echo url('admin/staff'); ?>" class="btn btn-light border rounded-3">Cancel</a>
            </div>
        </div>
    </div>
</form>

<script src="<?php echo asset('vendor/tinymce/tinymce.min.js'); ?>"></script>
<script>
// Full name auto-fills from first/middle/last, but stays directly editable —
// legacy records only ever have this field populated.
(function () {
    var first = document.querySelector('[name="first_name"]');
    var middle = document.querySelector('[name="middle_name"]');
    var last = document.querySelector('[name="last_name"]');
    var full = document.getElementById('fullNameInput');
    var touched = false;
    full.addEventListener('input', function () { touched = true; });
    [first, middle, last].forEach(function (el) {
        el.addEventListener('input', function () {
            if (touched && full.value.trim() !== '') return;
            var parts = [first.value, middle.value, last.value].map(function (s) { return s.trim(); }).filter(Boolean);
            full.value = parts.join(' ');
        });
    });
})();

tinymce.init({
    selector: '#biographyEditor',
    license_key: 'gpl',
    base_url: (window.SITE_URL || '') + '/assets/vendor/tinymce',
    suffix: '.min',
    height: 320,
    menubar: false,
    plugins: ['lists', 'link', 'wordcount'],
    toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link | removeformat',
    block_formats: 'Paragraph=p; Heading 3=h3; Heading 4=h4; Quote=blockquote',
    content_style: "body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 14px; line-height: 1.6; }",
    entity_encoding: 'raw',
});
</script>
<script src="<?php echo asset('js/media-picker.js'); ?>"></script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
