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

// Get all buses with operator names
try {
    $query = "SELECT b.*, o.name as operator_name FROM buses b 
              LEFT JOIN operators o ON b.operator_id = o.id 
              ORDER BY b.created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $buses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $buses = [];
    $error_message = "Gagal mengambil data bus: " . $e->getMessage();
}

// Get all operators for dropdown
try {
    $query = "SELECT * FROM operators WHERE status = 'active' ORDER BY name";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $operators = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $operators = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Bus - TravelSkuy Admin</title>
    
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
        .bus-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
            height: 100%;
        }
        .bus-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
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
                    <a class="nav-link" href="orders.php">
                        <i class="bi bi-cart3"></i> Pesanan
                    </a>
                    <a class="nav-link active" href="buses.php">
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
                    <h4 class="mb-0">Kelola Bus</h4>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBusModal">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Bus
                    </button>
                </div>
                
                <?php if(isset($error_message)): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <!-- Bus List -->
                <div class="row g-4">
                    <?php if(empty($buses)): ?>
                        <div class="col-12">
                            <div class="alert alert-info" role="alert">
                                Tidak ada data bus yang ditemukan.
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($buses as $bus): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="bus-card">
                            <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" 
                                 alt="Bus" class="bus-image">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                        <h5 class="mb-1"><?php echo htmlspecialchars($bus['name']); ?></h5>
                                        <p class="text-muted mb-0"><?php echo htmlspecialchars($bus['plate_number']); ?></p>
                                </div>
                                    <?php
                                    $statusClass = '';
                                    $statusText = '';
                                    switch($bus['status']) {
                                        case 'active':
                                            $statusClass = 'bg-success text-white';
                                            $statusText = 'Aktif';
                                            break;
                                        case 'maintenance':
                                            $statusClass = 'bg-warning text-dark';
                                            $statusText = 'Maintenance';
                                            break;
                                        case 'inactive':
                                            $statusClass = 'bg-danger text-white';
                                            $statusText = 'Nonaktif';
                                            break;
                                    }
                                    ?>
                                    <span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                            </div>
                            <div class="mb-3">
                                    <p class="mb-1"><i class="bi bi-person me-2"></i>Kapasitas: <?php echo $bus['capacity']; ?> Kursi</p>
                                    <p class="mb-1"><i class="bi bi-gear me-2"></i>Kelas: <?php echo ucfirst($bus['class']); ?></p>
                                    <p class="mb-0"><i class="bi bi-building me-2"></i>Operator: <?php echo htmlspecialchars($bus['operator_name'] ?? 'N/A'); ?></p>
                            </div>
                            <div class="d-flex gap-2">
                                    <button class="btn btn-outline-primary btn-sm flex-grow-1" 
                                            onclick="editBus(<?php echo $bus['id']; ?>)">
                                    <i class="bi bi-pencil me-2"></i>Edit
                                </button>
                                    <button class="btn btn-outline-danger btn-sm flex-grow-1" 
                                            onclick="deleteBus(<?php echo $bus['id']; ?>)">
                                    <i class="bi bi-trash me-2"></i>Hapus
                                </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Bus Modal -->
    <div class="modal fade" id="addBusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bus Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addBusForm">
                        <div class="mb-3">
                            <label class="form-label">Nama Bus</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor Plat</label>
                            <input type="text" class="form-control" name="plate_number" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kapasitas</label>
                            <input type="number" class="form-control" name="capacity" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <select class="form-select" name="class" required>
                                <option value="">Pilih Kelas</option>
                                <option value="eksekutif">Eksekutif</option>
                                <option value="bisnis">Bisnis</option>
                                <option value="ekonomi">Ekonomi</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Operator</label>
                            <select class="form-select" name="operator" required>
                                <option value="">Pilih Operator</option>
                                <?php foreach ($operators as $operator): ?>
                                    <option value="<?php echo $operator['id']; ?>"><?php echo htmlspecialchars($operator['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="active">Aktif</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="saveBus()">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Bus Modal -->
    <div class="modal fade" id="editBusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Bus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editBusForm">
                        <input type="hidden" name="id" id="editBusId">
                        <div class="mb-3">
                            <label class="form-label">Nama Bus</label>
                            <input type="text" class="form-control" name="name" id="editBusName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor Plat</label>
                            <input type="text" class="form-control" name="plate_number" id="editBusPlate" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kapasitas</label>
                            <input type="number" class="form-control" name="capacity" id="editBusCapacity" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <select class="form-select" name="class" id="editBusClass" required>
                                <option value="eksekutif">Eksekutif</option>
                                <option value="bisnis">Bisnis</option>
                                <option value="ekonomi">Ekonomi</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Operator</label>
                            <select class="form-select" name="operator" id="editBusOperator" required>
                                <option value="">Pilih Operator</option>
                                <?php foreach ($operators as $operator): ?>
                                    <option value="<?php echo $operator['id']; ?>"><?php echo htmlspecialchars($operator['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="editBusStatus" required>
                                <option value="active">Aktif</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="updateBus()">Update</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Add Bus
        function saveBus() {
            const form = document.getElementById('addBusForm');
            const formData = new FormData(form);
            formData.append('action', 'add');
            
            fetch('actions/bus_actions.php', {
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
        
        // Edit Bus
        function editBus(id) {
            const formData = new FormData();
            formData.append('action', 'get');
            formData.append('id', id);
            
            fetch('actions/bus_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const bus = data.data;
                    document.getElementById('editBusId').value = bus.id;
                    document.getElementById('editBusName').value = bus.name;
                    document.getElementById('editBusPlate').value = bus.plate_number;
                    document.getElementById('editBusCapacity').value = bus.capacity;
                    document.getElementById('editBusClass').value = bus.class;
                    document.getElementById('editBusOperator').value = bus.operator_id || 1;
                    document.getElementById('editBusStatus').value = bus.status;
                    
                    new bootstrap.Modal(document.getElementById('editBusModal')).show();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengambil data');
            });
        }
        
        // Update Bus
        function updateBus() {
            const form = document.getElementById('editBusForm');
            const formData = new FormData(form);
            formData.append('action', 'edit');
            
            fetch('actions/bus_actions.php', {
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
        
        // Delete Bus
        function deleteBus(id) {
            if (confirm('Apakah Anda yakin ingin menghapus bus ini?')) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', id);
                
                fetch('actions/bus_actions.php', {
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