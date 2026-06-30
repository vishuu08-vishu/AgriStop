<?php
// Sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if farmer is logged in
function isFarmerLoggedIn() {
    return isset($_SESSION['farmer_id']);
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Redirect if not logged in as farmer
function farmerAuthCheck() {
    if (!isFarmerLoggedIn()) {
        header("Location: ../auth/farmer_login.php");
        exit();
    }
}

// Redirect if not logged in as admin
function adminAuthCheck() {
    if (!isAdminLoggedIn()) {
        header("Location: ../auth/admin_login.php");
        exit();
    }
}

// Get farmer details
function getFarmerDetails($pdo, $farmer_id) {
    $stmt = $pdo->prepare("SELECT * FROM farmers WHERE id = ?");
    $stmt->execute([$farmer_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all products
function getProducts($pdo, $category = null) {
    if ($category) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY created_at DESC");
        $stmt->execute([$category]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM products ORDER BY created_at DESC");
        $stmt->execute();
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get product by ID
function getProductById($pdo, $product_id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Format Indian Rupee price
function formatPrice($price) {
    return '₹' . number_format($price, 2);
}

// Add to cart function
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

// Remove from cart function
function removeFromCart($product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

// Get cart items with details
function getCartItems($pdo) {
    $cartItems = [];
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = getProductById($pdo, $product_id);
            if ($product) {
                $product['quantity'] = $quantity;
                $product['total'] = $product['price'] * $quantity;
                $cartItems[] = $product;
            }
        }
    }
    return $cartItems;
}

// Get cart total
function getCartTotal($pdo) {
    $cartItems = getCartItems($pdo);
    $total = 0;
    foreach ($cartItems as $item) {
        $total += $item['total'];
    }
    return $total;
}

// Clear cart
function clearCart() {
    unset($_SESSION['cart']);
}

// Get dashboard statistics for admin
function getDashboardStats($pdo) {
    $stats = [];
    
    // Basic counts
    $stats['farmers_count'] = $pdo->query("SELECT COUNT(*) FROM farmers")->fetchColumn();
    $stats['products_count'] = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $stats['orders_count'] = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $stats['crop_requests_count'] = $pdo->query("SELECT COUNT(*) FROM crop_requests")->fetchColumn();
    
    // Revenue data
    $stats['total_revenue'] = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'delivered'")->fetchColumn() ?? 0;
    $stats['today_revenue'] = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE DATE(created_at) = CURDATE() AND status = 'delivered'")->fetchColumn() ?? 0;
    $stats['month_revenue'] = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND status = 'delivered'")->fetchColumn() ?? 0;
    
    // Order status counts
    $stats['pending_orders'] = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
    $stats['approved_orders'] = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'approved'")->fetchColumn();
    $stats['shipped_orders'] = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'shipped'")->fetchColumn();
    $stats['delivered_orders'] = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'delivered'")->fetchColumn();
    
    return $stats;
}

// Get recent orders for dashboard
function getRecentOrders($pdo, $limit = 5) {
    $stmt = $pdo->prepare("
        SELECT o.*, f.name as farmer_name, f.phone as farmer_phone 
        FROM orders o 
        JOIN farmers f ON o.farmer_id = f.id 
        ORDER BY o.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get recent crop requests for dashboard
function getRecentCropRequests($pdo, $limit = 5) {
    $stmt = $pdo->prepare("
        SELECT cr.*, f.name as farmer_name 
        FROM crop_requests cr 
        JOIN farmers f ON cr.farmer_id = f.id 
        ORDER BY cr.created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get recent farmers for dashboard
function getRecentFarmers($pdo, $limit = 5) {
    $stmt = $pdo->prepare("
        SELECT * FROM farmers 
        ORDER BY created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get monthly revenue data for charts
function getMonthlyRevenue($pdo, $year = null) {
    if ($year === null) {
        $year = date('Y');
    }
    
    $stmt = $pdo->prepare("
        SELECT MONTH(created_at) as month, SUM(total_amount) as revenue 
        FROM orders 
        WHERE YEAR(created_at) = ? AND status = 'delivered'
        GROUP BY MONTH(created_at) 
        ORDER BY month
    ");
    $stmt->execute([$year]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Format time ago for activity feeds
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;

    if ($diff < 60) {
        return 'Just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' min' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 2592000) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M j, Y', $time);
    }
}

// Get order status badge HTML
function getStatusBadge($status) {
    $badges = [
        'pending' => 'status-pending',
        'approved' => 'status-approved',
        'shipped' => 'status-shipped',
        'delivered' => 'status-delivered'
    ];
    
    $class = isset($badges[$status]) ? $badges[$status] : 'status-pending';
    return '<span class="status-badge ' . $class . '">' . ucfirst($status) . '</span>';
}

// Validate email format
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Validate phone number (Indian format)
function isValidPhone($phone) {
    return preg_match('/^[6-9]\d{9}$/', $phone);
}

// Generate random order ID
function generateOrderId() {
    return 'ORD' . date('Ymd') . strtoupper(uniqid());
}

// Calculate delivery date (3-5 business days)
function calculateDeliveryDate() {
    $deliveryDays = rand(3, 5);
    return date('Y-m-d', strtotime("+$deliveryDays days"));
}

// Send notification email
function sendNotification($to, $subject, $message) {
    // Basic email headers
    $headers = "From: AgriStop <noreply@agristop.com>\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    // In a real application, you would use PHPMailer or similar
    // For now, we'll just log the email
    error_log("Email to: $to, Subject: $subject, Message: $message");
    return true;
}

// Upload file with validation
function uploadFile($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'], $maxSize = 2097152) {
    $result = [
        'success' => false,
        'message' => '',
        'file_path' => ''
    ];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['message'] = 'File upload error: ' . $file['error'];
        return $result;
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        $result['message'] = 'File size too large. Maximum allowed: ' . ($maxSize / 1024 / 1024) . 'MB';
        return $result;
    }
    
    // Check file type
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExtension, $allowedTypes)) {
        $result['message'] = 'Invalid file type. Allowed: ' . implode(', ', $allowedTypes);
        return $result;
    }
    
    // Generate unique filename
    $filename = uniqid() . '.' . $fileExtension;
    $uploadPath = '../uploads/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        $result['success'] = true;
        $result['file_path'] = $uploadPath;
        $result['message'] = 'File uploaded successfully';
    } else {
        $result['message'] = 'Failed to move uploaded file';
    }
    
    return $result;
}

// Get farmer orders
function getFarmerOrders($pdo, $farmer_id) {
    $stmt = $pdo->prepare("
        SELECT o.*, 
               GROUP_CONCAT(p.name SEPARATOR ', ') as product_names
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN products p ON oi.product_id = p.id
        WHERE o.farmer_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$farmer_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get order details with items
function getOrderDetails($pdo, $order_id) {
    // Get order basic info
    $stmt = $pdo->prepare("
        SELECT o.*, f.name as farmer_name, f.email as farmer_email, f.phone as farmer_phone
        FROM orders o 
        JOIN farmers f ON o.farmer_id = f.id 
        WHERE o.id = ?
    ");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        return null;
    }
    
    // Get order items
    $stmt = $pdo->prepare("
        SELECT oi.*, p.name as product_name, p.price as unit_price
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$order_id]);
    $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $order;
}

// Update order status
function updateOrderStatus($pdo, $order_id, $status) {
    $allowed_statuses = ['pending', 'approved', 'shipped', 'delivered', 'cancelled'];
    
    if (!in_array($status, $allowed_statuses)) {
        return false;
    }
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
    return $stmt->execute([$status, $order_id]);
}

// Get popular products
function getPopularProducts($pdo, $limit = 5) {
    $stmt = $pdo->prepare("
        SELECT p.*, COUNT(oi.product_id) as order_count
        FROM products p
        LEFT JOIN order_items oi ON p.id = oi.product_id
        GROUP BY p.id
        ORDER BY order_count DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Check product availability
function checkProductAvailability($pdo, $product_id, $quantity = 1) {
    $stmt = $pdo->prepare("SELECT stock_quantity FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $product && $product['stock_quantity'] >= $quantity;
}

// Update product stock
function updateProductStock($pdo, $product_id, $quantity) {
    $stmt = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ?, updated_at = NOW() WHERE id = ?");
    return $stmt->execute([$quantity, $product_id]);
}

// Get farmer crop requests
function getFarmerCropRequests($pdo, $farmer_id) {
    $stmt = $pdo->prepare("SELECT * FROM crop_requests WHERE farmer_id = ? ORDER BY created_at DESC");
    $stmt->execute([$farmer_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Log activity
function logActivity($pdo, $user_id, $user_type, $action, $description) {
    $stmt = $pdo->prepare("
        INSERT INTO activity_logs (user_id, user_type, action, description, ip_address, user_agent) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    
    return $stmt->execute([$user_id, $user_type, $action, $description, $ip_address, $user_agent]);
}

// Get admin activity logs
function getAdminActivityLogs($pdo, $limit = 10) {
    $stmt = $pdo->prepare("
        SELECT * FROM activity_logs 
        WHERE user_type = 'admin' 
        ORDER BY created_at DESC 
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Calculate revenue growth percentage
function calculateRevenueGrowth($pdo, $period = 'month') {
    $current_period = $pdo->query("
        SELECT SUM(total_amount) as revenue 
        FROM orders 
        WHERE status = 'delivered' AND 
        " . ($period === 'month' ? "MONTH(created_at) = MONTH(CURDATE())" : "WEEK(created_at) = WEEK(CURDATE())") . "
        AND YEAR(created_at) = YEAR(CURDATE())
    ")->fetchColumn() ?? 0;
    
    $previous_period = $pdo->query("
        SELECT SUM(total_amount) as revenue 
        FROM orders 
        WHERE status = 'delivered' AND 
        " . ($period === 'month' ? "MONTH(created_at) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))" : "WEEK(created_at) = WEEK(DATE_SUB(CURDATE(), INTERVAL 1 WEEK))") . "
        AND YEAR(created_at) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 " . ($period === 'month' ? "MONTH" : "WEEK") . "))
    ")->fetchColumn() ?? 0;
    
    if ($previous_period == 0) {
        return $current_period > 0 ? 100 : 0;
    }
    
    return round((($current_period - $previous_period) / $previous_period) * 100, 1);
}
?>