<?php
/**
 * Common Functions and Utilities
 */

/**
 * Security Functions
 */

// Generate CSRF Token
function generateCSRFToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        $_SESSION[CSRF_TOKEN_NAME . '_time'] = time();
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

// Verify CSRF Token
function verifyCSRFToken($token) {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        return false;
    }
    
    // Check if token expired
    if (isset($_SESSION[CSRF_TOKEN_NAME . '_time'])) {
        if (time() - $_SESSION[CSRF_TOKEN_NAME . '_time'] > CSRF_TOKEN_EXPIRE) {
            unset($_SESSION[CSRF_TOKEN_NAME]);
            unset($_SESSION[CSRF_TOKEN_NAME . '_time']);
            return false;
        }
    }
    
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

// Output CSRF Token Field
function csrfField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

// Sanitize Input
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Validate Email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate Phone (Bangladesh)
function validatePhone($phone) {
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return preg_match('/^(\+?880|0)?1[3-9]\d{8}$/', $phone);
}

// Hash Password
function hashPassword($password) {
    return password_hash($password, PASSWORD_HASH_ALGO, ['cost' => PASSWORD_HASH_COST]);
}

// Verify Password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Generate Random String
function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Session Management
 */

// Start Secure Session
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_secure', SESSION_SECURE);
        ini_set('session.cookie_samesite', SESSION_SAMESITE);
        
        session_name(SESSION_NAME);
        session_start();
        
        // Regenerate session ID periodically
        if (!isset($_SESSION['created'])) {
            $_SESSION['created'] = time();
        } else if (time() - $_SESSION['created'] > SESSION_LIFETIME) {
            session_regenerate_id(true);
            $_SESSION['created'] = time();
        }
    }
}

// Check if User is Logged In
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Check User Role
function hasRole($role) {
    return isLoggedIn() && $_SESSION['user_role'] === $role;
}

// Get Current User ID
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// Get Current User Role
function getCurrentUserRole() {
    return $_SESSION['user_role'] ?? null;
}

// Require Login
function requireLogin($redirectUrl = '/login.php') {
    if (!isLoggedIn()) {
        redirect($redirectUrl);
    }
}

// Require Role
function requireRole($role, $redirectUrl = '/login.php') {
    if (!hasRole($role)) {
        redirect($redirectUrl);
    }
}

/**
 * Redirect Functions
 */

// Redirect to URL
function redirect($url, $statusCode = 302) {
    header("Location: {$url}", true, $statusCode);
    exit();
}

// Redirect with Message
function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    redirect($url);
}

// Get Flash Message
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

// Display Flash Message
function displayFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $alertClass = 'alert-' . ($flash['type'] === 'error' ? 'danger' : $flash['type']);
        echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

/**
 * Validation Functions
 */

// Validate Required Fields
function validateRequired($fields, $data) {
    $errors = [];
    foreach ($fields as $field => $label) {
        if (empty($data[$field])) {
            $errors[$field] = $label . ' is required';
        }
    }
    return $errors;
}

// Validate Date
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

// Validate Future Date
function validateFutureDate($date) {
    return validateDate($date) && strtotime($date) > time();
}

/**
 * File Upload Functions
 */

// Upload File
function uploadFile($file, $uploadPath, $allowedTypes = ALLOWED_IMAGE_TYPES) {
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['success' => false, 'error' => 'Invalid file upload'];
    }
    
    // Check upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload error: ' . $file['error']];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'File size exceeds maximum allowed size'];
    }
    
    // Check file type
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = $uploadPath . '/' . $filename;
    
    // Create upload directory if not exists
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename, 'path' => $destination];
    }
    
    return ['success' => false, 'error' => 'Failed to move uploaded file'];
}

// Delete File
function deleteFile($filePath) {
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return false;
}

/**
 * Date & Time Functions
 */

// Format Date
function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

// Format DateTime
function formatDateTime($datetime, $format = 'd M Y h:i A') {
    return date($format, strtotime($datetime));
}

// Get Time Ago
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    
    return formatDate($datetime);
}

/**
 * Number & Currency Functions
 */

// Format Currency
function formatCurrency($amount) {
    return CURRENCY_SYMBOL . ' ' . number_format($amount, 2);
}

// Format Number
function formatNumber($number, $decimals = 0) {
    return number_format($number, $decimals);
}

/**
 * String Functions
 */

// Generate Slug
function generateSlug($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

// Truncate Text
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Array Functions
 */

// Get Value from Array
function arrayGet($array, $key, $default = null) {
    return $array[$key] ?? $default;
}

/**
 * Booking Functions
 */

// Generate Booking Number
function generateBookingNumber() {
    return 'BK' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

// Generate Payment Number
function generatePaymentNumber() {
    return 'PAY' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

// Generate Invoice Number
function generateInvoiceNumber() {
    return 'INV' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

// Generate Quotation Number
function generateQuotationNumber() {
    return 'QT' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

// Calculate Advance Payment
function calculateAdvancePayment($totalAmount, $percentage = ADVANCE_PAYMENT_PERCENTAGE) {
    return ($totalAmount * $percentage) / 100;
}

// Get Booking Status Badge
function getBookingStatusBadge($status) {
    $badges = [
        'pending' => 'warning',
        'approved' => 'info',
        'processing' => 'primary',
        'completed' => 'success',
        'cancelled' => 'danger',
        'rejected' => 'danger'
    ];
    
    $class = $badges[$status] ?? 'secondary';
    return '<span class="badge bg-' . $class . '">' . ucfirst($status) . '</span>';
}

// Get Payment Status Badge
function getPaymentStatusBadge($status) {
    $badges = [
        'pending' => 'warning',
        'completed' => 'success',
        'failed' => 'danger',
        'refunded' => 'info'
    ];
    
    $class = $badges[$status] ?? 'secondary';
    return '<span class="badge bg-' . $class . '">' . ucfirst($status) . '</span>';
}

/**
 * Pagination Functions
 */

// Get Pagination Data
function getPagination($totalItems, $currentPage = 1, $itemsPerPage = ITEMS_PER_PAGE) {
    $totalPages = ceil($totalItems / $itemsPerPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $itemsPerPage;
    
    return [
        'total_items' => $totalItems,
        'total_pages' => $totalPages,
        'current_page' => $currentPage,
        'items_per_page' => $itemsPerPage,
        'offset' => $offset,
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages
    ];
}

/**
 * Notification Functions
 */

// Create Notification
function createNotification($userId, $type, $title, $message, $link = null, $relatedId = null, $relatedType = null) {
    $db = getDB();
    return $db->insert('notifications', [
        'user_id' => $userId,
        'type' => $type,
        'title' => $title,
        'message' => $message,
        'link' => $link,
        'related_id' => $relatedId,
        'related_type' => $relatedType
    ]);
}

// Log Activity
function logActivity($userId, $action, $tableName = null, $recordId = null, $description = null) {
    $db = getDB();
    return $db->insert('activity_logs', [
        'user_id' => $userId,
        'action' => $action,
        'table_name' => $tableName,
        'record_id' => $recordId,
        'description' => $description,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);
}

/**
 * Debug Functions
 */

// Debug Print
function dd($data) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    die();
}

?>
