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
        case 'add':
            try {
                $route_id = $_POST['route_id'] ?? 0;
                $bus_id = $_POST['bus_id'] ?? 0;
                $departure_time = $_POST['departure_time'] ?? '';
                $arrival_time = $_POST['arrival_time'] ?? '';
                $price = $_POST['price'] ?? 0;
                $status = $_POST['status'] ?? 'active';
                
                $query = "INSERT INTO schedules (route_id, bus_id, departure_time, arrival_time, price, status, created_at) 
                          VALUES (?, ?, ?, ?, ?, ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$route_id, $bus_id, $departure_time, $arrival_time, $price, $status]);
                
                $response = ['success' => true, 'message' => 'Jadwal berhasil ditambahkan'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menambahkan jadwal: ' . $e->getMessage()];
            }
            break;
            
        case 'edit':
            try {
                $id = $_POST['id'] ?? 0;
                $route_id = $_POST['route_id'] ?? 0;
                $bus_id = $_POST['bus_id'] ?? 0;
                $departure_time = $_POST['departure_time'] ?? '';
                $arrival_time = $_POST['arrival_time'] ?? '';
                $price = $_POST['price'] ?? 0;
                $status = $_POST['status'] ?? 'active';
                
                $query = "UPDATE schedules SET route_id = ?, bus_id = ?, departure_time = ?, arrival_time = ?, price = ?, status = ? 
                          WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$route_id, $bus_id, $departure_time, $arrival_time, $price, $status, $id]);
                
                $response = ['success' => true, 'message' => 'Jadwal berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui jadwal: ' . $e->getMessage()];
            }
            break;
            
        case 'delete':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "DELETE FROM schedules WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                
                $response = ['success' => true, 'message' => 'Jadwal berhasil dihapus'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menghapus jadwal: ' . $e->getMessage()];
            }
            break;
            
        case 'get':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "SELECT * FROM schedules WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $schedule = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $schedule];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil data jadwal: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 