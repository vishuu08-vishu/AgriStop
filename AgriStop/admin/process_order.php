<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if admin is logged in
adminAuthCheck();

$error = '';
$success = '';

// Get order ID
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($order_id == 0) {
    header("Location: orders.php");
    exit();
}

// 1️⃣ Fetch order
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    $_SESSION['error'] = 'Order not found';
    header("Location: orders.php");
    exit();
}

// 2️⃣ Fetch farmer info (safe join)
$stmt = $pdo->prepare("
    SELECT 
        o.*,
        COALESCE(f.name, 'Unknown Farmer') AS farmer_name,
        COALESCE(f.email, 'No email available') AS farmer_email,
        COALESCE(f.phone, 'No phone available') AS farmer_phone
    FROM orders o
    LEFT JOIN farmers f ON o.farmer_id = f.id
    WHERE o.id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

// Ensure keys always exist
$order['farmer_name'] = $order['farmer_name'] ?? 'Unknown Farmer';
$order['farmer_email'] = $order['farmer_email'] ?? 'No email available';
$order['farmer_phone'] = $order['farmer_phone'] ?? 'No phone available';

// 3️⃣ Fetch order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.image, p.category 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate subtotal
$subtotal = 0;
foreach ($order_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

// 4️⃣ Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = sanitizeInput($_POST['status']);
    $admin_notes = sanitizeInput($_POST['admin_notes']);

    $stmt = $pdo->prepare("UPDATE orders SET status = ?, tracking_info = ? WHERE id = ?");
    if ($stmt->execute([$status, $admin_notes, $order_id])) {
        $success = 'Order status updated successfully';

        // Log change
        $stmt = $pdo->prepare("INSERT INTO activity_log (activity_type, description, reference_id, reference_table) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            'order_status_updated',
            "Order #$order_id status changed to " . ucfirst($status),
            $order_id,
            'orders'
        ]);

        // Refresh order
        $stmt = $pdo->prepare("
            SELECT 
                o.*,
                COALESCE(f.name, 'Unknown Farmer') AS farmer_name,
                COALESCE(f.email, 'No email available') AS farmer_email,
                COALESCE(f.phone, 'No phone available') AS farmer_phone
            FROM orders o
            LEFT JOIN farmers f ON o.farmer_id = f.id
            WHERE o.id = ?
        ");
        $stmt->execute([$order_id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        $order['farmer_name'] = $order['farmer_name'] ?? 'Unknown Farmer';
        $order['farmer_email'] = $order['farmer_email'] ?? 'No email available';
        $order['farmer_phone'] = $order['farmer_phone'] ?? 'No phone available';
    } else {
        $error = 'Failed to update order status. Please try again.';
    }
}

include '../includes/header.php';
?>

<style>
.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.process-order-section h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 30px;
    font-size: 2.5rem;
}

/* Alert Styles */
.alert {
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid transparent;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-color: #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border-color: #f5c6cb;
}

/* Order Header */
.order-header {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
    border-left: 4px solid #2e7d32;
}

.order-meta {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.meta-item {
    text-align: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.meta-label {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 5px;
    font-weight: 600;
}

.meta-value {
    font-size: 1.1rem;
    font-weight: bold;
    color: #2e7d32;
}

/* Status Badges */
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: capitalize;
}

.status-pending {
    background: #fff3e0;
    color: #ef6c00;
    border: 1px solid #ff9800;
}

.status-confirmed {
    background: #e3f2fd;
    color: #1565c0;
    border: 1px solid #2196f3;
}

.status-processing {
    background: #fff8e1;
    color: #ff8f00;
    border: 1px solid #ffc107;
}

.status-shipped {
    background: #e8f5e8;
    color: #2e7d32;
    border: 1px solid #4caf50;
}

.status-delivered {
    background: #e8f5e8;
    color: #1b5e20;
    border: 1px solid #2e7d32;
}

.status-cancelled {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #f44336;
}

/* Payment Method */
.payment-method {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
}

.payment-cod {
    background: #e8f5e8;
    color: #2e7d32;
    border: 1px solid #4caf50;
}

.payment-online {
    background: #e3f2fd;
    color: #1565c0;
    border: 1px solid #2196f3;
}

/* Grid Layout */
.order-details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-bottom: 25px;
}

.detail-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.detail-card h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    font-size: 1.3rem;
    border-bottom: 2px solid #e8f5e8;
    padding-bottom: 10px;
}

.farmer-info p,
.delivery-info p {
    margin-bottom: 12px;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.info-label {
    font-weight: 600;
    color: #333;
    display: inline-block;
    width: 80px;
}

/* Order Items */
.order-items-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.order-items-card h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    font-size: 1.3rem;
    border-bottom: 2px solid #e8f5e8;
    padding-bottom: 10px;
}

.order-items-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.order-items-table th {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
}

.order-items-table td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.order-items-table tr:hover {
    background-color: #f8f9fa;
}

.product-thumb {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
}

.no-image {
    width: 60px;
    height: 60px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    border: 2px dashed #ddd;
    color: #999;
    font-size: 0.8rem;
}

.product-category {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: capitalize;
}

.category-seeds {
    background: #e8f5e8;
    color: #2e7d32;
}

.category-fertilizers {
    background: #fff3e0;
    color: #ef6c00;
}

.category-pesticides {
    background: #ffebee;
    color: #c62828;
}

.category-tools {
    background: #e3f2fd;
    color: #1565c0;
}

.product-price {
    font-weight: bold;
    color: #2e7d32;
}

/* Order Summary */
.order-summary {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    margin-top: 20px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #e9ecef;
}

.summary-row:last-child {
    border-bottom: none;
    font-weight: bold;
    font-size: 1.1rem;
    color: #2e7d32;
}

/* Status Form */
.status-form-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.status-form-card h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    font-size: 1.3rem;
    border-bottom: 2px solid #e8f5e8;
    padding-bottom: 10px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

.form-group select:focus,
.form-group textarea:focus {
    border-color: #2e7d32;
    outline: none;
    box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 25px;
}

.btn {
    display: inline-block;
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    font-size: 1rem;
}

.btn-primary {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #1b5e20, #2e7d32);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(46, 125, 50, 0.4);
}

.btn-secondary {
    background: #757575;
    color: white;
}

.btn-secondary:hover {
    background: #616161;
    transform: translateY(-2px);
}

/* Progress Tracker */
.progress-tracker {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.progress-tracker h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    font-size: 1.3rem;
    border-bottom: 2px solid #e8f5e8;
    padding-bottom: 10px;
}

.progress-steps {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin: 30px 0;
}

.progress-steps::before {
    content: '';
    position: absolute;
    top: 15px;
    left: 0;
    right: 0;
    height: 3px;
    background: #e0e0e0;
    z-index: 1;
}

.progress-bar {
    position: absolute;
    top: 15px;
    left: 0;
    height: 3px;
    background: #2e7d32;
    z-index: 2;
    transition: all 0.3s ease;
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 3;
}

.step-icon {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 8px;
    font-weight: bold;
    color: white;
    transition: all 0.3s ease;
}

.step-label {
    font-size: 0.85rem;
    font-weight: 600;
    color: #666;
    text-align: center;
}

.step-active .step-icon {
    background: #2e7d32;
    transform: scale(1.1);
}

.step-active .step-label {
    color: #2e7d32;
}

.step-completed .step-icon {
    background: #4caf50;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .order-details-grid {
        grid-template-columns: 1fr;
    }
    
    .order-meta {
        grid-template-columns: 1fr 1fr;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
    
    .progress-steps {
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .progress-step {
        flex: 1;
        min-width: 80px;
    }
}

@media (max-width: 480px) {
    .process-order-section h1 {
        font-size: 2rem;
    }
    
    .order-meta {
        grid-template-columns: 1fr;
    }
    
    .order-items-table {
        font-size: 0.8rem;
    }
    
    .product-thumb {
        width: 40px;
        height: 40px;
    }
    
    .no-image {
        width: 40px;
        height: 40px;
    }
}
</style>

<div class="container">
    <section class="process-order-section">
        <h1>Process Order #<?php echo $order['id']; ?></h1>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Progress Tracker -->
        <div class="progress-tracker">
            <h2>📦 Order Progress</h2>
            <div class="progress-steps">
                <div class="progress-bar" id="progressBar"></div>
                <div class="progress-step <?php echo getStepClass($order['status'], 'pending'); ?>" id="stepPending">
                    <div class="step-icon">1</div>
                    <div class="step-label">Pending</div>
                </div>
                <div class="progress-step <?php echo getStepClass($order['status'], 'confirmed'); ?>" id="stepConfirmed">
                    <div class="step-icon">2</div>
                    <div class="step-label">Confirmed</div>
                </div>
                <div class="progress-step <?php echo getStepClass($order['status'], 'processing'); ?>" id="stepProcessing">
                    <div class="step-icon">3</div>
                    <div class="step-label">Processing</div>
                </div>
                <div class="progress-step <?php echo getStepClass($order['status'], 'shipped'); ?>" id="stepShipped">
                    <div class="step-icon">4</div>
                    <div class="step-label">Shipped</div>
                </div>
                <div class="progress-step <?php echo getStepClass($order['status'], 'delivered'); ?>" id="stepDelivered">
                    <div class="step-icon">5</div>
                    <div class="step-label">Delivered</div>
                </div>
            </div>
        </div>

        <!-- Order Meta -->
        <div class="order-header">
            <div class="order-meta">
                <div class="meta-item">
                    <div class="meta-label">Order Date</div>
                    <div class="meta-value"><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Total Amount</div>
                    <div class="meta-value"><?php echo formatPrice($order['total_amount']); ?></div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Payment Method</div>
                    <div class="meta-value">
                        <span class="payment-method payment-<?php echo $order['payment_method']; ?>">
                            <?php echo strtoupper($order['payment_method']); ?>
                        </span>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-label">Current Status</div>
                    <div class="meta-value">
                        <span class="status-badge status-<?php echo $order['status']; ?>" id="currentStatus">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Farmer & Delivery Info -->
        <div class="order-details-grid">
            <div class="detail-card">
                <h2>👨‍🌾 Farmer Information</h2>
                <div class="farmer-info">
                    <p><span class="info-label">Name:</span> <?php echo htmlspecialchars($order['farmer_name']); ?></p>
                    <p><span class="info-label">Email:</span> <?php echo htmlspecialchars($order['farmer_email']); ?></p>
                    <p><span class="info-label">Phone:</span> <?php echo htmlspecialchars($order['farmer_phone']); ?></p>
                </div>
            </div>

            <div class="detail-card">
                <h2>🚚 Delivery Information</h2>
                <div class="delivery-info">
                    <p><span class="info-label">Name:</span> <?php echo htmlspecialchars($order['delivery_name']); ?></p>
                    <p><span class="info-label">Phone:</span> <?php echo htmlspecialchars($order['delivery_phone']); ?></p>
                    <p><span class="info-label">Address:</span> <?php echo htmlspecialchars($order['delivery_address']); ?><br>
                        <span style="color:#666;">
                            <?php echo htmlspecialchars($order['delivery_city']); ?>,
                            <?php echo htmlspecialchars($order['delivery_state']); ?> -
                            <?php echo htmlspecialchars($order['delivery_pincode']); ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="order-items-card">
            <h2>🛒 Order Items (<?php echo count($order_items); ?>)</h2>
            <table class="order-items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <?php if ($item['image']): ?>
                                        <img src="../assets/uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="product-thumb">
                                    <?php else: ?>
                                        <div class="no-image">No Image</div>
                                    <?php endif; ?>
                                    <div>
                                        <strong><?php echo $item['name']; ?></strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="product-category category-<?php echo $item['category']; ?>">
                                    <?php echo ucfirst($item['category']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="product-price"><?php echo formatPrice($item['price']); ?></span>
                            </td>
                            <td>
                                <span class="product-quantity"><?php echo $item['quantity']; ?></span>
                            </td>
                            <td>
                                <span class="product-total"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Order Summary -->
            <div class="order-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span><?php echo formatPrice($subtotal); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span><?php echo formatPrice($order['shipping_charge']); ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax:</span>
                    <span><?php echo formatPrice($order['tax_amount']); ?></span>
                </div>
                <div class="summary-row">
                    <span>Total Amount:</span>
                    <span><?php echo formatPrice($order['total_amount']); ?></span>
                </div>
            </div>
        </div>

        <!-- Status Update Form -->
        <div class="status-form-card">
            <h2>⚡ Update Order Status</h2>
            <form method="POST" action="" id="statusForm">
                <div class="form-group">
                    <label for="status">Order Status</label>
                    <select id="status" name="status" required>
                        <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="confirmed" <?php echo $order['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                        <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                        <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="admin_notes">Admin Notes / Tracking Info</label>
                    <textarea id="admin_notes" name="admin_notes" placeholder="Add tracking information or notes for this order..."><?php echo htmlspecialchars($order['tracking_info'] ?? ''); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Order Status</button>
                    <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
                </div>
            </form>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update progress bar based on current status
    updateProgressBar();
    
    // Add real-time status change effect
    const statusSelect = document.getElementById('status');
    const currentStatus = document.getElementById('currentStatus');
    
    statusSelect.addEventListener('change', function() {
        const newStatus = this.value;
        
        // Update current status badge
        currentStatus.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
        currentStatus.className = 'status-badge status-' + newStatus;
        
        // Update progress visualization
        updateProgressBar();
        
        // Show confirmation for critical status changes
        if (newStatus === 'cancelled') {
            if (!confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
                this.value = '<?php echo $order['status']; ?>';
                updateProgressBar();
                return;
            }
        }
        
        if (newStatus === 'delivered') {
            if (!confirm('Mark this order as delivered? Please ensure the order has been received by the customer.')) {
                this.value = '<?php echo $order['status']; ?>';
                updateProgressBar();
                return;
            }
        }
    });
    
    function updateProgressBar() {
        const status = statusSelect.value;
        const progressBar = document.getElementById('progressBar');
        let progressWidth = 0;
        
        // Reset all steps
        document.querySelectorAll('.progress-step').forEach(step => {
            step.classList.remove('step-active', 'step-completed');
        });
        
        // Set progress based on status
        switch(status) {
            case 'pending':
                progressWidth = 0;
                document.getElementById('stepPending').classList.add('step-active');
                break;
            case 'confirmed':
                progressWidth = 25;
                document.getElementById('stepPending').classList.add('step-completed');
                document.getElementById('stepConfirmed').classList.add('step-active');
                break;
            case 'processing':
                progressWidth = 50;
                document.getElementById('stepPending').classList.add('step-completed');
                document.getElementById('stepConfirmed').classList.add('step-completed');
                document.getElementById('stepProcessing').classList.add('step-active');
                break;
            case 'shipped':
                progressWidth = 75;
                document.getElementById('stepPending').classList.add('step-completed');
                document.getElementById('stepConfirmed').classList.add('step-completed');
                document.getElementById('stepProcessing').classList.add('step-completed');
                document.getElementById('stepShipped').classList.add('step-active');
                break;
            case 'delivered':
                progressWidth = 100;
                document.querySelectorAll('.progress-step').forEach(step => {
                    step.classList.add('step-completed');
                });
                break;
            case 'cancelled':
                progressWidth = 0;
                document.querySelectorAll('.progress-step').forEach(step => {
                    step.classList.remove('step-active', 'step-completed');
                });
                break;
        }
        
        progressBar.style.width = progressWidth + '%';
    }
    
    // Character counter for admin notes
    const adminNotes = document.getElementById('admin_notes');
    const charCounter = document.createElement('div');
    charCounter.style.textAlign = 'right';
    charCounter.style.fontSize = '0.85rem';
    charCounter.style.color = '#666';
    charCounter.style.marginTop = '5px';
    adminNotes.parentNode.appendChild(charCounter);
    
    function updateCharCounter() {
        const length = adminNotes.value.length;
        charCounter.textContent = length + '/500 characters';
        
        if (length > 450) {
            charCounter.style.color = '#f44336';
        } else if (length > 400) {
            charCounter.style.color = '#ff9800';
        } else {
            charCounter.style.color = '#666';
        }
    }
    
    adminNotes.addEventListener('input', updateCharCounter);
    updateCharCounter(); // Initialize counter
});
</script>

<?php
// Helper function for progress steps
function getStepClass($currentStatus, $stepStatus) {
    $statusOrder = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
    
    if ($currentStatus === 'cancelled') {
        return '';
    }
    
    $currentIndex = array_search($currentStatus, $statusOrder);
    $stepIndex = array_search($stepStatus, $statusOrder);
    
    if ($currentIndex === false || $stepIndex === false) {
        return '';
    }
    
    if ($stepIndex < $currentIndex) {
        return 'step-completed';
    } elseif ($stepIndex === $currentIndex) {
        return 'step-active';
    }
    
    return '';
}
?>

<?php include '../includes/footer.php'; ?>