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
        case 'get_sales_data':
            try {
                $start_date = $_POST['start_date'] ?? date('Y-m-01');
                $end_date = $_POST['end_date'] ?? date('Y-m-t');
                
                // Daily sales
                $query = "SELECT DATE(created_at) as date, 
                          COUNT(*) as orders, 
                          SUM(total_amount) as revenue
                          FROM orders 
                          WHERE created_at BETWEEN ? AND ? AND status != 'cancelled'
                          GROUP BY DATE(created_at)
                          ORDER BY date";
                $stmt = $db->prepare($query);
                $stmt->execute([$start_date, $end_date]);
                $sales_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $sales_data];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil data penjualan: ' . $e->getMessage()];
            }
            break;
            
        case 'get_user_data':
            try {
                $start_date = $_POST['start_date'] ?? date('Y-m-01');
                $end_date = $_POST['end_date'] ?? date('Y-m-t');
                
                // User registrations
                $query = "SELECT DATE(created_at) as date, COUNT(*) as registrations
                          FROM users 
                          WHERE created_at BETWEEN ? AND ? AND role = 'user'
                          GROUP BY DATE(created_at)
                          ORDER BY date";
                $stmt = $db->prepare($query);
                $stmt->execute([$start_date, $end_date]);
                $user_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $user_data];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil data pengguna: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 