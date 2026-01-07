<?php
/**
 * Admin Header
 */
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?>Админ | <?php echo SITE_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <!-- Mobile Menu Overlay -->
    <div class="admin-overlay" id="adminOverlay" onclick="toggleAdminMenu()"></div>
    
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="admin-sidebar-header">
                <div>
                    <div class="admin-logo"><?php echo SITE_NAME; ?></div>
                    <div class="admin-subtitle">Удирдлага</div>
                </div>
                <button class="admin-sidebar-close" onclick="toggleAdminMenu()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <nav class="admin-nav">
                <a href="index.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Дашбоард</span>
                </a>
                <a href="news-list.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'news-list.php' ? 'active' : ''; ?>">
                    <i class="fas fa-newspaper"></i>
                    <span>Мэдээнүүд</span>
                </a>
                <a href="add-news.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'add-news.php' ? 'active' : ''; ?>">
                    <i class="fas fa-plus-circle"></i>
                    <span>Мэдээ нэмэх</span>
                </a>
                <a href="categories.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-folder"></i>
                    <span>Ангилал</span>
                </a>
                <a href="<?php echo SITE_URL; ?>" class="admin-nav-link" target="_blank">
                    <i class="fas fa-external-link-alt"></i>
                    <span>Сайт харах</span>
                </a>
                <a href="logout.php" class="admin-nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Гарах</span>
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <!-- Mobile Top Bar -->
            <div class="admin-mobile-topbar">
                <button class="admin-menu-toggle" onclick="toggleAdminMenu()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="admin-mobile-logo"><?php echo SITE_NAME; ?></div>
                <a href="add-news.php" class="admin-mobile-add" title="Мэдээ нэмэх">
                    <i class="fas fa-plus"></i>
                </a>
            </div>
            
            <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?php echo $flash['type']; ?>">
                <?php echo $flash['message']; ?>
                <button class="alert-close">&times;</button>
            </div>
            <?php endif; ?>

