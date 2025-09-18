<?php
session_start();
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Check if user is logged in and is admin
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'admin') {
    header('Location: ../LANDING PAGE/login_admin.php');
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get dashboard statistics
try {
    // Total orders
    $query = "SELECT COUNT(*) as total_orders FROM orders";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $total_orders = $stmt->fetchColumn();

    // Total revenue
    $query = "SELECT SUM(total_amount) as total_revenue FROM orders WHERE status != 'cancelled'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $total_revenue = $stmt->fetchColumn() ?: 0;

    // Total users
    $query = "SELECT COUNT(*) as total_users FROM users WHERE role = 'user'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $total_users = $stmt->fetchColumn();

    // Active buses
    $query = "SELECT COUNT(*) as active_buses FROM buses WHERE status = 'active'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $active_buses = $stmt->fetchColumn();

    // Recent orders
    $query = "SELECT o.*, u.first_name, u.last_name, r.departure_city, r.arrival_city 
              FROM orders o 
              JOIN users u ON o.user_id = u.id 
              LEFT JOIN schedules s ON o.schedule_id = s.id
              LEFT JOIN routes r ON s.route_id = r.id
              ORDER BY o.created_at DESC LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    $total_orders = 0;
    $total_revenue = 0;
    $total_users = 0;
    $active_buses = 0;
    $recent_orders = [];
    $error_message = "Gagal mengambil data dashboard: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TravelSkuy</title>
    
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
        .stat-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
            height: 100%;
        }
        .stat-card .icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        .stat-card .title {
            color: #6c757d;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        .stat-card .value {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0;
        }
        .recent-orders {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
        }
        .table th {
            font-weight: 600;
            color: #495057;
        }
        .status-badge {
            padding: 0.35rem 0.65rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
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
                    <a class="nav-link active" href="dashboard.php">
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
                    <a class="nav-link" href="settings.php">
                        <i class="bi bi-gear"></i> Pengaturan
                    </a>
                    <a class="nav-link text-danger" href="../admin/logout_admin.php">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Dashboard</h4>
                    <div class="d-flex align-items-center">
                        <span class="me-3">Admin</span>
                        <img src="https://ui-avatars.com/api/?name=Admin&background=0D6EFD&color=fff" 
                             alt="Admin" class="rounded-circle" width="40">
                    </div>
                </div>
                
                <?php if(isset($error_message)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <!-- Statistics -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="icon bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-cart3"></i>
                            </div>
                            <h6 class="title">Total Pesanan</h6>
                            <p class="value"><?php echo number_format($total_orders); ?></p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-currency-dollar"></i>
                            </div>
                            <h6 class="title">Pendapatan</h6>
                            <p class="value">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-people"></i>
                            </div>
                            <h6 class="title">Pengguna</h6>
                            <p class="value"><?php echo number_format($total_users); ?></p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-bus-front"></i>
                            </div>
                            <h6 class="title">Bus Aktif</h6>
                            <p class="value"><?php echo number_format($active_buses); ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="recent-orders">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0">Pesanan Terbaru</h5>
                        <a href="orders.php" class="btn btn-primary btn-sm">Lihat Semua</a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pelanggan</th>
                                    <th>Rute</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($recent_orders)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada pesanan terbaru</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($order['departure_city'] . ' - ' . $order['arrival_city']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                        <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php
                                            $statusClass = '';
                                            switch($order['status']) {
                                                case 'pending':
                                                    $statusClass = 'bg-warning text-dark';
                                                    $statusText = 'pending';
                                                    break;
                                                case 'confirmed':
                                                    $statusClass = 'bg-info text-white';
                                                    $statusText = 'confirmed';
                                                    break;
                                                case 'completed':
                                                    $statusClass = 'bg-success text-white';
                                                    $statusText = 'completed';
                                                    break;
                                                case 'cancelled':
                                                    $statusClass = 'bg-danger text-white';
                                                    $statusText = 'cancelled';
                                                    break;
                                                default:
                                                    $statusClass = 'bg-secondary text-white';
                                                    $statusText = ucfirst($order['status']);
                                            }
                                            ?>
                                            <span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="viewOrder(<?php echo $order['id']; ?>)">
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Detail Modal -->
    <div class="modal fade" id="orderDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="orderDetailContent">
                    <!-- Content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function viewOrder(orderId) {
            const formData = new FormData();
            formData.append('action', 'get_detail');
            formData.append('id', orderId);
            
            fetch('actions/order_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const order = data.data;
                    const content = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Informasi Pelanggan</h6>
                                <p><strong>Nama:</strong> ${order.first_name} ${order.last_name}</p>
                                <p><strong>Email:</strong> ${order.email}</p>
                                <p><strong>Telepon:</strong> ${order.phone}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Informasi Perjalanan</h6>
                                <p><strong>Rute:</strong> ${order.departure_city} - ${order.arrival_city}</p>
                                <p><strong>Tanggal:</strong> ${order.created_at}</p>
                                <p><strong>Total:</strong> Rp ${parseInt(order.total_amount).toLocaleString()}</p>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6>Status Pesanan</h6>
                                <span class="badge ${getStatusClass(order.status)}">${order.status.toUpperCase()}</span>
                            </div>
                        </div>
                    `;
                    document.getElementById('orderDetailContent').innerHTML = content;
                    new bootstrap.Modal(document.getElementById('orderDetailModal')).show();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengambil detail pesanan');
            });
        }

        function getStatusClass(status) {
            switch(status) {
                case 'pending': return 'bg-warning text-dark';
                case 'confirmed': return 'bg-info text-white';
                case 'completed': return 'bg-success text-white';
                case 'cancelled': return 'bg-danger text-white';
                default: return 'bg-secondary text-white';
            }
        }

        // Auto refresh dashboard every 30 seconds
        function refreshDashboard() {
            const formData = new FormData();
            formData.append('action', 'get_stats');
            
            fetch('actions/dashboard_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update statistics
                    document.querySelector('.stat-card:nth-child(1) .value').textContent = data.data.total_orders.toLocaleString();
                    document.querySelector('.stat-card:nth-child(2) .value').textContent = 'Rp ' + data.data.total_revenue.toLocaleString();
                    document.querySelector('.stat-card:nth-child(3) .value').textContent = data.data.total_users.toLocaleString();
                    document.querySelector('.stat-card:nth-child(4) .value').textContent = data.data.active_buses.toLocaleString();
                }
            })
            .catch(error => {
                console.error('Error refreshing dashboard:', error);
            });
        }

        // Refresh dashboard every 30 seconds
        setInterval(refreshDashboard, 30000);
    </script>
</body>
</html> 