<nav class="sidebar" id="sidebar">
    {{-- Header --}}
    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="brand-wrapper">
            <img src="{{ asset('images/SCES-solo.png') }}" alt="SCES Logo" class="brand-logo">
            <div class="brand-info">
                <span class="brand-name">SCES</span>
                <span class="brand-desc">Energy System</span>
            </div>
        </a>
        {{-- Desktop Toggle Button --}}
        <button type="button" id="sidebarToggle" class="sidebar-toggle d-none d-md-flex">
            <i class="bi bi-chevron-left"></i>
        </button>
        {{-- Mobile Close Button --}}
        <button type="button" id="mobileClose" class="mobile-close d-md-none">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    {{-- Scrollable Content --}}
    <div class="sidebar-content custom-scrollbar">

        {{-- Section: Main --}}
        <div class="nav-section">
            <span class="nav-header">Main</span>
            <ul class="nav-list">
                @if(Auth::user()->hasRole(['Admin', 'Staff']))
                <li>
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span class="link-text">Dashboard</span>
                    </a>
                </li>
                @endif

                @if(Auth::user()->hasRole(['Admin', 'Staff']))
                <li>
                    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph-fill"></i>
                        <span class="link-text">Reports</span>
                    </a>
                </li>
                @endif

                @if(Auth::user()->hasRole(['Admin', 'Staff']))
                <li>
                    <a href="{{ route('control.index') }}" class="nav-link {{ request()->routeIs('control.index') ? 'active' : '' }}">
                        <i class="bi bi-sliders"></i>
                        <span class="link-text">Control Panel</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>

        {{-- Section: Management --}}
        <div class="nav-section">
            <span class="nav-header">Management</span>
            <ul class="nav-list">
                @if(Auth::user()->hasRole([ 'Admin']))
                <li>
                    <a href="{{ route('buildings.index') }}" class="nav-link {{ request()->routeIs('buildings.*') ? 'active' : '' }}">
                        <i class="bi bi-buildings-fill"></i>
                        <span class="link-text">Buildings</span>
                    </a>
                </li>
                @endif

                @if(Auth::user()->hasRole(['Admin', 'Staff']))
                <li>
                    <a href="{{ route('schedule') }}" class="nav-link {{ request()->routeIs('schedule') ? 'active' : '' }}">
                        <i class="bi bi-calendar-week-fill"></i>
                        <span class="link-text">Schedules</span>
                    </a>
                </li>
                @endif

                @if(Auth::user()->hasRole(['Admin']))
                <li>
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i>
                        <span class="link-text">Users</span>
                    </a>
                </li>
                @endif
            </ul>
        </div>
        {{-- Section: Preferences --}}
        <div class="nav-section">
            <span class="nav-header">Preferences</span>
            <ul class="nav-list">
                <li>
                    <button type="button" id="themeToggle" class="nav-link w-100 border-0 bg-transparent text-start">
                        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                        <span class="link-text" id="themeText">Dark Mode</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>

    {{-- Footer: User Profile --}}
    <div class="sidebar-footer">
        <div class="user-profile">
            <a href="{{ route('account') }}" class="profile-link {{ request()->routeIs('account') ? 'active' : '' }}">
                <div class="avatar">
                    <span>{{ substr(Auth::user()->first_name ?? 'U', 0, 1) }}</span>
                </div>
                <div class="user-info">
                    <span class="user-name">{{ Auth::user()->first_name ?? 'User' }}</span>
                    <span class="user-role">{{ Auth::user()->roleRelation->role ?? 'Guest' }}</span>
                </div>
            </a>
                <button type="button" data-bs-toggle="modal" data-bs-target="#logoutModal" class="logout-btn" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
        </div>
    </div>
</nav>

{{-- Mobile Overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>
@include('partials.modals.accountModal.logoutWarning')


