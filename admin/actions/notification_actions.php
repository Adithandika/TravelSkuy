<?php
session_start();
require_once '../../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'admin') {
    header('Location: ../login_admin.php');
    exit();
}

$database = new Database();
$db = $database->getConnection();

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'send_notification':
            try {
                $user_id = $_POST['user_id'] ?? 0;
                $title = $_POST['title'] ?? '';
                $message = $_POST['message'] ?? '';
                $type = $_POST['type'] ?? 'info';
                
                $query = "INSERT INTO notifications (user_id, title, message, type, created_at) 
                          VALUES (?, ?, ?, ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$user_id, $title, $message, $type]);
                
                $response = ['success' => true, 'message' => 'Notifikasi berhasil dikirim'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengirim notifikasi: ' . $e->getMessage()];
            }
            break;
            
        case 'mark_as_read':
            try {
                $notification_id = $_POST['notification_id'] ?? 0;
                
                $query = "UPDATE notifications SET is_read = 1 WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$notification_id]);
                
                $response = ['success' => true, 'message' => 'Notifikasi ditandai sebagai telah dibaca'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menandai notifikasi: ' . $e->getMessage()];
            }
            break;
            
        case 'delete_notification':
            try {
                $notification_id = $_POST['notification_id'] ?? 0;
                
                $query = "DELETE FROM notifications WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$notification_id]);
                
                $response = ['success' => true, 'message' => 'Notifikasi berhasil dihapus'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menghapus notifikasi: ' . $e->getMessage()];
            }
            break;
            
        case 'get_notifications':
            try {
                $user_id = $_POST['user_id'] ?? 0;
                $limit = $_POST['limit'] ?? 10;
                
                $query = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$user_id, $limit]);
                $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $notifications];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil notifikasi: ' . $e->getMessage()];
            }
            break;
            
        case 'get_unread_count':
            try {
                $user_id = $_POST['user_id'] ?? 0;
                
                $query = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0";
                $stmt = $db->prepare($query);
                $stmt->execute([$user_id]);
                $count = $stmt->fetchColumn();
                
                $response = ['success' => true, 'data' => ['count' => $count]];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil jumlah notifikasi: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 