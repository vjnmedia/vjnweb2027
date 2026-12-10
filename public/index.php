<?php
/**
 * Main Application Entry Point
 *
 * All requests are routed here by .htaccess
 * This file handles routing and dispatching to appropriate page handlers
 */

// Define app root for all includes
define('APP_ROOT', dirname(__DIR__));
define('CONFIG_DIR', APP_ROOT . '/config');
define('INCLUDES_DIR', APP_ROOT . '/includes');
define('PUBLIC_DIR', __DIR__);
define('UPLOADS_DIR', APP_ROOT . '/uploads');

// Load configuration
require_once CONFIG_DIR . '/config.php';

// Get the request path from .htaccess rewrite
$path = isset($_GET['path']) ? trim($_GET['path'], '/') : '';

// Handle language switching
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'fr'])) {
    $_SESSION['language'] = $_GET['lang'];
}

// Set default language if not set
if (!isset($_SESSION['language'])) {
    $_SESSION['language'] = 'en';
}

// Parse the path into segments
$segments = array_filter(explode('/', $path));

// Get the action (first segment)
$action = array_shift($segments) ?: 'home';

// Get optional parameters (remaining segments)
$id = array_shift($segments);
$subaction = array_shift($segments);

// Helper function to require a page file
function load_page($filename) {
    // The required file executes in this function's scope, so the router
    // variables must be imported here or pages see them as undefined.
    global $path, $action, $id, $subaction, $slug, $adminSection, $endpoint, $genericPage;

    $file = PUBLIC_DIR . '/' . $filename . '.php';
    if (!file_exists($file)) {
        return false;
    }
    require $file;
    return true;
}

// Maintenance Mode Check (Bypassed for login, logout, admin, or authenticated staff)
$isMaintenance = (bool)getSetting('maintenance_mode', false);
$maintenanceBypass = ['login', 'logout', 'admin', 'profile', 'api', 'forgot-password', 'reset-password', 'password-reset'];

if ($isMaintenance && !in_array($action, $maintenanceBypass, true)) {
    if (!function_exists('canEdit') || !canEdit()) {
        load_page('pages/maintenance');
        exit;
    }
}

// Route the request
switch ($action) {
    // Public Pages
    case 'home':
    case '':
        load_page('pages/home');
        break;

    case 'about':
        load_page('pages/about');
        break;

    case 'programs':
        if ($id) {
            $slug = $id;
            if ($subaction === 'brochure' || $subaction === 'download') {
                load_page('pages/program-brochure-download');
            } else {
                load_page('pages/program-detail');
            }
        } else {
            load_page('pages/programs');
        }
        break;

    case 'events':
        if ($id) {
            $slug = $id;
            // Event detail page
            load_page('pages/event-detail');
        } else {
            // Events list
            load_page('pages/events');
        }
        break;

    case 'news':
    case 'blog':
        if ($id) {
            $legacyNewsSlugs = [
                '2430-august-2026-mahama-refugee-camp-kirehe-district-from-august-24-to-30-mahama-refugee-camp-came-alive-with-energy-teamwork-and-celebration-as-the-4th-edition-of-the-inter-camp-tournament-brought-together-725-young-athletes-from-46-teams-representing-8-' => 'inter-camp-tournament-2026-mahama-refugee-camp',
            ];
            if (isset($legacyNewsSlugs[$id])) {
                header('Location: ' . url('news/' . $legacyNewsSlugs[$id]), true, 301);
                exit;
            }
            $slug = $id;
            // Article detail page
            load_page('pages/article-detail');
        } else {
            // Articles list
            load_page('pages/news');
        }
        break;

    case 'stories':
        if ($id) {
            $slug = $id;
            // Story detail page
            load_page('pages/story-detail');
        } else {
            // Stories list
            load_page('pages/stories');
        }
        break;

    case 'staff':
        if ($id) {
            $legacyStaffSlugs = [
                'vnant-imanantirenganya' => 'venant-imanantirenganya',
                'jean-damascne-rurihose' => 'jean-damascene-rurihose',
                'mose-ndakengerwa'       => 'moise-ndakengerwa',
                'thogne-dusengimana'     => 'theogene-dusengimana',
                'thophile-dusengimana'   => 'theophile-dusengimana',
            ];
            if (isset($legacyStaffSlugs[$id])) {
                header('Location: ' . url('staff/' . $legacyStaffSlugs[$id]), true, 301);
                exit;
            }
            $slug = $id;
            load_page('pages/staff-detail');
        } else {
            load_page('pages/staff');
        }
        break;

    case 'partners':
        load_page('pages/partners');
        break;

    case 'publications':
        if ($id) {
            // /publications/{slug} → detail page
            // Pass slug as variable available to the page
            $slug = $id;
            // Handle /publications/{slug}/download
            if ($subaction === 'download') {
                load_page('pages/publication-download');
            } else {
                load_page('pages/publication-detail');
            }
        } else {
            load_page('pages/publications');
        }
        break;

    case 'resources':
        load_page('pages/resources');
        break;

    case 'gallery':
    case 'media-gallery':
        if ($id) {
            $slug = $id;
            load_page('pages/gallery-detail');
        } else {
            load_page('pages/gallery');
        }
        break;

    case 'search':
        load_page('pages/search');
        break;

    case 'contact':
        load_page('pages/contact');
        break;

    case 'volunteer':
        load_page('pages/volunteer');
        break;

    case 'careers':
    case 'jobs':
        if ($id) {
            // Job detail page
            load_page('pages/job-detail');
        } else {
            // Jobs list
            load_page('pages/careers');
        }
        break;

    case 'apply':
        // Career application (POST only)
        load_page('pages/apply-job');
        break;

    case 'donate':
        load_page('pages/donate');
        break;

    case 'privacy':
        load_page('pages/privacy');
        break;

    case 'terms':
        load_page('pages/terms');
        break;

    case 'sitemap':
        load_page('pages/sitemap');
        break;

    case 'download-publication':
        // Secure download handler: /download-publication/{id}
        load_page('pages/publication-download-by-id');
        break;

    // Authentication
    case 'login':
        requireLogout(); // Redirect if already logged in
        load_page('auth/login');
        break;

    case 'logout':
        requireLogin();
        logout();
        redirect('/');
        break;

    case 'forgot-password':
    case 'reset-password':
        load_page('auth/reset-password');
        break;

    case 'password-reset':
        // Reset password with token
        if ($id) {
            load_page('auth/password-reset-form');
        } else {
            redirect('/forgot-password');
        }
        break;

    // User Profile (logged in only)
    case 'profile':
        requireLogin();
        load_page('user/profile');
        break;

    case 'settings':
        requireLogin();
        load_page('user/settings');
        break;

    // Admin Panel (editor+ role)
    case 'admin':
        requireEditor();
        if ($id) {
            // Admin section (e.g., /admin/users, /admin/blog, /admin/news)
            $adminSection = $id;
            if ($adminSection === 'news') {
                $adminSection = 'blog';
            }
            if ($subaction) {
                // Sub-action (e.g., /admin/users/edit/5, /admin/blog/x-updates)
                load_page('admin/' . $adminSection . '/' . $subaction);
            } else {
                // List view (e.g., /admin/users, /admin/blog/index)
                load_page('admin/' . $adminSection . '/index');
            }
        } else {
            // Admin dashboard
            load_page('admin/dashboard');
        }
        break;

    // API Endpoints (AJAX)
    case 'api':
        header('Content-Type: application/json');
        if ($id) {
            $endpoint = $id;
            if ($subaction) {
                $apiFile = PUBLIC_DIR . '/api/' . $endpoint . '/' . $subaction . '.php';
            } else {
                $apiFile = PUBLIC_DIR . '/api/' . $endpoint . '.php';
            }

            if (file_exists($apiFile)) {
                require $apiFile;
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'API endpoint not found']);
            }
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'API endpoint required']);
        }
        break;

    // 404 - Page Not Found
    default:
        // No fixed route matched — check for a custom page built entirely
        // from Admin → Pages sections (template = 'default') before giving
        // up. Fixed-template pages (about, contact, ...) never reach here,
        // since their slugs already match a case above.
        if (empty($id) && class_exists('PageRepository')) {
            $genericPage = PageRepository::getBySlug($action);
            if ($genericPage && $genericPage['template'] === 'default') {
                $canPreview = function_exists('canEdit') && canEdit();
                if ($genericPage['status'] === 'published' || $canPreview) {
                    load_page('pages/generic-page');
                    break;
                }
            }
        }

        http_response_code(404);
        $pageTitle = 'Page Not Found';
        $pageDescription = 'The page you are looking for could not be found.';
        require_once INCLUDES_DIR . '/header.php';
        require_once INCLUDES_DIR . '/navbar.php';
        ?>
        <div class="container py-5">
            <div class="row align-items-center min-vh-100">
                <div class="col-md-8 mx-auto text-center">
                    <h1 class="display-1 text-danger">404</h1>
                    <h2 class="mb-3"><?php echo $pageTitle; ?></h2>
                    <p class="lead text-muted mb-4">
                        <?php echo $_SESSION['language'] === 'fr'
                            ? 'La page que vous cherchez n\'a pas pu être trouvée.'
                            : 'The page you are looking for could not be found.'; ?>
                    </p>
                    <a href="<?php echo url(''); ?>" class="btn btn-primary btn-lg">
                        <?php echo $_SESSION['language'] === 'fr' ? 'Retour à l\'accueil' : 'Back to Home'; ?>
                    </a>
                </div>
            </div>
        </div>
        <?php
        require_once INCLUDES_DIR . '/footer.php';
        break;
}

/**
 * Helper function to require logout before viewing a page
 */
function requireLogout() {
    if (isLoggedIn()) {
        redirect('/admin');
    }
}
