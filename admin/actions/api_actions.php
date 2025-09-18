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
        case 'generate_api_key':
            try {
                $name = $_POST['name'] ?? '';
                $permissions = $_POST['permissions'] ?? '';
                
                // Generate API key
                $api_key = bin2hex(random_bytes(32));
                $secret_key = bin2hex(random_bytes(32));
                
                $query = "INSERT INTO api_keys (name, api_key, secret_key, permissions, created_at) 
                          VALUES (?, ?, ?, ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$name, $api_key, $secret_key, $permissions]);
                
                $response = [
                    'success' => true, 
                    'message' => 'API key berhasil dibuat',
                    'data' => [
                        'api_key' => $api_key,
                        'secret_key' => $secret_key
                    ]
                ];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal membuat API key: ' . $e->getMessage()];
            }
            break;
            
        case 'revoke_api_key':
            try {
                $id = $_POST['id'] ?? 0;
                
                $query = "DELETE FROM api_keys WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$id]);
                
                $response = ['success' => true, 'message' => 'API key berhasil dicabut'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mencabut API key: ' . $e->getMessage()];
            }
            break;
            
        case 'get_api_keys':
            try {
                $query = "SELECT id, name, api_key, permissions, created_at FROM api_keys ORDER BY created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $api_keys = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $api_keys];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil API keys: ' . $e->getMessage()];
            }
            break;
            
        case 'get_api_usage':
            try {
                $api_key = $_POST['api_key'] ?? '';
                $days = $_POST['days'] ?? 30;
                
                $query = "SELECT COUNT(*) as count FROM api_logs 
                          WHERE api_key = ? AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)";
                $stmt = $db->prepare($query);
                $stmt->execute([$api_key, $days]);
                $usage = $stmt->fetchColumn();
                
                $response = ['success' => true, 'data' => ['usage' => $usage]];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil penggunaan API: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 