<?php
include '../config/config.php';
include '../includes/functions.php';

// Redirect if already logged in
if (isFarmerLoggedIn()) {
    header("Location: ../farmer/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = sanitizeInput($_POST['password']);
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM farmers WHERE email = ?");
        $stmt->execute([$email]);
        $farmer = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($farmer && password_verify($password, $farmer['password'])) {
            $_SESSION['farmer_id'] = $farmer['id'];
            $_SESSION['farmer_name'] = $farmer['name'];
            $_SESSION['farmer_email'] = $farmer['email'];
            
            header("Location: ../farmer/dashboard.php");
            exit();
        } else {
            $error = 'Invalid email or password';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Login - AgriStop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #f1f6f1ff;
            --primary-dark: #e7eee7ff;
            --primary-light: #dde9deff;
            --accent-color: #FF9800;
            --accent-dark: #F57C00;
            --gradient-primary: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            --gradient-accent: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
            --white: #ffffff;
            --white-95: rgba(255, 255, 255, 0.95);
            --white-90: rgba(255, 255, 255, 0.9);
            --white-80: rgba(255, 255, 255, 0.8);
            --white-70: rgba(255, 255, 255, 0.7);
            --white-60: rgba(255, 255, 255, 0.6);
            --white-50: rgba(255, 255, 255, 0.5);
            --white-30: rgba(255, 255, 255, 0.3);
            --white-20: rgba(255, 255, 255, 0.2);
            --white-10: rgba(255, 255, 255, 0.1);
            --dark-green: #e6ece6ff;
            --error-color: #ff4444;
            --success-color: #d9e6dfff;
            --border-radius: 16px;
            --border-radius-sm: 12px;
            --border-radius-lg: 24px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 60px rgba(0, 0, 0, 0.2);
            --shadow-xl: 0 25px 80px rgba(0, 0, 0, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            background: 
                linear-gradient(135deg, rgba(76, 175, 80, 0.15) 0%, rgba(255, 152, 0, 0.1) 100%),
                url('../assets/farm-background.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Header Styles */
        .header {
            background: var(--white-95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--white-30);
            padding: 16px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--dark-green);
            font-weight: 700;
            font-size: 24px;
        }

        .header-logo-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .nav-links {
            display: flex;
            gap: 32px;
            align-items: center;
        }

        .nav-links a {
            color: var(--dark-green);
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            transition: var(--transition);
            padding: 8px 16px;
            border-radius: var(--border-radius-sm);
        }

        .nav-links a:hover {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
        }

        /* Animated background elements */
        .bg-blur {
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, var(--white-10) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: float 20s linear infinite;
            z-index: -1;
        }

        .bubble {
            position: absolute;
            border-radius: 50%;
            background: var(--white-10);
            animation: float 6s ease-in-out infinite;
            z-index: -1;
        }

        .bubble:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .bubble:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }

        .bubble:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        .container {
            width: 100%;
            max-width: 440px;
            position: relative;
        }

        .login-card {
            background: var(--white-150);
            backdrop-filter: blur(100px);
            -webkit-backdrop-filter: blur(40px);
            border: 1px solid var(--white-30);
            border-radius: var(--border-radius-lg);
            padding: 48px 40px;
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--gradient-primary);
            border-radius: var(--border-radius-lg) var(--border-radius-lg) 0 0;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            margin-bottom: 0px;
        }

        .logo-icon {
            width: 56px;
            height: 56px;
            background: var(--gradient-primary);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
        }

        .logo-text {
            font-size: 32px;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
            padding:0px;
            margin-bottom:0;
        }

        .logo-tagline {
            font-size: 15px;
            color: var(--dark-green);
            font-weight: 500;
            opacity: 0.8;
        }

        .login-title {
            text-align: center;
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 0px;
        }

        .alert {
            padding: 18px 20px;
            border-radius: var(--border-radius-sm);
            margin-bottom: 28px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.4s ease;
            background: rgba(255, 68, 68, 0.08);
            border: 1px solid rgba(255, 68, 68, 0.2);
            color: var(--error-color);
        }

        .alert i {
            font-size: 20px;
            flex-shrink: 0;
        }

        .form-group {
            margin-bottom: 28px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: var(--dark-green);
            font-weight: 600;
            font-size: 15px;
            letter-spacing: 0.3px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            padding: 18px 52px 18px 20px;
            background: var(--white);
            border: 2px solid #e8f5e8;
            border-radius: var(--border-radius-sm);
            color: var(--dark-green);
            font-size: 16px;
            transition: var(--transition);
            outline: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .input-wrapper input::placeholder {
            color: #90a4ae;
        }

        .input-wrapper input:focus {
            border-color: var(--primary-color);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.15);
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #90a4ae;
            font-size: 20px;
            transition: var(--transition);
        }

        .input-wrapper input:focus + .input-icon {
            color: var(--primary-color);
        }

        .password-toggle {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #90a4ae;
            cursor: pointer;
            transition: var(--transition);
            font-size: 20px;
            padding: 4px;
            z-index: 2;
        }

        .password-toggle:hover {
            color: var(--primary-color);
            transform: translateY(-50%) scale(1.1);
        }

        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .remember-me input {
            width: 20px;
            height: 20px;
            accent-color: var(--primary-color);
            cursor: pointer;
        }

        .remember-me label {
            color: var(--dark-green);
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            margin: 0;
        }

        .forgot-link {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            transition: var(--transition);
        }

        .forgot-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 20px;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: var(--border-radius-sm);
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.3);
        }

        .login-btn:hover {
            background: var(--gradient-primary);
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(76, 175, 80, 0.4);
        }

        .login-btn:active {
            transform: translateY(-1px);
        }

        .login-btn-loading {
            pointer-events: none;
        }

        .login-btn-loading .btn-text {
            opacity: 0;
        }

        .login-btn-loading::after {
            content: '';
            position: absolute;
            width: 26px;
            height: 26px;
            top: 50%;
            left: 50%;
            margin-left: -13px;
            margin-top: -13px;
            border: 3px solid transparent;
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .divider {
            text-align: center;
            position: relative;
            margin: 32px 0;
            color: #90a4ae;
            font-size: 15px;
            font-weight: 500;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e0e0e0;
            z-index: 1;
        }

        .divider span {
            background: var(--white);
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .social-login {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 36px;
        }

        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px;
            background: var(--white);
            border: 2px solid #e8f5e8;
            border-radius: var(--border-radius-sm);
            color: var(--dark-green);
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            transition: var(--transition);
            box-shadow: 0 2px 8px rgba(237, 234, 234, 0.01);
        }

        .social-btn:hover {
            background: #08080878;
            border-color: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .social-btn i {
            font-size: 20px;
        }

        .social-btn.google i {
            color: #DB4437;
        }

        .social-btn.facebook i {
            color: #4267B2;
        }

        .signup-link {
            text-align: center;
            color: var(--dark-green);
            font-size: 16px;
            font-weight: 500;
        }

        .signup-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 700;
            transition: var(--transition);
            margin-left: 8px;
        }

        .signup-link a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Footer Styles */
        .footer {
            background: var(--dark-green);
            color: var(--white);
            padding: 30px 0;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            text-align: center;
        }

        .footer-content {
            display: flex;
            flex-direction: column;
            gap: 16px;
            align-items: center;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--white);
            text-decoration: none;
            font-weight: 700;
            font-size: 20px;
        }

        .footer-links {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .footer-links a {
            color: var(--white-80);
            text-decoration: none;
            font-size: 14px;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--white);
        }

        .footer-copyright {
            color: var(--white-70);
            font-size: 14px;
            margin-top: 8px;
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 16px;
            }
            
            .nav-links {
                gap: 20px;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 40px 28px;
                margin: 10px;
            }
            
            .social-login {
                grid-template-columns: 1fr;
            }
            
            .options-row {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }
            
            .footer-links {
                flex-direction: column;
                gap: 12px;
            }
        }

        @media (max-width: 360px) {
            .login-card {
                padding: 32px 24px;
            }
            
            .logo {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <!-- Main Content -->
    <main class="main-content">
        <!-- Background Elements -->
        <div class="bg-blur"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>

        <div class="container">
            <div class="login-card">
                <!-- Logo Section -->
                <div class="logo-section">
                    <a href="../index.php" class="logo">
                        <div class="logo-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div class="logo-text">AgriStop</div>
                    </a>
                </div>
                <h2 class="login-title">Farmer Login</h2>
                <?php if ($error): ?>
                    <div class="alert">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="loginForm">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-wrapper">
                            <input type="email" id="email" name="email" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                   required 
                                   placeholder="username@gmail.com">
                            <i class="fas fa-envelope input-icon"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <input type="password" id="password" name="password" 
                                   required 
                                   placeholder="Enter your password">
                            <button type="button" class="password-toggle" id="passwordToggle" aria-label="Toggle password visibility">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="options-row">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Remember me</label>
                        </div>
                        <a href="farmer_forgot.php" class="forgot-link">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="login-btn" id="loginBtn">
                        <span class="btn-text">Sign in</span>
                    </button>
                </form>
                
                <div class="signup-link">
                    Don't have an account? 
                    <a href="farmer_register.php">Register</a>
                </div>
            </div>
        </div>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginForm = document.getElementById('loginForm');
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');
        const loginBtn = document.getElementById('loginBtn');
        const emailInput = document.getElementById('email');
        
        // Password visibility toggle
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            this.style.transform = 'translateY(-50%) scale(1.2)';
            setTimeout(() => {
                this.style.transform = 'translateY(-50%) scale(1)';
            }, 200);
            
            if (type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
        
        // Form submission with loading state
        loginForm.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validate email
            if (!isValidEmail(emailInput.value)) {
                emailInput.style.borderColor = 'var(--error-color)';
                isValid = false;
            } else {
                emailInput.style.borderColor = '';
            }
            
            // Validate password
            if (passwordInput.value.length < 6) {
                passwordInput.style.borderColor = 'var(--error-color)';
                isValid = false;
            } else {
                passwordInput.style.borderColor = '';
            }
            
            if (!isValid) {
                e.preventDefault();
                loginForm.classList.add('shake');
                setTimeout(() => loginForm.classList.remove('shake'), 500);
            } else {
                loginBtn.classList.add('login-btn-loading');
                loginBtn.disabled = true;
            }
        });
        
        // Real-time validation
        emailInput.addEventListener('input', function() {
            if (this.value && isValidEmail(this.value)) {
                this.style.borderColor = 'var(--primary-color)';
            }
        });
        
        passwordInput.addEventListener('input', function() {
            if (this.value && this.value.length >= 6) {
                this.style.borderColor = 'var(--primary-color)';
            }
        });
        
        function isValidEmail(email) {
            const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            return re.test(String(email).toLowerCase());
        }
        
        // Add shake animation CSS
        const style = document.createElement('style');
        style.textContent = `
            .shake {
                animation: shake 0.5s ease;
            }
            
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);
    });
    </script>
</body>
</html>
<?php include '../includes/footer.php'; ?>