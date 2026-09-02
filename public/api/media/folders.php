<?php
/**
 * API: Folder Management
 */

header('Content-Type: application/json');

require_once dirname(dirname(dirname(__DIR__))) . '/config/config.php';
require_once APP_ROOT . '/repositories/MediaRepository.php';

if (!isLoggedIn() || (!hasRole('admin') && !hasRole('editor'))) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized access.']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';

if ($action === 'list') {
    $folders = MediaRepository::getFolders();
    echo json_encode(['success' => true, 'folders' => $folders]);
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

$userId = currentUserId();

switch ($action) {
    case 'create':
        $name = trim($_POST['name'] ?? '');
        $color = trim($_POST['color'] ?? '#0d47a1');
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $res = MediaRepository::createFolder($name, $color, $parentId, $userId);
        echo json_encode($res);
        break;

    case 'update':
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $color = trim($_POST['color'] ?? '#0d47a1');
        $res = MediaRepository::updateFolder($id, $name, $color);
        echo json_encode($res);
        break;

    case 'delete':
        $id = (int)($_POST['id'] ?? 0);
        $res = MediaRepository::deleteFolder($id);
        echo json_encode($res);
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid folder action.']);
        break;
}
