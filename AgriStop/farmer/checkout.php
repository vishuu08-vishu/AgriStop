<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if farmer is logged in
farmerAuthCheck();

$cartItems = getCartItems($pdo);
$cartTotal = getCartTotal($pdo);

// Redirect if cart is empty
if (count($cartItems) == 0) {
    header("Location: cart.php");
    exit();
}

// Get farmer details
$farmer = getFarmerDetails($pdo, $_SESSION['farmer_id']);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $delivery_name = sanitizeInput($_POST['delivery_name']);
    $delivery_address = sanitizeInput($_POST['delivery_address']);
    $delivery_phone = sanitizeInput($_POST['delivery_phone']);
    $delivery_pincode = sanitizeInput($_POST['delivery_pincode']);
    $delivery_city = sanitizeInput($_POST['delivery_city']);
    $delivery_state = sanitizeInput($_POST['delivery_state']);
    
    if (empty($delivery_name) || empty($delivery_address) || empty($delivery_phone) || empty($delivery_pincode)) {
        $error = 'Please fill in all required fields';
    } elseif (!preg_match('/^[6-9]\d{9}$/', $delivery_phone)) {
        $error = 'Please enter a valid Indian phone number';
    } elseif (!preg_match('/^\d{6}$/', $delivery_pincode)) {
        $error = 'Please enter a valid 6-digit pincode';
    } else {
        // Create order
        try {
            $pdo->beginTransaction();
            
            // Check if new columns exist
            $stmt = $pdo->query("SHOW COLUMNS FROM orders LIKE 'delivery_pincode'");
            $newColumnsExist = $stmt->rowCount() > 0;
            
            if ($newColumnsExist) {
                // Insert order with new columns
                $stmt = $pdo->prepare("INSERT INTO orders (farmer_id, total_amount, delivery_name, delivery_address, delivery_phone, delivery_pincode, delivery_city, delivery_state) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$_SESSION['farmer_id'], $cartTotal, $delivery_name, $delivery_address, $delivery_phone, $delivery_pincode, $delivery_city, $delivery_state]);
            } else {
                // Insert order without new columns (fallback)
                $stmt = $pdo->prepare("INSERT INTO orders (farmer_id, total_amount, delivery_name, delivery_address, delivery_phone) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$_SESSION['farmer_id'], $cartTotal, $delivery_name, $delivery_address, $delivery_phone]);
            }
            
            $order_id = $pdo->lastInsertId();
            
            // Insert order items and update product stock
            foreach ($cartItems as $item) {
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
                
                // Update product stock
                $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['id']]);
            }
            
            $pdo->commit();
            
            // Clear cart
            clearCart();
            
            $_SESSION['success'] = 'Order placed successfully! Your order ID is #' . $order_id;
            header("Location: orders.php");
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Failed to place order: ' . $e->getMessage();
        }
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

.checkout-section h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 30px;
    font-size: 2.5rem;
}

.checkout-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-top: 20px;
}

.order-summary {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border: 2px solid #e8f5e8;
}

.order-summary h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    font-size: 1.5rem;
    border-bottom: 2px solid #e8f5e8;
    padding-bottom: 10px;
}

.order-items-list {
    margin-bottom: 20px;
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.order-item:last-child {
    border-bottom: none;
}

.item-info {
    display: flex;
    align-items: center;
    gap: 15px;
    flex: 1;
}

.item-image {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
}

.item-details h4 {
    margin: 0 0 5px 0;
    color: #333;
}

.item-details p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.item-price {
    text-align: right;
}

.item-price .price {
    font-weight: bold;
    color: #2e7d32;
    font-size: 1.1rem;
}

.item-price .quantity {
    color: #666;
    font-size: 0.9rem;
}

.order-total {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-top: 20px;
    text-align: center;
}

.order-total h3 {
    margin: 0;
    color: #2e7d32;
    font-size: 1.4rem;
}

.delivery-form {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border: 2px solid #e8f5e8;
}

.delivery-form h2 {
    color: #2e7d32;
    margin-bottom: 25px;
    font-size: 1.5rem;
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

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #2e7d32;
    box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.btn {
    display: inline-block;
    padding: 15px 30px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    font-size: 1.1rem;
    width: 100%;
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
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #545b62;
    transform: translateY(-2px);
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
}

.required {
    color: #dc3545;
}

.payment-methods {
    margin: 25px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.payment-methods h3 {
    margin-bottom: 15px;
    color: #2e7d32;
}

.payment-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 10px;
}

.payment-option {
    text-align: center;
    padding: 10px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.payment-option:hover {
    border-color: #2e7d32;
}

.payment-option.selected {
    border-color: #2e7d32;
    background: #e8f5e8;
}

.payment-icon {
    font-size: 1.5rem;
    margin-bottom: 5px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .checkout-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
    
    .checkout-section h1 {
        font-size: 2rem;
    }
    
    .order-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .item-price {
        text-align: left;
        width: 100%;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 15px;
    }
    
    .order-summary,
    .delivery-form {
        padding: 20px;
    }
    
    .btn {
        padding: 12px 25px;
        font-size: 1rem;
    }
}

/* Indian address specific styling */
.phone-prefix {
    display: flex;
    align-items: center;
}

.phone-prefix span {
    background: #f8f9fa;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-right: none;
    border-radius: 8px 0 0 8px;
    color: #666;
    font-weight: 600;
}

.phone-prefix input {
    border-radius: 0 8px 8px 0 !important;
}

.total-amount {
    font-size: 1.6rem;
    color: #2e7d32;
    font-weight: bold;
}

.database-notice {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    color: #856404;
}

.database-notice h4 {
    margin: 0 0 10px 0;
    color: #856404;
}
</style>

<div class="container">
    <section class="checkout-section">
        <h1>Checkout</h1>
        
        <?php 
        // Check if new database columns exist
        $stmt = $pdo->query("SHOW COLUMNS FROM orders LIKE 'delivery_pincode'");
        $newColumnsExist = $stmt->rowCount() > 0;
        
        if (!$newColumnsExist): ?>
        <div class="database-notice">
            <h4>⚠️ Database Update Required</h4>
            <p>For full Indian address support, please run this SQL command in your database:</p>
            <code style="background: #f8f9fa; padding: 10px; border-radius: 5px; display: block; margin: 10px 0;">
                ALTER TABLE orders ADD COLUMN delivery_pincode VARCHAR(10), ADD COLUMN delivery_city VARCHAR(100), ADD COLUMN delivery_state VARCHAR(100);
            </code>
            <p><strong>Current Mode:</strong> Basic address information only</p>
        </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="checkout-container">
            <!-- Order Summary -->
            <div class="order-summary">
                <h2>Order Summary</h2>
                
                <div class="order-items-list">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="order-item">
                            <div class="item-info">
                                <img src="../assets/uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="item-image">
                                <div class="item-details">
                                    <h4><?php echo $item['name']; ?></h4>
                                    <p><?php echo ucfirst($item['category']); ?></p>
                                </div>
                            </div>
                            <div class="item-price">
                                <div class="price"><?php echo formatPrice($item['price']); ?></div>
                                <div class="quantity">Qty: <?php echo $item['quantity']; ?></div>
                                <div class="subtotal"><?php echo formatPrice($item['total']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-total">
                    <h3>Total Amount: <span class="total-amount"><?php echo formatPrice($cartTotal); ?></span></h3>
                    <p>Inclusive of all taxes</p>
                </div>

                <div class="payment-methods">
                    <h3>Available Payment Methods</h3>
                    <div class="payment-options">
                        <div class="payment-option selected">
                            <div class="payment-icon">💳</div>
                            <div>Credit Card</div>
                        </div>
                        <div class="payment-option">
                            <div class="payment-icon">🏦</div>
                            <div>Debit Card</div>
                        </div>
                        <div class="payment-option">
                            <div class="payment-icon">📱</div>
                            <div>UPI</div>
                        </div>
                        <div class="payment-option">
                            <div class="payment-icon">💰</div>
                            <div>Cash on Delivery</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Delivery Information Form -->
            <div class="delivery-form">
                <h2>Delivery Information</h2>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="delivery_name">Full Name <span class="required">*</span></label>
                        <input type="text" id="delivery_name" name="delivery_name" value="<?php echo isset($_POST['delivery_name']) ? $_POST['delivery_name'] : $farmer['name']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="delivery_phone">Phone Number <span class="required">*</span></label>
                        <div class="phone-prefix">
                            <span>+91</span>
                            <input type="tel" id="delivery_phone" name="delivery_phone" value="<?php echo isset($_POST['delivery_phone']) ? $_POST['delivery_phone'] : $farmer['phone']; ?>" pattern="[6-9]\d{9}" placeholder="9876543210" required>
                        </div>
                        <small style="color: #666; margin-top: 5px; display: block;">Enter 10-digit Indian mobile number</small>
                    </div>
                    
                    <?php if ($newColumnsExist): ?>
                    <!-- Show full Indian address form if columns exist -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="delivery_pincode">Pincode <span class="required">*</span></label>
                            <input type="text" id="delivery_pincode" name="delivery_pincode" value="<?php echo isset($_POST['delivery_pincode']) ? $_POST['delivery_pincode'] : ''; ?>" pattern="\d{6}" placeholder="560001" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="delivery_city">City</label>
                            <input type="text" id="delivery_city" name="delivery_city" value="<?php echo isset($_POST['delivery_city']) ? $_POST['delivery_city'] : ''; ?>" placeholder="Bangalore">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="delivery_state">State</label>
                        <select id="delivery_state" name="delivery_state">
                            <option value="">Select State</option>
                            <option value="Andhra Pradesh" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Andhra Pradesh') ? 'selected' : ''; ?>>Andhra Pradesh</option>
                            <option value="Karnataka" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Karnataka') ? 'selected' : ''; ?>>Karnataka</option>
                            <option value="Kerala" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Kerala') ? 'selected' : ''; ?>>Kerala</option>
                            <option value="Tamil Nadu" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Tamil Nadu') ? 'selected' : ''; ?>>Tamil Nadu</option>
                            <option value="Maharashtra" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Maharashtra') ? 'selected' : ''; ?>>Maharashtra</option>
                            <option value="Delhi" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Delhi') ? 'selected' : ''; ?>>Delhi</option>
                            <option value="Uttar Pradesh" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Uttar Pradesh') ? 'selected' : ''; ?>>Uttar Pradesh</option>
                            <option value="Gujarat" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Gujarat') ? 'selected' : ''; ?>>Gujarat</option>
                            <option value="Rajasthan" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Rajasthan') ? 'selected' : ''; ?>>Rajasthan</option>
                            <option value="Punjab" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Punjab') ? 'selected' : ''; ?>>Punjab</option>
                            <option value="West Bengal" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'West Bengal') ? 'selected' : ''; ?>>West Bengal</option>
                            <option value="Other" <?php echo (isset($_POST['delivery_state']) && $_POST['delivery_state'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="delivery_address">Delivery Address <span class="required">*</span></label>
                        <textarea id="delivery_address" name="delivery_address" required placeholder="Enter your complete address with landmark<?php echo !$newColumnsExist ? ' (Include pincode, city, state in address)' : ''; ?>"><?php echo isset($_POST['delivery_address']) ? $_POST['delivery_address'] : $farmer['address']; ?></textarea>
                        <?php if (!$newColumnsExist): ?>
                            <small style="color: #666; margin-top: 5px; display: block;">Please include pincode, city, and state in your address since database upgrade is pending.</small>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        🚚 Place Order - <?php echo formatPrice($cartTotal); ?>
                    </button>
                </form>
                
                <div style="text-align: center; margin-top: 15px;">
                    <a href="cart.php" class="btn btn-secondary">← Back to Cart</a>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Payment method selection
    const paymentOptions = document.querySelectorAll('.payment-option');
    paymentOptions.forEach(option => {
        option.addEventListener('click', function() {
            paymentOptions.forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
        });
    });
    
    // Phone number validation
    const phoneInput = document.getElementById('delivery_phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
        });
    }
    
    // Pincode validation
    const pincodeInput = document.getElementById('delivery_pincode');
    if (pincodeInput) {
        pincodeInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
            if (this.value.length > 6) {
                this.value = this.value.slice(0, 6);
            }
        });
    }
});
</script>

<?php include '../includes/footer.php'; ?>