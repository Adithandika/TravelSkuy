<?php
// Pastikan session sudah dimulai sebelum include file ini
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Dapatkan nama halaman saat ini untuk menandai menu aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <i class="bi bi-bus-front-fill me-2"></i>
            TravelSkuy
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'jadwal.php') ? 'active' : ''; ?>" href="jadwal.php">Jadwal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'rute.php') ? 'active' : ''; ?>" href="rute.php">Rute</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'tentang.php') ? 'active' : ''; ?>" href="tentang.php">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'kontak.php') ? 'active' : ''; ?>" href="kontak.php">Kontak</a>
                </li>
            </ul>
            <div class="d-flex gap-2 align-items-center">
                <?php if (isset($_SESSION['user_id']) && $current_page !== 'profile.php'): ?>
                    <a href="cart.php" class="btn btn-outline-light btn-sm position-relative cart-btn-custom">
                        <i class="bi bi-bag"></i>
                        <?php if (isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge-custom">
                                <?= $_SESSION['cart_count'] ?>
                            </span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php
                    // Ambil foto profil user dari database
                    require_once '../config/database.php';
                    $database = new Database();
                    $db = $database->getConnection();
                    $stmt = $db->prepare('SELECT profile_picture, first_name, last_name FROM users WHERE id = :id');
                    $stmt->bindParam(':id', $_SESSION['user_id']);
                    $stmt->execute();
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                    $profile_pic = $user && $user['profile_picture'] ? '../' . htmlspecialchars($user['profile_picture']) : 'https://ui-avatars.com/api/?name=' . urlencode($user['first_name'].' '.$user['last_name']);
                    ?>
                    <a href="profile.php" class="d-flex align-items-center ms-2 text-decoration-none">
                        <img src="<?php echo $profile_pic; ?>" alt="Foto Profil" class="rounded-circle" width="36" height="36" style="object-fit:cover; border:2px solid #fff;">
                    </a>
                <?php else: ?>
                    <a href="login_user.php" class="btn btn-outline-light btn-sm">Masuk</a>
                    <a href="register.php" class="btn btn-light btn-sm text-primary">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav> 