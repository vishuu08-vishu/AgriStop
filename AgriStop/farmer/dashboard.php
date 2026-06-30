<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if farmer is logged in
farmerAuthCheck();

// Get farmer details
$farmer = getFarmerDetails($pdo, $_SESSION['farmer_id']);

// Get additional stats - CORRECTED QUERIES
$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE farmer_id = ?");
$stmt->execute([$_SESSION['farmer_id']]);
$total_orders = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE farmer_id = ? AND status = 'pending'");
$stmt->execute([$_SESSION['farmer_id']]);
$pending_orders = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM crop_requests WHERE farmer_id = ?");
$stmt->execute([$_SESSION['farmer_id']]);
$total_requests = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT SUM(total_amount) FROM orders WHERE farmer_id = ? AND status = 'delivered'");
$stmt->execute([$_SESSION['farmer_id']]);
$total_spent = $stmt->fetchColumn() ?? 0;

// Get farmer's recent orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE farmer_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$_SESSION['farmer_id']]);
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get farmer's recent crop requests
$stmt = $pdo->prepare("SELECT * FROM crop_requests WHERE farmer_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$_SESSION['farmer_id']]);
$recent_crop_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<style>
:root {
    --primary: #2e8b57;
    --primary-dark: #1f6b47;
    --secondary: #ffd700;
    --secondary-dark: #e6c200;
    --accent: #3cb371;
    --white: #ffffff;
    --light: #f8f9fa;
    --dark: #1a1a1a;
    --text: #333333;
    --shadow: 0 8px 30px rgba(0,0,0,0.1);
    --transition: all 0.3s ease;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.dashboard-section {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow);
    margin-top: 20px;
}

.dashboard-section h1 {
    color: var(--primary);
    margin-bottom: 10px;
    font-size: 2.5rem;
    font-weight: 700;
}

.dashboard-section > p {
    color: var(--text);
    font-size: 1.2rem;
    margin-bottom: 30px;
    opacity: 0.8;
}

/* Welcome Header */
.welcome-header {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: var(--white);
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    position: relative;
    overflow: hidden;
}

.welcome-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.1)" points="0,1000 1000,0 1000,1000"/></svg>');
}

.welcome-content {
    position: relative;
    z-index: 2;
}

.welcome-content h2 {
    margin: 0 0 10px 0;
    font-size: 1.8rem;
}

.welcome-content p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.1rem;
}

.dashboard-date {
    background: rgba(255, 255, 255, 0.2);
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    display: inline-block;
    margin-top: 15px;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: var(--white);
    padding: 25px;
    border-radius: 15px;
    box-shadow: var(--shadow);
    border-left: 5px solid;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 80px;
    height: 80px;
    background: rgba(0,0,0,0.03);
    border-radius: 0 0 0 100%;
}

.stat-card.orders { border-left-color: #2196f3; }
.stat-card.pending { border-left-color: #ff9800; }
.stat-card.requests { border-left-color: #9c27b0; }
.stat-card.revenue { border-left-color: #4caf50; }

.stat-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
    opacity: 0.8;
}

.stat-card h3 {
    color: #666;
    margin-bottom: 10px;
    font-size: 1rem;
    font-weight: 600;
}

.stat-card .stat-number {
    font-size: 2.2rem;
    font-weight: bold;
    margin-bottom: 5px;
}

.stat-card.orders .stat-number { color: #2196f3; }
.stat-card.pending .stat-number { color: #ff9800; }
.stat-card.requests .stat-number { color: #9c27b0; }
.stat-card.revenue .stat-number { color: #4caf50; }

.stat-trend {
    font-size: 0.9rem;
    font-weight: 600;
}

.trend-up { color: #4caf50; }
.trend-down { color: #f44336; }

/* Quick Actions */
.quick-actions {
    margin-bottom: 40px;
}

.quick-actions h2 {
    color: var(--primary);
    margin-bottom: 20px;
    font-size: 1.8rem;
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

.action-card {
    background: linear-gradient(135deg, var(--white), var(--light));
    padding: 30px;
    border-radius: 15px;
    text-decoration: none;
    color: var(--text);
    transition: var(--transition);
    border: 2px solid transparent;
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
}

.action-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(46, 139, 87, 0.1), transparent);
    transition: var(--transition);
}

.action-card:hover::before {
    left: 100%;
}

.action-card:hover {
    transform: translateY(-8px);
    border-color: var(--primary);
    box-shadow: 0 15px 40px rgba(46, 139, 87, 0.2);
}

.action-icon {
    font-size: 3rem;
    margin-bottom: 15px;
    color: var(--primary);
    transition: var(--transition);
}

.action-card:hover .action-icon {
    transform: scale(1.1) rotate(5deg);
}

.action-card h3 {
    color: var(--primary);
    margin-bottom: 10px;
    font-size: 1.4rem;
    font-weight: 600;
}

.action-card p {
    color: #666;
    margin: 0;
    line-height: 1.5;
}

/* Recent Activities */
.recent-activities {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-top: 40px;
}

.activity-section {
    background: var(--white);
    padding: 25px;
    border-radius: 15px;
    box-shadow: var(--shadow);
}

.activity-section h2 {
    color: var(--primary);
    margin-bottom: 20px;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.view-all-btn {
    background: var(--primary);
    color: var(--white);
    padding: 8px 16px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: var(--transition);
}

.view-all-btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

/* Tables */
.activity-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.activity-table th {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: var(--white);
    padding: 15px;
    text-align: left;
    font-weight: 600;
    font-size: 0.9rem;
}

.activity-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #f0f0f0;
    transition: var(--transition);
}

.activity-table tbody tr {
    cursor: pointer;
    transition: var(--transition);
}

.activity-table tbody tr:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
}

.order-id {
    font-weight: bold;
    color: var(--primary);
}

.rupee-price {
    font-weight: bold;
    color: var(--primary);
    font-family: Arial, sans-serif;
}

.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: capitalize;
}

.status-pending { background: #fff3cd; color: #856404; }
.status-approved { background: #d1ecf1; color: #0c5460; }
.status-shipped { background: #e2e3e5; color: #383d41; }
.status-delivered { background: #d4edda; color: #155724; }
.status-rejected { background: #f8d7da; color: #721c24; }

/* Empty State */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #666;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    color: var(--primary);
    margin-bottom: 10px;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease;
}

.animate-on-scroll.animated {
    opacity: 1;
    transform: translateY(0);
}

/* Responsive Design */
@media (max-width: 1024px) {
    .recent-activities {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .action-grid {
        grid-template-columns: 1fr;
    }
    
    .welcome-content h2 {
        font-size: 1.5rem;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .dashboard-section h1 {
        font-size: 2rem;
    }
    
    .activity-table {
        font-size: 0.8rem;
    }
    
    .activity-table th,
    .activity-table td {
        padding: 8px 10px;
    }
}

/* Loading Animation */
.loading {
    opacity: 0.7;
    pointer-events: none;
}
</style>

<div class="container">
    <section class="dashboard-section">
        <!-- Welcome Header -->
        <div class="welcome-header">
            <div class="welcome-content">
                <h2>Welcome back, <?php echo htmlspecialchars($farmer['name']); ?>! 👋</h2>
                <p>Here's your farming dashboard with all the latest updates and activities.</p>
                <div class="dashboard-date">
                    <i class="fas fa-calendar-alt"></i> 
                    <?php echo date('F j, Y'); ?>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card orders animate-on-scroll" onclick="window.location.href='orders.php'">
                <div class="stat-icon">📦</div>
                <h3>Total Orders</h3>
                <div class="stat-number"><?php echo $total_orders; ?></div>
                <div class="stat-trend trend-up">Active</div>
            </div>

            <div class="stat-card pending animate-on-scroll" onclick="window.location.href='orders.php?status=pending'">
                <div class="stat-icon">⏳</div>
                <h3>Pending Orders</h3>
                <div class="stat-number"><?php echo $pending_orders; ?></div>
                <div class="stat-trend trend-up">Needs attention</div>
            </div>

            <div class="stat-card requests animate-on-scroll" onclick="window.location.href='sell_requests.php'">
                <div class="stat-icon">🌱</div>
                <h3>Crop Requests</h3>
                <div class="stat-number"><?php echo $total_requests; ?></div>
                <div class="stat-trend trend-up">Manage requests</div>
            </div>

            <div class="stat-card revenue animate-on-scroll">
                <div class="stat-icon">💰</div>
                <h3>Total Spent</h3>
                <div class="stat-number rupee-price"><?php echo formatPrice($total_spent); ?></div>
                <div class="stat-trend trend-up">Lifetime</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-grid">
                <a href="buy.php" class="action-card animate-on-scroll">
                    <div class="action-icon">🛒</div>
                    <h3>Buy Products</h3>
                    <p>Purchase high-quality seeds, fertilizers, pesticides, and farming tools</p>
                </a>
                <a href="sell_crop.php" class="action-card animate-on-scroll">
                    <div class="action-icon">🌾</div>
                    <h3>Sell Your Crops</h3>
                    <p>List your harvested crops for sale and connect with buyers directly</p>
                </a>
                <a href="orders.php" class="action-card animate-on-scroll">
                    <div class="action-icon">📋</div>
                    <h3>My Orders</h3>
                    <p>Track your orders, view history, and manage your purchases</p>
                </a>
                <a href="sell_requests.php" class="action-card animate-on-scroll">
                    <div class="action-icon">📊</div>
                    <h3>Crop Requests</h3>
                    <p>Manage your crop selling requests and track their status</p>
                </a>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="recent-activities">
            <!-- Recent Orders -->
            <div class="activity-section animate-on-scroll">
                <h2>
                    Recent Orders
                    <a href="orders.php" class="view-all-btn">View All →</a>
                </h2>
                
                <?php if (count($recent_orders) > 0): ?>
                    <table class="activity-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                                <tr onclick="window.location.href='track_order.php?id=<?php echo $order['id']; ?>'">
                                    <td class="order-id">#<?php echo $order['id']; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                    <td class="rupee-price"><?php echo formatPrice($order['total_amount']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['status']; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>No Orders Yet</h3>
                        <p>Start shopping for farming supplies!</p>
                        <a href="buy.php" class="view-all-btn" style="margin-top: 15px;">Start Shopping</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Recent Crop Requests -->
            <div class="activity-section animate-on-scroll">
                <h2>
                    Recent Crop Requests
                    <a href="sell_requests.php" class="view-all-btn">View All →</a>
                </h2>
                
                <?php if (count($recent_crop_requests) > 0): ?>
                    <table class="activity-table">
                        <thead>
                            <tr>
                                <th>Crop Name</th>
                                <th>Quantity</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_crop_requests as $request): ?>
                                <tr onclick="window.location.href='sell_request_details.php?id=<?php echo $request['id']; ?>'">
                                    <td><strong><?php echo htmlspecialchars($request['crop_name']); ?></strong></td>
                                    <td><?php echo $request['quantity']; ?> kg</td>
                                    <td><?php echo date('M j, Y', strtotime($request['created_at'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $request['status']; ?>">
                                            <?php echo ucfirst($request['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-seedling"></i>
                        <h3>No Crop Requests</h3>
                        <p>Start selling your harvested crops!</p>
                        <a href="sell_crop.php" class="view-all-btn" style="margin-top: 15px;">Sell Crops</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<script>
// Scroll Animations
function animateOnScroll() {
    const elements = document.querySelectorAll('.animate-on-scroll');
    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        if (elementTop < windowHeight - 100) {
            element.classList.add('animated');
        }
    });
}

// Initialize animations
window.addEventListener('scroll', animateOnScroll);
window.addEventListener('load', animateOnScroll);

// Add loading states to links
document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', function(e) {
        if (this.getAttribute('href') && !this.getAttribute('href').startsWith('#')) {
            this.classList.add('loading');
        }
    });
});

// Real-time clock update
function updateClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit',
        second: '2-digit',
        hour12: true 
    });
    
    const dateElement = document.querySelector('.dashboard-date');
    if (dateElement) {
        dateElement.innerHTML = `<i class="fas fa-calendar-alt"></i> ${now.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })} | ${timeString}`;
    }
}

// Update clock every second
setInterval(updateClock, 1000);
updateClock();

// Auto-refresh dashboard every 2 minutes
setInterval(() => {
    window.location.reload();
}, 120000);

// Add click effects to stat cards
document.querySelectorAll('.stat-card').forEach(card => {
    card.addEventListener('click', function() {
        this.style.transform = 'scale(0.95)';
        setTimeout(() => {
            this.style.transform = '';
        }, 150);
    });
});

// Add hover effects to table rows
document.querySelectorAll('.activity-table tbody tr').forEach(row => {
    row.addEventListener('mouseenter', function() {
        this.style.backgroundColor = '#f8f9fa';
    });
    
    row.addEventListener('mouseleave', function() {
        this.style.backgroundColor = '';
    });
});
</script>

<?php include '../includes/footer.php'; ?>