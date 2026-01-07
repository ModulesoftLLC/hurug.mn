<?php
/**
 * Мэдээ устгах
 * Delete News
 */

require_once '../includes/functions.php';
requireLogin();

// Мэдээний ID
$newsId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$newsId) {
    header('Location: news-list.php');
    exit;
}

try {
    $pdo = getConnection();
    
    // Мэдээг авах
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->execute([$newsId]);
    $news = $stmt->fetch();
    
    if (!$news) {
        setFlashMessage('error', 'Мэдээ олдсонгүй.');
        header('Location: news-list.php');
        exit;
    }
    
    // Файлуудыг устгах
    if ($news['image']) {
        deleteFile($news['image']);
    }
    if ($news['video']) {
        deleteFile($news['video']);
    }
    
    // Мэдээг устгах
    $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
    $stmt->execute([$newsId]);
    
    setFlashMessage('success', 'Мэдээ амжилттай устгагдлаа!');
} catch (PDOException $e) {
    setFlashMessage('error', 'Мэдээ устгахад алдаа гарлаа.');
}

header('Location: news-list.php');
exit;

