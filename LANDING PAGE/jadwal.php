<?php

session_start();
require_once '../config/database.php';

// Get current page name for navbar active state
$current_page = basename($_SERVER['PHP_SELF']);

$database = new Database();
$db = $database->getConnection();

// logika input processing
// Mendukung method GET dan POST
// Memberikan nilai default kosong jika tidak ada input
$kotaAsal = $_GET['kotaAsal'] ?? $_POST['kotaAsal'] ?? '';
$kotaTujuan = $_GET['kotaTujuan'] ?? $_POST['kotaTujuan'] ?? '';
$tanggalBerangkat = $_GET['tanggalBerangkat'] ?? $_POST['tanggalBerangkat'] ?? '';
$jumlahPenumpang = $_GET['jumlahPenumpang'] ?? $_POST['jumlahPenumpang'] ?? '';

// logika query building
// Conditional filtering berdasarkan input user
$query = "
    SELECT 
        s.id,
        s.departure_time,
        s.arrival_time,
        s.available_seats,
        b.name as bus_name,
        b.class as bus_class,
        b.facilities,
        o.name as operator_name,
        r.departure_city,
        r.arrival_city,
        r.price,
        r.duration
    FROM schedules s
    JOIN buses b ON s.bus_id = b.id
    JOIN operators o ON b.operator_id = o.id
    JOIN routes r ON s.route_id = r.id
    WHERE s.status = 'scheduled'
";
$params = [];
if ($kotaAsal && $kotaAsal !== 'Pilih Kota Asal') {
    $query .= " AND r.departure_city = :asal ";
    $params[':asal'] = $kotaAsal;
}
if ($kotaTujuan && $kotaTujuan !== 'Pilih Kota Tujuan') {
    $query .= " AND r.arrival_city = :tujuan ";
    $params[':tujuan'] = $kotaTujuan;
}
if ($tanggalBerangkat) {
    $query .= " AND DATE(s.departure_time) = :tanggal ";
    $params[':tanggal'] = $tanggalBerangkat;
}
if ($jumlahPenumpang && $jumlahPenumpang != '1') {
    $jumlah = (int) $jumlahPenumpang;
    $query .= " AND s.available_seats >= :jumlah ";
    $params[':jumlah'] = $jumlah;
}
$query .= " ORDER BY s.departure_time;";

$stmt = $db->prepare($query);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->execute();
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

function format_duration($minutes) {
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;
    return "{$hours} jam {$mins} mnt";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Bus - TravelSkuy</title>
    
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
    /* --- Custom Card Jadwal --- */
    .bus-card {
        background: #fff;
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
    /* Tambahan agar header tidak tertutup search form */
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
            <h1 class="display-4 fw-bold">Jadwal Bus</h1>
            <p class="lead">Temukan jadwal keberangkatan bus sesuai dengan kebutuhan Anda</p>
        </div>
    </section>

    <!-- Search Form -->
    <section class="container py-5">
        <div class="search-form p-4 p-md-5">
            <form action="jadwal.php" method="GET">
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <div class="form-floating">
                            <select class="form-select" id="kotaAsal" name="kotaAsal">
                                <option selected>Pilih Kota Asal</option>
                                <option value="jakarta">Jakarta</option>
                                <option value="bandung">Bandung</option>
                                <option value="surabaya">Surabaya</option>
                                <option value="yogyakarta">Yogyakarta</option>
                                <option value="semarang">Semarang</option>
                                <option value="solo">Solo</option>
                                <option value="malang">Malang</option>
                                <option value="denpasar">Denpasar</option>
                            </select>
                            <label for="kotaAsal">
                                <i class="bi bi-geo-alt text-primary me-2"></i>Dari
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="form-floating">
                            <select class="form-select" id="kotaTujuan" name="kotaTujuan">
                                <option selected>Pilih Kota Tujuan</option>
                                <option value="jakarta">Jakarta</option>
                                <option value="bandung">Bandung</option>
                                <option value="surabaya">Surabaya</option>
                                <option value="yogyakarta">Yogyakarta</option>
                                <option value="semarang">Semarang</option>
                                <option value="solo">Solo</option>
                                <option value="malang">Malang</option>
                                <option value="denpasar">Denpasar</option>
                            </select>
                            <label for="kotaTujuan">
                                <i class="bi bi-geo text-success me-2"></i>Ke
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="form-floating">
                            <input type="date" class="form-control" id="tanggalBerangkat" name="tanggalBerangkat">
                            <label for="tanggalBerangkat">
                                <i class="bi bi-calendar text-warning me-2"></i>Tanggal Berangkat
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="form-floating">
                            <select class="form-select" id="jumlahPenumpang" name="jumlahPenumpang">
                                <option value="1" selected>1 Penumpang</option>
                                <option value="2">2 Penumpang</option>
                                <option value="3">3 Penumpang</option>
                                <option value="4">4 Penumpang</option>
                                <option value="5">5+ Penumpang</option>
                            </select>
                            <label for="jumlahPenumpang">
                                <i class="bi bi-people text-info me-2"></i>Penumpang
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-search me-2"></i>Cari Jadwal
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Schedule List -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Jadwal Tersedia</h2>
                <p class="text-muted">Menampilkan semua jadwal yang tersedia</p>
            </div>
            
            <?php if (empty($schedules)): ?>
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Saat ini belum ada jadwal yang tersedia. Silakan cek kembali nanti.
                </div>
            <?php endif; ?>

            <?php
            foreach ($schedules as $schedule) {
                $class_badge = 'bg-secondary';
                if ($schedule['bus_class'] == 'eksekutif') $class_badge = 'bg-primary';
                if ($schedule['bus_class'] == 'bisnis') $class_badge = 'bg-success';
            ?>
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
                                <button type="submit" class="btn btn-primary-custom w-100 mt-2">
                                    <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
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
    <!-- Dark Mode JS -->
    <script src="../CSS/dark-mode.js"></script>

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