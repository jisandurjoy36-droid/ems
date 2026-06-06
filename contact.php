<?php
require_once 'includes/init.php';

$errors = [];
$success = false;
$formData = [];

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $formData = [
        'name' => sanitize($_POST['name'] ?? ''),
        'email' => sanitize($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'subject' => sanitize($_POST['subject'] ?? ''),
        'message' => sanitize($_POST['message'] ?? '')
    ];
    
    // Validate inputs
    if (empty($formData['name'])) {
        $errors['name'] = 'Name is required';
    }
    
    if (empty($formData['email'])) {
        $errors['email'] = 'Email is required';
    } elseif (!validateEmail($formData['email'])) {
        $errors['email'] = 'Invalid email format';
    }
    
    if (empty($formData['phone'])) {
        $errors['phone'] = 'Phone number is required';
    }
    
    if (empty($formData['subject'])) {
        $errors['subject'] = 'Subject is required';
    }
    
    if (empty($formData['message'])) {
        $errors['message'] = 'Message is required';
    } elseif (strlen($formData['message']) < 10) {
        $errors['message'] = 'Message must be at least 10 characters';
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        $inserted = $db->insert('contact_messages', [
            'name' => $formData['name'],
            'email' => $formData['email'],
            'phone' => $formData['phone'],
            'subject' => $formData['subject'],
            'message' => $formData['message'],
            'status' => 'new'
        ]);
        
        if ($inserted) {
            $success = true;
            $formData = []; // Clear form
            
            // Optional: Send email notification to admin
            // sendEmailNotification($formData);
        } else {
            $errors['submit'] = 'Failed to send message. Please try again.';
        }
    }
}

$pageTitle = 'Contact Us';
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1>Contact Us</h1>
            <nav class="breadcrumb">
                <a href="<?php echo APP_URL; ?>">Home</a>
                <span>/</span>
                <span>Contact</span>
            </nav>
        </div>
    </div>
</section>

<!-- Contact Info Section -->
<section class="contact-info-section section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Get In Touch</span>
            <h2 class="section-title">Contact Information</h2>
            <p class="section-description">Reach out to us through any of these channels</p>
        </div>
        
        <div class="contact-info-grid">
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Visit Us</h3>
                <p><?php echo BUSINESS_ADDRESS; ?></p>
            </div>
            
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3>Call Us</h3>
                <p><?php echo BUSINESS_PHONE; ?></p>
                <a href="tel:<?php echo str_replace([' ', '-'], '', BUSINESS_PHONE); ?>" class="contact-link">
                    Call Now
                </a>
            </div>
            
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email Us</h3>
                <p><?php echo BUSINESS_EMAIL; ?></p>
                <a href="mailto:<?php echo BUSINESS_EMAIL; ?>" class="contact-link">
                    Send Email
                </a>
            </div>
            
            <div class="contact-info-card">
                <div class="contact-icon">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h3>WhatsApp</h3>
                <p><?php echo BUSINESS_WHATSAPP; ?></p>
                <a href="https://wa.me/<?php echo str_replace([' ', '-', '+'], '', BUSINESS_WHATSAPP); ?>" 
                   target="_blank" 
                   class="contact-link">
                    Chat Now
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="contact-form-section section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="contact-form-intro">
                    <h2>Send Us a Message</h2>
                    <p>Have a question or want to discuss your event? Fill out the form and we'll get back to you as soon as possible.</p>
                    
                    <div class="working-hours">
                        <h4><i class="fas fa-clock"></i> Working Hours</h4>
                        <p>Saturday to Thursday: 10:00 AM - 8:00 PM</p>
                        <p>Friday: Closed</p>
                    </div>
                    
                    <div class="social-links-contact">
                        <h4><i class="fas fa-share-alt"></i> Follow Us</h4>
                        <div class="social-icons">
                            <a href="<?php echo FACEBOOK_URL; ?>" target="_blank">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <a href="<?php echo INSTAGRAM_URL; ?>" target="_blank">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="<?php echo YOUTUBE_URL; ?>" target="_blank">
                                <i class="fab fa-youtube"></i>
                            </a>
                            <a href="<?php echo TWITTER_URL; ?>" target="_blank">
                                <i class="fab fa-twitter"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="contact-form-card">
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            Thank you for contacting us! We'll get back to you soon.
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($errors['submit'])): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo $errors['submit']; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="contact-form">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                                value="<?php echo htmlspecialchars($formData['name'] ?? ''); ?>"
                                placeholder="Enter your full name"
                                required
                            >
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>"
                                    placeholder="your@email.com"
                                    required
                                >
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>"
                                    value="<?php echo htmlspecialchars($formData['phone'] ?? ''); ?>"
                                    placeholder="+880 1712-345678"
                                    required
                                >
                                <?php if (isset($errors['phone'])): ?>
                                    <div class="invalid-feedback"><?php echo $errors['phone']; ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input 
                                type="text" 
                                id="subject" 
                                name="subject" 
                                class="form-control <?php echo isset($errors['subject']) ? 'is-invalid' : ''; ?>"
                                value="<?php echo htmlspecialchars($formData['subject'] ?? ''); ?>"
                                placeholder="What is this about?"
                                required
                            >
                            <?php if (isset($errors['subject'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['subject']; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea 
                                id="message" 
                                name="message" 
                                class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : ''; ?>"
                                rows="5"
                                placeholder="Tell us about your event or inquiry..."
                                required
                            ><?php echo htmlspecialchars($formData['message'] ?? ''); ?></textarea>
                            <?php if (isset($errors['message'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['message']; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="map-container">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.9064934086244!2d90.37568931498187!3d23.750841984589347!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755bf5af34aa5c7%3A0x7d8c2f58e81b8c3f!2sDhanmondi%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1635764838437!5m2!1sen!2sbd" 
            width="100%" 
            height="450" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
