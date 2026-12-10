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

    // Strip legacy absolute localhost or 127.0.0.1 URLs pointing to assets or uploads
    if (preg_match('#^https?://(?:localhost|127\.0\.0\.1|[\w\.\-]+)(?::\d+)?(?:/vjn-php)?/(?:public/)?(assets|uploads)/(.*)$#i', $path, $m)) {
        $path = $m[1] . '/' . $m[2];
    } elseif (preg_match('#^(https?:)?//#i', $path) || strpos($path, 'data:') === 0) {
        // True external URL (e.g. cloud CDN, social)
        return $path;
    }

    // Strip leading slash
    $path = ltrim($path, '/');

    // Strip accidental "public/" prefix (e.g. "public/assets/..." or "public/uploads/...")
    if (preg_match('#^public/(assets|uploads)/(.*)$#i', $path, $m)) {
        $path = $m[1] . '/' . $m[2];
    }

    // Path already includes its root folder (assets/ or uploads/)
    if (preg_match('#^(assets|uploads)/#i', $path)) {
        // Verify local file exists; if missing and fallback default provided, use fallback
        if (defined('APP_ROOT')) {
            $testFile = (strpos($path, 'assets/') === 0) 
                ? (defined('PUBLIC_DIR') ? PUBLIC_DIR . '/' . $path : APP_ROOT . '/public/' . $path)
                : APP_ROOT . '/' . $path;
            if (!file_exists($testFile) && $default !== null && $default !== $path) {
                return media_url($default);
            }
        }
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
 * Get current request path (guaranteed to start with a leading slash)
 */
function currentPath() {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $basePath = str_replace(basename($scriptName), '', $scriptName);
    if (!empty($basePath) && $basePath !== '/' && strpos($uri, $basePath) === 0) {
        $path = substr($uri, strlen($basePath));
    } else {
        $path = $uri;
    }
    $path = '/' . ltrim((string)$path, '/');
    return $path;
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
 * Convert string to URL-friendly slug with full accent transliteration
 */
function slugify($text) {
    $text = (string)($text ?? '');
    // Accented character transliteration map (French, Kinyarwanda, Latin characters)
    $map = [
        'À'=>'A','Á'=>'A','Â'=>'A','Ã'=>'A','Ä'=>'A','Å'=>'A','Æ'=>'AE','Ç'=>'C',
        'È'=>'E','É'=>'E','Ê'=>'E','Ë'=>'E','Ì'=>'I','Í'=>'I','Î'=>'I','Ï'=>'I',
        'Ð'=>'D','Ñ'=>'N','Ò'=>'O','Ó'=>'O','Ô'=>'O','Õ'=>'O','Ö'=>'O','Ø'=>'O',
        'Ù'=>'U','Ú'=>'U','Û'=>'U','Ü'=>'U','Ý'=>'Y','Þ'=>'TH','ß'=>'ss',
        'à'=>'a','á'=>'a','â'=>'a','ã'=>'a','ä'=>'a','å'=>'a','æ'=>'ae','ç'=>'c',
        'è'=>'e','é'=>'e','ê'=>'e','ë'=>'e','ì'=>'i','í'=>'i','î'=>'i','ï'=>'i',
        'ð'=>'d','ñ'=>'n','ò'=>'o','ó'=>'o','ô'=>'o','õ'=>'o','ö'=>'o','ø'=>'o',
        'ù'=>'u','ú'=>'u','û'=>'u','ü'=>'u','ý'=>'y','þ'=>'th','ÿ'=>'y',
        // Smart quotes, dashes, punctuation
        '’'=>'','‘'=>'','“'=>'','”'=>'','«'=>'','»'=>'','—'=>'-','–'=>'-'
    ];
    $text = strtr($text, $map);
    if (function_exists('transliterator_transliterate')) {
        $trans = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);
        if ($trans !== false) {
            $text = $trans;
        }
    }
    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/\s+/', '-', $text);
    return trim(preg_replace('/-+/', '-', $text), '-');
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
 * Locale-aware date for public pages.
 *
 * PHP's date() always returns English month names, so French visitors saw
 * "Dec 05, 2026". This avoids the intl extension (not guaranteed on shared
 * hosting) by using a small month table.
 *
 * Styles:
 *   'month'      EN "Dec"           FR "déc."
 *   'month_year' EN "Dec 2026"      FR "déc. 2026"
 *   'short'      EN "Dec 05, 2026"  FR "5 déc. 2026"
 *
 * @param int|string $date  Unix timestamp or any strtotime()-parsable string
 * @param string     $style 'month' | 'month_year' | 'short'
 * @param string|null $lang 'en' | 'fr'; defaults to the session language
 */
function localizedDate($date, $style = 'short', $lang = null) {
    // MySQL zero-dates parse to a bogus year -0001 rather than failing
    if (is_string($date) && strpos($date, '0000-00-00') === 0) {
        return '';
    }
    $ts = is_numeric($date) ? (int)$date : strtotime((string)$date);
    if (!$ts) {
        return '';
    }
    $lang = $lang ?: ($_SESSION['language'] ?? 'en');

    $months = [
        'en' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        'fr' => ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'],
    ];
    $set = $months[$lang] ?? $months['en'];
    $month = $set[(int)date('n', $ts) - 1];
    $year = date('Y', $ts);

    if ($style === 'month') {
        return $month;
    }
    if ($style === 'month_year') {
        return $month . ' ' . $year;
    }
    // 'short'
    return $lang === 'fr'
        ? (int)date('j', $ts) . ' ' . $month . ' ' . $year
        : $month . ' ' . date('d', $ts) . ', ' . $year;
}

/**
 * Locale-aware time of day: EN "2:00 PM", FR "14h00".
 *
 * @param int|string $time  Unix timestamp or strtotime()-parsable string (e.g. "14:00:00")
 * @param string|null $lang 'en' | 'fr'; defaults to the session language
 */
function localizedTime($time, $lang = null) {
    $ts = is_numeric($time) ? (int)$time : strtotime((string)$time);
    if (!$ts) {
        return '';
    }
    $lang = $lang ?: ($_SESSION['language'] ?? 'en');
    return $lang === 'fr' ? date('G\hi', $ts) : date('g:i A', $ts);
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

/**
 * The organization's main public phone number: the Reception line from
 * Admin → Settings → Contact, falling back to the legacy contact_phone
 * setting if Reception has been cleared. Use this wherever a page needs "the"
 * phone number so they all agree with the site footer.
 *
 * @return string
 */
function receptionPhone() {
    $reception = trim((string)getSetting('contact_phone_reception', '+250 783 932 360'));
    if ($reception !== '') {
        return $reception;
    }
    return trim((string)getSetting('contact_phone', '+250 784 847 218'));
}

/**
 * Phone and email shown to donors who need help (the "Need Donation Support?"
 * card and the downloadable receipt on the Donate page).
 *
 * Phone: Admin → Settings → Contact → Donation Support Phone; falls back to the
 * Reception line if that field is emptied.
 * Email: Partnerships & Donations Email. The original seed value
 * (donations@vjn.org) was only a placeholder, so it, or an empty/invalid
 * value, falls back to the organization's main address.
 *
 * @return array{phone: string, email: string}
 */
function donationSupportContact() {
    $phone = trim((string)getSetting('contact_phone_donations', '+250 785 726 750'));
    if ($phone === '') {
        $phone = receptionPhone();
    }

    $email = trim((string)getSetting('contact_email_donations', ''));
    if ($email === '' || stripos($email, 'donations@vjn.org') !== false || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email = 'visionjeunesse2050@gmail.com';
    }

    return ['phone' => $phone, 'email' => $email];
}

// ============================================================================
// EMAIL ADDRESSES & RESPONSE HELPERS
// ============================================================================

/**
 * True for addresses on the placeholder domains that shipped with the settings
 * seed data (vjn.rw, vjn.org, vjn.org.rw, vjn.local). None of them is the
 * organization's real domain, so mail sent to them goes nowhere.
 */
function isPlaceholderEmail($email) {
    $domain = strtolower((string)substr(strrchr((string)$email, '@') ?: '', 1));
    return in_array($domain, ['vjn.rw', 'vjn.org', 'vjn.org.rw', 'vjn.local'], true);
}

/**
 * The organization's public contact address (Admin → Settings → Contact),
 * ignoring empty, invalid or seed-placeholder values.
 */
function orgEmail() {
    $email = trim((string)getSetting('contact_email', ''));
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || isPlaceholderEmail($email)) {
        return 'visionjeunesse2050@gmail.com';
    }
    return $email;
}

/**
 * Who receives staff alerts (new contact messages, volunteer applications,
 * donation pledges). Admin → Settings → Email → "Admin notification email(s)"
 * (several addresses may be separated by commas); then the ADMIN_EMAIL
 * environment value; then the organization's contact address. Placeholder and
 * invalid addresses are skipped, so the list is never empty.
 *
 * @return string[]
 */
function adminNotificationEmails() {
    $found = [];
    $add = function ($list) use (&$found) {
        foreach (preg_split('/[\s,;]+/', (string)$list, -1, PREG_SPLIT_NO_EMPTY) as $addr) {
            if (filter_var($addr, FILTER_VALIDATE_EMAIL) && !isPlaceholderEmail($addr)
                && !in_array(strtolower($addr), array_map('strtolower', $found), true)) {
                $found[] = $addr;
            }
        }
    };

    $add(getSetting('contact_form_recipient', ''));
    if (empty($found)) {
        $add(env('ADMIN_EMAIL', ''));
    }
    if (empty($found)) {
        $add(orgEmail());
    }
    return $found;
}

/**
 * Base URL for links that are put in emails. Uses the configured SITE_URL when
 * there is one, so a forged Host header on a request cannot redirect a
 * password-reset link to another site.
 */
function emailSiteUrl() {
    $configured = trim((string)env('SITE_URL', ''));
    return rtrim($configured !== '' ? $configured : SITE_URL, '/');
}

/**
 * Send what has been output so far to the visitor and let the script carry on
 * in the background (sending email must not make a visitor wait).
 */
function finishResponse() {
    ignore_user_abort(true);
    while (ob_get_level() > 0) {
        @ob_end_flush();
    }
    flush();
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } elseif (function_exists('litespeed_finish_request')) {
        litespeed_finish_request();
    }
}

/**
 * Run $task after the page has been delivered to the visitor. Failures are
 * logged, never shown.
 */
function deferUntilResponseSent(callable $task) {
    register_shutdown_function(function () use ($task) {
        finishResponse();
        try {
            $task();
        } catch (Throwable $e) {
            error_log('Deferred task failed: ' . $e->getMessage());
        }
    });
}

// ============================================================================
// DONATION PAYMENT INSTRUCTIONS
// ============================================================================

/**
 * Step-by-step payment instructions for one donation, in English or French.
 * Built from the channel details configured in Admin → Settings (see
 * donationChannels()). Used for the confirmation pop-up and the pledge email.
 *
 * @param string $method        mtn_momo | airtel_money | paypal | bank_transfer
 * @param array  $channel       the donationChannels() entry for $method
 * @return array title, steps and any of ussd_code / details / merchant_code /
 *               paypal_account for the method
 */
function donationPaymentInstructions($method, array $channel, $amount, $currency, $transactionId, $lang = 'en') {
    $fr = ($lang === 'fr');
    $merchantName = 'Vision Jeunesse Nouvelle';
    $base = ['reference' => $transactionId];

    switch ($method) {
        case 'mtn_momo':
            // MoMo Pay USSD takes a whole-number amount: no thousands separators.
            $whole = max(1, (int)round($amount));
            $label = number_format($whole) . ' RWF';
            $code = $channel['code'];
            $ussd = "*182*8*1*{$code}*{$whole}#";
            return $base + [
                'type' => 'momo',
                'title' => $fr ? 'Instructions MTN Mobile Money' : 'MTN Mobile Money Instructions',
                'ussd_code' => $ussd,
                'merchant_code' => $code,
                'merchant_name' => $merchantName,
                'steps' => $fr ? [
                    "Composez {$ussd} sur votre téléphone MTN (ou composez *182# et choisissez MoMoPay, puis entrez le code {$code}).",
                    "Vérifiez que le nom du bénéficiaire affiché est {$merchantName}.",
                    "Entrez votre code PIN MTN MoMo pour autoriser le paiement de {$label}.",
                    "Conservez le SMS de confirmation MTN comme preuve de paiement et indiquez {$transactionId} si vous nous contactez.",
                ] : [
                    "Dial {$ussd} on your MTN phone (or dial *182# and choose MoMoPay, then enter code {$code}).",
                    "Check that the recipient name shown is {$merchantName}.",
                    "Enter your MTN MoMo PIN to authorize the payment of {$label}.",
                    "Keep the MTN confirmation SMS as your proof of payment, and quote {$transactionId} if you contact us.",
                ],
            ];

        case 'airtel_money':
            $whole = max(1, (int)round($amount));
            $label = number_format($whole) . ' RWF';
            $code = $channel['code'];
            $title = $fr ? 'Instructions Airtel Money' : 'Airtel Money Instructions';
            $proof = $fr
                ? "Conservez le SMS de confirmation Airtel comme preuve de paiement et indiquez {$transactionId} si vous nous contactez."
                : "Keep the Airtel confirmation SMS as your proof of payment, and quote {$transactionId} if you contact us.";
            if ($code[0] === '*') {
                return $base + [
                    'type' => 'airtel',
                    'title' => $title,
                    'ussd_code' => $code,
                    'merchant_name' => $merchantName,
                    'steps' => $fr ? [
                        "Composez {$code} sur votre téléphone Airtel.",
                        "Vérifiez que le nom du bénéficiaire affiché est {$merchantName}.",
                        "Entrez {$label} et votre code PIN pour terminer le paiement.",
                        $proof,
                    ] : [
                        "Dial {$code} on your Airtel phone.",
                        "Check that the recipient name shown is {$merchantName}.",
                        "Enter {$label} and your PIN to complete the payment.",
                        $proof,
                    ],
                ];
            }
            return $base + [
                'type' => 'airtel',
                'title' => $title,
                'merchant_code' => $code,
                'merchant_name' => $merchantName,
                'steps' => $fr ? [
                    "Composez *500# sur votre téléphone Airtel et choisissez l'option de paiement / marchand.",
                    "Entrez le code ou numéro marchand {$code} ({$merchantName}).",
                    "Entrez {$label} et votre code PIN pour terminer le paiement.",
                    $proof,
                ] : [
                    "Dial *500# on your Airtel phone and choose the payment / merchant option.",
                    "Enter the merchant code or number {$code} ({$merchantName}).",
                    "Enter {$label} and your PIN to complete the payment.",
                    $proof,
                ],
            ];

        case 'paypal':
            $paypalAmount = number_format($amount, 2) . ' ' . $currency;
            return $base + [
                'type' => 'paypal',
                'title' => $fr ? 'Instructions PayPal' : 'PayPal Instructions',
                'paypal_account' => $channel['email'],
                'steps' => $fr ? [
                    "Connectez-vous à PayPal et choisissez Envoyer.",
                    "Envoyez {$paypalAmount} à {$channel['email']}.",
                    "Ajoutez '{$transactionId}' dans la note afin que nous puissions identifier votre don.",
                ] : [
                    "Log in to PayPal and choose Send.",
                    "Send {$paypalAmount} to {$channel['email']}.",
                    "Add '{$transactionId}' in the note so we can match your gift.",
                ],
            ];

        case 'bank_transfer':
            return $base + [
                'type' => 'bank',
                'title' => $fr ? 'Coordonnées bancaires pour le virement' : 'Bank Transfer Information',
                'details' => $channel['details'],
                'currency' => $currency,
                'steps' => $fr ? [
                    "Effectuez un virement en {$currency} vers le compte ci-dessus.",
                    "Important : indiquez '{$transactionId}' dans le libellé / la référence du virement.",
                    "Envoyez-nous votre justificatif de virement par email si vous souhaitez un reçu.",
                ] : [
                    "Make a transfer in {$currency} to the account above.",
                    "Crucial: please put '{$transactionId}' in the transfer narration / reference field.",
                    "Email your transfer slip to us if you would like a receipt.",
                ],
            ];
    }

    return $base + ['type' => 'unknown', 'title' => '', 'steps' => []];
}

/**
 * Payment channels donors can actually use, read from Admin → Settings →
 * Content → "Donations & Payment Channels".
 *
 * A channel is returned only when it holds a real value, so neither the donate
 * page nor the donate API ever shows donors a placeholder. The example values
 * that shipped with the settings table (MoMo code 123456, the sample bank
 * account, ...) count as "not configured".
 *
 * MTN MoMo Pay falls back to the organization's registered merchant code when
 * the setting is missing or still holds the seed placeholder. Clearing the
 * field on purpose (saving it empty) hides MoMo.
 *
 * @return array<string, array> keyed by payment method id: mtn_momo (code),
 *         airtel_money (code), paypal (email), bank_transfer (details)
 */
function donationChannels() {
    $placeholders = ['123456', '654321', '000123-456789-01', 'donations@vjn.org'];
    $isPlaceholder = function ($value) use ($placeholders) {
        foreach ($placeholders as $p) {
            if (stripos($value, $p) !== false) {
                return true;
            }
        }
        return false;
    };

    $channels = [];

    // MTN MoMo Pay: the merchant code (e.g. 7620). A full USSD string such as
    // "*182*8*1*7620#" is accepted too and reduced to the code.
    $momoRaw = getSetting('donations_momo_code', null);
    $momoRaw = $momoRaw === null ? null : trim((string)$momoRaw);
    if ($momoRaw === null || $isPlaceholder($momoRaw)) {
        $momoCode = '7620';
    } elseif (preg_match('/\*182\*8\*1\*(\d{3,10})/', $momoRaw, $m) || preg_match('/(\d{3,10})/', $momoRaw, $m)) {
        $momoCode = $m[1];
    } else {
        $momoCode = '';
    }
    if ($momoCode !== '') {
        $channels['mtn_momo'] = ['code' => $momoCode];
    }

    // Airtel Money: merchant code/number, or a full USSD string.
    $airtel = trim((string)getSetting('donations_airtel_code', ''));
    if ($airtel !== '' && !$isPlaceholder($airtel)) {
        $channels['airtel_money'] = ['code' => $airtel];
    }

    // PayPal: the account email that receives gifts.
    $paypal = trim((string)getSetting('donations_paypal_email', ''));
    if ($paypal !== '' && !$isPlaceholder($paypal) && filter_var($paypal, FILTER_VALIDATE_EMAIL)) {
        $channels['paypal'] = ['email' => $paypal];
    }

    // Bank transfer: free text, one detail per line (bank, account name,
    // account number, SWIFT, ...).
    $bank = trim((string)getSetting('donations_bank_details', ''));
    if ($bank !== '' && !$isPlaceholder($bank)) {
        $channels['bank_transfer'] = ['details' => $bank];
    }

    return $channels;
}

// ============================================================================
// PAGE CONTENT CMS
// ============================================================================

/**
 * Shared per-request cache of a fixed-template page's sections, keyed by
 * section_key, regardless of visibility (page_section() and
 * page_section_hidden() both read from this so a page load costs one query
 * per page, not one per section).
 *
 * 'archived' pages are treated as fully reverted to the template's built-in
 * defaults (see page_section() docblock) — reflected here as "no sections",
 * since a fixed page route (e.g. /about) is always publicly reachable and
 * has no other way to be "unpublished".
 *
 * @return array<string,array>
 */
function _page_sections_cache($pageSlug) {
    static $pages = [];

    if (!class_exists('PageRepository') || !class_exists('PageSectionRepository')) {
        return [];
    }

    if (!array_key_exists($pageSlug, $pages)) {
        $pages[$pageSlug] = [];
        $page = PageRepository::getBySlug($pageSlug);
        if ($page && $page['status'] !== 'archived') {
            foreach (PageSectionRepository::getForPage($page['id']) as $section) {
                $pages[$pageSlug][$section['section_key']] = $section;
            }
        }
    }

    return $pages[$pageSlug];
}

/**
 * Look up one editable content slot's fields on a fixed-template public
 * page (e.g. `page_section('about', 'hero')`). Returns null when the
 * section doesn't exist yet OR has been hidden by an editor, so a
 * template's own hardcoded fallback text stays live in either case.
 *
 * The returned array flattens the section's `content_json` fields to the
 * top level (e.g. `heading`, `heading_fr`, `button_url`, ...) plus `_id`
 * (needed to look up a `stats` section's child rows) and `_type`.
 *
 * @return array<string,mixed>|null
 */
function page_section($pageSlug, $sectionKey) {
    $section = _page_sections_cache($pageSlug)[$sectionKey] ?? null;
    if (!$section || !$section['is_visible']) {
        return null;
    }

    return array_merge($section['content'], [
        '_id'   => (int)$section['id'],
        '_type' => $section['section_type'],
    ]);
}

/**
 * True only when a section exists and an editor has explicitly hidden it —
 * as opposed to it simply not existing yet (e.g. before this page was
 * migrated to the CMS). A template wraps a section's entire visual block
 * (not just its text fields) in `if (!page_section_hidden(...))` so "Hide"
 * genuinely removes it from the page, rather than just falling back to the
 * template's default copy for that field (which page_section() alone would
 * do, and which is often invisible if the default and the hidden CMS
 * content happen to read the same).
 */
function page_section_hidden($pageSlug, $sectionKey) {
    $section = _page_sections_cache($pageSlug)[$sectionKey] ?? null;
    return $section !== null && !$section['is_visible'];
}

/**
 * Resolve a page's <head> metadata, letting a per-page SEO override (Admin →
 * Pages → SEO) win over whatever default a template already computed, which
 * in turn already falls back to the global Settings defaults inside
 * header.php. Returns a full set so a page can destructure it in one line:
 *
 *   ['pageTitle' => $pageTitle, 'pageDescription' => $pageDescription,
 *    'canonicalUrl' => $canonicalUrl, 'ogImage' => $ogImage, 'robots' => $robots]
 *       = resolvePageSeo('about', $pageTitle, $pageDescription);
 */
function resolvePageSeo($slug, $defaultTitle = null, $defaultDescription = null, $defaultCanonical = null, $defaultOgImage = null, $defaultRobots = null) {
    $seo = class_exists('PageRepository') ? PageRepository::getSeo($slug) : [];
    return [
        'pageTitle'       => !empty($seo['meta_title']) ? $seo['meta_title'] : $defaultTitle,
        'pageDescription' => !empty($seo['meta_description']) ? $seo['meta_description'] : $defaultDescription,
        // A page's own smart default (e.g. gallery.php's featured-album OG
        // image, news.php's category-filtered canonical) still wins over no
        // override at all — only an actual admin-entered value here beats it.
        'canonicalUrl'    => !empty($seo['canonical_url']) ? $seo['canonical_url'] : $defaultCanonical,
        'ogImage'         => !empty($seo['og_image']) ? media_url($seo['og_image']) : $defaultOgImage,
        'robots'          => !empty($seo['robots']) ? $seo['robots'] : $defaultRobots,
    ];
}

/**
 * Allowlist sanitizer for page-section rich text (mission/vision copy,
 * text+image bodies, ...). Sibling to sanitizeRichText() above, which stays
 * scoped to the fields it already protects (e.g. staff bios); this one adds
 * headings/images since section body copy needs them, while still refusing
 * everything a WYSIWYG editor could otherwise smuggle in: <script>,
 * <iframe>, inline event handlers, and javascript:/data: URLs.
 */
function sanitizePageHtml($html) {
    $html = (string)($html ?? '');
    $allowed = '<p><br><strong><em><b><i><u><h3><h4><ul><ol><li><a><blockquote><img>';
    $html = strip_tags($html, $allowed);

    // Defense in depth: strip dangerous attributes even on allowed tags.
    $html = preg_replace('/\s(href|src)\s*=\s*(["\'])\s*(javascript|data):[^"\']*\2/i', '', $html);
    $html = preg_replace('/\son[a-z]+\s*=\s*(["\']).*?\1/i', '', $html);

    return trim($html);
}

