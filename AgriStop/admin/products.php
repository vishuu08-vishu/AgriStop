<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if admin is logged in
adminAuthCheck();

// Get all products
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Handle product deletion
if (isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);
    
    // Get product image to delete it from server
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Delete product
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    
    if ($stmt->execute([$product_id])) {
        // Delete product image if exists
        if ($product['image'] && file_exists("../assets/uploads/" . $product['image'])) {
            unlink("../assets/uploads/" . $product['image']);
        }
        
        $_SESSION['success'] = 'Product deleted successfully';
        header("Location: products.php");
        exit();
    } else {
        $_SESSION['error'] = 'Failed to delete product';
    }
}
?>

<?php include '../includes/header.php'; ?>

<style>
.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.admin-products-section h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 30px;
    font-size: 2.5rem;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
    background: #2196f3;
    color: white;
}

.btn-secondary:hover {
    background: #1976d2;
    transform: translateY(-2px);
}

.btn-danger {
    background: #f44336;
    color: white;
}

.btn-danger:hover {
    background: #d32f2f;
    transform: translateY(-2px);
}

.products-table-container {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.products-table {
    width: 100%;
    border-collapse: collapse;
}

.products-table th {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
    font-size: 1rem;
}

.products-table td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: middle;
}

.products-table tr:hover {
    background-color: #f8f9fa;
}

.products-table tr:last-child td {
    border-bottom: none;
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
    text-align: center;
}

.product-category {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: capitalize;
}

.category-seeds {
    background: #e8f5e8;
    color: #2e7d32;
    border: 1px solid #4caf50;
}

.category-fertilizers {
    background: #fff3e0;
    color: #ef6c00;
    border: 1px solid #ff9800;
}

.category-pesticides {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #f44336;
}

.category-tools {
    background: #e3f2fd;
    color: #1565c0;
    border: 1px solid #2196f3;
}

.product-price {
    font-weight: bold;
    color: #2e7d32;
    font-size: 1.1rem;
}

.product-stock {
    font-weight: 600;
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
    font-style: italic;
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.action-btn {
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

.no-products {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.no-products h3 {
    margin-bottom: 15px;
    color: #2e7d32;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .section-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .products-table {
        font-size: 0.9rem;
    }
    
    .products-table th,
    .products-table td {
        padding: 10px 8px;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 5px;
    }
    
    .action-btn {
        padding: 6px 12px;
        font-size: 0.8rem;
    }
    
    .stats-cards {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .admin-products-section h1 {
        font-size: 2rem;
    }
    
    .products-table {
        font-size: 0.8rem;
    }
    
    .product-thumb {
        width: 40px;
        height: 40px;
    }
    
    .no-image {
        width: 40px;
        height: 40px;
        font-size: 0.7rem;
    }
}

/* Search and filter styles */
.search-filter {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.search-box {
    flex: 1;
    min-width: 250px;
}

.search-box input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
}

.category-filter {
    min-width: 150px;
}

.category-filter select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    background: white;
}

/* Price styling with rupee symbol */
.rupee-price {
    font-family: Arial, sans-serif;
}

/* Quick actions */
.quick-actions {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.quick-action-btn {
    padding: 10px 20px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    text-decoration: none;
    color: #495057;
    font-weight: 500;
    transition: all 0.3s ease;
}

.quick-action-btn:hover {
    background: #e9ecef;
    border-color: #2e7d32;
    color: #2e7d32;
}
</style>

<div class="container">
    <section class="admin-products-section">
        <h1>Manage Products</h1>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <!-- Statistics Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <h3>Total Products</h3>
                <p><?php echo count($products); ?></p>
            </div>
            <div class="stat-card">
                <h3>Categories</h3>
                <p>4</p>
            </div>
            <div class="stat-card">
                <h3>Low Stock</h3>
                <p>
                    <?php 
                    $lowStockCount = 0;
                    foreach ($products as $product) {
                        if ($product['stock'] <= 10 && $product['stock'] > 0) {
                            $lowStockCount++;
                        }
                    }
                    echo $lowStockCount;
                    ?>
                </p>
            </div>
            <div class="stat-card">
                <h3>Out of Stock</h3>
                <p>
                    <?php 
                    $outOfStockCount = 0;
                    foreach ($products as $product) {
                        if ($product['stock'] == 0) {
                            $outOfStockCount++;
                        }
                    }
                    echo $outOfStockCount;
                    ?>
                </p>
            </div>
        </div>
        
        <div class="section-header">
            <h2>All Products (<?php echo count($products); ?>)</h2>
            <a href="add_product.php" class="btn btn-primary">➕ Add New Product</a>
        </div>
        
        <?php if (count($products) > 0): ?>
            <div class="products-table-container">
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price (₹)</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): 
                            // Determine stock status class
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
                            <tr>
                                <td>
                                    <?php if ($product['image']): ?>
                                        <img src="../assets/uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-thumb">
                                    <?php else: ?>
                                        <div class="no-image">No Image</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo $product['name']; ?></strong>
                                    <?php if ($product['description']): ?>
                                        <br><small style="color: #666;"><?php echo substr($product['description'], 0, 50); ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="product-category category-<?php echo $product['category']; ?>">
                                        <?php echo ucfirst($product['category']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="product-price rupee-price"><?php echo formatPrice($product['price']); ?></span>
                                </td>
                                <td>
                                    <span class="product-stock <?php echo $stockClass; ?>">
                                        <?php echo $product['stock']; ?> units
                                    </span>
                                </td>
                                <td>
                                    <?php if ($product['stock'] == 0): ?>
                                        <span style="color: #f44336; font-weight: 600;">❌ Out of Stock</span>
                                    <?php elseif ($product['stock'] <= 10): ?>
                                        <span style="color: #ff9800; font-weight: 600;">⚠️ Low Stock</span>
                                    <?php else: ?>
                                        <span style="color: #4caf50; font-weight: 600;">✅ In Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="action-btn btn-secondary">✏️ Edit</a>
                                        <a href="products.php?delete=<?php echo $product['id']; ?>" class="action-btn btn-danger" onclick="return confirm('Are you sure you want to delete <?php echo addslashes($product['name']); ?>? This action cannot be undone.')">🗑️ Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Summary Section -->
            <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                <h3 style="color: #2e7d32; margin-bottom: 15px;">📊 Products Summary</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <div>
                        <strong>Total Products Value:</strong> 
                        <span class="rupee-price" style="color: #2e7d32; font-weight: bold;">
                            <?php
                            $totalValue = 0;
                            foreach ($products as $product) {
                                $totalValue += $product['price'] * $product['stock'];
                            }
                            echo formatPrice($totalValue);
                            ?>
                        </span>
                    </div>
                    <div>
                        <strong>Average Price:</strong> 
                        <span class="rupee-price" style="color: #2e7d32; font-weight: bold;">
                            <?php
                            $averagePrice = count($products) > 0 ? array_sum(array_column($products, 'price')) / count($products) : 0;
                            echo formatPrice($averagePrice);
                            ?>
                        </span>
                    </div>
                    <div>
                        <strong>Products Needing Restock:</strong> 
                        <span style="color: #f44336; font-weight: bold;">
                            <?php
                            $needRestock = 0;
                            foreach ($products as $product) {
                                if ($product['stock'] <= 10) {
                                    $needRestock++;
                                }
                            }
                            echo $needRestock;
                            ?>
                        </span>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <div class="no-products">
                <h3>No Products Found</h3>
                <p>You haven't added any products yet. Start by adding your first product!</p>
                <a href="add_product.php" class="btn btn-primary" style="margin-top: 15px;">Add Your First Product</a>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add confirmation for delete actions
    const deleteButtons = document.querySelectorAll('.btn-danger');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
    
    // Quick stock status update
    const stockCells = document.querySelectorAll('.product-stock');
    stockCells.forEach(cell => {
        const stock = parseInt(cell.textContent);
        if (stock === 0) {
            cell.innerHTML = '<span style="color: #f44336;">❌ Out of Stock</span>';
        } else if (stock <= 10) {
            cell.innerHTML = '<span style="color: #ff9800;">⚠️ ' + stock + ' units</span>';
        } else if (stock <= 30) {
            cell.innerHTML = '<span style="color: #4caf50;">✅ ' + stock + ' units</span>';
        } else {
            cell.innerHTML = '<span style="color: #4caf50;">✅ ' + stock + ' units</span>';
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>