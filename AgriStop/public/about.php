<?php
include '../config/config.php';
?>
<?php include '../includes/header.php'; ?>

<style>
    body {
        background: url('../assets/images/farm-bg.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: "Segoe UI", sans-serif;
        color: #fff;
    }

    .overlay {
        background: rgba(0, 0, 0, 0.6);
        padding: 50px 20px;
        min-height: 100vh;
    }

    .about-section {
        max-width: 1000px;
        margin: auto;
        text-align: center;
    }

    .about-section h1 {
        font-size: 3rem;
        margin-bottom: 20px;
        color: #ffd700;
        text-transform: uppercase;
    }

    .about-section p {
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 40px;
    }

    .card {
        background: rgba(255, 255, 255, 0.1);
        padding: 20px;
        border-radius: 15px;
        backdrop-filter: blur(6px);
        transition: transform 0.3s ease, background 0.3s ease;
        cursor: pointer;
    }

    .card:hover {
        transform: scale(1.05);
        background: rgba(255, 255, 255, 0.2);
    }

    .card h2 {
        font-size: 1.5rem;
        margin-bottom: 15px;
        color: #90ee90;
    }

    .card p {
        font-size: 1rem;
        color: #f1f1f1;
    }

    /* CTA Section */
    .cta {
        background: rgba(255, 255, 255, 0.15);
        padding: 40px;
        margin-top: 60px;
        border-radius: 20px;
        text-align: center;
    }

    .cta h2 {
        color: #ffd700;
        margin-bottom: 15px;
        font-size: 2rem;
    }

    .cta p {
        font-size: 1.1rem;
        margin-bottom: 20px;
        color: #f1f1f1;
    }

    .cta-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .cta-btn {
        background: #32cd32;
        color: #fff;
        border: none;
        padding: 12px 25px;
        font-size: 1rem;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
        min-width: 150px;
    }

    .cta-btn:hover {
        background: #228b22;
        transform: scale(1.05);
    }

    .farmer-btn {
        background: #32cd32;
    }

    .supplier-btn {
        background: #ff8c00;
    }

    .buyer-btn {
        background: #1e90ff;
    }

    @media (max-width: 768px) {
        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        .cta-btn {
            width: 80%;
        }
    }
</style>

<div class="overlay">
    <section class="about-section">
        <h1>About AgriStop</h1>
        <p>
            AgriStop was founded with a mission to support farmers by providing easy access 
            to quality agricultural products and a platform to sell their produce directly 
            to buyers.
        </p>

        <div class="cards">
            <div class="card">
                <h2>🌱 Our Vision</h2>
                <p>
                    To revolutionize the agricultural supply chain by connecting farmers directly 
                    with suppliers and buyers, eliminating middlemen and ensuring fair prices.
                </p>
            </div>
            
            <div class="card">
                <h2>👨‍🌾 Our Team</h2>
                <p>
                    We are a team of agriculture enthusiasts and technology experts working together 
                    to create innovative solutions that benefit the farming community.
                </p>
            </div>

            <div class="card">
                <h2>🚜 Our Mission</h2>
                <p>
                    To empower farmers with technology, ensure better market access, and improve 
                    the overall efficiency of the agricultural ecosystem.
                </p>
            </div>
        </div>

        <!-- Join Now Section -->
        <div class="cta">
            <h2>Join AgriStop Today 🌾</h2>
            <p>Are you a farmer looking for better opportunities? Join AgriStop to connect directly with markets, access quality agricultural resources, and get fair prices for your hard work. Together, we can make farming more rewarding.</p>
            <div class="cta-buttons">
                <button class="cta-btn farmer-btn" onclick="window.location.href='../auth/farmer_register.php'">Join Now</button>
            </div>
           
        </div>
    </section>
</div>