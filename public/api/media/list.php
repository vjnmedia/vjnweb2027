<?php
/**
 * API: Media List & Picker Endpoint
 */

header('Content-Type: application/json');

require_once dirname(dirname(dirname(__DIR__))) . '/config/config.php';
require_once APP_ROOT . '/repositories/MediaRepository.php';

if (!isLoggedIn()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized access.']);
    exit;
}

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = min(100, max(6, (int)($_GET['per_page'] ?? 24)));
$type = !empty($_GET['type']) ? trim($_GET['type']) : null;
$folderId = isset($_GET['folder_id']) && $_GET['folder_id'] !== '' ? (int)$_GET['folder_id'] : null;
$search = trim($_GET['search'] ?? '');
$sort = trim($_GET['sort'] ?? 'newest');
$isTrash = !empty($_GET['trash']);

$items = MediaRepository::getAll($page, $perPage, $type, $folderId, $search, $sort, $isTrash);
$total = MediaRepository::getTotalCount($type, $folderId, $search, $isTrash);
$totalPages = max(1, (int)ceil($total / $perPage));

// Format size and dates for clean client rendering
foreach ($items as &$item) {
    $item['formatted_size'] = MediaRepository::formatBytes((int)$item['file_size']);
    $item['formatted_date'] = date('M d, Y', strtotime($item['created_at']));
}
unset($item);

echo json_encode([
    'success'      => true,
    'page'         => $page,
    'per_page'     => $perPage,
    'total_items'  => $total,
    'total_pages'  => $totalPages,
    'items'        => $items
]);
