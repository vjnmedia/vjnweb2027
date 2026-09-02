<?php
/**
 * Secure Publication Download Handler (slug-based route)
 * Route: /publications/{slug}/download
 */

if (!defined('APP_ROOT')) die('Configuration not loaded.');

// $slug is set by the router
$pubSlug = isset($slug) ? $slug : null;

if (empty($pubSlug)) {
    http_response_code(400);
    die('Invalid request.');
}

// Load the publication (only published + public)
$pub = Database::fetchOne(
    "SELECT id, title, document_file, document_name, document_mime_type, document_size, status, visibility, published_at
     FROM publications
     WHERE slug = ? AND status = 'published' AND (visibility = 'public' OR visibility IS NULL OR visibility = '') AND (published_at IS NULL OR published_at <= NOW())
     LIMIT 1",
    [$pubSlug]
);

if (!$pub) {
    http_response_code(404);
    die('Publication not found or not publicly available.');
}

// Delegate to the ID-based handler by setting $id
$id = $pub['id'];
require APP_ROOT . '/public/pages/publication-download-by-id.php';
