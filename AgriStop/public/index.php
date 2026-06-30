<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AGRISTOP - Empowering Farmers</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, var(--accent), var(--primary));
      color: var(--white);
      overflow-x: hidden;
      line-height: 1.6;
    }

    /* Header */
    header {
      background: rgba(46, 139, 87, 0.95);
      padding: 15px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      backdrop-filter: blur(10px);
      transition: var(--transition);
      box-shadow: var(--shadow);
    }

    header.scrolled {
      padding: 10px 50px;
      background: rgba(46, 139, 87, 0.98);
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo h1 {
      margin: 0;
      font-size: 1.8rem;
      color: var(--secondary);
      font-weight: 700;
    }

    .logo-icon {
      font-size: 2rem;
      animation: bounce 2s infinite;
    }

    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
      40% {transform: translateY(-10px);}
      60% {transform: translateY(-5px);}
    }

    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 30px;
    }

    nav ul li a {
      color: var(--white);
      text-decoration: none;
      font-size: 1rem;
      font-weight: 500;
      transition: var(--transition);
      position: relative;
      padding: 5px 0;
    }

    nav ul li a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--secondary);
      transition: var(--transition);
    }

    nav ul li a:hover {
      color: var(--secondary);
    }

    nav ul li a:hover::after {
      width: 100%;
    }

    .mobile-menu {
      display: none;
      font-size: 1.5rem;
      cursor: pointer;
    }

    /* Hero Section */
    .hero {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      padding: 150px 50px 80px;
      min-height: 100vh;
      position: relative;
      overflow: hidden;
    }

    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,1000 1000,0 1000,1000"/></svg>');
      animation: float 20s infinite linear;
    }

    @keyframes float {
      0% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(180deg); }
      100% { transform: translateY(0px) rotate(360deg); }
    }

    .hero-content {
      flex: 1;
      max-width: 600px;
      position: relative;
      z-index: 2;
    }

    .hero-content h2 {
      font-size: 3.5rem;
      margin-bottom: 20px;
      font-weight: 700;
      line-height: 1.2;
      animation: slideInLeft 1s ease-out;
    }

    .hero-content p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      line-height: 1.8;
      opacity: 0.9;
      animation: slideInLeft 1s ease-out 0.2s both;
    }

    .hero-buttons {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      animation: slideInLeft 1s ease-out 0.4s both;
    }

    .btn {
      padding: 15px 30px;
      font-size: 1.1rem;
      font-weight: 600;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      transition: var(--transition);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      position: relative;
      overflow: hidden;
    }

    .btn-primary {
      background: var(--secondary);
      color: var(--primary);
      box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
    }

    .btn-primary:hover {
      background: var(--secondary-dark);
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
    }

    .btn-secondary {
      background: transparent;
      color: var(--white);
      border: 2px solid var(--white);
    }

    .btn-secondary:hover {
      background: var(--white);
      color: var(--primary);
      transform: translateY(-3px);
    }

    .hero-image {
      flex: 1;
      text-align: center;
      position: relative;
      z-index: 2;
      animation: slideInRight 1s ease-out;
    }

    .hero-image img {
      max-width: 100%;
      border-radius: 20px;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }

    .hero-image img:hover {
      transform: scale(1.02);
    }

    /* Floating Elements */
    .floating-elements {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1;
    }

    .floating-element {
      position: absolute;
      font-size: 2rem;
      opacity: 0.1;
      animation: floatElement 15s infinite linear;
    }

    .floating-element:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }
    .floating-element:nth-child(2) { top: 20%; right: 15%; animation-delay: 2s; }
    .floating-element:nth-child(3) { bottom: 30%; left: 15%; animation-delay: 4s; }
    .floating-element:nth-child(4) { bottom: 20%; right: 10%; animation-delay: 6s; }

    @keyframes floatElement {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      33% { transform: translateY(-20px) rotate(120deg); }
      66% { transform: translateY(10px) rotate(240deg); }
    }

    /* Stats Section */
    .stats {
      background: rgba(255, 255, 255, 0.1);
      padding: 60px 50px;
      backdrop-filter: blur(10px);
      border-radius: 20px;
      margin: 0 50px 50px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 30px;
      text-align: center;
    }

    .stat-item {
      padding: 20px;
    }

    .stat-number {
      font-size: 3rem;
      font-weight: 700;
      color: var(--secondary);
      margin-bottom: 10px;
      display: block;
    }

    .stat-label {
      font-size: 1.1rem;
      opacity: 0.9;
    }

    /* Features Section */
    .features {
      padding: 80px 50px;
      background: rgba(255, 255, 255, 0.05);
    }

    .section-title {
      text-align: center;
      font-size: 2.5rem;
      margin-bottom: 50px;
      color: var(--secondary);
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .feature-card {
      background: rgba(255, 255, 255, 0.1);
      padding: 40px 30px;
      border-radius: 15px;
      text-align: center;
      backdrop-filter: blur(10px);
      transition: var(--transition);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .feature-card:hover {
      transform: translateY(-10px);
      background: rgba(255, 255, 255, 0.15);
      box-shadow: var(--shadow);
    }

    .feature-icon {
      font-size: 3rem;
      margin-bottom: 20px;
      color: var(--secondary);
    }

    .feature-card h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
    }

    .feature-card p {
      opacity: 0.9;
    }

    /* Footer */
    footer {
      background: var(--dark);
      padding: 40px 20px;
      text-align: center;
      color: var(--white);
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      text-align: left;
    }

    .footer-section h3 {
      color: var(--secondary);
      margin-bottom: 20px;
    }

    .footer-section p {
      opacity: 0.8;
      line-height: 1.6;
    }

    .social-links {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }

    .social-links a {
      color: var(--white);
      font-size: 1.5rem;
      transition: var(--transition);
    }

    .social-links a:hover {
      color: var(--secondary);
      transform: translateY(-3px);
    }

    .footer-bottom {
      margin-top: 40px;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      opacity: 0.7;
    }

    /* Animations */
    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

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

    /* Responsive Design */
    @media (max-width: 1024px) {
      .hero-content h2 {
        font-size: 2.8rem;
      }
    }

    @media (max-width: 768px) {
      header {
        padding: 15px 20px;
      }

      .hero {
        padding: 120px 20px 60px;
        flex-direction: column;
        text-align: center;
      }

      .hero-content {
        margin-bottom: 40px;
      }

      .hero-content h2 {
        font-size: 2.2rem;
      }

      .hero-buttons {
        justify-content: center;
      }

      .stats {
        margin: 0 20px 30px;
        padding: 40px 20px;
      }

      .features {
        padding: 60px 20px;
      }

      .mobile-menu {
        display: block;
      }

      nav ul {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: var(--primary);
        flex-direction: column;
        padding: 20px;
        text-align: center;
        box-shadow: var(--shadow);
      }

      nav ul.active {
        display: flex;
      }
    }

    @media (max-width: 480px) {
      .hero-content h2 {
        font-size: 1.8rem;
      }

      .btn {
        padding: 12px 25px;
        font-size: 1rem;
      }

      .stat-number {
        font-size: 2rem;
      }
    }

    /* Scroll Animation */
    .animate-on-scroll {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .animate-on-scroll.animated {
      opacity: 1;
      transform: translateY(0);
    }

    /* Loading Animation */
    .loading {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: var(--primary);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      transition: opacity 0.5s ease;
    }

    .loading.hidden {
      opacity: 0;
      pointer-events: none;
    }

    .loader {
      width: 50px;
      height: 50px;
      border: 5px solid rgba(255, 255, 255, 0.3);
      border-top: 5px solid var(--secondary);
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>

  <!-- Loading Animation -->
  <div class="loading" id="loading">
    <div class="loader"></div>
  </div>

  <!-- Header -->
  <header id="header">
    <div class="logo">
      <span class="logo-icon">🌾</span>
<h1>AGRISTOP</h1>
    </div>
    <nav>
      <div class="mobile-menu" id="mobileMenu">
        <i class="fas fa-bars"></i>
      </div>
      <ul id="navMenu">
        <li><a href="index.php">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="../auth/farmer_login.php" class="btn-secondary" style="padding: 8px 20px;">Login</a></li>
      </ul>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="floating-elements">
      <div class="floating-element">🌱</div>
      <div class="floating-element">🚜</div>
      <div class="floating-element">💧</div>
      <div class="floating-element">☀️</div>
    </div>
    
    <div class="hero-content">
<h2>Welcome to AGRISTOP</h2>
      <p>
        Empowering farmers with cutting-edge technology, fair market prices, and direct access to global markets.  
with AGRISTOP's innovative platform.
      </p>
      <div class="hero-buttons">
        <button class="btn btn-primary" onclick="window.location.href='../public/home.php'">
          <i class="fas fa-tractor"></i>
          Get Started
        </button>
        <button class="btn btn-secondary" onclick="window.location.href='about.php'">
          <i class="fas fa-seedling"></i>
          Learn More
        </button>
      </div>
    </div>
    <div class="hero-image">
alt="AGRISTOP Farming"
    </div>
  </section>

  <!-- Stats Section -->
  <section class="stats animate-on-scroll">
    <div class="stat-item">
      <span class="stat-number" data-count="5000">0</span>
      <span class="stat-label">Happy Farmers</span>
    </div>
    <div class="stat-item">
      <span class="stat-number" data-count="25000">0</span>
      <span class="stat-label">Products Sold</span>
    </div>
    <div class="stat-item">
      <span class="stat-number" data-count="95">0</span>
      <span class="stat-label">Success Rate</span>
    </div>
    <div class="stat-item">
      <span class="stat-number" data-count="50">0</span>
      <span class="stat-label">Cities Served</span>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features">
Why Choose AGRISTOP?
    <div class="features-grid">
      <div class="feature-card animate-on-scroll">
        <div class="feature-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <h3>Better Prices</h3>
        <p>Get fair market prices for your produce with our transparent pricing system and direct buyer connections.</p>
      </div>
      <div class="feature-card animate-on-scroll">
        <div class="feature-icon">
          <i class="fas fa-truck"></i>
        </div>
        <h3>Fast Delivery</h3>
        <p>Efficient logistics and supply chain management ensuring your products reach markets quickly and safely.</p>
      </div>
      <div class="feature-card animate-on-scroll">
        <div class="feature-icon">
          <i class="fas fa-hand-holding-usd"></i>
        </div>
        <h3>Secure Payments</h3>
        <p>Timely and secure payment processing with multiple payment options for your convenience.</p>
      </div>
      <div class="feature-card animate-on-scroll">
        <div class="feature-icon">
          <i class="fas fa-headset"></i>
        </div>
        <h3>24/7 Support</h3>
        <p>Round-the-clock customer support to help you with any queries or issues you may encounter.</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-content">
      <div class="footer-section">
<h3>About AGRISTOP</h3>
        <p>Transforming agriculture through technology and innovation. We connect farmers directly with markets for better prices and sustainable growth.</p>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
      </div>
      <div class="footer-section">
        <h3>Quick Links</h3>
        <ul style="list-style: none; padding: 0;">
          <li><a href="index.php" style="color: #fff; text-decoration: none; opacity: 0.8; transition: var(--transition);">Home</a></li>
          <li><a href="about.php" style="color: #fff; text-decoration: none; opacity: 0.8; transition: var(--transition);">About Us</a></li>
          <li><a href="contact.php" style="color: #fff; text-decoration: none; opacity: 0.8; transition: var(--transition);">Contact</a></li>
          <li><a href="../auth/farmer_login.php" style="color: #fff; text-decoration: none; opacity: 0.8; transition: var(--transition);">Farmer Login</a></li>
        </ul>
      </div>
      <div class="footer-section">
        <h3>Contact Info</h3>
        <p><i class="fas fa-map-marker-alt"></i> 123 Farm Street, Agriland, Hosadurga-577527</p>
        <p><i class="fas fa-phone"></i> +91 9902650084</p>
        <p><i class="fas fa-envelope"></i> info@agristop.com</p>
      </div>
    </div>
    <div class="footer-bottom">
<p>&copy; 2026 AGRISTOP. All rights reserved. | Empowering Farmers, Nourishing Nations</p>
    </div>
  </footer>

  <script>
    // Loading Animation
    window.addEventListener('load', function() {
      const loading = document.getElementById('loading');
      setTimeout(() => {
        loading.classList.add('hidden');
      }, 1000);
    });

    // Header Scroll Effect
    window.addEventListener('scroll', function() {
      const header = document.getElementById('header');
      if (window.scrollY > 100) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });

    // Mobile Menu Toggle
    document.getElementById('mobileMenu').addEventListener('click', function() {
      document.getElementById('navMenu').classList.toggle('active');
    });

    // Animate on Scroll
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

    // Animate Numbers
    function animateNumbers() {
      const counters = document.querySelectorAll('.stat-number');
      const speed = 200;

      counters.forEach(counter => {
        const target = +counter.getAttribute('data-count');
        const count = +counter.innerText;
        const increment = target / speed;

        if (count < target) {
          counter.innerText = Math.ceil(count + increment);
          setTimeout(animateNumbers, 1);
        } else {
          counter.innerText = target;
        }
      });
    }

    // Initialize animations
    window.addEventListener('scroll', animateOnScroll);
    window.addEventListener('load', animateOnScroll);
    
    // Start number animation when stats section is in view
    const statsSection = document.querySelector('.stats');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateNumbers();
          observer.unobserve(entry.target);
        }
      });
    });

    observer.observe(statsSection);

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });

    // Parallax Effect
    window.addEventListener('scroll', function() {
      const scrolled = window.pageYOffset;
      const hero = document.querySelector('.hero');
      hero.style.transform = `translateY(${scrolled * 0.5}px)`;
    });

    // Typing Effect for Hero Text
    function typeWriter(element, text, speed = 50) {
      let i = 0;
      element.innerHTML = '';
      
      function typing() {
        if (i < text.length) {
          element.innerHTML += text.charAt(i);
          i++;
          setTimeout(typing, speed);
        }
      }
      typing();
    }

    // Initialize typing effect
    const heroTitle = document.querySelector('.hero-content h2');
    const originalText = heroTitle.textContent;
    typeWriter(heroTitle, originalText);
  </script>
</body>
</html>