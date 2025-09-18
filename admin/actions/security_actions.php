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
        case 'update_security_settings':
            try {
                $password_min_length = $_POST['password_min_length'] ?? 8;
                $require_special_char = $_POST['require_special_char'] ?? 1;
                $session_timeout = $_POST['session_timeout'] ?? 3600;
                $max_login_attempts = $_POST['max_login_attempts'] ?? 5;
                $enable_2fa = $_POST['enable_2fa'] ?? 0;
                
                $query = "UPDATE security_settings SET 
                          password_min_length = ?, 
                          require_special_char = ?, 
                          session_timeout = ?, 
                          max_login_attempts = ?, 
                          enable_2fa = ? 
                          WHERE id = 1";
                $stmt = $db->prepare($query);
                $stmt->execute([$password_min_length, $require_special_char, $session_timeout, $max_login_attempts, $enable_2fa]);
                
                $response = ['success' => true, 'message' => 'Pengaturan keamanan berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui pengaturan keamanan: ' . $e->getMessage()];
            }
            break;
            
        case 'get_security_settings':
            try {
                $query = "SELECT * FROM security_settings WHERE id = 1";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $settings = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $settings];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil pengaturan keamanan: ' . $e->getMessage()];
            }
            break;
            
        case 'get_audit_logs':
            try {
                $limit = $_POST['limit'] ?? 100;
                $user_id = $_POST['user_id'] ?? '';
                
                $query = "SELECT * FROM audit_logs";
                $params = [];
                
                if ($user_id) {
                    $query .= " WHERE user_id = ?";
                    $params[] = $user_id;
                }
                
                $query .= " ORDER BY created_at DESC LIMIT ?";
                $params[] = $limit;
                
                $stmt = $db->prepare($query);
                $stmt->execute($params);
                $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $logs];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil audit log: ' . $e->getMessage()];
            }
            break;
            
        case 'block_user':
            try {
                $user_id = $_POST['user_id'] ?? 0;
                $reason = $_POST['reason'] ?? '';
                
                $query = "UPDATE users SET status = 'blocked' WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$user_id]);
                
                // Log the action
                $query = "INSERT INTO audit_logs (user_id, action, details, created_at) VALUES (?, 'block_user', ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$_SESSION['user_id'], "Blocked user ID: $user_id, Reason: $reason"]);
                
                $response = ['success' => true, 'message' => 'Pengguna berhasil diblokir'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memblokir pengguna: ' . $e->getMessage()];
            }
            break;
            
        case 'unblock_user':
            try {
                $user_id = $_POST['user_id'] ?? 0;
                
                $query = "UPDATE users SET status = 'active' WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$user_id]);
                
                // Log the action
                $query = "INSERT INTO audit_logs (user_id, action, details, created_at) VALUES (?, 'unblock_user', ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$_SESSION['user_id'], "Unblocked user ID: $user_id"]);
                
                $response = ['success' => true, 'message' => 'Pengguna berhasil dibuka blokirnya'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal membuka blokir pengguna: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 