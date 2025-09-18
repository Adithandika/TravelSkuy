USE travelskuy;

-- Update or insert admin user
INSERT INTO users (first_name, last_name, email, password, phone, role) 
VALUES ('Admin', 'travelskuy', 'admin@travelskuy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '08123456789', 'admin')
ON DUPLICATE KEY UPDATE 
    role = 'admin',
    password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; 