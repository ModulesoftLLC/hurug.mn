<?php
/**
 * Админ дашбоард
 * Admin Dashboard
 */

require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'Дашбоард';

// Статистик
$pdo = getConnection();

// Нийт мэдээний тоо
$totalNews = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();

// Нийтлэгдсэн мэдээ
$publishedNews = $pdo->query("SELECT COUNT(*) FROM news WHERE is_published = 1")->fetchColumn();

// Нийт үзсэн тоо
$totalViews = $pdo->query("SELECT SUM(views) FROM news")->fetchColumn() ?: 0;

// Ангилалын тоо
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

// Сүүлийн мэдээнүүд
$recentNews = $pdo->query("SELECT n.*, c.name as category_name 
                           FROM news n 
                           LEFT JOIN categories c ON n.category_id = c.id 
                           ORDER BY n.created_at DESC 
                           LIMIT 10")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="admin-header">
    <h1 class="admin-title">Дашбоард</h1>
    <div class="admin-user">
        <span class="admin-user-name"><?php echo sanitize($_SESSION['admin_name']); ?></span>
        <a href="logout.php" class="btn btn-secondary" title="Гарах">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="admin-stats">
    <div class="stat-card">
        <div class="stat-card-icon blue">
            <i class="fas fa-newspaper"></i>
        </div>
        <div class="stat-card-value"><?php echo number_format($totalNews); ?></div>
        <div class="stat-card-label">Нийт мэдээ</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon green">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-card-value"><?php echo number_format($publishedNews); ?></div>
        <div class="stat-card-label">Нийтлэгдсэн</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon yellow">
            <i class="fas fa-eye"></i>
        </div>
        <div class="stat-card-value"><?php echo number_format($totalViews); ?></div>
        <div class="stat-card-label">Нийт үзсэн</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon red">
            <i class="fas fa-folder"></i>
        </div>
        <div class="stat-card-value"><?php echo number_format($totalCategories); ?></div>
        <div class="stat-card-label">Ангилал</div>
    </div>
</div>

<!-- Recent News Table -->
<div class="admin-table-wrapper">
    <div class="admin-table-header">
        <h2 class="admin-table-title">Сүүлийн мэдээнүүд</h2>
        <a href="add-news.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Мэдээ нэмэх
        </a>
    </div>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>Зураг</th>
                <th>Гарчиг</th>
                <th>Ангилал</th>
                <th>Үзсэн</th>
                <th>Огноо</th>
                <th>Төлөв</th>
                <th>Үйлдэл</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentNews as $item): ?>
            <tr>
                <td>
                    <?php if ($item['image']): ?>
                    <img src="../uploads/<?php echo sanitize($item['image']); ?>" class="table-image" alt="">
                    <?php else: ?>
                    <div class="table-image placeholder-image"><i class="fas fa-image"></i></div>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="table-title"><?php echo sanitize($item['title']); ?></span>
                </td>
                <td><?php echo sanitize($item['category_name'] ?? '-'); ?></td>
                <td><?php echo number_format($item['views']); ?></td>
                <td><?php echo formatDate($item['created_at'], 'Y.m.d'); ?></td>
                <td>
                    <span class="status-badge <?php echo $item['is_published'] ? 'published' : 'draft'; ?>">
                        <?php echo $item['is_published'] ? 'Нийтлэгдсэн' : 'Ноорог'; ?>
                    </span>
                </td>
                <td>
                    <div class="table-actions">
                        <a href="edit-news.php?id=<?php echo $item['id']; ?>" class="btn-action edit" title="Засах">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="delete-news.php?id=<?php echo $item['id']; ?>" 
                           class="btn-action delete" 
                           title="Устгах"
                           onclick="return confirm('Энэ мэдээг устгахдаа итгэлтэй байна уу?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/admin-footer.php'; ?>

