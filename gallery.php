<?php
require_once 'includes/init.php';

// Get filter parameters
$categoryId = $_GET['category'] ?? null;
$fileType = $_GET['type'] ?? 'image';

// Fetch event categories for filter
$eventCategories = $db->fetchAll(
    "SELECT * FROM event_categories 
     WHERE is_active = 1 
     ORDER BY display_order ASC"
);

// Build query based on filters
$query = "SELECT g.*, ec.name as category_name 
          FROM gallery g 
          LEFT JOIN event_categories ec ON g.event_category_id = ec.id 
          WHERE 1=1";

$params = [];

if ($fileType) {
    $query .= " AND g.file_type = :file_type";
    $params[':file_type'] = $fileType;
}

if ($categoryId) {
    $query .= " AND g.event_category_id = :category_id";
    $params[':category_id'] = $categoryId;
}

$query .= " ORDER BY g.is_featured DESC, g.display_order ASC, g.created_at DESC";

$galleryItems = $db->fetchAll($query, $params);

$pageTitle = 'Gallery';
include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1>Gallery</h1>
            <nav class="breadcrumb">
                <a href="<?php echo APP_URL; ?>">Home</a>
                <span>/</span>
                <span>Gallery</span>
            </nav>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="gallery-section section-padding">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Our Work</span>
            <h2 class="section-title">Event Gallery</h2>
            <p class="section-description">Explore our portfolio of beautifully executed events</p>
        </div>
        
        <!-- Gallery Filters -->
        <div class="gallery-filters">
            <div class="filter-group">
                <label>Type:</label>
                <button class="filter-btn <?php echo $fileType === 'image' ? 'active' : ''; ?>" 
                        onclick="window.location.href='<?php echo APP_URL; ?>/gallery.php?type=image<?php echo $categoryId ? '&category=' . $categoryId : ''; ?>'">
                    <i class="fas fa-image"></i> Photos
                </button>
                <button class="filter-btn <?php echo $fileType === 'video' ? 'active' : ''; ?>" 
                        onclick="window.location.href='<?php echo APP_URL; ?>/gallery.php?type=video<?php echo $categoryId ? '&category=' . $categoryId : ''; ?>'">
                    <i class="fas fa-video"></i> Videos
                </button>
            </div>
            
            <div class="filter-group">
                <label>Category:</label>
                <button class="filter-btn <?php echo !$categoryId ? 'active' : ''; ?>" 
                        onclick="window.location.href='<?php echo APP_URL; ?>/gallery.php?type=<?php echo $fileType; ?>'">
                    All
                </button>
                <?php foreach ($eventCategories as $category): ?>
                    <button class="filter-btn <?php echo $categoryId == $category['id'] ? 'active' : ''; ?>" 
                            onclick="window.location.href='<?php echo APP_URL; ?>/gallery.php?type=<?php echo $fileType; ?>&category=<?php echo $category['id']; ?>'">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Gallery Grid -->
        <?php if (!empty($galleryItems)): ?>
            <div class="gallery-grid">
                <?php foreach ($galleryItems as $item): ?>
                    <div class="gallery-item">
                        <?php if ($item['file_type'] === 'image'): ?>
                            <div class="gallery-image">
                                <img src="<?php echo UPLOAD_URL . '/gallery/' . $item['file_name']; ?>" 
                                     alt="<?php echo htmlspecialchars($item['title'] ?? 'Gallery Image'); ?>"
                                     class="img-fluid">
                                <div class="gallery-overlay">
                                    <div class="gallery-info">
                                        <?php if ($item['title']): ?>
                                            <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                                        <?php endif; ?>
                                        <?php if ($item['category_name']): ?>
                                            <p><?php echo htmlspecialchars($item['category_name']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <button class="gallery-view-btn" onclick="viewImage('<?php echo UPLOAD_URL . '/gallery/' . $item['file_name']; ?>')">
                                        <i class="fas fa-search-plus"></i>
                                    </button>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="gallery-video">
                                <video controls poster="<?php echo ASSETS_PATH; ?>/images/video-thumbnail.jpg">
                                    <source src="<?php echo UPLOAD_URL . '/gallery/' . $item['file_name']; ?>" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                <?php if ($item['title']): ?>
                                    <div class="video-title">
                                        <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-gallery-items">
                <i class="fas fa-images"></i>
                <h3>No Items Found</h3>
                <p>We're currently updating our gallery. Please check back soon!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Image Lightbox Modal -->
<div id="imageLightbox" class="lightbox" onclick="closeLightbox()">
    <span class="lightbox-close">&times;</span>
    <img class="lightbox-content" id="lightboxImage">
</div>

<script>
function viewImage(src) {
    document.getElementById('imageLightbox').style.display = 'block';
    document.getElementById('lightboxImage').src = src;
}

function closeLightbox() {
    document.getElementById('imageLightbox').style.display = 'none';
}

// Close lightbox on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});
</script>

<?php include 'includes/footer.php'; ?>
