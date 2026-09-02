<?php
/**
 * API: Delete / Restore Media Asset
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

$action = $_POST['action'] ?? 'trash'; // 'trash', 'restore', 'force_delete', 'bulk_trash', 'bulk_force_delete', 'bulk_move'
$userId = currentUserId();

switch ($action) {
    case 'trash':
        $id = (int)($_POST['id'] ?? 0);
        $success = MediaRepository::softDelete($id, $userId);
        echo json_encode(['success' => $success, 'message' => $success ? 'Media asset moved to Trash.' : 'Failed to move to Trash.']);
        break;

    case 'restore':
        $id = (int)($_POST['id'] ?? 0);
        $success = MediaRepository::restore($id);
        echo json_encode(['success' => $success, 'message' => $success ? 'Media asset restored from Trash.' : 'Failed to restore asset.']);
        break;

    case 'force_delete':
        if (!hasRole('admin')) {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Only administrators can permanently delete media.']);
            exit;
        }
        $id = (int)($_POST['id'] ?? 0);
        $success = MediaRepository::forceDelete($id);
        echo json_encode(['success' => $success, 'message' => $success ? 'Media asset permanently deleted.' : 'Failed to permanently delete asset.']);
        break;

    case 'bulk_trash':
        $ids = $_POST['ids'] ?? [];
        $count = MediaRepository::bulkDelete((array)$ids, false, $userId);
        echo json_encode(['success' => $count > 0, 'count' => $count, 'message' => "Moved {$count} items to Trash."]);
        break;

    case 'bulk_force_delete':
        if (!hasRole('admin')) {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Only administrators can permanently delete media.']);
            exit;
        }
        $ids = $_POST['ids'] ?? [];
        $count = MediaRepository::bulkDelete((array)$ids, true, $userId);
        echo json_encode(['success' => $count > 0, 'count' => $count, 'message' => "Permanently deleted {$count} items."]);
        break;

    case 'bulk_move':
        $ids = $_POST['ids'] ?? [];
        $folderId = isset($_POST['folder_id']) ? (int)$_POST['folder_id'] : null;
        $count = MediaRepository::moveToFolder((array)$ids, $folderId);
        echo json_encode(['success' => $count > 0, 'count' => $count, 'message' => "Moved {$count} items to folder."]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid action.']);
        break;
}
