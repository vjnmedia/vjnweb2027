<?php
/**
 * Secure Publication Download Handler
 * Route: /download-publication/{id}
 *
 * Security:
 * - Validates publication exists and is publicly accessible
 * - Validates file exists on disk inside the uploads/publications/ directory
 * - Prevents path traversal
 * - Increments download counter
 * - Serves file with correct headers
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

// $id is set by the router (first URL segment after action)
$publicationId = isset($id) ? (int)$id : 0;

if (!$publicationId) {
    http_response_code(400);
    die('Invalid request.');
}

// Load the publication (only published + public)
$pub = Database::fetchOne(
    "SELECT id, title, document_file, document_name, document_mime_type, document_size, status, visibility, published_at
     FROM publications
     WHERE id = ? AND status = 'published' AND (visibility = 'public' OR visibility IS NULL OR visibility = '') AND (published_at IS NULL OR published_at <= NOW())
     LIMIT 1",
    [$publicationId]
);

if (!$pub) {
    http_response_code(404);
    die('Publication not found or not publicly available.');
}

if (empty($pub['document_file'])) {
    http_response_code(404);
    die('No document available for this publication.');
}

// Resolve file path — supports two storage locations:
//   1. uploads/publications/     (user-uploaded via CMS uploader — filename only stored)
//   2. public/assets/...         (static assets placed in public folder — relative path stored)

$storedPath = $pub['document_file'];
$realFilePath = false;

if (strpos($storedPath, 'assets/') === 0) {
    // Path is relative to public/ directory — validate it stays within public/
    $publicBase = realpath(PUBLIC_DIR);
    $candidate  = realpath($publicBase . DIRECTORY_SEPARATOR . $storedPath);

    if ($candidate !== false && strpos($candidate, $publicBase) === 0) {
        $realFilePath = $candidate;
    }
} else {
    // Legacy / upload path: treat stored value as bare filename inside uploads/publications/
    $uploadsBase = realpath(APP_ROOT . '/uploads/publications');
    if ($uploadsBase !== false) {
        $storedFilename = basename($storedPath);
        $candidate = realpath($uploadsBase . DIRECTORY_SEPARATOR . $storedFilename);
        if ($candidate !== false && strpos($candidate, $uploadsBase) === 0) {
            $realFilePath = $candidate;
        }
    }
}

if ($realFilePath === false) {
    http_response_code(403);
    error_log("Publication download path traversal attempt: " . $storedPath);
    die('Access denied.');
}

if (!is_file($realFilePath)) {
    http_response_code(404);
    die('Document file not found on server.');
}

// Block executable extensions — belt and suspenders
$ext = strtolower(pathinfo($realFilePath, PATHINFO_EXTENSION));
$blockedExts = ['php', 'php3', 'php4', 'php5', 'phtml', 'phar', 'cgi', 'pl', 'exe', 'sh', 'bat', 'cmd', 'asp', 'aspx'];
if (in_array($ext, $blockedExts)) {
    http_response_code(403);
    error_log("Blocked executable download attempt: " . $realFilePath);
    die('Access denied.');
}

// Validate MIME against expected type
$allowedMimes = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'application/vnd.ms-powerpoint',
    'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'application/zip',
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp',
];
$actualMime = mime_content_type($realFilePath);
if (!in_array($actualMime, $allowedMimes)) {
    http_response_code(403);
    error_log("Blocked invalid MIME download: " . $actualMime . " for " . $realFilePath);
    die('Access denied.');
}

// ?view=1 opens the document inline (e.g. the "Open" action on the
// publications repository) instead of forcing a save-as download. Only a
// genuine download increments the counter, so it keeps measuring intent
// rather than every casual preview.
$isInlineView = !empty($_GET['view']);

if (!$isInlineView) {
    // Increment download count (fire and forget — don't block on failure)
    try {
        PublicationRepository::recordDownload($pub['id']);
    } catch (Exception $e) {
        error_log("Download count error: " . $e->getMessage());
    }
}

// Build a clean, safe download filename for the user
$downloadName = !empty($pub['document_name'])
    ? preg_replace('/[^A-Za-z0-9._-]/', '-', $pub['document_name'])
    : 'vjn-' . $pub['id'] . '-document.' . $ext;

$fileSize = filesize($realFilePath);
$mime = $pub['document_mime_type'] ?: $actualMime;

// Send headers and stream file
header('Content-Type: ' . $mime);
header('Content-Disposition: ' . ($isInlineView ? 'inline' : 'attachment') . '; filename="' . $downloadName . '"');
header('Content-Length: ' . $fileSize);
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

// Stream the file in chunks to handle large files efficiently
$handle = fopen($realFilePath, 'rb');
if ($handle === false) {
    http_response_code(500);
    die('Unable to read document.');
}

while (!feof($handle)) {
    echo fread($handle, 8192);
    if (ob_get_level()) ob_flush();
    flush();
}
fclose($handle);
exit;
