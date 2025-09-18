<?php
session_start();

// Hapus semua data session
session_destroy();

// Hapus cookie remember me jika ada
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Redirect ke halaman login yang sesuai
header('Location: login_user.php');
exit(); 