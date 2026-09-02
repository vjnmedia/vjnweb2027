<?php
/**
 * API: Media Upload Endpoint
 *
 * Handles AJAX drag-and-drop & browse file uploads.
 */

header('Content-Type: application/json');

require_once dirname(dirname(dirname(__DIR__))) . '/config/config.php';
require_once APP_ROOT . '/services/MediaUploadService.php';
require_once APP_ROOT . '/repositories/MediaRepository.php';

// Authentication check (Editor+)
if (!isLoggedIn() || (!hasRole('admin') && !hasRole('editor'))) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized access. Please log in with editor or admin privileges.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

// Check CSRF
$token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!validateCsrfToken($token)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid or expired CSRF security token.']);
    exit;
}

$folderId = !empty($_POST['folder_id']) ? (int)$_POST['folder_id'] : null;
$allowDuplicate = !empty($_POST['allow_duplicate']);
$userId = currentUserId();

// Handle multiple or single file uploads
if (empty($_FILES['file']) && empty($_FILES['files'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'No files uploaded.']);
    exit;
}

$uploadedFile = $_FILES['file'] ?? $_FILES['files'];

// If single file upload
if (!is_array($uploadedFile['name'])) {
    $result = MediaUploadService::processUpload($uploadedFile, $folderId, $userId, $allowDuplicate);
    if (!$result['success'] && ($result['status'] ?? '') === 'duplicate_detected') {
        http_response_code(409);
    } elseif (!$result['success']) {
        http_response_code(422);
    }
    echo json_encode($result);
    exit;
}

// Multi-file batch upload
$results = [];
$totalFiles = count($uploadedFile['name']);
$successCount = 0;

for ($i = 0; $i < $totalFiles; $i++) {
    $singleFile = [
        'name'     => $uploadedFile['name'][$i],
        'type'     => $uploadedFile['type'][$i],
        'tmp_name' => $uploadedFile['tmp_name'][$i],
        'error'    => $uploadedFile['error'][$i],
        'size'     => $uploadedFile['size'][$i],
    ];

    $res = MediaUploadService::processUpload($singleFile, $folderId, $userId, $allowDuplicate);
    if ($res['success']) {
        $successCount++;
    }
    $results[] = $res;
}

echo json_encode([
    'success'       => $successCount > 0,
    'total_files'   => $totalFiles,
    'success_count' => $successCount,
    'items'         => $results
]);
