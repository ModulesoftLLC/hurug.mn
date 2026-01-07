<?php
/**
 * Туслах функцууд
 * Helper Functions
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Текстийг slug болгон хөрвүүлэх
 */
function createSlug($text) {
    // Монгол үсгүүдийг латинаар солих
    $mongolian = ['а','б','в','г','д','е','ё','ж','з','и','й','к','л','м','н','о','ө','п','р','с','т','у','ү','ф','х','ц','ч','ш','щ','ъ','ы','ь','э','ю','я'];
    $latin = ['a','b','v','g','d','e','yo','j','z','i','i','k','l','m','n','o','u','p','r','s','t','u','u','f','kh','ts','ch','sh','sh','','y','','e','yu','ya'];
    
    $text = mb_strtolower($text, 'UTF-8');
    $text = str_replace($mongolian, $latin, $text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    $text = trim($text, '-');
    
    return $text . '-' . time();
}

/**
 * XSS халдлагаас хамгаалах
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Огноог форматлах
 */
function formatDate($date, $format = 'Y.m.d H:i') {
    return date($format, strtotime($date));
}

/**
 * Огноог харьцангуй хугацаагаар харуулах
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    // Хэрэв ирээдүйн цаг бол (сөрөг утга) - "Дөнгөж сая" гэж харуулах
    if ($diff < 0) {
        return 'Дөнгөж сая';
    }
    
    if ($diff < 60) {
        return 'Дөнгөж сая';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' минутын өмнө';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' цагийн өмнө';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' өдрийн өмнө';
    } else {
        return formatDate($datetime, 'Y.m.d');
    }
}

/**
 * Текстийг тодорхой урттай болгон хасах
 */
function truncate($text, $length = 100) {
    $text = strip_tags($text);
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . '...';
}

/**
 * Файл upload хийх
 */
function uploadFile($file, $type = 'image') {
    // Алдаа шалгах
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Файл байршуулахад алдаа гарлаа.'];
    }
    
    // Файлын хэмжээ шалгах
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'Файлын хэмжээ хэтэрсэн байна. (Max: 50MB)'];
    }
    
    // Файлын төрөл шалгах
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    
    if ($type === 'image') {
        if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
            return ['success' => false, 'message' => 'Зөвхөн JPG, PNG, GIF, WebP зураг оруулна уу.'];
        }
        $folder = 'images/';
    } else {
        if (!in_array($mimeType, ALLOWED_VIDEO_TYPES)) {
            return ['success' => false, 'message' => 'Зөвхөн MP4, WebM, OGG видео оруулна уу.'];
        }
        $folder = 'videos/';
    }
    
    // Хавтас үүсгэх
    $uploadDir = UPLOAD_PATH . $folder;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Өвөрмөц нэр үүсгэх
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Файл хуулах
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $folder . $filename];
    }
    
    return ['success' => false, 'message' => 'Файл хадгалахад алдаа гарлаа.'];
}

/**
 * Файл устгах
 */
function deleteFile($filename) {
    $filepath = UPLOAD_PATH . $filename;
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

/**
 * Админ нэвтэрсэн эсэхийг шалгах
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Админ шаардлагатай хуудсанд нэвтрүүлэх
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Бүх мэдээг авах
 */
function getAllNews($limit = null, $offset = 0, $categoryId = null, $featured = null) {
    $pdo = getConnection();
    
    $sql = "SELECT n.*, c.name as category_name, c.slug as category_slug 
            FROM news n 
            LEFT JOIN categories c ON n.category_id = c.id 
            WHERE n.is_published = 1";
    
    $params = [];
    
    if ($categoryId) {
        $sql .= " AND n.category_id = ?";
        $params[] = $categoryId;
    }
    
    if ($featured !== null) {
        $sql .= " AND n.is_featured = ?";
        $params[] = $featured;
    }
    
    $sql .= " ORDER BY n.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
        if ($offset) {
            $sql .= " OFFSET " . (int)$offset;
        }
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Нэг мэдээг ID-аар авах
 */
function getNewsById($id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT n.*, c.name as category_name, c.slug as category_slug 
                           FROM news n 
                           LEFT JOIN categories c ON n.category_id = c.id 
                           WHERE n.id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Мэдээний үзсэн тоог нэмэгдүүлэх
 */
function incrementViews($id) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("UPDATE news SET views = views + 1 WHERE id = ?");
    $stmt->execute([$id]);
}

/**
 * Бүх ангилал авах
 */
function getAllCategories() {
    $pdo = getConnection();
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    return $stmt->fetchAll();
}

/**
 * Ангиллаар мэдээ тоолох
 */
function countNewsByCategory($categoryId) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM news WHERE category_id = ? AND is_published = 1");
    $stmt->execute([$categoryId]);
    return $stmt->fetchColumn();
}

/**
 * Нийт мэдээний тоо
 */
function getTotalNewsCount($categoryId = null) {
    $pdo = getConnection();
    $sql = "SELECT COUNT(*) FROM news WHERE is_published = 1";
    $params = [];
    
    if ($categoryId) {
        $sql .= " AND category_id = ?";
        $params[] = $categoryId;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

/**
 * Хамгийн их үзсэн мэдээнүүд
 */
function getMostViewedNews($limit = 5) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT n.*, c.name as category_name 
                           FROM news n 
                           LEFT JOIN categories c ON n.category_id = c.id 
                           WHERE n.is_published = 1 
                           ORDER BY n.views DESC 
                           LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

/**
 * Холбоотой мэдээнүүд
 */
function getRelatedNews($newsId, $categoryId, $limit = 4) {
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT n.*, c.name as category_name 
                           FROM news n 
                           LEFT JOIN categories c ON n.category_id = c.id 
                           WHERE n.id != ? AND n.category_id = ? AND n.is_published = 1 
                           ORDER BY n.created_at DESC 
                           LIMIT ?");
    $stmt->execute([$newsId, $categoryId, $limit]);
    return $stmt->fetchAll();
}

/**
 * Мэдээ хайх
 */
function searchNews($query, $limit = 20) {
    $pdo = getConnection();
    $searchTerm = '%' . $query . '%';
    $stmt = $pdo->prepare("SELECT n.*, c.name as category_name 
                           FROM news n 
                           LEFT JOIN categories c ON n.category_id = c.id 
                           WHERE n.is_published = 1 
                           AND (n.title LIKE ? OR n.summary LIKE ? OR n.content LIKE ?)
                           ORDER BY n.created_at DESC 
                           LIMIT ?");
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $limit]);
    return $stmt->fetchAll();
}

/**
 * Flash message тохируулах
 */
function setFlashMessage($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Flash message авах
 */
function getFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

