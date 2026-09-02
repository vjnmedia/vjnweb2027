<?php
/**
 * Core Helper Functions
 *
 * Reusable utility functions for common tasks across the application.
 */

// Ensure config is loaded
if (!defined('APP_ROOT')) {
    die('Configuration not loaded. Include config/config.php first.');
}

// ============================================================================
// OUTPUT & ESCAPING
// ============================================================================

/**
 * Escape HTML special characters for safe output
 *
 * Nullable database columns reach these helpers as null constantly; since PHP
 * 8.1 that raises a deprecation notice from htmlspecialchars(), which with
 * APP_DEBUG on gets rendered straight into the page (and into form values).
 * Casting first keeps a null column rendering as an empty string.
 */
function e($text) {
    return htmlspecialchars((string)($text ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Escape for use in HTML attributes
 */
function attr($text) {
    return htmlspecialchars((string)($text ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Escape for use in JavaScript
 */
function js($text) {
    return json_encode($text, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

// ============================================================================
// URL & ROUTING
// ============================================================================

/**
 * Generate absolute URL
 */
function url($path = '') {
    $base = rtrim(SITE_URL, '/');
    if (empty($path)) {
        return $base . '/';
    }
    return $base . '/' . ltrim($path, '/');
}

/**
 * Generate asset URL
 */
function asset($path) {
    return url('assets/' . ltrim($path, '/'));
}

/**
 * Build a URL for a stored media path.
 *
 * Stored paths come in three flavours: absolute URLs, root-relative paths that
 * already carry their folder ("assets/..." or "uploads/..."), and bare paths
 * relative to the assets folder ("images/..."). Passing the first two to
 * asset() would prepend a second "assets/" segment and 404.
 */
function media_url($path, $default = null) {
    $path = trim((string)$path);

    if ($path === '') {
        return $default !== null ? media_url($default) : '';
    }

    // Already an absolute URL or protocol-relative
    if (preg_match('#^(https?:)?//#i', $path) || strpos($path, 'data:') === 0) {
        return $path;
    }

    $path = ltrim($path, '/');

    // Path already includes its root folder
    if (preg_match('#^(assets|uploads)/#i', $path)) {
        return url($path);
    }

    return asset($path);
}

/**
 * Resolve a staff.photo value to a URL.
 *
 * Existing staff records (migrated from the pre-CMS table) store a bare
 * filename relative to assets/images/staff/ (e.g. "Diane IRADUKUNDA.png").
 * New uploads through the admin are stored as a full uploads/staff/...
 * path. Both must resolve correctly without special-casing at every call
 * site.
 */
function staffPhotoUrl($photo) {
    $photo = trim((string)($photo ?? ''));
    if ($photo === '') {
        return null;
    }
    if (preg_match('#^(assets|uploads)/#i', $photo) || preg_match('#^https?://#i', $photo)) {
        return media_url($photo);
    }
    return asset('images/staff/' . rawurlencode($photo));
}

/**
 * Get upload directory URL
 */
function uploadUrl($bucket = 'images', $filename = '') {
    $url = url('uploads/' . ltrim($bucket, '/'));
    if (!empty($filename)) {
        $url .= '/' . ltrim($filename, '/');
    }
    return $url;
}

/**
 * Redirect to URL
 * Properly handles relative paths by prepending SITE_URL
 */
function redirect($path, $statusCode = 302) {
    // If path is relative (starts with /), prepend SITE_URL
    if (strpos($path, 'http') !== 0) {
        $path = url($path);
    }
    header("Location: $path", true, $statusCode);
    exit;
}

/**
 * Get current request path
 */
function currentPath() {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $basePath = str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
    return str_replace($basePath, '', $uri) ?: '/';
}

/**
 * Check if current path matches pattern
 */
function isPath($pattern) {
    return preg_match($pattern, currentPath()) === 1;
}

// ============================================================================
// STRING UTILITIES
// ============================================================================

/**
 * Convert string to URL-friendly slug
 */
function slugify($text) {
    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('/[^\w\s-]/', '', $text);
    $text = preg_replace('/\s+/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

/**
 * Truncate text to specified length
 */
function truncate($text, $length = 100, $ending = '...') {
    $text = (string)($text ?? '');
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . $ending;
}

/**
 * Extract text without HTML tags
 */
function stripHtml($text) {
    return strip_tags($text);
}

/**
 * Lightweight allowlist sanitizer for admin-authored rich text (e.g. a staff
 * biography). This project has no HTML-purifier dependency installed, so
 * this is a strip_tags() allowlist rather than a full DOM-aware sanitizer —
 * adequate for a CSRF-protected, authenticated-editor-only input, but it is
 * not a substitute for a real sanitizer if this field ever accepts
 * untrusted (public-submitted) input.
 */
function sanitizeRichText($html) {
    $html = (string)($html ?? '');
    $allowed = '<p><br><strong><em><b><i><u><ul><ol><li><a><h3><h4><blockquote>';
    $html = strip_tags($html, $allowed);

    // Defense in depth: even an allowed <a> tag must not carry a javascript:
    // or data: href, and must not carry inline event-handler attributes.
    $html = preg_replace('/\s(href)\s*=\s*(["\'])\s*(javascript|data):[^"\']*\2/i', '', $html);
    $html = preg_replace('/\son[a-z]+\s*=\s*(["\']).*?\1/i', '', $html);

    return trim($html);
}

/**
 * Generate random string
 */
function randomString($length = 32, $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ') {
    $string = '';
    for ($i = 0; $i < $length; $i++) {
        $string .= $chars[rand(0, strlen($chars) - 1)];
    }
    return $string;
}

/**
 * Generate UUID v4
 */
function generateUuid() {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

// ============================================================================
// VALIDATION
// ============================================================================

/**
 * Validate email format
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate URL format
 */
function isValidUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Validate phone format (basic)
 */
function isValidPhone($phone) {
    return preg_match('/^[\d\s\+\-\(\)]{7,}$/', $phone) === 1;
}

/**
 * Check if string is valid slug
 */
function isValidSlug($slug) {
    return preg_match('/^[a-z0-9\-]+$/', $slug) === 1;
}

// ============================================================================
// ARRAY UTILITIES
// ============================================================================

/**
 * Get value from array with default fallback
 */
function arrayGet(&$array, $key, $default = null) {
    return isset($array[$key]) ? $array[$key] : $default;
}

/**
 * Check if array has all required keys
 */
function arrayHasAll(&$array, $keys) {
    foreach ((array)$keys as $key) {
        if (!isset($array[$key])) {
            return false;
        }
    }
    return true;
}

/**
 * Filter array to only specified keys
 */
function arrayOnly(&$array, $keys) {
    $result = [];
    foreach ((array)$keys as $key) {
        if (isset($array[$key])) {
            $result[$key] = $array[$key];
        }
    }
    return $result;
}

// ============================================================================
// DATE/TIME UTILITIES
// ============================================================================

/**
 * Format date for display
 */
function formatDate($date, $format = 'M d, Y') {
    if (is_string($date)) {
        $date = strtotime($date);
    }
    return date($format, $date);
}

/**
 * Format datetime for display
 */
function formatDateTime($datetime, $format = 'M d, Y H:i') {
    if (is_string($datetime)) {
        $datetime = strtotime($datetime);
    }
    return date($format, $datetime);
}

/**
 * Get relative time (e.g., "2 hours ago")
 */
function relativeTime($datetime) {
    if (is_string($datetime)) {
        $datetime = strtotime($datetime);
    }

    $now = time();
    $diff = $now - $datetime;

    if ($diff < 60) {
        return 'just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        $weeks = floor($diff / 604800);
        return $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
    }
}

/**
 * Get current timestamp in ISO format
 */
function now() {
    return date('Y-m-d H:i:s');
}

// ============================================================================
// FILE UTILITIES
// ============================================================================

/**
 * Generate safe filename
 */
function safeFilename($filename) {
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $name = pathinfo($filename, PATHINFO_FILENAME);
    $safe = preg_replace('/[^\w\-_]/', '', $name);
    $safe = preg_replace('/-+/', '-', $safe);
    return trim($safe, '-') . '.' . $ext;
}

/**
 * Check if file is allowed type
 */
function isAllowedFileType($filename, $allowedTypes = []) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowedTypes);
}

/**
 * Get readable file size
 */
function readableFileSize($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    return round($bytes, $precision) . ' ' . $units[$i];
}

// ============================================================================
// AUTHENTICATION STATE (PLACEHOLDER - implemented in auth.php)
// ============================================================================

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user has role
 */
function hasRole($role) {
    if (!isLoggedIn()) {
        return false;
    }
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return hasRole(ROLE_ADMIN);
}

/**
 * Check if user is editor or admin
 */
function canEdit() {
    return hasRole(ROLE_ADMIN) || hasRole(ROLE_EDITOR);
}

/**
 * Get current user ID
 */
function currentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user data
 */
function currentUser() {
    return $_SESSION['user'] ?? null;
}

// ============================================================================
// LOGGING
// ============================================================================

/**
 * Log message to file
 */
function log_message($message, $level = 'INFO') {
    $logDir = APP_ROOT . '/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $logFile = $logDir . '/app.log';
    $timestamp = date('Y-m-d H:i:s');
    $line = "[$timestamp] $level: $message\n";

    error_log($line, 3, $logFile);
}

// ============================================================================
// SETTINGS HELPERS
// ============================================================================

/**
 * Get dynamic application setting with type casting and default fallback
 *
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function getSetting($key, $default = null) {
    if (class_exists('SettingRepository')) {
        return SettingRepository::get($key, $default);
    }
    return $default;
}

/**
 * Get all settings
 *
 * @return array
 */
function getAllSettings() {
    if (class_exists('SettingRepository')) {
        return SettingRepository::getAll();
    }
    return [];
}

