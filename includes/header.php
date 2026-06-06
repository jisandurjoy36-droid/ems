<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="<?php echo APP_NAME; ?> - Professional Event Management and Decoration Services">
    <meta name="keywords" content="event management, wedding planner, decoration, Bangladesh">
    <meta name="author" content="<?php echo APP_NAME; ?>">
    
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . APP_NAME : APP_NAME; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo ASSETS_PATH; ?>/images/favicon.png">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/main.css">
    <?php if (isset($additionalCSS)) echo $additionalCSS; ?>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <a href="<?php echo APP_URL; ?>" class="logo">
                    <i class="fas fa-star"></i>
                    <span>Shrabon Event</span>
                </a>
            </div>
            
            <button class="navbar-toggler" id="navToggler">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <div class="navbar-menu" id="navMenu">
                <ul class="navbar-nav">
                    <li><a href="<?php echo APP_URL; ?>/index.php" class="nav-link">Home</a></li>
                    <li><a href="<?php echo APP_URL; ?>/about.php" class="nav-link">About</a></li>
                    <li><a href="<?php echo APP_URL; ?>/services.php" class="nav-link">Services</a></li>
                    <li><a href="<?php echo APP_URL; ?>/packages.php" class="nav-link">Packages</a></li>
                    <li><a href="<?php echo APP_URL; ?>/gallery.php" class="nav-link">Gallery</a></li>
                    <li><a href="<?php echo APP_URL; ?>/contact.php" class="nav-link">Contact</a></li>
                    
                    <?php if (isLoggedIn()): ?>
                        <?php if (hasRole('admin')): ?>
                            <li><a href="<?php echo APP_URL; ?>/admin/dashboard/" class="nav-link">Dashboard</a></li>
                        <?php elseif (hasRole('staff')): ?>
                            <li><a href="<?php echo APP_URL; ?>/staff/dashboard/" class="nav-link">Dashboard</a></li>
                        <?php elseif (hasRole('client')): ?>
                            <li><a href="<?php echo APP_URL; ?>/client/dashboard/" class="nav-link">My Account</a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo APP_URL; ?>/logout.php" class="nav-link">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo APP_URL; ?>/login.php" class="nav-link btn-login">Login</a></li>
                        <?php if (ALLOW_REGISTRATION): ?>
                            <li><a href="<?php echo APP_URL; ?>/register.php" class="nav-link btn-register">Register</a></li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
