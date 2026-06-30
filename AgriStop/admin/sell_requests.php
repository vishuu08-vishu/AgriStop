<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if admin is logged in
adminAuthCheck();

// Get all crop requests with farmer details
$crop_requests = $pdo->query("
    SELECT cr.*, f.name as farmer_name, f.email as farmer_email, f.phone as farmer_phone 
    FROM crop_requests cr 
    JOIN farmers f ON cr.farmer_id = f.id 
    ORDER BY cr.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Calculate statistics
$total_requests = count($crop_requests);
$pending_requests = 0;
$contacted_requests = 0;
$completed_requests = 0;
$total_crop_value = 0;

foreach ($crop_requests as $request) {
    if ($request['price'] && $request['quantity']) {
        $total_crop_value += $request['price'] * $request['quantity'];
    }
    switch ($request['status']) {
        case 'pending': $pending_requests++; break;
        case 'contacted': $contacted_requests++; break;
        case 'completed': $completed_requests++; break;
    }
}

// Handle status update
if (isset($_GET['update_status'])) {
    $request_id = intval($_GET['id']);
    $status = sanitizeInput($_GET['update_status']);
    
    $stmt = $pdo->prepare("UPDATE crop_requests SET status = ? WHERE id = ?");
    
    if ($stmt->execute([$status, $request_id])) {
        $_SESSION['success'] = 'Request status updated successfully';
        header("Location: sell_requests.php");
        exit();
    } else {
        $_SESSION['error'] = 'Failed to update request status';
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

.admin-sell-requests-section h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 30px;
    font-size: 2.5rem;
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
    transition: transform 0.3s ease;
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

.stat-card.total-value {
    border-left-color: #4caf50;
    background: linear-gradient(135deg, #f8fff8, #e8f5e8);
}

.stat-card.pending {
    border-left-color: #ff9800;
    background: linear-gradient(135deg, #fff8f0, #fff3e0);
}

.stat-card.contacted {
    border-left-color: #2196f3;
    background: linear-gradient(135deg, #f0f8ff, #e3f2fd);
}

.stat-card.completed {
    border-left-color: #4caf50;
    background: linear-gradient(135deg, #f0fff0, #e8f5e8);
}

.requests-table-container {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.requests-table {
    width: 100%;
    border-collapse: collapse;
}

.requests-table th {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 600;
    font-size: 1rem;
}

.requests-table td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: top;
}

.requests-table tr:hover {
    background-color: #f8f9fa;
}

.requests-table tr:last-child td {
    border-bottom: none;
}

.farmer-info {
    line-height: 1.4;
}

.farmer-name {
    font-weight: 600;
    color: #333;
}

.farmer-contact {
    font-size: 0.9rem;
    color: #666;
}

.crop-info {
    line-height: 1.4;
}

.crop-name {
    font-weight: 600;
    color: #333;
    font-size: 1.1rem;
}

.crop-quantity {
    color: #666;
    font-size: 0.9rem;
}

.crop-price {
    font-weight: bold;
    color: #2e7d32;
    font-size: 1rem;
}

.crop-total {
    font-weight: bold;
    color: #2e7d32;
    font-size: 1.1rem;
}

.request-date {
    color: #666;
    font-size: 0.9rem;
}

.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: capitalize;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-contacted {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

.status-completed {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.action-buttons {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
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

.btn-outline {
    background: transparent;
    border: 2px solid #6c757d;
    color: #6c757d;
}

.btn-outline:hover {
    background: #6c757d;
    color: white;
    transform: translateY(-2px);
}

.status-actions {
    display: flex;
    flex-direction: column;
    gap: 5px;
    margin-top: 5px;
}

.status-btn {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
}

.status-btn.pending {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-btn.contacted {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

.status-btn.completed {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.crop-image {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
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

.no-requests {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.no-requests h3 {
    margin-bottom: 15px;
    color: #2e7d32;
}

/* Filter and Search */
.filter-section {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.filter-row {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    align-items: end;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.filter-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

.filter-group select,
.filter-group input {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    font-size: 0.9rem;
}

/* Quick Filters */
.quick-filters {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.quick-filter {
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

.quick-filter:hover,
.quick-filter.active {
    background: #e9ecef;
    border-color: #2e7d32;
    color: #2e7d32;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .stats-cards {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .requests-table {
        font-size: 0.9rem;
    }
    
    .requests-table th,
    .requests-table td {
        padding: 10px 8px;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 5px;
    }
    
    .btn {
        padding: 6px 12px;
        font-size: 0.8rem;
    }
    
    .filter-row {
        flex-direction: column;
    }
    
    .filter-group {
        min-width: 100%;
    }
    
    .quick-filters {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .admin-sell-requests-section h1 {
        font-size: 2rem;
    }
    
    .stats-cards {
        grid-template-columns: 1fr;
    }
    
    .requests-table {
        font-size: 0.8rem;
    }
}

/* Rupee price styling */
.rupee-price {
    font-family: Arial, sans-serif;
}

/* Modal styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: #fefefe;
    margin: 5% auto;
    padding: 0;
    border-radius: 15px;
    width: 90%;
    max-width: 600px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.modal-header {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    padding: 20px;
    border-radius: 15px 15px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h2 {
    margin: 0;
    font-size: 1.5rem;
}

.close {
    color: white;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.3s ease;
}

.close:hover {
    color: #ffd700;
}

.modal-body {
    padding: 25px;
    max-height: 70vh;
    overflow-y: auto;
}

.request-details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.detail-group {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
}

.detail-group h4 {
    margin: 0 0 10px 0;
    color: #2e7d32;
    font-size: 1rem;
}

.detail-group p {
    margin: 5px 0;
    line-height: 1.4;
}

.crop-image-large {
    width: 100%;
    max-height: 300px;
    object-fit: cover;
    border-radius: 8px;
    margin-top: 10px;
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

/* Summary section */
.summary-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-top: 30px;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.summary-item {
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.summary-item h4 {
    margin: 0 0 10px 0;
    color: #2e7d32;
}

.summary-value {
    font-size: 1.2rem;
    font-weight: bold;
    color: #2e7d32;
}
</style>

<div class="container">
    <section class="admin-sell-requests-section">
        <h1>Crop Sell Requests</h1>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        
        <!-- Statistics Cards -->
        <div class="stats-cards">
            <div class="stat-card total-value">
                <h3>Total Crop Value</h3>
                <p class="rupee-price"><?php echo formatPrice($total_crop_value); ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Requests</h3>
                <p><?php echo $total_requests; ?></p>
            </div>
            <div class="stat-card pending">
                <h3>Pending Requests</h3>
                <p><?php echo $pending_requests; ?></p>
            </div>
            <div class="stat-card contacted">
                <h3>Contacted</h3>
                <p><?php echo $contacted_requests; ?></p>
            </div>
            <div class="stat-card completed">
                <h3>Completed</h3>
                <p><?php echo $completed_requests; ?></p>
            </div>
        </div>

        <!-- Quick Filters -->
        <div class="quick-filters">
            <a href="sell_requests.php" class="quick-filter <?php echo !isset($_GET['status']) ? 'active' : ''; ?>">
                📦 All Requests (<?php echo $total_requests; ?>)
            </a>
            <a href="sell_requests.php?status=pending" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'pending' ? 'active' : ''; ?>">
                ⏳ Pending (<?php echo $pending_requests; ?>)
            </a>
            <a href="sell_requests.php?status=contacted" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'contacted' ? 'active' : ''; ?>">
                📞 Contacted (<?php echo $contacted_requests; ?>)
            </a>
            <a href="sell_requests.php?status=completed" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'completed' ? 'active' : ''; ?>">
                ✅ Completed (<?php echo $completed_requests; ?>)
            </a>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-row">
                <div class="filter-group">
                    <label for="status-filter">Filter by Status</label>
                    <select id="status-filter" onchange="window.location.href='sell_requests.php?status='+this.value">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="contacted" <?php echo (isset($_GET['status']) && $_GET['status'] == 'contacted') ? 'selected' : ''; ?>>Contacted</option>
                        <option value="completed" <?php echo (isset($_GET['status']) && $_GET['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="search">Search Requests</label>
                    <input type="text" id="search" placeholder="Search by crop name, farmer name..." onkeyup="searchRequests(this.value)">
                </div>
            </div>
        </div>
        
        <?php if (count($crop_requests) > 0): ?>
            <div class="requests-table-container">
                <table class="requests-table">
                    <thead>
                        <tr>
                            <th>Crop Image</th>
                            <th>Crop Details</th>
                            <th>Farmer Details</th>
                            <th>Price & Quantity</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($crop_requests as $request): ?>
                            <tr>
                                <td>
                                    <?php if ($request['image']): ?>
                                        <img src="../../assets/uploads/<?php echo $request['image']; ?>" alt="<?php echo $request['crop_name']; ?>" class="crop-image">
                                    <?php else: ?>
                                        <div class="no-image">No Image</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="crop-info">
                                        <div class="crop-name"><?php echo $request['crop_name']; ?></div>
                                        <?php if ($request['description']): ?>
                                            <div class="crop-description" style="color: #666; font-size: 0.9rem; margin-top: 5px;">
                                                <?php echo substr($request['description'], 0, 50); ?>...
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="farmer-info">
                                        <div class="farmer-name"><?php echo $request['farmer_name']; ?></div>
                                        <div class="farmer-contact">
                                            📧 <?php echo $request['farmer_email']; ?><br>
                                            📞 <?php echo $request['farmer_phone']; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="crop-price">
                                        <?php if ($request['price']): ?>
                                            <div class="rupee-price"><?php echo formatPrice($request['price']); ?>/kg</div>
                                        <?php else: ?>
                                            <div style="color: #666;">Price not specified</div>
                                        <?php endif; ?>
                                        <div class="crop-quantity">Quantity: <?php echo $request['quantity']; ?> kg</div>
                                        <?php if ($request['price']): ?>
                                            <div class="crop-total rupee-price" style="margin-top: 5px;">
                                                Total: <?php echo formatPrice($request['price'] * $request['quantity']); ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $request['status']; ?>">
                                        <?php if ($request['status'] == 'pending'): ?>⏳
                                        <?php elseif ($request['status'] == 'contacted'): ?>📞
                                        <?php elseif ($request['status'] == 'completed'): ?>✅
                                        <?php endif; ?>
                                        <?php echo ucfirst($request['status']); ?>
                                    </span>
                                    <div class="status-actions">
                                        <a href="sell_requests.php?id=<?php echo $request['id']; ?>&update_status=pending" class="status-btn pending">Pending</a>
                                        <a href="sell_requests.php?id=<?php echo $request['id']; ?>&update_status=contacted" class="status-btn contacted">Contacted</a>
                                        <a href="sell_requests.php?id=<?php echo $request['id']; ?>&update_status=completed" class="status-btn completed">Completed</a>
                                    </div>
                                </td>
                                <td>
                                    <div class="request-date">
                                        <?php echo date('M j, Y', strtotime($request['created_at'])); ?><br>
                                        <small><?php echo date('g:i A', strtotime($request['created_at'])); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="javascript:void(0)" class="btn btn-outline view-details-btn" data-request='<?php echo json_encode($request); ?>'>👁️ View Details</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Summary Section -->
            <div class="summary-section">
                <h3 style="color: #2e7d32; margin-bottom: 20px;">📊 Crop Requests Summary</h3>
                <div class="summary-grid">
                    <div class="summary-item">
                        <h4>💰 Total Potential Value</h4>
                        <div class="summary-value rupee-price"><?php echo formatPrice($total_crop_value); ?></div>
                    </div>
                    <div class="summary-item">
                        <h4>📦 Average Request Value</h4>
                        <div class="summary-value rupee-price">
                            <?php 
                            $avg_value = $total_requests > 0 ? $total_crop_value / $total_requests : 0;
                            echo formatPrice($avg_value);
                            ?>
                        </div>
                    </div>
                    <div class="summary-item">
                        <h4>🔄 Completion Rate</h4>
                        <div class="summary-value">
                            <?php echo $total_requests > 0 ? round(($completed_requests / $total_requests) * 100, 1) : 0; ?>%
                        </div>
                    </div>
                    <div class="summary-item">
                        <h4>📞 Response Rate</h4>
                        <div class="summary-value">
                            <?php 
                            $responded_requests = $contacted_requests + $completed_requests;
                            echo $total_requests > 0 ? round(($responded_requests / $total_requests) * 100, 1) : 0; ?>%
                        </div>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <div class="no-requests">
                <h3>No Crop Sell Requests Found</h3>
                <p>Farmers haven't submitted any crop sell requests yet. Requests will appear here when farmers submit them.</p>
                <div style="margin-top: 20px; font-size: 4rem;">🌾</div>
            </div>
        <?php endif; ?>
    </section>
</div>

<!-- Modal for request details -->
<div id="requestDetailsModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Crop Sell Request Details</h2>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body" id="requestDetailsContent">
            <!-- Content will be loaded here by JavaScript -->
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('requestDetailsModal');
    const closeBtn = document.querySelector('.close');
    const content = document.getElementById('requestDetailsContent');
    const viewButtons = document.querySelectorAll('.view-details-btn');
    
    // View details button click
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const request = JSON.parse(this.getAttribute('data-request'));
            
            let html = `
                <div class="request-details-grid">
                    <div class="detail-group">
                        <h4>🌾 Crop Information</h4>
                        <p><strong>Name:</strong> ${request.crop_name}</p>
                        <p><strong>Quantity:</strong> ${request.quantity} kg</p>
                        ${request.price ? `<p><strong>Expected Price:</strong> <span class="rupee-price">${formatPrice(request.price)}</span> per kg</p>` : '<p><strong>Expected Price:</strong> Not specified</p>'}
                        ${request.price ? `<p><strong>Total Value:</strong> <span class="rupee-price">${formatPrice(request.price * request.quantity)}</span></p>` : ''}
                        ${request.description ? `<p><strong>Description:</strong> ${request.description}</p>` : ''}
                    </div>
                    
                    <div class="detail-group">
                        <h4>👨‍🌾 Farmer Information</h4>
                        <p><strong>Name:</strong> ${request.farmer_name}</p>
                        <p><strong>Email:</strong> ${request.farmer_email}</p>
                        <p><strong>Phone:</strong> ${request.farmer_phone}</p>
                    </div>
                    
                    <div class="detail-group">
                        <h4>📊 Request Information</h4>
                        <p><strong>Status:</strong> <span class="status-badge status-${request.status}">${request.status.charAt(0).toUpperCase() + request.status.slice(1)}</span></p>
                        <p><strong>Submitted:</strong> ${new Date(request.created_at).toLocaleDateString()}</p>
                        <p><strong>Last Updated:</strong> ${new Date(request.updated_at).toLocaleDateString()}</p>
                    </div>
                </div>
            `;
            
            if (request.image) {
                html += `
                    <div class="detail-group">
                        <h4>🖼️ Crop Image</h4>
                        <img src="../../assets/uploads/${request.image}" alt="${request.crop_name}" class="crop-image-large">
                    </div>
                `;
            }
            
            content.innerHTML = html;
            modal.style.display = 'block';
        });
    });
    
    // Close modal
    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });
    
    window.addEventListener('click', function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    });
    
    // Search functionality
    function searchRequests(query) {
        const rows = document.querySelectorAll('.requests-table tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(query.toLowerCase())) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    // Price formatting function
    function formatPrice(price) {
        return new Intl.NumberFormat('en-IN', {
            style: 'currency',
            currency: 'INR'
        }).format(price);
    }
    
    // Add confirmation for status changes
    const statusButtons = document.querySelectorAll('.status-btn');
    statusButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to update the status of this request?')) {
                e.preventDefault();
            }
        });
    });
});
</script>

<?php include '../includes/header.php'; ?>