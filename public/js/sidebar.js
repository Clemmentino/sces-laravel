document.addEventListener('DOMContentLoaded', function() {
  const sidebar = document.getElementById('sidebar');
  const menuToggle = document.getElementById('menu-toggle');
  const overlay = document.getElementById('overlay');
  const collapseBtn = document.getElementById('collapse');
  const hamburger = document.querySelector('.hamburger');

  // Initially expand the sidebar for desktop view
  if (sidebar && window.innerWidth >= 768) {
    sidebar.classList.add('expanded');
    document.body.classList.add('sidebar-expanded');
  }

  // Collapse the sidebar when clicking outside of it
  document.addEventListener('click', function(event) {
    if (!sidebar || !hamburger || !menuToggle) return;

    const isClickInsideSidebar = sidebar.contains(event.target);
    const isClickOnHamburger = hamburger.contains(event.target);
    // The menuToggle is the checkbox, which can also be clicked to open the mobile menu
    const isClickOnMenuToggle = menuToggle.contains(event.target);

    // If sidebar is expanded and the click is outside sidebar and not on the hamburger/toggle
    if (sidebar.classList.contains('expanded') && !isClickInsideSidebar && !isClickOnHamburger && !isClickOnMenuToggle) {
      sidebar.classList.remove('expanded');
      document.body.classList.remove('sidebar-expanded');
    }
  });

  // Desktop sidebar collapse/expand button logic
  if (collapseBtn) {
    collapseBtn.addEventListener('click', (event) => {
      // Stop propagation to prevent the document click listener from immediately closing it
      event.stopPropagation();
      sidebar?.classList.toggle('expanded');
      document.body.classList.toggle('sidebar-expanded');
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

  // This listener now only handles closing the slide-out MOBILE menu.
  // Clicks on nav items in the desktop sidebar are ignored by the document listener
  // because they are inside the sidebar.
  document.querySelectorAll('.nav-item, .bottom-nav-item, .menu-link').forEach(item => {
    item.addEventListener('click', (event) => {
      // For desktop, stop the event from bubbling to the document listener, just in case.
      if (window.innerWidth >= 768) {
        event.stopPropagation();
      }
      // For mobile, close the slide-out menu.
      if (menuToggle && menuToggle.checked) {
        menuToggle.checked = false;
        document.body.style.overflow = '';
      }
    });
  });
});
