<?php
// Complete DB setup - embeds core tables
echo "<h2>AgriStop Complete Database Setup</h2>";

try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Drop DB if exists
    $pdo->exec("DROP DATABASE IF EXISTS agristop");
    $pdo->exec("CREATE DATABASE agristop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    $db_pdo = new PDO("mysql:host=localhost;dbname=agristop", "root", "");
    $db_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Core tables (essential for login)
    $tables_sql = "
    CREATE TABLE admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    CREATE TABLE farmers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    CREATE TABLE products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        category ENUM('seeds', 'fertilizers', 'pesticides', 'tools') NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        image VARCHAR(255),
        stock INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

    INSERT INTO admins (username, password) VALUES ('admin', 'admin@123');

    INSERT INTO farmers (name, email, password, phone, address) VALUES 
    ('Nagaraj', 'nagarajhsiriyappa@gmail.com', '" . password_hash('Nagaraj', PASSWORD_DEFAULT) . "', '9876543210', 'k Narayanapura, Bangalore');


    ('Wheat Seeds', 'seeds', 'High quality wheat seeds', 250.00, 'wheat.jpg', 100),
    ('NPK Fertilizer', 'fertilizers', 'Balanced NPK fertilizer', 120.75, 'npk.jpg', 75);
    ";
    
    // Execute core SQL
    foreach (explode(';', $tables_sql) as $query) {
        $query = trim($query);
        if (!empty($query) && strpos($query, '--') !== 0 && strpos($query, '/*') === false) {
            $db_pdo->exec($query);
        }
    }
    
    echo "<p style='color: green; font-size: 18px;'>✅ Core database 'agristop' created with essential tables, admin & farmer accounts!</p>";
    echo "<p>Login now works. Run full import via phpMyAdmin for complete data if needed.</p>";
    echo "<p><a href='../public/home.php'>Go to Home</a> | <a href='../auth/admin_login.php'>Admin Login</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

