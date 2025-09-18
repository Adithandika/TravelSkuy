<!DOCTYPE html>
<html>
<head>
    <title>Login Admin - TravelSkuy</title>
    <link rel="stylesheet" href="../CSS/styles.css">
</head>
<body>
    <h2>Login Admin</h2>
    <?php session_start(); if(isset($_SESSION['error'])) { echo "<div style='color:red'>".$_SESSION['error']."</div>"; unset($_SESSION['error']); } ?>
    <form action="process_login_admin.php" method="POST">
        <input type="email" name="email" placeholder="Email Admin" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
    <a href="login_user.php">Login sebagai User</a>
</body>
</html> 