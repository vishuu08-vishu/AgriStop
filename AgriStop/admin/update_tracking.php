<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if admin is logged in
adminAuthCheck();

$error = '';
$success = '';

// Get order ID from URL
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get order details with farmer info
$stmt = $pdo->prepare("
    SELECT o.*, f.name as farmer_name, f.email as farmer_email 
    FROM orders o 
    LEFT JOIN farmers f ON o.farmer_id = f.id 
    WHERE o.id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: orders.php");
    exit();
}

// Get order items for summary
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as product_name, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = sanitizeInput($_POST['status']);
    $tracking_info = sanitizeInput($_POST['tracking_info']);
    $courier_name = sanitizeInput($_POST['courier_name']);
    $tracking_number = sanitizeInput($_POST['tracking_number']);
    $estimated_delivery = sanitizeInput($_POST['estimated_delivery']);
    
    // Update order status and tracking info
    $stmt = $pdo->prepare("UPDATE orders SET status = ?, tracking_info = ? WHERE id = ?");
    
    if ($stmt->execute([$status, $tracking_info, $order_id])) {
        $success = 'Tracking information updated successfully';
        
        // Log the activity
        $stmt = $pdo->prepare("INSERT INTO activity_log (activity_type, description, reference_id, reference_table) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            'tracking_updated',
            "Tracking updated for Order #$order_id - Status: " . ucfirst($status),
            $order_id,
            'orders'
        ]);
        
        // Refresh order data
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $error = 'Failed to update tracking information. Please try again.';
    }
}
?>

<?php include '../includes/header.php'; ?>

<style>
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.admin-update-tracking-section h1 {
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

/* Order Summary */
.order-summary-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.order-summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.summary-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #2e7d32;
}

.summary-label {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 5px;
    font-weight: 600;
}

.summary-value {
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

.status-approved {
    background: #e3f2fd;
    color: #1565c0;
    border: 1px solid #2196f3;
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

/* Form Styles */
.tracking-form-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.tracking-form-card h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    font-size: 1.5rem;
    border-bottom: 2px solid #e8f5e8;
    padding-bottom: 10px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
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

.form-group input,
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

.form-group input:focus,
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

.required-field::after {
    content: " *";
    color: #f44336;
}

.form-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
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

/* Order Items Preview */
.order-items-preview {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-top: 15px;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #e9ecef;
}

.order-item:last-child {
    border-bottom: none;
}

.item-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.item-thumb {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #e0e0e0;
}

.no-thumb {
    width: 40px;
    height: 40px;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    color: #999;
    font-size: 0.7rem;
}

.item-details {
    flex: 1;
}

.item-name {
    font-weight: 600;
    color: #333;
}

.item-meta {
    font-size: 0.85rem;
    color: #666;
}

.item-total {
    font-weight: bold;
    color: #2e7d32;
}

/* Character Counter */
.character-count {
    text-align: right;
    font-size: 0.85rem;
    color: #666;
    margin-top: 5px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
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
    
    .order-summary-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .admin-update-tracking-section h1 {
        font-size: 2rem;
    }
    
    .tracking-form-card {
        padding: 20px;
    }
    
    .order-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .item-total {
        align-self: flex-end;
    }
}
</style>

<div class="container">
    <section class="admin-update-tracking-section">
        <h1>Process Orders #<?php echo $order['id']; ?></h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Order Summary -->
        <div class="order-summary-card">
            <h2>📋 Order Summary</h2>
            <div class="order-summary-grid">
                <div class="summary-item">
                    <div class="summary-label">Farmer</div>
                    <div class="summary-value"><?php echo htmlspecialchars($order['farmer_name'] ?? 'Unknown Farmer'); ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Order Date</div>
                    <div class="summary-value"><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Total Amount</div>
                    <div class="summary-value"><?php echo formatPrice($order['total_amount']); ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Current Status</div>
                    <div class="summary-value">
                        <span class="status-badge status-<?php echo $order['status']; ?>" id="currentStatus">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Order Items Preview -->
            <?php if (count($order_items) > 0): ?>
                <div class="order-items-preview">
                    <h3 style="margin-bottom: 15px; color: #2e7d32;">🛒 Order Items</h3>
                    <?php foreach ($order_items as $item): ?>
                        <div class="order-item">
                            <div class="item-info">
                                <?php if ($item['image']): ?>
                                    <img src="../assets/uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['product_name']; ?>" class="item-thumb">
                                <?php else: ?>
                                    <div class="no-thumb">No Image</div>
                                <?php endif; ?>
                                <div class="item-details">
                                    <div class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                    <div class="item-meta">Qty: <?php echo $item['quantity']; ?> × <?php echo formatPrice($item['price']); ?></div>
                                </div>
                            </div>
                            <div class="item-total"><?php echo formatPrice($item['price'] * $item['quantity']); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Progress Tracker -->
        <div class="progress-tracker">
            <h2>📦 Order Progress</h2>
            <div class="progress-steps">
                <div class="progress-bar" id="progressBar"></div>
                <div class="progress-step <?php echo getStepClass($order['status'], 'pending'); ?>" id="stepPending">
                    <div class="step-icon">1</div>
                    <div class="step-label">Pending</div>
                </div>
                <div class="progress-step <?php echo getStepClass($order['status'], 'approved'); ?>" id="stepApproved">
                    <div class="step-icon">2</div>
                    <div class="step-label">Approved</div>
                </div>
                <div class="progress-step <?php echo getStepClass($order['status'], 'shipped'); ?>" id="stepShipped">
                    <div class="step-icon">3</div>
                    <div class="step-label">Shipped</div>
                </div>
                <div class="progress-step <?php echo getStepClass($order['status'], 'delivered'); ?>" id="stepDelivered">
                    <div class="step-icon">4</div>
                    <div class="step-label">Delivered</div>
                </div>
            </div>
        </div>
        
        <!-- Tracking Form -->
        <div class="tracking-form-card">
            <h2>⚡ Update Tracking Information</h2>
            <form method="POST" action="" id="trackingForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="status" class="required-field">Order Status</label>
                        <select id="status" name="status" required>
                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="approved" <?php echo $order['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="courier_name">Courier Service</label>
                        <input type="text" id="courier_name" name="courier_name" placeholder="e.g., DHL, FedEx, UPS">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="tracking_number">Tracking Number</label>
                        <input type="text" id="tracking_number" name="tracking_number" placeholder="Enter tracking number">
                    </div>
                    
                    <div class="form-group">
                        <label for="estimated_delivery">Estimated Delivery</label>
                        <input type="date" id="estimated_delivery" name="estimated_delivery">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="tracking_info">Tracking Details & Notes</label>
                    <textarea id="tracking_info" name="tracking_info" rows="4" placeholder="Enter tracking details, courier information, delivery instructions, etc." maxlength="500"><?php echo isset($order['tracking_info']) ? htmlspecialchars($order['tracking_info']) : ''; ?></textarea>
                    <div class="character-count"><span id="trackingCount">0</span>/500 characters</div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Tracking</button>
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
    
    // Real-time status change effects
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
        if (newStatus === 'delivered') {
            if (!confirm('Mark this order as delivered? This will complete the order process.')) {
                this.value = '<?php echo $order['status']; ?>';
                updateProgressBar();
                return;
            }
        }
        
        // Auto-fill tracking info for shipped status
        if (newStatus === 'shipped') {
            const trackingInfo = document.getElementById('tracking_info');
            const courierName = document.getElementById('courier_name').value;
            const trackingNumber = document.getElementById('tracking_number').value;
            
            if (trackingInfo.value === '' && (courierName || trackingNumber)) {
                let autoText = 'Order has been shipped';
                if (courierName) autoText += ` via ${courierName}`;
                if (trackingNumber) autoText += `. Tracking #: ${trackingNumber}`;
                autoText += '. Expected delivery within 3-5 business days.';
                
                trackingInfo.value = autoText;
                updateCharCounter();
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
            case 'approved':
                progressWidth = 33;
                document.getElementById('stepPending').classList.add('step-completed');
                document.getElementById('stepApproved').classList.add('step-active');
                break;
            case 'shipped':
                progressWidth = 66;
                document.getElementById('stepPending').classList.add('step-completed');
                document.getElementById('stepApproved').classList.add('step-completed');
                document.getElementById('stepShipped').classList.add('step-active');
                break;
            case 'delivered':
                progressWidth = 100;
                document.querySelectorAll('.progress-step').forEach(step => {
                    step.classList.add('step-completed');
                });
                break;
        }
        
        progressBar.style.width = progressWidth + '%';
    }
    
    // Character counter for tracking info
    const trackingInfo = document.getElementById('tracking_info');
    
    function updateCharCounter() {
        const length = trackingInfo.value.length;
        const counter = document.getElementById('trackingCount');
        counter.textContent = length;
        
        if (length > 450) {
            counter.style.color = '#f44336';
        } else if (length > 400) {
            counter.style.color = '#ff9800';
        } else {
            counter.style.color = '#666';
        }
    }
    
    trackingInfo.addEventListener('input', updateCharCounter);
    updateCharCounter(); // Initialize counter
    
    // Auto-suggest courier names
    const courierInput = document.getElementById('courier_name');
    const courierSuggestions = ['DHL', 'FedEx', 'UPS', 'USPS', 'Blue Dart', 'DTDC', 'Professional Couriers'];
    
    courierInput.addEventListener('input', function() {
        // Simple auto-complete could be implemented here
    });
    
    // Form validation
    const form = document.getElementById('trackingForm');
    form.addEventListener('submit', function(e) {
        const status = statusSelect.value;
        const trackingInfoValue = trackingInfo.value.trim();
        
        if (status === 'shipped' && trackingInfoValue === '') {
            if (!confirm('You are marking the order as shipped without adding tracking details. Continue?')) {
                e.preventDefault();
                return;
            }
        }
        
        if (status === 'delivered' && trackingInfoValue === '') {
            if (!confirm('You are marking the order as delivered without adding delivery notes. Continue?')) {
                e.preventDefault();
                return;
            }
        }
    });
});
</script>

<?php
// Helper function for progress steps
function getStepClass($currentStatus, $stepStatus) {
    $statusOrder = ['pending', 'approved', 'shipped', 'delivered'];
    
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