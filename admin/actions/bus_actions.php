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
                $name = $_POST['name'] ?? '';
                $plate_number = $_POST['plate_number'] ?? '';
                $capacity = $_POST['capacity'] ?? 0;
                $class = $_POST['class'] ?? '';
                $operator_id = $_POST['operator'] ?? 1; // Default to first operator
                $status = $_POST['status'] ?? 'active';
                
                $query = "INSERT INTO buses (name, plate_number, capacity, class, operator_id, status, created_at) 
                          VALUES (?, ?, ?, ?, ?, ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$name, $plate_number, $capacity, $class, $operator_id, $status]);
                
                $response = ['success' => true, 'message' => 'Bus berhasil ditambahkan'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menambahkan bus: ' . $e->getMessage()];
            }
            break;
            
        case 'edit':
            try {
                $id = $_POST['id'] ?? 0;
                $name = $_POST['name'] ?? '';
                $plate_number = $_POST['plate_number'] ?? '';
                $capacity = $_POST['capacity'] ?? 0;
                $class = $_POST['class'] ?? '';
                $operator_id = $_POST['operator'] ?? 1; // Default to first operator
                $status = $_POST['status'] ?? 'active';
                
                $query = "UPDATE buses SET name = ?, plate_number = ?, capacity = ?, class = ?, operator_id = ?, status = ? 
                          WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$name, $plate_number, $capacity, $class, $operator_id, $status, $id]);
                
                $response = ['success' => true, 'message' => 'Bus berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui bus: ' . $e->getMessage()];
            }
            break;
            
        case 'delete':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "DELETE FROM buses WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                
                $response = ['success' => true, 'message' => 'Bus berhasil dihapus'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menghapus bus: ' . $e->getMessage()];
            }
            break;
            
        case 'get':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "SELECT b.*, o.name as operator_name FROM buses b 
                          LEFT JOIN operators o ON b.operator_id = o.id 
                          WHERE b.id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $bus = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $bus];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil data bus: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 