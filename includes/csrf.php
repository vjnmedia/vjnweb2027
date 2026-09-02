<?php
/**
 * CSRF Token Generation & Validation
 *
 * Protects against Cross-Site Request Forgery attacks.
 * Every form must include the CSRF token.
 */

/**
 * Initialize CSRF token (call once per session)
 */
function initCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
}

/**
 * Get current CSRF token
 */
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        initCsrfToken();
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render CSRF hidden input field for forms
 */
function csrfField() {
    $token = csrfToken();
    return '<input type="hidden" name="csrf_token" value="' . e($token) . '">';
}

/**
 * Verify CSRF token from request
 *
 * @param string $token Token to verify (defaults to $_POST['csrf_token'])
 * @return bool True if token is valid
 */
function verifyCsrfToken($token = null) {
    // Get token from parameter or POST data
    if ($token === null) {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    }

    if (empty($token)) {
        return false;
    }

    // Check if session token exists
    if (empty($_SESSION['csrf_token'])) {
        return false;
    }

    // Compare tokens using hash_equals to prevent timing attacks
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Regenerate CSRF token (call after login/logout for security)
 */
function regenerateCsrfToken() {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['csrf_token_time'] = time();
    return $_SESSION['csrf_token'];
}

/**
 * Require valid CSRF token or die
 * Call this in forms that modify data
 */
function requireCsrfToken() {
    if (!verifyCsrfToken()) {
        http_response_code(403);
        die(json_encode(['error' => 'Invalid CSRF token']));
    }
}

/**
 * Alias functions for broad backward compatibility
 */
function generateCsrfToken() {
    return csrfToken();
}

function validateCsrfToken($token = null) {
    return verifyCsrfToken($token);
}

// Initialize token on every page load
initCsrfToken();

