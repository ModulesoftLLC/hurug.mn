/**
 * Hurug.mn - Admin JavaScript
 * Админ хэсгийн JavaScript функцууд
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ========================================
    // Alert Auto Dismiss
    // ========================================
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(function(alert) {
        // Auto dismiss after 5 seconds
        setTimeout(function() {
            if (alert.parentNode) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(function() {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 300);
            }
        }, 5000);
    });
    
    // ========================================
    // Confirm Delete
    // ========================================
    document.querySelectorAll('[data-confirm]').forEach(function(element) {
        element.addEventListener('click', function(e) {
            const message = this.dataset.confirm || 'Устгахдаа итгэлтэй байна уу?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
    
    // ========================================
    // File Upload Preview
    // ========================================
    window.previewImage = function(input, previewId) {
        const preview = document.getElementById(previewId);
        if (!preview) return;
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Check file size (50MB max)
            if (file.size > 50 * 1024 * 1024) {
                alert('Файлын хэмжээ хэтэрсэн байна. (Max: 50MB)');
                input.value = '';
                return;
            }
            
            // Check file type
            if (!file.type.startsWith('image/')) {
                alert('Зөвхөн зураг оруулна уу.');
                input.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    };
    
    window.previewVideo = function(input, previewId) {
        const preview = document.getElementById(previewId);
        if (!preview) return;
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Check file size (50MB max)
            if (file.size > 50 * 1024 * 1024) {
                alert('Файлын хэмжээ хэтэрсэн байна. (Max: 50MB)');
                input.value = '';
                return;
            }
            
            // Check file type
            if (!file.type.startsWith('video/')) {
                alert('Зөвхөн видео оруулна уу.');
                input.value = '';
                return;
            }
            
            const url = URL.createObjectURL(file);
            preview.src = url;
            preview.style.display = 'block';
        }
    };
    
    // ========================================
    // Form Validation
    // ========================================
    const forms = document.querySelectorAll('form');
    
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(function(field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#dc2626';
                    
                    field.addEventListener('input', function() {
                        if (this.value.trim()) {
                            this.style.borderColor = '';
                        }
                    }, { once: true });
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Бүх шаардлагатай талбарыг бөглөнө үү.');
            }
        });
    });
    
    // ========================================
    // Table Row Hover Highlight
    // ========================================
    const tableRows = document.querySelectorAll('.admin-table tbody tr');
    
    tableRows.forEach(function(row) {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'var(--bg-secondary)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
    
    // ========================================
    // Character Counter for Textarea
    // ========================================
    const textareas = document.querySelectorAll('textarea[maxlength]');
    
    textareas.forEach(function(textarea) {
        const maxLength = textarea.getAttribute('maxlength');
        
        // Create counter element
        const counter = document.createElement('span');
        counter.style.cssText = 'display: block; text-align: right; font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;';
        counter.textContent = `0 / ${maxLength}`;
        
        textarea.parentNode.insertBefore(counter, textarea.nextSibling);
        
        textarea.addEventListener('input', function() {
            const current = this.value.length;
            counter.textContent = `${current} / ${maxLength}`;
            
            if (current >= maxLength * 0.9) {
                counter.style.color = '#dc2626';
            } else {
                counter.style.color = 'var(--text-muted)';
            }
        });
    });
    
    // ========================================
    // Sidebar Active State
    // ========================================
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.admin-nav-link');
    
    navLinks.forEach(function(link) {
        const href = link.getAttribute('href');
        if (href === currentPage) {
            link.classList.add('active');
        }
    });
    
    // ========================================
    // Drag and Drop File Upload
    // ========================================
    const fileUploads = document.querySelectorAll('.file-upload');
    
    fileUploads.forEach(function(upload) {
        const input = upload.querySelector('input[type="file"]');
        if (!input) return;
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(function(eventName) {
            upload.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
            });
        });
        
        ['dragenter', 'dragover'].forEach(function(eventName) {
            upload.addEventListener(eventName, function() {
                upload.style.borderColor = 'var(--primary-color)';
                upload.style.backgroundColor = 'var(--bg-secondary)';
            });
        });
        
        ['dragleave', 'drop'].forEach(function(eventName) {
            upload.addEventListener(eventName, function() {
                upload.style.borderColor = '';
                upload.style.backgroundColor = '';
            });
        });
        
        upload.addEventListener('drop', function(e) {
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                input.files = files;
                
                // Trigger change event
                const event = new Event('change', { bubbles: true });
                input.dispatchEvent(event);
            }
        });
    });
    
    // ========================================
    // Auto-save Draft (optional enhancement)
    // ========================================
    const newsForm = document.querySelector('form[enctype="multipart/form-data"]');
    
    if (newsForm) {
        const titleInput = newsForm.querySelector('#title');
        const summaryInput = newsForm.querySelector('#summary');
        const contentInput = newsForm.querySelector('#content');
        
        // Load saved draft
        if (titleInput && !titleInput.value) {
            const savedTitle = localStorage.getItem('draft_title');
            const savedSummary = localStorage.getItem('draft_summary');
            const savedContent = localStorage.getItem('draft_content');
            
            if (savedTitle || savedSummary || savedContent) {
                if (confirm('Хадгалагдаагүй ноорог олдлоо. Сэргээх үү?')) {
                    if (savedTitle) titleInput.value = savedTitle;
                    if (savedSummary) summaryInput.value = savedSummary;
                    if (savedContent) contentInput.value = savedContent;
                } else {
                    localStorage.removeItem('draft_title');
                    localStorage.removeItem('draft_summary');
                    localStorage.removeItem('draft_content');
                }
            }
        }
        
        // Save draft periodically
        let saveTimer;
        
        function saveDraft() {
            if (titleInput) localStorage.setItem('draft_title', titleInput.value);
            if (summaryInput) localStorage.setItem('draft_summary', summaryInput.value);
            if (contentInput) localStorage.setItem('draft_content', contentInput.value);
        }
        
        [titleInput, summaryInput, contentInput].forEach(function(input) {
            if (input) {
                input.addEventListener('input', function() {
                    clearTimeout(saveTimer);
                    saveTimer = setTimeout(saveDraft, 2000);
                });
            }
        });
        
        // Clear draft on successful submit
        newsForm.addEventListener('submit', function() {
            localStorage.removeItem('draft_title');
            localStorage.removeItem('draft_summary');
            localStorage.removeItem('draft_content');
        });
    }
    
});

