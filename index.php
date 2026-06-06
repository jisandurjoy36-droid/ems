<?php
require_once 'includes/init.php';

// Fetch featured packages
$featuredPackages = $db->fetchAll(
    "SELECT p.*, ec.name as category_name, ec.slug as category_slug 
     FROM packages p 
     JOIN event_categories ec ON p.event_category_id = ec.id 
     WHERE p.is_featured = 1 AND p.is_active = 1 
     ORDER BY p.display_order ASC 
     LIMIT 6"
);

// Fetch event categories
$eventCategories = $db->fetchAll(
    "SELECT * FROM event_categories 
     WHERE is_active = 1 
     ORDER BY display_order ASC 
     LIMIT 12"
);

// Fetch testimonials
$testimonials = $db->fetchAll(
    "SELECT * FROM testimonials 
     WHERE is_approved = 1 
     ORDER BY is_featured DESC, created_at DESC 
     LIMIT 6"
);

// Fetch statistics
$stats = [
    'total_events' => $db->count('bookings', 'status = :status', [':status' => 'completed']),
    'happy_clients' => $db->count('clients'),
    'active_packages' => $db->count('packages', 'is_active = 1'),
    'team_members' => $db->count('staff', 'status = :status', [':status' => 'active'])
];

$pageTitle = 'Home';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-slider">
        <div class="hero-slide active" style="background-image: url('<?php echo ASSETS_PATH; ?>/images/hero-1.jpg');">
            <div class="hero-overlay"></div>
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title animate-fade-in">Making Your Dreams Come True</h1>
                    <p class="hero-subtitle animate-fade-in-delay">Professional Event Management & Decoration Services</p>
                    <div class="hero-buttons animate-fade-in-delay-2">
                        <a href="<?php echo APP_URL; ?>/packages.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-box"></i> View Packages
                        </a>
                        <a href="<?php echo APP_URL; ?>/contact.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-phone"></i> Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section section-padding">
    <div class="container">
        <div class="row align-center">
            <div class="col-md-6">
                <div class="about-image">
                    <img src="<?php echo ASSETS_PATH; ?>/images/about-us.jpg" alt="About Shrabon Event Management" class="img-fluid rounded">
                    <div class="about-badge">
                        <div class="badge-content">
                            <h3><?php echo $stats['total_events']; ?>+</h3>
                            <p>Events Completed</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="section-header">
                    <span class="section-subtitle">About Us</span>
                    <h2 class="section-title">Welcome to Shrabon Decorator & Event Management</h2>
                </div>
                <div class="about-content">
                    <p>We are your premier destination for professional event planning and decoration services in Bangladesh. With years of experience and a passionate team, we transform your special moments into unforgettable memories.</p>
                    <p>From intimate gatherings to grand celebrations, we handle every detail with precision and creativity. Our comprehensive services include wedding planning, corporate events, birthday parties, and much more.</p>
                    
                    <div class="about-features">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Professional Team</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Creative Designs</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Timely Delivery</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Affordable Pricing</span>
                        </div>
                    </div>
                    
                    <a href="<?php echo APP_URL; ?>/about.php" class="btn btn-primary">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Event Categories Section -->
<section class="categories-section section-padding bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Our Services</span>
            <h2 class="section-title">Event Categories We Cover</h2>
            <p class="section-description">From weddings to corporate events, we handle all types of celebrations</p>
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
        
        <div class="text-center mt-4">
            <a href="<?php echo APP_URL; ?>/services.php" class="btn btn-outline-primary">
                View All Services <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Featured Packages Section -->
<section class="packages-section section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Popular Choices</span>
            <h2 class="section-title">Featured Packages</h2>
            <p class="section-description">Carefully crafted packages to suit your needs and budget</p>
        </div>
        
        <div class="packages-grid">
            <?php foreach ($featuredPackages as $package): ?>
                <div class="package-card">
                    <div class="package-image">
                        <?php if (!empty($package['image'])): ?>
                            <img src="<?php echo UPLOAD_URL . '/packages/' . $package['image']; ?>" alt="<?php echo htmlspecialchars($package['name']); ?>">
                        <?php else: ?>
                            <img src="<?php echo ASSETS_PATH; ?>/images/package-default.jpg" alt="<?php echo htmlspecialchars($package['name']); ?>">
                        <?php endif; ?>
                        <div class="package-badge"><?php echo htmlspecialchars($package['category_name']); ?></div>
                    </div>
                    <div class="package-content">
                        <h3><?php echo htmlspecialchars($package['name']); ?></h3>
                        <p><?php echo truncateText($package['short_description'] ?? $package['description'], 100); ?></p>
                        
                        <div class="package-price">
                            <?php if (!empty($package['discounted_price']) && $package['discounted_price'] < $package['price']): ?>
                                <span class="price-old"><?php echo formatCurrency($package['price']); ?></span>
                                <span class="price-current"><?php echo formatCurrency($package['discounted_price']); ?></span>
                            <?php else: ?>
                                <span class="price-current"><?php echo formatCurrency($package['price']); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="package-features">
                            <?php 
                            $features = json_decode($package['features'], true);
                            if ($features && is_array($features)) {
                                $displayFeatures = array_slice($features, 0, 3);
                                foreach ($displayFeatures as $feature): ?>
                                    <div class="feature-item">
                                        <i class="fas fa-check"></i>
                                        <span><?php echo htmlspecialchars($feature); ?></span>
                                    </div>
                                <?php endforeach;
                                if (count($features) > 3) {
                                    echo '<div class="feature-item more">+ ' . (count($features) - 3) . ' more features</div>';
                                }
                            }
                            ?>
                        </div>
                        
                        <a href="<?php echo APP_URL; ?>/packages.php?id=<?php echo $package['id']; ?>" class="btn btn-primary btn-block">
                            View Details <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo APP_URL; ?>/packages.php" class="btn btn-primary btn-lg">
                View All Packages <i class="fas fa-box"></i>
            </a>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section section-padding bg-primary text-white">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-count="<?php echo $stats['total_events']; ?>">0</h3>
                    <p>Events Completed</p>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-smile"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-count="<?php echo $stats['happy_clients']; ?>">0</h3>
                    <p>Happy Clients</p>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-count="<?php echo $stats['active_packages']; ?>">0</h3>
                    <p>Package Options</p>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-count="<?php echo $stats['team_members']; ?>">0</h3>
                    <p>Team Members</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<?php if (!empty($testimonials)): ?>
<section class="testimonials-section section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Client Reviews</span>
            <h2 class="section-title">What Our Clients Say</h2>
            <p class="section-description">Real experiences from our satisfied customers</p>
        </div>
        
        <div class="testimonials-slider">
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= $testimonial['rating'] ? 'active' : ''; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="testimonial-text">"<?php echo htmlspecialchars($testimonial['review']); ?>"</p>
                    <div class="testimonial-author">
                        <?php if (!empty($testimonial['client_photo'])): ?>
                            <img src="<?php echo UPLOAD_URL . '/profiles/' . $testimonial['client_photo']; ?>" alt="<?php echo htmlspecialchars($testimonial['client_name']); ?>">
                        <?php endif; ?>
                        <div>
                            <h4><?php echo htmlspecialchars($testimonial['client_name']); ?></h4>
                            <?php if (!empty($testimonial['event_type'])): ?>
                                <p><?php echo htmlspecialchars($testimonial['event_type']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="cta-section section-padding bg-gradient">
    <div class="container">
        <div class="cta-content text-center text-white">
            <h2>Ready to Plan Your Perfect Event?</h2>
            <p>Let us help you create unforgettable memories. Contact us today for a free consultation!</p>
            <div class="cta-buttons">
                <a href="<?php echo APP_URL; ?>/packages.php" class="btn btn-light btn-lg">
                    <i class="fas fa-box"></i> Browse Packages
                </a>
                <a href="<?php echo APP_URL; ?>/contact.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-phone"></i> Get in Touch
                </a>
            </div>
            <div class="cta-contact-info">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span><?php echo BUSINESS_PHONE; ?></span>
                </div>
                <div class="contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <span><?php echo BUSINESS_WHATSAPP; ?></span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span><?php echo BUSINESS_EMAIL; ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
