<?php
include '../config/config.php';
include '../includes/functions.php';

// Check if farmer is logged in
farmerAuthCheck();

// Get all crop requests for this farmer
$stmt = $pdo->prepare("SELECT * FROM crop_requests WHERE farmer_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['farmer_id']]);
$crop_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate statistics
$total_requests = count($crop_requests);
$pending_requests = 0;
$approved_requests = 0;
$contacted_requests = 0;
$completed_requests = 0;
$rejected_requests = 0;

foreach ($crop_requests as $request) {
    switch ($request['status']) {
        case 'pending': $pending_requests++; break;
        case 'approved': $approved_requests++; break;
        case 'contacted': $contacted_requests++; break;
        case 'completed': $completed_requests++; break;
        case 'rejected': $rejected_requests++; break;
    }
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

.sell-requests-section {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 30px;
    box-shadow: var(--shadow);
    margin-top: 20px;
}

.sell-requests-section h1 {
    color: var(--primary);
    margin-bottom: 30px;
    font-size: 2.5rem;
    font-weight: 700;
    text-align: center;
}

/* Stats Overview */
.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.stat-card {
    background: var(--white);
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    box-shadow: var(--shadow);
    border-top: 4px solid;
    transition: var(--transition);
    cursor: pointer;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
}

.stat-card.total { border-top-color: #2196f3; }
.stat-card.pending { border-top-color: #ff9800; }
.stat-card.approved { border-top-color: #9c27b0; }
.stat-card.contacted { border-top-color: #00bcd4; }
.stat-card.completed { border-top-color: #4caf50; }
.stat-card.rejected { border-top-color: #f44336; }

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    margin-bottom: 10px;
    display: block;
}

.stat-card.total .stat-number { color: #2196f3; }
.stat-card.pending .stat-number { color: #ff9800; }
.stat-card.approved .stat-number { color: #9c27b0; }
.stat-card.contacted .stat-number { color: #00bcd4; }
.stat-card.completed .stat-number { color: #4caf50; }
.stat-card.rejected .stat-number { color: #f44336; }

.stat-label {
    color: #666;
    font-weight: 600;
    font-size: 0.9rem;
}

/* Quick Filters */
.quick-filters {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.quick-filter {
    padding: 12px 20px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 25px;
    text-decoration: none;
    color: #495057;
    font-weight: 500;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 5px;
}

.quick-filter:hover,
.quick-filter.active {
    background: var(--primary);
    border-color: var(--primary);
    color: var(--white);
}

/* Requests List */
.requests-list {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.request-card {
    background: var(--white);
    border-radius: 15px;
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: var(--transition);
    border: 2px solid transparent;
}

.request-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    border-color: var(--primary);
}

.request-header {
    background: linear-gradient(135deg, var(--primary), var(--accent));
    color: var(--white);
    padding: 25px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 15px;
}

.request-header h3 {
    margin: 0 0 8px 0;
    font-size: 1.4rem;
    font-weight: 600;
}

.request-header p {
    margin: 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

.request-status {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.request-status.pending { background: #fff3cd; color: #856404; }
.request-status.approved { background: #d1ecf1; color: #0c5460; }
.request-status.contacted { background: #e2e3e5; color: #383d41; }
.request-status.completed { background: #d4edda; color: #155724; }
.request-status.rejected { background: #f8d7da; color: #721c24; }

.request-details {
    padding: 25px;
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 25px;
    align-items: start;
}

@media (max-width: 768px) {
    .request-details {
        grid-template-columns: 1fr;
        text-align: center;
    }
}

.request-image {
    width: 150px;
    height: 150px;
    border-radius: 10px;
    overflow: hidden;
    border: 3px solid var(--primary);
    box-shadow: var(--shadow);
}

.request-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.request-card:hover .request-image img {
    transform: scale(1.1);
}

.request-info {
    flex: 1;
}

.request-info p {
    margin-bottom: 12px;
    font-size: 1rem;
    line-height: 1.5;
}

.request-info strong {
    color: var(--primary);
    font-weight: 600;
}

.rupee-price {
    font-weight: bold;
    color: var(--primary);
    font-family: Arial, sans-serif;
}

/* Request Message */
.request-message {
    background: #f8f9fa;
    padding: 20px 25px;
    border-top: 1px solid #e9ecef;
    margin: 0 25px 25px;
    border-radius: 10px;
    border-left: 4px solid var(--secondary);
}

.request-message p {
    margin: 0;
    color: #495057;
    font-size: 0.95rem;
    line-height: 1.5;
}

.request-message strong {
    color: var(--primary);
}

/* Action Buttons */
.request-actions {
    padding: 0 25px 25px;
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    font-size: 0.9rem;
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

.btn-outline {
    background: transparent;
    border: 2px solid var(--primary);
    color: var(--primary);
}

.btn-outline:hover {
    background: var(--primary);
    color: var(--white);
    transform: translateY(-2px);
}

.btn-success {
    background: #28a745;
    color: var(--white);
}

.btn-success:hover {
    background: #218838;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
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
    margin-bottom: 15px;
}

.empty-state p {
    margin-bottom: 25px;
    font-size: 1.1rem;
}

.empty-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    background: var(--primary);
    color: var(--white);
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    transition: var(--transition);
}

.empty-btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(46, 139, 87, 0.3);
}

/* Status Timeline */
.status-timeline {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 15px;
    flex-wrap: wrap;
}

.status-step {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
    background: #f8f9fa;
    color: #6c757d;
}

.status-step.active {
    background: var(--primary);
    color: var(--white);
}

.status-step.completed {
    background: #d4edda;
    color: #155724;
}

.status-connector {
    width: 20px;
    height: 2px;
    background: #e9ecef;
}

.status-connector.completed {
    background: var(--primary);
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .sell-requests-section h1 {
        font-size: 2rem;
    }
    
    .stats-overview {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .request-header {
        flex-direction: column;
        text-align: center;
    }
    
    .request-actions {
        justify-content: center;
    }
    
    .request-image {
        width: 120px;
        height: 120px;
        margin: 0 auto;
    }
}

@media (max-width: 480px) {
    .stats-overview {
        grid-template-columns: 1fr;
    }
    
    .quick-filters {
        justify-content: center;
    }
    
    .status-timeline {
        justify-content: center;
    }
}

/* Loading Animation */
.loading {
    opacity: 0.7;
    pointer-events: none;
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
</style>

<div class="container">
    <section class="sell-requests-section">
        <h1>🌾 My Crop Sell Requests</h1>

        <!-- Statistics Overview -->
        <div class="stats-overview">
            <div class="stat-card total animate-on-scroll" onclick="filterRequests('all')">
                <span class="stat-number"><?php echo $total_requests; ?></span>
                <span class="stat-label">Total Requests</span>
            </div>
            <div class="stat-card pending animate-on-scroll" onclick="filterRequests('pending')">
                <span class="stat-number"><?php echo $pending_requests; ?></span>
                <span class="stat-label">Pending</span>
            </div>
            <div class="stat-card approved animate-on-scroll" onclick="filterRequests('approved')">
                <span class="stat-number"><?php echo $approved_requests; ?></span>
                <span class="stat-label">Approved</span>
            </div>
            <div class="stat-card contacted animate-on-scroll" onclick="filterRequests('contacted')">
                <span class="stat-number"><?php echo $contacted_requests; ?></span>
                <span class="stat-label">Contacted</span>
            </div>
            <div class="stat-card completed animate-on-scroll" onclick="filterRequests('completed')">
                <span class="stat-number"><?php echo $completed_requests; ?></span>
                <span class="stat-label">Completed</span>
            </div>
            <div class="stat-card rejected animate-on-scroll" onclick="filterRequests('rejected')">
                <span class="stat-number"><?php echo $rejected_requests; ?></span>
                <span class="stat-label">Rejected</span>
            </div>
        </div>

        <!-- Quick Filters -->
        <div class="quick-filters">
            <a href="sell_requests.php" class="quick-filter <?php echo !isset($_GET['status']) ? 'active' : ''; ?>">
                🌟 All Requests (<?php echo $total_requests; ?>)
            </a>
            <a href="sell_requests.php?status=pending" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'pending' ? 'active' : ''; ?>">
                ⏳ Pending (<?php echo $pending_requests; ?>)
            </a>
            <a href="sell_requests.php?status=approved" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'approved' ? 'active' : ''; ?>">
                ✅ Approved (<?php echo $approved_requests; ?>)
            </a>
            <a href="sell_requests.php?status=contacted" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'contacted' ? 'active' : ''; ?>">
                📞 Contacted (<?php echo $contacted_requests; ?>)
            </a>
            <a href="sell_requests.php?status=completed" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'completed' ? 'active' : ''; ?>">
                🎉 Completed (<?php echo $completed_requests; ?>)
            </a>
            <a href="sell_requests.php?status=rejected" class="quick-filter <?php echo isset($_GET['status']) && $_GET['status'] == 'rejected' ? 'active' : ''; ?>">
                ❌ Rejected (<?php echo $rejected_requests; ?>)
            </a>
        </div>
        
        <?php if (count($crop_requests) > 0): ?>
            <div class="requests-list">
                <?php foreach ($crop_requests as $request): ?>
                    <div class="request-card animate-on-scroll" data-status="<?php echo $request['status']; ?>">
                        <div class="request-header">
                            <div>
                                <h3><?php echo htmlspecialchars($request['crop_name']); ?></h3>
                                <p>
                                    <i class="far fa-calendar"></i>
                                    Submitted on: <?php echo date('M j, Y g:i A', strtotime($request['created_at'])); ?>
                                </p>
                                
                                <!-- Status Timeline -->
                                <div class="status-timeline">
                                    <span class="status-step <?php echo in_array($request['status'], ['pending', 'approved', 'contacted', 'completed']) ? 'completed' : ''; ?> <?php echo $request['status'] == 'pending' ? 'active' : ''; ?>">
                                        📝 Submitted
                                    </span>
                                    <span class="status-connector <?php echo in_array($request['status'], ['approved', 'contacted', 'completed']) ? 'completed' : ''; ?>"></span>
                                    <span class="status-step <?php echo in_array($request['status'], ['approved', 'contacted', 'completed']) ? 'completed' : ''; ?> <?php echo $request['status'] == 'approved' ? 'active' : ''; ?>">
                                        ✅ Approved
                                    </span>
                                    <span class="status-connector <?php echo in_array($request['status'], ['contacted', 'completed']) ? 'completed' : ''; ?>"></span>
                                    <span class="status-step <?php echo in_array($request['status'], ['contacted', 'completed']) ? 'completed' : ''; ?> <?php echo $request['status'] == 'contacted' ? 'active' : ''; ?>">
                                        📞 Contacted
                                    </span>
                                    <span class="status-connector <?php echo $request['status'] == 'completed' ? 'completed' : ''; ?>"></span>
                                    <span class="status-step <?php echo $request['status'] == 'completed' ? 'completed active' : ''; ?>">
                                        🎉 Completed
                                    </span>
                                </div>
                            </div>
                            <div class="request-status <?php echo $request['status']; ?>">
                                <?php if ($request['status'] == 'pending'): ?>⏳
                                <?php elseif ($request['status'] == 'approved'): ?>✅
                                <?php elseif ($request['status'] == 'contacted'): ?>📞
                                <?php elseif ($request['status'] == 'completed'): ?>🎉
                                <?php elseif ($request['status'] == 'rejected'): ?>❌
                                <?php endif; ?>
                                <?php echo ucfirst($request['status']); ?>
                            </div>
                        </div>
                        
                        <div class="request-details">
                            <?php if ($request['image']): ?>
                                <div class="request-image">
                                    <img src="../assets/uploads/<?php echo $request['image']; ?>" 
                                         alt="<?php echo htmlspecialchars($request['crop_name']); ?>"
                                         onerror="this.src='../assets/images/default-crop.jpg'">
                                </div>
                            <?php else: ?>
                                <div class="request-image">
                                    <img src="../assets/images/default-crop.jpg" 
                                         alt="Default crop image"
                                         style="background: #f8f9fa; padding: 20px;">
                                </div>
                            <?php endif; ?>
                            
                            <div class="request-info">
                                <p>
                                    <strong>Quantity:</strong> 
                                    <span style="font-weight: bold; color: var(--primary);">
                                        <?php echo $request['quantity']; ?> kg
                                    </span>
                                </p>
                                
                                <?php if ($request['price']): ?>
                                    <p>
                                        <strong>Expected Price:</strong> 
                                        <span class="rupee-price">
                                            <?php echo formatPrice($request['price']); ?> per kg
                                        </span>
                                    </p>
                                    <p>
                                        <strong>Total Expected Value:</strong> 
                                        <span class="rupee-price" style="font-size: 1.1rem;">
                                            <?php echo formatPrice($request['price'] * $request['quantity']); ?>
                                        </span>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($request['description']): ?>
                                    <p>
                                        <strong>Description:</strong> 
                                        <span style="color: #666; line-height: 1.5;">
                                            <?php echo nl2br(htmlspecialchars($request['description'])); ?>
                                        </span>
                                    </p>
                                <?php endif; ?>
                                
                                <p>
                                    <strong>Request ID:</strong> 
                                    <span style="font-family: monospace; color: #666;">
                                        #CR<?php echo str_pad($request['id'], 6, '0', STR_PAD_LEFT); ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                        
                        <?php if ($request['status'] == 'contacted'): ?>
                            <div class="request-message">
                                <p>
                                    <strong>📞 Admin Contact:</strong> 
                                    The admin has contacted you regarding this request. Please check your registered email and phone number for further communication.
                                </p>
                            </div>
                        <?php elseif ($request['status'] == 'completed'): ?>
                            <div class="request-message">
                                <p>
                                    <strong>🎉 Request Completed:</strong> 
                                    This crop sell request has been successfully completed. Thank you for using AgriStop!
                                </p>
                            </div>
                        <?php elseif ($request['status'] == 'rejected'): ?>
                            <div class="request-message">
                                <p>
                                    <strong>❌ Request Rejected:</strong> 
                                    This crop sell request was not approved. You can submit a new request with different details.
                                </p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="request-actions">
                            <?php if ($request['status'] == 'pending'): ?>
                                <button class="btn btn-outline" onclick="showRequestDetails(<?php echo $request['id']; ?>)">
                                    <i class="fas fa-eye"></i>
                                    View Details
                                </button>
                                <a href="sell_crop.php?edit=<?php echo $request['id']; ?>" class="btn btn-outline">
                                    <i class="fas fa-edit"></i>
                                    Edit Request
                                </a>
                            <?php elseif ($request['status'] == 'contacted'): ?>
                                <button class="btn btn-success">
                                    <i class="fas fa-check"></i>
                                    Mark as Completed
                                </button>
                                <button class="btn btn-outline">
                                    <i class="fas fa-comment"></i>
                                    Contact Support
                                </button>
                            <?php elseif ($request['status'] == 'completed'): ?>
                                <button class="btn btn-success" disabled>
                                    <i class="fas fa-check-circle"></i>
                                    Completed
                                </button>
                                <a href="sell_crop.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i>
                                    New Request
                                </a>
                            <?php else: ?>
                                <a href="sell_crop.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i>
                                    New Request
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-seedling"></i>
                <h3>No Crop Sell Requests</h3>
                <p>You haven't submitted any crop sell requests yet. Start selling your crops today!</p>
                <a href="sell_crop.php" class="empty-btn">
                    <i class="fas fa-plus"></i>
                    Submit Your First Request
                </a>
            </div>
        <?php endif; ?>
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

// Filter requests by status
function filterRequests(status) {
    if (status === 'all') {
        window.location.href = 'sell_requests.php';
    } else {
        window.location.href = 'sell_requests.php?status=' + status;
    }
}

// Show request details (could be expanded with modal)
function showRequestDetails(requestId) {
    // This could open a modal with detailed information
    console.log('Showing details for request:', requestId);
    alert('Detailed view for request #' + requestId + ' would open here.');
}

// Auto-refresh page every 2 minutes for status updates
setInterval(() => {
    window.location.reload();
}, 120000);

// Add loading states to buttons
document.querySelectorAll('.btn').forEach(button => {
    button.addEventListener('click', function(e) {
        if (this.getAttribute('href') || this.type === 'submit') {
            this.classList.add('loading');
        }
    });
});

// Add hover effects to request cards
document.querySelectorAll('.request-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});
</script>

<?php include '../includes/footer.php'; ?>