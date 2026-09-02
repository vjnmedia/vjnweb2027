<?php
/**
 * API: Update Media Metadata
 */

header('Content-Type: application/json');

require_once dirname(dirname(dirname(__DIR__))) . '/config/config.php';
require_once APP_ROOT . '/repositories/MediaRepository.php';

if (!isLoggedIn() || (!hasRole('admin') && !hasRole('editor'))) {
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
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid CSRF token.']);
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid media ID.']);
    exit;
}

$data = [
    'title'       => $_POST['title'] ?? '',
    'alt_text'    => $_POST['alt_text'] ?? '',
    'caption'     => $_POST['caption'] ?? '',
    'description' => $_POST['description'] ?? '',
    'folder_id'   => isset($_POST['folder_id']) ? (int)$_POST['folder_id'] : null
];

$success = MediaRepository::updateMetadata($id, $data);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Media metadata updated successfully.' : 'Failed to update metadata.'
]);
