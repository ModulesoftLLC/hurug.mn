/**
 * Hurug.mn - Main JavaScript
 * Үндсэн JavaScript функцууд
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ========================================
    // Mobile Menu Toggle
    // ========================================
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainNav = document.getElementById('mainNav');
    
    if (mobileMenuToggle && mainNav) {
        // Create overlay
        const overlay = document.createElement('div');
        overlay.className = 'nav-overlay';
        document.body.appendChild(overlay);
        
        mobileMenuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('open');
            overlay.classList.toggle('open');
            document.body.style.overflow = mainNav.classList.contains('open') ? 'hidden' : '';
        });
        
        overlay.addEventListener('click', function() {
            mainNav.classList.remove('open');
            overlay.classList.remove('open');
            document.body.style.overflow = '';
        });
    }
    
    // ========================================
    // Back to Top Button
    // ========================================
    const backToTop = document.getElementById('backToTop');
    
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // ========================================
    // Alert Close Buttons
    // ========================================
    document.querySelectorAll('.alert-close').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const alert = this.closest('.alert');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(function() {
                    alert.remove();
                }, 300);
            }
        });
    });
    
    // ========================================
    // Lazy Loading Images
    // ========================================
    if ('IntersectionObserver' in window) {
        const lazyImages = document.querySelectorAll('img[loading="lazy"]');
        
        const imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.classList.add('fade-in');
                    observer.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(function(img) {
            imageObserver.observe(img);
        });
    }
    
    // ========================================
    // Search Form Enhancement
    // ========================================
    const searchForm = document.querySelector('.search-form');
    const searchInput = document.querySelector('.search-input');
    
    if (searchForm && searchInput) {
        searchForm.addEventListener('submit', function(e) {
            if (searchInput.value.trim() === '') {
                e.preventDefault();
                searchInput.focus();
            }
        });
    }
    
    // ========================================
    // News Card Hover Effects
    // ========================================
    const newsCards = document.querySelectorAll('.news-card');
    
    newsCards.forEach(function(card) {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = '';
        });
    });
    
    // ========================================
    // Smooth Scroll for Anchor Links
    // ========================================
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // ========================================
    // Video Player Enhancement
    // ========================================
    const videos = document.querySelectorAll('video');
    
    videos.forEach(function(video) {
        // Add play button overlay
        const wrapper = video.parentElement;
        if (wrapper && wrapper.classList.contains('news-detail-video')) {
            video.addEventListener('play', function() {
                wrapper.classList.add('playing');
            });
            
            video.addEventListener('pause', function() {
                wrapper.classList.remove('playing');
            });
        }
    });
    
    // ========================================
    // Share Button Copy to Clipboard
    // ========================================
    const copyBtn = document.querySelector('.share-btn.copy');
    
    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            const url = window.location.href;
            
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(function() {
                    showToast('Линк хуулагдлаа!');
                }).catch(function() {
                    fallbackCopy(url);
                });
            } else {
                fallbackCopy(url);
            }
        });
    }
    
    function fallbackCopy(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.left = '-9999px';
        document.body.appendChild(textarea);
        textarea.select();
        
        try {
            document.execCommand('copy');
            showToast('Линк хуулагдлаа!');
        } catch (err) {
            showToast('Хуулж чадсангүй');
        }
        
        document.body.removeChild(textarea);
    }
    
    // ========================================
    // Toast Notification
    // ========================================
    function showToast(message, duration = 3000) {
        // Remove existing toast
        const existingToast = document.querySelector('.toast');
        if (existingToast) {
            existingToast.remove();
        }
        
        // Create toast
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerHTML = message;
        toast.style.cssText = `
            position: fixed;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: var(--bg-dark);
            color: #fff;
            padding: 1rem 2rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            z-index: 10000;
            opacity: 0;
            transition: all 0.3s ease;
        `;
        
        document.body.appendChild(toast);
        
        // Animate in
        requestAnimationFrame(function() {
            toast.style.transform = 'translateX(-50%) translateY(0)';
            toast.style.opacity = '1';
        });
        
        // Remove after duration
        setTimeout(function() {
            toast.style.transform = 'translateX(-50%) translateY(100px)';
            toast.style.opacity = '0';
            setTimeout(function() {
                toast.remove();
            }, 300);
        }, duration);
    }
    
    // Export showToast for global use
    window.showToast = showToast;
    
    // ========================================
    // Reading Progress Bar (for news detail)
    // ========================================
    const newsContent = document.querySelector('.news-detail-content');
    
    if (newsContent) {
        // Create progress bar
        const progressBar = document.createElement('div');
        progressBar.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: var(--primary-color);
            width: 0%;
            z-index: 1000;
            transition: width 0.1s ease;
        `;
        document.body.appendChild(progressBar);
        
        window.addEventListener('scroll', function() {
            const contentTop = newsContent.offsetTop;
            const contentHeight = newsContent.offsetHeight;
            const windowHeight = window.innerHeight;
            const scrollY = window.scrollY;
            
            const progress = Math.min(100, Math.max(0, 
                ((scrollY - contentTop + windowHeight) / contentHeight) * 100
            ));
            
            progressBar.style.width = progress + '%';
        });
    }
    
    // ========================================
    // Image Lightbox
    // ========================================
    const contentImages = document.querySelectorAll('.news-detail-content img');
    
    contentImages.forEach(function(img) {
        img.style.cursor = 'pointer';
        
        img.addEventListener('click', function() {
            openLightbox(this.src);
        });
    });
    
    function openLightbox(src) {
        const lightbox = document.createElement('div');
        lightbox.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            cursor: zoom-out;
            opacity: 0;
            transition: opacity 0.3s ease;
        `;
        
        const img = document.createElement('img');
        img.src = src;
        img.style.cssText = `
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            transform: scale(0.9);
            transition: transform 0.3s ease;
        `;
        
        lightbox.appendChild(img);
        document.body.appendChild(lightbox);
        document.body.style.overflow = 'hidden';
        
        requestAnimationFrame(function() {
            lightbox.style.opacity = '1';
            img.style.transform = 'scale(1)';
        });
        
        lightbox.addEventListener('click', function() {
            lightbox.style.opacity = '0';
            img.style.transform = 'scale(0.9)';
            setTimeout(function() {
                lightbox.remove();
                document.body.style.overflow = '';
            }, 300);
        });
        
        document.addEventListener('keydown', function closeOnEscape(e) {
            if (e.key === 'Escape') {
                lightbox.click();
                document.removeEventListener('keydown', closeOnEscape);
            }
        });
    }
    
});

// ========================================
// Format Number (utility)
// ========================================
function formatNumber(num) {
    if (num >= 1000000) {
        return (num / 1000000).toFixed(1) + 'M';
    }
    if (num >= 1000) {
        return (num / 1000).toFixed(1) + 'K';
    }
    return num.toString();
}

