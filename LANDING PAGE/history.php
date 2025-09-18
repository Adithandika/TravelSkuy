<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    $_SESSION['login_notice'] = "Silakan login terlebih dahulu untuk melihat riwayat pemesanan.";
    header('Location: login.php');
    exit;
}
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Ambil data riwayat pesanan user
$query = "
    SELECT o.*, s.departure_time, s.arrival_time, r.departure_city, r.arrival_city, r.price, b.name AS bus_name, o2.name AS operator_name
    FROM orders o
    JOIN schedules s ON o.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN buses b ON s.bus_id = b.id
    JOIN operators o2 ON b.operator_id = o2.id
    WHERE o.user_id = :user_id
    ORDER BY o.created_at DESC
";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - TravelSkuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/styles.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<section class="page-header text-white bg-primary">
    <div class="container">
        <h1 class="display-4 fw-bold">Riwayat Pemesanan</h1>
        <p class="lead">Lihat semua tiket yang pernah Anda pesan di TravelSkuy</p>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <div class="mb-3 text-end">
            <!-- Tombol filter sembunyikan dihapus -->
        </div>
        <?php if (empty($orders)): ?>
            <div class="alert alert-info text-center">Belum ada riwayat pemesanan.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Pesan</th>
                            <th>Rute</th>
                            <th>Bus</th>
                            <th>Jumlah Tiket</th>
                            <th>Subtotal</th>
                            <th>Pajak (11%)</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>E-Ticket</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $i => $order): ?>
                        <?php
                            $jumlah_tiket = $order['total_amount'] / $order['price'];
                            $subtotal = $order['price'] * $jumlah_tiket;
                            $pajak = $subtotal * 0.11;
                            $total = $subtotal + $pajak;
                        ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($order['created_at'])) ?></td>
                            <td><?= htmlspecialchars($order['departure_city']) ?> → <?= htmlspecialchars($order['arrival_city']) ?></td>
                            <td><?= htmlspecialchars($order['bus_name']) ?></td>
                            <td><?= $jumlah_tiket ?></td>
                            <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($pajak, 0, ',', '.') ?></td>
                            <td>Rp <?= number_format($total, 0, ',', '.') ?></td>
                            <td><span class="badge bg-<?= $order['status'] === 'completed' ? 'success' : ($order['status'] === 'confirmed' ? 'primary' : ($order['status'] === 'cancelled' ? 'danger' : 'warning')) ?>"><?= ucfirst($order['status']) ?></span></td>
                            <td>
                                <?php if ($order['status'] === 'success' || $order['status'] === 'completed'): ?>
                                    <a href="eticket.php?order_id=<?= $order['id'] ?>" class="btn btn-sm btn-success"><i class="bi bi-ticket"></i> Lihat E-Ticket</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        <div class="mt-4 text-center">
            <a href="index.php" class="btn btn-secondary me-2">
                <i class="bi bi-house"></i> Kembali ke Beranda
            </a>
            <a href="profile.php" class="btn btn-secondary">
                <i class="bi bi-person"></i> Kembali ke Profil
            </a>
        </div>
    </div>
</section>
</body>
</html> 