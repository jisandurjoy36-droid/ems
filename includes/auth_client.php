<?php
/**
 * Client Authentication Middleware
 * Include this file at the beginning of client pages
 */

// Check if user is logged in
if (!isLoggedIn()) {
    redirectWithMessage(APP_URL . '/login.php', 'Please login to access your account', 'error');
}

// Check if user has client role
if (!hasRole('client')) {
    redirectWithMessage(APP_URL . '/login.php', 'Unauthorized access', 'error');
}

// Get client details
$clientUserId = getCurrentUserId();
$clientData = $db->fetchOne(
    "SELECT c.*, u.email, u.last_login 
     FROM clients c 
     JOIN users u ON c.user_id = u.id 
     WHERE c.user_id = :user_id",
    [':user_id' => $clientUserId]
);

if (!$clientData) {
    session_destroy();
    redirectWithMessage(APP_URL . '/login.php', 'Client profile not found', 'error');
}

// Make client data available globally
$_SESSION['client_data'] = $clientData;

?>
