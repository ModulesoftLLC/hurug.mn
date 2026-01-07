<?php
/**
 * Database Configuration
 * MySQL холболтын тохиргоо
 */

// Монголын цагийн бүс тохируулах
date_default_timezone_set('Asia/Ulaanbaatar');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hurug_news');

// PDO холболт үүсгэх
function getConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        die("Өгөгдлийн сантай холбогдоход алдаа гарлаа: " . $e->getMessage());
    }
}

// Сайтын үндсэн тохиргоо
define('SITE_NAME', 'Hurug.mn');
define('SITE_URL', 'http://localhost/hurug.mn');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB

// Зөвшөөрөгдсөн файлын төрлүүд
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_VIDEO_TYPES', ['video/mp4', 'video/webm', 'video/ogg']);

// Session эхлүүлэх
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

