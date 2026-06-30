<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if farmer is logged in
farmerAuthCheck();

$cartItems = getCartItems($pdo);
$cartTotal = getCartTotal($pdo);
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

// Handle remove from cart
if (isset($_GET['remove'])) {
    $product_id = intval($_GET['remove']);
    removeFromCart($product_id);
    $_SESSION['success'] = 'Product removed from cart successfully!';
    header("Location: cart.php");
    exit();
}

// Handle update quantity
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_quantities'])) {
    foreach ($_POST['quantities'] as $product_id => $quantity) {
        $product_id = intval($product_id);
        $quantity = intval($quantity);
        
        if ($quantity > 0) {
            $product = getProductById($pdo, $product_id);
            if ($product && $product['stock'] >= $quantity) {
                $_SESSION['cart'][$product_id] = $quantity;
            } else {
                $_SESSION['error'] = 'Some products have insufficient stock. Please check quantities.';
            }
        } else {
            removeFromCart($product_id);
        }
    }
    header("Location: cart.php");
    exit();
}

// Handle clear cart
if (isset($_GET['clear'])) {
    clearCart();
    $_SESSION['success'] = 'Cart cleared successfully!';
    header("Location: cart.php");
    exit();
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

.cart-section {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow);
    margin-top: 20px;
}

.cart-section h1 {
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
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Cart Layout */
.cart-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 40px;
}

@media (max-width: 768px) {
    .cart-layout {
        grid-template-columns: 1fr;
    }
}

/* Cart Items */
.cart-items {
    background: var(--white);
    border-radius: 15px;
    box-shadow: var(--shadow);
    overflow: hidden;
}

.cart-header {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: var(--white);
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.cart-header h2 {
    margin: 0;
    font-size: 1.4rem;
}

.cart-count {
    background: var(--secondary);
    color: var(--primary);
    padding: 5px 12px;
    border-radius: 15px;
    font-weight: 600;
    font-size: 0.9rem;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
}

.cart-table th {
    background: #f8f9fa;
    padding: 20px;
    text-align: left;
    font-weight: 600;
    color: var(--text);
    border-bottom: 2px solid #e9ecef;
}

.cart-table td {
    padding: 20px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.cart-product {
    display: flex;
    align-items: center;
    gap: 15px;
}

.cart-product img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid var(--primary);
}

.cart-product-info h4 {
    margin: 0 0 5px 0;
    color: var(--text);
    font-size: 1.1rem;
}

.cart-product-info p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.cart-product-category {
    background: rgba(46, 139, 87, 0.1);
    color: var(--primary);
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
}

/* Quantity Controls */
.quantity-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.quantity-btn {
    background: var(--primary);
    color: var(--white);
    border: none;
    width: 35px;
    height: 35px;
    border-radius: 8px;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.quantity-btn:hover {
    background: var(--primary-dark);
    transform: scale(1.1);
}

.quantity-btn:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
}

.quantity-input {
    width: 60px;
    padding: 8px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    text-align: center;
    font-weight: 600;
    background: var(--white);
}

.quantity-input:focus {
    border-color: var(--primary);
    outline: none;
}

/* Price Styling */
.price {
    font-weight: 600;
    color: var(--text);
}

.rupee-price {
    font-weight: bold;
    color: var(--primary);
    font-family: Arial, sans-serif;
}

.total-price {
    font-size: 1.1rem;
    font-weight: bold;
    color: var(--primary);
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 8px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    font-size: 0.9rem;
}

.btn-danger {
    background: #dc3545;
    color: var(--white);
}

.btn-danger:hover {
    background: #c82333;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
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

/* Cart Summary */
.cart-summary {
    background: var(--white);
    border-radius: 15px;
    box-shadow: var(--shadow);
    padding: 25px;
    position: sticky;
    top: 20px;
    height: fit-content;
}

.cart-summary h3 {
    color: var(--primary);
    margin-bottom: 20px;
    font-size: 1.3rem;
    text-align: center;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}

.summary-item:last-child {
    border-bottom: none;
    font-weight: bold;
    font-size: 1.1rem;
    color: var(--primary);
}

.summary-actions {
    margin-top: 25px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.btn-success {
    background: #28a745;
    color: var(--white);
    padding: 15px;
    font-size: 1rem;
    justify-content: center;
}

.btn-success:hover {
    background: #218838;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.btn-outline {
    background: transparent;
    border: 2px solid var(--primary);
    color: var(--primary);
    justify-content: center;
}

.btn-outline:hover {
    background: var(--primary);
    color: var(--white);
    transform: translateY(-2px);
}

/* Empty Cart */
.empty-cart {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.empty-cart i {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.5;
    color: var(--primary);
}

.empty-cart h3 {
    color: var(--primary);
    margin-bottom: 15px;
}

.empty-cart p {
    margin-bottom: 25px;
    font-size: 1.1rem;
}

/* Stock Warning */
.stock-warning {
    color: #dc3545;
    font-size: 0.8rem;
    margin-top: 5px;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .cart-section h1 {
        font-size: 2rem;
    }
    
    .cart-table {
        display: block;
        overflow-x: auto;
    }
    
    .cart-product {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
    
    .cart-product img {
        width: 60px;
        height: 60px;
    }
    
    .quantity-controls {
        justify-content: center;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}

/* Loading Animation */
.loading {
    opacity: 0.7;
    pointer-events: none;
}

.btn-loading {
    position: relative;
    color: transparent;
}

.btn-loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 18px;
    height: 18px;
    margin: -9px 0 0 -9px;
    border: 2px solid transparent;
    border-top: 2px solid var(--white);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Notification */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 25px;
    border-radius: 10px;
    color: var(--white);
    z-index: 1000;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 10px;
    transform: translateX(400px);
    transition: transform 0.3s ease;
}

.notification.show {
    transform: translateX(0);
}

.notification-success {
    background: linear-gradient(135deg, #28a745, #218838);
}

.notification-error {
    background: linear-gradient(135deg, #dc3545, #c82333);
}

.notification-warning {
    background: linear-gradient(135deg, #ffc107, #e0a800);
}
</style>

<div class="container">
    <section class="cart-section">
        <h1>🛒 Shopping Cart</h1>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (count($cartItems) > 0): ?>
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items">
                    <div class="cart-header">
                        <h2>Your Cart Items</h2>
                        <div class="cart-count"><?php echo $cartCount; ?> items</div>
                    </div>
                    
                    <form method="POST" action="" id="cartForm">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item): ?>
                                    <tr class="cart-item" data-product-id="<?php echo $item['id']; ?>">
                                        <td>
                                            <div class="cart-product">
                                                <img src="../assets/uploads/<?php echo $item['image'] ?: 'default-product.jpg'; ?>" 
                                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                     onerror="this.src='../assets/images/default-product.jpg'">
                                                <div class="cart-product-info">
                                                    <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                                    <span class="cart-product-category"><?php echo ucfirst($item['category']); ?></span>
                                                    <?php if ($item['quantity'] > $item['stock']): ?>
                                                        <div class="stock-warning">
                                                            <i class="fas fa-exclamation-triangle"></i>
                                                            Only <?php echo $item['stock']; ?> available
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="price rupee-price"><?php echo formatPrice($item['price']); ?></td>
                                        <td>
                                            <div class="quantity-controls">
                                                <button type="button" class="quantity-btn minus-btn" 
                                                        onclick="updateQuantity(<?php echo $item['id']; ?>, -1, <?php echo $item['stock']; ?>)">-</button>
                                                <input type="number" 
                                                       name="quantities[<?php echo $item['id']; ?>]" 
                                                       value="<?php echo $item['quantity']; ?>" 
                                                       min="1" 
                                                       max="<?php echo $item['stock']; ?>"
                                                       class="quantity-input"
                                                       onchange="validateQuantity(<?php echo $item['id']; ?>, this.value, <?php echo $item['stock']; ?>)">
                                                <button type="button" class="quantity-btn plus-btn" 
                                                        onclick="updateQuantity(<?php echo $item['id']; ?>, 1, <?php echo $item['stock']; ?>)">+</button>
                                            </div>
                                        </td>
                                        <td class="total-price rupee-price"><?php echo formatPrice($item['total']); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="cart.php?remove=<?php echo $item['id']; ?>" 
                                                   class="btn btn-danger remove-btn"
                                                   onclick="return confirm('Remove this item from cart?')">
                                                    <i class="fas fa-trash"></i>
                                                    Remove
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div style="padding: 20px; text-align: center; border-top: 1px solid #f0f0f0;">
                            <button type="submit" name="update_quantities" class="btn btn-secondary">
                                <i class="fas fa-sync-alt"></i>
                                Update Cart
                            </button>
                            <a href="cart.php?clear=1" class="btn btn-danger" 
                               onclick="return confirm('Clear entire cart? This action cannot be undone.')">
                                <i class="fas fa-broom"></i>
                                Clear Cart
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    
                    <div class="summary-item">
                        <span>Items (<?php echo $cartCount; ?>):</span>
                        <span class="rupee-price"><?php echo formatPrice($cartTotal); ?></span>
                    </div>
                    <div class="summary-item">
                        <span>Shipping:</span>
                        <span class="rupee-price">₹0.00</span>
                    </div>
                    <div class="summary-item">
                        <span>Tax (18%):</span>
                        <span class="rupee-price"><?php echo formatPrice($cartTotal * 0.18); ?></span>
                    </div>
                    <div class="summary-item">
                        <span><strong>Total:</strong></span>
                        <span class="rupee-price"><strong><?php echo formatPrice($cartTotal * 1.18); ?></strong></span>
                    </div>
                    
                    <div class="summary-actions">
                        <a href="checkout.php" class="btn btn-success">
                            <i class="fas fa-lock"></i>
                            Proceed to Checkout
                        </a>
                        <a href="buy.php" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i>
                            Continue Shopping
                        </a>
                    </div>
                    
                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; text-align: center;">
                        <small style="color: #666;">
                            <i class="fas fa-shield-alt"></i>
                            Secure checkout • Free shipping • Easy returns
                        </small>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Your Cart is Empty</h3>
                <p>Looks like you haven't added any products to your cart yet.</p>
                <a href="buy.php" class="btn btn-primary" style="padding: 15px 30px;">
                    <i class="fas fa-shopping-bag"></i>
                    Start Shopping
                </a>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
// Quantity Controls
function updateQuantity(productId, change, maxStock) {
    const input = document.querySelector(`input[name="quantities[${productId}]"]`);
    let currentValue = parseInt(input.value) || 1;
    let newValue = currentValue + change;
    
    if (newValue < 1) newValue = 1;
    if (newValue > maxStock) {
        showNotification(`Maximum quantity is ${maxStock}`, 'warning');
        newValue = maxStock;
    }
    
    input.value = newValue;
    updateItemTotal(productId, newValue);
}

function validateQuantity(productId, value, maxStock) {
    let numValue = parseInt(value) || 1;
    
    if (numValue < 1) {
        numValue = 1;
        showNotification('Minimum quantity is 1', 'warning');
    } else if (numValue > maxStock) {
        numValue = maxStock;
        showNotification(`Maximum quantity is ${maxStock}`, 'warning');
    }
    
    const input = document.querySelector(`input[name="quantities[${productId}]"]`);
    input.value = numValue;
    updateItemTotal(productId, numValue);
}

function updateItemTotal(productId, quantity) {
    // This would typically make an AJAX call to calculate the total
    // For now, we'll just update the display locally
    const row = document.querySelector(`tr[data-product-id="${productId}"]`);
    const priceElement = row.querySelector('.price');
    const totalElement = row.querySelector('.total-price');
    
    const price = parseFloat(priceElement.textContent.replace('₹', '').replace(/,/g, ''));
    const total = price * quantity;
    
    totalElement.textContent = '₹' + total.toLocaleString('en-IN', { 
        minimumFractionDigits: 2, 
        maximumFractionDigits: 2 
    });
}

// Form Submission with Loading
const cartForm = document.getElementById('cartForm');
const updateBtn = cartForm.querySelector('button[name="update_quantities"]');

cartForm.addEventListener('submit', function(e) {
    // Show loading state
    updateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    updateBtn.classList.add('btn-loading');
    updateBtn.disabled = true;
    
    // Allow form to submit normally
});

// Remove Item with Confirmation
document.querySelectorAll('.remove-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        if (!confirm('Are you sure you want to remove this item from your cart?')) {
            e.preventDefault();
        } else {
            // Show loading state
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Removing...';
            this.classList.add('loading');
        }
    });
});

// Notification System
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => {
        notification.remove();
    });
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${getNotificationIcon(type)}"></i>
        ${message}
    `;
    
    // Add to document
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

function getNotificationIcon(type) {
    switch (type) {
        case 'success': return 'check-circle';
        case 'error': return 'exclamation-triangle';
        case 'warning': return 'exclamation-circle';
        default: return 'info-circle';
    }
}

// Auto-save cart (optional feature)
let saveTimeout;
function autoSaveCart() {
    clearTimeout(saveTimeout);
    saveTimeout = setTimeout(() => {
        // This would typically make an AJAX call to save the cart
        console.log('Auto-saving cart...');
    }, 2000);
}

// Initialize auto-save on quantity changes
document.querySelectorAll('.quantity-input, .quantity-btn').forEach(element => {
    element.addEventListener('change', autoSaveCart);
    element.addEventListener('click', autoSaveCart);
});
</script>

<?php include '../includes/footer.php'; ?>