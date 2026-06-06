<?php
require_once 'includes/init.php';

// Get filter parameters
$categorySlug = $_GET['category'] ?? null;
$packageId = $_GET['id'] ?? null;

// Fetch event categories for filter
$eventCategories = $db->fetchAll(
    "SELECT * FROM event_categories 
     WHERE is_active = 1 
     ORDER BY display_order ASC"
);

// Build query based on filters
$query = "SELECT p.*, ec.name as category_name, ec.slug as category_slug 
          FROM packages p 
          JOIN event_categories ec ON p.event_category_id = ec.id 
          WHERE p.is_active = 1";

$params = [];

if ($categorySlug) {
    $query .= " AND ec.slug = :category_slug";
    $params[':category_slug'] = $categorySlug;
}

$query .= " ORDER BY p.is_featured DESC, p.display_order ASC, p.created_at DESC";

$packages = $db->fetchAll($query, $params);

// If specific package ID requested, fetch details
$selectedPackage = null;
if ($packageId) {
    $selectedPackage = $db->fetchOne(
        "SELECT p.*, ec.name as category_name, ec.slug as category_slug 
         FROM packages p 
         JOIN event_categories ec ON p.event_category_id = ec.id 
         WHERE p.id = :id AND p.is_active = 1",
        [':id' => $packageId]
    );
}

$pageTitle = $selectedPackage ? $selectedPackage['name'] : 'Our Packages';
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1><?php echo $selectedPackage ? htmlspecialchars($selectedPackage['name']) : 'Our Packages'; ?></h1>
            <nav class="breadcrumb">
                <a href="<?php echo APP_URL; ?>">Home</a>
                <span>/</span>
                <?php if ($selectedPackage): ?>
                    <a href="<?php echo APP_URL; ?>/packages.php">Packages</a>
                    <span>/</span>
                    <span><?php echo htmlspecialchars($selectedPackage['name']); ?></span>
                <?php else: ?>
                    <span>Packages</span>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</section>

<?php if ($selectedPackage): ?>
    <!-- Package Details -->
    <section class="package-details-section section-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="package-gallery">
                        <?php if (!empty($selectedPackage['image'])): ?>
                            <img src="<?php echo UPLOAD_URL . '/packages/' . $selectedPackage['image']; ?>" 
                                 alt="<?php echo htmlspecialchars($selectedPackage['name']); ?>" 
                                 class="img-fluid rounded main-image">
                        <?php else: ?>
                            <img src="<?php echo ASSETS_PATH; ?>/images/package-default.jpg" 
                                 alt="<?php echo htmlspecialchars($selectedPackage['name']); ?>" 
                                 class="img-fluid rounded main-image">
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="package-info">
                        <div class="package-category-badge">
                            <?php echo htmlspecialchars($selectedPackage['category_name']); ?>
                        </div>
                        
                        <h2><?php echo htmlspecialchars($selectedPackage['name']); ?></h2>
                        
                        <div class="package-price-display">
                            <?php if (!empty($selectedPackage['discounted_price']) && $selectedPackage['discounted_price'] < $selectedPackage['price']): ?>
                                <span class="price-old"><?php echo formatCurrency($selectedPackage['price']); ?></span>
                                <span class="price-current"><?php echo formatCurrency($selectedPackage['discounted_price']); ?></span>
                                <span class="price-save">Save <?php echo formatCurrency($selectedPackage['price'] - $selectedPackage['discounted_price']); ?></span>
                            <?php else: ?>
                                <span class="price-current"><?php echo formatCurrency($selectedPackage['price']); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="package-description">
                            <p><?php echo nl2br(htmlspecialchars($selectedPackage['description'])); ?></p>
                        </div>
                        
                        <div class="package-meta">
                            <?php if (!empty($selectedPackage['duration_hours'])): ?>
                                <div class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span><?php echo $selectedPackage['duration_hours']; ?> Hours Duration</span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($selectedPackage['max_guests'])): ?>
                                <div class="meta-item">
                                    <i class="fas fa-users"></i>
                                    <span>Up to <?php echo $selectedPackage['max_guests']; ?> Guests</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="package-actions">
                            <?php if (isLoggedIn() && hasRole('client')): ?>
                                <a href="<?php echo APP_URL; ?>/client/bookings/create.php?package_id=<?php echo $selectedPackage['id']; ?>" 
                                   class="btn btn-primary btn-lg btn-block">
                                    <i class="fas fa-calendar-check"></i> Book This Package
                                </a>
                            <?php else: ?>
                                <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-primary btn-lg btn-block">
                                    <i class="fas fa-sign-in-alt"></i> Login to Book
                                </a>
                            <?php endif; ?>
                            
                            <a href="<?php echo APP_URL; ?>/contact.php?package=<?php echo $selectedPackage['slug']; ?>" 
                               class="btn btn-outline-primary btn-lg btn-block">
                                <i class="fas fa-envelope"></i> Request Quotation
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Package Features -->
            <?php 
            $features = json_decode($selectedPackage['features'], true);
            if ($features && is_array($features)): ?>
                <div class="package-features-section">
                    <h3>Package Features</h3>
                    <div class="features-list">
                        <?php foreach ($features as $feature): ?>
                            <div class="feature-item">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo htmlspecialchars($feature); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
<?php else: ?>
    <!-- Packages List -->
    <section class="packages-list-section section-padding">
        <div class="container">
            <!-- Category Filter -->
            <div class="category-filter">
                <button class="filter-btn <?php echo !$categorySlug ? 'active' : ''; ?>" 
                        onclick="window.location.href='<?php echo APP_URL; ?>/packages.php'">
                    All Packages
                </button>
                <?php foreach ($eventCategories as $category): ?>
                    <button class="filter-btn <?php echo $categorySlug === $category['slug'] ? 'active' : ''; ?>" 
                            onclick="window.location.href='<?php echo APP_URL; ?>/packages.php?category=<?php echo $category['slug']; ?>'">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            
            <!-- Packages Grid -->
            <?php if (!empty($packages)): ?>
                <div class="packages-grid">
                    <?php foreach ($packages as $package): ?>
                        <div class="package-card">
                            <div class="package-image">
                                <?php if (!empty($package['image'])): ?>
                                    <img src="<?php echo UPLOAD_URL . '/packages/' . $package['image']; ?>" 
                                         alt="<?php echo htmlspecialchars($package['name']); ?>">
                                <?php else: ?>
                                    <img src="<?php echo ASSETS_PATH; ?>/images/package-default.jpg" 
                                         alt="<?php echo htmlspecialchars($package['name']); ?>">
                                <?php endif; ?>
                                <div class="package-badge"><?php echo htmlspecialchars($package['category_name']); ?></div>
                                <?php if ($package['is_featured']): ?>
                                    <div class="featured-badge"><i class="fas fa-star"></i> Featured</div>
                                <?php endif; ?>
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
                                
                                <a href="<?php echo APP_URL; ?>/packages.php?id=<?php echo $package['id']; ?>" 
                                   class="btn btn-primary btn-block">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-packages">
                    <i class="fas fa-box-open"></i>
                    <h3>No Packages Found</h3>
                    <p>We're currently updating our packages. Please check back soon!</p>
                    <a href="<?php echo APP_URL; ?>/contact.php" class="btn btn-primary">
                        <i class="fas fa-envelope"></i> Request Custom Package
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<!-- CTA Section -->
<section class="cta-section section-padding bg-gradient">
    <div class="container">
        <div class="cta-content text-center text-white">
            <h2>Need a Custom Package?</h2>
            <p>We can create a personalized package tailored to your specific needs and budget</p>
            <div class="cta-buttons">
                <a href="<?php echo APP_URL; ?>/contact.php" class="btn btn-light btn-lg">
                    <i class="fas fa-phone"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
