<?php
/**
 * Admin Programs Editor
 * Create or edit VJN program with full CMS fields, activities manager,
 * impact stats manager, brochure selector, and SEO settings.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$pageTitle = 'Programs Editor | VJN Admin';
$activeNav = 'programs';

$programId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isNew = ($programId === 0);
$flashMessage = '';
$flashType = 'success';

// Load current program or set empty defaults
$program = $isNew ? [
    'id' => 0, 'title' => '', 'slug' => '', 'subtitle' => '',
    'short_description' => '', 'full_description' => '', 'areas_of_work' => '',
    'who_we_serve' => '', 'featured_image' => '', 'hero_image' => '',
    'icon' => 'bi-star', 'display_order' => 0, 'status' => 'draft',
    'is_featured' => 0, 'official_brochure_id' => null,
    'seo_title' => '', 'seo_description' => '', 'seo_keywords' => '', 'og_image' => ''
] : ProgramRepository::getById($programId);

if (!$program && !$isNew) {
    redirect('admin/programs');
}

$activities = !$isNew ? ProgramRepository::getActivities($programId, false) : [];
$impacts    = !$isNew ? ProgramRepository::getImpacts($programId, false) : [];

// Fetch available brochures from publications (program-brochure type)
$availableBrochures = Database::fetchAll(
    "SELECT pub.id, pub.title, pub.slug, pub.document_file, pub.program_id
     FROM publications pub
     INNER JOIN publication_types pt ON pub.publication_type_id = pt.id
     WHERE pt.slug = 'program-brochure' AND pub.status = 'published'
     ORDER BY pub.title ASC"
);

// ==========================================
// HANDLE POST ACTIONS
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';

    // === Save Core Program ===
    if ($action === 'save_program') {
        $data = [
            'title'             => trim($_POST['title'] ?? ''),
            'slug'              => trim($_POST['slug'] ?? ''),
            'subtitle'          => trim($_POST['subtitle'] ?? ''),
            'short_description' => trim($_POST['short_description'] ?? ''),
            'full_description'  => $_POST['full_description'] ?? '',
            'areas_of_work'     => !empty($_POST['areas_of_work']) ? $_POST['areas_of_work'] : null,
            'who_we_serve'      => !empty($_POST['who_we_serve']) ? $_POST['who_we_serve'] : null,
            'featured_image'    => trim($_POST['featured_image'] ?? ''),
            'hero_image'        => trim($_POST['hero_image'] ?? ''),
            'icon'              => trim($_POST['icon'] ?? 'bi-star'),
            'display_order'     => (int)($_POST['display_order'] ?? 0),
            'status'            => in_array($_POST['status'] ?? '', ['draft', 'published', 'archived']) ? $_POST['status'] : 'draft',
            'is_featured'       => isset($_POST['is_featured']) ? 1 : 0,
            'official_brochure_id' => !empty($_POST['official_brochure_id']) ? (int)$_POST['official_brochure_id'] : null,
            'seo_title'         => trim($_POST['seo_title'] ?? ''),
            'seo_description'   => trim($_POST['seo_description'] ?? ''),
            'seo_keywords'      => trim($_POST['seo_keywords'] ?? ''),
            'og_image'          => trim($_POST['og_image'] ?? ''),
        ];

        if (empty($data['title'])) {
            $flashMessage = "Program title is required.";
            $flashType = 'danger';
        } else {
            if (empty($data['slug'])) {
                $data['slug'] = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($data['title'])));
            }
            if ($isNew) {
                $newId = ProgramRepository::create($data);
                redirect('admin/programs/editor?id=' . $newId . '&saved=1');
            } else {
                ProgramRepository::update($programId, $data);
                redirect('admin/programs/editor?id=' . $programId . '&saved=1');
            }
        }
    }

    // === Add / Update Activity ===
    if ($action === 'save_activity') {
        $actId = (int)($_POST['activity_id'] ?? 0);
        $actData = [
            'program_id'        => $programId,
            'title'             => trim($_POST['act_title'] ?? ''),
            'short_description' => trim($_POST['act_short_description'] ?? ''),
            'description'       => trim($_POST['act_description'] ?? ''),
            'image'             => trim($_POST['act_image'] ?? ''),
            'icon'              => trim($_POST['act_icon'] ?? 'bi-activity'),
            'display_order'     => (int)($_POST['act_display_order'] ?? 0),
            'is_active'         => isset($_POST['act_is_active']) ? 1 : 0,
        ];
        if ($actId > 0) {
            ProgramRepository::updateActivity($actId, $actData);
            $flashMessage = "Activity updated.";
        } else {
            ProgramRepository::createActivity($actData);
            $flashMessage = "Activity added.";
        }
        redirect('admin/programs/editor?id=' . $programId . '#tab-activities');
    }

    // === Delete Activity ===
    if ($action === 'delete_activity') {
        $actId = (int)($_POST['activity_id'] ?? 0);
        if ($actId > 0) {
            ProgramRepository::deleteActivity($actId);
            $flashMessage = "Activity deleted.";
        }
        redirect('admin/programs/editor?id=' . $programId . '#tab-activities');
    }

    // === Add / Update Impact ===
    if ($action === 'save_impact') {
        $impId = (int)($_POST['impact_id'] ?? 0);
        $impData = [
            'program_id'    => $programId,
            'number'        => trim($_POST['imp_number'] ?? ''),
            'label'         => trim($_POST['imp_label'] ?? ''),
            'description'   => trim($_POST['imp_description'] ?? ''),
            'icon'          => trim($_POST['imp_icon'] ?? 'bi-bar-chart'),
            'display_order' => (int)($_POST['imp_display_order'] ?? 0),
            'is_active'     => isset($_POST['imp_is_active']) ? 1 : 0,
        ];
        if ($impId > 0) {
            ProgramRepository::updateImpact($impId, $impData);
            $flashMessage = "Impact stat updated.";
        } else {
            ProgramRepository::createImpact($impData);
            $flashMessage = "Impact stat added.";
        }
        redirect('admin/programs/editor?id=' . $programId . '#tab-impact');
    }

    // === Delete Impact ===
    if ($action === 'delete_impact') {
        $impId = (int)($_POST['impact_id'] ?? 0);
        if ($impId > 0) {
            ProgramRepository::deleteImpact($impId);
            $flashMessage = "Impact stat deleted.";
        }
        redirect('admin/programs/editor?id=' . $programId . '#tab-impact');
    }
}

if (isset($_GET['saved'])) {
    $flashMessage = $isNew ? "Program created successfully." : "Program saved successfully.";
    // Reload fresh data after save
    if (!$isNew) {
        $program = ProgramRepository::getById($programId);
        $activities = ProgramRepository::getActivities($programId, false);
        $impacts = ProgramRepository::getImpacts($programId, false);
    }
}

$areasArray = !empty($program['areas_of_work']) ? json_decode($program['areas_of_work'], true) : [];
$whoServeArray = !empty($program['who_we_serve']) ? json_decode($program['who_we_serve'], true) : [];

require_once INCLUDES_DIR . '/admin_header.php';
?>

<!-- Styles -->
<style>
.editor-tabs .nav-link {
    color: #64748b;
    font-weight: 600;
    font-size: 13.5px;
    padding: 10px 18px;
    border-radius: 10px 10px 0 0;
    border: 1px solid transparent;
    border-bottom: none;
}
.editor-tabs .nav-link.active {
    color: #0d47a1;
    background: #fff;
    border-color: #e2e8f0;
    border-bottom-color: #fff;
}
.editor-tabs-content {
    border: 1px solid #e2e8f0;
    border-top: none;
    border-radius: 0 0 12px 12px;
    background: #fff;
    padding: 1.75rem;
}
</style>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-layers text-primary me-2"></i>
            <?php echo $isNew ? 'New Program' : 'Edit: ' . e($program['title']); ?>
        </h1>
        <p class="text-muted mb-0 small">
            <?php echo $isNew ? 'Create a new VJN program' : 'Manage program narrative, activities, impact stats, and brochure'; ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <?php if (!$isNew): ?>
            <a href="<?php echo url('programs/' . $program['slug']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-box-arrow-up-right me-1"></i> Preview
            </a>
        <?php endif; ?>
        <a href="<?php echo url('admin/programs'); ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<?php if (!empty($flashMessage)): ?>
<div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 mb-4" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i> <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- ======== TAB NAVIGATION ======== -->
<ul class="nav editor-tabs mb-0" id="programEditorTabs">
    <li class="nav-item"><a class="nav-link active" id="tab-overview-link" href="#tab-overview" data-bs-toggle="tab"><i class="bi bi-file-text me-1"></i>Overview</a></li>
    <?php if (!$isNew): ?>
    <li class="nav-item"><a class="nav-link" id="tab-activities-link" href="#tab-activities" data-bs-toggle="tab"><i class="bi bi-lightning-charge me-1"></i>Activities (<?php echo count($activities); ?>)</a></li>
    <li class="nav-item"><a class="nav-link" id="tab-impact-link" href="#tab-impact" data-bs-toggle="tab"><i class="bi bi-graph-up me-1"></i>Impact Stats (<?php echo count($impacts); ?>)</a></li>
    <li class="nav-item"><a class="nav-link" id="tab-brochure-link" href="#tab-brochure" data-bs-toggle="tab"><i class="bi bi-file-earmark-pdf me-1"></i>Brochure</a></li>
    <li class="nav-item"><a class="nav-link" id="tab-seo-link" href="#tab-seo" data-bs-toggle="tab"><i class="bi bi-search me-1"></i>SEO</a></li>
    <?php endif; ?>
</ul>

<div class="tab-content editor-tabs-content" id="programEditorTabContent">

    <!-- ======== TAB 1: OVERVIEW ======== -->
    <div class="tab-pane fade show active" id="tab-overview">
        <form method="post">
            <input type="hidden" name="action" value="save_program">
            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark">Program Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="programTitle" class="form-control rounded-3" value="<?php echo attr($program['title']); ?>" placeholder="e.g. Sports, Culture & Arts" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark">URL Slug</label>
                        <div class="input-group">
                            <span class="input-group-text text-muted">/programs/</span>
                            <input type="text" name="slug" id="programSlug" class="form-control rounded-0 rounded-end" value="<?php echo attr($program['slug']); ?>" placeholder="sports-culture-arts">
                        </div>
                        <small class="text-muted">Leave blank to auto-generate from title.</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark">Tagline / Subtitle</label>
                        <input type="text" name="subtitle" class="form-control rounded-3" value="<?php echo attr($program['subtitle'] ?? ''); ?>" placeholder="A concise one-line description of the program...">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark">Short Description</label>
                        <textarea name="short_description" class="form-control rounded-3" rows="3" placeholder="2-3 sentence summary for cards and listings..."><?php echo e($program['short_description']); ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark">Full Program Narrative</label>
                        <textarea name="full_description" class="form-control rounded-3" rows="10" placeholder="Detailed program description (HTML is supported)..."><?php echo e($program['full_description']); ?></textarea>
                        <small class="text-muted">HTML is allowed for formatting (paragraphs, bold, lists).</small>
                    </div>

                    <!-- Areas of Work (JSON) -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark">Areas of Work / Focus Areas</label>
                        <p class="text-muted small mb-2">One area per line. These render as focus tags on the program listing and detail page.</p>
                        <textarea name="areas_of_work" class="form-control rounded-3 font-monospace" rows="8" placeholder="Football Academy & VJN FC&#10;Karate & Martial Arts&#10;Traditional Dance Troupe"><?php echo implode("\n", $areasArray); ?></textarea>
                        <small class="text-muted">Will be stored as a JSON array.</small>
                    </div>

                    <!-- Who We Serve (JSON) -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark">Who We Serve / Target Groups</label>
                        <p class="text-muted small mb-2">One target group per line. Displayed in the "Who We Serve" section of the program detail page.</p>
                        <textarea name="who_we_serve" class="form-control rounded-3 font-monospace" rows="6" placeholder="Young athletes and sports enthusiasts&#10;Talented youth artists, dancers, and performers"><?php echo implode("\n", $whoServeArray); ?></textarea>
                    </div>
                </div>

                <!-- Right Column: Settings -->
                <div class="col-lg-4">
                    <div class="dash-card p-4">
                        <!-- Status & Publish -->
                        <h6 class="fw-bold text-dark mb-3">Publication</h6>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Status</label>
                            <select name="status" class="form-select form-select-sm rounded-3">
                                <option value="draft" <?php echo ($program['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo ($program['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                                <option value="archived" <?php echo ($program['status'] === 'archived') ? 'selected' : ''; ?>>Archived</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Display Order</label>
                            <input type="number" name="display_order" class="form-control form-control-sm rounded-3" value="<?php echo (int)$program['display_order']; ?>" min="0" max="99">
                        </div>
                        <div class="mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="is_featured" id="isFeatured" class="form-check-input" value="1" <?php echo !empty($program['is_featured']) ? 'checked' : ''; ?>>
                                <label for="isFeatured" class="form-check-label small fw-semibold">Feature on Programs Listing</label>
                            </div>
                        </div>
                        <hr class="my-3">

                        <!-- Icon -->
                        <h6 class="fw-bold text-dark mb-3">Icon (Bootstrap Icons)</h6>
                        <div class="mb-3">
                            <input type="text" name="icon" class="form-control form-control-sm rounded-3" value="<?php echo attr($program['icon'] ?? 'bi-star'); ?>" placeholder="bi-trophy">
                            <small class="text-muted">e.g., bi-trophy, bi-mortarboard, bi-heart-pulse</small>
                        </div>
                        <hr class="my-3">

                        <!-- Images -->
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-images me-1 text-primary"></i> Media & Images</h6>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Featured Image (Card)</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="featured_image" id="progFeaturedImage" class="form-control rounded-start-3" value="<?php echo attr($program['featured_image'] ?? ''); ?>" placeholder="Select image...">
                                <button type="button" class="btn btn-outline-primary" onclick="MediaPicker.open({type: 'image', title: 'Select Program Featured Image', onSelect: (m) => { document.getElementById('progFeaturedImage').value = m.file_url; const p = document.getElementById('progFeaturedPreview'); if (p) { p.src = m.file_url; p.classList.remove('d-none'); } }})">
                                    <i class="bi bi-folder2-open"></i> Browse
                                </button>
                            </div>
                            <img src="<?php echo media_url($program['featured_image'] ?? ''); ?>" id="progFeaturedPreview" class="img-fluid mt-2 rounded-2 border <?php echo empty($program['featured_image']) ? 'd-none' : ''; ?>" alt="" style="max-height: 80px; object-fit: cover;">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-muted">Official Brochure (PDF Document)</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="official_brochure_id" id="progBrochureInput" class="form-control rounded-start-3" value="<?php echo attr($program['official_brochure_id'] ?? ''); ?>" placeholder="Select PDF from Media Library...">
                                <button type="button" class="btn btn-outline-warning text-dark" onclick="MediaPicker.open({type: 'document', title: 'Select Program Brochure PDF', onSelect: (m) => { document.getElementById('progBrochureInput').value = m.id; }})">
                                    <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Browse PDF
                                </button>
                            </div>
                            <div class="form-text small">Users can download this brochure directly on the public program page.</div>
                        </div>
                        <hr class="my-3">

                        <!-- Save Button -->
                        <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-save me-2"></i><?php echo $isNew ? 'Create Program' : 'Save Program'; ?>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <?php if (!$isNew): ?>

    <!-- ======== TAB 2: ACTIVITIES ======== -->
    <div class="tab-pane fade" id="tab-activities">
        <div class="row g-4">
            <!-- Existing Activities -->
            <div class="col-lg-8">
                <h5 class="fw-bold text-dark mb-4">Key Activities (<?php echo count($activities); ?>)</h5>
                <?php if (empty($activities)): ?>
                    <div class="text-center text-muted py-4 border rounded-3 bg-light">
                        <i class="bi bi-lightning-charge display-4 mb-3 d-block text-muted"></i>
                        <p class="mb-0">No activities yet. Add the first one using the form.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($activities as $act): ?>
                    <div class="dash-card p-3 mb-3">
                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($act['image'])): ?>
                                    <img src="<?php echo media_url($act['image']); ?>" class="rounded-2" style="width: 56px; height: 56px; object-fit: cover; flex-shrink: 0;" alt="">
                                <?php else: ?>
                                    <div class="rounded-2 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                                        <i class="bi <?php echo $act['icon'] ?: 'bi-activity'; ?> fs-4"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <strong><?php echo e($act['title']); ?></strong>
                                    <div class="small text-muted"><?php echo e($act['short_description']); ?></div>
                                    <span class="badge <?php echo $act['is_active'] ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary'; ?> rounded-pill mt-1">
                                        <?php echo $act['is_active'] ? 'Active' : 'Hidden'; ?>
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2"
                                    onclick="populateActivityForm(<?php echo htmlspecialchars(json_encode($act), ENT_QUOTES); ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="post" style="display: inline;" onsubmit="return confirm('Delete this activity?')">
                                    <input type="hidden" name="action" value="delete_activity">
                                    <input type="hidden" name="activity_id" value="<?php echo $act['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Activity Add/Edit Form -->
            <div class="col-lg-4">
                <div class="dash-card p-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-plus-circle text-primary me-2"></i><span id="activityFormTitle">Add Activity</span></h6>
                    <form method="post" id="activityForm">
                        <input type="hidden" name="action" value="save_activity">
                        <input type="hidden" name="activity_id" id="activityId" value="0">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Activity Title *</label>
                            <input type="text" name="act_title" id="actTitle" class="form-control form-control-sm rounded-3" placeholder="e.g. Football Academy" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Short Description</label>
                            <textarea name="act_short_description" id="actShortDesc" class="form-control form-control-sm rounded-3" rows="2" placeholder="One-line summary..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Full Description</label>
                            <textarea name="act_description" id="actDesc" class="form-control form-control-sm rounded-3" rows="3" placeholder="Detailed activity explanation..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Image Path</label>
                            <input type="text" name="act_image" id="actImage" class="form-control form-control-sm rounded-3" placeholder="assets/images/programs/sport/...">
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-8">
                                <label class="form-label small fw-semibold">Icon</label>
                                <input type="text" name="act_icon" id="actIcon" class="form-control form-control-sm rounded-3" placeholder="bi-trophy" value="bi-activity">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">Order</label>
                                <input type="number" name="act_display_order" id="actOrder" class="form-control form-control-sm rounded-3" value="0" min="0" max="99">
                            </div>
                        </div>
                        <div class="form-check mb-4">
                            <input type="checkbox" name="act_is_active" id="actIsActive" class="form-check-input" value="1" checked>
                            <label for="actIsActive" class="form-check-label small">Active (visible on site)</label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill">
                            <i class="bi bi-save me-1"></i> Save Activity
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100 rounded-pill mt-2" onclick="clearActivityForm()">Clear Form</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ======== TAB 3: IMPACT STATS ======== -->
    <div class="tab-pane fade" id="tab-impact">
        <div class="row g-4">
            <!-- Existing Impact Stats -->
            <div class="col-lg-8">
                <h5 class="fw-bold text-dark mb-4">Impact Statistics (<?php echo count($impacts); ?>)</h5>
                <div class="alert alert-info rounded-3 small mb-4">
                    <i class="bi bi-shield-check me-2"></i>
                    <strong>Data Integrity Rule:</strong> Only add statistics that are verified by VJN M&E reports. Do NOT add invented or estimated figures.
                </div>
                <?php if (empty($impacts)): ?>
                    <div class="text-center text-muted py-4 border rounded-3 bg-light">
                        <i class="bi bi-bar-chart display-4 mb-3 d-block text-muted"></i>
                        <p class="mb-0">No verified impact metrics yet. Add only confirmed statistics.</p>
                    </div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($impacts as $imp): ?>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 border bg-light">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="display-6 fw-bold text-primary"><?php echo e($imp['number']); ?></div>
                                    <div class="d-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2"
                                            onclick="populateImpactForm(<?php echo htmlspecialchars(json_encode($imp), ENT_QUOTES); ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form method="post" style="display:inline;" onsubmit="return confirm('Delete this impact stat?')">
                                            <input type="hidden" name="action" value="delete_impact">
                                            <input type="hidden" name="impact_id" value="<?php echo $imp['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </div>
                                <div class="fw-bold text-dark small"><?php echo e($imp['label']); ?></div>
                                <?php if (!empty($imp['description'])): ?>
                                    <div class="text-muted" style="font-size: 12px;"><?php echo e($imp['description']); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Impact Add/Edit Form -->
            <div class="col-lg-4">
                <div class="dash-card p-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-plus-circle text-success me-2"></i><span id="impactFormTitle">Add Impact Stat</span></h6>
                    <form method="post" id="impactForm">
                        <input type="hidden" name="action" value="save_impact">
                        <input type="hidden" name="impact_id" id="impactId" value="0">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Number / Metric *</label>
                            <input type="text" name="imp_number" id="impNumber" class="form-control form-control-sm rounded-3" placeholder="e.g. 15,000+ or 85%+" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Label *</label>
                            <input type="text" name="imp_label" id="impLabel" class="form-control form-control-sm rounded-3" placeholder="e.g. Vocational Graduates" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Context / Description</label>
                            <textarea name="imp_description" id="impDesc" class="form-control form-control-sm rounded-3" rows="2" placeholder="Brief verified context..."></textarea>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-8">
                                <label class="form-label small fw-semibold">Icon</label>
                                <input type="text" name="imp_icon" id="impIcon" class="form-control form-control-sm rounded-3" value="bi-bar-chart" placeholder="bi-bar-chart">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">Order</label>
                                <input type="number" name="imp_display_order" id="impOrder" class="form-control form-control-sm rounded-3" value="0" min="0">
                            </div>
                        </div>
                        <div class="form-check mb-4">
                            <input type="checkbox" name="imp_is_active" id="impIsActive" class="form-check-input" value="1" checked>
                            <label for="impIsActive" class="form-check-label small">Active (visible on site)</label>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill">
                            <i class="bi bi-save me-1"></i> Save Impact Stat
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100 rounded-pill mt-2" onclick="clearImpactForm()">Clear Form</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ======== TAB 4: BROCHURE ======== -->
    <div class="tab-pane fade" id="tab-brochure">
        <div class="row g-4">
            <div class="col-lg-8">
                <h5 class="fw-bold text-dark mb-3">Official Program Brochure</h5>
                <div class="alert alert-info rounded-3 small mb-4">
                    <i class="bi bi-info-circle me-2"></i>
                    The official brochure is linked from the <strong>Publications</strong> system (type: <em>Program Brochure</em>). Upload the PDF first in the Publications module, then assign it here.
                </div>

                <!-- Current Brochure -->
                <?php
                $currentBrochure = ProgramRepository::getBrochure($programId);
                if ($currentBrochure): ?>
                <div class="p-4 rounded-3 bg-light border mb-4 d-flex align-items-center gap-3">
                    <i class="bi bi-file-earmark-pdf-fill text-danger fs-1"></i>
                    <div class="flex-grow-1">
                        <strong class="text-dark"><?php echo e($currentBrochure['title']); ?></strong>
                        <div class="small text-muted"><?php echo e($currentBrochure['document_file']); ?></div>
                    </div>
                    <a href="<?php echo url('programs/' . $program['slug'] . '/brochure'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-download me-1"></i> Download
                    </a>
                </div>
                <?php else: ?>
                <div class="p-4 text-center bg-light border rounded-3 mb-4 text-muted">
                    <i class="bi bi-file-earmark-pdf display-4 mb-2 d-block"></i>
                    <p class="mb-0">No brochure assigned yet.</p>
                </div>
                <?php endif; ?>

                <!-- Select Brochure Form -->
                <form method="post">
                    <input type="hidden" name="action" value="save_program">
                    <!-- Pass all existing values to avoid clearing them -->
                    <input type="hidden" name="title" value="<?php echo attr($program['title']); ?>">
                    <input type="hidden" name="slug" value="<?php echo attr($program['slug']); ?>">
                    <input type="hidden" name="subtitle" value="<?php echo attr($program['subtitle'] ?? ''); ?>">
                    <input type="hidden" name="short_description" value="<?php echo attr($program['short_description']); ?>">
                    <input type="hidden" name="full_description" value="<?php echo attr($program['full_description']); ?>">
                    <input type="hidden" name="areas_of_work" value="<?php echo attr($program['areas_of_work'] ?? ''); ?>">
                    <input type="hidden" name="who_we_serve" value="<?php echo attr($program['who_we_serve'] ?? ''); ?>">
                    <input type="hidden" name="featured_image" value="<?php echo attr($program['featured_image'] ?? ''); ?>">
                    <input type="hidden" name="hero_image" value="<?php echo attr($program['hero_image'] ?? ''); ?>">
                    <input type="hidden" name="icon" value="<?php echo attr($program['icon'] ?? 'bi-star'); ?>">
                    <input type="hidden" name="display_order" value="<?php echo (int)$program['display_order']; ?>">
                    <input type="hidden" name="status" value="<?php echo attr($program['status']); ?>">
                    <?php if (!empty($program['is_featured'])): ?><input type="hidden" name="is_featured" value="1"><?php endif; ?>
                    <input type="hidden" name="seo_title" value="<?php echo attr($program['seo_title'] ?? ''); ?>">
                    <input type="hidden" name="seo_description" value="<?php echo attr($program['seo_description'] ?? ''); ?>">
                    <input type="hidden" name="seo_keywords" value="<?php echo attr($program['seo_keywords'] ?? ''); ?>">
                    <input type="hidden" name="og_image" value="<?php echo attr($program['og_image'] ?? ''); ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Assign Official Brochure</label>
                        <select name="official_brochure_id" class="form-select rounded-3">
                            <option value="">— No Brochure —</option>
                            <?php foreach ($availableBrochures as $br): ?>
                            <option value="<?php echo $br['id']; ?>" <?php echo ($program['official_brochure_id'] == $br['id']) ? 'selected' : ''; ?>>
                                <?php echo e($br['title']); ?> (ID: <?php echo $br['id']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">
                            Only published publications of type "Program Brochure" appear here.
                            <a href="<?php echo url('admin/publications/editor'); ?>" target="_blank">Upload a new one &rarr;</a>
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4">
                        <i class="bi bi-save me-1"></i> Save Brochure Assignment
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ======== TAB 5: SEO ======== -->
    <div class="tab-pane fade" id="tab-seo">
        <form method="post">
            <input type="hidden" name="action" value="save_program">
            <!-- Preserved core fields -->
            <input type="hidden" name="title" value="<?php echo attr($program['title']); ?>">
            <input type="hidden" name="slug" value="<?php echo attr($program['slug']); ?>">
            <input type="hidden" name="subtitle" value="<?php echo attr($program['subtitle'] ?? ''); ?>">
            <input type="hidden" name="short_description" value="<?php echo attr($program['short_description']); ?>">
            <input type="hidden" name="full_description" value="<?php echo attr($program['full_description']); ?>">
            <input type="hidden" name="areas_of_work" value="<?php echo attr($program['areas_of_work'] ?? ''); ?>">
            <input type="hidden" name="who_we_serve" value="<?php echo attr($program['who_we_serve'] ?? ''); ?>">
            <input type="hidden" name="featured_image" value="<?php echo attr($program['featured_image'] ?? ''); ?>">
            <input type="hidden" name="hero_image" value="<?php echo attr($program['hero_image'] ?? ''); ?>">
            <input type="hidden" name="icon" value="<?php echo attr($program['icon'] ?? 'bi-star'); ?>">
            <input type="hidden" name="display_order" value="<?php echo (int)$program['display_order']; ?>">
            <input type="hidden" name="status" value="<?php echo attr($program['status']); ?>">
            <?php if (!empty($program['is_featured'])): ?><input type="hidden" name="is_featured" value="1"><?php endif; ?>
            <input type="hidden" name="official_brochure_id" value="<?php echo (int)($program['official_brochure_id'] ?? 0); ?>">

            <div class="row g-4 max-w-750">
                <div class="col-12">
                    <h5 class="fw-bold text-dark mb-4">SEO & Open Graph Settings</h5>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">SEO Title</label>
                    <input type="text" name="seo_title" class="form-control rounded-3" value="<?php echo attr($program['seo_title'] ?? ''); ?>" placeholder="<?php echo attr($program['title'] . ' - Vision Jeunesse Nouvelle'); ?>">
                    <small class="text-muted">Recommended max. 60 characters.</small>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Meta Description</label>
                    <textarea name="seo_description" class="form-control rounded-3" rows="3" placeholder="A compelling meta description for search results..."><?php echo e($program['seo_description'] ?? ''); ?></textarea>
                    <small class="text-muted">Recommended 120–160 characters.</small>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Keywords</label>
                    <input type="text" name="seo_keywords" class="form-control rounded-3" value="<?php echo attr($program['seo_keywords'] ?? ''); ?>" placeholder="youth, Rwanda, education, VJN...">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">OG Social Image</label>
                    <input type="text" name="og_image" class="form-control rounded-3" value="<?php echo attr($program['og_image'] ?? ''); ?>" placeholder="assets/images/...">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4 shadow-sm">
                        <i class="bi bi-save me-2"></i>Save SEO Settings
                    </button>
                </div>
            </div>
        </form>
    </div>

    <?php endif; ?>
</div>

<!-- JavaScript for Activity & Impact Form Population -->
<script>
function populateActivityForm(act) {
    document.getElementById('activityFormTitle').textContent = 'Edit Activity';
    document.getElementById('activityId').value = act.id;
    document.getElementById('actTitle').value = act.title || '';
    document.getElementById('actShortDesc').value = act.short_description || '';
    document.getElementById('actDesc').value = act.description || '';
    document.getElementById('actImage').value = act.image || '';
    document.getElementById('actIcon').value = act.icon || 'bi-activity';
    document.getElementById('actOrder').value = act.display_order || 0;
    document.getElementById('actIsActive').checked = act.is_active == 1;
    document.querySelector('[href="#tab-activities"]').click();
    document.getElementById('activityForm').scrollIntoView({behavior: 'smooth', block: 'start'});
}

function clearActivityForm() {
    document.getElementById('activityFormTitle').textContent = 'Add Activity';
    document.getElementById('activityId').value = '0';
    document.getElementById('activityForm').reset();
    document.getElementById('actIsActive').checked = true;
}

function populateImpactForm(imp) {
    document.getElementById('impactFormTitle').textContent = 'Edit Impact Stat';
    document.getElementById('impactId').value = imp.id;
    document.getElementById('impNumber').value = imp.number || '';
    document.getElementById('impLabel').value = imp.label || '';
    document.getElementById('impDesc').value = imp.description || '';
    document.getElementById('impIcon').value = imp.icon || 'bi-bar-chart';
    document.getElementById('impOrder').value = imp.display_order || 0;
    document.getElementById('impIsActive').checked = imp.is_active == 1;
    document.querySelector('[href="#tab-impact"]').click();
    document.getElementById('impactForm').scrollIntoView({behavior: 'smooth', block: 'start'});
}

function clearImpactForm() {
    document.getElementById('impactFormTitle').textContent = 'Add Impact Stat';
    document.getElementById('impactId').value = '0';
    document.getElementById('impactForm').reset();
    document.getElementById('impIsActive').checked = true;
}

// Auto-generate slug from title
document.getElementById('programTitle')?.addEventListener('input', function() {
    const slugField = document.getElementById('programSlug');
    if (slugField && slugField.dataset.locked !== 'true' && (slugField.value === '' || '<?php echo $isNew ? 'true' : 'false'; ?>' === 'true')) {
        slugField.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    }
});
document.getElementById('programSlug')?.addEventListener('input', function() {
    this.dataset.locked = this.value !== '' ? 'true' : 'false';
});

// Parse areas_of_work textarea to JSON before save
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const aowField = this.querySelector('[name="areas_of_work"]');
        const wssField = this.querySelector('[name="who_we_serve"]');
        if (aowField && aowField.tagName === 'TEXTAREA') {
            const lines = aowField.value.split('\n').map(l => l.trim()).filter(Boolean);
            aowField.value = lines.length ? JSON.stringify(lines) : '';
        }
        if (wssField && wssField.tagName === 'TEXTAREA') {
            const lines = wssField.value.split('\n').map(l => l.trim()).filter(Boolean);
            wssField.value = lines.length ? JSON.stringify(lines) : '';
        }
    });
});

// Open correct tab from fragment
const hash = window.location.hash;
if (hash) {
    const tab = document.querySelector(`[href="${hash}"]`);
    if (tab) tab.click();
}
</script>
<script src="<?php echo asset('js/media-picker.js'); ?>"></script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
