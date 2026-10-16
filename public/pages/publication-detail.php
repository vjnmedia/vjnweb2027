<?php
/**
 * Publication Detail Page
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

$slug = $slug ?? $_GET['slug'] ?? null;

if (empty($slug)) {
    die('Publication not found.');
}

$publication = PublicationRepository::getBySlug($slug);
if (!$publication) {
    die('Publication not found.');
}

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

$tags = PublicationRepository::getPublicationTags($publication['id']);
$formattedTitle = PublicationRepository::formatTitle($publication['title']);
$pageTitle = $publication['seo_title'] ?: $formattedTitle;
$pageDescription = $publication['seo_description'] ?: $publication['short_description'];

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<!-- Page Header -->
<section class="bg-primary text-white py-4">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb breadcrumb-light">
                <li class="breadcrumb-item"><a href="<?php echo url('/'); ?>"><?php echo $isFr ? 'Accueil' : 'Home'; ?></a></li>
                <li class="breadcrumb-item"><a href="<?php echo url('publications'); ?>"><?php echo $isFr ? 'Publications' : 'Publications'; ?></a></li>
                <li class="breadcrumb-item active"><?php echo e($publication['type_name']); ?></li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-3"><?php echo e($formattedTitle); ?></h1>
    </div>
</section>

<!-- Content -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Featured Image -->
                <?php if (!empty($publication['featured_image'])): ?>
                <div class="mb-4">
                    <img src="<?php echo e($publication['featured_image']); ?>" alt="<?php echo attr($formattedTitle); ?>"
                         class="img-fluid rounded-3 shadow-sm" style="width: 100%;">
                </div>
                <?php else: ?>
                <div class="bg-gradient text-white d-flex align-items-center justify-content-center rounded-3 mb-4"
                     style="height: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="bi bi-file-pdf display-3"></i>
                </div>
                <?php endif; ?>

                <!-- Document Info -->
                <div class="alert alert-light border rounded-3 p-4 mb-4" style="background: #f8fafc;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block"><?php echo $isFr ? 'Type de Document' : 'Document Type'; ?></small>
                            <strong><?php echo e($publication['type_name']); ?></strong>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block"><?php echo $isFr ? 'Date de Publication' : 'Published'; ?></small>
                            <strong><?php echo date($isFr ? 'd F Y' : 'F j, Y', strtotime($publication['publication_date'])); ?></strong>
                        </div>
                        <?php if (!empty($publication['reference_number'])): ?>
                        <div class="col-md-6">
                            <small class="text-muted d-block"><?php echo $isFr ? 'Référence' : 'Reference'; ?></small>
                            <strong><?php echo e($publication['reference_number']); ?></strong>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($publication['document_size'])): ?>
                        <div class="col-md-6">
                            <small class="text-muted d-block"><?php echo $isFr ? 'Taille du Fichier' : 'File Size'; ?></small>
                            <strong><?php echo round($publication['document_size'] / 1048576, 2); ?> MB</strong>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Description -->
                <?php if (!empty($publication['description'])): ?>
                <div class="mb-5">
                    <h3 class="fw-bold mb-3"><?php echo $isFr ? 'À Propos de ce Document' : 'About This Document'; ?></h3>
                    <div class="text-muted" style="line-height: 1.8;">
                        <?php echo nl2br(e($publication['description'])); ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Metadata -->
                <div class="row g-4 py-4 border-top border-bottom mb-5">
                    <?php if (!empty($publication['author'])): ?>
                    <div class="col-md-6">
                        <small class="text-muted"><?php echo $isFr ? 'Auteur / Organisation' : 'Author / Organization'; ?></small>
                        <p class="mb-0"><strong><?php echo e($publication['author']); ?></strong></p>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($publication['program'])): ?>
                    <div class="col-md-6">
                        <small class="text-muted"><?php echo $isFr ? 'Programme' : 'Program'; ?></small>
                        <p class="mb-0"><strong><?php echo e($publication['program']); ?></strong></p>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($publication['version'])): ?>
                    <div class="col-md-6">
                        <small class="text-muted"><?php echo $isFr ? 'Version' : 'Version'; ?></small>
                        <p class="mb-0"><strong><?php echo e($publication['version']); ?></strong></p>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($publication['download_count'])): ?>
                    <div class="col-md-6">
                        <small class="text-muted"><?php echo $isFr ? 'Téléchargements' : 'Downloads'; ?></small>
                        <p class="mb-0"><strong><?php echo number_format($publication['download_count']); ?></strong></p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Tags -->
                <?php if (!empty($tags)): ?>
                <div class="mb-5">
                    <h6 class="fw-bold mb-3"><?php echo $isFr ? 'Mots-clés' : 'Tags'; ?></h6>
                    <div>
                        <?php foreach ($tags as $tag): ?>
                        <a href="<?php echo url('publications?tag=' . urlencode($tag['slug'])); ?>" class="badge bg-light text-dark border me-2 mb-2">
                            <i class="bi bi-tag me-1"></i><?php echo e($tag['name']); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Social Sharing -->
                <div class="pt-4 border-top">
                    <h6 class="fw-bold mb-3"><?php echo $isFr ? 'Partager ce Document' : 'Share This Document'; ?></h6>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(url('publications/' . $publication['slug'])); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($publication['title']); ?>&url=<?php echo urlencode(url('publications/' . $publication['slug'])); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="https://wa.me/?text=<?php echo urlencode($publication['title'] . ' ' . url('publications/' . $publication['slug'])); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Download Section -->
                <div class="card shadow-sm border-0 rounded-3 mb-4" style="background: linear-gradient(135deg, #0d47a1 0%, #1565c0 100%); color: white;">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-file-pdf display-4 mb-3 d-block"></i>
                        <h6 class="card-title fw-bold mb-3"><?php echo $isFr ? 'Accéder au Document' : 'Access Document'; ?></h6>
                        <?php if (!empty($publication['document_file'])): ?>
                        <a href="<?php echo url('download-publication/' . $publication['id']); ?>" class="btn btn-light btn-sm w-100 fw-bold mb-2">
                            <i class="bi bi-download me-1"></i> <?php echo $isFr ? 'Télécharger le PDF' : 'Download PDF'; ?>
                        </a>
                        <p class="small mb-0 opacity-75">
                            <?php echo round($publication['document_size'] / 1048576, 2); ?> MB
                        </p>
                        <?php else: ?>
                        <p class="small"><?php echo $isFr ? 'Document bientôt disponible' : 'Document coming soon'; ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Related By Program -->
                <?php if (!empty($publication['program'])):
                    $related = PublicationRepository::getByProgram($publication['program'], 3);
                    if (!empty($related)):
                ?>
                <div class="card shadow-sm border-0 rounded-3 mb-4">
                    <div class="card-body p-4">
                        <h6 class="card-title fw-bold mb-3">
                            <i class="bi bi-link-45deg me-2"></i><?php echo $isFr ? 'Plus dans ' : 'More '; ?><?php echo e($publication['program']); ?>
                        </h6>
                        <div class="list-group list-group-flush">
                            <?php foreach ($related as $rel): ?>
                            <a href="<?php echo url('publications/' . $rel['slug']); ?>" class="list-group-item list-group-item-action py-2">
                                <small class="d-block mb-1 text-muted"><?php echo e($rel['type_name']); ?></small>
                                <?php echo e(mb_strimwidth($rel['title'], 0, 45, '...')); ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; endif; ?>

                <!-- Back Link -->
                <a href="<?php echo url('publications'); ?>" class="btn btn-outline-primary w-100">
                    <i class="bi bi-arrow-left me-1"></i> <?php echo $isFr ? 'Toutes les Publications' : 'All Publications'; ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
