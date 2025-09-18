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
                $user_id = $_POST['user_id'] ?? 0;
                $schedule_id = $_POST['schedule_id'] ?? 0;
                $seat_id = $_POST['seat_id'] ?? 0;
                $quantity = $_POST['quantity'] ?? 1;
                
                $query = "INSERT INTO cart (user_id, schedule_id, seat_id, quantity, created_at) 
                          VALUES (?, ?, ?, ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$user_id, $schedule_id, $seat_id, $quantity]);
                
                $response = ['success' => true, 'message' => 'Item berhasil ditambahkan ke keranjang'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menambahkan item: ' . $e->getMessage()];
            }
            break;
            
        case 'edit':
            try {
                $id = $_POST['id'] ?? 0;
                $user_id = $_POST['user_id'] ?? 0;
                $schedule_id = $_POST['schedule_id'] ?? 0;
                $seat_id = $_POST['seat_id'] ?? 0;
                $quantity = $_POST['quantity'] ?? 1;
                
                $query = "UPDATE cart SET user_id = ?, schedule_id = ?, seat_id = ?, quantity = ? WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$user_id, $schedule_id, $seat_id, $quantity, $id]);
                
                $response = ['success' => true, 'message' => 'Item berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui item: ' . $e->getMessage()];
            }
            break;
            
        case 'delete':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "DELETE FROM cart WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                
                $response = ['success' => true, 'message' => 'Item berhasil dihapus dari keranjang'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menghapus item: ' . $e->getMessage()];
            }
            break;
            
        case 'get':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "SELECT * FROM cart WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $cart_item = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $cart_item];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil data item: ' . $e->getMessage()];
            }
            break;
            
        case 'clear':
            try {
                $user_id = $_POST['user_id'] ?? 0;
                
                $query = "DELETE FROM cart WHERE user_id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$user_id]);
                
                $response = ['success' => true, 'message' => 'Keranjang berhasil dikosongkan'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengosongkan keranjang: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 