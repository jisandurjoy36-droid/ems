<?php
require_once 'includes/init.php';

// Check if registration is allowed
if (!ALLOW_REGISTRATION) {
    redirectWithMessage(APP_URL . '/login.php', 'Registration is currently disabled', 'error');
}

// Redirect if already logged in
if (isLoggedIn()) {
    redirect(APP_URL . '/client/dashboard/');
}

$errors = [];
$formData = [];

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $formData = [
        'full_name' => sanitize($_POST['full_name'] ?? ''),
        'email' => sanitize($_POST['email'] ?? ''),
        'phone' => sanitize($_POST['phone'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
        'address' => sanitize($_POST['address'] ?? ''),
        'city' => sanitize($_POST['city'] ?? '')
    ];
    
    // Validate inputs
    if (empty($formData['full_name'])) {
        $errors['full_name'] = 'Full name is required';
    } elseif (strlen($formData['full_name']) < 3) {
        $errors['full_name'] = 'Name must be at least 3 characters';
    }
    
    if (empty($formData['email'])) {
        $errors['email'] = 'Email is required';
    } elseif (!validateEmail($formData['email'])) {
        $errors['email'] = 'Invalid email format';
    } else {
        // Check if email already exists
        if ($db->exists('users', 'email = :email', [':email' => $formData['email']])) {
            $errors['email'] = 'Email already registered';
        }
    }
    
    if (empty($formData['phone'])) {
        $errors['phone'] = 'Phone number is required';
    } elseif (!validatePhone($formData['phone'])) {
        $errors['phone'] = 'Invalid phone number format';
    }
    
    if (empty($formData['password'])) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($formData['password']) < 6) {
        $errors['password'] = 'Password must be at least 6 characters';
    }
    
    if (empty($formData['confirm_password'])) {
        $errors['confirm_password'] = 'Please confirm your password';
    } elseif ($formData['password'] !== $formData['confirm_password']) {
        $errors['confirm_password'] = 'Passwords do not match';
    }
    
    if (empty($formData['address'])) {
        $errors['address'] = 'Address is required';
    }
    
    if (empty($formData['city'])) {
        $errors['city'] = 'City is required';
    }
    
    // Check terms acceptance
    if (!isset($_POST['terms'])) {
        $errors['terms'] = 'You must accept the terms and conditions';
    }
    
    // If no errors, create account
    if (empty($errors)) {
        try {
            $db->beginTransaction();
            
            // Create user account
            $userId = $db->insert('users', [
                'email' => $formData['email'],
                'password' => hashPassword($formData['password']),
                'role' => 'client',
                'status' => 'active'
            ]);
            
            if ($userId) {
                // Create client profile
                $clientId = $db->insert('clients', [
                    'user_id' => $userId,
                    'full_name' => $formData['full_name'],
                    'phone' => $formData['phone'],
                    'email' => $formData['email'],
                    'address' => $formData['address'],
                    'city' => $formData['city']
                ]);
                
                if ($clientId) {
                    // Create welcome notification
                    createNotification(
                        $userId,
                        'account',
                        'Welcome to Shrabon Event Management',
                        'Your account has been created successfully. You can now book events and manage your bookings.',
                        APP_URL . '/client/dashboard/'
                    );
                    
                    // Log activity
                    logActivity($userId, 'register', 'users', $userId, 'New user registered');
                    
                    $db->commit();
                    
                    // Auto login after registration
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_role'] = 'client';
                    $_SESSION['user_email'] = $formData['email'];
                    
                    redirectWithMessage(
                        APP_URL . '/client/dashboard/',
                        'Account created successfully! Welcome to Shrabon Event Management.',
                        'success'
                    );
                } else {
                    $db->rollback();
                    $errors['register'] = 'Failed to create client profile';
                }
            } else {
                $db->rollback();
                $errors['register'] = 'Failed to create user account';
            }
        } catch (Exception $e) {
            $db->rollback();
            $errors['register'] = 'Registration failed. Please try again.';
        }
    }
}

$pageTitle = 'Register';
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
    <div class="auth-container register-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <i class="fas fa-star"></i>
                    <h1>Shrabon Event</h1>
                </div>
                <h2>Create Your Account</h2>
                <p>Join us to book amazing events</p>
            </div>
            
            <div class="auth-body">
                <?php if (isset($errors['register'])): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $errors['register']; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="auth-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">
                                <i class="fas fa-user"></i> Full Name *
                            </label>
                            <input 
                                type="text" 
                                id="full_name" 
                                name="full_name" 
                                class="form-control <?php echo isset($errors['full_name']) ? 'is-invalid' : ''; ?>"
                                value="<?php echo htmlspecialchars($formData['full_name'] ?? ''); ?>"
                                placeholder="Enter your full name"
                                required
                            >
                            <?php if (isset($errors['full_name'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['full_name']; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i> Email Address *
                            </label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>"
                                placeholder="Enter your email"
                                required
                            >
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['email']; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">
                                <i class="fas fa-phone"></i> Phone Number *
                            </label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone" 
                                class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>"
                                value="<?php echo htmlspecialchars($formData['phone'] ?? ''); ?>"
                                placeholder="+880 1712-345678"
                                required
                            >
                            <?php if (isset($errors['phone'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['phone']; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">
                                <i class="fas fa-lock"></i> Password *
                            </label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>"
                                placeholder="Create a password"
                                required
                            >
                            <?php if (isset($errors['password'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['password']; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">
                                <i class="fas fa-lock"></i> Confirm Password *
                            </label>
                            <input 
                                type="password" 
                                id="confirm_password" 
                                name="confirm_password" 
                                class="form-control <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>"
                                placeholder="Confirm your password"
                                required
                            >
                            <?php if (isset($errors['confirm_password'])): ?>
                                <div class="invalid-feedback"><?php echo $errors['confirm_password']; ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">
                            <i class="fas fa-map-marker-alt"></i> Address *
                        </label>
                        <textarea 
                            id="address" 
                            name="address" 
                            class="form-control <?php echo isset($errors['address']) ? 'is-invalid' : ''; ?>"
                            placeholder="Enter your address"
                            rows="2"
                            required
                        ><?php echo htmlspecialchars($formData['address'] ?? ''); ?></textarea>
                        <?php if (isset($errors['address'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['address']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="city">
                            <i class="fas fa-city"></i> City *
                        </label>
                        <input 
                            type="text" 
                            id="city" 
                            name="city" 
                            class="form-control <?php echo isset($errors['city']) ? 'is-invalid' : ''; ?>"
                            value="<?php echo htmlspecialchars($formData['city'] ?? ''); ?>"
                            placeholder="Enter your city"
                            required
                        >
                        <?php if (isset($errors['city'])): ?>
                            <div class="invalid-feedback"><?php echo $errors['city']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-check">
                            <input type="checkbox" name="terms" value="1" required>
                            <span>I agree to the <a href="terms.php" target="_blank">Terms & Conditions</a></span>
                        </label>
                        <?php if (isset($errors['terms'])): ?>
                            <div class="invalid-feedback d-block"><?php echo $errors['terms']; ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </form>
                
                <div class="auth-footer">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
                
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
    </div>
</body>
</html>
