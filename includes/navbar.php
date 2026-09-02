<?php
/**
 * Navigation Bar Template
 * Reusable navbar component for all pages.
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

$lang = $_SESSION['language'] ?? 'en';
$isLoggedIn = isLoggedIn();
$user = $isLoggedIn ? currentUser() : null;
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

        <!-- Toggle Button -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link <?php echo currentPath() === '/' || empty(trim(currentPath(), '/')) ? 'active' : ''; ?>" href="<?php echo url(''); ?>">
                        <?php echo $lang === 'fr' ? 'Accueil' : 'Home'; ?>
                    </a>
                </li>

                <!-- About Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo isPath('/about|staff|partners|volunteer/') ? 'active' : ''; ?>" href="#" id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?php echo $lang === 'fr' ? 'À Propos' : 'About Us'; ?>
                    </a>
                    <ul class="dropdown-menu border-0 shadow rounded-3" aria-labelledby="aboutDropdown">
                        <li>
                            <a class="dropdown-item py-2" href="<?php echo url('about'); ?>">
                                <i class="bi bi-info-circle me-2 text-primary"></i><?php echo $lang === 'fr' ? 'À Propos de Vision Jeunesse Nouvelle' : 'About Vision Jeunesse Nouvelle'; ?>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="<?php echo url('staff'); ?>">
                                <i class="bi bi-people me-2 text-success"></i><?php echo $lang === 'fr' ? 'Notre Équipe & Personnel' : 'Our Team & Staff'; ?>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="<?php echo url('partners'); ?>">
                                <i class="bi bi-buildings-fill me-2 text-warning"></i><?php echo $lang === 'fr' ? 'Nos Partenaires' : 'Our Partners & Donors'; ?>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item py-2" href="<?php echo url('volunteer'); ?>">
                                <i class="bi bi-heart me-2 text-danger"></i><?php echo $lang === 'fr' ? 'Devenir Bénévole' : 'Volunteer With Us'; ?>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Programs -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isPath('/programs/') ? 'active' : ''; ?>" href="<?php echo url('programs'); ?>">
                        <?php echo $lang === 'fr' ? 'Programmes' : 'Programs'; ?>
                    </a>
                </li>

                <!-- Events -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isPath('/events/') ? 'active' : ''; ?>" href="<?php echo url('events'); ?>">
                        <?php echo $lang === 'fr' ? 'Événements' : 'Events'; ?>
                    </a>
                </li>

                <!-- News -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isPath('/news/') ? 'active' : ''; ?>" href="<?php echo url('news'); ?>">
                        <?php echo $lang === 'fr' ? 'Actualités' : 'News'; ?>
                    </a>
                </li>

                <!-- Publications -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isPath('/publications/') ? 'active' : ''; ?>" href="<?php echo url('publications'); ?>">
                        <?php echo $lang === 'fr' ? 'Publications' : 'Publications'; ?>
                    </a>
                </li>

                <!-- Gallery -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isPath('/gallery/') ? 'active' : ''; ?>" href="<?php echo url('gallery'); ?>">
                        <?php echo $lang === 'fr' ? 'Galerie' : 'Gallery'; ?>
                    </a>
                </li>

                <!-- Contact -->
                <li class="nav-item">
                    <a class="nav-link <?php echo isPath('/contact/') ? 'active' : ''; ?>" href="<?php echo url('contact'); ?>">
                        <?php echo $lang === 'fr' ? 'Contact' : 'Contact'; ?>
                    </a>
                </li>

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

                <!-- Auth Section -->
                <li class="nav-item ms-lg-2">
                    <?php if ($isLoggedIn) { ?>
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
                    <?php } else { ?>
                        <a class="nav-link text-white-50" href="<?php echo url('login'); ?>" title="<?php echo $lang === 'fr' ? 'Connexion' : 'Login'; ?>">
                            <i class="bi bi-lock-fill"></i>
                        </a>
                    <?php } ?>
                </li>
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

