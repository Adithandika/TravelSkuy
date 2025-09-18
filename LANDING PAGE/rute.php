<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Start PHP session if needed
session_start();
require_once '../config/database.php';

// Get current page name for navbar active state
$current_page = basename($_SERVER['PHP_SELF']);

$database = new Database();
$db = $database->getConnection();

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

$schedules = [];

function format_duration($minutes) {
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;
    return "{$hours} jam {$mins} mnt";
}

if ($from && $to) {
    // Tampilkan jadwal bus untuk rute tertentu
    $query = "
        SELECT 
            s.id,
            s.departure_time,
            s.arrival_time,
            s.available_seats,
            b.name as bus_name,
            b.class as bus_class,
            o.name as operator_name,
            r.departure_city,
            r.arrival_city,
            r.price,
            r.duration
        FROM schedules s
        JOIN buses b ON s.bus_id = b.id
        JOIN operators o ON b.operator_id = o.id
        JOIN routes r ON s.route_id = r.id
        WHERE s.status = 'scheduled' AND LOWER(r.departure_city) = LOWER(:from) AND LOWER(r.arrival_city) = LOWER(:to)
        ORDER BY s.departure_time;
    ";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':from', $from);
    $stmt->bindParam(':to', $to);
    $stmt->execute();
    $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Daftar rute populer (bisa diambil dari database, di-hardcode dulu)
$populer = [
    ['from' => 'Jakarta', 'to' => 'Bandung'],
    ['from' => 'Jakarta', 'to' => 'Surabaya'],
    ['from' => 'Bandung', 'to' => 'Yogyakarta'],
    ['from' => 'Surabaya', 'to' => 'Malang'],
    ['from' => 'Yogyakarta', 'to' => 'Solo'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rute Populer - TravelSkuy</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../CSS/styles.css">
    <style>
    html, body {
        height: 100%;
    }
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .footer-section {
        margin-top: auto;
    }
    /* --- Custom Card Jadwal & Rute Populer --- */
    .bus-card {
        background: #fff !important;
        border: 1.5px solid #1976d2;
        border-radius: 18px;
        box-shadow: 0 2px 12px 0 rgba(25, 118, 210, 0.08);
        transition: box-shadow 0.2s, transform 0.2s;
        margin-bottom: 1.5rem;
    }
    .bus-card:hover {
        box-shadow: 0 6px 24px 0 rgba(25, 118, 210, 0.18);
        transform: translateY(-4px) scale(1.01);
    }
    .bus-operator {
        font-weight: 600;
        color: #111 !important;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }
    .route-arrow {
        color: #1976d2;
        font-size: 1.3rem;
        margin: 0 0.5rem;
    }
    .btn-primary-custom {
        background: #1976d2;
        color: #fff;
        border: none;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.2s;
    }
    .btn-primary-custom:hover {
        background: #1256a3;
        color: #fff;
    }
    /* Pastikan semua teks pada kartu rute berwarna hitam */
    .bus-card .card-body, .bus-card .bus-operator, .bus-card .btn, .bus-card .route-arrow {
        color: #111 !important;
    }
    .bus-card .btn-primary-custom {
        color: #fff !important;
    }
    .bus-class-badge {
        background: #1976d2 !important;
        color: #fff !important;
        font-size: 0.95rem;
        border-radius: 8px;
        padding: 0.35em 0.9em;
        margin-bottom: 0.7rem;
        margin-left: 0.5rem;
    }
    .bus-card .row.align-items-center {
        background: #e3f0fd;
        border-radius: 12px;
        padding: 1rem 0.5rem;
        margin: 0 -1rem;
    }
    .time-display {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1976d2;
    }
    .duration-display {
        color: #1976d2;
        font-weight: 500;
        margin: 0.5rem 0;
    }
    .price-display {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1976d2;
        margin-bottom: 0.3rem;
    }
    .btn-success-custom {
        background: #1976d2;
        color: #fff;
        border: none;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.2s;
    }
    .btn-success-custom:hover {
        background: #1256a3;
        color: #fff;
    }
    .page-header {
        padding-top: 120px;
        padding-bottom: 80px;
        background: linear-gradient(135deg, #1976d2 0%, #3b82f6 100%);
    }
    /* Efek hover dan underline navbar seperti di index.php */
    .navbar-nav .nav-link {
        position: relative;
        transition: color 0.2s;
    }
    .navbar-nav .nav-link::after {
        content: "";
        display: block;
        position: absolute;
        left: 0; right: 0; bottom: 0;
        height: 2.5px;
        background: #1976d2;
        border-radius: 2px;
        transform: scaleX(0);
        transition: transform 0.2s;
    }
    .navbar-nav .nav-link:hover::after {
        transform: scaleX(1);
    }
    .navbar-nav .nav-link.active,
    .navbar-nav .nav-link:hover {
        color: #fff !important;
    }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <!-- Header Section -->
    <section class="page-header text-white">
        <div class="container">
            <h1 class="display-4 fw-bold">Rute Populer</h1>
            <p class="lead">Lihat rute dan jadwal bus favorit pelanggan TravelSkuy</p>
        </div>
    </section>

    <!-- Popular Routes -->
    <section class="py-5 bg-light-custom">
        <div class="container">
            <?php if (!$from || !$to): ?>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body p-4">
                                <h3 class="fw-bold mb-4">Pilih Rute Populer</h3>
                                <div class="row g-4">
                                    <?php foreach ($populer as $rute): ?>
                                    <div class="col-md-6 col-lg-4 d-flex align-items-stretch">
                                        <div class="bus-card mb-3 h-100 d-flex flex-column justify-content-between w-100">
                                            <div class="card-body p-4 text-center d-flex flex-column justify-content-between h-100 w-100">
                                                <div class="bus-operator mb-2">
                                                    <i class="bi bi-bus-front me-2"></i>
                                                    <?php echo htmlspecialchars($rute['from']); ?> <span class="route-arrow">→</span> <?php echo htmlspecialchars($rute['to']); ?>
                                                </div>
                                                <a href="rute.php?from=<?php echo urlencode($rute['from']); ?>&to=<?php echo urlencode($rute['to']); ?>" class="btn btn-primary-custom w-100 mt-3">
                                                    <i class="bi bi-search me-2"></i>Lihat Jadwal
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="mb-4">
                    <a href="rute.php" class="btn btn-secondary btn-sm mb-2"><i class="bi bi-arrow-left"></i> Kembali ke Rute Populer</a>
                    <h3 class="fw-bold">Jadwal Bus: <?php echo htmlspecialchars($from); ?> → <?php echo htmlspecialchars($to); ?></h3>
                </div>
                <?php if (empty($schedules)): ?>
                    <div class="alert alert-info text-center">Belum ada jadwal untuk rute ini.</div>
                <?php else: ?>
                    <?php foreach ($schedules as $schedule): ?>
                    <div class="card bus-card mb-4">
                        <div class="card-body p-4 position-relative">
                            <div class="d-flex align-items-center mb-2">
                                <div class="bus-operator">
                                    <i class="bi bi-bus-front me-2"></i><?php echo htmlspecialchars($schedule['operator_name']); ?>
                                </div>
                                <span class="badge bus-class-badge ms-2"><?php echo ucfirst($schedule['bus_class']); ?></span>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                                    <div class="text-center">
                                        <div class="time-display"><?php echo date('H:i', strtotime($schedule['departure_time'])); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($schedule['departure_city']); ?></small>
                                        <div class="duration-display mt-2">
                                            <i class="bi bi-clock me-1"></i><?php echo format_duration($schedule['duration']); ?>
                                        </div>
                                        <div class="time-display mt-2"><?php echo date('H:i', strtotime($schedule['arrival_time'])); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($schedule['arrival_city']); ?></small>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-md-6 mb-3 mb-lg-0 text-center">
                                    <div class="text-muted mb-1">Sisa Kursi</div>
                                    <div class="fw-bold text-success fs-4"><?php echo $schedule['available_seats']; ?></div>
                                </div>
                                <div class="col-lg-3 col-md-6 text-center">
                                    <div class="price-display">Rp <?php echo number_format($schedule['price'], 0, ',', '.'); ?></div>
                                    <form action="cart.php" method="POST">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="schedule_id" value="<?php echo $schedule['id']; ?>">
                                        <button type="submit" class="btn btn-success-custom w-100 mt-2">
                                            <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2025 TravelSkuy. Semua hak cipta dilindungi.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="footer-link me-3" data-bs-toggle="modal" data-bs-target="#syaratModal">Syarat & Ketentuan</a>
                    <a href="#" class="footer-link" data-bs-toggle="modal" data-bs-target="#privasiModal">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Modal Syarat & Ketentuan -->
    <div class="modal fade" id="syaratModal" tabindex="-1" aria-labelledby="syaratModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="syaratModalLabel">Syarat & Ketentuan Penggunaan TravelSkuy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <ol>
                        <li>Pengguna wajib mengisi data dengan benar saat melakukan pemesanan tiket.</li>
                        <li>Tiket yang sudah dibeli tidak dapat dikembalikan kecuali ada pembatalan dari pihak operator.</li>
                        <li>Pembayaran harus dilakukan sesuai nominal dan metode yang tersedia.</li>
                        <li>TravelSkuy berhak membatalkan pesanan jika ditemukan indikasi penyalahgunaan.</li>
                        <li>Informasi lebih lanjut dapat dibaca di halaman FAQ atau hubungi layanan pelanggan kami.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Kebijakan Privasi -->
    <div class="modal fade" id="privasiModal" tabindex="-1" aria-labelledby="privasiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="privasiModalLabel">Kebijakan Privasi TravelSkuy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p>TravelSkuy berkomitmen menjaga privasi dan keamanan data pribadi Anda.</p>
                    <ul>
                        <li>Data yang dikumpulkan hanya digunakan untuk keperluan pemesanan dan layanan pelanggan.</li>
                        <li>Kami tidak akan membagikan data Anda kepada pihak ketiga tanpa izin.</li>
                        <li>Anda dapat meminta penghapusan data pribadi dengan menghubungi customer service.</li>
                    </ul>
                    <p>Untuk pertanyaan lebih lanjut mengenai privasi, silakan hubungi: <a href="mailto:privacy@travelskuy.com">privacy@travelskuy.com</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 