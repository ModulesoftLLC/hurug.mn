<?php
/**
 * Ангилал удирдах хуудас
 * Categories Management
 */

require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'Ангилал';

$pdo = getConnection();
$errors = [];
$editCategory = null;

// Ангилал засах
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$editId]);
    $editCategory = $stmt->fetch();
}

// Form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
    
    if (empty($name)) {
        $errors[] = 'Ангиллын нэр оруулна уу.';
    }
    
    if (empty($errors)) {
        try {
            $slug = createSlug($name);
            
            if ($categoryId) {
                // Засах
                $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?");
                $stmt->execute([$name, $slug, $description, $categoryId]);
                setFlashMessage('success', 'Ангилал шинэчлэгдлээ!');
            } else {
                // Шинэ
                $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
                $stmt->execute([$name, $slug, $description]);
                setFlashMessage('success', 'Ангилал нэмэгдлээ!');
            }
            
            header('Location: categories.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Хадгалахад алдаа гарлаа.';
        }
    }
}

// Ангилал устгах
if (isset($_GET['delete'])) {
    $deleteId = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$deleteId]);
        setFlashMessage('success', 'Ангилал устгагдлаа!');
    } catch (PDOException $e) {
        setFlashMessage('error', 'Устгахад алдаа гарлаа.');
    }
    header('Location: categories.php');
    exit;
}

// Бүх ангилал
$categories = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM news WHERE category_id = c.id) as news_count 
                           FROM categories c 
                           ORDER BY c.name")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="admin-header">
    <h1 class="admin-title">Ангилал</h1>
</div>

<div class="categories-layout">
    <!-- Add/Edit Form -->
    <div class="admin-form-card">
        <h3 style="margin-bottom: 1.5rem;"><?php echo $editCategory ? 'Ангилал засах' : 'Шинэ ангилал'; ?></h3>
        
        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
            <div><?php echo sanitize($error); ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <?php if ($editCategory): ?>
            <input type="hidden" name="category_id" value="<?php echo $editCategory['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label class="form-label" for="name">Нэр *</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       class="form-input" 
                       placeholder="Ангиллын нэр"
                       value="<?php echo $editCategory ? sanitize($editCategory['name']) : ''; ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="description">Тайлбар</label>
                <textarea id="description" 
                          name="description" 
                          class="form-textarea" 
                          placeholder="Ангиллын тайлбар"
                          style="min-height: 100px;"><?php echo $editCategory ? sanitize($editCategory['description']) : ''; ?></textarea>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Хадгалах
                </button>
                <?php if ($editCategory): ?>
                <a href="categories.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Цуцлах
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    
    <!-- Categories List -->
    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Нэр</th>
                    <th>Тайлбар</th>
                    <th>Мэдээ</th>
                    <th>Үйлдэл</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 2rem;">
                        Ангилал байхгүй байна.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td>
                        <strong><?php echo sanitize($cat['name']); ?></strong>
                    </td>
                    <td style="color: var(--text-muted);">
                        <?php echo sanitize(truncate($cat['description'] ?? '-', 50)); ?>
                    </td>
                    <td>
                        <span class="status-badge published"><?php echo $cat['news_count']; ?></span>
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="?edit=<?php echo $cat['id']; ?>" class="btn-action edit" title="Засах">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if ($cat['news_count'] == 0): ?>
                            <a href="?delete=<?php echo $cat['id']; ?>" 
                               class="btn-action delete" 
                               title="Устгах"
                               onclick="return confirm('Энэ ангиллыг устгахдаа итгэлтэй байна уу?')">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/admin-footer.php'; ?>

