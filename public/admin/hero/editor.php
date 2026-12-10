<?php
/**
 * Admin — Hero Slide Editor
 * Create or edit a homepage hero slide, with secure image upload, art
 * direction, scheduling and a live desktop/mobile preview.
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();
require_once INCLUDES_DIR . '/hero-image.php';
require_once INCLUDES_DIR . '/upload.php';

$activeNav = 'hero';

$slideId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isNew   = ($slideId === 0);

$flashMessage = '';
$flashType    = 'success';

// Defaults for a new slide
$slide = [
    'id' => 0, 'eyebrow' => '', 'title' => '', 'description' => '',
    'eyebrow_fr' => '', 'title_fr' => '', 'description_fr' => '',
    'desktop_image' => '', 'mobile_image' => '', 'alt_text' => '',
    'focal_x' => 50, 'focal_y' => 50, 'text_align' => 'left', 'overlay_strength' => 70,
    'primary_cta_text' => '', 'primary_cta_url' => '', 'primary_cta_text_fr' => '',
    'secondary_cta_text' => '', 'secondary_cta_url' => '', 'secondary_cta_text_fr' => '',
    'badge' => '', 'highlights' => '', 'highlights_fr' => '', 'display_order' => 0, 'status' => 'draft',
    'start_at' => '', 'end_at' => '',
];

if (!$isNew) {
    $found = HeroSlideRepository::getById($slideId);
    if (!$found) {
        redirect('admin/hero');
    }
    $slide = array_merge($slide, $found);
}

$pageTitle = ($isNew ? 'New Hero Slide' : 'Edit Hero Slide') . ' | VJN Admin';

/**
 * Accept an uploaded hero image: validate with the same rules as Publications
 * (§34), then build the responsive ladder so editor uploads perform as well as
 * seeded art (§26).
 */
function acceptHeroUpload($field, $baseName, $widths, $aspect, $focal, &$error) {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $validation = validateUploadedFile($_FILES[$field], [
        'maxSize'      => UPLOAD_MAX_SIZE_IMAGE,
        'allowedMimes' => ['image/jpeg', 'image/png', 'image/webp'],
        'allowedExts'  => ['jpg', 'jpeg', 'png', 'webp'],
    ]);
    if ($validation !== null) {
        $error = $validation;
        return null;
    }

    // Work from the verified temp file; never trust the client filename
    $tmp = $_FILES[$field]['tmp_name'];
    if (!is_uploaded_file($tmp)) {
        $error = 'Upload could not be verified.';
        return null;
    }

    $safeBase = preg_replace('/[^a-z0-9-]/', '', strtolower($baseName));
    if ($safeBase === '') {
        $safeBase = 'slide';
    }
    $safeBase .= '-' . substr(md5(uniqid('', true)), 0, 6);

    $result = generateHeroDerivatives($tmp, $safeBase, $widths, $aspect, $focal);
    if (!$result['ok']) {
        $error = $result['error'];
        return null;
    }

    return $result['stored'];
}

// --- Save -------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $flashMessage = 'Security token expired. Please try again.';
        $flashType    = 'danger';
    } else {
        $data = [
            'eyebrow'      => trim($_POST['eyebrow'] ?? ''),
            'title'        => trim($_POST['title'] ?? ''),
            'description'  => trim($_POST['description'] ?? ''),
            'eyebrow_fr'     => trim($_POST['eyebrow_fr'] ?? ''),
            'title_fr'       => trim($_POST['title_fr'] ?? ''),
            'description_fr' => trim($_POST['description_fr'] ?? ''),
            'alt_text'     => trim($_POST['alt_text'] ?? ''),
            'focal_x'      => max(0, min(100, (int)($_POST['focal_x'] ?? 50))),
            'focal_y'      => max(0, min(100, (int)($_POST['focal_y'] ?? 50))),
            'text_align'   => ($_POST['text_align'] ?? 'left') === 'right' ? 'right' : 'left',
            'overlay_strength' => max(0, min(100, (int)($_POST['overlay_strength'] ?? 70))),
            'primary_cta_text'      => trim($_POST['primary_cta_text'] ?? ''),
            'primary_cta_url'       => trim($_POST['primary_cta_url'] ?? ''),
            'primary_cta_text_fr'   => trim($_POST['primary_cta_text_fr'] ?? ''),
            'secondary_cta_text'    => trim($_POST['secondary_cta_text'] ?? ''),
            'secondary_cta_url'     => trim($_POST['secondary_cta_url'] ?? ''),
            'secondary_cta_text_fr' => trim($_POST['secondary_cta_text_fr'] ?? ''),
            'badge'        => trim($_POST['badge'] ?? ''),
            'status'       => in_array($_POST['status'] ?? '', HeroSlideRepository::STATUSES, true) ? $_POST['status'] : 'draft',
            'start_at'     => trim($_POST['start_at'] ?? '') ?: null,
            'end_at'       => trim($_POST['end_at'] ?? '') ?: null,
        ];

        if (HeroSlideRepository::supportsHighlights()) {
            $data['highlights']    = mb_substr(trim($_POST['highlights'] ?? ''), 0, 255);
            $data['highlights_fr'] = mb_substr(trim($_POST['highlights_fr'] ?? ''), 0, 255);
        }

        // Keep existing art unless replaced or explicitly removed
        $data['desktop_image'] = !empty($_POST['remove_desktop']) ? null : ($slide['desktop_image'] ?: null);
        $data['mobile_image']  = !empty($_POST['remove_mobile'])  ? null : ($slide['mobile_image']  ?: null);

        // Selecting an existing site image (§35) rather than uploading
        if (!empty($_POST['desktop_image_existing'])) {
            $data['desktop_image'] = trim($_POST['desktop_image_existing']);
        }
        if (!empty($_POST['mobile_image_existing'])) {
            $data['mobile_image'] = trim($_POST['mobile_image_existing']);
        }

        $uploadError = '';
        $focal = ['x' => $data['focal_x'], 'y' => $data['focal_y']];
        $slugBase = slugify($data['title'] ?: 'slide');

        $newDesktop = acceptHeroUpload('desktop_upload', $slugBase, HERO_DESKTOP_WIDTHS, 16 / 9, $focal, $uploadError);
        if ($newDesktop) {
            $data['desktop_image'] = $newDesktop;
        }

        $newMobile = acceptHeroUpload('mobile_upload', $slugBase . '-m', HERO_MOBILE_WIDTHS, 3 / 4, $focal, $uploadError);
        if ($newMobile) {
            $data['mobile_image'] = $newMobile;
        }

        // Validate
        if ($data['title'] === '') {
            $flashMessage = 'A headline is required.';
            $flashType    = 'danger';
        } elseif ($uploadError !== '') {
            $flashMessage = 'Image upload failed: ' . $uploadError;
            $flashType    = 'danger';
        } elseif ($data['start_at'] && $data['end_at'] && strtotime($data['end_at']) <= strtotime($data['start_at'])) {
            $flashMessage = 'The end date must come after the start date.';
            $flashType    = 'danger';
        } elseif ($data['status'] === 'published' && empty($data['desktop_image'])) {
            $flashMessage = 'A published slide needs a desktop image.';
            $flashType    = 'danger';
        } else {
            try {
                if ($isNew) {
                    $newId = HeroSlideRepository::create($data);
                    logActivity('create', 'hero_slide', 'Created hero slide: ' . $data['title'], (int)$newId);
                    redirect('admin/hero/editor?id=' . (int)$newId . '&saved=1');
                } else {
                    HeroSlideRepository::update($slideId, $data);
                    logActivity('update', 'hero_slide', 'Updated hero slide: ' . $data['title'], $slideId);
                    redirect('admin/hero/editor?id=' . $slideId . '&saved=1');
                }
            } catch (Exception $e) {
                $flashMessage = 'Could not save: ' . $e->getMessage();
                $flashType    = 'danger';
            }
        }

        // Keep the editor populated with what was submitted
        $slide = array_merge($slide, $data);
    }
}

if (isset($_GET['saved'])) {
    $flashMessage = 'Slide saved.';
}

// Existing site imagery an editor can pick from, instead of re-uploading (§35)
$existingImages = [];
foreach (['assets/images/hero', 'assets/images/home', 'assets/images/home-slider'] as $dir) {
    foreach (glob(PUBLIC_DIR . '/' . $dir . '/*.{jpg,jpeg,JPG,JPEG,png,webp}', GLOB_BRACE) ?: [] as $file) {
        // Only offer the largest of each generated ladder, not every variant
        if (preg_match('/-(640|900|1280|2560)\.(jpg|webp)$/i', $file)) {
            continue;
        }
        if (preg_match('/\.webp$/i', $file)) {
            continue;
        }
        $existingImages[] = $dir . '/' . basename($file);
    }
}
sort($existingImages);

$desktopPreview = heroImageSources($slide['desktop_image'] ?? '');
$mobilePreview  = heroImageSources($slide['mobile_image'] ?? '', HERO_MOBILE_WIDTHS);

require_once INCLUDES_DIR . '/admin_header.php';
?>

<style>
.hero-ed-panel { border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; }
.hero-ed-panel > h2 {
    font-size: 12px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
    color: #475569; margin: 0; padding: 14px 18px; border-bottom: 1px solid #e2e8f0;
}
.hero-ed-body { padding: 18px; }
.hero-ed-label { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
.hero-ed-hint { font-size: 11.5px; color: #64748b; }
.hero-fr { background: #f8fafc; border-left: 3px solid #cbd5e1; }

/* Sticky save toolbar — always reachable, however long the form gets */
.hero-ed-toolbar {
    position: sticky; top: 64px; z-index: 90;
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
    padding: 12px 16px; box-shadow: 0 2px 8px rgba(15,23,42,.05);
}
.hero-ed-toolbar__title { display: flex; align-items: center; gap: 12px; min-width: 0; }
.hero-ed-back {
    display: flex; align-items: center; justify-content: center;
    width: 34px; height: 34px; flex-shrink: 0; border-radius: 9px;
    background: #f1f5f9; color: #475569; text-decoration: none; font-size: 15px;
    transition: background .15s ease, color .15s ease;
}
.hero-ed-back:hover { background: #e2e8f0; color: #0f172a; }
.hero-ed-toolbar__actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
#heroSaveBtn[disabled] { opacity: .75; cursor: wait; }

/* Live preview */
.hero-prev {
    position: relative; overflow: hidden; border-radius: 12px;
    background: #0f172a center/cover no-repeat; color: #fff;
}
.hero-prev--desktop { aspect-ratio: 16/9; }
.hero-prev--mobile  { aspect-ratio: 3/4; max-width: 230px; }
.hero-prev__scrim { position: absolute; inset: 0; }
.hero-prev__content {
    position: absolute; inset: 0; display: flex; flex-direction: column;
    justify-content: center; padding: 7%;
}
.hero-prev--mobile .hero-prev__content { justify-content: flex-end; padding-bottom: 14%; }
.hero-prev.align-right .hero-prev__content { align-items: flex-end; text-align: right; }
.hero-prev__eyebrow { font-size: 8px; font-weight: 700; letter-spacing: .14em; color: #ffc107; text-transform: uppercase; }
.hero-prev__title { font-family: 'Poppins',sans-serif; font-weight: 700; font-size: clamp(13px, 2.4vw, 22px); line-height: 1.08; margin: 6px 0; }
.hero-prev--mobile .hero-prev__title { font-size: 15px; }
.hero-prev__desc { font-size: 9.5px; opacity: .88; line-height: 1.5; max-width: 62%; }
.hero-prev--mobile .hero-prev__desc { max-width: 100%; font-size: 9px; }
.hero-prev__btns { display: flex; gap: 6px; margin-top: 10px; flex-wrap: wrap; }
.hero-prev__btn { font-size: 8.5px; font-weight: 600; padding: 5px 10px; border-radius: 4px; background: #ffc107; color: #08203f; }
.hero-prev__btn.ghost { background: rgba(255,255,255,.12); color: #fff; border: 1px solid rgba(255,255,255,.45); }
.focal-dot {
    position: absolute; width: 16px; height: 16px; border-radius: 50%;
    border: 2px solid #fff; background: rgba(255,193,7,.85);
    transform: translate(-50%, -50%); box-shadow: 0 0 0 2px rgba(0,0,0,.35); pointer-events: none;
}
</style>

<?php
$statusTone = ['draft' => 'warning', 'published' => 'success', 'archived' => 'secondary'][$slide['status']] ?? 'secondary';
?>
<div class="hero-ed-toolbar mb-4">
    <div class="hero-ed-toolbar__title">
        <a href="<?php echo url('admin/hero'); ?>" class="hero-ed-back" title="Back to slides">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div class="min-width-0">
            <h1 class="fw-bold mb-0 text-truncate" style="font-size: 19px; color: #0f172a;">
                <?php echo $isNew ? 'New Hero Slide' : 'Edit Hero Slide'; ?>
            </h1>
            <p class="text-muted mb-0" style="font-size: 12px;">Homepage hero — shown full-bleed above the fold.</p>
        </div>
    </div>
    <div class="hero-ed-toolbar__actions">
        <span class="badge bg-<?php echo e($statusTone); ?> rounded-pill text-uppercase" id="heroStatusPill" style="font-size: 10.5px; letter-spacing: .04em; padding: 6px 11px;">
            <?php echo e(ucfirst($slide['status'])); ?>
        </span>
        <a href="<?php echo url('admin/hero'); ?>" class="btn btn-light border rounded-3">Cancel</a>
        <button type="submit" form="heroForm" class="btn btn-primary rounded-3 fw-semibold px-4" id="heroSaveBtn">
            <i class="bi bi-check-lg me-1"></i> Save slide
        </button>
    </div>
</div>

<?php if ($flashMessage): ?>
<div class="alert alert-<?php echo e($flashType); ?> alert-dismissible fade show rounded-3 border-0 shadow-sm">
    <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" id="heroForm">
    <?php echo csrfField(); ?>

    <div class="row g-4">
        <!-- ============================ Main column ============================ -->
        <div class="col-lg-8">

            <div class="hero-ed-panel mb-4">
                <h2>Editorial copy</h2>
                <div class="hero-ed-body">
                    <div class="mb-3">
                        <div class="hero-ed-label">Eyebrow <span class="text-muted fw-normal">— small category label</span></div>
                        <input type="text" name="eyebrow" maxlength="120" class="form-control form-control-sm rounded-3"
                               value="<?php echo attr($slide['eyebrow']); ?>" placeholder="YOUTH DEVELOPMENT" data-prev="eyebrow">
                        <div class="hero-ed-hint mt-1">Uppercase reads best. Use “•” to separate, e.g. SPORTS • CULTURE • ARTS.</div>
                    </div>

                    <div class="mb-3">
                        <div class="hero-ed-label">Headline <span class="text-danger">*</span></div>
                        <textarea name="title" rows="2" maxlength="255" required
                                  class="form-control form-control-sm rounded-3" data-prev="title"
                                  placeholder="Empowering Young People.&#10;Building a Better Future."><?php echo e($slide['title']); ?></textarea>
                        <div class="hero-ed-hint mt-1">Each new line becomes its own line on the hero. Two or three short lines work best.</div>
                    </div>

                    <div class="mb-3">
                        <div class="hero-ed-label">Description</div>
                        <textarea name="description" rows="3" maxlength="500"
                                  class="form-control form-control-sm rounded-3" data-prev="desc"><?php echo e($slide['description']); ?></textarea>
                        <div class="hero-ed-hint mt-1">One or two sentences. Visitors should get the message in about five seconds.</div>
                    </div>

                    <div class="mb-3">
                        <div class="hero-ed-label">Key facts <span class="text-muted fw-normal">— optional, up to three, separated by |</span></div>
                        <input type="text" name="highlights" maxlength="255" class="form-control form-control-sm rounded-3 mb-2"
                               value="<?php echo attr($slide['highlights'] ?? ''); ?>" placeholder="Flexible schedules | Service certificate | On-site or hybrid">
                        <input type="text" name="highlights_fr" maxlength="255" class="form-control form-control-sm rounded-3"
                               value="<?php echo attr($slide['highlights_fr'] ?? ''); ?>" placeholder="French: Horaires flexibles | Certificat de service | Sur place ou hybride">
                        <div class="hero-ed-hint mt-1">Shown as small labels under the description. Use verified facts only.</div>
                    </div>

                    <div class="mb-0">
                        <div class="hero-ed-label">Micro-metadata badge <span class="text-muted fw-normal">— optional</span></div>
                        <input type="text" name="badge" maxlength="80" class="form-control form-control-sm rounded-3"
                               value="<?php echo attr($slide['badge']); ?>" placeholder="SINCE 2002">
                        <div class="hero-ed-hint mt-1">
                            <i class="bi bi-exclamation-triangle text-warning me-1"></i>Use verified facts only — never an unchecked statistic.
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-ed-panel hero-fr mb-4">
                <h2>French translation <span class="text-muted fw-normal text-lowercase">— optional, falls back to English</span></h2>
                <div class="hero-ed-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="hero-ed-label">Eyebrow (FR)</div>
                            <input type="text" name="eyebrow_fr" maxlength="120" class="form-control form-control-sm rounded-3" value="<?php echo attr($slide['eyebrow_fr']); ?>">
                        </div>
                        <div class="col-md-6">
                            <div class="hero-ed-label">Badge stays as entered above</div>
                            <input type="text" class="form-control form-control-sm rounded-3 bg-white" value="<?php echo attr($slide['badge']); ?>" disabled>
                        </div>
                        <div class="col-12">
                            <div class="hero-ed-label">Headline (FR)</div>
                            <textarea name="title_fr" rows="2" maxlength="255" class="form-control form-control-sm rounded-3"><?php echo e($slide['title_fr']); ?></textarea>
                        </div>
                        <div class="col-12">
                            <div class="hero-ed-label">Description (FR)</div>
                            <textarea name="description_fr" rows="3" maxlength="500" class="form-control form-control-sm rounded-3"><?php echo e($slide['description_fr']); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-ed-panel mb-4">
                <h2>Calls to action</h2>
                <div class="hero-ed-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <div class="hero-ed-label">Primary button text</div>
                            <input type="text" name="primary_cta_text" maxlength="80" class="form-control form-control-sm rounded-3"
                                   value="<?php echo attr($slide['primary_cta_text']); ?>" placeholder="Explore Our Programs" data-prev="cta1">
                        </div>
                        <div class="col-md-4">
                            <div class="hero-ed-label">Primary link</div>
                            <input type="text" name="primary_cta_url" maxlength="500" class="form-control form-control-sm rounded-3"
                                   value="<?php echo attr($slide['primary_cta_url']); ?>" placeholder="programs">
                        </div>
                        <div class="col-md-3">
                            <div class="hero-ed-label">Text (FR)</div>
                            <input type="text" name="primary_cta_text_fr" maxlength="80" class="form-control form-control-sm rounded-3" value="<?php echo attr($slide['primary_cta_text_fr']); ?>">
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-5">
                            <div class="hero-ed-label">Secondary button text</div>
                            <input type="text" name="secondary_cta_text" maxlength="80" class="form-control form-control-sm rounded-3"
                                   value="<?php echo attr($slide['secondary_cta_text']); ?>" placeholder="Discover VJN" data-prev="cta2">
                        </div>
                        <div class="col-md-4">
                            <div class="hero-ed-label">Secondary link</div>
                            <input type="text" name="secondary_cta_url" maxlength="500" class="form-control form-control-sm rounded-3"
                                   value="<?php echo attr($slide['secondary_cta_url']); ?>" placeholder="about">
                        </div>
                        <div class="col-md-3">
                            <div class="hero-ed-label">Text (FR)</div>
                            <input type="text" name="secondary_cta_text_fr" maxlength="80" class="form-control form-control-sm rounded-3" value="<?php echo attr($slide['secondary_cta_text_fr']); ?>">
                        </div>
                    </div>

                    <div class="hero-ed-hint mt-2">
                        Links may be a site path (<code>programs/education</code>) or a full URL. A button only appears when it has both text and a link.
                    </div>
                </div>
            </div>

            <div class="hero-ed-panel mb-4">
                <h2>Imagery</h2>
                <div class="hero-ed-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="hero-ed-label">Desktop image <span class="text-muted fw-normal">— 16:9</span></div>
                            <div class="input-group input-group-sm mb-2">
                                <input type="text" name="desktop_image_existing" id="heroDesktopImg" class="form-control" placeholder="Select from Media Library..." value="<?php echo attr($slide['desktop_image']); ?>">
                                <button type="button" class="btn btn-outline-primary" onclick="MediaPicker.open({type: 'image', title: 'Select Hero Desktop Slide Image', onSelect: (m) => { document.getElementById('heroDesktopImg').value = m.file_path; }})">
                                    <i class="bi bi-folder2-open"></i> Browse
                                </button>
                            </div>
                            <div class="small text-muted mb-1">Or upload new image:</div>
                            <input type="file" name="desktop_upload" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm rounded-3 mb-2">
                            <?php if (!empty($slide['desktop_image'])): ?>
                                <div class="form-check form-check-sm">
                                    <input class="form-check-input" type="checkbox" name="remove_desktop" value="1" id="rmD">
                                    <label class="form-check-label small text-danger" for="rmD">Remove current desktop image</label>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <div class="hero-ed-label">Mobile image <span class="text-muted fw-normal">— 3:4, optional</span></div>
                            <div class="input-group input-group-sm mb-2">
                                <input type="text" name="mobile_image_existing" id="heroMobileImg" class="form-control" placeholder="Select from Media Library..." value="<?php echo attr($slide['mobile_image']); ?>">
                                <button type="button" class="btn btn-outline-primary" onclick="MediaPicker.open({type: 'image', title: 'Select Hero Mobile Slide Image', onSelect: (m) => { document.getElementById('heroMobileImg').value = m.file_path; }})">
                                    <i class="bi bi-folder2-open"></i> Browse
                                </button>
                            </div>
                            <div class="small text-muted mb-1">Or upload new image:</div>
                            <input type="file" name="mobile_upload" accept="image/jpeg,image/png,image/webp" class="form-control form-control-sm rounded-3 mb-2">
                            <?php if (!empty($slide['mobile_image'])): ?>
                                <div class="form-check form-check-sm">
                                    <input class="form-check-input" type="checkbox" name="remove_mobile" value="1" id="rmM">
                                    <label class="form-check-label small text-danger" for="rmM">Remove current mobile image</label>
                                </div>
                            <?php endif; ?>
                            <div class="hero-ed-hint mt-1">Leave empty to reuse the desktop image on phones.</div>
                        </div>

                        <div class="col-12">
                            <div class="hero-ed-label">Image description (alt text)</div>
                            <input type="text" name="alt_text" maxlength="255" class="form-control form-control-sm rounded-3"
                                   value="<?php echo attr($slide['alt_text']); ?>" placeholder="Young people at a VJN training session">
                            <div class="hero-ed-hint mt-1">Describe what is happening in the photograph, for screen readers and search engines.</div>
                        </div>
                    </div>

                    <div class="alert alert-light border small mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        JPG, PNG or WebP up to <?php echo readableFileSize(UPLOAD_MAX_SIZE_IMAGE); ?>.
                        Uploads are automatically cropped and compressed into responsive WebP and JPEG sizes.
                    </div>
                </div>
            </div>

            <div class="hero-ed-panel">
                <h2>Art direction</h2>
                <div class="hero-ed-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="hero-ed-label">Text position</div>
                            <select name="text_align" class="form-select form-select-sm rounded-3" data-prev="align">
                                <option value="left"  <?php echo $slide['text_align'] === 'left'  ? 'selected' : ''; ?>>Left</option>
                                <option value="right" <?php echo $slide['text_align'] === 'right' ? 'selected' : ''; ?>>Right</option>
                            </select>
                            <div class="hero-ed-hint mt-1">Put the text on the opposite side from the main subject.</div>
                        </div>

                        <div class="col-md-6">
                            <div class="hero-ed-label">Overlay strength — <span id="ovVal"><?php echo (int)$slide['overlay_strength']; ?></span>%</div>
                            <input type="range" name="overlay_strength" min="0" max="100" step="2"
                                   value="<?php echo (int)$slide['overlay_strength']; ?>" class="form-range" data-prev="overlay">
                            <div class="hero-ed-hint">Higher makes the text easier to read; lower shows more of the photograph.</div>
                        </div>

                        <div class="col-md-6">
                            <div class="hero-ed-label">Focal point — horizontal <span id="fxVal"><?php echo (int)$slide['focal_x']; ?></span>%</div>
                            <input type="range" name="focal_x" min="0" max="100" step="1"
                                   value="<?php echo (int)$slide['focal_x']; ?>" class="form-range" data-prev="focalx">
                        </div>
                        <div class="col-md-6">
                            <div class="hero-ed-label">Focal point — vertical <span id="fyVal"><?php echo (int)$slide['focal_y']; ?></span>%</div>
                            <input type="range" name="focal_y" min="0" max="100" step="1"
                                   value="<?php echo (int)$slide['focal_y']; ?>" class="form-range" data-prev="focaly">
                            <div class="hero-ed-hint">Keeps the important part of the photo in frame as the hero is cropped.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================ Side column ============================ -->
        <div class="col-lg-4">

            <div class="hero-ed-panel mb-4" style="position: sticky; top: 20px;">
                <h2>Live preview</h2>
                <div class="hero-ed-body">
                    <div class="small text-muted mb-2"><i class="bi bi-display me-1"></i>Desktop</div>
                    <div class="hero-prev hero-prev--desktop <?php echo $slide['text_align'] === 'right' ? 'align-right' : ''; ?>" id="prevDesktop"
                         style="<?php echo $desktopPreview['fallback'] ? "background-image:url('" . attr($desktopPreview['fallback']) . "')" : ''; ?>; background-position: <?php echo (int)$slide['focal_x']; ?>% <?php echo (int)$slide['focal_y']; ?>%;">
                        <div class="hero-prev__scrim" id="prevScrimD"></div>
                        <div class="focal-dot" id="focalDot" style="left: <?php echo (int)$slide['focal_x']; ?>%; top: <?php echo (int)$slide['focal_y']; ?>%;"></div>
                        <div class="hero-prev__content">
                            <div class="hero-prev__eyebrow" data-p="eyebrow"><?php echo e($slide['eyebrow']); ?></div>
                            <div class="hero-prev__title" data-p="title"><?php echo nl2br(e($slide['title'])); ?></div>
                            <div class="hero-prev__desc" data-p="desc"><?php echo e(truncate($slide['description'], 110)); ?></div>
                            <div class="hero-prev__btns">
                                <span class="hero-prev__btn" data-p="cta1"><?php echo e($slide['primary_cta_text']); ?></span>
                                <span class="hero-prev__btn ghost" data-p="cta2"><?php echo e($slide['secondary_cta_text']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="small text-muted mt-3 mb-2"><i class="bi bi-phone me-1"></i>Mobile</div>
                    <div class="hero-prev hero-prev--mobile" id="prevMobile"
                         style="<?php echo ($mobilePreview['fallback'] ?: $desktopPreview['fallback']) ? "background-image:url('" . attr($mobilePreview['fallback'] ?: $desktopPreview['fallback']) . "')" : ''; ?>; background-position: <?php echo (int)$slide['focal_x']; ?>% <?php echo (int)$slide['focal_y']; ?>%;">
                        <div class="hero-prev__scrim" style="background: linear-gradient(0deg, rgba(4,12,30,.94) 0%, rgba(4,12,30,.72) 40%, rgba(4,12,30,.3) 100%);"></div>
                        <div class="hero-prev__content">
                            <div class="hero-prev__eyebrow" data-p="eyebrow"><?php echo e($slide['eyebrow']); ?></div>
                            <div class="hero-prev__title" data-p="title"><?php echo nl2br(e($slide['title'])); ?></div>
                            <div class="hero-prev__btns">
                                <span class="hero-prev__btn" data-p="cta1"><?php echo e($slide['primary_cta_text']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="hero-ed-hint mt-2">Preview is indicative — check the live homepage after saving.</div>
                </div>
            </div>

            <div class="hero-ed-panel mb-4">
                <h2>Publishing</h2>
                <div class="hero-ed-body">
                    <div class="mb-3">
                        <div class="hero-ed-label">Status</div>
                        <select name="status" id="heroStatusSelect" class="form-select form-select-sm rounded-3">
                            <?php foreach (HeroSlideRepository::STATUSES as $s): ?>
                                <option value="<?php echo $s; ?>" <?php echo $slide['status'] === $s ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="hero-ed-hint mt-1">Only <strong>published</strong> slides inside their date window appear on the homepage.</div>
                    </div>

                    <div class="mb-3">
                        <div class="hero-ed-label">Start showing <span class="text-muted fw-normal">— optional</span></div>
                        <input type="datetime-local" name="start_at" class="form-control form-control-sm rounded-3"
                               value="<?php echo attr($slide['start_at'] ? date('Y-m-d\TH:i', strtotime($slide['start_at'])) : ''); ?>">
                    </div>

                    <div class="mb-2">
                        <div class="hero-ed-label">Stop showing <span class="text-muted fw-normal">— optional</span></div>
                        <input type="datetime-local" name="end_at" class="form-control form-control-sm rounded-3"
                               value="<?php echo attr($slide['end_at'] ? date('Y-m-d\TH:i', strtotime($slide['end_at'])) : ''); ?>">
                        <div class="hero-ed-hint mt-1">Ideal for a campaign slide — it appears and disappears on its own.</div>
                    </div>

                    <?php if (!$isNew): ?>
                        <?php $st = HeroSlideRepository::liveState($slide); ?>
                        <div class="alert alert-<?php echo e($st['tone']); ?> py-2 px-3 small rounded-3 mb-0 mt-3">
                            <strong>Right now:</strong> <?php echo e($st['label']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary rounded-3 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Save slide
                </button>
                <a href="<?php echo url('admin/hero'); ?>" class="btn btn-light border rounded-3">Cancel</a>
            </div>
        </div>
    </div>
</form>

<script>
/* Live preview — mirrors the form into the desktop and mobile mock frames. */
(function () {
    var form = document.getElementById('heroForm');
    if (!form) return;

    function setAll(key, value, isHtml) {
        form.ownerDocument.querySelectorAll('[data-p="' + key + '"]').forEach(function (el) {
            if (isHtml) { el.innerHTML = value; } else { el.textContent = value; }
            el.style.display = value ? '' : 'none';
        });
    }

    function esc(s) {
        return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function scrim() {
        var strength = parseInt(form.overlay_strength.value, 10) / 100;
        var right = form.text_align.value === 'right';
        var dir = right ? '270deg' : '90deg';
        document.getElementById('prevScrimD').style.background =
            'linear-gradient(' + dir + ',' +
            'rgba(4,12,30,' + (strength * 1.05) + ') 0%,' +
            'rgba(4,12,30,' + (strength * 0.9) + ') 26%,' +
            'rgba(4,12,30,' + (strength * 0.55) + ') 52%,' +
            'rgba(4,12,30,' + (strength * 0.18) + ') 76%,' +
            'rgba(4,12,30,0.05) 100%)';
        document.getElementById('prevDesktop').classList.toggle('align-right', right);
    }

    function focal() {
        var x = form.focal_x.value, y = form.focal_y.value;
        ['prevDesktop', 'prevMobile'].forEach(function (id) {
            document.getElementById(id).style.backgroundPosition = x + '% ' + y + '%';
        });
        var dot = document.getElementById('focalDot');
        dot.style.left = x + '%';
        dot.style.top = y + '%';
        document.getElementById('fxVal').textContent = x;
        document.getElementById('fyVal').textContent = y;
    }

    form.addEventListener('input', function (e) {
        var key = e.target.getAttribute('data-prev');
        if (key === 'title') {
            setAll('title', esc(e.target.value).replace(/\n/g, '<br>'), true);
        } else if (key === 'eyebrow') {
            setAll('eyebrow', e.target.value);
        } else if (key === 'desc') {
            setAll('desc', e.target.value.slice(0, 110));
        } else if (key === 'cta1' || key === 'cta2') {
            setAll(key, e.target.value);
        } else if (key === 'overlay') {
            document.getElementById('ovVal').textContent = e.target.value;
            scrim();
        } else if (key === 'focalx' || key === 'focaly') {
            focal();
        } else if (key === 'align') {
            scrim();
        }
    });

    form.addEventListener('change', function (e) {
        if (e.target.getAttribute('data-prev') === 'align') scrim();
    });

    scrim();
    focal();

    // Keep the toolbar status pill in sync with the Publishing status field
    var statusSelect = document.getElementById('heroStatusSelect');
    var statusPill = document.getElementById('heroStatusPill');
    var statusTones = { draft: 'warning', published: 'success', archived: 'secondary' };
    if (statusSelect && statusPill) {
        statusSelect.addEventListener('change', function () {
            var tone = statusTones[statusSelect.value] || 'secondary';
            statusPill.className = 'badge bg-' + tone + ' rounded-pill text-uppercase';
            statusPill.style.fontSize = '10.5px';
            statusPill.style.letterSpacing = '.04em';
            statusPill.style.padding = '6px 11px';
            statusPill.textContent = statusSelect.value.charAt(0).toUpperCase() + statusSelect.value.slice(1);
        });
    }

    // Prevent a double-submit and give clear feedback while the slide saves
    var saveBtn = document.getElementById('heroSaveBtn');
    var isDirty = false;
    form.addEventListener('input', function () { isDirty = true; });
    form.addEventListener('change', function () { isDirty = true; });

    form.addEventListener('submit', function () {
        isDirty = false;
        if (saveBtn) {
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Saving…';
        }
    });

    window.addEventListener('beforeunload', function (e) {
        if (isDirty) {
            var msg = 'You have unsaved changes to this hero slide. Are you sure you want to leave?';
            e.preventDefault();
            e.returnValue = msg;
            return msg;
        }
    });
})();
</script>
<script src="<?php echo asset('js/media-picker.js'); ?>"></script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
