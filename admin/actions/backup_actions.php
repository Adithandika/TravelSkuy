<?php
session_start();
require_once '../../config/database.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'admin') {
    header('Location: ../login_admin.php');
    exit();
}

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'create_backup':
            try {
                $backup_dir = '../../database/backups/';
                if (!is_dir($backup_dir)) {
                    mkdir($backup_dir, 0755, true);
                }
                
                $backup_file = $backup_dir . 'backup_' . date('Y-m-d_H-i-s') . '.sql';
                
                // Get database configuration
                $host = 'localhost';
                $dbname = 'travelskuy';
                $username = 'root';
                $password = '';
                
                // Create backup command
                $command = "mysqldump --host=$host --user=$username --password=$password $dbname > $backup_file";
                
                // Execute backup
                exec($command, $output, $return_var);
                
                if ($return_var === 0) {
                    $response = ['success' => true, 'message' => 'Backup berhasil dibuat: ' . basename($backup_file)];
                } else {
                    $response = ['success' => false, 'message' => 'Gagal membuat backup database'];
                }
            } catch(Exception $e) {
                $response = ['success' => false, 'message' => 'Gagal membuat backup: ' . $e->getMessage()];
            }
            break;
            
        case 'list_backups':
            try {
                $backup_dir = '../../database/backups/';
                $backups = [];
                
                if (is_dir($backup_dir)) {
                    $files = glob($backup_dir . '*.sql');
                    foreach ($files as $file) {
                        $backups[] = [
                            'filename' => basename($file),
                            'size' => filesize($file),
                            'date' => date('Y-m-d H:i:s', filemtime($file))
                        ];
                    }
                }
                
                $response = ['success' => true, 'data' => $backups];
            } catch(Exception $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil daftar backup: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 