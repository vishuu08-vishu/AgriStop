<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in as farmer or admin
$isFarmerLoggedIn = isset($_SESSION['farmer_id']);
$isAdminLoggedIn = isset($_SESSION['admin_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriStop - Agricultural Solutions</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="../public/home.php">🌾 AgriStop</a>
                </div>
                <ul class="nav-menu">
                    <?php if (!$isFarmerLoggedIn && !$isAdminLoggedIn): ?>
                        <li class="nav-item"><a href="../public/home.php" class="nav-link">Home</a></li>
                        <li class="nav-item"><a href="../public/market.php" class="nav-link">Market</a></li>
                        <li class="nav-item"><a href="../public/about.php" class="nav-link">About Us</a></li>
                        <li class="nav-item"><a href="../public/contact.php" class="nav-link">Contact Us</a></li>
                        <li class="nav-item"><a href="../auth/farmer_login.php" class="nav-link">Farmer Login</a></li>
                        <li class="nav-item"><a href="../auth/admin_login.php" class="nav-link">Admin Login</a></li>
                    <?php elseif ($isFarmerLoggedIn): ?>
                        <li class="nav-item"><a href="../farmer/dashboard.php" class="nav-link">Dashboard</a></li>
                        <li class="nav-item"><a href="../farmer/buy.php" class="nav-link">Buy Products</a></li>
                        <li class="nav-item"><a href="../farmer/sell_crop.php" class="nav-link">Sell Crops</a></li>
                        <li class="nav-item"><a href="../farmer/orders.php" class="nav-link">My Orders</a></li>
                        <li class="nav-item"><a href="../auth/logout.php" class="nav-link">Logout</a></li>
                    <?php elseif ($isAdminLoggedIn): ?>
                        <li class="nav-item"><a href="../admin/dashboard.php" class="nav-link">Dashboard</a></li>
                        <li class="nav-item"><a href="../admin/products.php" class="nav-link">Products</a></li>
                        <li class="nav-item"><a href="../admin/orders.php" class="nav-link">Orders</a></li>
                        <li class="nav-item">
                            <a href="../auth/logout.php" class="nav-link">Logout</a>
                        </li>
                    <?php elseif ($isAdminLoggedIn): ?>
                        <li class="nav-item"><a href="../admin/dashboard.php" class="nav-link">Dashboard</a></li>
                        <li class="nav-item"><a href="../admin/products.php" class="nav-link">Products</a></li>
                        <li class="nav-item"><a href="../admin/orders.php" class="nav-link">Orders</a></li>
                        <li class="nav-item"><a href="../admin/sell_requests.php" class="nav-link">Crop Requests</a></li>
                        <li class="nav-item">
                            <a href="../auth/logout.php" class="nav-link">Logout</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </ul>
    </header>
    <main>
        <!-- Page content here -->
    </main>
</body>
</html>
