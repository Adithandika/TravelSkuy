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
        case 'update_profile':
            try {
                $first_name = $_POST['first_name'] ?? '';
                $last_name = $_POST['last_name'] ?? '';
                $email = $_POST['email'] ?? '';
                $phone = $_POST['phone'] ?? '';
                
                $query = "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$first_name, $last_name, $email, $phone, $_SESSION['user_id']]);
                
                // Update session
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                $_SESSION['user_email'] = $email;
                
                $response = ['success' => true, 'message' => 'Profil berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui profil: ' . $e->getMessage()];
            }
            break;
            
        case 'change_password':
            try {
                $current_password = $_POST['current_password'] ?? '';
                $new_password = $_POST['new_password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';
                
                // Validate passwords
                if ($new_password !== $confirm_password) {
                    $response = ['success' => false, 'message' => 'Password baru dan konfirmasi password tidak cocok'];
                    break;
                }
                
                // Check current password
                $query = "SELECT password FROM users WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!password_verify($current_password, $user['password'])) {
                    $response = ['success' => false, 'message' => 'Password lama tidak benar'];
                    break;
                }
                
                // Update password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $query = "UPDATE users SET password = ? WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$hashed_password, $_SESSION['user_id']]);
                
                $response = ['success' => true, 'message' => 'Password berhasil diubah'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengubah password: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 