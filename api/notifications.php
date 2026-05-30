<?php
/**
 * API Notifications - Lấy thông báo, đánh dấu đã đọc
 */
session_start();
define('BASE_PATH', dirname(__DIR__) . '/');
require_once BASE_PATH . 'helpers/functions.php';
require_once BASE_PATH . 'models/NotificationModel.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Chưa đăng nhập']);
    exit;
}

$userId = currentUserId();
$action = $_GET['action'] ?? $_POST['action'] ?? 'list';
$model = new NotificationModel();

switch ($action) {
    case 'list':
        $notifications = $model->getByUser($userId, 20);
        $unread = $model->countUnread($userId);
        echo json_encode(['success' => true, 'notifications' => $notifications, 'unread' => $unread]);
        break;

    case 'count':
        $unread = $model->countUnread($userId);
        echo json_encode(['success' => true, 'unread' => $unread]);
        break;

    case 'read':
        $id = intval($_POST['id'] ?? 0);
        if ($id) $model->markAsRead($id, $userId);
        echo json_encode(['success' => true]);
        break;

    case 'readAll':
        $model->markAllAsRead($userId);
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Action không hợp lệ']);
}
