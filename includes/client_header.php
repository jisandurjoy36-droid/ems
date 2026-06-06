<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - My Account' : 'My Account'; ?> - <?php echo APP_NAME; ?></title>
    
    <link rel="icon" type="image/png" href="<?php echo ASSETS_PATH; ?>/images/favicon.png">
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/main.css">
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/client.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php if (isset($additionalCSS)) echo $additionalCSS; ?>
</head>
<body class="client-body">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-star"></i>
                <span>My Account</span>
            </div>
        </div>
        
        <div class="sidebar-user">
            <div class="user-avatar">
                <?php if (!empty($clientData['photo'])): ?>
                    <img src="<?php echo UPLOAD_URL . '/profiles/' . $clientData['photo']; ?>" alt="Client">
                <?php else: ?>
                    <i class="fas fa-user"></i>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h4><?php echo htmlspecialchars($clientData['full_name']); ?></h4>
                <p>Client Account</p>
            </div>
        </div>
        
        <nav class="sidebar-menu">
            <ul>
                <li>
                    <a href="<?php echo APP_URL; ?>/client/dashboard/">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/client/bookings/">
                        <i class="fas fa-calendar-check"></i>
                        <span>My Bookings</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/packages.php">
                        <i class="fas fa-box"></i>
                        <span>Browse Packages</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/client/payments/">
                        <i class="fas fa-credit-card"></i>
                        <span>Payments</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/client/notifications/">
                        <i class="fas fa-bell"></i>
                        <span>Notifications</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/client/profile/">
                        <i class="fas fa-user-cog"></i>
                        <span>Profile Settings</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="sidebar-footer">
            <a href="<?php echo APP_URL; ?>" class="sidebar-link">
                <i class="fas fa-globe"></i>
                <span>View Website</span>
            </a>
            <a href="<?php echo APP_URL; ?>/logout.php" class="sidebar-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>
    
    <main class="main-content">
        <header class="topbar">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="topbar-left">
                <h1 class="page-title"><?php echo isset($pageTitle) ? $pageTitle : 'Dashboard'; ?></h1>
            </div>
            
            <div class="topbar-right">
                <div class="topbar-item notifications">
                    <button class="topbar-btn">
                        <i class="fas fa-bell"></i>
                        <span class="badge">1</span>
                    </button>
                </div>
                
                <div class="topbar-item">
                    <a href="<?php echo APP_URL; ?>/contact.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-headset"></i> Contact Support
                    </a>
                </div>
            </div>
        </header>
        
        <div class="content-wrapper">
            <?php displayFlashMessage(); ?>
