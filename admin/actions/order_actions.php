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
        case 'update_status':
            try {
                $id = $_POST['id'] ?? 0;
                $status = $_POST['status'] ?? '';
                
                $query = "UPDATE orders SET status = ? WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$status, $id]);
                
                $response = ['success' => true, 'message' => 'Status pesanan berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui status: ' . $e->getMessage()];
            }
            break;
            
        case 'get_detail':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "SELECT o.*, u.first_name, u.last_name, u.email, u.phone,
                          r.departure_city, r.arrival_city, s.departure_time, s.arrival_time
                          FROM orders o 
                          JOIN users u ON o.user_id = u.id 
                          LEFT JOIN schedules s ON o.schedule_id = s.id
                          LEFT JOIN routes r ON s.route_id = r.id
                          WHERE o.id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $order = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $order];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil detail pesanan: ' . $e->getMessage()];
            }
            break;
            
        case 'delete':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "DELETE FROM orders WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                
                $response = ['success' => true, 'message' => 'Pesanan berhasil dihapus'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menghapus pesanan: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 