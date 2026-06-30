<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if admin is logged in
adminAuthCheck();

$error = '';
$success = '';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: products.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $category = sanitizeInput($_POST['category']);
    $description = sanitizeInput($_POST['description']);
    $price = sanitizeInput($_POST['price']);
    $stock = sanitizeInput($_POST['stock']);
    
    // Handle file upload
    $image = $product['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = '../assets/uploads/';
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $file_path = $upload_dir . $file_name;
        
        // Check if file is an image
        $image_file_type = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($image_file_type, $allowed_types)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                // Delete old image if exists
                if ($image && file_exists("../assets/uploads/" . $image)) {
                    unlink("../assets/uploads/" . $image);
                }
                $image = $file_name;
            } else {
                $error = 'Failed to upload image';
            }
        } else {
            $error = 'Only JPG, JPEG, PNG & GIF files are allowed';
        }
    }
    
    // Handle image removal
    if (isset($_POST['remove_image']) && $_POST['remove_image'] == '1') {
        if ($image && file_exists("../assets/uploads/" . $image)) {
            unlink("../assets/uploads/" . $image);
        }
        $image = '';
    }
    
    if (empty($error)) {
        if (empty($name) || empty($category) || empty($price) || empty($stock)) {
            $error = 'Please fill in all required fields';
        } else {
            // Update product
            $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, description = ?, price = ?, stock = ?, image = ? WHERE id = ?");
            
            if ($stmt->execute([$name, $category, $description, $price, $stock, $image, $product_id])) {
                $success = 'Product updated successfully';
                
                // Refresh product data
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$product_id]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $error = 'Failed to update product. Please try again.';
            }
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <section class="admin-edit-product-section">
        <h1>Edit Product</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" id="name" name="name" value="<?php echo $product['name']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="category">Category *</label>
                <select id="category" name="category" required>
                    <option value="seeds" <?php echo $product['category'] == 'seeds' ? 'selected' : ''; ?>>Seeds</option>
                    <option value="fertilizers" <?php echo $product['category'] == 'fertilizers' ? 'selected' : ''; ?>>Fertilizers</option>
                    <option value="pesticides" <?php echo $product['category'] == 'pesticides' ? 'selected' : ''; ?>>Pesticides</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?php echo $product['description']; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="price">Price ($) *</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo $product['price']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="stock">Stock Quantity *</label>
                <input type="number" id="stock" name="stock" min="0" value="<?php echo $product['stock']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Current Image</label>
                <?php if ($product['image']): ?>
                    <div class="current-image">
                        <img src="../assets/uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remove_image" value="1"> Remove image
                        </label>
                    </div>
                <?php else: ?>
                    <p>No image uploaded</p>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="image">New Product Image</label>
                <input type="file" id="image" name="image" accept="image/*">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Product</button>
                <a href="products.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </section>
</div>

<?php include '../includes/footer.php'; ?>