<?php
session_start();
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Ambil data dari session
$title = $_SESSION['checkout_title'] ?? '';
$name = $_SESSION['checkout_name'] ?? '';
$email = $_SESSION['checkout_email'] ?? '';
$phone = $_SESSION['checkout_phone'] ?? '';
$user_id = $_SESSION['user_id'];

// Ambil data pesanan dari cart
$query_cart = "
    SELECT c.id as cart_id, c.quantity, c.seats, s.id as schedule_id, r.departure_city, r.arrival_city, r.price, o.name as operator_name, s.departure_time, s.arrival_time, b.name as bus_name
    FROM cart c
    JOIN schedules s ON c.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN buses b ON s.bus_id = b.id
    JOIN operators o ON b.operator_id = o.id
    WHERE c.user_id = :user_id AND c.seats IS NOT NULL AND c.seats != ''
";
$stmt_cart = $db->prepare($query_cart);
$stmt_cart->bindParam(':user_id', $user_id);
$stmt_cart->execute();
$cart_items = $stmt_cart->fetchAll(PDO::FETCH_ASSOC);
if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

// Jika user klik 'Lanjut ke Pembayaran'
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['lanjut_bayar'])) {
    $order_id = null;
    try {
        $db->beginTransaction();
        foreach ($cart_items as $item) {
            $total_amount = $item['price'] * $item['quantity'];
            $query_order = "INSERT INTO orders (user_id, schedule_id, total_amount, payment_status, status) VALUES (:user_id, :schedule_id, :total_amount, 'pending', 'pending')";
            $stmt_order = $db->prepare($query_order);
            $stmt_order->bindParam(':user_id', $user_id);
            $stmt_order->bindParam(':schedule_id', $item['schedule_id']);
            $stmt_order->bindParam(':total_amount', $total_amount);
            $stmt_order->execute();
            $order_id = $db->lastInsertId();
            // Insert order_details
            $query_details = "INSERT INTO order_details (order_id, seat_number, passenger_name) VALUES (:order_id, :seat_number, :passenger_name)";
            $stmt_details = $db->prepare($query_details);
            $seats = explode(',', $item['seats']);
            foreach ($seats as $seat) {
                $stmt_details->bindParam(':order_id', $order_id);
                $stmt_details->bindParam(':seat_number', $seat);
                $stmt_details->bindParam(':passenger_name', $name);
                $stmt_details->execute();
            }
        }
        // Hapus cart user
        $query_clear = "DELETE FROM cart WHERE user_id = :user_id";
        $stmt_clear = $db->prepare($query_clear);
        $stmt_clear->bindParam(':user_id', $user_id);
        $stmt_clear->execute();
        $db->commit();
        header('Location: payment.php?order_id=' . $order_id);
        exit;
    } catch (Exception $e) {
        $db->rollBack();
        $error = 'Gagal menyimpan pesanan: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Pesanan - TravelSkuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/styles.css">
    <style>
        .review-section { background: #f8fafc; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); padding: 2rem 1.5rem; }
        .review-section h5 { color: var(--primary-color, #1e40af); font-weight: 700; }
        .timeline { border-left: 2px solid #1e40af22; margin-left: 1rem; padding-left: 1.5rem; }
        .timeline-point { position: relative; margin-bottom: 2rem; }
        .timeline-point:last-child { margin-bottom: 0; }
        .timeline-point::before { content: ''; position: absolute; left: -1.6rem; top: 0.2rem; width: 14px; height: 14px; background: var(--primary-color, #1e40af); border-radius: 50%; border: 2px solid #fff; z-index: 1; }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-5" style="margin-top: 80px;">
    <div class="mb-4">
        <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>Silakan periksa pesanan Anda. Ini adalah harga total dan Anda tidak perlu membayar biaya tambahan apa pun di titik berangkat.</div>
    </div>
    <h3 class="fw-bold mb-4">Cek Pesanan</h3>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="review-section mb-4">
                <h5 class="mb-3">Detail Bus</h5>
                <?php $item = $cart_items[0]; ?>
                <div class="mb-2"><strong><?php echo htmlspecialchars($item['departure_city']); ?> &rarr; <?php echo htmlspecialchars($item['arrival_city']); ?></strong></div>
                <div class="mb-2 text-muted"><?php echo date('D, d M Y', strtotime($item['departure_time'])); ?></div>
                <div class="mb-2 fw-bold"><?php echo htmlspecialchars($item['operator_name']); ?> - <?php echo htmlspecialchars($item['bus_name']); ?></div>
                <div class="timeline">
                    <div class="timeline-point">
                        <div class="fw-bold"><?php echo date('H:i', strtotime($item['departure_time'])); ?></div>
                        <div><?php echo htmlspecialchars($item['departure_city']); ?></div>
                        <div class="text-muted small"><?php echo date('D, d M Y', strtotime($item['departure_time'])); ?></div>
                    </div>
                    <div class="timeline-point">
                        <div class="fw-bold"><?php echo date('H:i', strtotime($item['arrival_time'])); ?></div>
                        <div><?php echo htmlspecialchars($item['arrival_city']); ?></div>
                        <div class="text-muted small"><?php echo date('D, d M Y', strtotime($item['arrival_time'])); ?></div>
                    </div>
                </div>
            </div>
            <div class="review-section mb-4">
                <h5 class="mb-3">Penumpang</h5>
                <ol class="mb-0">
                    <li><strong><?php echo htmlspecialchars($title . ' ' . $name); ?></strong> (Dewasa)<br>Kursi: <?php echo htmlspecialchars($item['seats']); ?></li>
                </ol>
            </div>
            <div class="review-section mb-4">
                <h5 class="mb-3">Rincian Harga</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span>Jumlah Tiket</span>
                    <span><?php echo htmlspecialchars($item['quantity']); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Harga per Tiket</span>
                    <span>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                </div>
                <?php $tax = $item['price'] * $item['quantity'] * 0.11;
                $total = $item['price'] * $item['quantity'] + $tax; ?>
                <div class="d-flex justify-content-between mb-2">
                    <span>Pajak (11%)</span>
                    <span>Rp <?= number_format($tax, 0, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Total</span>
                    <span class="fw-bold text-primary">Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="review-section mb-4">
                <div class="mb-2"><strong>No. Pesanan</strong></div>
                <div class="mb-3">-</div>
                <div class="mb-3 small text-muted">Dengan memilih Lanjut ke Pembayaran, Anda menyetujui Syarat & Ketentuan serta Kebijakan Privasi TravelSkuy.</div>
                <form method="POST">
                    <div class="d-grid gap-2">
                        <a href="checkout.php" class="btn btn-outline-secondary">Kembali</a>
                        <button type="submit" name="lanjut_bayar" class="btn btn-primary">Lanjut ke Pembayaran</button>
                    </div>
                </form>
            </div>
            <div class="review-section mb-4">
                <h5 class="mb-3">Data Pemesan</h5>
                <div class="mb-2"><strong>Nama:</strong> <?php echo htmlspecialchars($name); ?></div>
                <div class="mb-2"><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></div>
                <div class="mb-2"><strong>No. HP:</strong> <?php echo htmlspecialchars($phone); ?></div>
            </div>
        </div>
    </div>
</div>
</body>
</html> 