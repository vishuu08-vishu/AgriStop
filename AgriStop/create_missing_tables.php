<?php
include 'config/config.php';

// Safe DB bootstrap for missing tables.
// This script is used by the app when tables are absent.
// It is intentionally idempotent (uses CREATE TABLE IF NOT EXISTS).

header('Content-Type: text/html; charset=utf-8');

echo "<h2>✅ Creating missing AgriStop tables (idempotent)...</h2><hr>";

try {
    // 1) Core tables
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS farmers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        address TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        category ENUM('seeds', 'fertilizers', 'pesticides', 'tools') NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        image VARCHAR(255),
        stock INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    // 2) Order tables (admin dashboard expects orders)
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        farmer_id INT NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
        status ENUM('pending', 'approved', 'shipped', 'delivered') DEFAULT 'pending',
        payment_method ENUM('upi', 'cod') DEFAULT 'cod',
        tracking_info TEXT,

        delivery_name VARCHAR(100) NOT NULL,
        delivery_address TEXT NOT NULL,
        delivery_phone VARCHAR(20) NOT NULL,
        delivery_pincode VARCHAR(10),
        delivery_city VARCHAR(100),
        delivery_state VARCHAR(100),

        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

        FOREIGN KEY (farmer_id) REFERENCES farmers(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    $pdo->exec("CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // 3) Crop requests (admin sell_requests expects crop_requests)
    $pdo->exec("CREATE TABLE IF NOT EXISTS crop_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        farmer_id INT NOT NULL,
        crop_name VARCHAR(100) NOT NULL,
        quantity DECIMAL(10,2) NOT NULL,
        price DECIMAL(10,2),
        image VARCHAR(255),
        description TEXT,
        status ENUM('pending', 'contacted', 'completed') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (farmer_id) REFERENCES farmers(id) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // 4) Contact messages
    $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        subject VARCHAR(200) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    // 5) Activity log
    $pdo->exec("CREATE TABLE IF NOT EXISTS activity_log (
        id INT AUTO_INCREMENT PRIMARY KEY,
        activity_type VARCHAR(50) NOT NULL,
        description TEXT NOT NULL,
        reference_id INT,
        reference_table VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    // Helpful indexes (ignore if already exist; MySQL doesn't support IF NOT EXISTS for indexes pre-8)
    try { $pdo->exec("CREATE INDEX idx_farmers_email ON farmers(email)"); } catch (Exception $e) {}
    try { $pdo->exec("CREATE INDEX idx_products_category ON products(category)"); } catch (Exception $e) {}
    try { $pdo->exec("CREATE INDEX idx_orders_farmer_id ON orders(farmer_id)"); } catch (Exception $e) {}
    try { $pdo->exec("CREATE INDEX idx_orders_status ON orders(status)"); } catch (Exception $e) {}
    try { $pdo->exec("CREATE INDEX idx_crop_requests_farmer_id ON crop_requests(farmer_id)"); } catch (Exception $e) {}
    try { $pdo->exec("CREATE INDEX idx_crop_requests_status ON crop_requests(status)"); } catch (Exception $e) {}

    echo "<p style='color: green; font-size: 18px;'>✅ Missing tables created (or already existed).</p>";

    // Optional seed: insert sample admin/farmer if empty
    try {
        $stmt = $pdo->prepare("INSERT IGNORE INTO admins (username, password) VALUES ('admin', 'admin@123')");
        $stmt->execute();
    } catch (Exception $e) {}

    echo "<p>Next: reload your admin pages (dashboard/orders/sell_requests).</p>";

} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}

