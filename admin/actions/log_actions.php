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

$response = ['success' => false, 'message' => '', 'data' => []];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'get_logs':
            try {
                $limit = $_POST['limit'] ?? 100;
                $type = $_POST['type'] ?? '';
                
                $query = "SELECT * FROM activity_logs";
                $params = [];
                
                if ($type) {
                    $query .= " WHERE type = ?";
                    $params[] = $type;
                }
                
                $query .= " ORDER BY created_at DESC LIMIT ?";
                $params[] = $limit;
                
                $stmt = $db->prepare($query);
                $stmt->execute($params);
                $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $logs];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil log: ' . $e->getMessage()];
            }
            break;
            
        case 'clear_logs':
            try {
                $days = $_POST['days'] ?? 30;
                
                $query = "DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)";
                $stmt = $db->prepare($query);
                $stmt->execute([$days]);
                
                $response = ['success' => true, 'message' => 'Log berhasil dibersihkan'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal membersihkan log: ' . $e->getMessage()];
            }
            break;
            
        case 'export_logs':
            try {
                $start_date = $_POST['start_date'] ?? date('Y-m-01');
                $end_date = $_POST['end_date'] ?? date('Y-m-t');
                
                $query = "SELECT * FROM activity_logs WHERE created_at BETWEEN ? AND ? ORDER BY created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->execute([$start_date, $end_date]);
                $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $logs, 'message' => 'Log berhasil diekspor'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengekspor log: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 