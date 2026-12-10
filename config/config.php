<?php
/**
 * Main Application Configuration
 *
 * Loads environment variables and sets up global application settings.
 * This file should be included in every PHP script via require_once.
 */

// ============================================================================
// CONSTANTS & AUTOLOADING
// ============================================================================

if (!defined('APP_ROOT')) define('APP_ROOT', dirname(dirname(__FILE__)));
if (!defined('CONFIG_DIR')) define('CONFIG_DIR', dirname(__FILE__));
if (!defined('INCLUDES_DIR')) define('INCLUDES_DIR', APP_ROOT . '/includes');
if (!defined('PUBLIC_DIR')) define('PUBLIC_DIR', APP_ROOT . '/public');
if (!defined('UPLOADS_DIR')) define('UPLOADS_DIR', APP_ROOT . '/uploads');
if (!defined('LOCALES_DIR')) define('LOCALES_DIR', APP_ROOT . '/locales');

// ============================================================================
// ENVIRONMENT HELPER & LOADER
// ============================================================================

/**
 * Safely retrieve an environment variable from $_ENV, $_SERVER, or getenv()
 */
if (!function_exists('env')) {
    function env(string $key, $default = null) {
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return $_ENV[$key];
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return $_SERVER[$key];
        }
        $val = getenv($key);
        if ($val !== false && $val !== '') {
            return $val;
        }
        return $default;
    }
}

function loadEnv($filePath = null) {
    if ($filePath === null) {
        $filePath = APP_ROOT . '/.env';
    }

    if (!file_exists($filePath)) {
        // If .env doesn't exist, try .env.example for defaults
        if (file_exists(APP_ROOT . '/.env.example')) {
            @copy(APP_ROOT . '/.env.example', $filePath);
        } else {
            error_log("Warning: .env file not found at $filePath");
            return false;
        }
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return false;
    }

    foreach ($lines as $line) {
        // Skip comments
        $trimmed = trim($line);
        if ($trimmed === '' || strpos($trimmed, '#') === 0) {
            continue;
        }

        // Parse KEY=VALUE
        if (strpos($line, '=') === false) {
            continue;
        }

        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        // Remove quotes if present
        if ((strpos($value, '"') === 0 && strrpos($value, '"') === strlen($value) - 1) ||
            (strpos($value, "'") === 0 && strrpos($value, "'") === strlen($value) - 1)) {
            $value = substr($value, 1, -1);
        }

        @putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }

    return true;
}

// Load environment variables
loadEnv();

// ============================================================================
// ENVIRONMENT SETUP
// ============================================================================

$appEnv = env('APP_ENV', 'development');
$appDebug = env('APP_DEBUG') === 'true' || env('APP_DEBUG') === true || env('APP_DEBUG') === '1';

// Set timezone
date_default_timezone_set(env('TIMEZONE', 'Africa/Kigali') ?: 'UTC');

// Error handling
if ($appDebug) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', APP_ROOT . '/logs/error.log');
}

// ============================================================================
// DATABASE CONFIGURATION
// ============================================================================

define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_PORT', (int)env('DB_PORT', 3306));
define('DB_NAME', env('DB_NAME', 'vjn_website'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_CHARSET', env('DB_CHARSET', 'utf8mb4'));
define('DB_DSN', sprintf('mysql:host=%s:%d;dbname=%s;charset=%s', DB_HOST, DB_PORT, DB_NAME, DB_CHARSET));

// ============================================================================
// SESSION CONFIGURATION
// ============================================================================

$sessionSettings = [
    'use_strict_mode' => 1,
    'use_cookies' => 1,
    'use_only_cookies' => 1,
    'cookie_httponly' => env('SESSION_HTTPONLY') !== 'false',
    'cookie_samesite' => env('SESSION_SAMESITE', 'Lax'),
    'cookie_secure' => env('SESSION_SECURE') === 'true' ? 1 : 0,
    'gc_maxlifetime' => (int)env('SESSION_LIFETIME', 2592000), // 30 days
];

// Apply session settings
foreach ($sessionSettings as $key => $value) {
    if (ini_get("session.$key") !== $value) {
        ini_set("session.$key", $value);
    }
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================================================
// SITE CONFIGURATION
// ============================================================================

$envSiteUrl = env('SITE_URL', '');
if (!empty($_SERVER['HTTP_HOST'])) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $subpath = '';
    if (!empty($envSiteUrl)) {
        $parsed = parse_url($envSiteUrl);
        if (!empty($parsed['path'])) {
            $subpath = rtrim($parsed['path'], '/');
        }
    } elseif (!empty($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/vjn-php') !== false) {
        $subpath = '/vjn-php';
    }
    define('SITE_URL', "{$scheme}://{$host}{$subpath}");
} else {
    define('SITE_URL', rtrim($envSiteUrl ?: 'http://localhost/vjn-php', '/'));
}
define('SITE_NAME', env('SITE_NAME', 'Vision Jeunesse Nouvelle'));
define('SITE_DESCRIPTION', env('SITE_DESCRIPTION', 'Empowering youth for a better future'));
define('ADMIN_EMAIL', env('ADMIN_EMAIL', 'admin@vjn.local'));

// ============================================================================
// GLOBALS
// ============================================================================

$GLOBALS['APP_ENV'] = $appEnv;
$GLOBALS['APP_DEBUG'] = $appDebug;

// ============================================================================
// INCLUDE CORE UTILITIES & CONSTANTS
// ============================================================================

require_once CONFIG_DIR . '/constants.php';
require_once CONFIG_DIR . '/database.php';
require_once INCLUDES_DIR . '/functions.php';
require_once INCLUDES_DIR . '/validation.php';
require_once INCLUDES_DIR . '/csrf.php';
require_once INCLUDES_DIR . '/auth.php';
require_once INCLUDES_DIR . '/media_helpers.php';
// Email sending (PHPMailer itself is only loaded when a message is sent)
require_once INCLUDES_DIR . '/mailer.php';

// ============================================================================
// LOAD REPOSITORIES
// ============================================================================

$repositoriesDir = APP_ROOT . '/repositories';
if (is_dir($repositoriesDir)) {
    foreach (glob($repositoriesDir . '/*.php') as $file) {
        require_once $file;
    }
}

// ============================================================================
// RETURN TRUE TO INDICATE SUCCESSFUL LOAD
// ============================================================================

return true;
