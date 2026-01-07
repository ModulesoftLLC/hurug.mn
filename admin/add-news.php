<?php
/**
 * Мэдээ нэмэх хуудас
 * Add News Page
 */

require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'Мэдээ нэмэх';
$categories = getAllCategories();

$errors = [];
$success = false;

// Form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Өгөгдөл авах
    $title = trim($_POST['title'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = $_POST['content'] ?? '';
    $categoryId = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $isPublished = isset($_POST['is_published']) ? 1 : 0;
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    
    // Validation
    if (empty($title)) {
        $errors[] = 'Гарчиг оруулна уу.';
    }
    if (empty($summary)) {
        $errors[] = 'Товч тайлбар оруулна уу.';
    }
    if (empty($content)) {
        $errors[] = 'Бүрэн текст оруулна уу.';
    }
    
    // Зураг upload
    $imagePath = null;
    if (!empty($_FILES['image']['name'])) {
        $result = uploadFile($_FILES['image'], 'image');
        if ($result['success']) {
            $imagePath = $result['filename'];
        } else {
            $errors[] = $result['message'];
        }
    }
    
    // Видео upload
    $videoPath = null;
    if (!empty($_FILES['video']['name'])) {
        $result = uploadFile($_FILES['video'], 'video');
        if ($result['success']) {
            $videoPath = $result['filename'];
        } else {
            $errors[] = $result['message'];
        }
    }
    
    // Хадгалах
    if (empty($errors)) {
        try {
            $pdo = getConnection();
            $slug = createSlug($title);
            
            $stmt = $pdo->prepare("INSERT INTO news (category_id, title, slug, summary, content, image, video, is_published, is_featured, admin_id) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $categoryId,
                $title,
                $slug,
                $summary,
                $content,
                $imagePath,
                $videoPath,
                $isPublished,
                $isFeatured,
                $_SESSION['admin_id']
            ]);
            
            setFlashMessage('success', 'Мэдээ амжилттай нэмэгдлээ!');
            header('Location: news-list.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Мэдээ хадгалахад алдаа гарлаа: ' . $e->getMessage();
        }
    }
}

include 'includes/admin-header.php';
?>

<div class="admin-header">
    <h1 class="admin-title">Мэдээ нэмэх</h1>
    <a href="news-list.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Буцах
    </a>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-error">
    <ul style="margin:0; padding-left: 1.25rem;">
        <?php foreach ($errors as $error): ?>
        <li><?php echo sanitize($error); ?></li>
        <?php endforeach; ?>
    </ul>
    <button class="alert-close">&times;</button>
</div>
<?php endif; ?>

<div class="admin-form-card">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label class="form-label" for="title">Гарчиг *</label>
            <input type="text" 
                   id="title" 
                   name="title" 
                   class="form-input" 
                   placeholder="Мэдээний гарчиг"
                   value="<?php echo isset($_POST['title']) ? sanitize($_POST['title']) : ''; ?>"
                   required>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="category_id">Ангилал</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">-- Ангилал сонгох --</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo sanitize($cat['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Тохиргоо</label>
                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_published" value="1" <?php echo (!isset($_POST['is_published']) || isset($_POST['is_published'])) ? 'checked' : ''; ?>>
                        <span class="checkbox-text">Нийтлэх</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_featured" value="1" <?php echo isset($_POST['is_featured']) ? 'checked' : ''; ?>>
                        <span class="checkbox-text">Онцлох</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="summary">Товч тайлбар *</label>
            <textarea id="summary" 
                      name="summary" 
                      class="form-textarea" 
                      placeholder="Мэдээний товч тайлбар (1-2 өгүүлбэр)"
                      style="min-height: 100px;"
                      required><?php echo isset($_POST['summary']) ? sanitize($_POST['summary']) : ''; ?></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="content">Бүрэн текст *</label>
            <textarea id="content" 
                      name="content" 
                      class="form-textarea" 
                      placeholder="Мэдээний бүрэн текст (HTML дэмжинэ)"
                      style="min-height: 300px;"
                      required><?php echo isset($_POST['content']) ? $_POST['content'] : ''; ?></textarea>
            <small style="color: var(--text-muted);">HTML tag ашиглаж болно: &lt;p&gt;, &lt;h2&gt;, &lt;h3&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;em&gt; гэх мэт.</small>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Зураг</label>
                <div class="file-upload" onclick="document.getElementById('image').click()">
                    <i class="fas fa-image file-upload-icon"></i>
                    <div class="file-upload-text">Зураг сонгох</div>
                    <div class="file-upload-hint">JPG, PNG, GIF, WebP (Max: 50MB)</div>
                    <input type="file" 
                           id="image" 
                           name="image" 
                           accept="image/*" 
                           style="display: none;"
                           onchange="previewImage(this, 'imagePreview')">
                </div>
                <img id="imagePreview" class="preview-image" style="display: none;">
            </div>
            
            <div class="form-group">
                <label class="form-label">Видео</label>
                <div class="file-upload" onclick="document.getElementById('video').click()">
                    <i class="fas fa-video file-upload-icon"></i>
                    <div class="file-upload-text">Видео сонгох</div>
                    <div class="file-upload-hint">MP4, WebM, OGG (Max: 50MB)</div>
                    <input type="file" 
                           id="video" 
                           name="video" 
                           accept="video/*" 
                           style="display: none;"
                           onchange="previewVideo(this, 'videoPreview')">
                </div>
                <video id="videoPreview" class="preview-video" controls style="display: none;"></video>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Хадгалах
            </button>
            <a href="news-list.php" class="btn btn-secondary btn-lg">
                <i class="fas fa-times"></i> Цуцлах
            </a>
        </div>
    </form>
</div>

<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewVideo(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const url = URL.createObjectURL(input.files[0]);
        preview.src = url;
        preview.style.display = 'block';
    }
}
</script>

<?php include 'includes/admin-footer.php'; ?>

