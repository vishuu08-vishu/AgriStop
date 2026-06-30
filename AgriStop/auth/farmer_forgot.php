<?php
include '../config/config.php';
include '../includes/functions.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitizeInput($_POST['email']);
    
    if (empty($email)) {
        $error = 'Please enter your email address';
    } else {
        $stmt = $pdo->prepare("SELECT id, name FROM farmers WHERE email = ?");
        $stmt->execute([$email]);
        $farmer = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($farmer) {
            // In a real application, you would generate a reset token and send an email
            // For this example, we'll just show a success message
            $message = "Password reset instructions have been sent to your email.";
        } else {
            $error = 'No account found with that email address';
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="container">
    <section class="auth-section">
        <h1>Forgot Password</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Reset Password</button>
        </form>
        
        <p><a href="farmer_login.php">Back to Login</a></p>
    </section>
</div>

<?php include '../includes/footer.php'; ?>