<?php
session_start();
require_once '../config/database.php';

// Test database connection
$database = new Database();
$db = $database->getConnection();

if ($db) {
    echo "Database connection: SUCCESS<br>";
    
    // Test basic queries
    try {
        // Test users table
        $query = "SELECT COUNT(*) as count FROM users";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $user_count = $stmt->fetchColumn();
        echo "Users count: " . $user_count . "<br>";
        
        // Test buses table
        $query = "SELECT COUNT(*) as count FROM buses";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $bus_count = $stmt->fetchColumn();
        echo "Buses count: " . $bus_count . "<br>";
        
        // Test orders table
        $query = "SELECT COUNT(*) as count FROM orders";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $order_count = $stmt->fetchColumn();
        echo "Orders count: " . $order_count . "<br>";
        
        // Test routes table
        $query = "SELECT COUNT(*) as count FROM routes";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $route_count = $stmt->fetchColumn();
        echo "Routes count: " . $route_count . "<br>";
        
        echo "<br>All database tables are accessible!<br>";
        
    } catch(PDOException $e) {
        echo "Database query error: " . $e->getMessage() . "<br>";
    }
    
} else {
    echo "Database connection: FAILED<br>";
}

// Test session
if (isset($_SESSION['admin_id'])) {
    echo "Session admin_id: " . $_SESSION['admin_id'] . "<br>";
} else {
    echo "No session admin_id found<br>";
}

if (isset($_SESSION['admin_role'])) {
    echo "Session admin_role: " . $_SESSION['admin_role'] . "<br>";
} else {
    echo "No session admin_role found<br>";
}

echo "<br><a href='dashboard.php'>Go to Dashboard</a>";
?> 