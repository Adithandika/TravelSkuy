<?php
session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    
    // Get form data
    $first_name = $_POST['firstName'];
    $last_name = $_POST['lastName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirmPassword'];
    
    // Validate password match
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Password dan konfirmasi password tidak cocok!";
        header("Location: register.php");
        exit();
    }
    
    // Check if email already exists
    $check_email = $db->prepare("SELECT id FROM users WHERE email = ?");
    $check_email->execute([$email]);
    
    if ($check_email->rowCount() > 0) {
        $_SESSION['error'] = "Email sudah terdaftar!";
        header("Location: register.php");
        exit();
    }
    
    try {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert user data
        $query = "INSERT INTO users (first_name, last_name, email, password, phone, role) 
                 VALUES (?, ?, ?, ?, ?, 'user')";
        
        $stmt = $db->prepare($query);
        $stmt->execute([$first_name, $last_name, $email, $hashed_password, $phone]);
        
        // Set success message
        $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
        
        // Redirect to login page
        header("Location: login.php");
        exit();
        
    } catch(PDOException $e) {
        $_SESSION['error'] = "Terjadi kesalahan: " . $e->getMessage();
        header("Location: register.php");
        exit();
    }
} else {
    // If not POST request, redirect to register page
    header("Location: register.php");
    exit();
}
?> 