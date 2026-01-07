<?php
/**
 * Нүүр хуудас - Мэдээний жагсаалт
 * Home Page - News Listing
 */

$pageTitle = 'Нүүр хуудас';
require_once 'includes/header.php';

// Ангиллаар шүүх
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : null;

// Хуудаслалт
$perPage = 12;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

// Нийт мэдээний тоо
$totalNews = getTotalNewsCount($categoryId);
$totalPages = ceil($totalNews / $perPage);

// Онцлох мэдээнүүд (зөвхөн нүүр хуудсанд)
$featuredNews = [];
if (!$categoryId && $page === 1) {
    $featuredNews = getAllNews(3, 0, null, 1);
}

// Бүх мэдээнүүд
$news = getAllNews($perPage, $offset, $categoryId, null);

// Хамгийн их үзсэн мэдээнүүд
$popularNews = getMostViewedNews(5);

// Одоогийн ангиллын нэр
$currentCategoryName = null;
if ($categoryId) {
    foreach ($categories as $cat) {
        if ($cat['id'] == $categoryId) {
            $currentCategoryName = $cat['name'];
            break;
        }
    }
}
?>

<div class="container">
    <?php if (!$categoryId && $page === 1 && !empty($featuredNews)): ?>
    <!-- Featured News Section -->
    <section class="featured-section">
        <h2 class="section-title">Онцлох мэдээ</h2>
        <div class="featured-grid">
            <!-- Main Featured -->
            <a href="news.php?id=<?php echo $featuredNews[0]['id']; ?>" class="featured-main">
                <?php if ($featuredNews[0]['image']): ?>
                <img src="uploads/<?php echo sanitize($featuredNews[0]['image']); ?>" alt="<?php echo sanitize($featuredNews[0]['title']); ?>">
                <?php else: ?>
                <div class="placeholder-image"><i class="fas fa-newspaper"></i></div>
                <?php endif; ?>
                <div class="featured-main-overlay">
                    <span class="featured-main-category"><?php echo sanitize($featuredNews[0]['category_name'] ?? 'Мэдээ'); ?></span>
                    <h3 class="featured-main-title"><?php echo sanitize($featuredNews[0]['title']); ?></h3>
                    <span class="featured-main-meta">
                        <i class="far fa-clock"></i> <?php echo timeAgo($featuredNews[0]['created_at']); ?>
                        &nbsp;&nbsp;
                        <i class="far fa-eye"></i> <?php echo number_format($featuredNews[0]['views']); ?>
                    </span>
                </div>
            </a>
            
            <!-- Sidebar Featured -->
            <div class="featured-sidebar">
                <?php for ($i = 1; $i < min(3, count($featuredNews)); $i++): ?>
                <a href="news.php?id=<?php echo $featuredNews[$i]['id']; ?>" class="featured-small">
                    <?php if ($featuredNews[$i]['image']): ?>
                    <img src="uploads/<?php echo sanitize($featuredNews[$i]['image']); ?>" alt="<?php echo sanitize($featuredNews[$i]['title']); ?>">
                    <?php else: ?>
                    <div class="placeholder-image"><i class="fas fa-newspaper"></i></div>
                    <?php endif; ?>
                    <div class="featured-small-overlay">
                        <h3 class="featured-small-title"><?php echo sanitize($featuredNews[$i]['title']); ?></h3>
                    </div>
                </a>
                <?php endfor; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <div class="content-with-sidebar">
        <!-- Main Content -->
        <div class="main-column">
            <section class="news-section">
                <h2 class="section-title">
                    <?php echo $currentCategoryName ? sanitize($currentCategoryName) : 'Сүүлийн мэдээ'; ?>
                </h2>
                
                <?php if (empty($news)): ?>
                <div class="no-results">
                    <i class="fas fa-newspaper"></i>
                    <h2>Мэдээ олдсонгүй</h2>
                    <p>Энэ ангилалд мэдээ байхгүй байна.</p>
                </div>
                <?php else: ?>
                <div class="news-grid">
                    <?php foreach ($news as $item): ?>
                    <article class="news-card">
                        <a href="news.php?id=<?php echo $item['id']; ?>" class="news-card-image">
                            <?php if ($item['image']): ?>
                            <img src="uploads/<?php echo sanitize($item['image']); ?>" alt="<?php echo sanitize($item['title']); ?>" loading="lazy">
                            <?php else: ?>
                            <div class="placeholder-image" style="position:absolute;top:0;left:0;width:100%;height:100%;">
                                <i class="fas fa-newspaper"></i>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($item['category_name']): ?>
                            <span class="news-card-category"><?php echo sanitize($item['category_name']); ?></span>
                            <?php endif; ?>
                            
                            <?php if ($item['video']): ?>
                            <span class="news-card-video-badge"><i class="fas fa-play"></i></span>
                            <?php endif; ?>
                        </a>
                        
                        <div class="news-card-content">
                            <a href="news.php?id=<?php echo $item['id']; ?>">
                                <h3 class="news-card-title"><?php echo sanitize($item['title']); ?></h3>
                            </a>
                            <p class="news-card-summary"><?php echo sanitize(truncate($item['summary'], 120)); ?></p>
                            
                            <div class="news-card-meta">
                                <span class="news-card-date">
                                    <i class="far fa-clock"></i>
                                    <?php echo timeAgo($item['created_at']); ?>
                                </span>
                                <span class="news-card-views">
                                    <i class="far fa-eye"></i>
                                    <?php echo number_format($item['views']); ?>
                                </span>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <nav class="pagination">
                    <?php if ($page > 1): ?>
                    <a href="?<?php echo $categoryId ? 'category=' . $categoryId . '&' : ''; ?>page=<?php echo $page - 1; ?>" class="pagination-link">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    <?php endif; ?>
                    
                    <?php
                    $start = max(1, $page - 2);
                    $end = min($totalPages, $page + 2);
                    
                    if ($start > 1) {
                        echo '<a href="?' . ($categoryId ? 'category=' . $categoryId . '&' : '') . 'page=1" class="pagination-link">1</a>';
                        if ($start > 2) echo '<span class="pagination-link">...</span>';
                    }
                    
                    for ($i = $start; $i <= $end; $i++):
                    ?>
                    <a href="?<?php echo $categoryId ? 'category=' . $categoryId . '&' : ''; ?>page=<?php echo $i; ?>" 
                       class="pagination-link <?php echo $i === $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                    <?php endfor;
                    
                    if ($end < $totalPages) {
                        if ($end < $totalPages - 1) echo '<span class="pagination-link">...</span>';
                        echo '<a href="?' . ($categoryId ? 'category=' . $categoryId . '&' : '') . 'page=' . $totalPages . '" class="pagination-link">' . $totalPages . '</a>';
                    }
                    ?>
                    
                    <?php if ($page < $totalPages): ?>
                    <a href="?<?php echo $categoryId ? 'category=' . $categoryId . '&' : ''; ?>page=<?php echo $page + 1; ?>" class="pagination-link">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <?php endif; ?>
                </nav>
                <?php endif; ?>
                <?php endif; ?>
            </section>
        </div>
        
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
                    <a href="?category=<?php echo $cat['id']; ?>" class="category-item">
                        <span><?php echo sanitize($cat['name']); ?></span>
                        <span class="category-count"><?php echo countNewsByCategory($cat['id']); ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

