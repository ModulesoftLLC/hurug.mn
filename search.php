<?php
/**
 * Хайлтын хуудас
 * Search Page
 */

$pageTitle = 'Хайлт';
require_once 'includes/header.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = [];

if (!empty($query)) {
    $results = searchNews($query);
    $pageTitle = 'Хайлт: ' . $query;
}
?>

<div class="container">
    <div class="search-header">
        <h1>
            <?php if (empty($query)): ?>
                Мэдээ хайх
            <?php else: ?>
                Хайлтын үр дүн: <span class="search-query">"<?php echo sanitize($query); ?>"</span>
            <?php endif; ?>
        </h1>
        <?php if (!empty($query)): ?>
        <p>Нийт <?php echo count($results); ?> мэдээ олдлоо</p>
        <?php endif; ?>
    </div>
    
    <?php if (empty($query)): ?>
    <div class="no-results">
        <i class="fas fa-search"></i>
        <h2>Хайх үгээ оруулна уу</h2>
        <p>Дээрх хайлтын хэсэгт хайх үгээ бичнэ үү.</p>
    </div>
    <?php elseif (empty($results)): ?>
    <div class="no-results">
        <i class="fas fa-search"></i>
        <h2>Үр дүн олдсонгүй</h2>
        <p>"<?php echo sanitize($query); ?>" гэсэн хайлтаар мэдээ олдсонгүй.</p>
    </div>
    <?php else: ?>
    <div class="news-grid">
        <?php foreach ($results as $item): ?>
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
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

