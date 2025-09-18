<?php
session_start();
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Ambil data pesanan dari keranjang (cart)
$user_id = $_SESSION['user_id'];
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

// Inisialisasi variabel form
$title = $_POST['title'] ?? '';
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    if (empty($title)) $errors['title'] = 'Title wajib dipilih';
    if (empty($name)) $errors['name'] = 'Nama lengkap harus diisi';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email tidak valid';
    if (empty($phone)) $errors['phone'] = 'Nomor handphone harus diisi';
    if (empty($errors)) {
        // Simpan data ke session untuk proses selanjutnya
        $_SESSION['checkout_title'] = $title;
        $_SESSION['checkout_name'] = $name;
        $_SESSION['checkout_email'] = $email;
        $_SESSION['checkout_phone'] = $phone;
        header('Location: review_order.php');
        exit;
    }
}

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = $subtotal * 0.11;
$total = $subtotal + $tax;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - TravelSkuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/styles.css">
    <style>
        .stepper {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .stepper .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #9ca3af;
            font-weight: 500;
        }
        .stepper .step.active {
            color: var(--primary-color, #1e40af);
            font-weight: 700;
        }
        .stepper .circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .stepper .step.active .circle {
            background: var(--primary-color, #1e40af);
            color: #fff;
        }
        .order-summary {
            background: #f8fafc;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 2rem 1.5rem;
        }
        .order-summary h5 {
            color: var(--primary-color, #1e40af);
            font-weight: 700;
        }
        .order-summary .timeline {
            border-left: 2px solid #1e40af22;
            margin-left: 1rem;
            padding-left: 1.5rem;
        }
        .order-summary .timeline-point {
            position: relative;
            margin-bottom: 2rem;
        }
        .order-summary .timeline-point:last-child {
            margin-bottom: 0;
        }
        .order-summary .timeline-point::before {
            content: '';
            position: absolute;
            left: -1.6rem;
            top: 0.2rem;
            width: 14px;
            height: 14px;
            background: var(--primary-color, #1e40af);
            border-radius: 50%;
            border: 2px solid #fff;
            z-index: 1;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-5">
    
    </div>
    <div class="row g-4">
        <!-- Form Data Pemesan -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Data Pemesan</h4>
                    <form method="POST" autocomplete="off">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                            <select name="title" id="title" class="form-select <?php echo isset($errors['title']) ? 'is-invalid' : ''; ?>" required>
                                <option value="">Pilih</option>
                                <option value="Tuan" <?php echo ($title == 'Tuan') ? 'selected' : ''; ?>>Tuan</option>
                                <option value="Nyonya" <?php echo ($title == 'Nyonya') ? 'selected' : ''; ?>>Nyonya</option>
                                <option value="Nona" <?php echo ($title == 'Nona') ? 'selected' : ''; ?>>Nona</option>
                            </select>
                            <?php if (isset($errors['title'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['title']; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                            <div class="form-text">(tanpa gelar dan tanda baca)</div>
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">No. Handphone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
                            <div class="form-text">Contoh: +62812345678, untuk Kode Negara (+62) dan No. Handphone 0812345678</div>
                            <?php if (isset($errors['phone'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['phone']; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                            <div class="form-text">Contoh: email@example.com</div>
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-lg px-5">Simpan & Lanjutkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Ringkasan Pesanan -->
        <div class="col-lg-5">
            <div class="order-summary">
                <h5 class="mb-3"><i class="bi bi-bus-front me-2"></i>Ringkasan Pesanan</h5>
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
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span>Jumlah Tiket</span>
                    <span><?php echo htmlspecialchars($item['quantity']); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Harga per Tiket</span>
                    <span>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></span>
                </div>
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
    </div>
</div>
</body>
</html> 