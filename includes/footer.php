    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-top">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-col footer-about">
                        <h3 class="footer-logo"><?php echo SITE_NAME; ?></h3>
                        <p>Монголын тэргүүлэх мэдээллийн портал. Бид танд үнэн зөв, шуурхай мэдээллийг хүргэж байна.</p>
                        <div class="footer-social">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    
                    <div class="footer-col">
                        <h4>Ангилал</h4>
                        <ul class="footer-links">
                            <?php foreach (getAllCategories() as $cat): ?>
                            <li><a href="<?php echo SITE_URL; ?>/?category=<?php echo $cat['id']; ?>"><?php echo sanitize($cat['name']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <div class="footer-col">
                        <h4>Холбоо барих</h4>
                        <ul class="footer-contact">
                            <li><i class="fas fa-map-marker-alt"></i> Улаанбаатар хот, Монгол</li>
                            <li><i class="fas fa-phone"></i> +976 9999 9999</li>
                            <li><i class="fas fa-envelope"></i> info@hurug.mn</li>
                        </ul>
                    </div>
                    
                    <div class="footer-col">
                        <h4>Мэдээлэл</h4>
                        <ul class="footer-links">
                            <li><a href="#">Бидний тухай</a></li>
                            <li><a href="#">Үйлчилгээний нөхцөл</a></li>
                            <li><a href="#">Нууцлалын бодлого</a></li>
                            <li><a href="<?php echo SITE_URL; ?>/admin/login.php">Админ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?> Бүх эрх хуулиар хамгаалагдсан</p>
                <p class="footer-credit">Гүйцэтгэсэн: <a href="https://modulesoft.mn" target="_blank" rel="noopener">MoSo ХХК</a></p>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Scripts -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>

