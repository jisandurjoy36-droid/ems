<?php
require_once 'includes/init.php';

// Fetch all active services
$services = $db->fetchAll(
    "SELECT * FROM services 
     WHERE is_active = 1 
     ORDER BY display_order ASC, name ASC"
);

// Fetch event categories for filtering
$eventCategories = $db->fetchAll(
    "SELECT * FROM event_categories 
     WHERE is_active = 1 
     ORDER BY display_order ASC"
);

$pageTitle = 'Our Services';
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1>Our Services</h1>
            <nav class="breadcrumb">
                <a href="<?php echo APP_URL; ?>">Home</a>
                <span>/</span>
                <span>Services</span>
            </nav>
        </div>
    </div>
</section>

<!-- Services Intro -->
<section class="services-intro section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">What We Offer</span>
            <h2 class="section-title">Comprehensive Event Services</h2>
            <p class="section-description">From planning to execution, we provide end-to-end event management services tailored to your needs</p>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="services-grid-section section-padding-bottom">
    <div class="container">
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
                <div class="service-card">
                    <div class="service-icon">
                        <?php if (!empty($service['icon'])): ?>
                            <i class="<?php echo $service['icon']; ?>"></i>
                        <?php else: ?>
                            <i class="fas fa-concierge-bell"></i>
                        <?php endif; ?>
                    </div>
                    <div class="service-content">
                        <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                        <p><?php echo htmlspecialchars($service['short_description'] ?? $service['description']); ?></p>
                        <?php if (!empty($service['base_price'])): ?>
                            <div class="service-price">
                                Starting from <?php echo formatCurrency($service['base_price']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Event Categories -->
<section class="event-categories-section section-padding bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Event Types</span>
            <h2 class="section-title">Events We Specialize In</h2>
            <p class="section-description">Professional management for all types of celebrations and gatherings</p>
        </div>
        
        <div class="categories-grid">
            <?php foreach ($eventCategories as $category): ?>
                <div class="category-card">
                    <div class="category-icon">
                        <i class="<?php echo $category['icon'] ?? 'fas fa-star'; ?>"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo truncateText($category['description'] ?? '', 80); ?></p>
                    <a href="<?php echo APP_URL; ?>/packages.php?category=<?php echo $category['slug']; ?>" class="category-link">
                        View Packages <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="process-section section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Our Process</span>
            <h2 class="section-title">How We Work</h2>
            <p class="section-description">Simple and transparent process from booking to execution</p>
        </div>
        
        <div class="process-steps">
            <div class="process-step">
                <div class="step-number">1</div>
                <div class="step-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <h3>Consultation</h3>
                <p>We discuss your vision, requirements, and budget to understand your needs</p>
            </div>
            
            <div class="process-step">
                <div class="step-number">2</div>
                <div class="step-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h3>Planning</h3>
                <p>Our team creates a detailed plan with creative concepts and timelines</p>
            </div>
            
            <div class="process-step">
                <div class="step-number">3</div>
                <div class="step-icon">
                    <i class="fas fa-file-contract"></i>
                </div>
                <h3>Booking</h3>
                <p>Finalize the package, sign the agreement, and make the advance payment</p>
            </div>
            
            <div class="process-step">
                <div class="step-number">4</div>
                <div class="step-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3>Preparation</h3>
                <p>We coordinate all vendors and prepare everything for your big day</p>
            </div>
            
            <div class="process-step">
                <div class="step-number">5</div>
                <div class="step-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3>Execution</h3>
                <p>Our team ensures flawless execution of your event from start to finish</p>
            </div>
            
            <div class="process-step">
                <div class="step-number">6</div>
                <div class="step-icon">
                    <i class="fas fa-smile"></i>
                </div>
                <h3>Celebration</h3>
                <p>Enjoy your perfect event while we handle all the details</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section section-padding bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Why Choose Our Services</span>
            <h2 class="section-title">What Sets Us Apart</h2>
        </div>
        
        <div class="features-grid-alt">
            <div class="feature-item-alt">
                <div class="feature-icon-alt">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="feature-content-alt">
                    <h4>Professional Team</h4>
                    <p>Experienced professionals dedicated to making your event perfect</p>
                </div>
            </div>
            
            <div class="feature-item-alt">
                <div class="feature-icon-alt">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="feature-content-alt">
                    <h4>Quality Assurance</h4>
                    <p>We maintain the highest standards in all our services</p>
                </div>
            </div>
            
            <div class="feature-item-alt">
                <div class="feature-icon-alt">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="feature-content-alt">
                    <h4>Timely Delivery</h4>
                    <p>Always on time, every time - we respect your schedule</p>
                </div>
            </div>
            
            <div class="feature-item-alt">
                <div class="feature-icon-alt">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div class="feature-content-alt">
                    <h4>Transparent Pricing</h4>
                    <p>No hidden costs - clear and competitive pricing</p>
                </div>
            </div>
            
            <div class="feature-item-alt">
                <div class="feature-icon-alt">
                    <i class="fas fa-paint-brush"></i>
                </div>
                <div class="feature-content-alt">
                    <h4>Creative Design</h4>
                    <p>Innovative and unique designs tailored to your style</p>
                </div>
            </div>
            
            <div class="feature-item-alt">
                <div class="feature-icon-alt">
                    <i class="fas fa-headset"></i>
                </div>
                <div class="feature-content-alt">
                    <h4>24/7 Support</h4>
                    <p>Round-the-clock support for all your queries</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section section-padding bg-gradient">
    <div class="container">
        <div class="cta-content text-center text-white">
            <h2>Ready to Book Our Services?</h2>
            <p>Get in touch with us today and let's create something amazing together!</p>
            <div class="cta-buttons">
                <a href="<?php echo APP_URL; ?>/packages.php" class="btn btn-light btn-lg">
                    <i class="fas fa-box"></i> View Packages
                </a>
                <a href="<?php echo APP_URL; ?>/contact.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-phone"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
