<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if farmer is logged in
farmerAuthCheck();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $crop_name = sanitizeInput($_POST['crop_name']);
    $quantity = sanitizeInput($_POST['quantity']);
    $price = sanitizeInput($_POST['price']);
    $description = sanitizeInput($_POST['description']);
    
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
        if (empty($crop_name) || empty($quantity)) {
            $error = 'Please fill in all required fields';
        } else {
            // Insert crop request
            $stmt = $pdo->prepare("INSERT INTO crop_requests (farmer_id, crop_name, quantity, price, image, description) VALUES (?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$_SESSION['farmer_id'], $crop_name, $quantity, $price, $image, $description])) {
                $success = 'Crop sell request submitted successfully. Admin will contact you soon.';
                
                // Clear form
                $_POST = [];
            } else {
                $error = 'Failed to submit request. Please try again.';
            }
        }
    }
}

// Get farmer's recent crop requests
$stmt = $pdo->prepare("SELECT * FROM crop_requests WHERE farmer_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$_SESSION['farmer_id']]);
$recent_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

body {
    background: 
        linear-gradient(135deg, rgba(76, 175, 80, 0.2) 0%, rgba(255, 152, 0, 0.15) 100%),
        url('../assets/sell-crops.jpg') no-repeat center center fixed;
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
}

.sell-crop-section {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow);
    margin-top: 20px;
}

.sell-crop-section h1 {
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

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

/* Form Layout */
.form-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-bottom: 50px;
}

@media (max-width: 768px) {
    .form-container {
        grid-template-columns: 1fr;
    }
}

/* Form Styles */
.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--text);
    font-size: 0.95rem;
}

.form-group label::after {
    content: ' *';
    color: #e74c3c;
    opacity: 0.8;
}

.form-group label.optional::after {
    content: '';
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    transition: var(--transition);
    background: var(--white);
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: var(--primary);
    outline: none;
    box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

/* File Upload */
.file-upload {
    position: relative;
    border: 2px dashed #e0e0e0;
    border-radius: 10px;
    padding: 30px;
    text-align: center;
    transition: var(--transition);
    background: var(--light);
    cursor: pointer;
}

.file-upload:hover {
    border-color: var(--primary);
    background: rgba(46, 139, 87, 0.05);
}

.file-upload.dragover {
    border-color: var(--primary);
    background: rgba(46, 139, 87, 0.1);
}

.file-upload input {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.file-upload-content {
    pointer-events: none;
}

.file-upload-icon {
    font-size: 3rem;
    color: var(--primary);
    margin-bottom: 15px;
}

.file-upload-text {
    color: #666;
    margin-bottom: 10px;
}

.file-upload-hint {
    font-size: 0.8rem;
    color: #999;
}

/* Image Preview */
.image-preview {
    margin-top: 15px;
    text-align: center;
}

.image-preview img {
    max-width: 200px;
    max-height: 200px;
    border-radius: 10px;
    border: 2px solid var(--primary);
    box-shadow: var(--shadow);
}

/* Price Calculator */
.price-calculator {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 25px;
    border-left: 4px solid var(--secondary);
}

.price-calculator h4 {
    color: var(--primary);
    margin-bottom: 15px;
    font-size: 1.1rem;
}

.calculation-result {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    background: var(--white);
    border-radius: 8px;
    margin-top: 10px;
    border: 2px solid var(--secondary);
}

.calculation-label {
    font-weight: 600;
    color: var(--text);
}

.calculation-value {
    font-size: 1.2rem;
    font-weight: bold;
    color: var(--primary);
}

.rupee-price {
    font-family: Arial, sans-serif;
}

/* Submit Button */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 18px 35px;
    border: none;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: var(--white);
    box-shadow: 0 5px 15px rgba(46, 139, 87, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, var(--primary-dark), var(--primary));
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(46, 139, 87, 0.4);
}

.btn-primary:active {
    transform: translateY(-1px);
}

/* Recent Requests */
.recent-requests {
    background: var(--white);
    padding: 30px;
    border-radius: 15px;
    box-shadow: var(--shadow);
    margin-top: 40px;
}

.recent-requests h2 {
    color: var(--primary);
    margin-bottom: 25px;
    font-size: 1.8rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.view-all-btn {
    background: var(--primary);
    color: var(--white);
    padding: 8px 16px;
    border-radius: 20px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: var(--transition);
}

.view-all-btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

/* Requests Table */
.requests-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.requests-table th {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: var(--white);
    padding: 15px;
    text-align: left;
    font-weight: 600;
    font-size: 0.9rem;
}

.requests-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #f0f0f0;
    transition: var(--transition);
}

.requests-table tbody tr {
    cursor: pointer;
    transition: var(--transition);
}

.requests-table tbody tr:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
}

.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: capitalize;
}

.status-pending { background: #fff3cd; color: #856404; }
.status-approved { background: #d1ecf1; color: #0c5460; }
.status-rejected { background: #f8d7da; color: #721c24; }
.status-sold { background: #d4edda; color: #155724; }

/* Empty State */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #666;
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 20px;
    opacity: 0.5;
    color: var(--primary);
}

.empty-state h3 {
    color: var(--primary);
    margin-bottom: 10px;
}

/* Form Sidebar */
.form-sidebar {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 30px;
    border-radius: 15px;
    height: fit-content;
    position: sticky;
    top: 20px;
}

.form-sidebar h3 {
    color: var(--primary);
    margin-bottom: 20px;
    font-size: 1.3rem;
}

.tips-list {
    list-style: none;
    padding: 0;
}

.tips-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 15px;
    padding: 15px;
    background: var(--white);
    border-radius: 8px;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.tips-list li:hover {
    transform: translateX(5px);
}

.tip-icon {
    color: var(--secondary);
    font-size: 1.2rem;
    margin-top: 2px;
}

.tip-content h4 {
    margin: 0 0 5px 0;
    color: var(--text);
    font-size: 0.95rem;
}

.tip-content p {
    margin: 0;
    color: #666;
    font-size: 0.85rem;
    line-height: 1.4;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .sell-crop-section h1 {
        font-size: 2rem;
    }
    
    .form-container {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .form-sidebar {
        position: static;
    }
    
    .requests-table {
        font-size: 0.8rem;
    }
    
    .requests-table th,
    .requests-table td {
        padding: 8px 10px;
    }
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease;
}

.animate-on-scroll.animated {
    opacity: 1;
    transform: translateY(0);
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
</style>

<div class="container">
    <section class="sell-crop-section">
        <h1>Sell Your Crops 🌾</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <div class="form-container">
            <!-- Main Form -->
            <div class="form-main">
                <form method="POST" action="" enctype="multipart/form-data" id="cropForm">
                    <div class="form-group">
                        <label for="crop_name">Crop Name</label>
                        <input type="text" id="crop_name" name="crop_name" value="<?php echo isset($_POST['crop_name']) ? htmlspecialchars($_POST['crop_name']) : ''; ?>" required placeholder="e.g., Wheat, Rice, Corn...">
                    </div>
                    
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" id="quantity" name="quantity" step="0.01" min="0" value="<?php echo isset($_POST['quantity']) ? $_POST['quantity'] : ''; ?>" required placeholder="Enter quantity in kilograms">
                    </div>
                    
                    <div class="form-group">
                        <label for="price" class="optional">Expected Price per kg</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo isset($_POST['price']) ? $_POST['price'] : ''; ?>" placeholder="Your expected price per kg">
                    </div>

                    <!-- Price Calculator -->
                    <div class="price-calculator" id="priceCalculator" style="display: none;">
                        <h4>💰 Estimated Total Value</h4>
                        <div class="calculation-result">
                            <span class="calculation-label">Total Estimated Value:</span>
                            <span class="calculation-value rupee-price" id="totalValue">₹0.00</span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description" class="optional">Crop Description</label>
                        <textarea id="description" name="description" rows="4" placeholder="Describe your crop quality, harvest date, storage conditions, etc."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="optional">Crop Image</label>
                        <div class="file-upload" id="fileUpload">
                            <input type="file" id="image" name="image" accept="image/*">
                            <div class="file-upload-content">
                                <div class="file-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="file-upload-text">Click to upload crop image</div>
                                <div class="file-upload-hint">Supports: JPG, JPEG, PNG, GIF (Max: 5MB)</div>
                            </div>
                        </div>
                        <div class="image-preview" id="imagePreview"></div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-paper-plane"></i>
                        Submit Sell Request
                    </button>
                </form>
            </div>

            <!-- Sidebar with Tips -->
            <div class="form-sidebar animate-on-scroll">
                <h3>📝 Selling Tips</h3>
                <ul class="tips-list">
                    <li>
                        <div class="tip-icon">💡</div>
                        <div class="tip-content">
                            <h4>Accurate Quantity</h4>
                            <p>Provide exact weight in kilograms for better pricing</p>
                        </div>
                    </li>
                    <li>
                        <div class="tip-icon">💰</div>
                        <div class="tip-content">
                            <h4>Realistic Pricing</h4>
                            <p>Research current market rates before setting your price</p>
                        </div>
                    </li>
                    <li>
                        <div class="tip-icon">🖼️</div>
                        <div class="tip-content">
                            <h4>Quality Images</h4>
                            <p>Clear photos help buyers assess crop quality</p>
                        </div>
                    </li>
                    <li>
                        <div class="tip-icon">📋</div>
                        <div class="tip-content">
                            <h4>Detailed Description</h4>
                            <p>Include harvest date, storage, and quality details</p>
                        </div>
                    </li>
                </ul>

                <div style="margin-top: 30px; padding: 20px; background: var(--white); border-radius: 10px; border-left: 4px solid var(--accent);">
                    <h4 style="color: var(--primary); margin-bottom: 10px;">🚜 Quick Process</h4>
                    <p style="color: #666; font-size: 0.9rem; margin: 0; line-height: 1.5;">
                        1. Submit your request<br>
                        2. Admin reviews details<br>
                        3. Get buyer connections<br>
                        4. Complete the sale
                    </p>
                </div>
            </div>
        </div>

        <!-- Recent Requests Section -->
        <div class="recent-requests animate-on-scroll">
            <h2>
                Recent Sell Requests
                <a href="sell_requests.php" class="view-all-btn">View All →</a>
            </h2>
            
            <?php if (count($recent_requests) > 0): ?>
                <table class="requests-table">
                    <thead>
                        <tr>
                            <th>Crop Name</th>
                            <th>Quantity</th>
                            <th>Price/kg</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_requests as $request): ?>
                            <tr onclick="window.location.href='sell_request_details.php?id=<?php echo $request['id']; ?>'">
                                <td><strong><?php echo htmlspecialchars($request['crop_name']); ?></strong></td>
                                <td><?php echo $request['quantity']; ?> kg</td>
                                <td class="rupee-price"><?php echo $request['price'] ? formatPrice($request['price']) : 'Not set'; ?></td>
                                <td><?php echo date('M j, Y', strtotime($request['created_at'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $request['status']; ?>">
                                        <?php echo ucfirst($request['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-seedling"></i>
                    <h3>No Sell Requests Yet</h3>
                    <p>Submit your first crop sell request above!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<script>
// Scroll Animations
function animateOnScroll() {
    const elements = document.querySelectorAll('.animate-on-scroll');
    elements.forEach(element => {
        const elementTop = element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        if (elementTop < windowHeight - 100) {
            element.classList.add('animated');
        }
    });
}

// Initialize animations
window.addEventListener('scroll', animateOnScroll);
window.addEventListener('load', animateOnScroll);

// File Upload with Drag & Drop
const fileUpload = document.getElementById('fileUpload');
const fileInput = document.getElementById('image');
const imagePreview = document.getElementById('imagePreview');

fileUpload.addEventListener('dragover', (e) => {
    e.preventDefault();
    fileUpload.classList.add('dragover');
});

fileUpload.addEventListener('dragleave', () => {
    fileUpload.classList.remove('dragover');
});

fileUpload.addEventListener('drop', (e) => {
    e.preventDefault();
    fileUpload.classList.remove('dragover');
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        fileInput.files = files;
        previewImage(files[0]);
    }
});

fileInput.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
        previewImage(e.target.files[0]);
    }
});

function previewImage(file) {
    const reader = new FileReader();
    reader.onload = (e) => {
        imagePreview.innerHTML = `
            <img src="${e.target.result}" alt="Crop preview">
            <div style="margin-top: 10px; color: #4caf50; font-weight: 600;">
                <i class="fas fa-check"></i> Image selected
            </div>
        `;
    };
    reader.readAsDataURL(file);
}

// Price Calculator
const quantityInput = document.getElementById('quantity');
const priceInput = document.getElementById('price');
const priceCalculator = document.getElementById('priceCalculator');
const totalValue = document.getElementById('totalValue');

function calculateTotal() {
    const quantity = parseFloat(quantityInput.value) || 0;
    const price = parseFloat(priceInput.value) || 0;
    
    if (quantity > 0 && price > 0) {
        const total = quantity * price;
        totalValue.textContent = '₹' + total.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        priceCalculator.style.display = 'block';
    } else {
        priceCalculator.style.display = 'none';
    }
}

quantityInput.addEventListener('input', calculateTotal);
priceInput.addEventListener('input', calculateTotal);

// Form Submission with Loading
const cropForm = document.getElementById('cropForm');
const submitBtn = document.getElementById('submitBtn');

cropForm.addEventListener('submit', function(e) {
    const quantity = parseFloat(quantityInput.value);
    const price = parseFloat(priceInput.value);
    
    // Basic validation
    if (quantity <= 0) {
        e.preventDefault();
        alert('Please enter a valid quantity greater than 0');
        quantityInput.focus();
        return;
    }
    
    if (price < 0) {
        e.preventDefault();
        alert('Price cannot be negative');
        priceInput.focus();
        return;
    }
    
    // Show loading state
    submitBtn.classList.add('btn-loading');
    submitBtn.disabled = true;
});

// Auto-suggest crop names
const cropNameInput = document.getElementById('crop_name');
const popularCrops = ['Wheat', 'Rice', 'Corn', 'Soybean', 'Cotton', 'Sugarcane', 'Potato', 'Tomato', 'Onion', 'Chilli'];

cropNameInput.addEventListener('input', function() {
    const value = this.value.toLowerCase();
    if (value.length > 1) {
        // You can implement a dropdown with suggestions here
        console.log('Searching for:', value);
    }
});

// Character counter for description
const descriptionInput = document.getElementById('description');
const charCount = document.createElement('div');
charCount.style.cssText = 'text-align: right; font-size: 0.8rem; color: #666; margin-top: 5px;';
descriptionInput.parentNode.appendChild(charCount);

descriptionInput.addEventListener('input', function() {
    const length = this.value.length;
    charCount.textContent = `${length}/500 characters`;
    
    if (length > 500) {
        charCount.style.color = '#e74c3c';
    } else if (length > 400) {
        charCount.style.color = '#f39c12';
    } else {
        charCount.style.color = '#666';
    }
});

// Initialize character count
descriptionInput.dispatchEvent(new Event('input'));

// Add some interactive hints
document.querySelectorAll('.form-group input, .form-group textarea').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'translateX(5px)';
    });
    
    input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'translateX(0)';
    });
});
</script>

<?php include '../includes/footer.php'; ?>