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
        case 'export_orders':
            try {
                $start_date = $_POST['start_date'] ?? date('Y-m-01');
                $end_date = $_POST['end_date'] ?? date('Y-m-t');
                
                $query = "SELECT o.*, u.first_name, u.last_name, u.email, r.departure_city, r.arrival_city
                          FROM orders o 
                          JOIN users u ON o.user_id = u.id 
                          LEFT JOIN schedules s ON o.schedule_id = s.id
                          LEFT JOIN routes r ON s.route_id = r.id
                          WHERE o.created_at BETWEEN ? AND ?
                          ORDER BY o.created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->execute([$start_date, $end_date]);
                $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $orders, 'message' => 'Data berhasil diekspor'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengekspor data: ' . $e->getMessage()];
            }
            break;
            
        case 'get_chart_data':
            try {
                $start_date = $_POST['start_date'] ?? date('Y-m-01');
                $end_date = $_POST['end_date'] ?? date('Y-m-t');
                
                // Get daily orders
                $query = "SELECT DATE(created_at) as date, COUNT(*) as count, SUM(total_amount) as revenue
                          FROM orders 
                          WHERE created_at BETWEEN ? AND ?
                          GROUP BY DATE(created_at)
                          ORDER BY date";
                $stmt = $db->prepare($query);
                $stmt->execute([$start_date, $end_date]);
                $daily_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Get status distribution
                $query = "SELECT status, COUNT(*) as count
                          FROM orders 
                          WHERE created_at BETWEEN ? AND ?
                          GROUP BY status";
                $stmt = $db->prepare($query);
                $stmt->execute([$start_date, $end_date]);
                $status_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = [
                    'success' => true, 
                    'data' => [
                        'daily' => $daily_data,
                        'status' => $status_data
                    ]
                ];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil data chart: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 