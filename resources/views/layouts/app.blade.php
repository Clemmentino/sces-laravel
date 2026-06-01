<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-name" content="{{ Auth::user()->firstname ?? 'User' }}">
    <title>@yield('title', 'Smart Campus Energy System')</title>

    {{-- CRITICAL: Apply sidebar and theme state BEFORE page renders (prevents flash) --}}
    <script>
        (function () {
            // Sidebar state
            const savedState = localStorage.getItem('sidebarState');
            if (savedState === 'collapsed' && window.innerWidth >= 768) {
                document.documentElement.classList.add('sidebar-collapsed');
            }

            // Theme state
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    {{-- Styles --}}
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    @yield('styles')

    {{-- Vite --}}
    @vite('resources/js/app.js')
</head>

<body>
    <!-- 1. Mobile Top Bar (Visible only on mobile) -->
    <div class="mobile-header d-md-none">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
            <img src="{{ asset('images/SCES-solo.png') }}" alt="Logo" width="32" height="32">
            <span class="fw-bold text-dark">SCES</span>
        </a>
        
        <button class="btn btn-light border-0" id="mobileSidebarTrigger">
            <i class="bi bi-list fs-2 text-success"></i> <!-- Large Hamburger Icon -->
        </button>
    </div>
    <aside>

        <!-- 2. Sidebar (Includes Mobile Drawer Logic) -->
        @include('partials.sidebar')
    </aside>

    <!-- 3. Main Content -->
    <main class="main-content" id="main-content">
        <div class="container-fluid px-0"> <!-- Zero padding container for neatness -->
            @yield('content')
        </div>
    </main>

    {{-- @include('partials.footer') --}}
    <!-- Scripts -->
    <script src="{{ asset('js/sidebar.js') }}" defer></script>
    @yield('scripts')
</body>


</html>
