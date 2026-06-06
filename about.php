<?php
require_once 'includes/init.php';

// Fetch owners/admins
$owners = $db->fetchAll(
    "SELECT * FROM admins 
     WHERE position LIKE '%Founder%' OR position LIKE '%Owner%' 
     ORDER BY id ASC 
     LIMIT 3"
);

// Fetch team statistics
$stats = [
    'events_completed' => $db->count('bookings', 'status = :status', [':status' => 'completed']),
    'happy_clients' => $db->count('clients'),
    'years_experience' => date('Y') - 2020, // Assuming business started in 2020
    'team_members' => $db->count('staff', 'status = :status', [':status' => 'active']) + $db->count('admins')
];

$pageTitle = 'About Us';
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1>About Us</h1>
            <nav class="breadcrumb">
                <a href="<?php echo APP_URL; ?>">Home</a>
                <span>/</span>
                <span>About Us</span>
            </nav>
        </div>
    </div>
</section>

<!-- About Content Section -->
<section class="about-content-section section-padding">
    <div class="container">
        <div class="row align-center">
            <div class="col-md-6">
                <div class="about-images">
                    <img src="<?php echo ASSETS_PATH; ?>/images/about-main.jpg" alt="Shrabon Event Management" class="img-fluid rounded shadow">
                </div>
            </div>
            <div class="col-md-6">
                <div class="section-header">
                    <span class="section-subtitle">Our Story</span>
                    <h2 class="section-title">Shrabon Decorator & Event Management</h2>
                </div>
                <div class="about-text">
                    <p>Founded with a passion for creating extraordinary events, Shrabon Decorator & Event Management has become one of the leading event planning companies in Bangladesh. Our journey began with a simple vision: to make every celebration memorable.</p>
                    
                    <p>With a dedicated team of creative professionals, we specialize in transforming venues into magical spaces that reflect your unique style and vision. From intimate gatherings to grand celebrations, we handle every detail with precision and care.</p>
                    
                    <p>Our commitment to excellence, attention to detail, and personalized service have made us the preferred choice for thousands of satisfied clients. We don't just plan events; we create experiences that last a lifetime.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section -->
<section class="mission-vision-section section-padding bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="mission-card">
                    <div class="card-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To deliver exceptional event management services that exceed client expectations and create lasting memories through creativity, professionalism, and attention to detail.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mission-card">
                    <div class="card-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>To be the most trusted and innovative event management company in Bangladesh, known for transforming dreams into reality with unmatched creativity and service excellence.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mission-card">
                    <div class="card-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Our Values</h3>
                    <p>Integrity, creativity, excellence, client satisfaction, teamwork, and continuous innovation drive everything we do. We treat every event as our own special occasion.</p>
                </div>
            </div>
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
                    <h3 class="stat-number" data-count="<?php echo $stats['events_completed']; ?>">0</h3>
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
                    <i class="fas fa-award"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-count="<?php echo $stats['years_experience']; ?>">0</h3>
                    <p>Years of Experience</p>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number" data-count="<?php echo $stats['team_members']; ?>">0</h3>
                    <p>Expert Team Members</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Owners Section -->
<section class="owners-section section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Meet the Founders</span>
            <h2 class="section-title">Our Leadership Team</h2>
            <p class="section-description">The visionaries behind Shrabon Event Management</p>
        </div>
        
        <div class="owners-grid">
            <?php 
            // If no owners found in database, use default data
            if (empty($owners)) {
                $owners = [
                    [
                        'full_name' => 'Jisan Durjoy',
                        'position' => 'Co-Founder & CEO',
                        'photo' => null,
                        'description' => 'Jisan leads our company with vision and dedication, ensuring every event reflects our commitment to excellence.'
                    ],
                    [
                        'full_name' => 'Shrabon',
                        'position' => 'Co-Founder & Creative Director',
                        'photo' => null,
                        'description' => 'Shrabon brings creative innovation to every project, transforming ideas into stunning reality.'
                    ],
                    [
                        'full_name' => 'Mithila',
                        'position' => 'Co-Founder & Operations Manager',
                        'photo' => null,
                        'description' => 'Mithila ensures flawless execution, managing operations with precision and care.'
                    ]
                ];
            }
            
            foreach ($owners as $owner): ?>
                <div class="owner-card">
                    <div class="owner-photo">
                        <?php if (!empty($owner['photo'])): ?>
                            <img src="<?php echo UPLOAD_URL . '/profiles/' . $owner['photo']; ?>" alt="<?php echo htmlspecialchars($owner['full_name']); ?>">
                        <?php else: ?>
                            <div class="owner-placeholder">
                                <i class="fas fa-user"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="owner-info">
                        <h3><?php echo htmlspecialchars($owner['full_name']); ?></h3>
                        <p class="owner-position"><?php echo htmlspecialchars($owner['position']); ?></p>
                        <?php if (isset($owner['description'])): ?>
                            <p class="owner-description"><?php echo htmlspecialchars($owner['description']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-section section-padding bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Why Choose Us</span>
            <h2 class="section-title">What Makes Us Different</h2>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-medal"></i>
                </div>
                <h3>Experienced Team</h3>
                <p>Our team of professionals brings years of expertise in event planning and execution.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3>Creative Excellence</h3>
                <p>We deliver innovative and creative solutions tailored to your unique vision.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Timely Execution</h3>
                <p>We ensure every event is executed flawlessly and on schedule.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h3>Competitive Pricing</h3>
                <p>Quality services at affordable prices that fit your budget.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>Personalized Service</h3>
                <p>Every client receives dedicated attention and customized solutions.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our team is always available to address your needs and concerns.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section section-padding bg-gradient">
    <div class="container">
        <div class="cta-content text-center text-white">
            <h2>Let's Create Something Amazing Together</h2>
            <p>Ready to plan your perfect event? Get in touch with us today!</p>
            <div class="cta-buttons">
                <a href="<?php echo APP_URL; ?>/contact.php" class="btn btn-light btn-lg">
                    <i class="fas fa-phone"></i> Contact Us
                </a>
                <a href="<?php echo APP_URL; ?>/packages.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-box"></i> View Packages
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
