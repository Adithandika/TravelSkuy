<?php
// Start PHP session if needed
session_start();

// Get current page name for navbar active state
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TravelSkuy - Pemesanan Tiket Bus Online</title>
    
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
    /* Card bus biru-putih modern */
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
    /* Animasi underline dan transisi warna nav-link navbar */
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

    <!-- Hero Section -->
    <section class="hero-section text-white" id="home">
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="fade-in">
                        <h1 class="display-4 fw-bold mb-4">Perjalanan Nyaman Dimulai dari Sini</h1>
                        <p class="lead mb-4">Pesan tiket bus online dengan mudah, cepat, dan terpercaya. Nikmati perjalanan yang aman dan nyaman ke seluruh Indonesia.</p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="jadwal.php" class="btn btn-light btn-lg text-primary fw-semibold">
                                <i class="bi bi-search me-2"></i>Cari Tiket
                            </a>
                            <a href="rute.php" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-map me-2"></i>Lihat Rute
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="fade-in">
                        <i class="bi bi-bus-front display-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Form -->
    <section class="container">
        <div class="search-form p-4 p-md-5">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark">Cari & Pesan Tiket Bus</h3>
                <p class="text-muted">Temukan jadwal bus terbaik untuk perjalanan Anda</p>
            </div>
            
            <form action="search.php" method="POST">
                <div class="row g-3 mb-4">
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
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary-custom btn-lg px-5">
                        <i class="bi bi-search me-2"></i>Cari Tiket
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Popular Routes -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Rute Populer</h2>
                <p class="text-muted">Destinasi favorit dengan jadwal keberangkatan terlengkap</p>
            </div>
            <div class="row g-4 justify-content-center">
                <?php
                $popular_routes = [
                    ['from' => 'Jakarta', 'to' => 'Bandung'],
                    ['from' => 'Jakarta', 'to' => 'Surabaya'],
                    ['from' => 'Bandung', 'to' => 'Yogyakarta'],
                    ['from' => 'Surabaya', 'to' => 'Malang'],
                    ['from' => 'Yogyakarta', 'to' => 'Solo'],
                ];
                foreach ($popular_routes as $route) {
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="bus-card mb-4">
                        <div class="card-body p-4 text-center">
                            <div class="bus-operator mb-2">
                                <i class="bi bi-bus-front me-2"></i>
                                <?php echo htmlspecialchars($route['from']); ?> <span class="route-arrow">→</span> <?php echo htmlspecialchars($route['to']); ?>
                            </div>
                            <a href="rute.php?from=<?php echo urlencode($route['from']); ?>&to=<?php echo urlencode($route['to']); ?>" class="btn btn-primary-custom w-100 mt-3">
                                <i class="bi bi-search me-2"></i>Lihat Jadwal
                            </a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Available Buses -->
    <section class="py-5" id="jadwal">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Bus Tersedia Hari Ini</h2>
                <p class="text-muted">Jakarta → Bandung • Hari ini</p>
            </div>
            
            <?php
            $available_buses = [
                [
                    'operator' => 'Sinar Jaya Transport',
                    'class' => 'Executive',
                    'class_badge' => 'bg-primary',
                    'departure' => '08:00',
                    'arrival' => '14:00',
                    'duration' => '6 jam',
                    'facilities' => [
                        ['icon' => 'wifi', 'name' => 'WiFi'],
                        ['icon' => 'snow', 'name' => 'AC'],
                        ['icon' => 'tv', 'name' => 'TV'],
                        ['icon' => 'cup-straw', 'name' => 'Snack']
                    ],
                    'seats' => 12,
                    'seats_class' => 'text-success',
                    'price' => '150.000',
                    'original_price' => '180.000'
                ],
                [
                    'operator' => 'Harapan Jaya',
                    'class' => 'VIP',
                    'class_badge' => 'bg-success',
                    'departure' => '10:30',
                    'arrival' => '16:30',
                    'duration' => '6 jam',
                    'facilities' => [
                        ['icon' => 'wifi', 'name' => 'WiFi Premium'],
                        ['icon' => 'snow', 'name' => 'AC Individual'],
                        ['icon' => 'tv', 'name' => 'Personal TV'],
                        ['icon' => 'cup-hot', 'name' => 'Meal']
                    ],
                    'seats' => 8,
                    'seats_class' => 'text-success',
                    'price' => '200.000'
                ],
                [
                    'operator' => 'Budiman Express',
                    'class' => 'Ekonomi',
                    'class_badge' => 'bg-secondary',
                    'departure' => '15:00',
                    'arrival' => '21:30',
                    'duration' => '6.5 jam',
                    'facilities' => [
                        ['icon' => 'snow', 'name' => 'AC'],
                        ['icon' => 'music-note', 'name' => 'Music'],
                        ['icon' => 'shield-check', 'name' => 'Asuransi'],
                        ['icon' => 'house', 'name' => 'Toilet']
                    ],
                    'seats' => 20,
                    'seats_class' => 'text-success',
                    'price' => '120.000'
                ]
            ];

            foreach ($available_buses as $bus) {
            ?>
            <div class="card bus-card mb-4">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex align-items-center mb-2">
                        <div class="bus-operator">
                            <i class="bi bi-bus-front me-2"></i><?php echo $bus['operator']; ?>
                        </div>
                        <span class="badge bus-class-badge ms-2"><?php echo $bus['class']; ?></span>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="text-center">
                                <div class="time-display"><?php echo $bus['departure']; ?></div>
                                <small class="text-muted">Jakarta</small>
                                <div class="duration-display mt-2">
                                    <i class="bi bi-clock me-1"></i><?php echo $bus['duration']; ?>
                                </div>
                                <div class="time-display mt-2"><?php echo $bus['arrival']; ?></div>
                                <small class="text-muted">Bandung</small>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                            <div class="row g-2">
                                <?php foreach ($bus['facilities'] as $facility) { ?>
                                <div class="col-6">
                                    <div class="facility-item">
                                        <div class="facility-icon">
                                            <i class="bi bi-<?php echo $facility['icon']; ?>"></i>
                                        </div>
                                        <?php echo $facility['name']; ?>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0 text-center">
                            <div class="text-muted mb-1">Sisa Kursi</div>
                            <div class="fw-bold <?php echo $bus['seats_class']; ?> fs-4"><?php echo $bus['seats']; ?></div>
                        </div>
                        <div class="col-lg-3 col-md-6 text-center">
                            <div class="price-display">Rp <?php echo $bus['price']; ?></div>
                            <?php if (isset($bus['original_price'])) { ?>
                            <div class="original-price">Rp <?php echo $bus['original_price']; ?></div>
                            <?php } ?>
                            <a href="jadwal.php" class="btn btn-primary-custom w-100 mt-2">
                                <i class="bi bi-ticket me-2"></i>Lihat Jadwal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light-custom" id="tentang">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Mengapa Memilih TravelSkuy?</h2>
                <p class="text-muted">Keunggulan yang membuat perjalanan Anda lebih nyaman</p>
            </div>
            
            <?php
            $features = [
                [
                    'icon' => 'shield-check',
                    'title' => 'Aman & Terpercaya',
                    'description' => 'Armada terawat dengan sopir berpengalaman dan asuransi perjalanan'
                ],
                [
                    'icon' => 'clock',
                    'title' => 'Tepat Waktu',
                    'description' => 'Jadwal keberangkatan yang akurat dan dapat diandalkan'
                ],
                [
                    'icon' => 'currency-dollar',
                    'title' => 'Harga Terjangkau',
                    'description' => 'Tarif kompetitif dengan berbagai pilihan kelas perjalanan'
                ],
                [
                    'icon' => 'headset',
                    'title' => 'Customer Service 24/7',
                    'description' => 'Layanan pelanggan siap membantu Anda kapan saja'
                ]
            ];
            ?>
            
            <div class="row g-4">
                <?php foreach ($features as $feature) { ?>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-<?php echo $feature['icon']; ?>"></i>
                        </div>
                        <h5 class="fw-bold mb-3"><?php echo $feature['title']; ?></h5>
                        <p class="text-muted"><?php echo $feature['description']; ?></p>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Testimoni Pelanggan</h2>
                <p class="text-muted">Apa kata mereka yang telah menggunakan layanan kami</p>
            </div>
            
            <?php
            $testimonials = [
                [
                    'rating' => 5,
                    'text' => 'Pelayanan sangat memuaskan! Bus nyaman, sopir ramah, dan tepat waktu. Perjalanan Jakarta-Bandung jadi menyenangkan.',
                    'initials' => 'AD',
                    'name' => 'Adhitya',
                    'role' => 'Mahasiswa',
                    'bg_color' => 'bg-primary'
                ],
                [
                    'rating' => 5,
                    'text' => 'Booking online mudah, harga transparan, dan bus VIP benar-benar premium. WiFi kencang dan kursi sangat nyaman.',
                    'initials' => 'RH',
                    'name' => 'Rehan',
                    'role' => 'Mahasiswa',
                    'bg_color' => 'bg-success'
                ],
                [
                    'rating' => 5,
                    'text' => 'Customer service responsif dan membantu. Ketika ada kendala, langsung ditangani dengan baik. Recommended!',
                    'initials' => 'DP',
                    'name' => 'Dappa',
                    'role' => 'Mahasiswa',
                    'bg_color' => 'bg-warning'
                ]
            ];
            ?>
            
            <div class="row g-4">
                <?php foreach ($testimonials as $testimonial) { ?>
                <div class="col-lg-4">
                    <div class="testimonial-card">
                        <div class="testimonial-rating mb-3">
                            <?php for ($i = 0; $i < $testimonial['rating']; $i++) { ?>
                            <i class="bi bi-star-fill"></i>
                            <?php } ?>
                        </div>
                        <p class="mb-4"><?php echo $testimonial['text']; ?></p>
                        <div class="d-flex align-items-center">
                            <div class="<?php echo $testimonial['bg_color']; ?> rounded-circle p-3 me-3 text-white fw-bold">
                                <?php echo $testimonial['initials']; ?>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0"><?php echo $testimonial['name']; ?></h6>
                                <small class="text-muted"><?php echo $testimonial['role']; ?></small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section py-5" id="kontak">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="mb-4">
                        <h4 class="fw-bold mb-3">
                            <i class="bi bi-bus-front-fill me-2"></i>TravelSkuy
                        </h4>
                        <p class="mb-4">Platform pemesanan tiket bus online terpercaya di Indonesia. Melayani perjalanan ke seluruh nusantara dengan armada berkualitas dan pelayanan terbaik.</p>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-white">
                                <i class="bi bi-facebook fs-5"></i>
                            </a>
                            <a href="#" class="text-white">
                                <i class="bi bi-instagram fs-5"></i>
                            </a>
                            <a href="#" class="text-white">
                                <i class="bi bi-twitter fs-5"></i>
                            </a>
                            <a href="#" class="text-white">
                                <i class="bi bi-youtube fs-5"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3">Layanan</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="jadwal.php" class="footer-link">Jadwal Bus</a></li>
                        <li class="mb-2"><a href="rute.php" class="footer-link">Rute Perjalanan</a></li>
                        <li class="mb-2"><a href="kontak.php" class="footer-link">Bantuan</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-6">
                    <h5 class="fw-bold mb-3">Perusahaan</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="tentang.php" class="footer-link">Tentang Kami</a></li>
                        <li class="mb-2"><a href="#" class="footer-link" data-bs-toggle="modal" data-bs-target="#mitraModal">Mitra</a></li>
                        <li class="mb-2"><a href="#" class="footer-link" data-bs-toggle="modal" data-bs-target="#blogModal">Blog</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="bi bi-telephone me-2"></i>
                            <a href="tel:08001234567" class="footer-link">0800-1234-5678</a>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-envelope me-2"></i>
                            <a href="mailto:info@travelskuy.com" class="footer-link">info@travelskuy.com</a>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-geo-alt me-2"></i>
                            <span class="footer-link">Jakarta, Indonesia</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> TravelSkuy. Semua hak cipta dilindungi.</p>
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
    <!-- Modal Promo -->
    <div class="modal fade" id="promoModal" tabindex="-1" aria-labelledby="promoModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="promoModalLabel">Promo</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="text-center mb-3">
              <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80" alt="Promo Bulan Ini" class="img-fluid rounded mb-2" style="max-width: 350px;">
              <h5 class="fw-bold mt-2">Diskon 20% Tiket Semua Rute!</h5>
              <p class="mb-1">Nikmati perjalanan hemat ke seluruh Indonesia. Berlaku hingga <strong>31 Juli 2024</strong>.</p>
              <div class="input-group justify-content-center" style="max-width: 220px; margin: 0 auto;">
                <input type="text" class="form-control text-center" value="HEMAT20" id="promoCode" readonly>
                <button class="btn btn-primary" onclick="navigator.clipboard.writeText('HEMAT20')">Salin</button>
              </div>
              <small class="text-muted">Gunakan kode promo di atas saat checkout.</small>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal Mitra -->
    <div class="modal fade" id="mitraModal" tabindex="-1" aria-labelledby="mitraModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="mitraModalLabel">Mitra Kami</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <p><strong>TravelSkuy bekerja sama dengan berbagai operator bus terpercaya di seluruh Indonesia.</strong></p>
            <p>Kami berkomitmen untuk memberikan layanan terbaik melalui kemitraan dengan perusahaan transportasi yang berpengalaman, profesional, dan selalu mengutamakan kenyamanan serta keselamatan penumpang.</p>
            <p>Jika Anda ingin menjadi mitra kami, silakan hubungi:<br>
            Email: <a href="mailto:mitra@travelskuy.com">mitra@travelskuy.com</a><br>
            Telepon: 0800-1234-5678</p>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal Blog -->
    <div class="modal fade" id="blogModal" tabindex="-1" aria-labelledby="blogModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="blogModalLabel">Blog TravelSkuy</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <p>Temukan inspirasi perjalanan, tips hemat, review destinasi, dan cerita seru seputar dunia transportasi di blog kami.</p>
            <ul>
              <li>5 Tips Nyaman Naik Bus Antar Kota</li>
              <li>Destinasi Wisata Favorit di Pulau Jawa</li>
              <li>Cara Memilih Kursi Bus yang Tepat</li>
            </ul>
            <p>Kunjungi blog kami secara rutin untuk update informasi dan promo menarik lainnya!</p>
          </div>
        </div>
      </div>
    </div>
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