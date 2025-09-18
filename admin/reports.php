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

// Get date range from request or default to current month
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');

// Get sales statistics
try {
$query = "SELECT 
            COUNT(*) as total_orders,
            SUM(total_amount) as total_revenue,
            AVG(total_amount) as average_order_value
          FROM orders 
          WHERE created_at BETWEEN ? AND ?";
$stmt = $db->prepare($query);
$stmt->execute([$start_date, $end_date]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$stats) {
        $stats = [
            'total_orders' => 0,
            'total_revenue' => 0,
            'average_order_value' => 0
        ];
    }
} catch(PDOException $e) {
    $stats = [
        'total_orders' => 0,
        'total_revenue' => 0,
        'average_order_value' => 0
    ];
    $error_message = "Gagal mengambil statistik: " . $e->getMessage();
}

// Get top routes
try {
$query = "SELECT r.departure_city, r.arrival_city, COUNT(*) as total_orders
          FROM orders o
              LEFT JOIN schedules s ON o.schedule_id = s.id
              LEFT JOIN routes r ON s.route_id = r.id
          WHERE o.created_at BETWEEN ? AND ?
          GROUP BY r.id
          ORDER BY total_orders DESC
          LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute([$start_date, $end_date]);
$top_routes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $top_routes = [];
    $error_message = "Gagal mengambil data rute teratas: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - TravelSkuy Admin</title>
    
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
                    <a class="nav-link active" href="reports.php">
                        <i class="bi bi-file-earmark-text"></i> Laporan
                    </a>
                    <a class="nav-link" href="settings.php">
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
                    <h4 class="mb-0">Laporan</h4>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-success me-2" onclick="exportData()">
                            <i class="bi bi-download me-2"></i>Export Data
                        </button>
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
                
                <!-- Date Range Filter -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" name="start_date" 
                                       value="<?php echo $start_date; ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control" name="end_date" 
                                       value="<?php echo $end_date; ?>">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Statistics -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="icon bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-cart3"></i>
                            </div>
                            <h6 class="title">Total Pesanan</h6>
                            <p class="value"><?php echo number_format($stats['total_orders']); ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-currency-dollar"></i>
                            </div>
                            <h6 class="title">Total Pendapatan</h6>
                            <p class="value">Rp <?php echo number_format($stats['total_revenue'], 0, ',', '.'); ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <h6 class="title">Rata-rata Pesanan</h6>
                            <p class="value">Rp <?php echo number_format($stats['average_order_value'], 0, ',', '.'); ?></p>
                        </div>
                    </div>
                </div>
                
                <!-- Top Routes -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Rute Terpopuler</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Rute</th>
                                        <th>Total Pesanan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($top_routes as $route): ?>
                                    <tr>
                                        <td><?php echo $route['departure_city'] . ' - ' . $route['arrival_city']; ?></td>
                                        <td><?php echo number_format($route['total_orders']); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function exportData() {
            const startDate = document.querySelector('input[name="start_date"]').value;
            const endDate = document.querySelector('input[name="end_date"]').value;
            
            const formData = new FormData();
            formData.append('action', 'export_orders');
            formData.append('start_date', startDate);
            formData.append('end_date', endDate);
            
            fetch('actions/report_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Create CSV content
                    let csvContent = "ID,Pelanggan,Email,Rute,Tanggal,Total,Status\n";
                    data.data.forEach(order => {
                        csvContent += `${order.id},"${order.first_name} ${order.last_name}","${order.email}","${order.departure_city} - ${order.arrival_city}","${order.created_at}",${order.total_amount},${order.status}\n`;
                    });
                    
                    // Download CSV file
                    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                    const link = document.createElement("a");
                    const url = URL.createObjectURL(blob);
                    link.setAttribute("href", url);
                    link.setAttribute("download", `orders_${startDate}_${endDate}.csv`);
                    link.style.visibility = 'hidden';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    alert('Data berhasil diekspor!');
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengekspor data');
            });
        }
    </script>
</body>
</html> 