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
        case 'update_settings':
            try {
                $site_name = $_POST['site_name'] ?? '';
                $site_description = $_POST['site_description'] ?? '';
                $contact_email = $_POST['contact_email'] ?? '';
                $contact_phone = $_POST['contact_phone'] ?? '';
                $maintenance_mode = $_POST['maintenance_mode'] ?? 0;
                
                // Update settings in database or config file
                $query = "UPDATE system_settings SET 
                          site_name = ?, 
                          site_description = ?, 
                          contact_email = ?, 
                          contact_phone = ?, 
                          maintenance_mode = ? 
                          WHERE id = 1";
                $stmt = $db->prepare($query);
                $stmt->execute([$site_name, $site_description, $contact_email, $contact_phone, $maintenance_mode]);
                
                $response = ['success' => true, 'message' => 'Pengaturan sistem berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui pengaturan: ' . $e->getMessage()];
            }
            break;
            
        case 'get_settings':
            try {
                $query = "SELECT * FROM system_settings WHERE id = 1";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $settings = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $settings];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil pengaturan: ' . $e->getMessage()];
            }
            break;
            
        case 'toggle_maintenance':
            try {
                $maintenance_mode = $_POST['maintenance_mode'] ?? 0;
                
                $query = "UPDATE system_settings SET maintenance_mode = ? WHERE id = 1";
                $stmt = $db->prepare($query);
                $stmt->execute([$maintenance_mode]);
                
                $status = $maintenance_mode ? 'diaktifkan' : 'dinonaktifkan';
                $response = ['success' => true, 'message' => 'Mode maintenance berhasil ' . $status];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengubah mode maintenance: ' . $e->getMessage()];
            }
            break;
            
        case 'clear_cache':
            try {
                // Clear cache files
                $cache_dir = '../../cache/';
                if (is_dir($cache_dir)) {
                    $files = glob($cache_dir . '*');
                    foreach ($files as $file) {
                        if (is_file($file)) {
                            unlink($file);
                        }
                    }
                }
                
                $response = ['success' => true, 'message' => 'Cache berhasil dibersihkan'];
            } catch(Exception $e) {
                $response = ['success' => false, 'message' => 'Gagal membersihkan cache: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 