<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if admin is logged in
adminAuthCheck();

// Get filter parameters
$status_filter = isset($_GET['status']) ? sanitizeInput($_GET['status']) : '';
$date_filter = isset($_GET['date']) ? sanitizeInput($_GET['date']) : '';
$search_query = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';

// Build query with filters
$query = "
    SELECT o.*, f.name as farmer_name, f.email as farmer_email, f.phone as farmer_phone 
    FROM orders o 
    JOIN farmers f ON o.farmer_id = f.id 
    WHERE 1=1
";

$params = [];

// Apply status filter
if (!empty($status_filter)) {
    $query .= " AND o.status = ?";
    $params[] = $status_filter;
}

// Apply date filter
if (!empty($date_filter)) {
    $query .= " AND DATE(o.created_at) = ?";
    $params[] = $date_filter;
}

// Apply search filter
if (!empty($search_query)) {
    $query .= " AND (o.id LIKE ? OR f.name LIKE ? OR f.email LIKE ? OR f.phone LIKE ?)";
    $search_param = "%$search_query%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$query .= " ORDER BY o.created_at DESC";

// Get filtered orders
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate statistics
$total_orders = count($orders);
$pending_orders = 0;
$approved_orders = 0;
$shipped_orders = 0;
$delivered_orders = 0;
$total_revenue = 0;

foreach ($orders as $order) {
    $total_revenue += $order['total_amount'];
    switch ($order['status']) {
        case 'pending': $pending_orders++; break;
        case 'approved': $approved_orders++; break;
        case 'shipped': $shipped_orders++; break;
        case 'delivered': $delivered_orders++; break;
    }
}

// Get total counts for all orders (for quick filters)
$total_counts_stmt = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(status = 'pending') as pending,
        SUM(status = 'approved') as approved,
        SUM(status = 'shipped') as shipped,
        SUM(status = 'delivered') as delivered
    FROM orders
");
$total_counts = $total_counts_stmt->fetch(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<style>
.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.admin-orders-section h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 30px;
    font-size: 2.5rem;
}

.stats-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    border-left: 4px solid #2e7d32;
    transition: transform 0.3s ease;
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-card h3 {
    color: #666;
    margin-bottom: 10px;
    font-size: 1rem;
}

.stat-card p {
    font-size: 2rem;
    font-weight: bold;
    color: #2e7d32;
    margin: 0;
}

.stat-card.revenue {
    border-left-color: #4caf50;
    background: linear-gradient(135deg, #f8fff8, #e8f5e8);
}

.stat-card.pending {
    border-left-color: #ff9800;
    background: linear-gradient(135deg, #fff8f0, #fff3e0);
}

.stat-card.approved {
    border-left-color: #2196f3;
    background: linear-gradient(135deg, #f0f8ff, #e3f2fd);
}

.stat-card.shipped {
    border-left-color: #9c27b0;
    background: linear-gradient(135deg, #f8f0ff, #f3e5f5);
}

.stat-card.delivered {
    border-left-color: #4caf50;
    background: linear-gradient(135deg, #f0fff0, #e8f5e8);
}

.orders-table-container {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table th {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
    font-size: 1rem;
}

.orders-table td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.orders-table tr:hover {
    background-color: #f8f9fa;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

.order-id {
    font-weight: bold;
    color: #2e7d32;
}

.farmer-info {
    line-height: 1.4;
}

.farmer-name {
    font-weight: 600;
    color: #333;
}

.farmer-contact {
    font-size: 0.9rem;
    color: #666;
}

.order-amount {
    font-weight: bold;
    color: #2e7d32;
    font-size: 1.1rem;
}

.order-date {
    color: #666;
    font-size: 0.9rem;
}

.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: capitalize;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-approved {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

.status-shipped {
    background: #e2e3e5;
    color: #383d41;
    border: 1px solid #d6d8db;
}

.status-delivered {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
}

.btn-primary {
    background: #2196f3;
    color: white;
}

.btn-primary:hover {
    background: #1976d2;
    transform: translateY(-2px);
}

.btn-success {
    background: #4caf50;
    color: white;
}

.btn-success:hover {
    background: #45a049;
    transform: translateY(-2px);
}

.payment-method {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.payment-upi {
    background: #e8f5e8;
    color: #2e7d32;
    border: 1px solid #4caf50;
}

.payment-cod {
    background: #fff3e0;
    color: #ef6c00;
    border: 1px solid #ff9800;
}

.delivery-info {
    font-size: 0.85rem;
    color: #666;
    line-height: 1.3;
}

.delivery-address {
    margin-top: 5px;
    color: #888;
}

.no-orders {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.no-orders h3 {
    margin-bottom: 15px;
    color: #2e7d32;
}

/* Filter and Search */
.filter-section {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filter-row {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    align-items: end;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.filter-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

.filter-group select,
.filter-group input {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    font-size: 0.9rem;
}

.filter-actions {
    display: flex;
    gap: 10px;
}

.btn-clear {
    background: #6c757d;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-clear:hover {
    background: #5a6268;
}

/* Quick Status Filters */
.quick-filters {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.quick-filter {
    padding: 10px 20px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    text-decoration: none;
    color: #495057;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 5px;
}

.quick-filter:hover,
.quick-filter.active {
    background: #e9ecef;
    border-color: #2e7d32;
    color: #2e7d32;
}

/* Rupee price styling */
.rupee-price {
    font-family: Arial, sans-serif;
}

/* Order actions */
.order-actions {
    display: flex;
    gap: 5px;
    flex-direction: column;
}

/* Summary section */
.summary-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-top: 30px;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.summary-item {
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.summary-item h4 {
    margin: 0 0 10px 0;
    color: #2e7d32;
}

.summary-value {
    font-size: 1.2rem;
    font-weight: bold;
    color: #2e7d32;
}

/* Active filters indicator */
.active-filters {
    background: #e3f2fd;
    padding: 10px 15px;
    border-radius: 6px;
    margin-bottom: 15px;
    border-left: 4px solid #2196f3;
}

.active-filters span {
    background: #2196f3;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    margin-right: 8px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .stats-cards {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .orders-table {
        font-size: 0.9rem;
    }
    
    .orders-table th,
    .orders-table td {
        padding: 10px 8px;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 5px;
    }
    
    .btn {
        padding: 6px 12px;
        font-size: 0.8rem;
    }
    
    .filter-row {
        flex-direction: column;
    }
    
    .filter-group {
        min-width: 100%;
    }
}

@media (max-width: 480px) {
    .admin-orders-section h1 {
        font-size: 2rem;
    }
    
    .stats-cards {
        grid-template-columns: 1fr;
    }
    
    .orders-table {
        font-size: 0.8rem;
    }
    
    .farmer-info {
        font-size: 0.8rem;
    }
}
</style>

<div class="container">
    <section class="admin-orders-section">
        <h1>Manage Orders</h1>
        
        <!-- Statistics Cards -->
        <div class="stats-cards">
            <div class="stat-card revenue">
                <h3>Total Revenue</h3>
                <p class="rupee-price"><?php echo formatPrice($total_revenue); ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Orders</h3>
                <p><?php echo $total_counts['total']; ?></p>
            </div>
            <div class="stat-card pending">
                <h3>Pending Orders</h3>
                <p><?php echo $total_counts['pending']; ?></p>
            </div>
            <div class="stat-card approved">
                <h3>Approved Orders</h3>
                <p><?php echo $total_counts['approved']; ?></p>
            </div>
            <div class="stat-card shipped">
                <h3>Shipped Orders</h3>
                <p><?php echo $total_counts['shipped']; ?></p>
            </div>
            <div class="stat-card delivered">
                <h3>Delivered Orders</h3>
                <p><?php echo $total_counts['delivered']; ?></p>
            </div>
        </div>

        <!-- Active Filters Indicator -->
        <?php if (!empty($status_filter) || !empty($date_filter) || !empty($search_query)): ?>
            <div class="active-filters">
                <strong>Active Filters:</strong>
                <?php if (!empty($status_filter)): ?>
                    <span>Status: <?php echo ucfirst($status_filter); ?></span>
                <?php endif; ?>
                <?php if (!empty($date_filter)): ?>
                    <span>Date: <?php echo $date_filter; ?></span>
                <?php endif; ?>
                <?php if (!empty($search_query)): ?>
                    <span>Search: "<?php echo htmlspecialchars($search_query); ?>"</span>
                <?php endif; ?>
                <a href="orders.php" class="btn-clear" style="margin-left: 10px;">Clear All</a>
            </div>
        <?php endif; ?>

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="orders.php" id="filterForm">
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="status">Filter by Status</label>
                        <select id="status" name="status">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo $status_filter == 'approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="shipped" <?php echo $status_filter == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo $status_filter == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="date">Filter by Date</label>
                        <input type="date" id="date" name="date" value="<?php echo $date_filter; ?>">
                    </div>
                    <div class="filter-group">
                        <label for="search">Search Orders</label>
                        <input type="text" id="search" name="search" placeholder="Search by order ID, farmer name..." value="<?php echo htmlspecialchars($search_query); ?>">
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="orders.php" class="btn-clear">Clear</a>
                    </div>
                </div>
            </form>
        </div>
        
        <?php if (count($orders) > 0): ?>
            <div class="orders-table-container">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Farmer Details</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Delivery Info</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>
                                    <span class="order-id">#<?php echo $order['id']; ?></span>
                                </td>
                                <td>
                                    <div class="farmer-info">
                                        <div class="farmer-name"><?php echo $order['farmer_name']; ?></div>
                                        <div class="farmer-contact">
                                            📧 <?php echo $order['farmer_email']; ?><br>
                                            📞 <?php echo $order['farmer_phone']; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="order-amount rupee-price"><?php echo formatPrice($order['total_amount']); ?></span>
                                </td>
                                <td>
                                    <span class="payment-method payment-<?php echo $order['payment_method']; ?>">
                                        <?php echo strtoupper($order['payment_method']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php if ($order['status'] == 'pending'): ?>⏳
                                        <?php elseif ($order['status'] == 'approved'): ?>✅
                                        <?php elseif ($order['status'] == 'shipped'): ?>🚚
                                        <?php elseif ($order['status'] == 'delivered'): ?>🎉
                                        <?php endif; ?>
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="order-date">
                                        <?php echo date('M j, Y', strtotime($order['created_at'])); ?><br>
                                        <small><?php echo date('g:i A', strtotime($order['created_at'])); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div class="delivery-info">
                                        <strong><?php echo $order['delivery_name']; ?></strong><br>
                                        📞 <?php echo $order['delivery_phone']; ?>
                                        <?php if ($order['delivery_pincode']): ?>
                                            <br>📍 <?php echo $order['delivery_city'] ? $order['delivery_city'] . ', ' : ''; ?><?php echo $order['delivery_state']; ?>
                                            <br>📮 <?php echo $order['delivery_pincode']; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="order-actions">
                                        <a href="update_tracking.php?id=<?php echo $order['id']; ?>" class="btn btn-primary">
                                            ⚙️ Process Order
                                        </a>
                                        <?php if ($order['status'] == 'delivered'): ?>
                                            <span class="btn btn-success" style="cursor: default;">
                                                ✅ Completed
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Summary Section -->
            <div class="summary-section">
                <h3 style="color: #2e7d32; margin-bottom: 20px;">📊 Orders Summary</h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <h4>💰 Total Revenue</h4>
                        <div class="summary-value rupee-price"><?php echo formatPrice($total_revenue); ?></div>
                    </div>
                    <div class="summary-item">
                        <h4>📦 Average Order Value</h4>
                        <div class="summary-value rupee-price">
                            <?php echo formatPrice($total_orders > 0 ? $total_revenue / $total_orders : 0); ?>
                        </div>
                    </div>
                    <div class="summary-item">
                        <h4>🔄 Conversion Rate</h4>
                        <div class="summary-value">
                            <?php echo $total_counts['total'] > 0 ? round(($total_counts['delivered'] / $total_counts['total']) * 100, 1) : 0; ?>%
                        </div>
                    </div>
                    <div class="summary-item">
                        <h4>📱 UPI Payments</h4>
                        <div class="summary-value">
                            <?php
                            $upi_orders_stmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE payment_method = 'upi'");
                            $upi_orders = $upi_orders_stmt->fetch(PDO::FETCH_ASSOC)['count'];
                            echo $upi_orders . ' (' . ($total_counts['total'] > 0 ? round(($upi_orders / $total_counts['total']) * 100, 1) : 0) . '%)';
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <div class="no-orders">
                <h3>No Orders Found</h3>
                <p>
                    <?php if (!empty($status_filter) || !empty($date_filter) || !empty($search_query)): ?>
                        No orders match your current filters. 
                        <a href="orders.php" style="color: #2e7d32; text-decoration: underline;">Clear filters</a> to see all orders.
                    <?php else: ?>
                        There are no orders in the system yet. Orders will appear here when farmers place them.
                    <?php endif; ?>
                </p>
                <div style="margin-top: 20px; font-size: 4rem;">📦</div>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add click effect to stat cards
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(card => {
        card.addEventListener('click', function() {
            const h3 = this.querySelector('h3');
            if (h3) {
                const status = h3.textContent.toLowerCase();
                if (status.includes('pending')) {
                    window.location.href = 'orders.php?status=pending';
                } else if (status.includes('approved')) {
                    window.location.href = 'orders.php?status=approved';
                } else if (status.includes('shipped')) {
                    window.location.href = 'orders.php?status=shipped';
                } else if (status.includes('delivered')) {
                    window.location.href = 'orders.php?status=delivered';
                } else if (status.includes('total orders') || status.includes('total revenue')) {
                    window.location.href = 'orders.php';
                }
            }
        });
    });

    // Add status color coding to rows
    const rows = document.querySelectorAll('.orders-table tbody tr');
    rows.forEach(row => {
        const statusCell = row.querySelector('.status-badge');
        if (statusCell) {
            const status = statusCell.className.includes('pending') ? 'pending' :
                          statusCell.className.includes('approved') ? 'approved' :
                          statusCell.className.includes('shipped') ? 'shipped' : 'delivered';
            
            if (status === 'pending') {
                row.style.borderLeft = '4px solid #ff9800';
            } else if (status === 'approved') {
                row.style.borderLeft = '4px solid #2196f3';
            } else if (status === 'shipped') {
                row.style.borderLeft = '4px solid #9c27b0';
            } else if (status === 'delivered') {
                row.style.borderLeft = '4px solid #4caf50';
            }
        }
    });

    // Auto-submit form when filters change (optional)
    const filterForm = document.getElementById('filterForm');
    const statusSelect = document.getElementById('status');
    const dateInput = document.getElementById('date');
    
    // Uncomment below if you want auto-submit on change
    /*
    statusSelect.addEventListener('change', function() {
        filterForm.submit();
    });
    
    dateInput.addEventListener('change', function() {
        filterForm.submit();
    });
    */
});
</script>

<?php include '../includes/footer.php'; ?>