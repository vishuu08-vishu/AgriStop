<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if admin is logged in
adminAuthCheck();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $category = sanitizeInput($_POST['category']);
    $description = sanitizeInput($_POST['description']);
    $price = sanitizeInput($_POST['price']);
    $stock = sanitizeInput($_POST['stock']);
    
    // Handle file upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = '../assets/uploads/';
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $file_path = $upload_dir . $file_name;
        
        // Check if file is an image
        $image_file_type = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($image_file_type, $allowed_types)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                $image = $file_name;
            } else {
                $error = 'Failed to upload image';
            }
        } else {
            $error = 'Only JPG, JPEG, PNG & GIF files are allowed';
        }
    }
    
    if (empty($error)) {
        if (empty($name) || empty($category) || empty($price) || empty($stock)) {
            $error = 'Please fill in all required fields';
        } else {
            // Insert product
            $stmt = $pdo->prepare("INSERT INTO products (name, category, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$name, $category, $description, $price, $stock, $image])) {
                $success = 'Product added successfully';
                
                // Clear form
                $_POST = [];
            } else {
                $error = 'Failed to add product. Please try again.';
            }
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<style>
/* Reset and base styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: 
        linear-gradient(135deg, rgba(76, 175, 80, 0.2) 0%, rgba(255, 152, 0, 0.15) 100%),
        url('../assets/add-product.jpg') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: relative;
}

/* Add overlay for better readability */
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    position: relative;
    z-index: 1;
}

.admin-add-product-section {
    background: rgba(172, 164, 164, 0.95);
    border-radius: 20px;
    padding: 30px;
    margin: 20px 0;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.admin-add-product-section h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 30px;
    font-size: 2.5rem;
    font-weight: 700;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    position: relative;
    padding-bottom: 15px;
}

.admin-add-product-section h1::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(to right, #2e7d32, #4caf50);
    border-radius: 2px;
}

.form-container {
    background: rgba(255, 255, 255, 0.8);
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    margin-bottom: 30px;
    border: 1px solid rgba(46, 125, 50, 0.1);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 25px;
    position: relative;
}

.form-group label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: #2d3748;
    font-size: 1rem;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-sizing: border-box;
    background: rgba(255, 255, 255, 0.9);
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #2e7d32;
    outline: none;
    box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.15);
    background: white;
    transform: translateY(-2px);
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
    line-height: 1.5;
}

.file-upload-container {
    border: 2px dashed #cbd5e0;
    border-radius: 12px;
    padding: 30px;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
    background: rgba(248, 250, 252, 0.8);
}

.file-upload-container:hover {
    border-color: #2e7d32;
    background-color: rgba(46, 125, 50, 0.05);
    transform: translateY(-2px);
}

.file-upload-container.dragover {
    border-color: #2e7d32;
    background-color: rgba(46, 125, 50, 0.1);
}

.file-input {
    display: none;
}

.file-upload-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    cursor: pointer;
    color: #4a5568;
    transition: all 0.3s ease;
}

.file-upload-label i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: #2e7d32;
}

.file-upload-label span {
    font-size: 1.1rem;
    margin-bottom: 8px;
    font-weight: 600;
}

.file-upload-label small {
    color: #718096;
    font-size: 0.9rem;
}

.image-preview {
    margin-top: 20px;
    display: none;
    text-align: center;
}

.image-preview img {
    max-width: 250px;
    max-height: 250px;
    border-radius: 12px;
    border: 3px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.required-field::after {
    content: " *";
    color: #e53e3e;
}

.form-actions {
    display: flex;
    gap: 20px;
    justify-content: flex-end;
    margin-top: 40px;
    padding-top: 25px;
    border-top: 2px solid rgba(226, 232, 240, 0.8);
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 14px 28px;
    border: none;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    font-size: 1rem;
    gap: 8px;
    min-width: 140px;
}

.btn-primary {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #1b5e20, #2e7d32);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(46, 125, 50, 0.4);
}

.btn-secondary {
    background: linear-gradient(135deg, #718096, #a0aec0);
    color: white;
    box-shadow: 0 4px 12px rgba(113, 128, 150, 0.3);
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #4a5568, #718096);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(113, 128, 150, 0.4);
}

.alert {
    padding: 18px 22px;
    border-radius: 12px;
    margin-bottom: 25px;
    border: 2px solid transparent;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.alert-success {
    background: linear-gradient(135deg, #c6f6d5, #9ae6b4);
    color: #22543d;
    border-color: #48bb78;
}

.alert-error {
    background: linear-gradient(135deg, #fed7d7, #feb2b2);
    color: #742a2a;
    border-color: #f56565;
}

.form-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: linear-gradient(135deg, #ffffff, #f7fafc);
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    border-left: 5px solid #2e7d32;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(46, 125, 50, 0.05) 0%, transparent 100%);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
}

.stat-card h3 {
    color: #4a5568;
    margin-bottom: 12px;
    font-size: 1rem;
    font-weight: 600;
    position: relative;
    z-index: 1;
}

.stat-card p {
    font-size: 1.8rem;
    font-weight: bold;
    color: #2e7d32;
    margin: 0;
    position: relative;
    z-index: 1;
}

.character-count {
    text-align: right;
    font-size: 0.85rem;
    color: #718096;
    margin-top: 8px;
    font-weight: 500;
}

.price-input-container,
.stock-input-container {
    position: relative;
}

.price-input-container::before,
.stock-input-container::before {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #4a5568;
    font-weight: 700;
    z-index: 2;
    font-size: 1rem;
}

.price-input-container::before {
    content: "₹";
}

.stock-input-container::before {
    content: "Qty:";
}

.price-input-container input,
.stock-input-container input {
    padding-left: 50px;
}

/* Stock status indicator */
.stock-status {
    margin-top: 8px;
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    text-align: center;
    transition: all 0.3s ease;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .admin-add-product-section {
        padding: 20px;
        margin: 10px 0;
    }
    
    .form-container {
        padding: 25px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 15px;
    }
    
    .btn {
        width: 100%;
    }
    
    .form-stats {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
}

@media (max-width: 480px) {
    .admin-add-product-section h1 {
        font-size: 2rem;
    }
    
    .form-container {
        padding: 20px;
    }
    
    .form-stats {
        grid-template-columns: 1fr;
    }
    
    .file-upload-container {
        padding: 20px;
    }
    
    .file-upload-label i {
        font-size: 2.5rem;
    }
}

/* Animation for form elements */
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

.form-group {
    animation: fadeInUp 0.5s ease-out;
}

.form-group:nth-child(1) { animation-delay: 0.1s; }
.form-group:nth-child(2) { animation-delay: 0.2s; }
.form-group:nth-child(3) { animation-delay: 0.3s; }
.form-group:nth-child(4) { animation-delay: 0.4s; }
</style>

<div class="container">
    <section class="admin-add-product-section">
        <h1>Add New Product</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <!-- Quick Stats -->
        <div class="form-stats">
            <div class="stat-card">
                <h3>Total Products</h3>
                <p>
                    <?php 
                    $totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
                    echo $totalProducts;
                    ?>
                </p>
            </div>
            <div class="stat-card">
                <h3>Categories</h3>
                <p>4</p>
            </div>
            <div class="stat-card">
                <h3>Average Price</h3>
                <p>
                    <?php
                    $avgPrice = $pdo->query("SELECT AVG(price) FROM products")->fetchColumn();
                    echo formatPrice($avgPrice ?: 0);
                    ?>
                </p>
            </div>
            <div class="stat-card">
                <h3>Low Stock Items</h3>
                <p>
                    <?php
                    $lowStock = $pdo->query("SELECT COUNT(*) FROM products WHERE stock <= 10")->fetchColumn();
                    echo $lowStock;
                    ?>
                </p>
            </div>
        </div>
        
        <div class="form-container">
            <form method="POST" action="" enctype="multipart/form-data" id="productForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name" class="required-field">Product Name</label>
                        <input type="text" id="name" name="name" value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>" required maxlength="100" placeholder="Enter product name">
                        <div class="character-count"><span id="nameCount">0</span>/100 characters</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="category" class="required-field">Category</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="seeds" <?php echo (isset($_POST['category']) && $_POST['category'] == 'seeds') ? 'selected' : ''; ?>>Seeds</option>
                            <option value="fertilizers" <?php echo (isset($_POST['category']) && $_POST['category'] == 'fertilizers') ? 'selected' : ''; ?>>Fertilizers</option>
                            <option value="pesticides" <?php echo (isset($_POST['category']) && $_POST['category'] == 'pesticides') ? 'selected' : ''; ?>>Pesticides</option>
                            <option value="tools" <?php echo (isset($_POST['category']) && $_POST['category'] == 'tools') ? 'selected' : ''; ?>>Tools</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Product Description</label>
                    <textarea id="description" name="description" rows="4" maxlength="500" placeholder="Describe the product features and benefits"><?php echo isset($_POST['description']) ? $_POST['description'] : ''; ?></textarea>
                    <div class="character-count"><span id="descriptionCount">0</span>/500 characters</div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="price" class="required-field">Price (₹)</label>
                        <div class="price-input-container">
                            <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo isset($_POST['price']) ? $_POST['price'] : ''; ?>" required placeholder="0.00">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="stock" class="required-field">Stock Quantity</label>
                        <div class="stock-input-container">
                            <input type="number" id="stock" name="stock" min="0" value="<?php echo isset($_POST['stock']) ? $_POST['stock'] : ''; ?>" required placeholder="0">
                        </div>
                        <div id="stockStatus" class="stock-status"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="image">Product Image</label>
                    <div class="file-upload-container" id="fileUploadContainer">
                        <input type="file" id="image" name="image" accept="image/*" class="file-input">
                        <label for="image" class="file-upload-label">
                            <i>📁</i>
                            <span>Click to upload or drag and drop</span>
                            <small>JPG, PNG, GIF files only (Max 5MB)</small>
                        </label>
                        <div class="image-preview" id="imagePreview">
                            <img id="previewImage" src="#" alt="Preview">
                            <button type="button" id="removeImage" class="btn btn-secondary" style="margin-top: 10px; padding: 8px 16px; display: none;">
                                Remove Image
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <span>➕</span>
                        Add Product
                    </button>
                    <a href="products.php" class="btn btn-secondary">
                        <span>←</span>
                        Back to Products
                    </a>
                </div>
            </form>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counters
    const nameInput = document.getElementById('name');
    const nameCount = document.getElementById('nameCount');
    const descriptionInput = document.getElementById('description');
    const descriptionCount = document.getElementById('descriptionCount');
    
    nameInput.addEventListener('input', function() {
        nameCount.textContent = this.value.length;
    });
    
    descriptionInput.addEventListener('input', function() {
        descriptionCount.textContent = this.value.length;
    });
    
    // Initialize counts
    nameCount.textContent = nameInput.value.length;
    descriptionCount.textContent = descriptionInput.value.length;
    
    // Image preview
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const fileUploadContainer = document.getElementById('fileUploadContainer');
    const removeImageBtn = document.getElementById('removeImage');
    
    imageInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                imagePreview.style.display = 'block';
                removeImageBtn.style.display = 'inline-block';
            }
            
            reader.readAsDataURL(this.files[0]);
        }
    });
    
    // Remove image functionality
    removeImageBtn.addEventListener('click', function() {
        imageInput.value = '';
        imagePreview.style.display = 'none';
        removeImageBtn.style.display = 'none';
    });
    
    // Drag and drop functionality
    fileUploadContainer.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('dragover');
    });
    
    fileUploadContainer.addEventListener('dragleave', function() {
        this.classList.remove('dragover');
    });
    
    fileUploadContainer.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
        
        if (e.dataTransfer.files.length) {
            imageInput.files = e.dataTransfer.files;
            
            // Trigger change event
            const event = new Event('change');
            imageInput.dispatchEvent(event);
        }
    });
    
    // Form validation
    const form = document.getElementById('productForm');
    form.addEventListener('submit', function(e) {
        let valid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                valid = false;
                field.style.borderColor = '#e53e3e';
                field.style.backgroundColor = '#fed7d7';
            } else {
                field.style.borderColor = '#e2e8f0';
                field.style.backgroundColor = '';
            }
        });
        
        if (!valid) {
            e.preventDefault();
            alert('Please fill in all required fields marked with *');
        }
    });
    
    // Real-time stock status indicator
    const stockInput = document.getElementById('stock');
    const stockStatus = document.getElementById('stockStatus');
    
    function updateStockStatus() {
        const stockValue = parseInt(stockInput.value) || 0;
        
        if (stockValue === 0) {
            stockStatus.textContent = '❌ Out of Stock';
            stockStatus.style.background = '#fed7d7';
            stockStatus.style.color = '#742a2a';
        } else if (stockValue <= 10) {
            stockStatus.textContent = '⚠️ Low Stock - Order Soon';
            stockStatus.style.background = '#feebc8';
            stockStatus.style.color = '#744210';
        } else if (stockValue <= 30) {
            stockStatus.textContent = '✅ Medium Stock';
            stockStatus.style.background = '#c6f6d5';
            stockStatus.style.color = '#22543d';
        } else {
            stockStatus.textContent = '✅ Good Stock Level';
            stockStatus.style.background = '#c6f6d5';
            stockStatus.style.color = '#22543d';
        }
    }
    
    stockInput.addEventListener('input', updateStockStatus);
    updateStockStatus(); // Initialize on page load
    
    // Add input validation for price
    const priceInput = document.getElementById('price');
    priceInput.addEventListener('blur', function() {
        if (this.value && parseFloat(this.value) < 0) {
            this.value = 0;
        }
    });
    
    // Add input validation for stock
    stockInput.addEventListener('blur', function() {
        if (this.value && parseInt(this.value) < 0) {
            this.value = 0;
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>