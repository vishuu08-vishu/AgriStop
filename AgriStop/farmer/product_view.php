<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if farmer is logged in
farmerAuthCheck();

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = getProductById($pdo, $product_id);

if (!$product) {
    header("Location: buy.php");
    exit();
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <section class="product-view-section">
        <div class="product-detail-card">
            <div class="product-image-large">
                <img src="../assets/uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
            </div>
            <div class="product-info">
                <h1><?php echo $product['name']; ?></h1>
                <p class="product-category">Category: <?php echo ucfirst($product['category']); ?></p>
                <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                <p class="product-stock">In stock: <?php echo $product['stock']; ?></p>
                <p class="product-description"><?php echo $product['description']; ?></p>
                
                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <div class="quantity-selector">
                        <label for="quantity">Quantity:</label>
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">Add to Cart</button>
                </form>
                
                <div class="product-actions">
                    <a href="buy.php" class="btn btn-secondary">Continue Shopping</a>
                    <a href="cart.php" class="btn btn-outline">View Cart</a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.product-detail-card {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.product-image-large img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 8px;
}

.product-info h1 {
    color: #2e7d32;
    margin-bottom: 1rem;
}

.product-category {
    color: #666;
    margin-bottom: 1rem;
}

.product-price {
    font-size: 1.5rem;
    font-weight: bold;
    color: #2e7d32;
    margin: 1rem 0;
}

.product-stock {
    color: #666;
    margin-bottom: 1rem;
}

.product-description {
    line-height: 1.6;
    margin-bottom: 2rem;
}

.product-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

@media (max-width: 768px) {
    .product-detail-card {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/footer.php'; ?>