document.addEventListener('DOMContentLoaded', function() {
  const sidebar = document.getElementById('sidebar');
  const menuToggle = document.getElementById('menu-toggle');
  const overlay = document.getElementById('overlay');

  // Desktop sidebar collapse/expand
  const collapseBtn = document.getElementById('collapse');
  if (collapseBtn) {
    collapseBtn.addEventListener('click', () => {
      sidebar?.classList.toggle('expanded');
      document.body.classList.toggle('sidebar-expanded');
    });
  }

  // Close sidebar when clicking outside 
  document.addEventListener('click', (e) => {
    if (window.innerWidth >= 768 && sidebar) {
      if (!sidebar.contains(e.target) && !e.target.closest('.sidebar-toggle') && !e.target.closest('#collapse')) {
        sidebar.classList.remove('expanded');
        document.body.classList.remove('sidebar-expanded');
      }
    }
  });

  // Mobile menu overlay close
  if (overlay) {
    overlay.addEventListener('click', () => {
      if (menuToggle) menuToggle.checked = false;
    });
  }

  // Mobile menu toggle - prevent body scroll when menu is open
  if (menuToggle) {
    menuToggle.addEventListener('change', function() {
      document.body.style.overflow = this.checked ? 'hidden' : '';
    });
  }

  // Reset mobile menu on window resize
  window.addEventListener('resize', () => {
    if (window.innerWidth >= 768 && menuToggle) {
      menuToggle.checked = false;
      document.body.style.overflow = '';
    }
  });


  const currentPath = window.location.pathname;
  document.querySelectorAll('.nav-item, .bottom-nav-item').forEach(item => {
    const href = item.getAttribute('href');
    if (href && currentPath.includes(href)) {
      item.classList.add('active');
    }
  });

  // Close mobile menu when clicking a nav link
  document.querySelectorAll('.nav-item, .bottom-nav-item, .menu-link').forEach(item => {
    item.addEventListener('click', () => {
      if (menuToggle) {
        menuToggle.checked = false;
        document.body.style.overflow = '';
      }
    });
  });
});
