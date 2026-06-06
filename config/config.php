<?php
/**
 * Shrabon Decorator & Event Management System
 * Configuration File
 */

// Prevent direct access
defined('APP_PATH') or define('APP_PATH', dirname(__DIR__));

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'shrabon_event_management');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'Shrabon Decorator & Event Management');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/shrabon-event-management');

// Path Configuration
define('ASSETS_PATH', APP_URL . '/assets');
define('UPLOAD_PATH', APP_PATH . '/assets/uploads');
define('UPLOAD_URL', ASSETS_PATH . '/uploads');

// Upload Directory Paths
define('GALLERY_UPLOAD_PATH', UPLOAD_PATH . '/gallery');
define('PACKAGE_UPLOAD_PATH', UPLOAD_PATH . '/packages');
define('PROFILE_UPLOAD_PATH', UPLOAD_PATH . '/profiles');
define('REFERENCE_UPLOAD_PATH', UPLOAD_PATH . '/references');
define('INVOICE_UPLOAD_PATH', UPLOAD_PATH . '/invoices');

// Session Configuration
define('SESSION_NAME', 'shrabon_event_session');
define('SESSION_LIFETIME', 3600); // 1 hour
define('SESSION_SECURE', false); // Set to true in production with HTTPS
define('SESSION_HTTPONLY', true);
define('SESSION_SAMESITE', 'Strict');

// Security Configuration
define('CSRF_TOKEN_NAME', 'csrf_token');
define('CSRF_TOKEN_EXPIRE', 3600); // 1 hour
define('PASSWORD_HASH_ALGO', PASSWORD_BCRYPT);
define('PASSWORD_HASH_COST', 10);

// Pagination Configuration
define('ITEMS_PER_PAGE', 20);
define('ITEMS_PER_PAGE_ADMIN', 25);

// File Upload Configuration
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_DOCUMENT_TYPES', ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']);

// Email Configuration (Update with your SMTP settings)
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password');
define('MAIL_ENCRYPTION', 'tls');
define('MAIL_FROM_EMAIL', 'info@shrabonevent.com');
define('MAIL_FROM_NAME', APP_NAME);

// Business Contact Information
define('BUSINESS_PHONE', '+880 1712-345678');
define('BUSINESS_EMAIL', 'info@shrabonevent.com');
define('BUSINESS_ADDRESS', 'House 25, Road 12, Dhanmondi, Dhaka-1209');
define('BUSINESS_WHATSAPP', '+8801712345678');

// Social Media Links
define('FACEBOOK_URL', 'https://facebook.com/shrabonevent');
define('INSTAGRAM_URL', 'https://instagram.com/shrabonevent');
define('YOUTUBE_URL', 'https://youtube.com/@shrabonevent');
define('TWITTER_URL', 'https://twitter.com/shrabonevent');

// Timezone Configuration
date_default_timezone_set('Asia/Dhaka');

// Currency Configuration
define('CURRENCY_SYMBOL', '৳');
define('CURRENCY_CODE', 'BDT');

// Booking Configuration
define('ADVANCE_PAYMENT_PERCENTAGE', 30);
define('BOOKING_CANCELLATION_HOURS', 48); // Hours before event
define('MIN_BOOKING_ADVANCE_DAYS', 7); // Minimum days to book in advance

// Notification Settings
define('ENABLE_EMAIL_NOTIFICATIONS', true);
define('ENABLE_SMS_NOTIFICATIONS', false);

// System Status
define('MAINTENANCE_MODE', false);
define('ALLOW_REGISTRATION', true);
define('ALLOW_BOOKING', true);

// Google reCAPTCHA (Optional)
define('RECAPTCHA_SITE_KEY', '');
define('RECAPTCHA_SECRET_KEY', '');
define('ENABLE_RECAPTCHA', false);

// API Keys (if needed)
define('GOOGLE_MAPS_API_KEY', '');
define('SMS_API_KEY', '');

// Logging
define('ENABLE_LOGGING', true);
define('LOG_PATH', APP_PATH . '/logs');

?>
