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
                $departure_city = $_POST['departure_city'] ?? '';
                $arrival_city = $_POST['arrival_city'] ?? '';
                $distance = $_POST['distance'] ?? 0;
                $duration = $_POST['duration'] ?? 0;
                $price = $_POST['price'] ?? 0;
                $status = $_POST['status'] ?? 'active';
                
                $query = "INSERT INTO routes (departure_city, arrival_city, distance, duration, price, status, created_at) 
                          VALUES (?, ?, ?, ?, ?, ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$departure_city, $arrival_city, $distance, $duration, $price, $status]);
                
                $response = ['success' => true, 'message' => 'Rute berhasil ditambahkan'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menambahkan rute: ' . $e->getMessage()];
            }
            break;
            
        case 'edit':
            try {
                $id = $_POST['id'] ?? 0;
                $departure_city = $_POST['departure_city'] ?? '';
                $arrival_city = $_POST['arrival_city'] ?? '';
                $distance = $_POST['distance'] ?? 0;
                $duration = $_POST['duration'] ?? 0;
                $price = $_POST['price'] ?? 0;
                $status = $_POST['status'] ?? 'active';
                
                $query = "UPDATE routes SET departure_city = ?, arrival_city = ?, distance = ?, duration = ?, price = ?, status = ? 
                          WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$departure_city, $arrival_city, $distance, $duration, $price, $status, $id]);
                
                $response = ['success' => true, 'message' => 'Rute berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui rute: ' . $e->getMessage()];
            }
            break;
            
        case 'delete':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "DELETE FROM routes WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                
                $response = ['success' => true, 'message' => 'Rute berhasil dihapus'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menghapus rute: ' . $e->getMessage()];
            }
            break;
            
        case 'get':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "SELECT * FROM routes WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $route = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $route];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil data rute: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 