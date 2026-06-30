<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if farmer is logged in
farmerAuthCheck();

// Get all orders for this farmer
$stmt = $pdo->prepare("SELECT * FROM orders WHERE farmer_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['farmer_id']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate order statistics
$total_orders = count($orders);
$pending_orders = 0;
$approved_orders = 0;
$shipped_orders = 0;
$delivered_orders = 0;
$total_spent = 0;

foreach ($orders as $order) {
    $total_spent += $order['total_amount'];
    switch ($order['status']) {
        case 'pending': $pending_orders++; break;
        case 'approved': $approved_orders++; break;
        case 'shipped': $shipped_orders++; break;
        case 'delivered': $delivered_orders++; break;
    }
}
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
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.orders-section {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow);
    margin-top: 20px;
}

.orders-section h1 {
    color: var(--primary);
    margin-bottom: 30px;
    font-size: 2.5rem;
    font-weight: 700;
    text-align: center;
}

/* Alert Messages */
.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    font-weight: 500;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

/* Stats Overview */
.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.stat-card {
    background: var(--white);
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    box-shadow: var(--shadow);
    border-top: 4px solid;
    transition: var(--transition);
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
}

.stat-card.total { border-top-color: #2196f3; }
.stat-card.pending { border-top-color: #ff9800; }
.stat-card.approved { border-top-color: #9c27b0; }
.stat-card.shipped { border-top-color: #00bcd4; }
.stat-card.delivered { border-top-color: #4caf50; }

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 10px;
    display: block;
}

.stat-card.total .stat-number { color: #2196f3; }
.stat-card.pending .stat-number { color: #ff9800; }
.stat-card.approved .stat-number { color: #9c27b0; }
.stat-card.shipped .stat-number { color: #00bcd4; }
.stat-card.delivered .stat-number { color: #4caf50; }

.stat-label {
    color: #666;
    font-weight: 600;
    font-size: 0.9rem;
}

/* Orders List */
.orders-list {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.order-card {
    background: var(--white);
    border-radius: 15px;
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: var(--transition);
    border: 2px solid transparent;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    border-color: var(--primary);
}

.order-header {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: var(--white);
    padding: 25px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 15px;
}

.order-header h3 {
    margin: 0 0 8px 0;
    font-size: 1.4rem;
    font-weight: 600;
}

.order-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

.order-status {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.order-status.pending { background: #fff3cd; color: #856404; }
.order-status.approved { background: #d1ecf1; color: #0c5460; }
.order-status.shipped { background: #e2e3e5; color: #383d41; }
.order-status.delivered { background: #d4edda; color: #155724; }

.order-details {
    padding: 25px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.detail-label {
    font-weight: 600;
    color: #666;
    font-size: 0.9rem;
}

.detail-value {
    color: var(--text);
    font-weight: 500;
}

.rupee-price {
    font-weight: bold;
    color: var(--primary);
    font-family: Arial, sans-serif;
}

.order-actions {
    padding: 20px 25px;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    align-items: center;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    font-size: 0.9rem;
}

.btn-secondary {
    background: #2196f3;
    color: var(--white);
}

.btn-secondary:hover {
    background: #1976d2;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(33, 150, 243, 0.3);
}

.btn-outline {
    background: transparent;
    border: 2px solid #6c757d;
    color: #6c757d;
}

.btn-outline:hover {
    background: #6c757d;
    color: var(--white);
    transform: translateY(-2px);
}

.btn-success {
    background: #4caf50;
    color: var(--white);
}

.btn-success:hover {
    background: #45a049;
    transform: translateY(-2px);
}

/* Order Items */
.order-items {
    padding: 0 25px 25px;
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.order-items h4 {
    color: var(--primary);
    margin-bottom: 20px;
    font-size: 1.2rem;
    font-weight: 600;
}

.items-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.order-item {
    display: flex;
    gap: 15px;
    padding: 20px;
    background: var(--light);
    border-radius: 10px;
    border: 1px solid #e9ecef;
    transition: var(--transition);
}

.order-item:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

.order-item img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid var(--primary);
}

.order-item-content {
    flex: 1;
}

.order-item-content h5 {
    margin: 0 0 8px 0;
    color: var(--text);
    font-size: 1rem;
    font-weight: 600;
}

.order-item-content p {
    margin: 4px 0;
    color: #666;
    font-size: 0.9rem;
}

.order-item-price {
    font-weight: bold;
    color: var(--primary);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.5;
    color: var(--primary);
}

.empty-state h3 {
    color: var(--primary);
    margin-bottom: 15px;
    font-size: 1.5rem;
}

.empty-state p {
    margin-bottom: 25px;
    font-size: 1.1rem;
}

.empty-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    background: var(--primary);
    color: var(--white);
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    transition: var(--transition);
}

.empty-btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(46, 139, 87, 0.3);
}

/* Filter Section */
.filter-section {
    background: var(--white);
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: var(--shadow);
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
    color: var(--text);
}

.filter-group select {
    width: 100%;
    padding: 12px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 0.9rem;
    transition: var(--transition);
}

.filter-group select:focus {
    border-color: var(--primary);
    outline: none;
}

/* Quick Filters */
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
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 5px;
}

.quick-filter:hover,
.quick-filter.active {
    background: var(--primary);
    border-color: var(--primary);
    color: var(--white);
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .order-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .order-details {
        grid-template-columns: 1fr;
    }
    
    .order-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .btn {
        justify-content: center;
    }
    
    .items-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-overview {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .orders-section h1 {
        font-size: 2rem;
    }
    
    .stats-overview {
        grid-template-columns: 1fr;
    }
    
    .order-item {
        flex-direction: column;
        text-align: center;
    }
    
    .order-item img {
        align-self: center;
    }
}

/* Loading Animation */
.loading {
    opacity: 0.7;
    pointer-events: none;
}

/* Animations */
.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease;
}

.animate-on-scroll.animated {
    opacity: 1;
    transform: translateY(0);
}
</style>

<div class="container">
    <section class="orders-section">
        <h1>My Orders 📦</h1>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Overview -->
        <div class="stats-overview">
            <div class="stat-card total animate-on-scroll" onclick="filterOrders('all')">
                <span class="stat-number"><?php echo $total_orders; ?></span>
                <span class="stat-label">Total Orders</span>
            </div>
            <div class="stat-card pending animate-on-scroll" onclick="filterOrders('pending')">
                <span class="stat-number"><?php echo $pending_orders; ?></span>
                <span class="stat-label">Pending</span>
            </div>
            <div class="stat-card approved animate-on-scroll" onclick="filterOrders('approved')">
                <span class="stat-number"><?php echo $approved_orders; ?></span>
                <span class="stat-label">Approved</span>
            </div>
            <div class="stat-card shipped animate-on-scroll" onclick="filterOrders('shipped')">
                <span class="stat-number"><?php echo $shipped_orders; ?></span>
                <span class="stat-label">Shipped</span>
            </div>
            <div class="stat-card delivered animate-on-scroll" onclick="filterOrders('delivered')">
                <span class="stat-number"><?php echo $delivered_orders; ?></span>
                <span class="stat-label">Delivered</span>
            </div>
        </div>

        <!-- Quick Filters -->
        <div class="quick-filters">
            <a href="orders.php" class="quick-filter <?php echo !isset($_GET['status']) ? 'active' : ''; ?>">
                📦 All Orders (<?php echo $total_orders; ?>)
            </a>
            <a href="orders.php?status=pending" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'pending' ? 'active' : ''; ?>">
                ⏳ Pending (<?php echo $pending_orders; ?>)
            </a>
            <a href="orders.php?status=approved" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'approved' ? 'active' : ''; ?>">
                ✅ Approved (<?php echo $approved_orders; ?>)
            </a>
            <a href="orders.php?status=shipped" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'shipped' ? 'active' : ''; ?>">
                🚚 Shipped (<?php echo $shipped_orders; ?>)
            </a>
            <a href="orders.php?status=delivered" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'delivered' ? 'active' : ''; ?>">
                🎉 Delivered (<?php echo $delivered_orders; ?>)
            </a>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-row">
                <div class="filter-group">
                    <label for="status-filter">Filter by Status</label>
                    <select id="status-filter" onchange="window.location.href='orders.php?status='+this.value">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="approved" <?php echo (isset($_GET['status']) && $_GET['status'] == 'approved') ? 'selected' : ''; ?>>Approved</option>
                        <option value="shipped" <?php echo (isset($_GET['status']) && $_GET['status'] == 'shipped') ? 'selected' : ''; ?>>Shipped</option>
                        <option value="delivered" <?php echo (isset($_GET['status']) && $_GET['status'] == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="sort-filter">Sort by</label>
                    <select id="sort-filter" onchange="sortOrders(this.value)">
                        <option value="newest">Newest First</option>
                        <option value="oldest">Oldest First</option>
                        <option value="amount_high">Amount: High to Low</option>
                        <option value="amount_low">Amount: Low to High</option>
                    </select>
                </div>
            </div>
        </div>
        
        <?php if (count($orders) > 0): ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-card animate-on-scroll" data-status="<?php echo $order['status']; ?>" data-amount="<?php echo $order['total_amount']; ?>" data-date="<?php echo $order['created_at']; ?>">
                        <div class="order-header">
                            <div>
                                <h3>Order #<?php echo $order['id']; ?></h3>
                                <p>
                                    <i class="far fa-calendar"></i>
                                    Placed on: <?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?>
                                </p>
                            </div>
                            <div class="order-status <?php echo $order['status']; ?>">
                                <?php if ($order['status'] == 'pending'): ?>⏳
                                <?php elseif ($order['status'] == 'approved'): ?>✅
                                <?php elseif ($order['status'] == 'shipped'): ?>🚚
                                <?php elseif ($order['status'] == 'delivered'): ?>🎉
                                <?php endif; ?>
                                <?php echo ucfirst($order['status']); ?>
                            </div>
                        </div>
                        
                        <div class="order-details">
                            <div class="detail-item">
                                <span class="detail-label">Delivery To</span>
                                <span class="detail-value"><?php echo htmlspecialchars($order['delivery_name']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Phone</span>
                                <span class="detail-value">📞 <?php echo $order['delivery_phone']; ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Address</span>
                                <span class="detail-value">📍 <?php echo htmlspecialchars($order['delivery_address']); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Total Amount</span>
                                <span class="detail-value rupee-price"><?php echo formatPrice($order['total_amount']); ?></span>
                            </div>
                        </div>
                        
                        <div class="order-actions">
                            <a href="track_order.php?order_id=<?php echo $order['id']; ?>" class="btn btn-secondary">
                                <i class="fas fa-map-marker-alt"></i>
                                Track Order
                            </a>
                            
                            <?php
                            // Get order items
                            $stmt = $pdo->prepare("
                                SELECT oi.*, p.name, p.image 
                                FROM order_items oi 
                                JOIN products p ON oi.product_id = p.id 
                                WHERE oi.order_id = ?
                            ");
                            $stmt->execute([$order['id']]);
                            $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            ?>
                            
                            <button type="button" class="btn btn-outline view-items-btn">
                                <i class="fas fa-list"></i>
                                View Items (<?php echo count($order_items); ?>)
                            </button>

                            <?php if ($order['status'] == 'delivered'): ?>
                                <button class="btn btn-success">
                                    <i class="fas fa-check"></i>
                                    Order Completed
                                </button>
                            <?php endif; ?>
                        </div>
                        
                        <div class="order-items" style="display: none;">
                            <h4>📋 Order Items</h4>
                            <div class="items-grid">
                                <?php foreach ($order_items as $item): ?>
                                    <div class="order-item">
                                        <img src="../assets/uploads/<?php echo $item['image'] ?: 'default-product.jpg'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" onerror="this.src='../assets/images/default-product.jpg'">
                                        <div class="order-item-content">
                                            <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                                            <p><strong>Quantity:</strong> <?php echo $item['quantity']; ?></p>
                                            <p><strong>Price:</strong> <span class="order-item-price"><?php echo formatPrice($item['price']); ?></span></p>
                                            <p><strong>Subtotal:</strong> <span class="order-item-price rupee-price"><?php echo formatPrice($item['quantity'] * $item['price']); ?></span></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-shopping-cart"></i>
                <h3>No Orders Yet</h3>
                <p>You haven't placed any orders yet. Start shopping for farming supplies!</p>
                <a href="buy.php" class="empty-btn">
                    <i class="fas fa-shopping-bag"></i>
                    Start Shopping
                </a>
            </div>
        <?php endif; ?>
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

// View/Hide Order Items
document.addEventListener('DOMContentLoaded', function() {
    const viewItemsButtons = document.querySelectorAll('.view-items-btn');
    
    viewItemsButtons.forEach(button => {
        button.addEventListener('click', function() {
            const orderItems = this.closest('.order-card').querySelector('.order-items');
            const isVisible = orderItems.style.display === 'block';
            
            if (isVisible) {
                orderItems.style.display = 'none';
                this.innerHTML = '<i class="fas fa-list"></i> View Items';
            } else {
                orderItems.style.display = 'block';
                this.innerHTML = '<i class="fas fa-times"></i> Hide Items';
            }
        });
    });

    // Add loading states to links
    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function(e) {
            if (this.getAttribute('href') && !this.getAttribute('href').startsWith('#')) {
                this.classList.add('loading');
            }
        });
    });
});

// Filter orders by status
function filterOrders(status) {
    if (status === 'all') {
        window.location.href = 'orders.php';
    } else {
        window.location.href = 'orders.php?status=' + status;
    }
}

// Sort orders
function sortOrders(criteria) {
    const orderCards = Array.from(document.querySelectorAll('.order-card'));
    
    orderCards.sort((a, b) => {
        switch (criteria) {
            case 'newest':
                return new Date(b.dataset.date) - new Date(a.dataset.date);
            case 'oldest':
                return new Date(a.dataset.date) - new Date(b.dataset.date);
            case 'amount_high':
                return parseFloat(b.dataset.amount) - parseFloat(a.dataset.amount);
            case 'amount_low':
                return parseFloat(a.dataset.amount) - parseFloat(b.dataset.amount);
            default:
                return 0;
        }
    });
    
    const ordersList = document.querySelector('.orders-list');
    ordersList.innerHTML = '';
    orderCards.forEach(card => ordersList.appendChild(card));
}

// Add hover effects
document.querySelectorAll('.order-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});

// Auto-refresh page every 5 minutes for status updates
setInterval(() => {
    window.location.reload();
}, 300000);
</script>

<?php include '../includes/footer.php'; ?>