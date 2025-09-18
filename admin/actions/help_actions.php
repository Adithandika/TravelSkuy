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
        case 'create_support_ticket':
            try {
                $user_id = $_POST['user_id'] ?? 0;
                $subject = $_POST['subject'] ?? '';
                $message = $_POST['message'] ?? '';
                $priority = $_POST['priority'] ?? 'medium';
                $category = $_POST['category'] ?? 'general';
                
                $query = "INSERT INTO support_tickets (user_id, subject, message, priority, category, status, created_at) 
                          VALUES (?, ?, ?, ?, ?, 'open', NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$user_id, $subject, $message, $priority, $category]);
                
                $response = ['success' => true, 'message' => 'Tiket dukungan berhasil dibuat'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal membuat tiket: ' . $e->getMessage()];
            }
            break;
            
        case 'update_ticket_status':
            try {
                $ticket_id = $_POST['ticket_id'] ?? 0;
                $status = $_POST['status'] ?? '';
                $response_message = $_POST['response_message'] ?? '';
                
                $query = "UPDATE support_tickets SET status = ? WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$status, $ticket_id]);
                
                if ($response_message) {
                    $query = "INSERT INTO ticket_responses (ticket_id, admin_id, message, created_at) VALUES (?, ?, ?, NOW())";
                    $stmt = $db->prepare($query);
                    $stmt->execute([$ticket_id, $_SESSION['user_id'], $response_message]);
                }
                
                $response = ['success' => true, 'message' => 'Status tiket berhasil diperbarui'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memperbarui tiket: ' . $e->getMessage()];
            }
            break;
            
        case 'get_support_tickets':
            try {
                $status = $_POST['status'] ?? '';
                $priority = $_POST['priority'] ?? '';
                $limit = $_POST['limit'] ?? 50;
                
                $query = "SELECT t.*, u.first_name, u.last_name, u.email 
                          FROM support_tickets t 
                          JOIN users u ON t.user_id = u.id";
                $params = [];
                
                if ($status) {
                    $query .= " WHERE t.status = ?";
                    $params[] = $status;
                }
                
                if ($priority) {
                    $query .= $status ? " AND t.priority = ?" : " WHERE t.priority = ?";
                    $params[] = $priority;
                }
                
                $query .= " ORDER BY t.created_at DESC LIMIT ?";
                $params[] = $limit;
                
                $stmt = $db->prepare($query);
                $stmt->execute($params);
                $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $tickets];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil tiket: ' . $e->getMessage()];
            }
            break;
            
        case 'get_ticket_details':
            try {
                $ticket_id = $_POST['ticket_id'] ?? 0;
                
                // Get ticket info
                $query = "SELECT t.*, u.first_name, u.last_name, u.email 
                          FROM support_tickets t 
                          JOIN users u ON t.user_id = u.id 
                          WHERE t.id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$ticket_id]);
                $ticket = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Get responses
                $query = "SELECT r.*, u.first_name, u.last_name 
                          FROM ticket_responses r 
                          JOIN users u ON r.admin_id = u.id 
                          WHERE r.ticket_id = ? 
                          ORDER BY r.created_at ASC";
                $stmt = $db->prepare($query);
                $stmt->execute([$ticket_id]);
                $responses = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = [
                    'success' => true, 
                    'data' => [
                        'ticket' => $ticket,
                        'responses' => $responses
                    ]
                ];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil detail tiket: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 