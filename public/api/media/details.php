<?php
/**
 * API: Media Details & Usage Endpoint
 */

header('Content-Type: application/json');

require_once dirname(dirname(dirname(__DIR__))) . '/config/config.php';
require_once APP_ROOT . '/repositories/MediaRepository.php';

if (!isLoggedIn()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized access.']);
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid media ID.']);
    exit;
}

$media = MediaRepository::getById($id);
if (!$media) {
    http_response_code(404);
    echo json_encode(['success' => false, 'error' => 'Media asset not found.']);
    exit;
}

$media['formatted_size'] = MediaRepository::formatBytes((int)$media['file_size']);
$media['formatted_date'] = date('M d, Y \a\t H:i', strtotime($media['created_at']));
$usage = MediaRepository::getUsage($id);

echo json_encode([
    'success' => true,
    'media'   => $media,
    'usage'   => $usage,
    'usage_count' => count($usage)
]);
