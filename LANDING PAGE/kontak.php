<?php
// Start PHP session if needed
session_start();

// Get current page name for navbar active state
$current_page = basename($_SERVER['PHP_SELF']);

// Initialize variables for form submission
$name = $email = $subject = $message = '';
$errors = [];
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate form data
    if (empty($name)) {
        $errors['name'] = 'Nama harus diisi';
    }
    if (empty($email)) {
        $errors['email'] = 'Email harus diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid';
    }
    if (empty($subject)) {
        $errors['subject'] = 'Subjek harus diisi';
    }
    if (empty($message)) {
        $errors['message'] = 'Pesan harus diisi';
    }

    // If no errors, process the form
    if (empty($errors)) {
        // Here you would typically send an email or save to database
        // For now, we'll just set success to true
        $success = true;
        
        // Clear form data
        $name = $email = $subject = $message = '';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - TravelSkuy</title>
    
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

    <!-- Main Content -->
    <div class="container py-5 mt-5">
        <h1 class="fw-bold text-dark mb-4">Hubungi Kami</h1>
        
        <div class="row g-4">
            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4">Informasi Kontak</h3>
                        
                        <div class="d-flex align-items-center mb-4">
                            <div class="contact-icon me-3">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-1">Alamat</h5>
                                <p class="mb-0">Jl. Sudirman No. 123<br>Jakarta Pusat, 10220</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-4">
                            <div class="contact-icon me-3">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-1">Telepon</h5>
                                <p class="mb-0">+62 21 1234 5678</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-4">
                            <div class="contact-icon me-3">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-1">Email</h5>
                                <p class="mb-0">info@travelskuy.com</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center">
                            <div class="contact-icon me-3">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div>
                                <h5 class="fw-semibold mb-1">Jam Operasional</h5>
                                <p class="mb-0">
                                    Senin - Jumat: 08:00 - 20:00<br>
                                    Sabtu: 09:00 - 17:00<br>
                                    Minggu: 10:00 - 16:00</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                
                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body p-4">
                            <h3 class="fw-bold mb-4">Kirim Pesan</h3>
                            
                            <?php if ($success): ?>
                            <div class="alert alert-success" role="alert">
                                Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.
                            </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                                               id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                                        <?php if (isset($errors['name'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                               id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                                        <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="subject" class="form-label">Subjek</label>
                                        <input type="text" class="form-control <?php echo isset($errors['subject']) ? 'is-invalid' : ''; ?>" 
                                               id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>" required>
                                        <?php if (isset($errors['subject'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['subject']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label for="message" class="form-label">Pesan</label>
                                        <textarea class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>" 
                                                  id="message" name="message" rows="5" required><?php echo htmlspecialchars($message); ?></textarea>
                                        <?php if (isset($errors['message'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['message']; ?></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-5 bg-light-custom">
        <div class="container">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.666667!2d106.666667!3d-6.166667!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTAnMDAuMCJTIDEwNsKwNDAnMDAuMCJF!5e0!3m2!1sen!2sid!4v1234567890" 
                            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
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