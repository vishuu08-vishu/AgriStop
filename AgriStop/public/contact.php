stop.com<?php
include '../config/config.php';
include '../includes/functions.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $subject = sanitizeInput($_POST['subject']);
    $message_content = sanitizeInput($_POST['message']);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } else {
        // In a real application, you would save this to a database or send an email
        // For demo purposes, we'll just show a success message
        
        // Log contact form submission
        $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message_content, $_SERVER['REMOTE_ADDR']]);
        
        $message = "Thank you for contacting us, $name! We've received your message and will get back to you within 24 hours.";
        
        // Clear form
        $_POST = [];
    }
}
?>

<?php include '../includes/header.php'; ?>

<style>
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.contact-section h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 30px;
    font-size: 2.5rem;
}

/* Alert Styles */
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

/* Contact Layout */
.contact-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    margin-bottom: 40px;
}

.contact-form-card,
.contact-info-card {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.contact-form-card h2,
.contact-info-card h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    font-size: 1.5rem;
    border-bottom: 2px solid #e8f5e8;
    padding-bottom: 10px;
}

/* Form Styles */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    border-color: #2e7d32;
    outline: none;
    box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.required-field::after {
    content: " *";
    color: #f44336;
}

.character-count {
    text-align: right;
    font-size: 0.85rem;
    color: #666;
    margin-top: 5px;
}

/* Button Styles */
.btn {
    display: inline-block;
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    font-size: 1rem;
}

.btn-primary {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #1b5e20, #2e7d32);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(46, 125, 50, 0.4);
}

.btn-primary:disabled {
    background: #cccccc;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* Contact Info Styles */
.contact-info-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 25px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #2e7d32;
    transition: all 0.3s ease;
}

.contact-info-item:hover {
    background: #e8f5e8;
    transform: translateX(5px);
}

.contact-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.contact-details h3 {
    margin: 0 0 5px 0;
    color: #2e7d32;
    font-size: 1.1rem;
}

.contact-details p {
    margin: 0;
    color: #666;
    line-height: 1.5;
}

/* Business Hours */
.business-hours {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-top: 20px;
}

.business-hours h3 {
    color: #2e7d32;
    margin-bottom: 15px;
}

.hours-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.hours-list li {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #e9ecef;
}

.hours-list li:last-child {
    border-bottom: none;
}

/* FAQ Section */
.faq-section {
    background: white;
    border-radius: 10px;
    padding: 30px;
    margin-top: 40px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.faq-section h2 {
    color: #2e7d32;
    margin-bottom: 20px;
    text-align: center;
    font-size: 1.8rem;
}

.faq-item {
    margin-bottom: 15px;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
}

.faq-question {
    padding: 15px 20px;
    background: #f8f9fa;
    border: none;
    width: 100%;
    text-align: left;
    font-weight: 600;
    color: #333;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
}

.faq-question:hover {
    background: #e8f5e8;
}

.faq-question::after {
    content: '+';
    font-size: 1.2rem;
    font-weight: bold;
    color: #2e7d32;
}

.faq-question.active::after {
    content: '-';
}

.faq-answer {
    padding: 0 20px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-answer.show {
    padding: 15px 20px;
    max-height: 200px;
}

/* Map Section */
.map-section {
    margin-top: 40px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.map-placeholder {
    background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #2e7d32;
    font-size: 1.1rem;
    font-weight: 600;
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        padding: 15px;
    }
    
    .contact-layout {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .contact-form-card,
    .contact-info-card {
        padding: 20px;
    }
    
    .contact-section h1 {
        font-size: 2rem;
    }
}

@media (max-width: 480px) {
    .contact-section h1 {
        font-size: 1.8rem;
    }
    
    .contact-info-item {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
    
    .contact-icon {
        align-self: center;
    }
}

/* Loading Animation */
.loading {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid #ffffff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 1s ease-in-out infinite;
    margin-right: 10px;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Success Animation */
.success-animation {
    text-align: center;
    padding: 20px;
}

.success-icon {
    font-size: 4rem;
    color: #4caf50;
    margin-bottom: 15px;
    animation: bounce 1s ease-in-out;
}

@keyframes bounce {
    0%, 20%, 60%, 100% { transform: translateY(0); }
    40% { transform: translateY(-10px); }
    80% { transform: translateY(-5px); }
}
</style>

<div class="container">
    <section class="contact-section">
        <h1>Contact Us</h1>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <div class="success-animation">
                    <div class="success-icon">✅</div>
                    <h3 style="color: #2e7d32; margin-bottom: 10px;">Message Sent Successfully!</h3>
                    <p style="margin: 0;"><?php echo $message; ?></p>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="contact-layout">
            <!-- Contact Form -->
            <div class="contact-form-card">
                <h2>📧 Send us a Message</h2>
                <form method="POST" action="" id="contactForm">
                    <div class="form-group">
                        <label for="name" class="required-field">Full Name</label>
                        <input type="text" id="name" name="name" value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>" required maxlength="100">
                        <div class="character-count"><span id="nameCount">0</span>/100</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="required-field">Email Address</label>
                        <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="required-field">Subject</label>
                        <select id="subject" name="subject" required>
                            <option value="">Select a subject</option>
                            <option value="general" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'general') ? 'selected' : ''; ?>>General Inquiry</option>
                            <option value="product" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'product') ? 'selected' : ''; ?>>Product Information</option>
                            <option value="order" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'order') ? 'selected' : ''; ?>>Order Support</option>
                            <option value="technical" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'technical') ? 'selected' : ''; ?>>Technical Support</option>
                            <option value="partnership" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'partnership') ? 'selected' : ''; ?>>Partnership</option>
                            <option value="other" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="required-field">Your Message</label>
                        <textarea id="message" name="message" required maxlength="1000" placeholder="Please provide detailed information about your inquiry..."><?php echo isset($_POST['message']) ? $_POST['message'] : ''; ?></textarea>
                        <div class="character-count"><span id="messageCount">0</span>/1000</div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <span id="btnText">Send Message</span>
                        <div class="loading" id="loadingSpinner" style="display: none;"></div>
                    </button>
                </form>
            </div>
            
            <!-- Contact Information -->
            <div class="contact-info-card">
                <h2>📍 Get in Touch</h2>
                
                <div class="contact-info-item">
                    <div class="contact-icon">📧</div>
                    <div class="contact-details">
                        <h3>Email Us</h3>
<a href="mailto:info@agristop.com">info@agristop.com</a><br><a href="mailto:support@agristop.com">support@agristop.com</a>
                    </div>
                </div>
                
                <div class="contact-info-item">
                    <div class="contact-icon">📞</div>
                    <div class="contact-details">
                        <h3>Call Us</h3>
<p>+91 9902650084</p>
                        <br>
                    </div>
                </div>

                <div class="contact-info-item">
                    <div class="contact-icon">🏢</div>
                    <div class="contact-details">
                        <h3>Visit Us</h3>
<p>SJM Layout<br>Hosadurga, Chitradurga-577527</p>
                    </div>
                </div>
                
                <div class="business-hours">
                    <h3>🕒 Business Hours</h3>
                    <ul class="hours-list">
                        <li><span>Monday - Friday:</span> <span>9:00 AM - 6:00 PM</span></li>
                        <li><span>Saturday:</span> <span>10:00 AM - 4:00 PM</span></li>
                        <li><span>Sunday:</span> <span>Closed</span></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- FAQ Section -->
        <div class="faq-section">
            <h2>❓ Frequently Asked Questions</h2>
            
            <div class="faq-item">
                <button class="faq-question">What is your response time for inquiries?</button>
                <div class="faq-answer">
                    <p>We typically respond to all inquiries within 24 hours during business days. For urgent matters, please call our support line.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question">Do you offer technical support for your products?</button>
                <div class="faq-answer">
                    <p>Yes, we provide comprehensive technical support for all our agricultural products. Our team of experts is available to help you with any technical questions or issues.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question">Can I visit your physical location?</button>
                <div class="faq-answer">
                    <p>Absolutely! We welcome visitors to our office during business hours. Please call ahead to schedule an appointment for a detailed consultation.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question">Do you ship products internationally?</button>
                <div class="faq-answer">
                    <p>Currently, we ship within the India. For international shipping inquiries, please contact our partnership team for custom solutions.</p>
                </div>
            </div>
        </div>
        
        <!-- Map Section -->
        <div class="map-section">
            <div class="map-placeholder">
                🗺️ Interactive Map - Our Location
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counters
    const nameInput = document.getElementById('name');
    const nameCount = document.getElementById('nameCount');
    const messageInput = document.getElementById('message');
    const messageCount = document.getElementById('messageCount');
    
    nameInput.addEventListener('input', function() {
        nameCount.textContent = this.value.length;
    });
    
    messageInput.addEventListener('input', function() {
        messageCount.textContent = this.value.length;
    });
    
    // Initialize counts
    nameCount.textContent = nameInput.value.length;
    messageCount.textContent = messageInput.value.length;
    
    // FAQ functionality
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            const isActive = this.classList.contains('active');
            
            // Close all other FAQs
            faqQuestions.forEach(q => {
                q.classList.remove('active');
                q.nextElementSibling.classList.remove('show');
            });
            
            // Toggle current FAQ
            if (!isActive) {
                this.classList.add('active');
                answer.classList.add('show');
            }
        });
    });
    
    // Form submission with loading state
    const contactForm = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const loadingSpinner = document.getElementById('loadingSpinner');
    
    contactForm.addEventListener('submit', function(e) {
        // Basic validation
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const subject = document.getElementById('subject').value;
        const message = document.getElementById('message').value.trim();
        
        if (!name || !email || !subject || !message) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return;
        }
        
        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            e.preventDefault();
            alert('Please enter a valid email address.');
            return;
        }
        
        // Show loading state
        btnText.textContent = 'Sending...';
        loadingSpinner.style.display = 'inline-block';
        submitBtn.disabled = true;
        
        // In a real application, you might want to add AJAX submission here
        // For now, we'll let the form submit normally
    });
    
    // Auto-save form data to localStorage (optional)
    const formInputs = contactForm.querySelectorAll('input, textarea, select');
    formInputs.forEach(input => {
        // Load saved data
        const savedValue = localStorage.getItem(`contact_${input.name}`);
        if (savedValue && !<?php echo $message ? 'true' : 'false'; ?>) {
            input.value = savedValue;
        }
        
        // Save on input
        input.addEventListener('input', function() {
            localStorage.setItem(`contact_${this.name}`, this.value);
        });
    });
    
    // Clear saved data on successful submission
    <?php if ($message): ?>
        formInputs.forEach(input => {
            localStorage.removeItem(`contact_${input.name}`);
        });
    <?php endif; ?>
    
    // Add some interactive animations
    const contactItems = document.querySelectorAll('.contact-info-item');
    contactItems.forEach((item, index) => {
        item.style.animationDelay = `${index * 0.1}s`;
        item.style.opacity = '0';
        item.style.animation = `fadeInUp 0.6s ease-out ${index * 0.1}s forwards`;
    });
});

// Add CSS animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
</script>

<?php include '../includes/footer.php'; ?>