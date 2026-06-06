<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - Admin Dashboard' : 'Admin Dashboard'; ?> - <?php echo APP_NAME; ?></title>
    
    <link rel="icon" type="image/png" href="<?php echo ASSETS_PATH; ?>/images/favicon.png">
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/main.css">
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php if (isset($additionalCSS)) echo $additionalCSS; ?>
</head>
<body class="admin-body">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-star"></i>
                <span>Shrabon Admin</span>
            </div>
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="sidebar-user">
            <div class="user-avatar">
                <?php if (!empty($adminData['photo'])): ?>
                    <img src="<?php echo UPLOAD_URL . '/profiles/' . $adminData['photo']; ?>" alt="Admin">
                <?php else: ?>
                    <i class="fas fa-user-shield"></i>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h4><?php echo htmlspecialchars($adminData['full_name']); ?></h4>
                <p>Administrator</p>
            </div>
        </div>
        
        <nav class="sidebar-menu">
            <ul>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/dashboard/">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/bookings/">
                        <i class="fas fa-calendar-check"></i>
                        <span>Bookings</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/packages/">
                        <i class="fas fa-box"></i>
                        <span>Packages</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/services/">
                        <i class="fas fa-concierge-bell"></i>
                        <span>Services</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/clients/">
                        <i class="fas fa-users"></i>
                        <span>Clients</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/staff/">
                        <i class="fas fa-user-tie"></i>
                        <span>Staff</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/vendors/">
                        <i class="fas fa-truck"></i>
                        <span>Vendors</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/payments/">
                        <i class="fas fa-dollar-sign"></i>
                        <span>Payments</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/gallery/">
                        <i class="fas fa-images"></i>
                        <span>Gallery</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/testimonials/">
                        <i class="fas fa-star"></i>
                        <span>Testimonials</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/reports/">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/admin/settings/">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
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
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <header class="topbar">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="topbar-left">
                <h1 class="page-title"><?php echo isset($pageTitle) ? $pageTitle : 'Dashboard'; ?></h1>
            </div>
            
            <div class="topbar-right">
                <div class="topbar-item notifications">
                    <button class="topbar-btn" id="notificationBtn">
                        <i class="fas fa-bell"></i>
                        <span class="badge">3</span>
                    </button>
                </div>
                
                <div class="topbar-item user-menu">
                    <button class="topbar-btn user-btn" id="userMenuBtn">
                        <?php if (!empty($adminData['photo'])): ?>
                            <img src="<?php echo UPLOAD_URL . '/profiles/' . $adminData['photo']; ?>" alt="Admin" class="user-avatar-small">
                        <?php else: ?>
                            <i class="fas fa-user-circle"></i>
                        <?php endif; ?>
                        <span><?php echo htmlspecialchars($adminData['full_name']); ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    
                    <div class="dropdown-menu" id="userDropdown">
                        <a href="<?php echo APP_URL; ?>/admin/profile.php"><i class="fas fa-user"></i> Profile</a>
                        <a href="<?php echo APP_URL; ?>/admin/settings/"><i class="fas fa-cog"></i> Settings</a>
                        <hr>
                        <a href="<?php echo APP_URL; ?>/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Page Content -->
        <div class="content-wrapper">
            <?php displayFlashMessage(); ?>
