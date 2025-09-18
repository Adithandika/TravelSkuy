<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
// Check if user is logged in and is admin
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'admin') {
    header('Location: ../LANDING PAGE/login_admin.php');
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Get all orders with user and route details
$query = "SELECT o.*, u.first_name, u.last_name, r.departure_city, r.arrival_city 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          LEFT JOIN schedules s ON o.schedule_id = s.id
          LEFT JOIN routes r ON s.route_id = r.id
          ORDER BY o.created_at DESC";
try {
$stmt = $db->prepare($query);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $orders = [];
    $error_message = "Gagal mengambil data pesanan: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - TravelSkuy Admin</title>
    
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
                    <a class="nav-link" href="dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link active" href="orders.php">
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
                    <a class="nav-link text-danger" href="../LANDING PAGE/logout.php">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </a>
                </nav>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Kelola Pesanan</h4>
                    <div class="d-flex align-items-center">
                        <span class="me-3"><?php echo isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin'; ?></span>
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode(isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin'); ?>&background=0D6EFD&color=fff" 
                             alt="Admin" class="rounded-circle" width="40">
                    </div>
                </div>
                
                <!-- Orders Table -->
                <div class="card">
                    <div class="card-body">
                        <?php if(isset($error_message)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(empty($orders)): ?>
                            <div class="alert alert-info" role="alert">
                                Tidak ada data pesanan yang ditemukan.
                            </div>
                        <?php else: ?>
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
                                    <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo $order['first_name'] . ' ' . $order['last_name']; ?></td>
                                        <td><?php echo $order['departure_city'] . ' - ' . $order['arrival_city']; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                        <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php
                                            $statusClass = '';
                                            $statusText = '';
                                            switch(strtolower($order['status'])) {
                                                case 'pending':
                                                    $statusClass = 'bg-warning text-dark';
                                                    $statusText = 'Pending';
                                                    break;
                                                case 'confirm':
                                                    $statusClass = 'bg-primary text-white';
                                                    $statusText = 'Confirm';
                                                    break;
                                                case 'confirmed':
                                                    $statusClass = 'bg-info text-white';
                                                    $statusText = 'Confirmed';
                                                    break;
                                                case 'completed':
                                                    $statusClass = 'bg-success text-white';
                                                    $statusText = 'Completed';
                                                    break;
                                                case 'cancelled':
                                                    $statusClass = 'bg-danger text-white';
                                                    $statusText = 'Cancelled';
                                                    break;
                                                default:
                                                    $statusClass = 'bg-secondary text-white';
                                                    $statusText = ucfirst($order['status']);
                                            }
                                            ?>
                                            <span class="status-badge <?php echo $statusClass; ?>">
                                                <?php echo $statusText; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1" 
                                                    onclick="viewOrder(<?php echo $order['id']; ?>)">
                                                Detail
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteOrder(<?php echo $order['id']; ?>)">
                                                Hapus
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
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
                    <div id="statusUpdateSection" style="flex:1; text-align:left; display:none;">
                        <label for="statusSelect" class="form-label mb-1">Ubah Status Pesanan:</label>
                        <select id="statusSelect" class="form-select form-select-sm mb-2" style="max-width:200px; display:inline-block;">
                            <option value="success">Success</option>
                            <option value="completed">Completed</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="pending">pending</option>
                            <option value="cancelled">cancelled</option>
                        </select>
                        <button type="button" class="btn btn-sm btn-primary ms-2" id="btnUpdateStatusModal">Ubah Status</button>
                    </div>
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
                    // Tampilkan section update status
                    document.getElementById('statusUpdateSection').style.display = 'block';
                    // Set default value select sesuai status sekarang
                    document.getElementById('statusSelect').value = order.status.toLowerCase();
                    // Simpan orderId di button
                    document.getElementById('btnUpdateStatusModal').setAttribute('data-order-id', order.id);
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

        function updateOrderStatus(orderId, status) {
            const formData = new FormData();
            formData.append('action', 'update_status');
            formData.append('id', orderId);
            formData.append('status', status);
            
            fetch('actions/order_actions.php', {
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
                alert('Terjadi kesalahan saat memperbarui status');
            });
        }

        function deleteOrder(orderId) {
            if (confirm('Apakah Anda yakin ingin menghapus pesanan ini?')) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', orderId);
                
                fetch('actions/order_actions.php', {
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
                    alert('Terjadi kesalahan saat menghapus pesanan');
                });
            }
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

        // Event listener untuk tombol ubah status di modal
        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById('btnUpdateStatusModal');
            if (btn) {
                btn.addEventListener('click', function() {
                    var orderId = btn.getAttribute('data-order-id');
                    var status = document.getElementById('statusSelect').value;
                    if (!orderId || !status) return;
                    updateOrderStatus(orderId, status);
                });
            }
        });
    </script>
</body>
</html> 