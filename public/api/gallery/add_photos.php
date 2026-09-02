<?php
/**
 * API: Add Photos to Album
 * Bulk links Media Library assets to a Gallery Album
 */

header('Content-Type: application/json');

require_once dirname(__DIR__, 2) . '/config/config.php';
require_once dirname(__DIR__, 2) . '/includes/auth.php';
require_once dirname(__DIR__, 2) . '/includes/csrf.php';
require_once dirname(__DIR__, 2) . '/repositories/GalleryRepository.php';

if (!isLoggedIn() || !canEdit()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized access.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

$token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!validateCsrfToken($token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'CSRF verification failed.']);
    exit;
}

$albumId = isset($_POST['album_id']) ? (int)$_POST['album_id'] : 0;
$mediaIds = $_POST['media_ids'] ?? [];

if (is_string($mediaIds)) {
    $mediaIds = json_decode($mediaIds, true) ?: explode(',', $mediaIds);
}

if ($albumId <= 0 || empty($mediaIds)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid album or no media assets selected.']);
    exit;
}

$addedCount = GalleryRepository::addPhotosToAlbum($albumId, (array)$mediaIds);

echo json_encode([
    'success' => true,
    'message' => "Successfully added {$addedCount} photos to the album.",
    'added_count' => $addedCount
]);
