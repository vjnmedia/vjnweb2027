<?php
/**
 * Professional Article Editor - CMS Publishing Interface
 *
 * Complete editorial workflow with:
 * - Two-column layout (desktop responsive)
 * - Rich text WYSIWYG editor
 * - All professional publishing features
 * - Category, tags, media, SEO, social settings
 * - Preview and scheduling
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
requireEditor();

$lang = $_SESSION['language'] ?? 'en';
$pageTitle = 'Article Editor | VJN Admin';
$activeNav = 'blog';

$isNew = !isset($_GET['id']);
$articleId = $isNew ? null : (int)$_GET['id'];
$article = null;
$categories = NewsRepository::getCategories();
$allTags = NewsRepository::getTags();
$articleTags = [];
$flashMessage = '';
$flashType = 'success';

// Load existing article if editing
if (!$isNew && $articleId) {
    $article = NewsRepository::getById($articleId);
    if (!$article) {
        $flashMessage = "Article not found.";
        $flashType = 'danger';
    } else {
        $articleTags = NewsRepository::getArticleTags($articleId);
    }
}

// Handle article save/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken()) {
        $flashMessage = 'Security token expired. Please refresh the page and try again.';
        $flashType = 'danger';
    } else {
        $action = $_POST['action'] ?? 'save_draft';
        $title = trim($_POST['title'] ?? '');
        $slug = trim($_POST['slug'] ?? '');
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = $_POST['content'] ?? '';
        $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $author = trim($_POST['author'] ?? $_SESSION['user_name'] ?? 'Vision Jeunesse Nouvelle Staff');
        $authorId = $_SESSION['user_id'] ?? null;
        $featuredImage = trim($_POST['featured_image'] ?? '');
        $imageAlt = trim($_POST['image_alt'] ?? '');
        $imageCaption = trim($_POST['image_caption'] ?? '');
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $seoTitle = trim($_POST['seo_title'] ?? '');
        $seoDesc = trim($_POST['seo_description'] ?? '');
        $ogTitle = trim($_POST['og_title'] ?? '');
        $ogDesc = trim($_POST['og_description'] ?? '');
        $ogImage = trim($_POST['og_image'] ?? '');
        $tagIds = !empty($_POST['tags']) ? (array)$_POST['tags'] : [];
        $scheduleDate = trim($_POST['schedule_date'] ?? '');
        $scheduleTime = trim($_POST['schedule_time'] ?? '');
        $publishedDateInput = trim($_POST['published_date'] ?? '');
        $publishedTimeInput = trim($_POST['published_time'] ?? '');

        if (empty($title)) {
            $flashMessage = "Article title is required.";
            $flashType = 'danger';
        } elseif (empty($content)) {
            $flashMessage = "Article content is required.";
            $flashType = 'danger';
        } else {
            try {
                $articleData = [
                    'title' => $title,
                    'slug' => $slug,
                    'excerpt' => $excerpt,
                    'content' => $content,
                    'category_id' => $categoryId,
                    'author' => $author,
                    'author_id' => $authorId,
                    'featured_image' => $featuredImage,
                    'image_alt' => $imageAlt,
                    'image_caption' => $imageCaption,
                    'is_featured' => $isFeatured,
                    'seo_title' => $seoTitle,
                    'seo_description' => $seoDesc,
                    'og_title' => $ogTitle,
                    'og_description' => $ogDesc,
                    'og_image' => $ogImage,
                    'lang' => $lang,
                    'source_type' => trim($_POST['source_type'] ?? $article['source_type'] ?? ''),
                    'source_url' => trim($_POST['source_url'] ?? $article['source_url'] ?? ''),
                    'source_post_id' => trim($_POST['source_post_id'] ?? $article['source_post_id'] ?? ''),
                    'x_post_text' => trim($_POST['x_post_text'] ?? $article['x_post_text'] ?? ''),
                    'ai_assisted' => isset($_POST['ai_assisted']) ? (int)$_POST['ai_assisted'] : (int)($article['ai_assisted'] ?? 0)
                ];

                // Admin-supplied publication date/time overrides the automatic "now" stamp,
                // for any action — it's a display/sort-order field only, not a visibility gate.
                if (!empty($publishedDateInput)) {
                    $publishedAtTs = strtotime($publishedDateInput . ' ' . ($publishedTimeInput ?: '00:00'));
                    if ($publishedAtTs !== false) {
                        $articleData['published_at'] = date('Y-m-d H:i:s', $publishedAtTs);
                    }
                }

                if ($isNew) {
                    // Create new article
                    if ($action === 'publish') {
                        $articleData['status'] = 'published';
                        $articleData['visibility'] = 'public';
                        if (empty($articleData['published_at'])) {
                            $articleData['published_at'] = date('Y-m-d H:i:s');
                        }
                    } elseif ($action === 'schedule' && !empty($scheduleDate) && !empty($scheduleTime)) {
                        $articleData['status'] = 'scheduled';
                        $articleData['scheduled_at'] = date('Y-m-d H:i:s', strtotime("$scheduleDate $scheduleTime"));
                    } else {
                        $articleData['status'] = 'draft';
                    }

                    $articleId = NewsRepository::create($articleData);
                    if (!empty($tagIds)) {
                        NewsRepository::updateTags($articleId, $tagIds);
                    }
                    $flashMessage = "Article created successfully!";
                    redirect(url("admin/blog/editor?id=$articleId"));
                } else {
                    // Update existing article
                    if ($action === 'publish') {
                        $articleData['status'] = 'published';
                        $articleData['visibility'] = 'public';
                        if (empty($articleData['published_at']) && empty($article['published_at'])) {
                            $articleData['published_at'] = date('Y-m-d H:i:s');
                        }
                    } elseif ($action === 'schedule' && !empty($scheduleDate) && !empty($scheduleTime)) {
                        $articleData['status'] = 'scheduled';
                        $articleData['scheduled_at'] = date('Y-m-d H:i:s', strtotime("$scheduleDate $scheduleTime"));
                    } elseif ($action === 'save_draft') {
                        $articleData['status'] = 'draft';
                    }

                    NewsRepository::update($articleId, $articleData);
                    NewsRepository::updateTags($articleId, $tagIds);
                    $flashMessage = "Article updated successfully!";
                    $article = NewsRepository::getById($articleId);
                    $articleTags = NewsRepository::getArticleTags($articleId);
                }
            } catch (Exception $e) {
                $flashMessage = "Error saving article: " . $e->getMessage();
                $flashType = 'danger';
            }
        }
    }
}

require_once INCLUDES_DIR . '/admin_header.php';
?>

<style>
    .editor-container {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 2rem;
    }

    @media (max-width: 1200px) {
        .editor-container {
            grid-template-columns: 1fr;
        }
        .editor-sidebar {
            order: -1;
        }
    }

    .editor-panel {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .editor-panel-title {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .sticky-sidebar {
        position: sticky;
        top: 100px;
    }

    .btn-publish-group {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .status-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-draft { background: #fef3c7; color: #92400e; }
    .status-published { background: #d1fae5; color: #065f46; }
    .status-scheduled { background: #dbeafe; color: #0c4a6e; }

    .form-field {
        margin-bottom: 1.25rem;
    }

    .form-field label {
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.5rem;
        display: block;
    }

    .char-count {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 0.25rem;
    }

    .slug-preview {
        display: inline-block;
        padding: 0.5rem 0.75rem;
        background: #f1f5f9;
        border-radius: 4px;
        font-size: 12px;
        font-family: monospace;
        color: #475569;
        margin-top: 0.5rem;
        word-break: break-all;
    }

    .collapsible-section {
        border-top: 1px solid #e2e8f0;
        padding-top: 1rem;
        margin-top: 1rem;
    }

    .tag-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 0.65rem;
        background: #e0e7ff;
        color: #4338ca;
        border-radius: 4px;
        font-size: 12px;
        margin-bottom: 0.5rem;
        margin-right: 0.5rem;
    }

    .tag-badge button {
        background: none;
        border: none;
        color: currentColor;
        cursor: pointer;
        padding: 0;
        margin-left: 0.25rem;
        font-size: 14px;
    }

    .mce-tinymce {
        border: 1px solid #e2e8f0 !important;
        border-radius: 6px !important;
    }

    .preview-image {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 6px;
        margin-top: 0.5rem;
    }

    .save-indicator {
        font-size: 12px;
        color: #10b981;
        display: none;
    }

    .save-indicator.show {
        display: block;
    }

    .seo-preview {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 1rem;
        font-size: 13px;
        margin-top: 0.5rem;
    }

    .seo-preview-title {
        color: #1a0dff;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .seo-preview-url {
        color: #006621;
        font-size: 12px;
        margin-bottom: 0.25rem;
    }

    .seo-preview-desc {
        color: #555;
        line-height: 1.4;
    }
</style>

<!-- Header -->
<div class="mb-4">
    <a href="<?php echo url('admin/blog'); ?>" class="btn btn-sm btn-light border mb-3">
        <i class="bi bi-arrow-left"></i> Back to Articles
    </a>
    <h1 class="fw-bold" style="font-size: 28px; color: #0f172a; margin-bottom: 0.5rem;">
        <?php echo $isNew ? 'Create New Article' : 'Edit Article'; ?>
    </h1>
    <p class="text-muted small">Craft and publish professional content for your audience.</p>
</div>

<?php if (!empty($flashMessage)): ?>
<div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 mb-4" role="alert">
    <i class="bi bi-info-circle-fill me-2"></i> <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Main Editor Form -->
<form method="POST" id="editorForm" class="editor-container">
    <?php echo csrfField(); ?>
    <input type="hidden" name="action" id="formAction" value="save_draft">
    <input type="hidden" name="schedule_date" value="">
    <input type="hidden" name="schedule_time" value="">
    <input type="hidden" name="source_type" value="<?php echo htmlspecialchars($article['source_type'] ?? ''); ?>">
    <input type="hidden" name="source_url" value="<?php echo htmlspecialchars($article['source_url'] ?? ''); ?>">
    <input type="hidden" name="source_post_id" value="<?php echo htmlspecialchars($article['source_post_id'] ?? ''); ?>">
    <input type="hidden" name="x_post_text" value="<?php echo htmlspecialchars($article['x_post_text'] ?? ''); ?>">
    <input type="hidden" name="ai_assisted" value="<?php echo (int)($article['ai_assisted'] ?? 0); ?>">

    <!-- LEFT COLUMN: Main Editor -->
    <div class="editor-main">

        <!-- Source Traceability & Fact Check Banner (When imported from X) -->
        <?php if (!empty($article['source_type']) && $article['source_type'] === 'x'): ?>
        <div class="editor-panel mb-4 p-3" style="border-left: 4px solid #0f172a; background: #f8fafc;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-dark text-white rounded-pill px-3 py-1"><i class="bi bi-twitter-x me-1"></i> Source: X (Twitter)</span>
                    <?php if (!empty($article['ai_assisted'])): ?>
                        <span class="badge bg-info text-white rounded-pill px-3 py-1"><i class="bi bi-magic me-1"></i> AI-Assisted Draft</span>
                    <?php endif; ?>
                </div>
                <?php if (!empty($article['source_url'])): ?>
                <a href="<?php echo htmlspecialchars($article['source_url']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    <i class="bi bi-box-arrow-up-right me-1"></i> View Original on X
                </a>
                <?php endif; ?>
            </div>

            <div class="alert alert-warning border-0 rounded-3 p-3 my-2 small d-flex align-items-center gap-2">
                <i class="bi bi-shield-exclamation fs-5 text-warning flex-shrink-0"></i>
                <div><strong>Fact-Check Warning:</strong> AI-assisted draft. Verify all names, dates, numbers, locations, and claims before publishing.</div>
            </div>

            <?php if (!empty($article['x_post_text'])): ?>
            <details class="mt-2">
                <summary class="small fw-bold text-dark" style="cursor: pointer;">
                    <i class="bi bi-chat-left-text me-1"></i> Compare with Original X Post Text
                </summary>
                <div class="p-3 bg-white border rounded-3 mt-2 small text-dark" style="line-height: 1.6;">
                    <?php echo nl2br(htmlspecialchars($article['x_post_text'])); ?>
                </div>
            </details>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Title -->
        <div class="editor-panel">
            <input type="text" name="title" id="articleTitle" class="form-control form-control-lg fw-bold"
                   placeholder="Enter article title..." value="<?php echo e($article['title'] ?? ''); ?>" required>
            <div class="char-count">
                <span id="titleCount">0</span>/70 characters recommended
            </div>
        </div>

        <!-- URL Slug -->
        <div class="editor-panel">
            <div class="form-field">
                <label>Article URL Slug</label>
                <div class="input-group">
                    <span class="input-group-text small" style="background: #f1f5f9; font-size: 12px;">
                        <?php echo url('news'); ?>/
                    </span>
                    <input type="text" name="slug" id="articleSlug" class="form-control"
                           value="<?php echo e($article['slug'] ?? ''); ?>" placeholder="auto-generated">
                </div>
                <small class="text-muted">Auto-generated from title. Edit to customize URL.</small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="generateSlug()">
                <i class="bi bi-arrow-repeat"></i> Auto-generate
            </button>
        </div>

        <!-- Excerpt -->
        <div class="editor-panel">
            <div class="form-field">
                <label>Article Excerpt / Summary</label>
                <textarea name="excerpt" id="articleExcerpt" class="form-control" rows="3"
                          placeholder="Write a brief 1-2 sentence summary for cards and social sharing..."><?php echo e($article['excerpt'] ?? ''); ?></textarea>
                <div class="char-count">
                    <span id="excerptCount">0</span>/160 characters (recommended)
                </div>
            </div>
        </div>

        <!-- Featured Image -->
        <div class="editor-panel">
            <div class="form-field">
                <label class="fw-bold">Featured Image</label>
                <div class="input-group">
                    <input type="text" name="featured_image" id="featuredImage" class="form-control"
                           placeholder="Select image from media library or paste URL" value="<?php echo e($article['featured_image'] ?? ''); ?>">
                    <button type="button" class="btn btn-outline-primary fw-medium" onclick="openFeaturedImagePicker()">
                        <i class="bi bi-images me-1"></i> Browse Library
                    </button>
                </div>
                <div id="featuredImagePreviewContainer" class="mt-2 <?php echo empty($article['featured_image']) ? 'd-none' : ''; ?>">
                    <img src="<?php echo media_url($article['featured_image'] ?? ''); ?>" id="featuredImagePreview" alt="Featured" class="preview-image rounded-2 border" style="max-height: 140px; object-fit: cover;">
                </div>
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <div class="form-field">
                        <label>Image Alt Text</label>
                        <input type="text" name="image_alt" class="form-control"
                               value="<?php echo e($article['image_alt'] ?? ''); ?>" placeholder="Describe image">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-field">
                        <label>Image Caption</label>
                        <input type="text" name="image_caption" class="form-control"
                               value="<?php echo e($article['image_caption'] ?? ''); ?>" placeholder="Optional caption">
                    </div>
                </div>
            </div>
        </div>

        <!-- Rich Text Editor -->
        <div class="editor-panel">
            <div class="form-field">
                <label>Article Content</label>
                <textarea name="content" id="articleContent" class="form-control" rows="15"
                          required><?php echo $article['content'] ?? ''; ?></textarea>
            </div>
            <div class="d-flex gap-2 align-items-center pt-2 border-top">
                <span id="wordCount" class="text-muted small">0 words</span>
                <span class="text-muted small">•</span>
                <span id="readingTime" class="text-muted small">0 min read</span>
            </div>
        </div>

    </div>

    <!-- RIGHT COLUMN: Sidebar -->
    <div class="editor-sidebar sticky-sidebar">

        <!-- Publication Controls -->
        <div class="editor-panel">
            <div class="editor-panel-title">
                <i class="bi bi-send-fill"></i> Publication
            </div>

            <?php if (!$isNew && $article): ?>
            <div style="margin-bottom: 1rem;">
                <span class="status-indicator status-<?php echo strtolower($article['status']); ?>">
                    <i class="bi bi-circle-fill" style="font-size: 6px;"></i>
                    <?php echo ucfirst($article['status']); ?>
                </span>
            </div>
            <?php endif; ?>

            <div class="btn-publish-group mb-3">
                <button type="button" class="btn btn-outline-secondary flex-grow-1" onclick="setAction('save_draft'); document.getElementById('editorForm').submit();">
                    <i class="bi bi-pencil"></i> Save Draft
                </button>
                <button type="button" class="btn btn-primary flex-grow-1" style="background: #3b82f6;" onclick="setAction('publish'); document.getElementById('editorForm').submit();">
                    <i class="bi bi-check-circle"></i> Publish
                </button>
            </div>

            <button type="button" class="btn btn-sm btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                <i class="bi bi-calendar-event"></i> Schedule for Later
            </button>

            <?php if (!$isNew): ?>
            <div class="mt-3 pt-3 border-top">
                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="confirmArchive(<?php echo $articleId; ?>)">
                    <i class="bi bi-archive"></i> Archive Article
                </button>
            </div>
            <?php endif; ?>
        </div>

        <!-- Publication Date -->
        <div class="editor-panel">
            <div class="editor-panel-title">
                <i class="bi bi-calendar3"></i> Date & Author
            </div>

            <div class="form-field">
                <label>Author</label>
                <input type="text" name="author" class="form-control"
                       value="<?php echo e($article['author'] ?? $_SESSION['user_name'] ?? 'Vision Jeunesse Nouvelle Staff'); ?>">
            </div>

            <div class="form-field">
                <label>Publication Date</label>
                <div class="row g-2">
                    <div class="col-7">
                        <input type="date" name="published_date" class="form-control form-control-sm"
                               value="<?php echo !empty($article['published_at']) ? date('Y-m-d', strtotime($article['published_at'])) : ''; ?>">
                    </div>
                    <div class="col-5">
                        <input type="time" name="published_time" class="form-control form-control-sm"
                               value="<?php echo !empty($article['published_at']) ? date('H:i', strtotime($article['published_at'])) : ''; ?>">
                    </div>
                </div>
                <small class="text-muted">Controls the displayed and sort-order date. Leave blank on a new article to use the moment you first publish.</small>
            </div>
        </div>

        <!-- Category & Tags -->
        <div class="editor-panel">
            <div class="editor-panel-title">
                <i class="bi bi-tag"></i> Category & Tags
            </div>

            <div class="form-field">
                <label>Category</label>
                <select name="category_id" class="form-select">
                    <option value="">— Select Category —</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo ($article['category_id'] ?? null) == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo e($cat['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-field">
                <label>Tags</label>
                <div style="max-height: 120px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px; padding: 0.75rem;">
                    <?php foreach ($allTags as $tag):
                        $isSelected = in_array($tag['id'], array_column($articleTags, 'id'));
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

        <!-- Featured Article -->
        <div class="editor-panel">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_featured"
                       value="1" id="isFeatured" <?php echo ($article['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                <label class="form-check-label fw-bold small" for="isFeatured">
                    <i class="bi bi-star-fill text-warning"></i> Featured Article
                </label>
            </div>
            <small class="text-muted d-block mt-2">Display prominently on homepage and listings</small>
        </div>

        <!-- SEO Settings -->
        <div class="editor-panel collapsible-section">
            <div class="editor-panel-title">
                <i class="bi bi-search"></i> SEO Settings
            </div>

            <div class="form-field">
                <label>SEO Title</label>
                <input type="text" name="seo_title" class="form-control" maxlength="60"
                       value="<?php echo e($article['seo_title'] ?? ''); ?>" placeholder="Leave empty to use article title">
                <small class="text-muted">Recommended: under 60 characters</small>
            </div>

            <div class="form-field">
                <label>Meta Description</label>
                <textarea name="seo_description" class="form-control" rows="2" maxlength="160"
                          placeholder="Leave empty to use excerpt"><?php echo e($article['seo_description'] ?? ''); ?></textarea>
                <small class="text-muted">Recommended: 150-160 characters</small>
            </div>

            <!-- SEO Preview -->
            <div class="seo-preview">
                <div class="seo-preview-title">Google Search Preview</div>
                <div class="seo-preview-url">vjn.rw › news › article-slug</div>
                <div class="seo-preview-desc">
                    <?php echo e(substr($article['seo_description'] ?? $article['excerpt'] ?? 'Article summary...', 0, 160)); ?>
                </div>
            </div>
        </div>

        <!-- Social Sharing -->
        <div class="editor-panel collapsible-section">
            <div class="editor-panel-title">
                <i class="bi bi-share"></i> Social Sharing
            </div>

            <small class="text-muted d-block mb-3">Defaults to title, excerpt, and featured image</small>

            <div class="form-field">
                <label>Social Title</label>
                <input type="text" name="og_title" class="form-control"
                       value="<?php echo e($article['og_title'] ?? ''); ?>" placeholder="Defaults to article title">
            </div>

            <div class="form-field">
                <label>Social Description</label>
                <textarea name="og_description" class="form-control" rows="2"
                          placeholder="Defaults to excerpt"><?php echo e($article['og_description'] ?? ''); ?></textarea>
            </div>

            <div class="form-field">
                <label>Social Image URL</label>
                <input type="text" name="og_image" class="form-control"
                       value="<?php echo e($article['og_image'] ?? ''); ?>" placeholder="Defaults to featured image">
            </div>
        </div>

        <!-- Stats -->
        <?php if (!$isNew && $article): ?>
        <div class="editor-panel">
            <div class="editor-panel-title">
                <i class="bi bi-bar-chart"></i> Stats
            </div>
            <div style="font-size: 13px; line-height: 1.6;">
                <div><strong><?php echo $article['views'] ?? 0; ?></strong> views</div>
                <div><strong><?php echo $article['word_count'] ?? 0; ?></strong> words</div>
                <div><strong><?php echo $article['reading_time'] ?? 0; ?></strong> min read</div>
                <div style="margin-top: 0.5rem; color: #94a3b8; font-size: 11px;">
                    Created: <?php echo date('M d, Y', strtotime($article['created_at'])); ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

</form>

<!-- Schedule Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-light border-0 py-3 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-calendar-event me-2"></i>Schedule Article
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="form-field mb-3">
                    <label class="form-label fw-bold small">Publication Date</label>
                    <input type="date" id="scheduleDate" class="form-control" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                </div>
                <div class="form-field">
                    <label class="form-label fw-bold small">Publication Time</label>
                    <input type="time" id="scheduleTime" class="form-control" value="09:00">
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-3 px-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-pill px-4" onclick="scheduleArticle()">
                    <i class="bi bi-calendar-event me-1"></i> Schedule
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Media Library Modal -->
<div class="modal fade" id="mediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-light border-0 py-3 px-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-images me-2"></i>Media Library
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-info small">
                    <i class="bi bi-info-circle me-2"></i>
                    Media library integration coming soon. For now, provide direct image URLs above.
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo asset('vendor/tinymce/tinymce.min.js'); ?>"></script>
<script>
    // Initialize TinyMCE
    tinymce.init({
        selector: '#articleContent',
        license_key: 'gpl',
        base_url: (window.SITE_URL || '') + '/assets/vendor/tinymce',
        suffix: '.min',
        height: 600,
        plugins: [
            'anchor',
            'autolink',
            'charmap',
            'codesample',
            'emoticons',
            'image',
            'link',
            'lists',
            'media',
            'preview',
            'searchreplace',
            'table',
            'visualblocks',
            'wordcount',
            'help',
            'fullscreen'
        ],
        toolbar: 'undo redo | blocks | ' +
            'bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | ' +
            'bullist numlist outdent indent | ' +
            'link image media codesample emoticons charmap hr | ' +
            'removeformat | help',
        content_style: `
            body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif; font-size: 14px; line-height: 1.6; }
            h2, h3 { margin-top: 1.5em; margin-bottom: 0.5em; }
            p { margin-bottom: 1em; }
            blockquote { border-left: 4px solid #3b82f6; padding-left: 1em; margin-left: 0; color: #666; }
            img { max-width: 100%; height: auto; }
            table { border-collapse: collapse; width: 100%; }
            th, td { border: 1px solid #ddd; padding: 0.75em; text-align: left; }
            th { background: #f5f5f5; font-weight: bold; }
        `,
        entity_encoding: 'raw',
        relative_urls: false,
        convert_urls: false,
        images_upload_handler: function (blobInfo) {
            return new Promise(function (resolve, reject) {
                const formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                formData.append('csrf_token', window.CSRF_TOKEN || '');

                fetch((window.SITE_URL || '') + '/api/media/upload.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        if (data.success && data.file_url) {
                            resolve(data.file_url);
                        } else {
                            reject(data.error || 'Image upload failed.');
                        }
                    })
                    .catch(function () {
                        reject('Image upload failed. Please check your connection and try again.');
                    });
            });
        },
        setup: function(editor) {
            editor.on('change keyup', function() {
                updateWordCount();
            });
        }
    });

    // Auto-generate slug from title
    document.getElementById('articleTitle').addEventListener('input', function() {
        const titleCount = document.getElementById('titleCount');
        titleCount.textContent = this.value.length;

        if (document.getElementById('articleSlug').value === '') {
            generateSlug();
        }
    });

    // Excerpt character count
    document.getElementById('articleExcerpt').addEventListener('input', function() {
        const excerptCount = document.getElementById('excerptCount');
        excerptCount.textContent = this.value.length;
    });

    // Update word count
    function updateWordCount() {
        const editor = tinymce.get('articleContent');
        const content = editor ? editor.getContent({ format: 'text' }) : '';
        const words = content.trim().split(/\s+/).filter(w => w.length > 0).length;
        const readingTime = Math.max(1, Math.ceil(words / 200));

        document.getElementById('wordCount').textContent = words + ' words';
        document.getElementById('readingTime').textContent = readingTime + ' min read';
    }

    // Generate slug
    function generateSlug() {
        const title = document.getElementById('articleTitle').value;
        const slug = title
            .toLowerCase()
            .trim()
            .replace(/[^\w\s-]/g, '')
            .replace(/[\s_]+/g, '-')
            .replace(/^-+|-+$/g, '');

        document.getElementById('articleSlug').value = slug;
    }

    // Set form action
    function setAction(action) {
        document.getElementById('formAction').value = action;
    }

    // Schedule article
    function scheduleArticle() {
        const date = document.getElementById('scheduleDate').value;
        const time = document.getElementById('scheduleTime').value;

        document.querySelector('input[name="schedule_date"]').value = date;
        document.querySelector('input[name="schedule_time"]').value = time;

        setAction('schedule');
        document.getElementById('editorForm').submit();
    }

    // Confirm archive
    function confirmArchive(articleId) {
        if (confirm('Archive this article? It will no longer be visible to the public.')) {
            window.location.href = '<?php echo url('admin/blog'); ?>?set_status=archived&id=' + articleId;
        }
    }

    // Media Picker Integration
    function openFeaturedImagePicker() {
        MediaPicker.open({
            type: 'image',
            title: 'Select Featured Article Image',
            onSelect: function(m) {
                document.getElementById('featuredImage').value = m.file_url;
                const preview = document.getElementById('featuredImagePreview');
                const container = document.getElementById('featuredImagePreviewContainer');
                if (preview && container) {
                    preview.src = m.file_url;
                    container.classList.remove('d-none');
                }
                const altInput = document.querySelector('input[name="image_alt"]');
                if (altInput && !altInput.value && m.alt_text) {
                    altInput.value = m.alt_text;
                }
            }
        });
    }

    // Featured image preview
    document.getElementById('featuredImage').addEventListener('change', function() {
        const preview = document.getElementById('featuredImagePreview');
        const container = document.getElementById('featuredImagePreviewContainer');
        if (this.value && preview && container) {
            preview.src = this.value;
            container.classList.remove('d-none');
        }
    });

    // Initialize counters and unsaved changes detection
    let isArticleDirty = false;
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('titleCount').textContent = document.getElementById('articleTitle').value.length;
        document.getElementById('excerptCount').textContent = document.getElementById('articleExcerpt').value.length;
        updateWordCount();

        const form = document.getElementById('editorForm');
        if (form) {
            form.addEventListener('input', () => isArticleDirty = true);
            form.addEventListener('change', () => isArticleDirty = true);
            form.addEventListener('submit', () => isArticleDirty = false);
        }
    });

    window.addEventListener('beforeunload', function(e) {
        if (isArticleDirty) {
            const msg = 'You have unsaved changes to this article. Are you sure you want to leave?';
            e.preventDefault();
            e.returnValue = msg;
            return msg;
        }
    });
</script>
<script src="<?php echo asset('js/media-picker.js'); ?>"></script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
