<?php
session_start();

// Get current page name for navbar active state
$current_page = basename($_SERVER['PHP_SELF']);
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
if (!isset($_SESSION['user_id'])) {
    $_SESSION['login_notice'] = "Silakan login terlebih dahulu untuk memesan tiket.";
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
$cart_id = $_GET['cart_id'] ?? null;

if (!$cart_id) {
    header('Location: cart.php');
    exit;
}

// Fetch cart item and schedule details
$query = "
    SELECT 
        c.id as cart_id,
        c.quantity,
        s.id as schedule_id,
        s.available_seats,
        b.name as bus_name,
        r.price,
        o.name as operator_name
        -- In a real app, you would fetch the seat layout from the DB
    FROM cart c
    JOIN schedules s ON c.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN buses b ON s.bus_id = b.id
    JOIN operators o ON b.operator_id = o.id
    WHERE c.id = :cart_id AND c.user_id = :user_id
";
$stmt = $db->prepare($query);
$stmt->bindParam(':cart_id', $cart_id);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$cart_item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cart_item) {
    header('Location: cart.php');
    exit;
}

// Mock seat layout for now
$seat_layout = [
    'total_rows' => 10,
    'layout' => '2-2',
    'booked_seats' => ['1A', '2B', '5C'] // Example booked seats
];


// Handle seat selection submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_seats = $_POST['seats'] ?? [];
    $selected_count = count($selected_seats);

    if ($selected_count < 1) {
        $error = "Anda harus memilih minimal 1 kursi.";
    } else {
        $seats_str = implode(',', $selected_seats);
        // Update seats dan quantity di cart
        $update_query = "UPDATE cart SET seats = :seats, quantity = :quantity WHERE id = :cart_id AND user_id = :user_id";
        $update_stmt = $db->prepare($update_query);
        $update_stmt->bindParam(':seats', $seats_str);
        $update_stmt->bindParam(':quantity', $selected_count);
        $update_stmt->bindParam(':cart_id', $cart_id);
        $update_stmt->bindParam(':user_id', $user_id);
        $result = $update_stmt->execute();
        header('Location: cart.php');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kursi - <?php echo htmlspecialchars($cart_item['operator_name']); ?> - TravelSkuy</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/styles.css">
    <style>
        .seat {
            width: 40px;
            height: 40px;
            border-radius: 5px;
            border: 1px solid #ccc;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 14px;
            cursor: pointer;
            background-color: #f8f9fa;
        }
        .seat.selected {
            background-color: #198754;
            color: white;
            border-color: #198754;
        }
        .seat.booked {
            background-color: #dc3545;
            color: white;
            border-color: #dc3545;
            cursor: not-allowed;
        }
        .seat.gap {
            border: none;
            background-color: transparent;
            cursor: default;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <!-- Header Section -->
    <section class="page-header text-white">
        <div class="container">
            <h1 class="display-4 fw-bold">Pilih Kursi Anda</h1>
            <p class="lead">Pilih <?php echo $cart_item['quantity']; ?> kursi untuk perjalanan Anda.</p>
        </div>
    </section>

    <!-- Seat Selection Section -->
    <section class="py-5 bg-light-custom">
        <div class="container">
            <form method="POST">
                <div class="row">
                    <div class="col-lg-7">
                        <!-- Seat map generation based on $seat_layout -->
                        <div class="seat-map-container mb-4 text-center">
                            <h3 class="fw-bold mb-4">Peta Kursi Bus</h3>
                             <?php
                            $layout = explode('-', $seat_layout['layout']);
                            for ($row = 1; $row <= $seat_layout['total_rows']; $row++) {
                                echo '<div class="d-flex justify-content-center mb-2 gap-2">';
                                $seat_char_in_row = 'A';
                                for ($seat_group = 0; $seat_group < count($layout); $seat_group++) {
                                    for ($s = 0; $s < $layout[$seat_group]; $s++) {
                                        $seat_number = $row . $seat_char_in_row;
                                        $is_booked = in_array($seat_number, $seat_layout['booked_seats']);
                                        $booked_class = $is_booked ? 'booked' : '';
                                        $disabled = $is_booked ? 'disabled' : '';

                                        echo "<div class='seat $booked_class' data-seat-number='$seat_number'>$seat_number</div>";
                                        echo "<input type='checkbox' name='seats[]' value='$seat_number' class='d-none'>";
                                        $seat_char_in_row++;
                                    }
                                    if ($seat_group < count($layout) - 1) {
                                        echo "<div class='seat gap'></div>"; // Aisle
                                    }
                                }
                                echo '</div>';
                            }
                            ?>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <h3 class="fw-bold mb-4">Ringkasan Pesanan</h3>
                                <?php if (isset($error)): ?>
                                    <div class="alert alert-danger"><?php echo $error; ?></div>
                                <?php endif; ?>
                                <p>Anda harus memilih tepat <strong><?php echo $cart_item['quantity']; ?></strong> kursi.</p>
                                
                                <div class="mb-3">
                                    <strong>Kursi Dipilih:</strong>
                                    <p id="selected-seats-display" class="fw-bold">Belum ada</p>
                                </div>
                                <div class="mb-4">
                                    <h4 class="fw-bold">Total Harga:</h4>
                                    <h3 id="total-price" class="fw-bold text-success">Rp <?php echo number_format($cart_item['price'] * $cart_item['quantity'], 0, ',', '.'); ?></h3>
                                </div>
                                <hr>
                                <button type="submit" class="btn btn-success-custom w-100 btn-lg">
                                    <i class="bi-check-circle me-2"></i>Konfirmasi Kursi
                                </button>
                                <a href="cart.php" class="btn btn-secondary w-100 mt-2">Kembali ke Keranjang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <footer class="footer-section">
        <div class="container text-center">
            <p class="mb-0">&copy; 2024 TravelSkuy. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const seatElements = document.querySelectorAll('.seat:not(.booked):not(.gap)');
        const selectedSeatsDisplay = document.getElementById('selected-seats-display');
        let selectedSeats = [];

        seatElements.forEach(seat => {
            seat.addEventListener('click', () => {
                const seatNumber = seat.dataset.seatNumber;
                const checkbox = document.querySelector(`input[type="checkbox"][value="${seatNumber}"]`);
                if (seat.classList.contains('booked')) return;
                if (seat.classList.contains('selected')) {
                    seat.classList.remove('selected');
                    checkbox.checked = false;
                    selectedSeats = selectedSeats.filter(s => s !== seatNumber);
                } else {
                    seat.classList.add('selected');
                    checkbox.checked = true;
                    selectedSeats.push(seatNumber);
                }
                updateSummary();
            });
        });

        function updateSummary() {
            selectedSeatsDisplay.textContent = selectedSeats.length > 0 ? selectedSeats.join(', ') : 'Belum ada';
        }

        // Inisialisasi ulang checked pada reload (jika ada)
        document.querySelectorAll('input[type="checkbox"][name="seats[]"]').forEach(cb => {
            if (cb.checked && !selectedSeats.includes(cb.value)) {
                selectedSeats.push(cb.value);
            }
        });
        updateSummary();
    });
    </script>
</body>
</html> 