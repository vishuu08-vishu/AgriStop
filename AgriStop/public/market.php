<?php
include '../config/config.php';
include '../includes/functions.php';






$category = isset($_GET['category']) ? $_GET['category'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$products = getProducts($pdo, $category, $search, $sort);

// Get product counts for each category
$category_counts = [];
$categories = ['seeds', 'fertilizers', 'pesticides', 'tools'];
foreach ($categories as $cat) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE category = ? AND stock > 0");
    $stmt->execute([$cat]);
    $category_counts[$cat] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
}
$total_products = array_sum($category_counts);
?>

<?php include '../includes/header.php'; ?>

<style>
.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.market-section h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 30px;
    font-size: 2.5rem;
}

/* Statistics Cards */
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

.stat-card.total {
    border-left-color: #4caf50;
    background: linear-gradient(135deg, #f8fff8, #e8f5e8);
}

.stat-card.seeds {
    border-left-color: #4caf50;
    background: linear-gradient(135deg, #f0fff0, #e8f5e8);
}

.stat-card.fertilizers {
    border-left-color: #ff9800;
    background: linear-gradient(135deg, #fff8f0, #fff3e0);
}

.stat-card.pesticides {
    border-left-color: #f44336;
    background: linear-gradient(135deg, #fff0f0, #ffebee);
}

.stat-card.tools {
    border-left-color: #2196f3;
    background: linear-gradient(135deg, #f0f8ff, #e3f2fd);
}

/* Category Filters */
.category-filters {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    flex-wrap: wrap;
    justify-content: center;
}

.category-filter {
    padding: 12px 25px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    text-decoration: none;
    color: #495057;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.category-filter:hover,
.category-filter.active {
    background: #e8f5e8;
    border-color: #2e7d32;
    color: #2e7d32;
    transform: translateY(-2px);
}

.category-filter.active {
    background: #2e7d32;
    color: white;
    border-color: #2e7d32;
}

/* Search and Sort */
.search-sort-section {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    align-items: end;
}

.search-group {
    flex: 1;
    min-width: 300px;
}

.search-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

.search-input {
    position: relative;
}

.search-input input {
    width: 100%;
    padding: 12px 45px 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 25px;
    font-size: 1rem;
}

.search-input button {
    position: absolute;
    right: 5px;
    top: 50%;
    transform: translateY(-50%);
    background: #2e7d32;
    color: white;
    border: none;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

.sort-group {
    min-width: 200px;
}

.sort-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

.sort-group select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    background: white;
}

/* Products Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.product-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.product-image {
    height: 200px;
    overflow: hidden;
    position: relative;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.product-category-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    color: white;
}

.category-seeds {
    background: rgba(76, 175, 80, 0.9);
}

.category-fertilizers {
    background: rgba(255, 152, 0, 0.9);
}

.category-pesticides {
    background: rgba(244, 67, 54, 0.9);
}

.category-tools {
    background: rgba(33, 150, 243, 0.9);
}

.product-details {
    padding: 20px;
}

.product-details h3 {
    margin: 0 0 10px 0;
    color: #333;
    font-size: 1.2rem;
    line-height: 1.4;
}

.product-description {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 15px;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-price {
    font-size: 1.5rem;
    font-weight: bold;
    color: #2e7d32;
    margin-bottom: 10px;
}

.product-stock {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 15px;
    font-size: 0.9rem;
}

.stock-high {
    color: #4caf50;
}

.stock-medium {
    color: #ff9800;
}

.stock-low {
    color: #f44336;
}

.stock-out {
    color: #9e9e9e;
}

.quantity-selector {
    margin-bottom: 15px;
}

.quantity-selector label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
    font-size: 0.9rem;
}

.quantity-selector input {
    width: 100%;
    padding: 10px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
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

.btn-primary:disabled {
    background: #cccccc;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.btn-login {
    background: #757575;
    color: white;
}

.btn-login:hover {
    background: #616161;
    transform: translateY(-2px);
}

/* No Products */
.no-products {
    text-align: center;
    padding: 60px 20px;
    color: #666;
    grid-column: 1 / -1;
}

.no-products h3 {
    margin-bottom: 15px;
    color: #2e7d32;
}

/* Loading Animation */
.loading {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid #ffffff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 1s ease-in-out infinite;
    margin-right: 10px;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .stats-cards {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 15px;
    }
    
    .search-sort-section {
        flex-direction: column;
    }
    
    .search-group {
        min-width: 100%;
    }
}

@media (max-width: 480px) {
    .market-section h1 {
        font-size: 2rem;
    }
    
    .stats-cards {
        grid-template-columns: 1fr;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .category-filters {
        flex-direction: column;
        align-items: center;
    }
    
    .category-filter {
        width: 200px;
        justify-content: center;
    }
}

/* Quick Actions */
.quick-actions {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.quick-action {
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

.quick-action:hover {
    background: #e9ecef;
    border-color: #2e7d32;
    color: #2e7d32;
}

/* Rupee price styling */
.rupee-price {
    font-family: Arial, sans-serif;
}
</style>

<div class="container">
    <section class="market-section">
        <h1>🌱 AGRISTOP MARKETPLACE</h1>







        
        <!-- Statistics Cards -->
        <div class="stats-cards">
            <div class="stat-card total" onclick="window.location.href='market.php'">
                <h3>Total Products</h3>
                <p><?php echo $total_products; ?></p>
            </div>
            <div class="stat-card seeds" onclick="window.location.href='market.php?category=seeds'">
                <h3>Seeds</h3>
                <p><?php echo $category_counts['seeds']; ?></p>
            </div>
            <div class="stat-card fertilizers" onclick="window.location.href='market.php?category=fertilizers'">
                <h3>Fertilizers</h3>
                <p><?php echo $category_counts['fertilizers']; ?></p>
            </div>
            <div class="stat-card pesticides" onclick="window.location.href='market.php?category=pesticides'">
                <h3>Pesticides</h3>
                <p><?php echo $category_counts['pesticides']; ?></p>
            </div>
            <div class="stat-card tools" onclick="window.location.href='market.php?category=tools'">
                <h3>Tools</h3>
                <p><?php echo $category_counts['tools']; ?></p>
            </div>
        </div>

        <!-- Category Filters -->
        <div class="category-filters">
            <a href="market.php" class="category-filter <?php echo !$category ? 'active' : ''; ?>">
                📦 All Products (<?php echo $total_products; ?>)
            </a>
            <a href="market.php?category=seeds" class="category-filter <?php echo $category == 'seeds' ? 'active' : ''; ?>">
                🌱 Seeds (<?php echo $category_counts['seeds']; ?>)
            </a>
            <a href="market.php?category=fertilizers" class="category-filter <?php echo $category == 'fertilizers' ? 'active' : ''; ?>">
                💧 Fertilizers (<?php echo $category_counts['fertilizers']; ?>)
            </a>
            <a href="market.php?category=pesticides" class="category-filter <?php echo $category == 'pesticides' ? 'active' : ''; ?>">
                🐛 Pesticides (<?php echo $category_counts['pesticides']; ?>)
            </a>
            <a href="market.php?category=tools" class="category-filter <?php echo $category == 'tools' ? 'active' : ''; ?>">
                🔧 Tools (<?php echo $category_counts['tools']; ?>)
            </a>
        </div>

        <!-- Search and Sort Section -->
        <div class="search-sort-section">
            <div class="search-group">
                <label for="search">Search Products</label>
                <div class="search-input">
                    <form method="GET" action="market.php" id="searchForm">
                        <?php if ($category): ?>
                            <input type="hidden" name="category" value="<?php echo $category; ?>">
                        <?php endif; ?>
                        <input type="text" id="search" name="search" placeholder="Search by product name..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit">🔍</button>
                    </form>
                </div>
            </div>
            
            <div class="sort-group">
                <label for="sort">Sort By</label>
                <select id="sort" name="sort" onchange="updateSort(this.value)">
                    <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                    <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    <option value="name" <?php echo $sort == 'name' ? 'selected' : ''; ?>>Name: A to Z</option>
                    <option value="stock" <?php echo $sort == 'stock' ? 'selected' : ''; ?>>Stock: High to Low</option>
                </select>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="products-grid">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): 
                    // Determine stock status
                    $stockClass = '';
                    if ($product['stock'] == 0) {
                        $stockClass = 'stock-out';
                    } elseif ($product['stock'] <= 10) {
                        $stockClass = 'stock-low';
                    } elseif ($product['stock'] <= 30) {
                        $stockClass = 'stock-medium';
                    } else {
                        $stockClass = 'stock-high';
                    }
                ?>
                    <div class="product-card">
                        <div class="product-image">
                            <?php if ($product['image']): ?>
                                <img src="../assets/uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                            <?php else: ?>
                                <img src="../assets/images/placeholder-product.jpg" alt="No Image">
                            <?php endif; ?>
                            <span class="product-category-badge category-<?php echo $product['category']; ?>">
                                <?php echo ucfirst($product['category']); ?>
                            </span>
                        </div>
                        <div class="product-details">
                            <h3><?php echo $product['name']; ?></h3>
                            
                            <?php if ($product['description']): ?>
                                <p class="product-description"><?php echo substr($product['description'], 0, 100); ?><?php echo strlen($product['description']) > 100 ? '...' : ''; ?></p>
                            <?php endif; ?>
                            
                            <p class="product-price rupee-price"><?php echo formatPrice($product['price']); ?></p>
                            
                            <div class="product-stock <?php echo $stockClass; ?>">
                                <?php if ($product['stock'] == 0): ?>
                                    ❌ Out of Stock
                                <?php elseif ($product['stock'] <= 10): ?>
                                    ⚠️ Only <?php echo $product['stock']; ?> left
                                <?php else: ?>
                                    ✅ In Stock (<?php echo $product['stock']; ?> units)
                                <?php endif; ?>
                            </div>
                            
                            <?php if (isFarmerLoggedIn()): ?>
                                <form method="POST" action="../farmer/add_to_cart.php" class="add-to-cart-form">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    
                                    <div class="quantity-selector">
                                        <label for="quantity_<?php echo $product['id']; ?>">Quantity:</label>
                                        <input type="number" id="quantity_<?php echo $product['id']; ?>" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary" <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                                        <span class="btn-text">
                                            <?php echo $product['stock'] == 0 ? 'Out of Stock' : '🛒 Add to Cart'; ?>
                                        </span>
                                        <div class="loading" style="display: none;"></div>
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="../auth/farmer_login.php" class="btn btn-login">
                                    🔐 Login to Purchase
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-products">
                    <h3>No Products Found</h3>
                    <p>
                        <?php if ($category || $search): ?>
                            No products match your current filters. 
                            <a href="market.php" style="color: #2e7d32; text-decoration: underline;">Clear filters</a> to see all products.
                        <?php else: ?>
                            No products available in the marketplace at the moment.
                        <?php endif; ?>
                    </p>
                    <div style="margin-top: 20px; font-size: 4rem;">🛒</div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<script>
function updateSort(sortValue) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sortValue);
    window.location.href = url.toString();
}

document.addEventListener('DOMContentLoaded', function() {
    // Add to cart form submission
    const addToCartForms = document.querySelectorAll('.add-to-cart-form');
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const button = this.querySelector('button');
            const btnText = this.querySelector('.btn-text');
            const loading = this.querySelector('.loading');
            const quantityInput = this.querySelector('input[type="number"]');
            const productId = this.querySelector('input[name="product_id"]').value;
            const quantity = quantityInput.value;
            
            // Show loading state
            btnText.textContent = 'Adding...';
            loading.style.display = 'inline-block';
            button.disabled = true;
            
            // Simulate API call (replace with actual AJAX call)
            setTimeout(() => {
                // Submit the form normally
                this.submit();
            }, 1000);
        });
    });
    
    // Quantity input validation
    const quantityInputs = document.querySelectorAll('input[type="number"]');
    quantityInputs.forEach(input => {
        input.addEventListener('change', function() {
            const max = parseInt(this.getAttribute('max'));
            const min = parseInt(this.getAttribute('min'));
            let value = parseInt(this.value);
            
            if (value > max) {
                this.value = max;
            } else if (value < min) {
                this.value = min;
            }
        });
    });
    
    // Add smooth animations to product cards
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.style.opacity = '0';
        card.style.animation = `fadeInUp 0.6s ease-out ${index * 0.1}s forwards`;
    });
});

// Add CSS animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
</script>

<?php include '../includes/footer.php'; ?>