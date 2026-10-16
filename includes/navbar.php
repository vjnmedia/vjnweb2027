<?php
/**
 * Navigation Bar Template
 * Reusable navbar component for all pages.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');
$isLoggedIn = isLoggedIn();
$user = $isLoggedIn ? currentUser() : null;

// Main content navigation — Admin → Settings → Navigation. The Donate
// button, Admin link, language switcher, and login/user menu below stay
// hardcoded: they're functional chrome, not editorial navigation content.
$mainMenu = class_exists('MenuRepository') ? MenuRepository::getTree() : [];

/** Is the current path this item's own page, or (for a parent) one of its children's? */
function navItemIsActive(array $item) {
    $urls = array_filter(array_merge([$item['url']], array_column($item['children'] ?? [], 'url')));
    if (empty($urls)) {
        // The one item with an empty url is Home.
        return currentPath() === '/' || trim(currentPath(), '/') === '';
    }
    $pattern = '/' . implode('|', array_map(fn($u) => preg_quote($u, '/'), $urls)) . '/';
    return isPath($pattern);
}
?>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm py-2">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo url(''); ?>">
            <img src="<?php echo media_url(getSetting('primary_logo', 'assets/images/VJN_LOGO.jpg')); ?>" alt="<?php echo attr(getSetting('organization_name', SITE_NAME)); ?>" height="46" class="rounded-2 me-2 border border-light border-opacity-25 shadow-sm">
            <span class="fs-5 d-none d-sm-inline"><?php echo e(getSetting('organization_name', SITE_NAME)); ?></span>
            <span class="fs-5 d-inline d-sm-none"><?php echo e(getSetting('organization_short_name', 'VJN')); ?></span>
        </a>

        <!-- Mobile Donate CTA (Reachable immediately on small screens) -->
        <div class="d-flex align-items-center gap-2 d-lg-none ms-auto me-2">
            <a href="<?php echo url('donate'); ?>" class="btn btn-warning btn-sm rounded-pill px-3 py-1 fw-bold text-dark shadow-sm d-flex align-items-center gap-1" style="min-height: 38px;">
                <i class="bi bi-heart-fill text-danger"></i>
                <span><?php echo $isFr ? 'Faire un Don' : 'Donate'; ?></span>
            </a>
        </div>

        <!-- Toggle Button -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <?php foreach ($mainMenu as $item):
                    $itemLabel = $isFr ? ($item['title_fr'] ?: $item['title']) : $item['title'];
                    $itemActive = navItemIsActive($item);
                ?>
                <?php if (!empty($item['children'])): ?>
                <!-- <?php echo e($item['title']); ?> Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo $itemActive ? 'active' : ''; ?>" href="#" id="navDropdown<?php echo (int)$item['id']; ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo e($itemLabel); ?>
                    </a>
                    <ul class="dropdown-menu border-0 shadow rounded-3" aria-labelledby="navDropdown<?php echo (int)$item['id']; ?>">
                        <?php foreach ($item['children'] as $child):
                            $childLabel = $isFr ? ($child['title_fr'] ?: $child['title']) : $child['title'];
                        ?>
                        <li>
                            <a class="dropdown-item py-2" href="<?php echo url($child['url']); ?>"<?php echo $child['target'] === '_blank' ? ' target="_blank" rel="noopener"' : ''; ?>>
                                <?php if (!empty($child['icon'])): ?><i class="bi <?php echo attr($child['icon']); ?> me-2 text-primary"></i><?php endif; ?><?php echo e($childLabel); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <?php else: ?>
                <!-- <?php echo e($item['title']); ?> -->
                <li class="nav-item">
                    <a class="nav-link <?php echo $itemActive ? 'active' : ''; ?>" href="<?php echo url($item['url']); ?>"<?php echo $item['target'] === '_blank' ? ' target="_blank" rel="noopener"' : ''; ?>>
                        <?php echo e($itemLabel); ?>
                    </a>
                </li>
                <?php endif; ?>
                <?php endforeach; ?>

                <!-- Donate Button -->
                <li class="nav-item ms-lg-2 my-2 my-lg-0">
                    <a class="btn btn-warning rounded-pill px-3 py-1 fw-bold text-dark shadow-sm d-inline-flex align-items-center" href="<?php echo url('donate'); ?>">
                        <i class="bi bi-heart-fill text-danger me-1"></i>
                        <?php echo $lang === 'fr' ? 'Faire un Don' : 'Donate'; ?>
                    </a>
                </li>

                <!-- Admin Link -->
                <?php if ($isLoggedIn && canEdit()) { ?>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link text-warning fw-semibold" href="<?php echo url('admin'); ?>">
                            <i class="bi bi-speedometer2"></i> Admin
                        </a>
                    </li>
                <?php } ?>

                <!-- Language Switcher -->
                <li class="nav-item dropdown ms-lg-2">
                    <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-globe me-1"></i>
                        <?php echo $lang === 'fr' ? 'FR' : 'EN'; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-3" aria-labelledby="languageDropdown">
                        <li>
                            <a class="dropdown-item <?php echo $lang === 'en' ? 'active' : ''; ?>" href="?lang=en">
                                🇬🇧 English
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?php echo $lang === 'fr' ? 'active' : ''; ?>" href="?lang=fr">
                                🇫🇷 Français
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Auth Section (Visible for authenticated staff only) -->
                <?php if ($isLoggedIn) { ?>
                <li class="nav-item ms-lg-2">
                    <div class="dropdown">
                        <button class="nav-link btn btn-link dropdown-toggle text-white text-decoration-none" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>
                            <?php echo e($user['name'] ?? $user['email']); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-3" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="<?php echo url('admin'); ?>">
                                    <i class="bi bi-speedometer2 me-2 text-primary"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo url('admin/media'); ?>">
                                    <i class="bi bi-images me-2 text-info"></i> Media Library
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo url('admin/settings'); ?>">
                                    <i class="bi bi-gear-fill me-2 text-secondary"></i> Settings
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?php echo url('logout'); ?>">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    <?php echo $lang === 'fr' ? 'Déconnexion' : 'Logout'; ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>

<?php
// Set language from GET parameter if present
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'fr'])) {
    $_SESSION['language'] = $_GET['lang'];
}

// One-time flash messages, set by a redirect (e.g. after a form submission)
// and cleared the moment they're read, so a page refresh never repeats them.
$flashBsClass = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
foreach ($flashBsClass as $flashKey => $bsClass):
    if (empty($_SESSION['flash_' . $flashKey])) continue;
    $flashText = $_SESSION['flash_' . $flashKey];
    unset($_SESSION['flash_' . $flashKey]);
?>
<div class="container mt-3">
    <div class="alert alert-<?php echo $bsClass; ?> alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert" data-dismiss-auto="true">
        <?php echo e($flashText); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php endforeach; ?>

