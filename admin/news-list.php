<?php
/**
 * Мэдээний жагсаалт (Админ)
 * News List - Admin
 */

require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'Мэдээнүүд';

// Хуудаслалт
$perPage = 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Шүүлтүүр
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$pdo = getConnection();

// Нийт тоо
$countSql = "SELECT COUNT(*) FROM news n WHERE 1=1";
$params = [];

if ($categoryId) {
    $countSql .= " AND n.category_id = ?";
    $params[] = $categoryId;
}
if ($search) {
    $countSql .= " AND (n.title LIKE ? OR n.summary LIKE ?)";
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$totalNews = $stmt->fetchColumn();
$totalPages = ceil($totalNews / $perPage);

// Мэдээнүүд
$sql = "SELECT n.*, c.name as category_name 
        FROM news n 
        LEFT JOIN categories c ON n.category_id = c.id 
        WHERE 1=1";

if ($categoryId) {
    $sql .= " AND n.category_id = ?";
}
if ($search) {
    $sql .= " AND (n.title LIKE ? OR n.summary LIKE ?)";
}

$sql .= " ORDER BY n.created_at DESC LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$news = $stmt->fetchAll();

$categories = getAllCategories();

include 'includes/admin-header.php';
?>

<div class="admin-header">
    <h1 class="admin-title">Мэдээнүүд (<?php echo number_format($totalNews); ?>)</h1>
    <a href="add-news.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Мэдээ нэмэх
    </a>
</div>

<!-- Filters -->
<div class="admin-form-card" style="margin-bottom: 1.5rem; padding: 1rem 1.5rem;">
    <form method="GET" style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
        <input type="text" 
               name="search" 
               class="form-input" 
               placeholder="Хайх..." 
               style="max-width: 250px;"
               value="<?php echo sanitize($search); ?>">
        
        <select name="category" class="form-select" style="max-width: 200px;">
            <option value="">Бүх ангилал</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['id']; ?>" <?php echo $categoryId == $cat['id'] ? 'selected' : ''; ?>>
                <?php echo sanitize($cat['name']); ?>
            </option>
            <?php endforeach; ?>
        </select>
        
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Хайх
        </button>
        
        <?php if ($search || $categoryId): ?>
        <a href="news-list.php" class="btn btn-secondary">
            <i class="fas fa-times"></i> Цэвэрлэх
        </a>
        <?php endif; ?>
    </form>
</div>

<!-- News Table -->
<div class="admin-table-wrapper">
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
            <?php if (empty($news)): ?>
            <tr>
                <td colspan="7" style="text-align: center; padding: 2rem;">
                    Мэдээ олдсонгүй.
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($news as $item): ?>
            <tr>
                <td>
                    <?php if ($item['image']): ?>
                    <img src="../uploads/<?php echo sanitize($item['image']); ?>" class="table-image" alt="">
                    <?php else: ?>
                    <div class="table-image placeholder-image"><i class="fas fa-image"></i></div>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="table-title" title="<?php echo sanitize($item['title']); ?>">
                        <?php echo sanitize(truncate($item['title'], 60)); ?>
                    </span>
                    <?php if ($item['is_featured']): ?>
                    <span style="color: var(--accent-color); margin-left: 0.5rem;" title="Онцлох">
                        <i class="fas fa-star"></i>
                    </span>
                    <?php endif; ?>
                    <?php if ($item['video']): ?>
                    <span style="color: var(--secondary-color); margin-left: 0.5rem;" title="Видеотой">
                        <i class="fas fa-video"></i>
                    </span>
                    <?php endif; ?>
                </td>
                <td><?php echo sanitize($item['category_name'] ?? '-'); ?></td>
                <td><?php echo number_format($item['views']); ?></td>
                <td><?php echo formatDate($item['created_at'], 'Y.m.d H:i'); ?></td>
                <td>
                    <span class="status-badge <?php echo $item['is_published'] ? 'published' : 'draft'; ?>">
                        <?php echo $item['is_published'] ? 'Нийтлэгдсэн' : 'Ноорог'; ?>
                    </span>
                </td>
                <td>
                    <div class="table-actions">
                        <a href="<?php echo SITE_URL; ?>/news.php?id=<?php echo $item['id']; ?>" 
                           class="btn-action" 
                           style="background: #d1fae5; color: #059669;"
                           title="Үзэх"
                           target="_blank">
                            <i class="fas fa-eye"></i>
                        </a>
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
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<nav class="pagination" style="margin-top: 1.5rem;">
    <?php if ($page > 1): ?>
    <a href="?page=<?php echo $page - 1; ?><?php echo $categoryId ? '&category=' . $categoryId : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="pagination-link">
        <i class="fas fa-chevron-left"></i>
    </a>
    <?php endif; ?>
    
    <?php
    $start = max(1, $page - 2);
    $end = min($totalPages, $page + 2);
    
    for ($i = $start; $i <= $end; $i++):
    ?>
    <a href="?page=<?php echo $i; ?><?php echo $categoryId ? '&category=' . $categoryId : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
       class="pagination-link <?php echo $i === $page ? 'active' : ''; ?>">
        <?php echo $i; ?>
    </a>
    <?php endfor; ?>
    
    <?php if ($page < $totalPages): ?>
    <a href="?page=<?php echo $page + 1; ?><?php echo $categoryId ? '&category=' . $categoryId : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="pagination-link">
        <i class="fas fa-chevron-right"></i>
    </a>
    <?php endif; ?>
</nav>
<?php endif; ?>

<?php include 'includes/admin-footer.php'; ?>

