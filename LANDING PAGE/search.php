<?php
session_start();

// Get current page name for navbar active state
$current_page = basename($_SERVER['PHP_SELF']);
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Initialize variables
$search_results = [];
$error_message = '';
$success_message = '';
$search_performed = false;

// Handle search form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search_performed = true;
    
    // Get form data and sanitize
    $kotaAsal = trim($_POST['kotaAsal'] ?? '');
    $kotaTujuan = trim($_POST['kotaTujuan'] ?? '');
    $tanggalBerangkat = trim($_POST['tanggalBerangkat'] ?? '');
    $jumlahPenumpang = (int)($_POST['jumlahPenumpang'] ?? 1);
    
    // Validate required fields
    if (empty($kotaAsal) || $kotaAsal === 'Pilih Kota Asal') {
        $error_message = 'Silakan pilih kota asal.';
    } elseif (empty($kotaTujuan) || $kotaTujuan === 'Pilih Kota Tujuan') {
        $error_message = 'Silakan pilih kota tujuan.';
    } elseif (empty($tanggalBerangkat)) {
        $error_message = 'Silakan pilih tanggal berangkat.';
    } elseif ($kotaAsal === $kotaTujuan) {
        $error_message = 'Kota asal dan tujuan tidak boleh sama.';
    } else {
        try {
            // Build the search query
            $query = "
                SELECT 
                    s.id as schedule_id,
                    s.departure_time,
                    s.arrival_time,
                    s.available_seats,
                    b.name as bus_name,
                    b.plate_number,
                    b.class as bus_class,
                    b.facilities,
                    o.name as operator_name,
                    o.phone as operator_phone,
                    r.departure_city,
                    r.arrival_city,
                    r.price,
                    r.duration,
                    r.distance
                FROM schedules s
                JOIN buses b ON s.bus_id = b.id
                JOIN operators o ON b.operator_id = o.id
                JOIN routes r ON s.route_id = r.id
                WHERE s.status = 'scheduled'
                AND b.status = 'active'
                AND r.status = 'active'
            ";
            
            $params = [];
            
            // Add departure city filter
            if (!empty($kotaAsal)) {
                $query .= " AND LOWER(r.departure_city) = LOWER(:kota_asal)";
                $params[':kota_asal'] = $kotaAsal;
            }
            
            // Add arrival city filter
            if (!empty($kotaTujuan)) {
                $query .= " AND LOWER(r.arrival_city) = LOWER(:kota_tujuan)";
                $params[':kota_tujuan'] = $kotaTujuan;
            }
            
            // Add date filter
            if (!empty($tanggalBerangkat)) {
                $query .= " AND DATE(s.departure_time) = :tanggal_berangkat";
                $params[':tanggal_berangkat'] = $tanggalBerangkat;
            }
            
            // Add passenger count filter
            if ($jumlahPenumpang > 0) {
                $query .= " AND s.available_seats >= :jumlah_penumpang";
                $params[':jumlah_penumpang'] = $jumlahPenumpang;
            }
            
            // Order by departure time
            $query .= " ORDER BY s.departure_time ASC";
            
            // Prepare and execute the query
            $stmt = $db->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            
            $search_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($search_results)) {
                $success_message = 'Tidak ada jadwal bus yang tersedia untuk kriteria pencarian Anda. Silakan coba dengan tanggal atau rute yang berbeda.';
            }
            
        } catch (PDOException $e) {
            $error_message = 'Terjadi kesalahan dalam pencarian: ' . $e->getMessage();
        }
    }
}

// Helper function to format duration
function formatDuration($minutes) {
    $hours = floor($minutes / 60);
    $mins = $minutes % 60;
    if ($hours > 0 && $mins > 0) {
        return "{$hours} jam {$mins} menit";
    } elseif ($hours > 0) {
        return "{$hours} jam";
    } else {
        return "{$mins} menit";
    }
}

// Helper function to format price
function formatPrice($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

// Helper function to get class badge color
function getClassBadgeColor($class) {
    switch (strtolower($class)) {
        case 'eksekutif':
            return 'bg-primary';
        case 'bisnis':
            return 'bg-success';
        case 'ekonomi':
            return 'bg-secondary';
        default:
            return 'bg-info';
    }
}

// Helper function to get facilities icons
function getFacilityIcon($facility) {
    $facility_lower = strtolower($facility);
    if (strpos($facility_lower, 'wifi') !== false) {
        return 'wifi';
    } elseif (strpos($facility_lower, 'ac') !== false) {
        return 'snow';
    } elseif (strpos($facility_lower, 'toilet') !== false) {
        return 'house';
    } elseif (strpos($facility_lower, 'tv') !== false || strpos($facility_lower, 'entertainment') !== false) {
        return 'tv';
    } elseif (strpos($facility_lower, 'reclining') !== false) {
        return 'arrow-up-circle';
    } elseif (strpos($facility_lower, 'snack') !== false || strpos($facility_lower, 'meal') !== false) {
        return 'cup-hot';
    } else {
        return 'check-circle';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian Tiket - TravelSkuy</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../CSS/styles.css">
    <style>
        .search-results {
            margin-top: 100px;
        }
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
            color: #fff !important;
            font-size: 0.95rem;
            border-radius: 8px;
            padding: 0.35em 0.9em;
            margin-bottom: 0.7rem;
            margin-left: 0.5rem;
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
        .facility-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        .facility-icon {
            width: 24px;
            height: 24px;
            background: #e3f0fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.5rem;
            color: #1976d2;
        }
        .search-summary {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .no-results {
            text-align: center;
            padding: 3rem 1rem;
        }
        .no-results i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <!-- Search Results Section -->
    <section class="search-results py-5">
        <div class="container">
            <!-- Search Summary -->
            <?php if ($search_performed): ?>
            <div class="search-summary">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="fw-bold mb-2">
                            <i class="bi bi-search me-2"></i>Hasil Pencarian
                        </h4>
                        <p class="mb-0 text-muted">
                            <?php if (!empty($kotaAsal) && !empty($kotaTujuan)): ?>
                                <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars(ucfirst($kotaAsal)); ?> 
                                <i class="bi bi-arrow-right mx-2"></i>
                                <i class="bi bi-geo me-1"></i><?php echo htmlspecialchars(ucfirst($kotaTujuan)); ?>
                            <?php endif; ?>
                            <?php if (!empty($tanggalBerangkat)): ?>
                                <span class="ms-3">
                                    <i class="bi bi-calendar me-1"></i>
                                    <?php echo date('d F Y', strtotime($tanggalBerangkat)); ?>
                                </span>
                            <?php endif; ?>
                            <?php if ($jumlahPenumpang > 0): ?>
                                <span class="ms-3">
                                    <i class="bi bi-people me-1"></i>
                                    <?php echo $jumlahPenumpang; ?> Penumpang
                                </span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="index.php" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left me-2"></i>Cari lagi
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Error Messages -->
            <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Success Messages -->
            <?php if (!empty($success_message)): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle me-2"></i>
                <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Search Results -->
            <?php if (!empty($search_results)): ?>
            <div class="row">
                <div class="col-12">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-bus-front me-2"></i>
                        Ditemukan <?php echo count($search_results); ?> jadwal bus
                    </h5>
                </div>
            </div>
            
            <?php foreach ($search_results as $schedule): ?>
            <div class="card bus-card">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <!-- Bus Info -->
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center mb-2">
                                <div class="bus-operator">
                                    <i class="bi bi-bus-front me-2"></i>
                                    <?php echo htmlspecialchars($schedule['operator_name']); ?>
                                </div>
                                <span class="badge bus-class-badge <?php echo getClassBadgeColor($schedule['bus_class']); ?>">
                                    <?php echo htmlspecialchars(ucfirst($schedule['bus_class'])); ?>
                                </span>
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-tag me-1"></i>
                                <?php echo htmlspecialchars($schedule['bus_name']); ?>
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-upc-scan me-1"></i>
                                <?php echo htmlspecialchars($schedule['plate_number']); ?>
                            </div>
                        </div>

                        <!-- Time Info -->
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="text-center">
                                <div class="time-display"><?php echo date('H:i', strtotime($schedule['departure_time'])); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($schedule['departure_city']); ?></small>
                                <div class="duration-display mt-2">
                                    <i class="bi bi-clock me-1"></i>
                                    <?php echo formatDuration($schedule['duration']); ?>
                                </div>
                                <div class="time-display mt-2"><?php echo date('H:i', strtotime($schedule['arrival_time'])); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($schedule['arrival_city']); ?></small>
                            </div>
                        </div>

                        <!-- Facilities -->
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <?php 
                            $facilities = explode(', ', $schedule['facilities']);
                            $facilities = array_slice($facilities, 0, 4); // Show only first 4 facilities
                            ?>
                            <div class="row g-2">
                                <?php foreach ($facilities as $facility): ?>
                                <div class="col-6">
                                    <div class="facility-item">
                                        <div class="facility-icon">
                                            <i class="bi bi-<?php echo getFacilityIcon($facility); ?>"></i>
                                        </div>
                                        <?php echo htmlspecialchars(trim($facility)); ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Seats & Price -->
                        <div class="col-lg-3 col-md-6 text-center">
                            <div class="mb-2">
                                <div class="text-muted small">Sisa Kursi</div>
                                <div class="fw-bold <?php echo $schedule['available_seats'] > 5 ? 'text-success' : 'text-warning'; ?> fs-4">
                                    <?php echo $schedule['available_seats']; ?>
                                </div>
                            </div>
                            <div class="price-display">
                                <?php echo formatPrice($schedule['price']); ?>
                            </div>
                            <div class="text-muted small mb-3">
                                per orang
                            </div>
                            <a href="book_seat.php?schedule_id=<?php echo $schedule['schedule_id']; ?>" 
                               class="btn btn-success-custom w-100">
                                <i class="bi bi-ticket me-2"></i>Pilih Kursi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php elseif ($search_performed && empty($error_message)): ?>
            <!-- No Results -->
            <div class="no-results">
                <i class="bi bi-search"></i>
                <h4 class="fw-bold mb-3">Tidak Ada Jadwal Tersedia</h4>
                <p class="text-muted mb-4">
                    Maaf, tidak ada jadwal bus yang sesuai dengan kriteria pencarian Anda.<br>
                    Silakan coba dengan tanggal atau rute yang berbeda.
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="index.php" class="btn btn-primary">
                        <i class="bi bi-search me-2"></i>Cari Lagi
                    </a>
                    <a href="jadwal.php" class="btn btn-outline-primary">
                        <i class="bi bi-calendar me-2"></i>Lihat Semua Jadwal
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-section py-5">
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
                        <li class="mb-2"><a href="#" class="footer-link">Mitra</a></li>
                        <li class="mb-2"><a href="#" class="footer-link">Blog</a></li>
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
                    <a href="#" class="footer-link me-3">Syarat & Ketentuan</a>
                    <a href="#" class="footer-link">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 