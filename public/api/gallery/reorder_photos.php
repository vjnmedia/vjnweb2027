<?php
/**
 * API: Reorder Photos in Album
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
$orderedIds = $_POST['ordered_ids'] ?? [];

if (is_string($orderedIds)) {
    $orderedIds = json_decode($orderedIds, true) ?: explode(',', $orderedIds);
}

if ($albumId <= 0 || empty($orderedIds)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid album or order data.']);
    exit;
}

$success = GalleryRepository::reorderPhotos($albumId, (array)$orderedIds);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Photo order saved.' : 'Could not reorder photos.'
]);
