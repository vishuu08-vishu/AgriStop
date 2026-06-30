<?php
include '../config/config.php';
include '../includes/functions.php';

// Redirect if already logged in
if (isFarmerLoggedIn()) {
    header("Location: ../farmer/dashboard.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $password = sanitizeInput($_POST['password']);
    $confirm_password = sanitizeInput($_POST['confirm_password']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM farmers WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = 'Email already registered';
        } else {
            // Hash password and insert farmer
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO farmers (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$name, $email, $hashed_password, $phone, $address])) {
                $success = 'Registration successful. You can now login.';
                // Clear form fields
                $_POST = array();
            } else {
                $error = 'Registration failed. Please try again.';
            }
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
    <title>Farmer Registration - AgriStop</title>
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
            background: var(--white-1);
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
            max-width: 500px;
            position: relative;
        }

        .register-card {
            background: var(--white-0);
            backdrop-filter: blur(40px);
            -webkit-backdrop-filter: blur(40px);
            border: 1px solid var(--white-30);
            border-radius: var(--border-radius-lg);
            padding: 48px 40px;
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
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
            margin-bottom: 32px;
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
            padding: 0px;
            margin-bottom: 0;
        }

        .logo-tagline {
            font-size: 15px;
            color: var(--dark-green);
            font-weight: 500;
            opacity: 0.8;
        }

        .register-title {
            text-align: center;
            color: var(--dark-green);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 32px;
            letter-spacing: -0.5px;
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
            border: 1px solid;
        }

        .alert-error {
            background: rgba(255, 68, 68, 0.08);
            border-color: rgba(255, 68, 68, 0.2);
            color: var(--error-color);
        }

        .alert-success {
            background: rgba(76, 175, 80, 0.08);
            border-color: rgba(76, 175, 80, 0.2);
            color: var(--success-color);
        }

        .alert i {
            font-size: 20px;
            flex-shrink: 0;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark-green);
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.3px;
        }

        .required::after {
            content: ' *';
            color: var(--error-color);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input,
        .input-wrapper textarea {
            width: 100%;
            padding: 16px 52px 16px 16px;
            background: var(--white);
            border: 2px solid #e8f5e8;
            border-radius: var(--border-radius-sm);
            color: var(--dark-green);
            font-size: 16px;
            transition: var(--transition);
            outline: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            font-family: inherit;
        }

        .input-wrapper textarea {
            resize: vertical;
            min-height: 100px;
            padding: 16px;
        }

        .input-wrapper input::placeholder,
        .input-wrapper textarea::placeholder {
            color: #90a4ae;
        }

        .input-wrapper input:focus,
        .input-wrapper textarea:focus {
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
            font-size: 18px;
            transition: var(--transition);
        }

        .input-wrapper input:focus + .input-icon,
        .input-wrapper textarea:focus + .input-icon {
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
            font-size: 18px;
            padding: 4px;
            z-index: 2;
        }

        .password-toggle:hover {
            color: var(--primary-color);
            transform: translateY(-50%) scale(1.1);
        }

        .password-strength {
            margin-top: 8px;
            height: 4px;
            border-radius: 2px;
            background: #e0e0e0;
            overflow: hidden;
            position: relative;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: var(--transition);
            border-radius: 2px;
        }

        .strength-weak { background: var(--error-color); width: 33%; }
        .strength-medium { background: #FFC107; width: 66%; }
        .strength-strong { background: #18cb36ff; width: 100%; }

        .password-strength-text {
            font-size: 12px;
            margin-top: 4px;
            color: #3e5c6bff;
            font-weight: 500;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .register-btn {
            width: 100%;
            padding: 18px;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: var(--border-radius-sm);
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            margin: 24px 0;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.3);
        }

        .register-btn:hover {
            background: var(--gradient-primary);
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(76, 175, 80, 0.4);
        }

        .register-btn:active {
            transform: translateY(-1px);
        }

        .register-btn-loading {
            pointer-events: none;
        }

        .register-btn-loading .btn-text {
            opacity: 0;
        }

        .register-btn-loading::after {
            content: '';
            position: absolute;
            width: 24px;
            height: 24px;
            top: 50%;
            left: 50%;
            margin-left: -12px;
            margin-top: -12px;
            border: 3px solid transparent;
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .login-link {
            text-align: center;
            color: var(--dark-green);
            font-size: 16px;
            font-weight: 500;
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 700;
            transition: var(--transition);
            margin-left: 8px;
        }

        .login-link a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .field-error {
            color: var(--error-color);
            font-size: 12px;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
            animation: fadeIn 0.3s ease;
        }

        .field-error i {
            font-size: 12px;
        }

        .input-success {
            border-color: var(--success-color) !important;
        }

        .input-error {
            border-color: var(--error-color) !important;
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
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 40px 28px;
                margin: 10px;
            }
            
            .footer-links {
                flex-direction: column;
                gap: 12px;
            }
        }

        @media (max-width: 360px) {
            .register-card {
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
            <div class="register-card">
                <!-- Logo Section -->
                <div class="logo-section">
                    <a href="../index.php" class="logo">
                        <div class="logo-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div class="logo-text">AgriStop</div>
                    </a>
                </div>

                <h2 class="register-title">Create Account</h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $success; ?></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="registerForm">
                    <div class="form-group">
                        <label for="name" class="required">Full Name</label>
                        <div class="input-wrapper">
                            <input type="text" id="name" name="name" 
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                                   required 
                                   placeholder="Enter your full name">
                            <i class="fas fa-user input-icon"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="required">Email Address</label>
                        <div class="input-wrapper">
                            <input type="email" id="email" name="email" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                   required 
                                   placeholder="username@gmail.com">
                            <i class="fas fa-envelope input-icon"></i>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password" class="required">Password</label>
                            <div class="input-wrapper">
                                <input type="password" id="password" name="password" 
                                       required 
                                       placeholder="Create password"
                                       minlength="6">
                                <button type="button" class="password-toggle" id="passwordToggle" aria-label="Toggle password visibility">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength">
                                <div class="password-strength-bar" id="passwordStrengthBar"></div>
                            </div>
                            <div class="password-strength-text" id="passwordStrengthText">Password strength</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password" class="required">Confirm Password</label>
                            <div class="input-wrapper">
                                <input type="password" id="confirm_password" name="confirm_password" 
                                       required 
                                       placeholder="Confirm password"
                                       minlength="6">
                                <button type="button" class="password-toggle" id="confirmPasswordToggle" aria-label="Toggle password visibility">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="field-error" id="passwordMatchError" style="display: none;">
                                <i class="fas fa-exclamation-circle"></i> Passwords do not match
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <div class="input-wrapper">
                            <input type="text" id="phone" name="phone" 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                                   placeholder="Enter your phone number">
                            <i class="fas fa-phone input-icon"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Farm Address</label>
                        <div class="input-wrapper">
                            <textarea id="address" name="address" 
                                      placeholder="Enter your farm address"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                            <i class="fas fa-map-marker-alt input-icon"></i>
                        </div>
                    </div>
                    
                    <button type="submit" class="register-btn" id="registerBtn">
                        <span class="btn-text">Create Account</span>
                    </button>
                </form>
                
                <div class="login-link">
                    Already have an account? 
                    <a href="farmer_login.php">Login here</a>
                </div>
            </div>
        </div>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const registerForm = document.getElementById('registerForm');
        const passwordToggle = document.getElementById('passwordToggle');
        const confirmPasswordToggle = document.getElementById('confirmPasswordToggle');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const registerBtn = document.getElementById('registerBtn');
        const passwordStrengthBar = document.getElementById('passwordStrengthBar');
        const passwordStrengthText = document.getElementById('passwordStrengthText');
        const passwordMatchError = document.getElementById('passwordMatchError');
        
        // Password visibility toggle
        [passwordToggle, confirmPasswordToggle].forEach((toggle, index) => {
            toggle.addEventListener('click', function() {
                const input = index === 0 ? passwordInput : confirmPasswordInput;
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                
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
        });
        
        // Password strength indicator
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let text = 'Password strength';
            
            if (password.length >= 6) strength += 1;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 1;
            if (password.match(/\d/)) strength += 1;
            if (password.match(/[^a-zA-Z\d]/)) strength += 1;
            
            // Update strength bar and text
            passwordStrengthBar.className = 'password-strength-bar';
            if (password.length === 0) {
                passwordStrengthBar.style.width = '0%';
                passwordStrengthText.textContent = 'Password strength';
                passwordStrengthText.style.color = '#90a4ae';
            } else if (strength <= 1) {
                passwordStrengthBar.classList.add('strength-weak');
                passwordStrengthText.textContent = 'Weak password';
                passwordStrengthText.style.color = 'var(--error-color)';
            } else if (strength <= 2) {
                passwordStrengthBar.classList.add('strength-medium');
                passwordStrengthText.textContent = 'Medium strength';
                passwordStrengthText.style.color = '#FFC107';
            } else {
                passwordStrengthBar.classList.add('strength-strong');
                passwordStrengthText.textContent = 'Strong password';
                passwordStrengthText.style.color = 'var(--success-color)';
            }
            
            // Check password match
            checkPasswordMatch();
        });
        
        // Confirm password validation
        confirmPasswordInput.addEventListener('input', checkPasswordMatch);
        
        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            
            if (confirmPassword.length > 0 && password !== confirmPassword) {
                confirmPasswordInput.classList.add('input-error');
                confirmPasswordInput.classList.remove('input-success');
                passwordMatchError.style.display = 'flex';
            } else if (confirmPassword.length > 0) {
                confirmPasswordInput.classList.remove('input-error');
                confirmPasswordInput.classList.add('input-success');
                passwordMatchError.style.display = 'none';
            } else {
                confirmPasswordInput.classList.remove('input-error', 'input-success');
                passwordMatchError.style.display = 'none';
            }
        }
        
        // Form submission with enhanced validation
        registerForm.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validate all required fields
            const requiredFields = registerForm.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    showFieldError(field, 'This field is required');
                    isValid = false;
                } else {
                    removeFieldError(field);
                    field.classList.add('input-success');
                }
            });
            
            // Validate email
            const emailInput = document.getElementById('email');
            if (emailInput.value && !isValidEmail(emailInput.value)) {
                showFieldError(emailInput, 'Please enter a valid email address');
                isValid = false;
            }
            
            // Validate password match
            if (passwordInput.value !== confirmPasswordInput.value) {
                showFieldError(confirmPasswordInput, 'Passwords do not match');
                isValid = false;
            }
            
            // Validate password length
            if (passwordInput.value && passwordInput.value.length < 6) {
                showFieldError(passwordInput, 'Password must be at least 6 characters');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                registerForm.classList.add('shake');
                setTimeout(() => registerForm.classList.remove('shake'), 500);
            } else {
                registerBtn.classList.add('register-btn-loading');
                registerBtn.disabled = true;
            }
        });
        
        // Real-time validation
        const inputs = registerForm.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.classList.add('input-error');
                    this.classList.remove('input-success');
                } else if (this.value.trim()) {
                    this.classList.remove('input-error');
                    this.classList.add('input-success');
                }
            });
        });
        
        // Utility functions
        function isValidEmail(email) {
            const re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            return re.test(String(email).toLowerCase());
        }
        
        function showFieldError(input, message) {
            removeFieldError(input);
            input.classList.add('input-error');
            input.classList.remove('input-success');
            
            const errorEl = document.createElement('div');
            errorEl.className = 'field-error';
            errorEl.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
            input.parentNode.appendChild(errorEl);
        }
        
        function removeFieldError(input) {
            const existingError = input.parentNode.querySelector('.field-error');
            if (existingError && !existingError.id) {
                existingError.remove();
            }
            input.classList.remove('input-error');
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