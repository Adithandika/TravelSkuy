<?php
session_start();
// Check if user is logged in and is admin
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'admin') {
    header('Location: ../LANDING PAGE/login_admin.php');
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get admin user data
try {
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['admin_id']]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$admin) {
        $admin = [
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@example.com',
            'phone' => ''
        ];
    }
} catch(PDOException $e) {
    $admin = [
        'first_name' => 'Admin',
        'last_name' => 'User',
        'email' => 'admin@example.com',
        'phone' => ''
    ];
    $error_message = "Gagal mengambil data admin: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - TravelSkuy Admin</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../CSS/styles.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #1a1a1a;
            color: white;
            padding: 1rem;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.8);
            padding: 0.8rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
        }
        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255,255,255,.1);
        }
        .sidebar .nav-link.active {
            background: #0d6efd;
            color: white;
        }
        .sidebar .nav-link i {
            margin-right: 0.5rem;
        }
        .main-content {
            padding: 2rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="d-flex align-items-center mb-4">
                    <i class="bi bi-bus-front-fill fs-4 me-2"></i>
                    <h5 class="mb-0">TravelSkuy Admin</h5>
                </div>
                
                <nav class="nav flex-column">
                    <a class="nav-link" href="dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link" href="orders.php">
                        <i class="bi bi-cart3"></i> Pesanan
                    </a>
                    <a class="nav-link" href="buses.php">
                        <i class="bi bi-bus-front"></i> Bus
                    </a>
                    <a class="nav-link" href="routes.php">
                        <i class="bi bi-map"></i> Rute
                    </a>
                    <a class="nav-link" href="users.php">
                        <i class="bi bi-people"></i> Pengguna
                    </a>
                    <a class="nav-link" href="reports.php">
                        <i class="bi bi-file-earmark-text"></i> Laporan
                    </a>
                    <a class="nav-link active" href="settings.php">
                        <i class="bi bi-gear"></i> Pengaturan
                    </a>
                    <a class="nav-link text-danger" href="../LANDING PAGE/logout.php">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Pengaturan</h4>
                    <div class="d-flex align-items-center">
                        <span class="me-3"><?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Admin'; ?></span>
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode(isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Admin'); ?>&background=0D6EFD&color=fff" 
                             alt="Admin" class="rounded-circle" width="40">
                    </div>
                </div>
                
                <?php if(isset($error_message)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <!-- Settings Tabs -->
                <div class="card">
                    <div class="card-body">
                        <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" 
                                        data-bs-target="#profile" type="button" role="tab">
                                    Profil
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="password-tab" data-bs-toggle="tab" 
                                        data-bs-target="#password" type="button" role="tab">
                                    Password
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="notifications-tab" data-bs-toggle="tab" 
                                        data-bs-target="#notifications" type="button" role="tab">
                                    Notifikasi
                                </button>
                            </li>
                        </ul>
                        
                        <div class="tab-content" id="settingsTabsContent">
                            <!-- Profile Tab -->
                            <div class="tab-pane fade show active" id="profile" role="tabpanel">
                                <form id="profileForm">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Nama Depan</label>
                                            <input type="text" class="form-control" name="first_name" 
                                                   value="<?php echo $admin['first_name']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Nama Belakang</label>
                                            <input type="text" class="form-control" name="last_name" 
                                                   value="<?php echo $admin['last_name']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" name="email" 
                                                   value="<?php echo $admin['email']; ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Telepon</label>
                                            <input type="tel" class="form-control" name="phone" 
                                                   value="<?php echo $admin['phone']; ?>">
                                        </div>
                                        <div class="col-12">
                                            <button type="button" class="btn btn-primary" onclick="updateProfile()">Simpan Perubahan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Password Tab -->
                            <div class="tab-pane fade" id="password" role="tabpanel">
                                <form id="passwordForm">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Password Lama</label>
                                            <input type="password" class="form-control" name="current_password">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Password Baru</label>
                                            <input type="password" class="form-control" name="new_password">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Konfirmasi Password Baru</label>
                                            <input type="password" class="form-control" name="confirm_password">
                                        </div>
                                        <div class="col-12">
                                            <button type="button" class="btn btn-primary" onclick="changePassword()">Ubah Password</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Notifications Tab -->
                            <div class="tab-pane fade" id="notifications" role="tabpanel">
                                <form id="notificationsForm">
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                            <label class="form-check-label" for="emailNotifications">
                                                Notifikasi Email
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="orderNotifications" checked>
                                            <label class="form-check-label" for="orderNotifications">
                                                Notifikasi Pesanan Baru
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="systemNotifications" checked>
                                            <label class="form-check-label" for="systemNotifications">
                                                Notifikasi Sistem
                                            </label>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateProfile() {
            const form = document.getElementById('profileForm');
            const formData = new FormData(form);
            formData.append('action', 'update_profile');
            
            fetch('actions/settings_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memperbarui profil');
        });
        }

        function changePassword() {
            const form = document.getElementById('passwordForm');
            const formData = new FormData(form);
            formData.append('action', 'change_password');
            
            fetch('actions/settings_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    form.reset();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengubah password');
        });
        }
    </script>
</body>
</html> 