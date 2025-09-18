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

// Get all routes
try {
$query = "SELECT * FROM routes ORDER BY departure_city, arrival_city";
$stmt = $db->prepare($query);
$stmt->execute();
$routes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $routes = [];
    $error_message = "Gagal mengambil data rute: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Rute - TravelSkuy Admin</title>
    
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
                    <a class="nav-link active" href="routes.php">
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
                    <h4 class="mb-0">Kelola Rute</h4>
                    <button class="btn btn-primary" onclick="showAddRouteModal()">
                        <i class="bi bi-plus-lg"></i> Tambah Rute
                    </button>
                </div>
                
                <!-- Routes Table -->
                <div class="card">
                    <div class="card-body">
                        <?php if(isset($error_message)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(empty($routes)): ?>
                            <div class="alert alert-info" role="alert">
                                Tidak ada data rute yang ditemukan.
                            </div>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Asal</th>
                                        <th>Tujuan</th>
                                        <th>Jarak (km)</th>
                                        <th>Estimasi Waktu</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($routes as $route): ?>
                                    <tr>
                                        <td>#<?php echo $route['id']; ?></td>
                                        <td><?php echo $route['departure_city']; ?></td>
                                        <td><?php echo $route['arrival_city']; ?></td>
                                        <td><?php echo $route['distance']; ?></td>
                                        <td><?php echo $route['duration']; ?> menit</td>
                                        <td>
                                            <span class="badge <?php echo $route['status'] === 'active' ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo ucfirst($route['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary me-1" 
                                                    onclick="editRoute(<?php echo $route['id']; ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteRoute(<?php echo $route['id']; ?>)">
                                                <i class="bi bi-trash"></i>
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

    <!-- Add Route Modal -->
    <div class="modal fade" id="addRouteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Rute Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addRouteForm">
                        <div class="mb-3">
                            <label class="form-label">Kota Asal</label>
                            <input type="text" class="form-control" name="departure_city" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kota Tujuan</label>
                            <input type="text" class="form-control" name="arrival_city" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jarak (km)</label>
                            <input type="number" class="form-control" name="distance" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estimasi Waktu (menit)</label>
                            <input type="number" class="form-control" name="duration" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" name="price" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="saveRoute()">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Route Modal -->
    <div class="modal fade" id="editRouteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Rute</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editRouteForm">
                        <input type="hidden" name="id" id="editRouteId">
                        <div class="mb-3">
                            <label class="form-label">Kota Asal</label>
                            <input type="text" class="form-control" name="departure_city" id="editRouteDeparture" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kota Tujuan</label>
                            <input type="text" class="form-control" name="arrival_city" id="editRouteArrival" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jarak (km)</label>
                            <input type="number" class="form-control" name="distance" id="editRouteDistance" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estimasi Waktu (menit)</label>
                            <input type="number" class="form-control" name="duration" id="editRouteDuration" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" name="price" id="editRoutePrice" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="editRouteStatus" required>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="updateRoute()">Update</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showAddRouteModal() {
            new bootstrap.Modal(document.getElementById('addRouteModal')).show();
        }

        function saveRoute() {
            const form = document.getElementById('addRouteForm');
            const formData = new FormData(form);
            formData.append('action', 'add');
            
            fetch('actions/route_actions.php', {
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
                alert('Terjadi kesalahan saat menyimpan data');
            });
        }

        function editRoute(routeId) {
            const formData = new FormData();
            formData.append('action', 'get');
            formData.append('id', routeId);
            
            fetch('actions/route_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const route = data.data;
                    document.getElementById('editRouteId').value = route.id;
                    document.getElementById('editRouteDeparture').value = route.departure_city;
                    document.getElementById('editRouteArrival').value = route.arrival_city;
                    document.getElementById('editRouteDistance').value = route.distance;
                    document.getElementById('editRouteDuration').value = route.duration;
                    document.getElementById('editRoutePrice').value = route.price;
                    document.getElementById('editRouteStatus').value = route.status;
                    
                    new bootstrap.Modal(document.getElementById('editRouteModal')).show();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengambil data');
            });
        }

        function updateRoute() {
            const form = document.getElementById('editRouteForm');
            const formData = new FormData(form);
            formData.append('action', 'edit');
            
            fetch('actions/route_actions.php', {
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
                alert('Terjadi kesalahan saat memperbarui data');
            });
        }

        function deleteRoute(routeId) {
            if (confirm('Apakah Anda yakin ingin menghapus rute ini?')) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', routeId);
                
                fetch('actions/route_actions.php', {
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
                    alert('Terjadi kesalahan saat menghapus data');
                });
            }
        }
    </script>
</body>
</html> 