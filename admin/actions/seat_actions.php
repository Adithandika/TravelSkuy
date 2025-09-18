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
                $schedule_id = $_POST['schedule_id'] ?? 0;
                $seat_number = $_POST['seat_number'] ?? '';
                $status = $_POST['status'] ?? 'available';
                
                $query = "INSERT INTO seats (schedule_id, seat_number, status, created_at) 
                          VALUES (?, ?, ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$schedule_id, $seat_number, $status]);
                
                $response = ['success' => true, 'message' => 'Kursi berhasil ditambahkan'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menambahkan kursi: ' . $e->getMessage()];
            }
            break;
            
        case 'edit':
            try {
                $id = $_POST['id'] ?? 0;
                $schedule_id = $_POST['schedule_id'] ?? 0;
                $seat_number = $_POST['seat_number'] ?? '';
                $status = $_POST['status'] ?? 'available';
                
                $query = "UPDATE seats SET schedule_id = ?, seat_number = ?, status = ? WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$schedule_id, $seat_number, $status, $id]);
                
                $response = ['success' => true, 'message' => 'Kursi berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui kursi: ' . $e->getMessage()];
            }
            break;
            
        case 'delete':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "DELETE FROM seats WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                
                $response = ['success' => true, 'message' => 'Kursi berhasil dihapus'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menghapus kursi: ' . $e->getMessage()];
            }
            break;
            
        case 'get':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "SELECT * FROM seats WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $seat = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $seat];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil data kursi: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 