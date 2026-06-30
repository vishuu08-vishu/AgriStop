<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if farmer is logged in
farmerAuthCheck();

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND farmer_id = ?");
$stmt->execute([$order_id, $_SESSION['farmer_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: orders.php");
    exit();
}

// Get order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.image, p.category
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate order statistics
$total_items = 0;
foreach ($order_items as $item) {
    $total_items += $item['quantity'];
}

// Estimated delivery date (3-5 days from order date)
$order_date = new DateTime($order['created_at']);
$estimated_delivery = clone $order_date;
$estimated_delivery->modify('+'.rand(3,5).' days');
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
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
}

.track-order-section {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow);
    margin-top: 20px;
}

.track-order-section h1 {
    color: var(--primary);
    margin-bottom: 30px;
    font-size: 2.5rem;
    font-weight: 700;
    text-align: center;
}

/* Order Header */
.order-header {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: var(--white);
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.order-info h2 {
    margin: 0 0 10px 0;
    font-size: 1.4rem;
}

.order-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
    opacity: 0.9;
}

.current-status-badge {
    background: var(--secondary);
    color: var(--primary);
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1rem;
}

/* Timeline */
.order-status-timeline {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin: 40px 0;
    padding: 0 20px;
}

.order-status-timeline::before {
    content: '';
    position: absolute;
    top: 30px;
    left: 10%;
    right: 10%;
    height: 4px;
    background: #e9ecef;
    z-index: 1;
}

.timeline-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
    flex: 1;
    text-align: center;
}

.timeline-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.2rem;
    margin-bottom: 15px;
    transition: var(--transition);
    border: 3px solid transparent;
}

.timeline-step.active .timeline-icon {
    background: var(--primary);
    color: var(--white);
    border-color: var(--secondary);
    transform: scale(1.1);
    box-shadow: 0 5px 15px rgba(46, 139, 87, 0.3);
}

.timeline-step.completed .timeline-icon {
    background: var(--primary);
    color: var(--white);
    border-color: var(--primary);
}

.timeline-content h3 {
    margin: 0 0 8px 0;
    color: var(--text);
    font-size: 1rem;
    font-weight: 600;
}

.timeline-step.active .timeline-content h3,
.timeline-step.completed .timeline-content h3 {
    color: var(--primary);
}

.timeline-content p {
    margin: 0;
    color: #666;
    font-size: 0.85rem;
    line-height: 1.3;
}

.timeline-connector {
    position: absolute;
    top: 30px;
    left: 50%;
    right: -50%;
    height: 4px;
    background: #e9ecef;
    z-index: 1;
}

.timeline-step.completed .timeline-connector {
    background: var(--primary);
}

/* Status Cards */
.status-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.status-card {
    background: var(--white);
    padding: 25px;
    border-radius: 15px;
    box-shadow: var(--shadow);
    text-align: center;
    border-left: 4px solid var(--primary);
    transition: var(--transition);
}

.status-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
}

.status-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
    color: var(--primary);
}

.status-card h3 {
    margin: 0 0 10px 0;
    color: var(--text);
    font-size: 1.1rem;
}

.status-card p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

/* Order Details */
.order-details-card {
    background: var(--white);
    border-radius: 15px;
    box-shadow: var(--shadow);
    padding: 30px;
    margin-bottom: 30px;
}

.order-details-card h2 {
    color: var(--primary);
    margin-bottom: 25px;
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

@media (max-width: 768px) {
    .details-grid {
        grid-template-columns: 1fr;
    }
}

.detail-section h3 {
    color: var(--primary);
    margin-bottom: 15px;
    font-size: 1.2rem;
    font-weight: 600;
}

.detail-item {
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.detail-item:last-child {
    border-bottom: none;
}

.detail-label {
    font-weight: 600;
    color: var(--text);
}

.detail-value {
    color: #666;
    text-align: right;
}

.rupee-price {
    font-weight: bold;
    color: var(--primary);
    font-family: Arial, sans-serif;
}

/* Order Items */
.order-items-card {
    background: var(--white);
    border-radius: 15px;
    box-shadow: var(--shadow);
    padding: 30px;
    margin-bottom: 30px;
}

.items-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-item {
    display: flex;
    gap: 20px;
    padding: 20px;
    background: var(--light);
    border-radius: 12px;
    border: 1px solid #e9ecef;
    transition: var(--transition);
}

.order-item:hover {
    transform: translateX(5px);
    box-shadow: var(--shadow);
}

.order-item img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid var(--primary);
}

.item-details {
    flex: 1;
}

.item-details h3 {
    margin: 0 0 8px 0;
    color: var(--text);
    font-size: 1.1rem;
    font-weight: 600;
}

.item-details p {
    margin: 4px 0;
    color: #666;
    font-size: 0.9rem;
}

.item-category {
    background: rgba(46, 139, 87, 0.1);
    color: var(--primary);
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 8px;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    font-size: 0.95rem;
}

.btn-secondary {
    background: #6c757d;
    color: var(--white);
}

.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}

.btn-primary {
    background: var(--primary);
    color: var(--white);
}

.btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(46, 139, 87, 0.3);
}

/* Delivery Progress */
.delivery-progress {
    background: var(--white);
    border-radius: 15px;
    box-shadow: var(--shadow);
    padding: 25px;
    margin-bottom: 30px;
    border-left: 4px solid var(--secondary);
}

.progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.progress-header h3 {
    margin: 0;
    color: var(--primary);
    font-size: 1.2rem;
}

.progress-bar {
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    overflow: hidden;
    margin-bottom: 15px;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--primary), var(--accent));
    border-radius: 4px;
    transition: width 1s ease;
}

.progress-stats {
    display: flex;
    justify-content: space-between;
    color: #666;
    font-size: 0.9rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .track-order-section h1 {
        font-size: 2rem;
    }
    
    .order-header {
        flex-direction: column;
        text-align: center;
    }
    
    .order-status-timeline {
        flex-direction: column;
        gap: 30px;
    }
    
    .order-status-timeline::before {
        display: none;
    }
    
    .timeline-step {
        flex-direction: row;
        text-align: left;
        gap: 15px;
    }
    
    .timeline-icon {
        margin-bottom: 0;
        flex-shrink: 0;
    }
    
    .order-item {
        flex-direction: column;
        text-align: center;
    }
    
    .order-item img {
        align-self: center;
    }
}

/* Animations */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.pulse {
    animation: pulse 2s infinite;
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

/* Status Colors */
.status-pending { color: #ff9800; }
.status-approved { color: #2196f3; }
.status-shipped { color: #9c27b0; }
.status-delivered { color: #4caf50; }
</style>

<div class="container">
    <section class="track-order-section">
        <!-- Order Header -->
        <div class="order-header">
            <div class="order-info">
                <h2>Tracking Order #<?php echo $order['id']; ?></h2>
                <div class="order-meta">
                    <div class="meta-item">
                        <i class="far fa-calendar"></i>
                        Ordered: <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-box"></i>
                        <?php echo $total_items; ?> items
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-truck"></i>
                        Est. Delivery: <?php echo $estimated_delivery->format('M j, Y'); ?>
                    </div>
                </div>
            </div>
            <div class="current-status-badge">
                <?php if ($order['status'] == 'pending'): ?>⏳
                <?php elseif ($order['status'] == 'approved'): ?>✅
                <?php elseif ($order['status'] == 'shipped'): ?>🚚
                <?php elseif ($order['status'] == 'delivered'): ?>🎉
                <?php endif; ?>
                <?php echo ucfirst($order['status']); ?>
            </div>
        </div>

        <!-- Status Timeline -->
        <div class="order-status-timeline">
            <div class="timeline-step <?php echo $order['status'] == 'pending' ? 'active' : 'completed'; ?>">
                <div class="timeline-icon pulse">1</div>
                <div class="timeline-content">
                    <h3>Order Placed</h3>
                    <p>We've received your order</p>
                    <small><?php echo date('M j, g:i A', strtotime($order['created_at'])); ?></small>
                </div>
            </div>
            
            <div class="timeline-step <?php echo $order['status'] == 'approved' ? 'active' : ($order['status'] == 'shipped' || $order['status'] == 'delivered' ? 'completed' : ''); ?>">
                <div class="timeline-icon <?php echo in_array($order['status'], ['approved', 'shipped', 'delivered']) ? 'pulse' : ''; ?>">2</div>
                <div class="timeline-content">
                    <h3>Processing</h3>
                    <p>Preparing your order</p>
                    <?php if (in_array($order['status'], ['approved', 'shipped', 'delivered'])): ?>
                        <small>Approved on <?php echo date('M j', strtotime($order['created_at']) + 86400); ?></small>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="timeline-step <?php echo $order['status'] == 'shipped' ? 'active' : ($order['status'] == 'delivered' ? 'completed' : ''); ?>">
                <div class="timeline-icon <?php echo in_array($order['status'], ['shipped', 'delivered']) ? 'pulse' : ''; ?>">3</div>
                <div class="timeline-content">
                    <h3>Shipped</h3>
                    <p>Order is on the way</p>
                    <?php if (in_array($order['status'], ['shipped', 'delivered'])): ?>
                        <small>Shipped on <?php echo date('M j', strtotime($order['created_at']) + 172800); ?></small>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="timeline-step <?php echo $order['status'] == 'delivered' ? 'active completed' : ''; ?>">
                <div class="timeline-icon <?php echo $order['status'] == 'delivered' ? 'pulse' : ''; ?>">4</div>
                <div class="timeline-content">
                    <h3>Delivered</h3>
                    <p>Order delivered successfully</p>
                    <?php if ($order['status'] == 'delivered'): ?>
                        <small>Delivered on <?php echo $estimated_delivery->format('M j, Y'); ?></small>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Status Cards -->
        <div class="status-cards">
            <div class="status-card animate-on-scroll">
                <div class="status-icon">📦</div>
                <h3>Order Status</h3>
                <p class="status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></p>
            </div>
            
            <div class="status-card animate-on-scroll">
                <div class="status-icon">🚚</div>
                <h3>Delivery Estimate</h3>
                <p><?php echo $estimated_delivery->format('M j, Y'); ?></p>
            </div>
            
            <div class="status-card animate-on-scroll">
                <div class="status-icon">💰</div>
                <h3>Total Amount</h3>
                <p class="rupee-price"><?php echo formatPrice($order['total_amount']); ?></p>
            </div>
            
            <div class="status-card animate-on-scroll">
                <div class="status-icon">📞</div>
                <h3>Support</h3>
                <p>Need help? Contact us</p>
            </div>
        </div>

        <!-- Delivery Progress -->
        <div class="delivery-progress animate-on-scroll">
            <div class="progress-header">
                <h3>Delivery Progress</h3>
                <span><?php 
                    $progress = 0;
                    if ($order['status'] == 'pending') $progress = 25;
                    elseif ($order['status'] == 'approved') $progress = 50;
                    elseif ($order['status'] == 'shipped') $progress = 75;
                    elseif ($order['status'] == 'delivered') $progress = 100;
                    echo $progress; 
                ?>% Complete</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo $progress; ?>%"></div>
            </div>
            <div class="progress-stats">
                <span>Order Placed</span>
                <span>Estimated: <?php echo $estimated_delivery->format('M j'); ?></span>
            </div>
        </div>

        <!-- Order Details -->
        <div class="order-details-card animate-on-scroll">
            <h2><i class="fas fa-info-circle"></i> Order Details</h2>
            
            <div class="details-grid">
                <div class="detail-section">
                    <h3>Delivery Information</h3>
                    <div class="detail-item">
                        <span class="detail-label">Recipient Name</span>
                        <span class="detail-value"><?php echo htmlspecialchars($order['delivery_name']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Delivery Address</span>
                        <span class="detail-value"><?php echo htmlspecialchars($order['delivery_address']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Contact Number</span>
                        <span class="detail-value">📞 <?php echo $order['delivery_phone']; ?></span>
                    </div>
                </div>
                
                <div class="detail-section">
                    <h3>Order Information</h3>
                    <div class="detail-item">
                        <span class="detail-label">Order Date & Time</span>
                        <span class="detail-value"><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Order ID</span>
                        <span class="detail-value">#<?php echo $order['id']; ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Total Items</span>
                        <span class="detail-value"><?php echo $total_items; ?> items</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Total Amount</span>
                        <span class="detail-value rupee-price"><?php echo formatPrice($order['total_amount']); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Order Items -->
        <div class="order-items-card animate-on-scroll">
            <h2><i class="fas fa-list"></i> Order Items (<?php echo count($order_items); ?>)</h2>
            
            <div class="items-list">
                <?php foreach ($order_items as $item): ?>
                    <div class="order-item">
                        <img src="../assets/uploads/<?php echo $item['image'] ?: 'default-product.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             onerror="this.src='../assets/images/default-product.jpg'">
                        <div class="item-details">
                            <span class="item-category"><?php echo ucfirst($item['category']); ?></span>
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p><strong>Quantity:</strong> <?php echo $item['quantity']; ?></p>
                            <p><strong>Unit Price:</strong> <span class="rupee-price"><?php echo formatPrice($item['price']); ?></span></p>
                            <p><strong>Subtotal:</strong> <span class="rupee-price"><?php echo formatPrice($item['quantity'] * $item['price']); ?></span></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="orders.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Back to Orders
            </a>
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print"></i>
                Print Order Details
            </button>
            <a href="contact.php" class="btn btn-primary">
                <i class="fas fa-headset"></i>
                Contact Support
            </a>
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

// Auto-refresh for status updates (every 30 seconds)
setInterval(() => {
    // Check if order is not delivered yet
    if (!document.querySelector('.timeline-step.active .timeline-icon:last-child')) {
        console.log('Checking for status updates...');
        // In a real application, you would make an AJAX call here
        // For now, we'll just reload the page after 30 seconds if not delivered
        // window.location.reload();
    }
}, 30000);

// Add interactive elements
document.addEventListener('DOMContentLoaded', function() {
    // Add click effects to status cards
    document.querySelectorAll('.status-card').forEach(card => {
        card.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    // Add hover effects to order items
    document.querySelectorAll('.order-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(8px)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });

    // Simulate real-time updates (for demo purposes)
    setTimeout(() => {
        const progressFill = document.querySelector('.progress-fill');
        if (progressFill.style.width !== '100%') {
            // progressFill.style.width = (parseInt(progressFill.style.width) + 5) + '%';
        }
    }, 5000);
});

// Print functionality
function printOrderDetails() {
    window.print();
}

// Share order details (basic implementation)
function shareOrder() {
    if (navigator.share) {
        navigator.share({
            title: 'My AgriStop Order',
            text: `Check out my order #${<?php echo $order['id']; ?>} on AgriStop`,
            url: window.location.href
        })
        .catch(error => console.log('Error sharing:', error));
    } else {
        alert('Share functionality not available in your browser');
    }
}
</script>

<?php include '../includes/footer.php'; ?>