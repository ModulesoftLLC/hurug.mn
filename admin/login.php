<?php
/**
 * Админ нэвтрэх хуудас
 * Admin Login Page
 */

require_once '../includes/functions.php';

// Аль хэдийн нэвтэрсэн бол dashboard руу
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

// Нэвтрэх хүсэлт
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Нэвтрэх нэр болон нууц үг оруулна уу.';
    } else {
        try {
            $pdo = getConnection();
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            
            if ($admin && password_verify($password, $admin['password'])) {
                // Нэвтрэлт амжилттай
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_name'] = $admin['full_name'];
                
                setFlashMessage('success', 'Амжилттай нэвтэрлээ!');
                header('Location: index.php');
                exit;
            } else {
                $error = 'Нэвтрэх нэр эсвэл нууц үг буруу байна.';
            }
        } catch (PDOException $e) {
            $error = 'Системийн алдаа гарлаа. Дахин оролдоно уу.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ нэвтрэх | <?php echo SITE_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-logo">
            <div class="login-logo-text"><?php echo SITE_NAME; ?></div>
            <div class="login-logo-subtitle">Удирдлагын систем</div>
        </div>
        
        <h1 class="login-title">Нэвтрэх</h1>
        
        <?php if ($error): ?>
        <div class="alert alert-error">
            <span><?php echo sanitize($error); ?></span>
            <button class="alert-close">&times;</button>
        </div>
        <?php endif; ?>
        
        <form method="POST" class="login-form">
            <div class="form-group">
                <label class="form-label" for="username">
                    <i class="fas fa-user"></i> Нэвтрэх нэр
                </label>
                <input type="text" 
                       id="username" 
                       name="username" 
                       class="form-input" 
                       placeholder="Нэвтрэх нэрээ оруулна уу"
                       value="<?php echo isset($_POST['username']) ? sanitize($_POST['username']) : ''; ?>"
                       required
                       autofocus>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">
                    <i class="fas fa-lock"></i> Нууц үг
                </label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-input" 
                       placeholder="Нууц үгээ оруулна уу"
                       required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-lg login-btn">
                <i class="fas fa-sign-in-alt"></i> Нэвтрэх
            </button>
        </form>
        
        <div class="login-footer">
            <a href="<?php echo SITE_URL; ?>"><i class="fas fa-arrow-left"></i> Нүүр хуудас руу буцах</a>
        </div>
    </div>
    
    <script>
    // Alert close
    document.querySelectorAll('.alert-close').forEach(btn => {
        btn.addEventListener('click', function() {
            this.parentElement.style.display = 'none';
        });
    });
    </script>
</body>
</html>

