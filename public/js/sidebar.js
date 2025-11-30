document.addEventListener('DOMContentLoaded', function() {
  setTimeout(() => {
      document.body.classList.add('sidebar-animation');
  }, 1);

  const sidebar = document.getElementById('sidebar');
  const menuToggle = document.getElementById('menu-toggle');
  const overlay = document.getElementById('overlay');

  // Sidebar state management
  const sidebarState = sessionStorage.getItem('sidebarState');

  if (window.innerWidth >= 768 && sidebar) {
    if (sidebarState === 'collapsed') {
      sidebar.classList.remove('expanded');
      document.body.classList.remove('sidebar-expanded');
    } else {
      sidebar.classList.add('expanded');
      document.body.classList.add('sidebar-expanded');
    }
  }

  // Desktop sidebar collapse/expand
  const collapseBtn = document.getElementById('collapse');
  if (collapseBtn) {
    collapseBtn.addEventListener('click', () => {
      sidebar?.classList.toggle('expanded');
      document.body.classList.toggle('sidebar-expanded');
      if (sidebar.classList.contains('expanded')) {
        sessionStorage.setItem('sidebarState', 'expanded');
      } else {
        sessionStorage.setItem('sidebarState', 'collapsed');
      }
    });
  }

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

  // Reset mobile menu on window resize, and handle sidebar expansion
  window.addEventListener('resize', () => {
    if (window.innerWidth >= 768) {
      if (menuToggle) {
        menuToggle.checked = false;
        document.body.style.overflow = '';
      }
      if (sidebar && !sidebar.classList.contains('expanded')) {
        sidebar.classList.add('expanded');
        document.body.classList.add('sidebar-expanded');
      }
    } else {
        if(sidebar) {
            sidebar.classList.remove('expanded');
            document.body.classList.remove('sidebar-expanded');
        }
    }
  });


  const currentPath = window.location.pathname;
  document.querySelectorAll('.nav-item, .bottom-nav-item, ').forEach(item => {
    const href = item.getAttribute('href');
    if (href && currentPath.includes(href)) {
      item.classList.add('active');
    }
  });

  // Close mobile menu when clicking a nav link
  document.querySelectorAll('.nav-item, .bottom-nav-item, .menu-link').forEach(item => {
    item.addEventListener('click', () => {
      if (menuToggle && menuToggle.checked) {
        menuToggle.checked = false;
        document.body.style.overflow = '';
      }
    });
  });
});
