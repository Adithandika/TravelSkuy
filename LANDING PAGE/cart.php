<?php
// Start PHP session if needed
session_start();

// Get current page name for navbar active state
$current_page = basename($_SERVER['PHP_SELF']);

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// For simplicity, we'll assume user_id is 1. In a real app, you would get this from the session.
if (!isset($_SESSION['user_id'])) {
    $_SESSION['login_notice'] = "Silakan login terlebih dahulu untuk memesan tiket.";
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];

// Fungsi untuk menghitung jumlah item di keranjang
function updateCartCount($db, $user_id) {
    $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $_SESSION['cart_count'] = (isset($result['total']) && $result['total']) ? (int)$result['total'] : 0;
}

// Handle cart actions from forms
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $schedule_id = $_POST['schedule_id'] ?? null;
    $cart_id = $_POST['cart_id'] ?? null;
    $quantity = $_POST['quantity'] ?? null;

    switch ($_POST['action']) {
        case 'add':
            // Add or update item in cart
            $query = "INSERT INTO cart (user_id, schedule_id, quantity) VALUES (:user_id, :schedule_id, 1)
                      ON DUPLICATE KEY UPDATE quantity = quantity + 1";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':schedule_id', $schedule_id);
            $stmt->execute();
            break;
        
        case 'update':
            // Update quantity
            if ($quantity > 0) {
                $query = "UPDATE cart SET quantity = :quantity, seats = NULL WHERE id = :cart_id AND user_id = :user_id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':quantity', $quantity);
                $stmt->bindParam(':cart_id', $cart_id);
                $stmt->bindParam(':user_id', $user_id);
                $stmt->execute();
            } else {
                // If quantity is 0 or less, remove it
                $query = "DELETE FROM cart WHERE id = :cart_id AND user_id = :user_id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':cart_id', $cart_id);
                $stmt->bindParam(':user_id', $user_id);
                $stmt->execute();
            }
            break;

        case 'remove':
            $query = "DELETE FROM cart WHERE id = :cart_id AND user_id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':cart_id', $cart_id);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            break;

        case 'clear':
            $query = "DELETE FROM cart WHERE user_id = :user_id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->execute();
            break;
    }
    // Update cart count in session
    updateCartCount($db, $user_id);
    // Redirect to the cart page to see the changes
    header('Location: cart.php');
    exit;
}

// Fetch cart items from database
$query = "
    SELECT 
        c.id as cart_id,
        c.quantity,
        c.seats,
        s.id as schedule_id,
        r.departure_city,
        r.arrival_city,
        r.price,
        o.name as operator_name,
        b.class as bus_class
    FROM cart c
    JOIN schedules s ON c.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN buses b ON s.bus_id = b.id
    JOIN operators o ON b.operator_id = o.id
    WHERE c.user_id = :user_id
    ORDER BY c.added_at DESC
";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Update cart count in session (GET request)
updateCartCount($db, $user_id);

// Calculate totals and check if checkout is ready
$subtotal = 0;
$all_seats_selected = !empty($cart_items); // Start with true if cart is not empty

foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
    
    // More explicit check for empty seats
    if (empty($item['seats']) || $item['seats'] === null || $item['seats'] === '' || trim($item['seats']) === '') {
        $all_seats_selected = false; // Set to false if any item is missing seat selection
    }
}

$tax = $subtotal * 0.11;
$total = $subtotal + $tax;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - TravelSkuy</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../CSS/styles.css">
    <style>
        html, body { height: 100%; }
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .main-content { flex: 1 0 auto; }
        .footer-section { flex-shrink: 0; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="main-content">
    <!-- Header Section -->
    <section class="page-header text-white">
        <div class="container">
            <h1 class="display-4 fw-bold">Keranjang Belanja</h1>
        </div>
    </section>

    <!-- Cart Section -->
    <section class="py-5">
        <div class="container">
            <?php if (empty($cart_items)): ?>
            <div class="text-center py-5">
                <i class="bi bi-cart3 display-1 text-muted mb-3"></i>
                <h3 class="fw-bold mb-3">Keranjang Kosong</h3>
                <p class="text-muted mb-4">Anda belum menambahkan tiket ke keranjang.</p>
                <a href="jadwal.php" class="btn btn-primary-custom">Lihat Jadwal</a>
            </div>
            <?php else: ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h3 class="fw-bold mb-0">Tiket dalam Keranjang</h3>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="clear">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash me-2"></i>Kosongkan Keranjang
                                    </button>
                                </form>
                            </div>
                            
                            <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item mb-4 pb-4 border-bottom">
                                <div class="row align-items-center">
                                    <div class="col-md-7">
                                        <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($item['departure_city']); ?> → <?php echo htmlspecialchars($item['arrival_city']); ?></h5>
                                        <p class="text-muted mb-2">
                                            <i class="bi bi-bus-front me-2"></i><?php echo htmlspecialchars($item['operator_name']); ?> (<?php echo htmlspecialchars($item['bus_class']); ?>)
                                        </p>
                                        <?php if (!empty($item['seats'])): ?>
                                            <p class="mb-2"><i class="bi bi-person-check-fill text-success me-2"></i><strong>Kursi:</strong> <?php echo htmlspecialchars($item['seats']); ?></p>
                                        <?php else: ?>
                                            <p class="mb-2 text-warning"><i class="bi bi-exclamation-triangle-fill me-2"></i>Kursi belum dipilih</p>
                                        <?php endif; ?>
                                        <a href="book_seat.php?cart_id=<?php echo $item['cart_id']; ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-person-video2 me-2"></i><?php echo empty($item['seats']) ? 'Pilih Kursi' : 'Ubah Kursi'; ?>
                                        </a>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="d-flex justify-content-end align-items-center">
                                            <form action="cart.php" method="POST" class="d-flex align-items-center me-3">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                <input type="hidden" name="quantity" value="<?php echo $item['quantity'] - 1; ?>">
                                                <button type="submit" class="btn btn-outline-secondary btn-sm">-</button>
                                            </form>
                                            <span class="mx-2 fw-bold"><?php echo $item['quantity']; ?></span>
                                            <form action="cart.php" method="POST" class="d-flex align-items-center me-3">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                <input type="hidden" name="quantity" value="<?php echo $item['quantity'] + 1; ?>">
                                                <button type="submit" class="btn btn-outline-secondary btn-sm">+</button>
                                            </form>
                                            <form action="cart.php" method="POST">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                        <div class="text-end mt-2">
                                            <div class="text-muted">@ Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                                            <div class="fw-bold">Total: Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="fw-bold mb-4">Ringkasan Pesanan</h3>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Pajak (11%)</span>
                                <span>Rp <?php echo number_format($tax, 0, ',', '.'); ?></span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold text-primary">Rp <?php echo number_format($total, 0, ',', '.'); ?></span>
                            </div>
                            
                            <?php if ($all_seats_selected): ?>
                                <a href="checkout.php" class="btn btn-primary w-100">Lanjut ke Pembayaran</a>
                            <?php else: ?>
                                <button class="btn btn-primary w-100" disabled>Lanjut ke Pembayaran</button>
                                <p class="text-danger small mt-2 text-center">Silakan pilih kursi untuk semua tiket Anda sebelum melanjutkan.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    </div>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2025 TravelSkuy. Semua hak cipta dilindungi.</p>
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