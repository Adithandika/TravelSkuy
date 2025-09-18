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
        case 'send_email':
            try {
                $to = $_POST['to'] ?? '';
                $subject = $_POST['subject'] ?? '';
                $message = $_POST['message'] ?? '';
                
                // Simple email sending
                $headers = "From: admin@travelskuy.com\r\n";
                $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
                
                $sent = mail($to, $subject, $message, $headers);
                
                if ($sent) {
                    $response = ['success' => true, 'message' => 'Email berhasil dikirim'];
                } else {
                    $response = ['success' => false, 'message' => 'Gagal mengirim email'];
                }
            } catch(Exception $e) {
                $response = ['success' => false, 'message' => 'Gagal mengirim email: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 