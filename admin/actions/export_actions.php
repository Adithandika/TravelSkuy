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
            
        case 'export_users':
            try {
                $query = "SELECT * FROM users ORDER BY created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $users, 'message' => 'Data pengguna berhasil diekspor'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengekspor data pengguna: ' . $e->getMessage()];
            }
            break;
            
        case 'export_buses':
            try {
                $query = "SELECT * FROM buses ORDER BY created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $buses = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $buses, 'message' => 'Data bus berhasil diekspor'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengekspor data bus: ' . $e->getMessage()];
            }
            break;
            
        case 'export_routes':
            try {
                $query = "SELECT * FROM routes ORDER BY departure_city, arrival_city";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $routes = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $routes, 'message' => 'Data rute berhasil diekspor'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengekspor data rute: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 