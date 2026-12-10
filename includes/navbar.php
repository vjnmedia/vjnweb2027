<?php
/**
 * Navigation Bar Template — Vision Jeunesse Nouvelle
 * ============================================================================
 * Premium NGO Navigation Component:
 * - Top Utility Bar with Contact, Trust Badges, Language & Staff Portal
 * - Main Brand Header with Logo, Core Navigation, Dropdowns & High-Impact Donate CTA
 * - Guaranteed Fallback: Never disappears even if database menu_items is unseeded
 * ============================================================================
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

$lang = $_SESSION['language'] ?? 'en';
$isFr = ($lang === 'fr');
$isLoggedIn = isLoggedIn();
$user = $isLoggedIn ? currentUser() : null;

// Load dynamic navigation from MenuRepository
$mainMenu = [];
try {
    if (class_exists('MenuRepository')) {
        $mainMenu = MenuRepository::getTree();
    }
} catch (Throwable $e) {
    error_log("Navbar menu lookup failed: " . $e->getMessage());
}

// Guaranteed Fallback if database menu_items table has no active rows
if (empty($mainMenu)) {
    $mainMenu = [
        [
            'id' => 1,
            'title' => 'Home',
            'title_fr' => 'Accueil',
            'url' => '',
            'target' => '_self',
            'children' => []
        ],
        [
            'id' => 2,
            'title' => 'About Us',
            'title_fr' => 'À Propos',
            'url' => 'about',
            'target' => '_self',
            'children' => [
                ['id' => 21, 'title' => 'About Vision Jeunesse Nouvelle', 'title_fr' => 'À Propos de Vision Jeunesse Nouvelle', 'url' => 'about', 'target' => '_self', 'icon' => 'bi-info-circle'],
                ['id' => 22, 'title' => 'Our Team & Leadership', 'title_fr' => 'Notre Équipe & Direction', 'url' => 'staff', 'target' => '_self', 'icon' => 'bi-people'],
                ['id' => 23, 'title' => 'Our Partners & Donors', 'title_fr' => 'Nos Partenaires & Bailleurs', 'url' => 'partners', 'target' => '_self', 'icon' => 'bi-buildings-fill'],
                ['id' => 24, 'title' => 'Volunteer With Us', 'title_fr' => 'Devenir Bénévole', 'url' => 'volunteer', 'target' => '_self', 'icon' => 'bi-heart-fill'],
            ]
        ],
        [
            'id' => 3,
            'title' => 'Programs',
            'title_fr' => 'Programmes',
            'url' => 'programs',
            'target' => '_self',
            'children' => [
                ['id' => 31, 'title' => 'All Programs Overview', 'title_fr' => 'Tous les Programmes', 'url' => 'programs', 'target' => '_self', 'icon' => 'bi-grid-fill'],
                ['id' => 32, 'title' => 'Vocational & Technical Training (VTC)', 'title_fr' => 'Formation Professionnelle (CFP)', 'url' => 'programs/vocational-training', 'target' => '_self', 'icon' => 'bi-tools'],
                ['id' => 33, 'title' => 'Sport for Peace & Cohesion', 'title_fr' => 'Sport pour la Paix & Cohésion', 'url' => 'programs/sport-for-peace', 'target' => '_self', 'icon' => 'bi-trophy-fill'],
                ['id' => 34, 'title' => 'Culture, Arts & Music Studio', 'title_fr' => 'Culture, Arts & Studio Lamennais', 'url' => 'programs/culture-and-arts', 'target' => '_self', 'icon' => 'bi-palette-fill'],
                ['id' => 35, 'title' => 'Peacebuilding & Reconciliation', 'title_fr' => 'Consolidation de la Paix', 'url' => 'programs/peacebuilding', 'target' => '_self', 'icon' => 'bi-peace-fill'],
                ['id' => 36, 'title' => 'Economic Empowerment & Cooperatives', 'title_fr' => 'Autonomisation Économique', 'url' => 'programs/economic-empowerment', 'target' => '_self', 'icon' => 'bi-cash-coin'],
            ]
        ],
        [
            'id' => 4,
            'title' => 'Events',
            'title_fr' => 'Événements',
            'url' => 'events',
            'target' => '_self',
            'children' => []
        ],
        [
            'id' => 5,
            'title' => 'News & Stories',
            'title_fr' => 'Actualités',
            'url' => 'news',
            'target' => '_self',
            'children' => []
        ],
        [
            'id' => 6,
            'title' => 'Publications',
            'title_fr' => 'Publications',
            'url' => 'publications',
            'target' => '_self',
            'children' => []
        ],
        [
            'id' => 7,
            'title' => 'Gallery',
            'title_fr' => 'Galerie',
            'url' => 'gallery',
            'target' => '_self',
            'children' => []
        ],
        [
            'id' => 8,
            'title' => 'Contact',
            'title_fr' => 'Contact',
            'url' => 'contact',
            'target' => '_self',
            'children' => []
        ],
    ];
}

/** Check if current path matches item or child */
function navItemIsActive(array $item) {
    $urls = array_filter(array_merge([$item['url'] ?? ''], array_column($item['children'] ?? [], 'url')));
    if (empty($urls)) {
        return currentPath() === '/' || trim(currentPath(), '/') === '';
    }
    $pattern = '/' . implode('|', array_map(fn($u) => preg_quote($u, '/'), $urls)) . '/';
    return isPath($pattern);
}
?>

<!-- ========================================================================= -->
<!-- TOP UTILITY BAR (Premium NGO Trust & Quick Contacts) -->
<!-- ========================================================================= -->
<div class="vjn-topbar bg-dark text-white-50 py-1 d-none d-md-block" style="background-color: #061938 !important; font-size: 0.82rem; border-bottom: 1px solid rgba(255,255,255,0.08);">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Left: Accreditation & Location -->
        <div class="d-flex align-items-center gap-3">
            <span>
                <i class="bi bi-geo-alt-fill text-warning me-1"></i>
                <?php echo $isFr ? 'Gisenyi, Rubavu, Province de l\'Ouest, Rwanda' : 'Gisenyi, Rubavu, Western Province, Rwanda'; ?>
            </span>
            <span class="opacity-25">|</span>
            <span>
                <i class="bi bi-shield-check text-success me-1"></i>
                <?php echo $isFr ? 'ONG Enregistrée au Rwanda • Fondée en 2002' : 'Registered Non-Profit NGO • Serving Youth Since 2002'; ?>
            </span>
        </div>

        <!-- Right: Contact, Language & Portal -->
        <div class="d-flex align-items-center gap-3">
            <a href="tel:<?php echo attr(preg_replace('/[^0-9+]/', '', receptionPhone())); ?>" class="text-white-50 text-decoration-none hover-white">
                <i class="bi bi-telephone-fill text-warning me-1"></i> <?php echo e(receptionPhone()); ?>
            </a>
            <span class="opacity-25">|</span>
            <a href="mailto:info@visionjeunessenouvelle.org.rw" class="text-white-50 text-decoration-none hover-white">
                <i class="bi bi-envelope-fill text-warning me-1"></i> info@visionjeunessenouvelle.org.rw
            </a>
            <span class="opacity-25">|</span>

            <!-- Language Switcher -->
            <div class="dropdown d-inline-block">
                <a class="dropdown-toggle text-white text-decoration-none fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-translate text-warning me-1"></i><?php echo $lang === 'fr' ? 'FR' : 'EN'; ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 py-1" style="font-size: 0.85rem;">
                    <li><a class="dropdown-item py-1 px-3 <?php echo $lang === 'en' ? 'active' : ''; ?>" href="?lang=en">🇬🇧 English</a></li>
                    <li><a class="dropdown-item py-1 px-3 <?php echo $lang === 'fr' ? 'active' : ''; ?>" href="?lang=fr">🇫🇷 Français</a></li>
                </ul>
            </div>

            <?php if ($isLoggedIn && canEdit()): ?>
                <span class="opacity-25">|</span>
                <a href="<?php echo url('admin'); ?>" class="badge bg-warning text-dark text-decoration-none px-2 py-1">
                    <i class="bi bi-speedometer2 me-1"></i> Admin CMS
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MAIN NAVIGATION BAR (Sticky, Modern, Elevated) -->
<!-- ========================================================================= -->
<nav class="vjn-navbar navbar navbar-expand-xl navbar-dark sticky-top shadow-sm py-2 py-lg-3" style="background: linear-gradient(135deg, #0a2e6b 0%, #0d47a1 100%); z-index: 1020;">
    <div class="container">
        <!-- Organization Brand -->
        <a class="navbar-brand fw-bold d-flex align-items-center py-0" href="<?php echo url(''); ?>">
            <img src="<?php echo media_url(getSetting('primary_logo', 'assets/images/VJN_LOGO.jpg')); ?>"
                 alt="<?php echo attr(getSetting('organization_name', SITE_NAME)); ?>"
                 height="50"
                 class="rounded-3 me-2 border border-white border-opacity-25 shadow-sm"
                 style="background: white; padding: 2px;">
            <div class="d-flex flex-column">
                <span class="fs-5 fw-bold text-white lh-sm d-none d-sm-inline tracking-tight">Vision Jeunesse Nouvelle</span>
                <span class="fs-5 fw-bold text-white lh-sm d-inline d-sm-none">VJN Rwanda</span>
                <span class="text-warning text-uppercase fw-semibold" style="font-size: 0.68rem; letter-spacing: 0.8px;">
                    <?php echo $isFr ? 'Autonomiser les Jeunes' : 'Empowering Youth in Rwanda'; ?>
                </span>
            </div>
        </a>

        <!-- Mobile Donate CTA (Visible right next to hamburger for instant conversion) -->
        <div class="d-flex align-items-center gap-2 d-xl-none ms-auto me-2">
            <a href="<?php echo url('donate'); ?>" class="btn btn-warning btn-sm rounded-pill px-3 py-1 fw-bold text-dark shadow-sm d-flex align-items-center gap-1" style="min-height: 36px; background-color: #f59e0b; border: none;">
                <i class="bi bi-heart-fill text-danger"></i>
                <span><?php echo $isFr ? 'Donner' : 'Donate'; ?></span>
            </a>
        </div>

        <!-- Mobile Hamburger Toggle -->
        <button class="navbar-toggler border-0 shadow-none px-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Menu Items -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto align-items-xl-center gap-xl-1 my-2 my-xl-0">
                <?php foreach ($mainMenu as $item):
                    $itemLabel = $isFr ? ($item['title_fr'] ?: $item['title']) : $item['title'];
                    $itemActive = navItemIsActive($item);
                ?>
                <?php if (!empty($item['children'])): ?>
                <!-- Dropdown Item -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle px-3 py-2 text-white text-opacity-90 fw-medium <?php echo $itemActive ? 'active fw-bold text-white text-opacity-100' : ''; ?>"
                       href="<?php echo url($item['url']); ?>"
                       id="navDropdown<?php echo (int)$item['id']; ?>"
                       role="button"
                       data-bs-toggle="dropdown"
                       aria-expanded="false"
                       style="border-radius: 8px; transition: all 0.2s ease;">
                        <?php echo e($itemLabel); ?>
                    </a>
                    <ul class="dropdown-menu border-0 shadow-lg rounded-4 p-2 mt-2" aria-labelledby="navDropdown<?php echo (int)$item['id']; ?>" style="min-width: 260px;">
                        <?php foreach ($item['children'] as $child):
                            $childLabel = $isFr ? ($child['title_fr'] ?: $child['title']) : $child['title'];
                        ?>
                        <li>
                            <a class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center text-dark"
                               href="<?php echo url($child['url']); ?>"
                               <?php echo !empty($child['target']) && $child['target'] === '_blank' ? ' target="_blank" rel="noopener"' : ''; ?>
                               style="font-size: 0.92rem; font-weight: 500;">
                                <?php if (!empty($child['icon'])): ?>
                                    <i class="bi <?php echo attr($child['icon']); ?> me-2 text-primary fs-5"></i>
                                <?php else: ?>
                                    <i class="bi bi-chevron-right me-2 text-muted small"></i>
                                <?php endif; ?>
                                <span><?php echo e($childLabel); ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <?php else: ?>
                <!-- Single Item -->
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 text-white text-opacity-90 fw-medium <?php echo $itemActive ? 'active fw-bold text-white text-opacity-100' : ''; ?>"
                       href="<?php echo url($item['url']); ?>"
                       <?php echo !empty($item['target']) && $item['target'] === '_blank' ? ' target="_blank" rel="noopener"' : ''; ?>
                       style="border-radius: 8px; transition: all 0.2s ease;">
                        <?php echo e($itemLabel); ?>
                    </a>
                </li>
                <?php endif; ?>
                <?php endforeach; ?>
            </ul>

            <!-- Right Actions: High-Impact Donate CTA -->
            <div class="d-flex align-items-center gap-2 mt-3 mt-xl-0">
                <a href="<?php echo url('donate'); ?>" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark shadow-sm d-inline-flex align-items-center gap-2 hover-lift" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none; font-size: 0.95rem;">
                    <i class="bi bi-heart-fill text-danger fs-6"></i>
                    <span><?php echo $isFr ? 'Faire un Don' : 'Donate Now'; ?></span>
                </a>

                <?php if ($isLoggedIn): ?>
                <!-- User Profile Dropdown -->
                <div class="dropdown ms-2">
                    <button class="btn btn-outline-light btn-sm rounded-pill dropdown-toggle px-3 py-2 d-flex align-items-center gap-1" type="button" id="userMenuBtn" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i>
                        <span class="d-xl-none"><?php echo e($user['name'] ?? 'Staff'); ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 p-2" aria-labelledby="userMenuBtn">
                        <li><a class="dropdown-item py-2 rounded-2" href="<?php echo url('admin'); ?>"><i class="bi bi-speedometer2 me-2 text-primary"></i> Admin CMS</a></li>
                        <li><a class="dropdown-item py-2 rounded-2" href="<?php echo url('admin/media'); ?>"><i class="bi bi-images me-2 text-info"></i> Media Library</a></li>
                        <li><a class="dropdown-item py-2 rounded-2" href="<?php echo url('admin/settings'); ?>"><i class="bi bi-gear-fill me-2 text-secondary"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2 rounded-2 text-danger" href="<?php echo url('logout'); ?>"><i class="bi bi-box-arrow-right me-2"></i> <?php echo $isFr ? 'Déconnexion' : 'Logout'; ?></a></li>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Inline Navbar Styling Helpers -->
<style>
.vjn-topbar a:hover { color: #ffffff !important; }
.navbar-nav .nav-link:hover {
    color: #ffffff !important;
    background-color: rgba(255, 255, 255, 0.12);
}
.navbar-nav .nav-link.active {
    color: #ffffff !important;
    background-color: rgba(255, 255, 255, 0.18);
}
.hover-lift {
    transition: transform 0.2s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.2s ease;
}
.hover-lift:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px -4px rgba(245, 158, 11, 0.4) !important;
}
.dropdown-menu .dropdown-item:hover {
    background-color: #f1f5f9;
    color: #0d47a1;
}
</style>

<?php
// Set language from GET parameter if present
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'fr'])) {
    $_SESSION['language'] = $_GET['lang'];
}

// Flash messages
$flashBsClass = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
foreach ($flashBsClass as $flashKey => $bsClass):
    if (empty($_SESSION['flash_' . $flashKey])) continue;
    $flashText = $_SESSION['flash_' . $flashKey];
    unset($_SESSION['flash_' . $flashKey]);
?>
<div class="container mt-3">
    <div class="alert alert-<?php echo $bsClass; ?> alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert" data-dismiss-auto="true">
        <?php echo e($flashText); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php endforeach; ?>
