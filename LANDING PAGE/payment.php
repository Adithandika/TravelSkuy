<?php
session_start();
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
    header('Location: index.php');
    exit;
}

// Ambil data order
$query = "SELECT * FROM orders WHERE id = :id AND user_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $order_id);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    header('Location: index.php');
    exit;
}

$ewallets = [
    ['code' => 'dana', 'name' => 'DANA', 'logo' => '../uploads/dana-e-wallet-app-seeklogo.png', 'detail' => '082373307862'],
    ['code' => 'gopay', 'name' => 'GoPay', 'logo' => '../uploads/gopay-seeklogo.png', 'detail' => '082373307862'],
    ['code' => 'ovo', 'name' => 'OVO', 'logo' => '../uploads/ovo-e-wallet-seeklogo.png', 'detail' => '082373307862'],
    ['code' => 'shopeepay', 'name' => 'ShopeePay', 'logo' => '../uploads/shopee-pay-seeklogo.png', 'detail' => '082373307862'],
    ['code' => 'qris', 'name' => 'QRIS', 'logo' => '../uploads/quick-response-code-indonesia-standard-qris-seeklogo.png', 'detail' => 'QR-123456'],
];
$banks = [
    ['code' => 'bca', 'name' => 'BCA', 'logo' => '../uploads/bca-bank-seeklogo.png', 'detail' => '082373307862'],
    ['code' => 'bri', 'name' => 'BRI', 'logo' => '../uploads/bank-rakyat-indonesia-seeklogo.png', 'detail' => '082373307862'],
    ['code' => 'bni', 'name' => 'BNI', 'logo' => '../uploads/bank-bni-seeklogo.png', 'detail' => '082373307862'],
    ['code' => 'mandiri', 'name' => 'Mandiri', 'logo' => '../uploads/bank-mandiri-seeklogo.png', 'detail' => '082373307862'],
];
$credits = [
    ['code' => 'credit', 'name' => 'Kartu Kredit', 'logo' => '../uploads/visa-seeklogo.png', 'detail' => 'Visa/MasterCard'],
];

$selected_method = $_POST['payment_method'] ?? '';
$show_payment_detail = false;
$payment_detail = null;

$auto_show = isset($_GET['auto_show']) && $_GET['auto_show'] == '1';
if ($auto_show && !empty($order['payment_method'])) {
    $all_methods = array_merge($ewallets, $banks, $credits);
    foreach ($all_methods as $method) {
        if ($method['code'] === $order['payment_method']) {
            $payment_detail = $method;
            $show_payment_detail = true;
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selected_method) {
    // Simpan metode pembayaran ke database
    $update = $db->prepare("UPDATE orders SET payment_method = :payment_method WHERE id = :id AND user_id = :user_id");
    $update->bindParam(':payment_method', $selected_method);
    $update->bindParam(':id', $order_id);
    $update->bindParam(':user_id', $_SESSION['user_id']);
    $update->execute();
    // Cari detail metode pembayaran yang dipilih
    $all_methods = array_merge($ewallets, $banks, $credits);
    foreach ($all_methods as $method) {
        if ($method['code'] === $selected_method) {
            $payment_detail = $method;
            break;
        }
    }
    $show_payment_detail = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - TravelSkuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../CSS/styles.css">
    <style>
    .payment-method-list {
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
    }
    .payment-method-card {
      flex: 1 1 220px;
      min-width: 220px;
      max-width: 320px;
      background: #fff;
      border: 2px solid #e0e6ed;
      border-radius: 12px;
      padding: 18px 16px;
      display: flex;
      align-items: center;
      cursor: pointer;
      transition: border-color 0.2s, box-shadow 0.2s;
      position: relative;
    }
    .payment-method-card input[type=radio] {
      accent-color: #0d6efd;
      margin-right: 14px;
      margin-left: 0;
    }
    .payment-method-card.selected,
    .payment-method-card:hover {
      border-color: #0d6efd;
      box-shadow: 0 2px 12px rgba(13,110,253,0.08);
    }
    .payment-method-card img {
      width: 38px;
      height: 38px;
      object-fit: contain;
      margin-right: 14px;
    }
    .payment-method-card .method-name {
      font-weight: 600;
      color: #222;
    }
    .payment-method-card .method-detail {
      font-size: 13px;
      color: #6c757d;
      margin-top: 2px;
    }
    @media (max-width: 600px) {
      .payment-method-list { flex-direction: column; }
      .payment-method-card { min-width: 0; }
    }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>
<section class="page-header text-white bg-primary">
    <div class="container">
        <h1 class="display-4 fw-bold">Pembayaran</h1>
        <p class="lead">Pilih metode pembayaran yang Anda inginkan</p>
    </div>
</section>
<section class="py-5">
    <div class="container">
        <?php if ($show_payment_detail && $payment_detail): ?>
            <div class="text-center mb-4">
                <h3 class="fw-bold mb-3">Instruksi Pembayaran</h3>
                <div class="card p-4 mx-auto" style="max-width:400px;">
                    <img src="<?= $payment_detail['logo'] ?>" alt="<?= $payment_detail['name'] ?>" class="mb-3 bank-logo" style="height:48px;">
                    <h5 class="fw-bold mb-2">Metode: <?= $payment_detail['name'] ?></h5>
                    <?php if (in_array($payment_detail['code'], ['dana','gopay','ovo','shopeepay','qris'])): ?>
                        <div class="mb-2">Nomor/ID: <span class="fw-bold"><?= $payment_detail['detail'] ?></span></div>
                        <div class="mb-3">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= urlencode($payment_detail['detail']) ?>" alt="QR Code" class="img-fluid rounded">
                        </div>
                        <div class="alert alert-info small">Scan QR code di atas atau transfer ke nomor/ID yang tertera sesuai aplikasi e-wallet Anda.</div>
                    <?php elseif (in_array($payment_detail['code'], ['bca','bri','bni','mandiri'])): ?>
                        <div class="mb-2">Nomor Rekening: <span class="fw-bold"><?= $payment_detail['detail'] ?></span></div>
                        <div class="alert alert-info small">Transfer ke nomor rekening di atas sesuai bank yang Anda pilih.</div>
                    <?php else: ?>
                        <div class="mb-2">Detail: <span class="fw-bold"><?= $payment_detail['detail'] ?></span></div>
                        <div class="alert alert-info small">Lanjutkan pembayaran sesuai instruksi kartu kredit Anda.</div>
                    <?php endif; ?>
                </div>
                <a href="jadwal.php" class="btn btn-secondary mt-4"><i class="bi bi-search"></i> Kembali ke Jadwal</a>
                <a href="history.php" class="btn btn-outline-primary mt-4"><i class="bi bi-clock-history"></i> Cek Status Pembayaran</a>
            </div>
        <?php else: ?>
        <form method="POST" class="mb-4">
            <div class="row justify-content-center">
                <div class="col-12 mb-4">
                    <h4 class="fw-bold mb-3">E-Wallet</h4>
                    <div class="payment-method-list">
                        <?php foreach ($ewallets as $method): ?>
                        <label class="payment-method-card<?= ($selected_method == $method['code']) ? ' selected' : '' ?>">
                            <input type="radio" name="payment_method" value="<?= $method['code'] ?>" class="form-check-input me-2" <?= ($selected_method == $method['code']) ? 'checked' : '' ?> required>
                            <img src="<?= $method['logo'] ?>" alt="<?= $method['name'] ?>">
                            <div>
                                <div class="method-name"><?= $method['name'] ?></div>
                                <div class="method-detail">ID/No: <?= $method['detail'] ?></div>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-12 mb-4">
                    <h4 class="fw-bold mb-3">Transfer Bank</h4>
                    <div class="payment-method-list">
                        <?php foreach ($banks as $method): ?>
                        <label class="payment-method-card<?= ($selected_method == $method['code']) ? ' selected' : '' ?>">
                            <input type="radio" name="payment_method" value="<?= $method['code'] ?>" class="form-check-input me-2" <?= ($selected_method == $method['code']) ? 'checked' : '' ?> required>
                            <img src="<?= $method['logo'] ?>" alt="<?= $method['name'] ?>">
                            <div>
                                <div class="method-name"><?= $method['name'] ?> Virtual Account</div>
                                <div class="method-detail">No. Rekening: <?= $method['detail'] ?></div>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-12 mb-4">
                    <h4 class="fw-bold mb-3">Kartu Kredit</h4>
                    <div class="payment-method-list">
                        <?php foreach ($credits as $method): ?>
                        <label class="payment-method-card<?= ($selected_method == $method['code']) ? ' selected' : '' ?>">
                            <input type="radio" name="payment_method" value="<?= $method['code'] ?>" class="form-check-input me-2" <?= ($selected_method == $method['code']) ? 'checked' : '' ?> required>
                            <img src="<?= $method['logo'] ?>" alt="<?= $method['name'] ?>">
                            <div>
                                <div class="method-name"><?= $method['name'] ?></div>
                                <div class="method-detail">Detail: <?= $method['detail'] ?></div>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success btn-lg px-5">Konfirmasi Pembayaran</button>
            </div>
        </form>
        <?php endif; ?>
    </div>
</section>
<script>
document.querySelectorAll('.payment-method-card input[type=radio]').forEach(function(radio) {
  radio.addEventListener('change', function() {
    document.querySelectorAll('.payment-method-card').forEach(function(card) {
      card.classList.remove('selected');
    });
    this.closest('.payment-method-card').classList.add('selected');
  });
});
</script>
</body>
</html> 