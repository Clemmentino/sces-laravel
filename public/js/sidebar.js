document.addEventListener('DOMContentLoaded', function () {
    const html = document.documentElement;
    const sidebarToggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');
    const mobileClose = document.getElementById('mobileClose');
    const mobileTrigger = document.getElementById('mobileSidebarTrigger');

    // --- 1. Desktop Toggle ---
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            html.classList.toggle('sidebar-collapsed');

            // Save state
            if (html.classList.contains('sidebar-collapsed')) {
                localStorage.setItem('sidebarState', 'collapsed');
            } else {
                localStorage.setItem('sidebarState', 'expanded');
            }
        });
    }

    // --- 2. Mobile Logic ---
    function openMobileSidebar() {
        html.classList.add('mobile-sidebar-open');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileSidebar() {
        html.classList.remove('mobile-sidebar-open');
        document.body.style.overflow = '';
    }

    if (mobileTrigger) {
        mobileTrigger.addEventListener('click', openMobileSidebar);
    }

    if (mobileClose) {
        mobileClose.addEventListener('click', closeMobileSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', closeMobileSidebar);
    }

    // Close sidebar when clicking a nav link (UX best practice for mobile)
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 768) {
                closeMobileSidebar();
            }
        });
    });

    // --- 3. Responsive Reset ---
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            closeMobileSidebar();
        }
    });
});
