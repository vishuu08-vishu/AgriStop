<?php
include '../config/config.php';
?>
<?php include '../includes/header.php'; ?>

<style>
body {
    margin: 0;
    font-family: "Segoe UI", sans-serif;
    background: url('../assets/images/farm-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #fff;
}

/* Overlay for readability */
body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
}

/* Container */
.container {
    max-width: 1200px;
    margin: auto;
    padding: 50px 20px;
}

/* Welcome Section */
.welcome-section {
    text-align: center;
    margin-bottom: 60px;
}

.welcome-section h1 {
    font-size: 3.2rem;
    margin-bottom: 20px;
    color: #ffd700;
    animation: fadeInDown 1s ease forwards;
}

.welcome-section p:not(.typing) {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #ffffff;
    margin-bottom: 30px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
    letter-spacing: 0.5px;
}

.typing {
    display: inline-block;
    border-right: 2px solid #ffd700;
    white-space: nowrap;
    overflow: hidden;
    font-size: 1.3rem;
    animation: typing 4s steps(40, end), blink 0.7s step-end infinite;
}

@keyframes typing {
    from { width: 0 }
    to { width: 100% }
}
@keyframes blink {
    50% { border-color: transparent }
}

/* Categories Section */
.categories-section h2 {
    text-align: center;
    font-size: 2.2rem;
    margin-bottom: 40px;
    color: #ffd700;
}

.categories-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
}

.category-card {
    background: rgba(0, 0, 0, 0.55);
    padding: 25px;
    border-radius: 15px;
    width: 260px;
    text-align: center;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    position: relative;
    cursor: pointer;
}

.category-card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 10px 25px rgba(255, 215, 0, 0.5);
}

.category-card::after {
    content: "→";
    position: absolute;
    right: 15px;
    bottom: 15px;
    opacity: 0;
    transition: opacity 0.3s ease;
    font-size: 1.5rem;
    color: #ffd700;
}

.category-card:hover::after {
    opacity: 1;
}

.category-card.seeds { border-color: #4caf50; }
.category-card.fertilizers { border-color: #ff9800; }
.category-card.pesticides { border-color: #f44336; }
.category-card.tools { border-color: #2196f3; }

.category-card h3 {
    margin-bottom: 15px;
    font-size: 1.6rem;
    color: #ffd700;
}

.category-card p {
    margin-bottom: 20px;
    font-size: 1rem;
    line-height: 1.5;
}

.btn-outline {
    display: inline-block;
    padding: 10px 20px;
    border: 2px solid #ffd700;
    border-radius: 8px;
    color: #ffd700;
    text-decoration: none;
    transition: all 0.3s ease;
    font-weight: 600;
}

.btn-outline:hover {
    background: #ffd700;
    color: #2e8b57;
    transform: scale(1.05);
}

.category-icon {
    font-size: 3rem;
    margin-bottom: 15px;
}

/* Features Section */
.features-section {
    margin-top: 80px;
    background: rgba(66, 91, 65, 0.91);
    text-align: center;
}

.features-section h2 {
    font-size: 2.2rem;
    margin-bottom: 40px;
    color: #ffd700;
}

.features-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    justify-content: center;
}

.feature-item {
    background: rgba(0, 0, 0, 0.45);
    padding: 25px;
    border-radius: 10px;
    width: 220px;
    border: 1px solid #ffd700;
    transition: transform 0.3s;
}

.feature-item:hover {
    transform: translateY(-8px);
}

.feature-item h4 {
    color: #ffd700;
    margin-bottom: 10px;
}

/* Stats Section */
.stats-section {
    text-align: center;
    margin-top: 80px;
}

.stats-grid {
    display: flex;
    justify-content: center;
    gap: 50px;
    flex-wrap: wrap;
}

.stat-box {
    background: rgba(0,0,0,0.6);
    padding: 30px;
    border-radius: 15px;
    width: 220px;
    border: 2px solid #ffd700;
}

.stat-box h3 {
    font-size: 2rem;
    color: #ffd700;
}

.stat-box p {
    margin-top: 10px;
    font-size: 1.2rem;
}

/* CTA Section */
.cta-section {
    margin-top: 80px;
    text-align: center;
    padding: 40px;
    background: rgba(255, 215, 0, 0.15);
    border-radius: 15px;
}

.cta-section h2 {
    color: #ffd700;
    font-size: 2rem;
    margin-bottom: 20px;
}

.cta-btn {
    padding: 15px 30px;
    background: #ffd700;
    color: #2e8b57;
    border: none;
    border-radius: 10px;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.cta-btn:hover {
    background: #ffffff;
    color: #2e8b57;
    transform: scale(1.05);
}

/* Animations */
@keyframes fadeInDown {
    0% { opacity: 0; transform: translateY(-30px); }
    100% { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
}

.category-card:nth-child(1) { animation: fadeInUp 0.8s ease 0.2s both; }
.category-card:nth-child(2) { animation: fadeInUp 0.8s ease 0.4s both; }
.category-card:nth-child(3) { animation: fadeInUp 0.8s ease 0.6s both; }
.category-card:nth-child(4) { animation: fadeInUp 0.8s ease 0.8s both; }

@media (max-width: 768px) {
    .categories-grid, .features-grid, .stats-grid {
        flex-direction: column;
        align-items: center;
    }
    .category-card, .feature-item, .stat-box {
        width: 100%;
        max-width: 300px;
    }
}
</style>

<div class="container">
    <section class="welcome-section">
        <h1>Join AgroStop Today 🌾</h1>
        <p>Are you a farmer looking for better opportunities? Join AgriStop to connect directly with markets, access quality agricultural resources, and get fair prices for your hard work. Together, we can make farming more rewarding.</p>
        <p class="typing">Empowering Indian Farmers with Innovation 🌾</p>
    </section>

    <section class="categories-section">
        <h2>Explore Our Product Categories</h2>
        <div class="categories-grid">
            <div class="category-card seeds">
                <span class="category-icon">🌱</span>
                <h3>Seeds</h3>
                <p>High-quality seeds for all your crop needs.</p>
                <a href="market.php?category=seeds" class="btn-outline">Browse Seeds</a>
            </div>
            <div class="category-card fertilizers">
                <span class="category-icon">🧪</span>
                <h3>Fertilizers</h3>
                <p>Organic & chemical fertilizers for healthy soil.</p>
                <a href="market.php?category=fertilizers" class="btn-outline">Browse Fertilizers</a>
            </div>
            <div class="category-card pesticides">
                <span class="category-icon">🐛</span>
                <h3>Pesticides</h3>
                <p>Effective pest control for better yield.</p>
                <a href="market.php?category=pesticides" class="btn-outline">Browse Pesticides</a>
            </div>
            <div class="category-card tools">
                <span class="category-icon">🛠️</span>
                <h3>Tools</h3>
                <p>Advanced tools to make farming easier.</p>
                <a href="market.php?category=tools" class="btn-outline">Browse Tools</a>
            </div>
        </div>
    </section>

    <section class="features-section">
        <h2>Why Choose AgriStop?</h2>
        <div class="features-grid">
            <div class="feature-item"><h4>💰 Best Prices</h4><p>Competitive and farmer-friendly pricing.</p></div>
            <div class="feature-item"><h4>✅ Quality Assured</h4><p>100% genuine and certified products.</p></div>
            <div class="feature-item"><h4>🚚 Fast Delivery</h4><p>Quick doorstep delivery nationwide.</p></div>
            <div class="feature-item"><h4>📞 Farmer Support</h4><p>24/7 dedicated customer assistance.</p></div>
        </div>
    </section>



    <section class="cta-section">
        <h2>Join the AgriStop Revolution Today 🚜</h2>
        <a href="../auth/farmer_login.php" class="cta-btn">Join Now</a>
    </section>
</div>

<?php include '../includes/footer.php'; ?>
