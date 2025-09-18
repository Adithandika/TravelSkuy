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
        case 'import_users':
            try {
                if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                    throw new Exception('File tidak ditemukan atau error');
                }
                
                $file = $_FILES['file']['tmp_name'];
                $handle = fopen($file, 'r');
                
                if (!$handle) {
                    throw new Exception('Gagal membuka file');
                }
                
                // Skip header row
                fgetcsv($handle);
                
                $imported = 0;
                $errors = [];
                
                while (($data = fgetcsv($handle)) !== false) {
                    if (count($data) >= 4) {
                        $first_name = trim($data[0]);
                        $last_name = trim($data[1]);
                        $email = trim($data[2]);
                        $phone = trim($data[3]);
                        
                        // Check if email already exists
                        $query = "SELECT id FROM users WHERE email = ?";
                        $stmt = $db->prepare($query);
                        $stmt->execute([$email]);
                        
                        if (!$stmt->fetch()) {
                            // Insert new user
                            $password = password_hash('default123', PASSWORD_DEFAULT);
                            $query = "INSERT INTO users (first_name, last_name, email, phone, password, role, status, created_at) 
                                      VALUES (?, ?, ?, ?, ?, 'user', 'active', NOW())";
                            $stmt = $db->prepare($query);
                            $stmt->execute([$first_name, $last_name, $email, $phone, $password]);
                            $imported++;
                        } else {
                            $errors[] = "Email $email sudah ada";
                        }
                    }
                }
                
                fclose($handle);
                
                $response = [
                    'success' => true, 
                    'message' => "Berhasil mengimpor $imported pengguna" . 
                                (count($errors) > 0 ? ". " . count($errors) . " error ditemukan" : "")
                ];
                
                if (count($errors) > 0) {
                    $response['errors'] = $errors;
                }
                
            } catch(Exception $e) {
                $response = ['success' => false, 'message' => 'Gagal mengimpor data: ' . $e->getMessage()];
            }
            break;
            
        case 'import_routes':
            try {
                if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                    throw new Exception('File tidak ditemukan atau error');
                }
                
                $file = $_FILES['file']['tmp_name'];
                $handle = fopen($file, 'r');
                
                if (!$handle) {
                    throw new Exception('Gagal membuka file');
                }
                
                // Skip header row
                fgetcsv($handle);
                
                $imported = 0;
                $errors = [];
                
                while (($data = fgetcsv($handle)) !== false) {
                    if (count($data) >= 4) {
                        $departure_city = trim($data[0]);
                        $arrival_city = trim($data[1]);
                        $distance = trim($data[2]);
                        $duration = trim($data[3]);
                        
                        // Check if route already exists
                        $query = "SELECT id FROM routes WHERE departure_city = ? AND arrival_city = ?";
                        $stmt = $db->prepare($query);
                        $stmt->execute([$departure_city, $arrival_city]);
                        
                        if (!$stmt->fetch()) {
                            // Insert new route
                            $query = "INSERT INTO routes (departure_city, arrival_city, distance, duration, status, created_at) 
                                      VALUES (?, ?, ?, ?, 'active', NOW())";
                            $stmt = $db->prepare($query);
                            $stmt->execute([$departure_city, $arrival_city, $distance, $duration]);
                            $imported++;
                        } else {
                            $errors[] = "Rute $departure_city - $arrival_city sudah ada";
                        }
                    }
                }
                
                fclose($handle);
                
                $response = [
                    'success' => true, 
                    'message' => "Berhasil mengimpor $imported rute" . 
                                (count($errors) > 0 ? ". " . count($errors) . " error ditemukan" : "")
                ];
                
                if (count($errors) > 0) {
                    $response['errors'] = $errors;
                }
                
            } catch(Exception $e) {
                $response = ['success' => false, 'message' => 'Gagal mengimpor data: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 