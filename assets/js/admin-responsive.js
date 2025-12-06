// Admin Responsive Script
// Script untuk toggle sidebar di mobile dan fitur mobile lainnya

document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    
    // Toggle Sidebar untuk Mobile
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });

        // Tutup sidebar saat klik di luar (mobile)
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });

        // Tutup sidebar saat resize window
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });

        // Swipe gesture untuk menutup sidebar (mobile)
        let touchStartX = 0;
        let touchEndX = 0;

        sidebar.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        sidebar.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });

        function handleSwipe() {
            // Swipe left to close
            if (touchStartX - touchEndX > 50) {
                sidebar.classList.remove('show');
            }
        }
    }

    // Table Scroll Indicator
    // Menambahkan visual hint untuk tabel yang bisa di-scroll
    const tableResponsive = document.querySelectorAll('.table-responsive');
    
    tableResponsive.forEach(function(container) {
        const table = container.querySelector('table');
        
        if (table && table.scrollWidth > container.clientWidth) {
            // Add scroll hint
            if (window.innerWidth <= 768) {
                const hint = document.createElement('div');
                hint.className = 'mobile-scroll-hint';
                hint.innerHTML = '<i class="fas fa-arrows-alt-h"></i> Geser ke kanan untuk melihat lebih banyak';
                container.parentNode.insertBefore(hint, container.nextSibling);
            }

            // Update scroll indicator on scroll
            container.addEventListener('scroll', function() {
                const scrollLeft = container.scrollLeft;
                const scrollWidth = container.scrollWidth;
                const clientWidth = container.clientWidth;
                
                // Hide indicator when scrolled to the right
                if (scrollLeft + clientWidth >= scrollWidth - 10) {
                    container.classList.add('scrolled-end');
                } else {
                    container.classList.remove('scrolled-end');
                }
            });
        }
    });

    // Fix viewport height for mobile browsers (address bar issue)
    // Set CSS variable for actual viewport height
    function setVH() {
        let vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    }

    setVH();
    window.addEventListener('resize', setVH);
    window.addEventListener('orientationchange', setVH);

    // Prevent zoom on double tap for iOS (optional)
    // This improves UX by preventing accidental zoom
    let lastTouchEnd = 0;
    document.addEventListener('touchend', function(event) {
        const now = (new Date()).getTime();
        if (now - lastTouchEnd <= 300) {
            event.preventDefault();
        }
        lastTouchEnd = now;
    }, { passive: false });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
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
});
