<?php
/**
 * Мэдээний дэлгэрэнгүй хуудас
 * News Detail Page
 */

require_once 'includes/functions.php';

// Мэдээний ID авах
$newsId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$newsId) {
    header('Location: index.php');
    exit;
}

// Мэдээг авах
$news = getNewsById($newsId);

if (!$news || !$news['is_published']) {
    $pageTitle = 'Мэдээ олдсонгүй';
    require_once 'includes/header.php';
    echo '<div class="container"><div class="no-results"><i class="fas fa-exclamation-circle"></i><h2>Мэдээ олдсонгүй</h2><p>Уучлаарай, хайсан мэдээ олдсонгүй.</p><a href="index.php" class="btn btn-primary" style="margin-top:1rem;"><i class="fas fa-home"></i> Нүүр хуудас руу буцах</a></div></div>';
    require_once 'includes/footer.php';
    exit;
}

// Үзсэн тоог нэмэгдүүлэх
incrementViews($newsId);

// Холбоотой мэдээнүүд
$relatedNews = getRelatedNews($newsId, $news['category_id'], 4);

// Хамгийн их үзсэн мэдээнүүд
$popularNews = getMostViewedNews(5);

$pageTitle = $news['title'];
require_once 'includes/header.php';
?>

<div class="container">
    <div class="content-with-sidebar">
        <!-- Main Content -->
        <article class="news-detail">
            <header class="news-detail-header">
                <?php if ($news['category_name']): ?>
                <a href="index.php?category=<?php echo $news['category_id']; ?>" class="news-detail-category">
                    <?php echo sanitize($news['category_name']); ?>
                </a>
                <?php endif; ?>
                
                <h1 class="news-detail-title"><?php echo sanitize($news['title']); ?></h1>
                
                <div class="news-detail-meta">
                    <span>
                        <i class="far fa-calendar-alt"></i>
                        <?php echo formatDate($news['created_at'], 'Y оны m сарын d'); ?>
                    </span>
                    <span>
                        <i class="far fa-clock"></i>
                        <?php echo timeAgo($news['created_at']); ?>
                    </span>
                    <span>
                        <i class="far fa-eye"></i>
                        <?php echo number_format($news['views']); ?> үзсэн
                    </span>
                </div>
            </header>
            
            <!-- Featured Image -->
            <?php if ($news['image']): ?>
            <figure class="news-detail-image">
                <img src="uploads/<?php echo sanitize($news['image']); ?>" alt="<?php echo sanitize($news['title']); ?>">
            </figure>
            <?php endif; ?>
            
            <!-- Video -->
            <?php if ($news['video']): ?>
            <div class="news-detail-video">
                <video controls poster="<?php echo $news['image'] ? 'uploads/' . sanitize($news['image']) : ''; ?>">
                    <source src="uploads/<?php echo sanitize($news['video']); ?>" type="video/mp4">
                    Таны браузер видео дэмжихгүй байна.
                </video>
            </div>
            <?php endif; ?>
            
            <!-- Content -->
            <div class="news-detail-content">
                <!-- Summary -->
                <p><strong><?php echo sanitize($news['summary']); ?></strong></p>
                
                <!-- Full Content -->
                <?php echo $news['content']; ?>
                
                <!-- Share Section -->
                <div class="share-section">
                    <span class="share-title">Хуваалцах:</span>
                    <div class="share-buttons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/news.php?id=' . $newsId); ?>" 
                           target="_blank" class="share-btn facebook" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/news.php?id=' . $newsId); ?>&text=<?php echo urlencode($news['title']); ?>" 
                           target="_blank" class="share-btn twitter" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(SITE_URL . '/news.php?id=' . $newsId); ?>&title=<?php echo urlencode($news['title']); ?>" 
                           target="_blank" class="share-btn linkedin" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <button class="share-btn copy" onclick="copyToClipboard()" title="Линк хуулах">
                            <i class="fas fa-link"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Related News -->
            <?php if (!empty($relatedNews)): ?>
            <section class="related-section">
                <h2 class="section-title">Холбоотой мэдээ</h2>
                <div class="news-grid">
                    <?php foreach ($relatedNews as $item): ?>
                    <article class="news-card">
                        <a href="news.php?id=<?php echo $item['id']; ?>" class="news-card-image">
                            <?php if ($item['image']): ?>
                            <img src="uploads/<?php echo sanitize($item['image']); ?>" alt="<?php echo sanitize($item['title']); ?>" loading="lazy">
                            <?php else: ?>
                            <div class="placeholder-image" style="position:absolute;top:0;left:0;width:100%;height:100%;">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <?php endif; ?>
                        </a>
                        <div class="news-card-content">
                            <a href="news.php?id=<?php echo $item['id']; ?>">
                                <h3 class="news-card-title"><?php echo sanitize($item['title']); ?></h3>
                            </a>
                            <div class="news-card-meta">
                                <span class="news-card-date">
                                    <i class="far fa-clock"></i>
                                    <?php echo timeAgo($item['created_at']); ?>
                                </span>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
        </article>
        
        <!-- Sidebar -->
        <aside class="sidebar">
            <!-- Popular News Widget -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Их уншсан</h3>
                <?php foreach ($popularNews as $item): ?>
                <a href="news.php?id=<?php echo $item['id']; ?>" class="popular-news-item">
                    <div class="popular-news-image">
                        <?php if ($item['image']): ?>
                        <img src="uploads/<?php echo sanitize($item['image']); ?>" alt="<?php echo sanitize($item['title']); ?>" loading="lazy">
                        <?php else: ?>
                        <div class="placeholder-image" style="width:100%;height:100%;"><i class="fas fa-newspaper" style="font-size:1rem;"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="popular-news-content">
                        <h4 class="popular-news-title"><?php echo sanitize($item['title']); ?></h4>
                        <span class="popular-news-date"><?php echo timeAgo($item['created_at']); ?></span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            
            <!-- Categories Widget -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Ангилал</h3>
                <div class="category-list">
                    <?php foreach ($categories as $cat): ?>
                    <a href="index.php?category=<?php echo $cat['id']; ?>" class="category-item">
                        <span><?php echo sanitize($cat['name']); ?></span>
                        <span class="category-count"><?php echo countNewsByCategory($cat['id']); ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
function copyToClipboard() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        alert('Линк хуулагдлаа!');
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>

