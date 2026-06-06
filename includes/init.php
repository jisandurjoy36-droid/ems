<?php
/**
 * Initialization File
 * This file should be included at the beginning of every PHP file
 */

// Start output buffering
ob_start();

// Define application path
if (!defined('APP_PATH')) {
    define('APP_PATH', dirname(__DIR__));
}

// Include configuration
require_once APP_PATH . '/config/config.php';

// Include database class
require_once APP_PATH . '/config/database.php';

// Include common functions
require_once APP_PATH . '/includes/functions.php';

// Start secure session
startSecureSession();

// Initialize database connection
$db = Database::getInstance();

// Check maintenance mode
if (MAINTENANCE_MODE && !hasRole('admin')) {
    if (!in_array(basename($_SERVER['PHP_SELF']), ['login.php', 'logout.php'])) {
        include APP_PATH . '/maintenance.php';
        exit();
    }
}

// Set default timezone
date_default_timezone_set('Asia/Dhaka');

?>
