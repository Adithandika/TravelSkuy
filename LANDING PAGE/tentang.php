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
    <title>Tentang Kami - TravelSkuy</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../CSS/styles.css">
    <style>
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

    <div class="main-content">
    <!-- Main Content -->
    <div class="container py-5 mt-5">
            <h1 class="fw-bold text-dark mb-4">Tentang TravelSkuy</h1>
        
        <!-- Company Overview -->
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4">Siapa Kami?</h3>
                            <p class="mb-4">TravelSkuy adalah platform pemesanan tiket bus online terpercaya di Indonesia. Didirikan pada tahun 2020, kami telah melayani ribuan penumpang dengan komitmen untuk memberikan pengalaman perjalanan yang aman, nyaman, dan terjangkau.</p>
                        <p>Dengan jaringan yang luas di seluruh Indonesia, kami bekerja sama dengan berbagai operator bus terkemuka untuk menyediakan pilihan perjalanan yang beragam sesuai kebutuhan Anda.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4">Visi & Misi</h3>
                        <div class="mb-4">
                            <h5 class="fw-semibold mb-3">Visi</h5>
                            <p>Menjadi platform pemesanan tiket bus online terpercaya dan terdepan di Indonesia yang menghubungkan penumpang dengan operator bus berkualitas.</p>
                        </div>
                        <div>
                            <h5 class="fw-semibold mb-3">Misi</h5>
                            <ul class="mb-0">
                                <li>Menyediakan layanan pemesanan tiket yang mudah, cepat, dan aman</li>
                                <li>Menjalin kerjasama dengan operator bus terpercaya</li>
                                <li>Memberikan pengalaman perjalanan yang nyaman dan terjangkau</li>
                                <li>Mengutamakan kepuasan dan keselamatan penumpang</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Features -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Aman & Terpercaya</h5>
                    <p class="text-muted">Armada terawat dengan sopir berpengalaman dan asuransi perjalanan</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Tepat Waktu</h5>
                    <p class="text-muted">Jadwal keberangkatan yang akurat dan dapat diandalkan</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Harga Terjangkau</h5>
                    <p class="text-muted">Tarif kompetitif dengan berbagai pilihan kelas perjalanan</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Customer Service 24/7</h5>
                    <p class="text-muted">Layanan pelanggan siap membantu Anda kapan saja</p>
                    </div>
                </div>
                </div>
            </div>
        </div>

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