<?php
session_start();
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
    header('Location: history.php');
    exit;
}

// Ambil data order
$query = "SELECT o.*, s.departure_time, s.arrival_time, r.departure_city, r.arrival_city, r.price, b.name AS bus_name, o2.name AS operator_name
          FROM orders o
          JOIN schedules s ON o.schedule_id = s.id
          JOIN routes r ON s.route_id = r.id
          JOIN buses b ON s.bus_id = b.id
          JOIN operators o2 ON b.operator_id = o2.id
          WHERE o.id = :id AND o.user_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $order_id);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    header('Location: history.php');
    exit;
}

// Ambil detail penumpang (order_details)
$query_details = "SELECT * FROM order_details WHERE order_id = :order_id";
$stmt_details = $db->prepare($query_details);
$stmt_details->bindParam(':order_id', $order_id);
$stmt_details->execute();
$details = $stmt_details->fetchAll(PDO::FETCH_ASSOC);

// Ambil title dari session (atau bisa dari order_details jika disimpan di sana)
$title = $_SESSION['checkout_title'] ?? '';
$name = $_SESSION['checkout_name'] ?? '';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - TravelSkuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/styles.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-4 text-center text-primary"><i class="bi bi-ticket-perforated"></i> E-Ticket</h2>
                    <?php if ($order['status'] === 'success' || $order['status'] === 'completed'): ?>
                        <div class="mb-3 text-center">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?= urlencode('ETICKET-'.$order['id']) ?>" alt="QR Code" class="img-fluid rounded">
                            <div class="small text-muted mt-2">Tunjukkan QR code ini saat naik bus</div>
                        </div>
                        <div class="mb-3">
                            <strong>No. Pesanan:</strong> <?= $order['id'] ?><br>
                            <strong>Tanggal Pesan:</strong> <?= date('d-m-Y H:i', strtotime($order['created_at'])) ?><br>
                            <strong>Status:</strong> <span class="badge bg-success"><?= ucfirst($order['status']) ?></span>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <strong>Rute:</strong> <?= htmlspecialchars($order['departure_city']) ?> → <?= htmlspecialchars($order['arrival_city']) ?><br>
                            <strong>Bus:</strong> <?= htmlspecialchars($order['bus_name']) ?> (<?= htmlspecialchars($order['operator_name']) ?>)<br>
                            <strong>Jadwal:</strong> <?= date('d-m-Y', strtotime($order['departure_time'])) ?>, <?= date('H:i', strtotime($order['departure_time'])) ?> WIB
                        </div>
                        <div class="mb-3">
                            <strong>Penumpang:</strong>
                            <ul class="mb-0">
                                <?php foreach ($details as $d): ?>
                                    <li><?= htmlspecialchars($title . ' ' . $name) ?> (Kursi: <?= htmlspecialchars($d['seat_number']) ?>)</li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="mb-3">
                            <strong>Total Bayar:</strong> Rp <?= number_format($order['total_amount'], 0, ',', '.') ?>
                        </div>
                        <div class="alert alert-info">Simpan atau screenshot e-ticket ini. Tunjukkan saat naik bus.</div>
                    <?php else: ?>
                        <div class="alert alert-warning text-center">
                            <i class="bi bi-exclamation-triangle me-2"></i> E-ticket akan tersedia setelah pembayaran dikonfirmasi.<br>
                            <a href="payment.php?order_id=<?= $order['id'] ?>" class="btn btn-primary mt-3">Lanjutkan Pembayaran</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html> 