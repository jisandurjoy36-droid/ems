<?php
/**
 * Staff Authentication Middleware
 * Include this file at the beginning of staff pages
 */

// Check if user is logged in
if (!isLoggedIn()) {
    redirectWithMessage(APP_URL . '/login.php', 'Please login to access staff dashboard', 'error');
}

// Check if user has staff role
if (!hasRole('staff')) {
    redirectWithMessage(APP_URL . '/login.php', 'Unauthorized access', 'error');
}

// Get staff details
$staffUserId = getCurrentUserId();
$staffData = $db->fetchOne(
    "SELECT s.*, u.email, u.last_login 
     FROM staff s 
     JOIN users u ON s.user_id = u.id 
     WHERE s.user_id = :user_id",
    [':user_id' => $staffUserId]
);

if (!$staffData) {
    session_destroy();
    redirectWithMessage(APP_URL . '/login.php', 'Staff profile not found', 'error');
}

// Make staff data available globally
$_SESSION['staff_data'] = $staffData;

?>
