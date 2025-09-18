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
                $first_name = $_POST['first_name'] ?? '';
                $last_name = $_POST['last_name'] ?? '';
                $email = $_POST['email'] ?? '';
                $phone = $_POST['phone'] ?? '';
                $password = $_POST['password'] ?? '';
                $role = $_POST['role'] ?? 'user';
                
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                $query = "INSERT INTO users (first_name, last_name, email, phone, password, role, created_at) 
                          VALUES (?, ?, ?, ?, ?, ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$first_name, $last_name, $email, $phone, $hashed_password, $role]);
                
                $response = ['success' => true, 'message' => 'Pengguna berhasil ditambahkan'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menambahkan pengguna: ' . $e->getMessage()];
            }
            break;
            
        case 'edit':
            try {
                $id = $_POST['id'] ?? 0;
                $first_name = $_POST['first_name'] ?? '';
                $last_name = $_POST['last_name'] ?? '';
                $email = $_POST['email'] ?? '';
                $phone = $_POST['phone'] ?? '';
                $role = $_POST['role'] ?? 'user';
                
                $query = "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, role = ? 
                          WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$first_name, $last_name, $email, $phone, $role, $id]);
                
                $response = ['success' => true, 'message' => 'Pengguna berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui pengguna: ' . $e->getMessage()];
            }
            break;
            
        case 'delete':
            try {
                $id = $_POST['id'] ?? 0;
                
                // Prevent admin from deleting themselves
                if ($id == $_SESSION['user_id']) {
                    $response = ['success' => false, 'message' => 'Tidak dapat menghapus akun sendiri'];
                    break;
                }
                
                $query = "DELETE FROM users WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                
                $response = ['success' => true, 'message' => 'Pengguna berhasil dihapus'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal menghapus pengguna: ' . $e->getMessage()];
            }
            break;
            
        case 'get':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "SELECT id, first_name, last_name, email, phone, role, created_at FROM users WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $user];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil data pengguna: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 