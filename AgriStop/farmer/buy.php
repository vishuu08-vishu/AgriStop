<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if farmer is logged in
farmerAuthCheck();

$category = isset($_GET['category']) ? $_GET['category'] : null;
$products = getProducts($pdo, $category);

// Get cart items to check which products are already in cart
$cartItems = getCartItems($pdo);
$cartProductIds = [];
foreach ($cartItems as $item) {
    $cartProductIds[] = $item['id'];
}

// Get cart total for display
$cartTotal = getCartTotal($pdo);
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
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

.buy-section h1 {
    text-align: center;
    color: var(--primary);
    margin-bottom: 30px;
    font-size: 2.8rem;
    font-weight: 700;
}

/* Cart Summary */
.cart-summary {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: var(--white);
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: var(--shadow);
}

.cart-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.cart-icon {
    font-size: 2rem;
}

.cart-text h3 {
    margin: 0 0 5px 0;
    font-size: 1.2rem;
}

.cart-text p {
    margin: 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

.view-cart-btn {
    background: var(--secondary);
    color: var(--primary);
    padding: 12px 25px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
}

.view-cart-btn:hover {
    background: var(--white);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
}

/* Category Filters */
.category-filters {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.category-filter {
    padding: 15px 30px;
    border: 2px solid var(--primary);
    border-radius: 25px;
    text-decoration: none;
    color: var(--primary);
    font-weight: 600;
    transition: var(--transition);
    background: var(--white);
    display: flex;
    align-items: center;
    gap: 8px;
}

.category-filter:hover,
.category-filter.active {
    background: var(--primary);
    color: var(--white);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(46, 125, 50, 0.3);
}

/* Products Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin-top: 20px;
}

.product-card {
    background: var(--white);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    border: 2px solid transparent;
    position: relative;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    border-color: var(--primary);
}

.product-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: var(--secondary);
    color: var(--primary);
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
    z-index: 2;
}

.product-image {
    height: 220px;
    overflow: hidden;
    position: relative;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.1);
}

.product-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(transparent 60%, rgba(0,0,0,0.7));
    opacity: 0;
    transition: var(--transition);
}

.product-card:hover .product-overlay {
    opacity: 1;
}

.product-details {
    padding: 25px;
    position: relative;
}

.product-details h3 {
    color: var(--primary);
    margin-bottom: 10px;
    font-size: 1.4rem;
    font-weight: 600;
}

.product-category {
    background: rgba(46, 139, 87, 0.1);
    color: var(--primary);
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 15px;
}

.product-description {
    color: #666;
    margin-bottom: 15px;
    line-height: 1.5;
    font-size: 0.9rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-price {
    font-size: 1.6rem;
    font-weight: bold;
    color: var(--primary);
    margin-bottom: 10px;
}

.rupee-price {
    font-family: Arial, sans-serif;
}

.product-stock {
    margin-bottom: 20px;
    font-size: 0.9rem;
}

.stock-available {
    color: #4caf50;
    font-weight: 600;
}

.stock-low {
    color: #ff9800;
    font-weight: 600;
}

.stock-out {
    color: #f44336;
    font-weight: 600;
}

/* Quantity Selector */
.quantity-selector {
    margin-bottom: 20px;
}

.quantity-controls {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--light);
    border-radius: 10px;
    padding: 5px;
    width: fit-content;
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

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 15px 25px;
    border: none;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    text-align: center;
    width: 100%;
    font-size: 1rem;
    position: relative;
    overflow: hidden;
}

.btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: var(--transition);
}

.btn:hover::before {
    left: 100%;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: var(--white);
    box-shadow: 0 5px 15px rgba(46, 139, 87, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(46, 139, 87, 0.4);
}

.btn-success {
    background: linear-gradient(135deg, #4caf50, #45a049);
    color: var(--white);
    box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
}

.btn-success:hover {
    background: linear-gradient(135deg, #45a049, #4caf50);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
}

.btn-secondary {
    background: linear-gradient(135deg, #2196f3, #1976d2);
    color: var(--white);
    box-shadow: 0 5px 15px rgba(33, 150, 243, 0.3);
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #1976d2, #2196f3);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(33, 150, 243, 0.4);
}

.btn-disabled {
    background: #9e9e9e !important;
    cursor: not-allowed !important;
    transform: none !important;
    box-shadow: none !important;
}

/* Empty State */
.no-products {
    text-align: center;
    color: #666;
    font-size: 1.1rem;
    grid-column: 1 / -1;
    padding: 60px 20px;
}

.no-products i {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.5;
    color: var(--primary);
}

.no-products h3 {
    color: var(--primary);
    margin-bottom: 15px;
}

/* Success Message */
.alert-success {
    background: #d4edda;
    color: #155724;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    border: 1px solid #c3e6cb;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
}

/* Search and Filter */
.search-filter {
    background: var(--white);
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: var(--shadow);
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.search-box {
    flex: 1;
    min-width: 300px;
    position: relative;
}

.search-box input {
    width: 100%;
    padding: 15px 45px 15px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    transition: var(--transition);
}

.search-box input:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.1);
}

.search-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    }
}

@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .buy-section h1 {
        font-size: 2.2rem;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .category-filters {
        gap: 10px;
    }
    
    .category-filter {
        padding: 12px 20px;
        font-size: 0.9rem;
    }
    
    .cart-summary {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .search-filter {
        flex-direction: column;
    }
    
    .search-box {
        min-width: 100%;
    }
}

@media (max-width: 480px) {
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .product-details {
        padding: 20px;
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
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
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
    background: linear-gradient(135deg, #4caf50, #45a049);
}

.notification-error {
    background: linear-gradient(135deg, #f44336, #d32f2f);
}

.notification-warning {
    background: linear-gradient(135deg, #ff9800, #f57c00);
}

.notification-info {
    background: linear-gradient(135deg, #2196f3, #1976d2);
}
</style>

<div class="container">
    <section class="buy-section">
        <h1>🛒 Buy Products</h1>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <!-- Cart Summary -->
        <div class="cart-summary">
            <div class="cart-info">
                <div class="cart-icon">🛒</div>
                <div class="cart-text">
                    <h3>Your Shopping Cart</h3>
                    <p><?php echo $cartCount; ?> items • Total: <?php echo formatPrice($cartTotal); ?></p>
                </div>
            </div>
            <a href="cart.php" class="view-cart-btn">
                <i class="fas fa-shopping-cart"></i>
                View Cart
            </a>
        </div>

        <!-- Search and Filter -->
        <div class="search-filter">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="🔍 Search products...">
                <div class="search-icon"></div>
            </div>
        </div>
        
        <!-- Category Filters -->
        <div class="category-filters">
            <a href="buy.php" class="category-filter <?php echo !$category ? 'active' : ''; ?>">
                🌟 All Products
            </a>
            <a href="buy.php?category=seeds" class="category-filter <?php echo $category == 'seeds' ? 'active' : ''; ?>">
                🌱 Seeds
            </a>
            <a href="buy.php?category=fertilizers" class="category-filter <?php echo $category == 'fertilizers' ? 'active' : ''; ?>">
                🧪 Fertilizers
            </a>
            <a href="buy.php?category=pesticides" class="category-filter <?php echo $category == 'pesticides' ? 'active' : ''; ?>">
                🐛 Pesticides
            </a>
            <a href="buy.php?category=tools" class="category-filter <?php echo $category == 'tools' ? 'active' : ''; ?>">
                🛠️ Tools
            </a>
        </div>
        
        <!-- Products Grid -->
        <div class="products-grid">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card" data-name="<?php echo strtolower($product['name']); ?>" data-category="<?php echo $product['category']; ?>">
                        <?php if ($product['stock'] <= 10 && $product['stock'] > 0): ?>
                            <div class="product-badge">Low Stock!</div>
                        <?php elseif ($product['stock'] == 0): ?>
                            <div class="product-badge" style="background: #f44336; color: white;">Out of Stock</div>
                        <?php endif; ?>
                        
                        <div class="product-image">
                            <img src="../assets/uploads/<?php echo $product['image'] ?: 'default-product.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 onerror="this.src='../assets/images/default-product.jpg'">
                            <div class="product-overlay"></div>
                        </div>
                        
                        <div class="product-details">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-category"><?php echo ucfirst($product['category']); ?></p>
                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            <p class="product-price rupee-price"><?php echo formatPrice($product['price']); ?></p>
                            
                            <p class="product-stock <?php echo $product['stock'] == 0 ? 'stock-out' : ($product['stock'] <= 10 ? 'stock-low' : 'stock-available'); ?>">
                                <?php if ($product['stock'] == 0): ?>
                                    ❌ Out of Stock
                                <?php elseif ($product['stock'] <= 10): ?>
                                    ⚠️ Only <?php echo $product['stock']; ?> left
                                <?php else: ?>
                                    ✅ In Stock (<?php echo $product['stock']; ?> available)
                                <?php endif; ?>
                            </p>
                            
                            <?php if ($product['stock'] > 0): ?>
                                <?php if (in_array($product['id'], $cartProductIds)): ?>
                                    <!-- Product is in cart - Show View Cart button -->
                                    <a href="cart.php" class="btn btn-success">
                                        <i class="fas fa-shopping-cart"></i>
                                        View in Cart
                                    </a>
                                <?php else: ?>
                                    <!-- Product is not in cart - Show Add to Cart form -->
                                    <form method="POST" action="add_to_cart.php" class="add-to-cart-form">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <div class="quantity-selector">
                                            <div class="quantity-controls">
                                                <button type="button" class="quantity-btn minus-btn" onclick="decrementQuantity(<?php echo $product['id']; ?>)">-</button>
                                                <input type="number" 
                                                       id="quantity_<?php echo $product['id']; ?>" 
                                                       name="quantity" 
                                                       value="1" 
                                                       min="1" 
                                                       max="<?php echo $product['stock']; ?>"
                                                       class="quantity-input"
                                                       onchange="validateQuantity(<?php echo $product['id']; ?>, <?php echo $product['stock']; ?>)">
                                                <button type="button" class="quantity-btn plus-btn" onclick="incrementQuantity(<?php echo $product['id']; ?>, <?php echo $product['stock']; ?>)">+</button>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-cart-plus"></i>
                                            Add to Cart
                                        </button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <!-- Out of stock -->
                                <button class="btn btn-disabled" disabled>
                                    <i class="fas fa-times-circle"></i>
                                    Out of Stock
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-products">
                    <i class="fas fa-seedling"></i>
                    <h3>No Products Found</h3>
                    <p>No products available in this category at the moment.</p>
                    <a href="buy.php" class="btn btn-secondary" style="margin-top: 20px;">
                        <i class="fas fa-arrow-left"></i>
                        View All Products
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<script>
// Scroll Animations
function animateOnScroll() {
    const elements = document.querySelectorAll('.product-card');
    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        if (elementTop < windowHeight - 100) {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }
    });
}

// Initialize animations
window.addEventListener('scroll', animateOnScroll);
window.addEventListener('load', animateOnScroll);

// Quantity Controls
function incrementQuantity(productId, maxStock) {
    const input = document.getElementById(`quantity_${productId}`);
    let value = parseInt(input.value) || 1;
    if (value < maxStock) {
        input.value = value + 1;
    } else {
        showNotification(`Maximum quantity is ${maxStock}`, 'warning');
    }
}

function decrementQuantity(productId) {
    const input = document.getElementById(`quantity_${productId}`);
    let value = parseInt(input.value) || 1;
    if (value > 1) {
        input.value = value - 1;
    }
}

function validateQuantity(productId, maxStock) {
    const input = document.getElementById(`quantity_${productId}`);
    let value = parseInt(input.value) || 1;
    
    if (value < 1) {
        input.value = 1;
        showNotification('Minimum quantity is 1', 'warning');
    } else if (value > maxStock) {
        input.value = maxStock;
        showNotification(`Maximum quantity is ${maxStock}`, 'warning');
    }
}

// Search Functionality
const searchInput = document.getElementById('searchInput');
const productCards = document.querySelectorAll('.product-card');

searchInput.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    
    productCards.forEach(card => {
        const productName = card.getAttribute('data-name');
        const productCategory = card.getAttribute('data-category');
        
        if (productName.includes(searchTerm) || productCategory.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Add to Cart with AJAX
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.add-to-cart-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const productId = formData.get('product_id');
            const quantity = formData.get('quantity');
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            submitBtn.classList.add('btn-loading');
            submitBtn.disabled = true;
            
            // Submit form via AJAX
            fetch('add_to_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // Show success message
                showNotification('Product added to cart successfully!', 'success');
                
                // Change to View Cart button
                setTimeout(() => {
                    const viewCartBtn = document.createElement('a');
                    viewCartBtn.href = 'cart.php';
                    viewCartBtn.className = 'btn btn-success';
                    viewCartBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> View in Cart';
                    form.parentNode.replaceChild(viewCartBtn, form);
                    
                    // Update cart summary
                    updateCartSummary();
                }, 1000);
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Failed to add product to cart', 'error');
                submitBtn.innerHTML = originalText;
                submitBtn.classList.remove('btn-loading');
                submitBtn.disabled = false;
            });
        });
    });
});

// Update Cart Summary
function updateCartSummary() {
    // This would typically make an AJAX call to get updated cart data
    // For now, we'll just reload the page after a short delay
    setTimeout(() => {
        window.location.reload();
    }, 2000);
}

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

// Initialize product card animations
document.querySelectorAll('.product-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = 'all 0.6s ease';
});

// Initialize animations on load
setTimeout(animateOnScroll, 100);
</script>

<?php include '../includes/footer.php'; ?>