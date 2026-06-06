<?php
/**
 * Admin Authentication Middleware
 * Include this file at the beginning of admin pages
 */

// Check if user is logged in
if (!isLoggedIn()) {
    redirectWithMessage(APP_URL . '/login.php', 'Please login to access admin dashboard', 'error');
}

// Check if user has admin role
if (!hasRole('admin')) {
    redirectWithMessage(APP_URL . '/login.php', 'Unauthorized access', 'error');
}

// Get admin details
$adminUserId = getCurrentUserId();
$adminData = $db->fetchOne(
    "SELECT a.*, u.email, u.last_login 
     FROM admins a 
     JOIN users u ON a.user_id = u.id 
     WHERE a.user_id = :user_id",
    [':user_id' => $adminUserId]
);

if (!$adminData) {
    session_destroy();
    redirectWithMessage(APP_URL . '/login.php', 'Admin profile not found', 'error');
}

// Make admin data available globally
$_SESSION['admin_data'] = $adminData;

?>
