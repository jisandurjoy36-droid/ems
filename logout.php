<?php
require_once 'includes/init.php';

// Check if user is logged in
if (isLoggedIn()) {
    $userId = getCurrentUserId();
    
    // Log activity
    logActivity($userId, 'logout', 'users', $userId, 'User logged out');
    
    // Clear session
    session_unset();
    session_destroy();
    
    // Start new session for flash message
    startSecureSession();
    
    // Redirect to login with message
    redirectWithMessage(APP_URL . '/login.php', 'You have been logged out successfully', 'success');
} else {
    redirect(APP_URL . '/login.php');
}
?>
