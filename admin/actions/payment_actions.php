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
        case 'process_payment':
            try {
                $order_id = $_POST['order_id'] ?? 0;
                $payment_method = $_POST['payment_method'] ?? '';
                $payment_status = $_POST['payment_status'] ?? 'completed';
                $amount = $_POST['amount'] ?? 0;
                
                // Update order status
                $query = "UPDATE orders SET status = 'completed' WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$order_id]);
                
                // Insert payment record
                $query = "INSERT INTO payments (order_id, payment_method, amount, status, created_at) 
                          VALUES (?, ?, ?, ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$order_id, $payment_method, $amount, $payment_status]);
                
                $response = ['success' => true, 'message' => 'Pembayaran berhasil diproses'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memproses pembayaran: ' . $e->getMessage()];
            }
            break;
            
        case 'refund':
            try {
                $order_id = $_POST['order_id'] ?? 0;
                $refund_amount = $_POST['refund_amount'] ?? 0;
                $refund_reason = $_POST['refund_reason'] ?? '';
                
                // Update order status
                $query = "UPDATE orders SET status = 'refunded' WHERE id = ?";
                $stmt = $db->prepare($query);
                $stmt->execute([$order_id]);
                
                // Insert refund record
                $query = "INSERT INTO refunds (order_id, amount, reason, created_at) 
                          VALUES (?, ?, ?, NOW())";
                $stmt = $db->prepare($query);
                $stmt->execute([$order_id, $refund_amount, $refund_reason]);
                
                $response = ['success' => true, 'message' => 'Refund berhasil diproses'];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal memproses refund: ' . $e->getMessage()];
            }
            break;
            
        case 'get_payment_history':
            try {
                $order_id = $_POST['order_id'] ?? 0;
                
                $query = "SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC";
                $stmt = $db->prepare($query);
                $stmt->execute([$order_id]);
                $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                $response = ['success' => true, 'data' => $payments];
            } catch(PDOException $e) {
                $response = ['success' => false, 'message' => 'Gagal mengambil riwayat pembayaran: ' . $e->getMessage()];
            }
            break;
            
        default:
            $response = ['success' => false, 'message' => 'Aksi tidak valid'];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?> 