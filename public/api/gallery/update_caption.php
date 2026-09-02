<?php
/**
 * API: Update Photo Caption in Album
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
$mediaId = isset($_POST['media_id']) ? (int)$_POST['media_id'] : 0;
$caption = $_POST['caption'] ?? '';

if ($albumId <= 0 || $mediaId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid album or media ID.']);
    exit;
}

$success = GalleryRepository::updatePhotoCaption($albumId, $mediaId, $caption);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Caption saved.' : 'Could not save caption.'
]);
