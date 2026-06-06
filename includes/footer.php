    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>About Us</h3>
                    <p>Shrabon Decorator & Event Management is your premier choice for professional event planning and decoration services in Bangladesh.</p>
                    <div class="social-links">
                        <a href="<?php echo FACEBOOK_URL; ?>" target="_blank"><i class="fab fa-facebook"></i></a>
                        <a href="<?php echo INSTAGRAM_URL; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo YOUTUBE_URL; ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                        <a href="<?php echo TWITTER_URL; ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo APP_URL; ?>/about.php">About Us</a></li>
                        <li><a href="<?php echo APP_URL; ?>/services.php">Services</a></li>
                        <li><a href="<?php echo APP_URL; ?>/packages.php">Packages</a></li>
                        <li><a href="<?php echo APP_URL; ?>/gallery.php">Gallery</a></li>
                        <li><a href="<?php echo APP_URL; ?>/contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Our Services</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo APP_URL; ?>/packages.php?category=wedding">Wedding Planning</a></li>
                        <li><a href="<?php echo APP_URL; ?>/packages.php?category=birthday">Birthday Parties</a></li>
                        <li><a href="<?php echo APP_URL; ?>/packages.php?category=corporate">Corporate Events</a></li>
                        <li><a href="<?php echo APP_URL; ?>/packages.php?category=cultural">Cultural Programs</a></li>
                        <li><a href="<?php echo APP_URL; ?>/services.php">View All Services</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-map-marker-alt"></i> <?php echo BUSINESS_ADDRESS; ?></li>
                        <li><i class="fas fa-phone"></i> <?php echo BUSINESS_PHONE; ?></li>
                        <li><i class="fas fa-envelope"></i> <?php echo BUSINESS_EMAIL; ?></li>
                        <li><i class="fab fa-whatsapp"></i> WhatsApp: <?php echo BUSINESS_WHATSAPP; ?></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.</p>
                <p>Powered by <strong>Shrabon Event Management System v<?php echo APP_VERSION; ?></strong></p>
            </div>
        </div>
    </footer>
    
    <!-- Call Now Button (Floating) -->
    <a href="tel:<?php echo str_replace([' ', '-'], '', BUSINESS_PHONE); ?>" class="floating-btn call-btn" title="Call Now">
        <i class="fas fa-phone"></i>
    </a>
    
    <!-- WhatsApp Button (Floating) -->
    <a href="https://wa.me/<?php echo str_replace([' ', '-', '+'], '', BUSINESS_WHATSAPP); ?>" 
       target="_blank" 
       class="floating-btn whatsapp-btn" 
       title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    
    <!-- JavaScript Files -->
    <script src="<?php echo ASSETS_PATH; ?>/js/main.js"></script>
    <?php if (isset($additionalJS)) echo $additionalJS; ?>
</body>
</html>
