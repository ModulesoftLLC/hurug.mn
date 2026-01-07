        </main>
    </div>

    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    <script src="<?php echo SITE_URL; ?>/assets/js/admin.js"></script>
    <script>
    // Admin mobile menu toggle
    function toggleAdminMenu() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('adminOverlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
        document.body.classList.toggle('admin-menu-open');
    }
    
    // Close menu when clicking on a link (mobile)
    document.querySelectorAll('.admin-nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 992) {
                toggleAdminMenu();
            }
        });
    });
    
    // Alert close buttons
    document.querySelectorAll('.alert-close').forEach(btn => {
        btn.addEventListener('click', function() {
            this.parentElement.style.display = 'none';
        });
    });
    </script>
</body>
</html>

