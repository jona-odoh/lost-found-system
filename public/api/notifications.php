<?php
/**
 * AJAX Notifications Endpoint
 */
require_once __DIR__ . '/../../config/config.php';
header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$action  = isset($_GET['action']) ? $_GET['action'] : 'get_count';
$user_id = (int)$_SESSION['user_id'];

require_once __DIR__ . '/../../classes/Notification.php';
$notification = new Notification();

try {
    switch ($action) {
        case 'get_count':
            $count = $notification->getUnreadCount($user_id);
            echo json_encode(['success' => true, 'count' => $count]);
            break;

        case 'mark_read':
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id) {
                $notification->markAsRead($id, $user_id);
            } else {
                $notification->markAllAsRead($user_id);
            }
            echo json_encode(['success' => true]);
            break;

        case 'get_list':
            $items = $notification->getUserNotifications($user_id, 1, 5);
            echo json_encode(['success' => true, 'notifications' => $items['notifications'] ?? $items]);
            break;

        default:
            echo json_encode(['success' => false, 'error' => 'Unknown action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Request failed']);
}
