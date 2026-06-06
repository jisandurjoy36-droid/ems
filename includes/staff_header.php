<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - Staff Dashboard' : 'Staff Dashboard'; ?> - <?php echo APP_NAME; ?></title>
    
    <link rel="icon" type="image/png" href="<?php echo ASSETS_PATH; ?>/images/favicon.png">
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/main.css">
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>/css/staff.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php if (isset($additionalCSS)) echo $additionalCSS; ?>
</head>
<body class="staff-body">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-star"></i>
                <span>Staff Panel</span>
            </div>
        </div>
        
        <div class="sidebar-user">
            <div class="user-avatar">
                <?php if (!empty($staffData['photo'])): ?>
                    <img src="<?php echo UPLOAD_URL . '/profiles/' . $staffData['photo']; ?>" alt="Staff">
                <?php else: ?>
                    <i class="fas fa-user-tie"></i>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h4><?php echo htmlspecialchars($staffData['full_name']); ?></h4>
                <p><?php echo htmlspecialchars($staffData['position']); ?></p>
            </div>
        </div>
        
        <nav class="sidebar-menu">
            <ul>
                <li>
                    <a href="<?php echo APP_URL; ?>/staff/dashboard/">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/staff/events/">
                        <i class="fas fa-calendar"></i>
                        <span>My Events</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/staff/tasks/">
                        <i class="fas fa-tasks"></i>
                        <span>My Tasks</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/staff/clients/">
                        <i class="fas fa-users"></i>
                        <span>Clients</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo APP_URL; ?>/staff/vendors/">
                        <i class="fas fa-truck"></i>
                        <span>Vendors</span>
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
                        <span class="badge">2</span>
                    </button>
                </div>
                
                <div class="topbar-item user-menu">
                    <span><?php echo htmlspecialchars($staffData['full_name']); ?></span>
                </div>
            </div>
        </header>
        
        <div class="content-wrapper">
            <?php displayFlashMessage(); ?>
