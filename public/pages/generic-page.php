<?php
/**
 * Generic CMS Page — renders a custom page (template = 'default') built
 * entirely from Admin → Pages sections. Routed here by public/index.php
 * when no fixed route matches the requested slug but a matching page exists.
 *
 * @var array $genericPage The `pages` row (set by the router before requiring this file).
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');
require_once INCLUDES_DIR . '/section-renderer.php';

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');

$pageTitle = $genericPage['title'];
$pageDescription = null;

['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription, 'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots]
    = resolvePageSeo($genericPage['slug'], $genericPage['title'], null);

$sections = PageSectionRepository::getForPage($genericPage['id']);

require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';
?>

<?php if (empty($sections)): ?>
<div class="container py-5 text-center">
    <i class="bi bi-file-earmark-richtext display-4 text-muted d-block mb-3"></i>
    <h1 class="h3 fw-bold"><?php echo e($genericPage['title']); ?></h1>
    <p class="text-muted"><?php echo $isFr ? 'Cette page n\'a pas encore de contenu.' : 'This page has no content yet.'; ?></p>
</div>
<?php else: ?>
    <?php foreach ($sections as $section): ?>
        <?php renderSection($section, $isFr); ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once INCLUDES_DIR . '/footer.php'; ?>
