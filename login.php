<?php
require_once 'includes/init.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = getCurrentUserRole();
    if ($role === 'admin') {
        redirect(APP_URL . '/admin/dashboard/');
    } elseif ($role === 'staff') {
        redirect(APP_URL . '/staff/dashboard/');
    } elseif ($role === 'client') {
        redirect(APP_URL . '/client/dashboard/');
    }
}

$errors = [];
$email = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    // Validate inputs
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!validateEmail($email)) {
        $errors['email'] = 'Invalid email format';
    }
    
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    }
    
    // If no validation errors, attempt login
    if (empty($errors)) {
        $user = $db->fetchOne(
            "SELECT * FROM users WHERE email = :email AND status = 'active'",
            [':email' => $email]
        );
        
        if ($user && verifyPassword($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];
            
            // Update last login
            $db->update('users', 
                ['last_login' => date('Y-m-d H:i:s')],
                'id = :id',
                [':id' => $user['id']]
            );
            
            // Log activity
            logActivity($user['id'], 'login', 'users', $user['id'], 'User logged in');
            
            // Set remember me cookie if checked
            if ($remember) {
                setcookie('remember_user', $email, time() + (86400 * 30), '/');
            }
            
            // Redirect based on role
            if ($user['role'] === 'admin') {
                redirectWithMessage(APP_URL . '/admin/dashboard/', 'Welcome back!', 'success');
            } elseif ($user['role'] === 'staff') {
                redirectWithMessage(APP_URL . '/staff/dashboard/', 'Welcome back!', 'success');
            } elseif ($user['role'] === 'client') {
                redirectWithMessage(APP_URL . '/client/dashboard/', 'Welcome back!', 'success');
            }
        } else {
            $errors['login'] = 'Invalid email or password';
        }
    }
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <i class="fas fa-star"></i>
                    <h1>Shrabon Event</h1>
                </div>
                <h2>Login to Your Account</h2>
                <p>Enter your credentials to access your dashboard</p>
            </div>
            
            <div class="auth-body">
                <?php if (isset($errors['login'])): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $errors['login']; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="auth-form">
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> Email Address
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                            value="<?php echo htmlspecialchars($email); ?>"
                            placeholder="Enter your email"
                            required
                        >
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>"
                            placeholder="Enter your password"
                            required
                        >
                        <?php if (isset($errors['password'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['password']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group form-check-group">
                        <label class="form-check">
                            <input type="checkbox" name="remember" value="1">
                            <span>Remember me</span>
                        </label>
                        <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
                
                <?php if (ALLOW_REGISTRATION): ?>
                    <div class="auth-footer">
                        <p>Don't have an account? <a href="register.php">Register here</a></p>
                    </div>
                <?php endif; ?>
                
                <div class="auth-divider">
                    <span>OR</span>
                </div>
                
                <div class="auth-links">
                    <a href="<?php echo APP_URL; ?>" class="btn btn-outline-secondary btn-block">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
        
        <div class="auth-info">
            <div class="info-card">
                <h3>Welcome to Shrabon Event Management</h3>
                <p>Access your personalized dashboard to manage your bookings, track events, and more.</p>
                
                <div class="info-features">
                    <div class="feature-item">
                        <i class="fas fa-calendar-check"></i>
                        <span>Book Events Online</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-bell"></i>
                        <span>Real-time Notifications</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-credit-card"></i>
                        <span>Track Payments</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-headset"></i>
                        <span>24/7 Support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
