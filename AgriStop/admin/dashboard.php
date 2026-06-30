<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if admin is logged in
adminAuthCheck();

// Get statistics
$farmers_count = $pdo->query("SELECT COUNT(*) FROM farmers")->fetchColumn();
$products_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$orders_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$crop_requests_count = $pdo->query("SELECT COUNT(*) FROM crop_requests")->fetchColumn();

// Get revenue data
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'delivered'")->fetchColumn() ?? 0;
$today_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE DATE(created_at) = CURDATE() AND status = 'delivered'")->fetchColumn() ?? 0;
$month_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE()) AND status = 'delivered'")->fetchColumn() ?? 0;

// Get status counts
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$approved_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'approved'")->fetchColumn();
$shipped_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'shipped'")->fetchColumn();
$delivered_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'delivered'")->fetchColumn();

// Get recent orders
$recent_orders = $pdo->query("SELECT o.*, f.name as farmer_name FROM orders o JOIN farmers f ON o.farmer_id = f.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Get recent crop requests
$recent_crop_requests = $pdo->query("SELECT cr.*, f.name as farmer_name FROM crop_requests cr JOIN farmers f ON cr.farmer_id = f.id ORDER BY cr.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Get monthly revenue for chart
$monthly_revenue = $pdo->query("
    SELECT MONTH(created_at) as month, SUM(total_amount) as revenue 
    FROM orders 
    WHERE YEAR(created_at) = YEAR(CURDATE()) AND status = 'delivered'
    GROUP BY MONTH(created_at) 
    ORDER BY month
")->fetchAll(PDO::FETCH_ASSOC);

// Prepare chart data
$chart_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
$chart_data = array_fill(0, 12, 0);
foreach ($monthly_revenue as $revenue) {
    $chart_data[$revenue['month'] - 1] = $revenue['revenue'];
}
?>

<?php include '../includes/header.php'; ?>

<style>
.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.admin-dashboard-section h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 30px;
    font-size: 2.5rem;
}

/* Welcome Header */
.welcome-header {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3);
}

.welcome-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.welcome-text h2 {
    margin: 0 0 10px 0;
    font-size: 1.8rem;
}

.welcome-text p {
    margin: 0;
    opacity: 0.9;
    font-size: 1.1rem;
}

.dashboard-date {
    background: rgba(255, 255, 255, 0.2);
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border-left: 5px solid;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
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

.stat-card.farmers { border-left-color: #2196f3; }
.stat-card.products { border-left-color: #ff9800; }
.stat-card.orders { border-left-color: #9c27b0; }
.stat-card.requests { border-left-color: #f44336; }
.stat-card.revenue { border-left-color: #4caf50; }
.stat-card.today-revenue { border-left-color: #00bcd4; }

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

.stat-card.farmers .stat-number { color: #2196f3; }
.stat-card.products .stat-number { color: #ff9800; }
.stat-card.orders .stat-number { color: #9c27b0; }
.stat-card.requests .stat-number { color: #f44336; }
.stat-card.revenue .stat-number { color: #4caf50; }
.stat-card.today-revenue .stat-number { color: #00bcd4; }

.stat-trend {
    font-size: 0.9rem;
    font-weight: 600;
}

.trend-up { color: #4caf50; }
.trend-down { color: #f44336; }

/* Dashboard Content */
.dashboard-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    margin-bottom: 40px;
}

/* Chart Section */
.chart-section {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.chart-section h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    font-size: 1.5rem;
}

.chart-container {
    position: relative;
    height: 300px;
    width: 100%;
}

/* Recent Activities */
.recent-activities {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.recent-activities h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    font-size: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.view-all-btn {
    background: #2e7d32;
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.view-all-btn:hover {
    background: #1b5e20;
    transform: translateY(-2px);
}

.activity-list {
    max-height: 400px;
    overflow-y: auto;
}

.activity-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    transition: background-color 0.3s ease;
}

.activity-item:hover {
    background-color: #f8f9fa;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-size: 1.2rem;
}

.activity-icon.order { background: #e3f2fd; color: #2196f3; }
.activity-icon.request { background: #fce4ec; color: #e91e63; }
.activity-icon.farmer { background: #e8f5e8; color: #4caf50; }

.activity-content {
    flex: 1;
}

.activity-title {
    font-weight: 600;
    margin-bottom: 5px;
    color: #333;
}

.activity-desc {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 5px;
}

.activity-time {
    color: #999;
    font-size: 0.8rem;
}

/* Quick Actions */
.quick-actions {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.quick-actions h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    font-size: 1.5rem;
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.action-card {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    text-decoration: none;
    color: #333;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    border-color: #2e7d32;
    background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
}

.action-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
    color: #2e7d32;
}

.action-card h3 {
    margin: 0 0 10px 0;
    font-size: 1.1rem;
}

.action-card p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

/* Status Overview */
.status-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.status-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    cursor: pointer;
}

.status-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}

.status-card.pending { border-top: 4px solid #ff9800; }
.status-card.approved { border-top: 4px solid #2196f3; }
.status-card.shipped { border-top: 4px solid #9c27b0; }
.status-card.delivered { border-top: 4px solid #4caf50; }

.status-count {
    font-size: 2rem;
    font-weight: bold;
    margin: 10px 0;
}

.status-card.pending .status-count { color: #ff9800; }
.status-card.approved .status-count { color: #2196f3; }
.status-card.shipped .status-count { color: #9c27b0; }
.status-card.delivered .status-count { color: #4caf50; }

.status-label {
    color: #666;
    font-weight: 600;
}

/* Tables */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

thead {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
}

th {
    padding: 15px;
    text-align: left;
    font-weight: 600;
    font-size: 0.9rem;
}

td {
    padding: 12px 15px;
    border-bottom: 1px solid #f0f0f0;
}

tbody tr:hover {
    background-color: #f8f9fa;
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

.rupee-price {
    font-weight: bold;
    color: #2e7d32;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .dashboard-content {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .welcome-content {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .action-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .status-overview {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .admin-dashboard-section h1 {
        font-size: 2rem;
    }
    
    .action-grid {
        grid-template-columns: 1fr;
    }
    
    .status-overview {
        grid-template-columns: 1fr;
    }
    
    table {
        font-size: 0.8rem;
    }
    
    th, td {
        padding: 8px 10px;
    }
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.stat-card, .recent-activities, .chart-section, .quick-actions {
    animation: fadeIn 0.6s ease-out;
}

/* Loading animation */
.loading {
    opacity: 0.7;
    pointer-events: none;
}
</style>

<div class="container">
    <section class="admin-dashboard-section">
        <!-- Welcome Header -->
        <div class="welcome-header">
            <div class="welcome-content">
                <div class="welcome-text">
                    <h2>Welcome back, Administrator! 👋</h2>
                    <p>Here's what's happening with your AgriStop platform today.</p>
                </div>
                <div class="dashboard-date">
                    <i class="fas fa-calendar-alt"></i> 
                    <?php echo date('F j, Y'); ?>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card farmers">
                <div class="stat-icon">👨‍🌾</div>
                <h3>Total Farmers</h3>
                <div class="stat-number"><?php echo $farmers_count; ?></div>
                <div class="stat-trend trend-up">+12% this month</div>
            </div>

            <div class="stat-card products">
                <div class="stat-icon">📦</div>
                <h3>Total Products</h3>
                <div class="stat-number"><?php echo $products_count; ?></div>
                <div class="stat-trend trend-up">+5% this week</div>
            </div>

            <div class="stat-card orders">
                <div class="stat-icon">🛒</div>
                <h3>Total Orders</h3>
                <div class="stat-number"><?php echo $orders_count; ?></div>
                <div class="stat-trend trend-up">+8% today</div>
            </div>

            <div class="stat-card requests">
                <div class="stat-icon">🌱</div>
                <h3>Crop Requests</h3>
                <div class="stat-number"><?php echo $crop_requests_count; ?></div>
                <div class="stat-trend trend-up">+15% this month</div>
            </div>

            <div class="stat-card revenue">
                <div class="stat-icon">💰</div>
                <h3>Total Revenue</h3>
                <div class="stat-number rupee-price"><?php echo formatPrice($total_revenue); ?></div>
                <div class="stat-trend trend-up">+20% growth</div>
            </div>

            <div class="stat-card today-revenue">
                <div class="stat-icon">📊</div>
                <h3>Today's Revenue</h3>
                <div class="stat-number rupee-price"><?php echo formatPrice($today_revenue); ?></div>
                <div class="stat-trend trend-up">Active</div>
            </div>
        </div>

        <!-- Order Status Overview -->
        <div class="status-overview">
            <div class="status-card pending" onclick="window.location.href='orders.php?status=pending'">
                <div class="stat-icon">⏳</div>
                <div class="status-count"><?php echo $pending_orders; ?></div>
                <div class="status-label">Pending Orders</div>
            </div>
            <div class="status-card approved" onclick="window.location.href='orders.php?status=approved'">
                <div class="stat-icon">✅</div>
                <div class="status-count"><?php echo $approved_orders; ?></div>
                <div class="status-label">Approved Orders</div>
            </div>
            <div class="status-card shipped" onclick="window.location.href='orders.php?status=shipped'">
                <div class="stat-icon">🚚</div>
                <div class="status-count"><?php echo $shipped_orders; ?></div>
                <div class="status-label">Shipped Orders</div>
            </div>
            <div class="status-card delivered" onclick="window.location.href='orders.php?status=delivered'">
                <div class="stat-icon">🎉</div>
                <div class="status-count"><?php echo $delivered_orders; ?></div>
                <div class="status-label">Delivered Orders</div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="dashboard-content">
            <!-- Left Column: Chart and Recent Orders -->
            <div class="left-column">
                <!-- Revenue Chart -->
                <div class="chart-section">
                    <h2>Monthly Revenue Overview</h2>
                    <div class="chart-container">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="recent-activities">
                    <h2>
                        Recent Orders
                        <a href="orders.php" class="view-all-btn">View All →</a>
                    </h2>
                    
                    <?php if (count($recent_orders) > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Farmer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr onclick="window.location.href='process_order.php?id=<?php echo $order['id']; ?>'" style="cursor: pointer;">
                                        <td>#<?php echo $order['id']; ?></td>
                                        <td><?php echo $order['farmer_name']; ?></td>
                                        <td class="rupee-price"><?php echo formatPrice($order['total_amount']); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px; color: #666;">
                            <div style="font-size: 3rem; margin-bottom: 15px;">📦</div>
                            <h3>No Recent Orders</h3>
                            <p>Orders will appear here when farmers place them.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Recent Activity and Quick Stats -->
            <div class="right-column">
                <!-- Recent Activity -->
                <div class="recent-activities">
                    <h2>Recent Activity</h2>
                    <div class="activity-list">
                        <!-- Recent Orders Activity -->
                        <?php foreach ($recent_orders as $order): ?>
                            <div class="activity-item" onclick="window.location.href='process_order.php?id=<?php echo $order['id']; ?>'">
                                <div class="activity-icon order">
                                    🛒
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">New Order #<?php echo $order['id']; ?></div>
                                    <div class="activity-desc"><?php echo $order['farmer_name']; ?> placed an order</div>
                                    <div class="activity-time"><?php echo timeAgo($order['created_at']); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <!-- Recent Crop Requests Activity -->
                        <?php foreach ($recent_crop_requests as $request): ?>
                            <div class="activity-item" onclick="window.location.href='sell_requests.php'">
                                <div class="activity-icon request">
                                    🌱
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title">Crop Request</div>
                                    <div class="activity-desc"><?php echo $request['farmer_name']; ?> requested <?php echo $request['crop_name']; ?></div>
                                    <div class="activity-time"><?php echo timeAgo($request['created_at']); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="recent-activities">
                    <h2>Quick Stats</h2>
                    <div style="padding: 15px 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                            <span>Monthly Revenue:</span>
                            <strong class="rupee-price"><?php echo formatPrice($month_revenue); ?></strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                            <span>Avg Order Value:</span>
                            <strong class="rupee-price">
                                <?php echo formatPrice($orders_count > 0 ? $total_revenue / $orders_count : 0); ?>
                            </strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                            <span>Delivery Rate:</span>
                            <strong style="color: #4caf50;">
                                <?php echo $orders_count > 0 ? round(($delivered_orders / $orders_count) * 100, 1) : 0; ?>%
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-grid">
                <a href="orders.php" class="action-card">
                    <div class="action-icon">🛒</div>
                    <h3>Manage Orders</h3>
                    <p>View and process all orders</p>
                </a>
                <a href="farmers.php" class="action-card">
                    <div class="action-icon">👨‍🌾</div>
                    <h3>Manage Farmers</h3>
                    <p>View and manage farmers</p>
                </a>
                <a href="products.php" class="action-card">
                    <div class="action-icon">📦</div>
                    <h3>Manage Products</h3>
                    <p>Add or edit products</p>
                </a>
                <a href="sell_requests.php" class="action-card">
                    <div class="action-icon">🌱</div>
                    <h3>Crop Requests</h3>
                    <p>Manage crop selling requests</p>
                </a>

            </div>
        </div>
    </section>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($chart_labels); ?>,
        datasets: [{
            label: 'Monthly Revenue (₹)',
            data: <?php echo json_encode($chart_data); ?>,
            borderColor: '#2e7d32',
            backgroundColor: 'rgba(46, 125, 50, 0.1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#2e7d32',
            pointBorderColor: '#ffffff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                callbacks: {
                    label: function(context) {
                        return 'Revenue: ₹' + context.parsed.y.toLocaleString('en-IN');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₹' + value.toLocaleString('en-IN');
                    }
                }
            }
        },
        interaction: {
            mode: 'nearest',
            axis: 'x',
            intersect: false
        }
    }
});

// Add interactive features
document.addEventListener('DOMContentLoaded', function() {
    // Add loading states
    const links = document.querySelectorAll('a');
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            if (this.getAttribute('href') && !this.getAttribute('href').startsWith('#')) {
                this.classList.add('loading');
            }
        });
    });

    // Auto-refresh dashboard every 5 minutes
    setInterval(() => {
        window.location.reload();
    }, 300000); // 5 minutes

    // Add click effects to stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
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
        const dateString = now.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        const dateElement = document.querySelector('.dashboard-date');
        if (dateElement) {
            dateElement.innerHTML = `<i class="fas fa-calendar-alt"></i> ${dateString} | ${timeString}`;
        }
    }

    // Update clock every second
    setInterval(updateClock, 1000);
    updateClock();

    // Add smooth scrolling for activity lists
    const activityLists = document.querySelectorAll('.activity-list');
    activityLists.forEach(list => {
        list.addEventListener('scroll', function() {
            const scrollPercent = (this.scrollTop / (this.scrollHeight - this.clientHeight)) * 100;
            if (scrollPercent > 80) {
                this.style.boxShadow = 'inset 0 -10px 10px -10px rgba(0,0,0,0.1)';
            } else {
                this.style.boxShadow = 'none';
            }
        });
    });
});

// Search functionality
function searchDashboard(query) {
    const elements = document.querySelectorAll('.activity-item, .stat-card, table tr');
    elements.forEach(element => {
        const text = element.textContent.toLowerCase();
        if (text.includes(query.toLowerCase())) {
            element.style.display = '';
            element.style.backgroundColor = query ? '#fff3cd' : '';
        } else if (element.tagName === 'TR' && !element.querySelector('th')) {
            element.style.display = query ? 'none' : '';
        }
    });
}

// Export dashboard data
function exportDashboardData() {
    const data = {
        farmers: <?php echo $farmers_count; ?>,
        products: <?php echo $products_count; ?>,
        orders: <?php echo $orders_count; ?>,
        revenue: <?php echo $total_revenue; ?>,
        timestamp: new Date().toISOString()
    };
    
    const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `agristop-dashboard-${new Date().toISOString().split('T')[0]}.json`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}
</script>

<?php include '../includes/footer.php'; ?>