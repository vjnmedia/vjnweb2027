<?php
/**
 * Authentication Helper Functions
 *
 * Handles user login, logout, session management, and authorization checks.
 */

require_once CONFIG_DIR . '/database.php';
require_once CONFIG_DIR . '/constants.php';

/**
 * Authenticate user with email and password
 *
 * @return array|false User data on success, false on failure
 */
function authenticateUser($email, $password) {
    if (!isValidEmail($email) || empty($password)) {
        return false;
    }

    try {
        // Fetch user from database
        $sql = "SELECT * FROM profiles WHERE email = ? LIMIT 1";
        $user = Database::fetchOne($sql, [$email]);

        if (!$user) {
            // User not found - log for security monitoring.
            // Still spend the cost of a hash comparison so that a missing
            // account is not distinguishable from a wrong password by timing.
            password_verify($password, DUMMY_PASSWORD_HASH);
            log_message("Login attempt for non-existent user: $email", 'WARNING');
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            log_message("Failed login (bad password) for: $email", 'WARNING');
            return false;
        }

        // Deactivated accounts keep their credentials but must not get a session
        if (isset($user['is_active']) && !$user['is_active']) {
            log_message("Login attempt on deactivated account: $email", 'WARNING');
            return false;
        }

        // Transparently upgrade legacy hashes to the current algorithm/cost
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            try {
                Database::update(
                    'profiles',
                    ['password_hash' => password_hash($password, PASSWORD_DEFAULT)],
                    'id = ?',
                    [$user['id']]
                );
            } catch (Exception $e) {
                error_log("Password rehash failed for {$email}: " . $e->getMessage());
            }
        }

        // Never let the hash travel further than it has to
        unset($user['password_hash']);

        return $user;
    } catch (PDOException $e) {
        error_log("Authentication error: " . $e->getMessage());
        return false;
    }
}

/**
 * Log in user and create session
 *
 * @param array $user User data from database
 */
function login($user) {
    // Regenerate session ID to prevent fixation attacks
    session_regenerate_id(true);

    // Store user data in session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user'] = $user;
    $_SESSION['login_time'] = time();

    // Regenerate CSRF token for security
    if (function_exists('regenerateCsrfToken')) {
        regenerateCsrfToken();
    }

    // Log the login (single source of truth — callers should not log it again)
    logActivity('login', 'auth', 'User logged in: ' . ($user['email'] ?? 'unknown'));
}

/**
 * Log out user and destroy session
 */
function logout() {
    // Log the logout
    if (isLoggedIn()) {
        logActivity('logout', null, 'User logged out');
    }

    // Clear all session variables
    $_SESSION = [];

    // Destroy the session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    // Destroy the session
    session_destroy();
}

/**
 * Get user by ID
 */
function getUserById($userId) {
    try {
        $sql = "SELECT * FROM profiles WHERE id = ? LIMIT 1";
        return Database::fetchOne($sql, [$userId]);
    } catch (PDOException $e) {
        error_log("Error fetching user: " . $e->getMessage());
        return null;
    }
}

/**
 * Update user profile
 */
function updateUserProfile($userId, $data) {
    try {
        return Database::update('profiles', $data, 'id = ?', [$userId]);
    } catch (PDOException $e) {
        error_log("Error updating user: " . $e->getMessage());
        return false;
    }
}

/**
 * Create new user (admin function)
 */
function createUser($email, $name, $role = ROLE_VIEWER, $tempPassword = null) {
    if (!isValidEmail($email)) {
        return ['success' => false, 'error' => 'Invalid email address'];
    }

    if (empty($name)) {
        return ['success' => false, 'error' => 'Name is required'];
    }

    // Check if user already exists
    $existing = Database::fetchOne("SELECT id FROM profiles WHERE email = ?", [$email]);
    if ($existing) {
        return ['success' => false, 'error' => 'Email already registered'];
    }

    try {
        $userId = generateUuid();

        // Generate temporary password if not provided
        if (empty($tempPassword)) {
            $tempPassword = randomString(12);
        }

        // Hash the password
        $passwordHash = password_hash($tempPassword, PASSWORD_DEFAULT);

        $data = [
            'id' => $userId,
            'email' => $email,
            'name' => $name,
            'password_hash' => $passwordHash,
            'role' => $role,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        Database::insert('profiles', $data);

        // TODO: Send welcome email with temporary password

        log_message("New user created: $email", 'INFO');

        return [
            'success' => true,
            'user_id' => $userId,
            'temp_password' => $tempPassword,
            'message' => 'User created successfully'
        ];
    } catch (PDOException $e) {
        error_log("Error creating user: " . $e->getMessage());
        return ['success' => false, 'error' => 'Database error'];
    }
}

/**
 * Delete user (admin function)
 */
function deleteUser($userId) {
    try {
        // Delete user preferences first (FK constraint)
        Database::delete('user_preferences', 'user_id = ?', [$userId]);

        // Delete user
        Database::delete('profiles', 'id = ?', [$userId]);

        log_message("User deleted: $userId", 'INFO');
        return true;
    } catch (PDOException $e) {
        error_log("Error deleting user: " . $e->getMessage());
        return false;
    }
}

/**
 * Require user to be logged in
 * Redirects to login page if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect(url('login?redirect=' . urlencode(currentPath())));
    }
}

/**
 * Require user to have specific role
 * Redirects to home if insufficient permissions
 */
function requireRole($role) {
    requireLogin();

    if (!hasRole($role) && !isAdmin()) {
        http_response_code(403);
        redirect(url(''));
    }
}

/**
 * Require admin access
 */
function requireAdmin() {
    requireRole(ROLE_ADMIN);
}

/**
 * Require admin or editor access
 */
function requireEditor() {
    requireLogin();
    if (!canEdit()) {
        http_response_code(403);
        redirect(url(''));
    }
}

/**
 * Log user activity (audit trail)
 */
function logActivity($action, $entityType = null, $description = null, $entityId = null) {
    try {
        // Anonymous events are recorded too — a failed login has no session yet
        // and is precisely the event an audit trail exists to capture.
        $data = [
            'user_id'     => isLoggedIn() ? currentUserId() : null,
            'action'      => substr((string)$action, 0, 50),
            'entity_type' => $entityType !== null ? substr((string)$entityType, 0, 100) : null,
            'entity_id'   => $entityId !== null ? (int)$entityId : null,
            'description' => $description !== null ? substr((string)$description, 0, 255) : null,
            'ip_address'  => substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45) ?: null,
            'created_at'  => now(),
        ];

        Database::insert('activity_logs', $data);
    } catch (Exception $e) {
        // Auditing must never break the request it is recording
        error_log("Error logging activity: " . $e->getMessage());
    }
}

/**
 * Check session validity and timeout
 */
function validateSession() {
    if (!isLoggedIn()) {
        return false;
    }

    $sessionLifetime = (int)(getenv('SESSION_LIFETIME') ?: 2592000);
    $loginTime = $_SESSION['login_time'] ?? 0;

    if (time() - $loginTime > $sessionLifetime) {
        logout();
        return false;
    }

    // Update activity timestamp (for idle detection)
    $_SESSION['last_activity'] = time();

    return true;
}

// ============================================================================
// PASSWORD RESET
// ============================================================================

/**
 * Start a password reset for the account with this email: store a one-hour,
 * single-use token (only its SHA-256 hash is kept) and email the link.
 *
 * Silent by design — it never reveals whether the account exists, and an
 * account that asked for a link in the last two minutes is not emailed again
 * (stops the form being used to flood someone's inbox). The email is sent after
 * the page has been delivered, so response time does not give the answer away.
 */
function startPasswordReset($email, $lang = 'en') {
    $user = Database::fetchOne(
        'SELECT id, email, name FROM profiles WHERE email = ? AND is_active = 1 LIMIT 1',
        [$email]
    );
    if (!$user) {
        log_message("Password reset requested for unknown or inactive account: $email", 'WARNING');
        return;
    }

    $recent = Database::fetchOne(
        'SELECT id FROM password_reset_tokens WHERE user_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 2 MINUTE) LIMIT 1',
        [$user['id']]
    );
    if ($recent) {
        return;
    }

    // Housekeeping, and any older link for this account stops working
    Database::query('DELETE FROM password_reset_tokens WHERE expires_at < NOW() OR user_id = ?', [$user['id']]);

    $token = bin2hex(random_bytes(32));
    Database::query(
        'INSERT INTO password_reset_tokens (id, user_id, token, expires_at) VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))',
        [generateUuid(), $user['id'], hash('sha256', $token)]
    );

    logActivity('password_reset_requested', 'auth', 'Password reset requested for: ' . $user['email']);

    $link = emailSiteUrl() . '/password-reset/' . $token;
    deferUntilResponseSent(function () use ($user, $link, $lang) {
        $result = sendPasswordResetEmail($user['email'], $user['name'], $link, $lang);
        if (empty($result['success'])) {
            error_log('Password reset email failed: ' . ($result['message'] ?? 'unknown error'));
        }
    });
}

/**
 * The account a reset link belongs to, or null when the link is unknown,
 * expired, already used, or its account is deactivated.
 *
 * @return array|null id, email, name
 */
function findPasswordResetUser($token) {
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
        return null;
    }
    $user = Database::fetchOne(
        'SELECT p.id, p.email, p.name
           FROM password_reset_tokens t
           JOIN profiles p ON p.id = t.user_id
          WHERE t.token = ? AND t.used_at IS NULL AND t.expires_at > NOW() AND p.is_active = 1
          LIMIT 1',
        [hash('sha256', $token)]
    );
    return $user ?: null;
}

/**
 * Set the new password and retire every reset link for the account.
 */
function completePasswordReset($userId, $newPassword) {
    Database::update('profiles', ['password_hash' => password_hash($newPassword, PASSWORD_DEFAULT)], 'id = ?', [$userId]);
    Database::query('DELETE FROM password_reset_tokens WHERE user_id = ?', [$userId]);
}

// Validate session on every page load (if logged in)
if (session_status() === PHP_SESSION_ACTIVE && isLoggedIn()) {
    validateSession();
}
