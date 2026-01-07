<?php
/**
 * Мэдээ засах хуудас
 * Edit News Page
 */

require_once '../includes/functions.php';
requireLogin();

$pageTitle = 'Мэдээ засах';
$categories = getAllCategories();

// Мэдээний ID
$newsId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$newsId) {
    header('Location: news-list.php');
    exit;
}

// Мэдээг авах
$pdo = getConnection();
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$newsId]);
$news = $stmt->fetch();

if (!$news) {
    setFlashMessage('error', 'Мэдээ олдсонгүй.');
    header('Location: news-list.php');
    exit;
}

$errors = [];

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
    $imagePath = $news['image'];
    if (!empty($_FILES['image']['name'])) {
        $result = uploadFile($_FILES['image'], 'image');
        if ($result['success']) {
            // Хуучин зургийг устгах
            if ($news['image']) {
                deleteFile($news['image']);
            }
            $imagePath = $result['filename'];
        } else {
            $errors[] = $result['message'];
        }
    }
    
    // Зураг устгах
    if (isset($_POST['delete_image']) && $news['image']) {
        deleteFile($news['image']);
        $imagePath = null;
    }
    
    // Видео upload
    $videoPath = $news['video'];
    if (!empty($_FILES['video']['name'])) {
        $result = uploadFile($_FILES['video'], 'video');
        if ($result['success']) {
            // Хуучин видеог устгах
            if ($news['video']) {
                deleteFile($news['video']);
            }
            $videoPath = $result['filename'];
        } else {
            $errors[] = $result['message'];
        }
    }
    
    // Видео устгах
    if (isset($_POST['delete_video']) && $news['video']) {
        deleteFile($news['video']);
        $videoPath = null;
    }
    
    // Хадгалах
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE news SET 
                                   category_id = ?, 
                                   title = ?, 
                                   summary = ?, 
                                   content = ?, 
                                   image = ?, 
                                   video = ?, 
                                   is_published = ?, 
                                   is_featured = ? 
                                   WHERE id = ?");
            $stmt->execute([
                $categoryId,
                $title,
                $summary,
                $content,
                $imagePath,
                $videoPath,
                $isPublished,
                $isFeatured,
                $newsId
            ]);
            
            setFlashMessage('success', 'Мэдээ амжилттай шинэчлэгдлээ!');
            header('Location: news-list.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Мэдээ хадгалахад алдаа гарлаа.';
        }
    }
}

include 'includes/admin-header.php';
?>

<div class="admin-header">
    <h1 class="admin-title">Мэдээ засах</h1>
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
                   value="<?php echo sanitize($news['title']); ?>"
                   required>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="category_id">Ангилал</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">-- Ангилал сонгох --</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $news['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo sanitize($cat['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Тохиргоо</label>
                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_published" value="1" <?php echo $news['is_published'] ? 'checked' : ''; ?>>
                        <span class="checkbox-text">Нийтлэх</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_featured" value="1" <?php echo $news['is_featured'] ? 'checked' : ''; ?>>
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
                      placeholder="Мэдээний товч тайлбар"
                      style="min-height: 100px;"
                      required><?php echo sanitize($news['summary']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label class="form-label" for="content">Бүрэн текст *</label>
            <textarea id="content" 
                      name="content" 
                      class="form-textarea" 
                      placeholder="Мэдээний бүрэн текст"
                      style="min-height: 300px;"
                      required><?php echo $news['content']; ?></textarea>
            <small style="color: var(--text-muted);">HTML tag ашиглаж болно.</small>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Зураг</label>
                
                <?php if ($news['image']): ?>
                <div style="margin-bottom: 1rem; position: relative; display: inline-block;">
                    <img src="../uploads/<?php echo sanitize($news['image']); ?>" class="preview-image" style="display: block;">
                    <label style="margin-top: 0.5rem; display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: var(--text-muted);">
                        <input type="checkbox" name="delete_image" value="1">
                        Зургийг устгах
                    </label>
                </div>
                <?php endif; ?>
                
                <div class="file-upload" onclick="document.getElementById('image').click()">
                    <i class="fas fa-image file-upload-icon"></i>
                    <div class="file-upload-text"><?php echo $news['image'] ? 'Шинэ зураг сонгох' : 'Зураг сонгох'; ?></div>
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
                
                <?php if ($news['video']): ?>
                <div style="margin-bottom: 1rem;">
                    <video src="../uploads/<?php echo sanitize($news['video']); ?>" class="preview-video" controls style="display: block;"></video>
                    <label style="margin-top: 0.5rem; display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: var(--text-muted);">
                        <input type="checkbox" name="delete_video" value="1">
                        Видеог устгах
                    </label>
                </div>
                <?php endif; ?>
                
                <div class="file-upload" onclick="document.getElementById('video').click()">
                    <i class="fas fa-video file-upload-icon"></i>
                    <div class="file-upload-text"><?php echo $news['video'] ? 'Шинэ видео сонгох' : 'Видео сонгох'; ?></div>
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

