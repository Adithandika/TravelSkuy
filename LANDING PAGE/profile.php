<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];
// Ambil data user
$query = "SELECT * FROM users WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $user_id);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$errors = [];
$success = false;
// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $profile_picture = $user['profile_picture'];
    // Validasi
    if (empty($first_name)) $errors['first_name'] = 'Nama depan wajib diisi';
    if (empty($last_name)) $errors['last_name'] = 'Nama belakang wajib diisi';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email tidak valid';
    if (empty($phone)) $errors['phone'] = 'Nomor telepon wajib diisi';
    // Handle upload foto (dengan crop base64)
    if (isset($_POST['cropped_image']) && $_POST['cropped_image']) {
        $data = $_POST['cropped_image'];
        if (preg_match('/^data:image\/(png|jpeg|jpg);base64,/', $data, $type)) {
            $data = substr($data, strpos($data, ',') + 1);
            $data = base64_decode($data);
            $ext = $type[1] === 'jpeg' ? 'jpg' : $type[1];
            $new_name = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $target = '../uploads/profile_pics/' . $new_name;
            if (file_put_contents($target, $data)) {
                $profile_picture = 'uploads/profile_pics/' . $new_name;
            } else {
                $errors['profile_picture'] = 'Gagal upload foto';
            }
        } else {
            $errors['profile_picture'] = 'Format foto tidak valid';
        }
    }
    if (empty($errors)) {
        // Update user
        $update = "UPDATE users SET first_name = :first_name, last_name = :last_name, email = :email, phone = :phone, address = :address, profile_picture = :profile_picture";
        if (!empty($password)) {
            $update .= ", password = :password";
        }
        $update .= " WHERE id = :id";
        $stmt = $db->prepare($update);
        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':profile_picture', $profile_picture);
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $hashed);
        }
        $stmt->bindParam(':id', $user_id);
        if ($stmt->execute()) {
            $success = true;
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            // Ambil ulang data user
            $query = "SELECT * FROM users WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $user_id);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $errors['db'] = 'Gagal update profil.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - TravelSkuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />
    <style>
        .profile-pic-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .cropper-container {
            max-width: 100%;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>
<section class="page-header text-white" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
    <div class="container">
        <h1 class="display-5 fw-bold mb-2">Profil Saya</h1>
    </div>
</section>
<section class="py-5 bg-light-custom">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-4">Edit Profil</h3>
                        <?php if ($success): ?>
                            <div class="alert alert-success">Profil berhasil diperbarui.</div>
                        <?php endif; ?>
                        <?php if (isset($errors['db'])): ?>
                            <div class="alert alert-danger"><?php echo $errors['db']; ?></div>
                        <?php endif; ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3 text-center">
                                <img id="profilePicPreview" src="<?php echo $user['profile_picture'] ? '../' . htmlspecialchars($user['profile_picture']) : 'https://ui-avatars.com/api/?name=' . urlencode($user['first_name'].' '.$user['last_name']); ?>" alt="Foto Profil" class="profile-pic-preview mb-2" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#zoomProfileModal">
                            </div>
                            <!-- Modal Zoom Foto Profil -->
                            <div class="modal fade" id="zoomProfileModal" tabindex="-1" aria-labelledby="zoomProfileModalLabel" aria-hidden="true">
                              <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content bg-transparent border-0">
                                  <div class="modal-body text-center p-0">
                                    <img src="<?php echo $user['profile_picture'] ? '../' . htmlspecialchars($user['profile_picture']) : 'https://ui-avatars.com/api/?name=' . urlencode($user['first_name'].' '.$user['last_name']); ?>" alt="Foto Profil" class="img-fluid rounded-circle" style="max-width: 90vw; max-height: 80vh; box-shadow:0 4px 32px rgba(0,0,0,0.2);">
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="mb-3">
                                <label for="profile_picture" class="form-label">Foto Profil</label>
                                <input type="file" class="form-control <?php echo isset($errors['profile_picture']) ? 'is-invalid' : ''; ?>" id="profile_picture" name="profile_picture" accept="image/*">
                                <input type="hidden" name="cropped_image" id="croppedImageInput">
                                <?php if (isset($errors['profile_picture'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['profile_picture']; ?></div>
                                <?php endif; ?>
                                <div id="cropperModal" class="modal fade" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Atur & Crop Foto Profil</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div><img id="cropperImage" style="max-width:100%;"></div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="button" class="btn btn-primary" id="cropBtn">Crop & Simpan</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="first_name" class="form-label">Nama Depan</label>
                                    <input type="text" class="form-control <?php echo isset($errors['first_name']) ? 'is-invalid' : ''; ?>" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                                    <?php if (isset($errors['first_name'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['first_name']; ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label for="last_name" class="form-label">Nama Belakang</label>
                                    <input type="text" class="form-control <?php echo isset($errors['last_name']) ? 'is-invalid' : ''; ?>" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                    <?php if (isset($errors['last_name'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['last_name']; ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Nomor Telepon</label>
                                    <input type="text" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                                    <?php if (isset($errors['phone'])): ?>
                                        <div class="invalid-feedback"><?php echo $errors['phone']; ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-12">
                                    <label for="address" class="form-label">Alamat</label>
                                    <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                </div>
                                <div class="col-12">
                                    <label for="password" class="form-label">Password Baru <span class="text-muted">(Kosongkan jika tidak ingin mengubah)</span></label>
                                    <input type="password" class="form-control" id="password" name="password" autocomplete="new-password">
                                </div>
                            </div>
                            <div class="mt-4 d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
                                <a href="history.php" class="btn btn-info text-white"><i class="bi bi-clock-history"></i> Riwayat Pemesanan</a>
                                <a href="logout.php" class="btn btn-danger">Logout</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<footer class="footer-section">
    <div class="container text-center">
        <p class="mb-0">&copy; 2025 TravelSkuy. Semua hak cipta dilindungi.</p>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
// Cropper.js logic
let cropper;
const profileInput = document.getElementById('profile_picture');
const cropperModal = new bootstrap.Modal(document.getElementById('cropperModal'));
const cropperImage = document.getElementById('cropperImage');
const cropBtn = document.getElementById('cropBtn');
const croppedImageInput = document.getElementById('croppedImageInput');
const profilePicPreview = document.getElementById('profilePicPreview');
profileInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(evt) {
            cropperImage.src = evt.target.result;
            cropperModal.show();
            if (cropper) cropper.destroy();
            cropper = new Cropper(cropperImage, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                responsive: true,
                background: false,
                minContainerWidth: 300,
                minContainerHeight: 300,
                cropBoxResizable: true,
                cropBoxMovable: true,
                guides: false,
                highlight: false,
                center: true,
                movable: true,
                zoomable: true,
                rotatable: false,
                scalable: false,
                crop(event) {}
            });
        };
        reader.readAsDataURL(file);
    }
});
cropBtn.addEventListener('click', function() {
    if (cropper) {
        const canvas = cropper.getCroppedCanvas({
            width: 300,
            height: 300,
            imageSmoothingQuality: 'high'
        });
        const dataUrl = canvas.toDataURL('image/jpeg', 0.9);
        croppedImageInput.value = dataUrl;
        profilePicPreview.src = dataUrl;
        cropperModal.hide();
        cropper.destroy();
    }
});
</script>
</body>
</html> 