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
        case 'get_stats':
            try {
                // Total orders
                $query = "SELECT COUNT(*) as total_orders FROM orders";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $total_orders = $stmt->fetchColumn();

                // Total revenue
                $query = "SELECT SUM(total_amount) as total_revenue FROM orders WHERE status != 'cancelled'";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $total_revenue = $stmt->fetchColumn() ?: 0;

                // Total users
                $query = "SELECT COUNT(*) as total_users FROM users WHERE role = 'user'";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $total_users = $stmt->fetchColumn();

                // Active buses
                $query = "SELECT COUNT(*) as active_buses FROM buses WHERE status = 'active'";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $active_buses = $stmt->fetchColumn();

                // Recent orders
                $query = "SELECT o.*, u.first_name, u.last_name, r.departure_city, r.arrival_city 
                          FROM orders o 
                          JOIN users u ON o.user_id = u.id 
                          LEFT JOIN schedules s ON o.schedule_id = s.id
                          LEFT JOIN routes r ON s.route_id = r.id
                          ORDER BY o.created_at DESC LIMIT 5";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $response = [
                    'success' => true,
                    'data' => [
                        'total_orders' => $total_orders,
                        'total_revenue' => $total_revenue,
                        'total_users' => $total_users,
                        'active_buses' => $active_buses,
                        'recent_orders' => $recent_orders
                    ]
                ];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil statistik: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 