@extends('layouts.app')

@section('title', 'User Management - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
@endsection

@section('content')
    <div class="card-section active" id="usersPanel">

        <!-- Header (Locked Design) -->
        <div class="control-panel-header mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="page-title mb-1">User Management</h4>
                    <p class="page-subtitle mb-0">Manage system users and their access permissions</p>
                </div>
                @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUser">
                        <i class="bi bi-plus-circle me-2"></i>Add New User
                    </button>
                @endif
            </div>
        </div>

        <!-- Alerts (Kept from your code) -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Stats Overview -->
        <div class="row g-2 mb-2">

            <!-- Card 1 -->
            <div class="col-4">
                <div class="card border-0 shadow-sm modern-card h-70">
                    <div
                        class="card-body p-2 p-lg-3 d-flex flex-column flex-lg-row align-items-center gap-1 gap-lg-3 text-center text-lg-start">
                        <!-- Icon -->
                        <div class="rounded p-1 p-lg-2 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center mb-1 mb-lg-0"
                            style="width: 28px; height: 28px; min-width: 28px; width: 48px; height: 48px;">
                            <i class="bi bi-people-fill fs-6 fs-lg-4"></i>
                        </div>
                        <!-- Text -->
                        <div>
                            <h5 class="fw-bold mb-0 fs-6 fs-lg-4">{{ count($userCount) }}</h5>
                            <small class="text-muted d-block text-nowrap" style="font-size: 0.6rem; font-size: 0.8rem;">Total
                                Users</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-4">
                <div class="card border-0 shadow-sm modern-card h-70">
                    <div
                        class="card-body p-2 p-lg-3 d-flex flex-column flex-lg-row align-items-center gap-1 gap-lg-3 text-center text-lg-start">
                        <div class="rounded p-1 p-lg-2 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center mb-1 mb-lg-0"
                            style="width: 28px; height: 28px; min-width: 28px; width: 48px; height: 48px;">
                            <i class="bi bi-person-check-fill fs-6 fs-lg-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 fs-6 fs-lg-4">2</h5>
                            <small class="text-muted d-block text-nowrap" style="font-size: 0.6rem; font-size: 0.8rem;">Active
                                Users</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-4">
                <div class="card border-0 shadow-sm modern-card h-70">
                    <div
                        class="card-body p-2 p-lg-3 d-flex flex-column flex-lg-row align-items-center gap-1 gap-lg-3 text-center text-lg-start">
                        <div class="rounded p-1 p-lg-2 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center mb-1 mb-lg-0"
                            style="width: 28px; height: 28px; min-width: 28px; width: 48px; height: 48px;">
                            <i class="bi bi-person-x-fill fs-6 fs-lg-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 fs-6 fs-lg-4">1</h5>
                            <small class="text-muted d-block text-nowrap"
                                style="font-size: 0.6rem; font-size: 0.8rem;">Inactive</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        <!-- Search & Filter Bar (Locked Design) -->
        <div class="card border-0 shadow-sm modern-card mb-4">
            <div class="card-body p-3">
                <form action="{{ route('users.index') }}" method="GET" class="d-flex flex-wrap gap-3 align-items-center">
                    <div class="position-relative flex-grow-1" style="min-width: 200px;">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="search" class="form-control ps-5"
                            placeholder="Search by ID, name, username, or role..." value="{{ $search ?? '' }}">
                    </div>
                    <button type="submit" class="btn btn-outline-success">Search</button>
                </form>
            </div>
        </div>

        <!-- Users List (Flat List - Locked Design) -->
        <div class="card border-0 shadow-sm modern-card">
            <div class="card-body p-0">

                <!-- Table Header -->
                <div class="d-none d-md-grid users-table-row bg-light border-bottom p-3 fw-bold text-muted small text-uppercase">
                    <div class="text-center">ID</div>
                    <div class="px-2">User Profile</div>
                    <div class="ps-2">Role</div>
                    <div class="ps-2">Status</div>
                    <div></div> <!-- Empty for actions -->
                </div>

                <!-- Users Loop -->
                <div class="users-list">
                    @foreach ($users as $user)
                        <!-- Apply 'users-table-row' here too -->
                        <div
                            class="users-table-row border-bottom p-3 hover-bg-light transition-base position-relative d-flex flex-column d-md-grid">

                            <!-- ID -->
                            <div class="text-center text-muted small font-monospace mb-2 mb-md-0">
                                #{{ $user->id }}
                            </div>

                            <!-- User Profile -->
                            <div class="px-md-2 mb-2 mb-md-0">
                                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3">
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center border text-secondary fw-bold"
                                        style="width: 40px; height: 40px; font-size: 1rem;">
                                        {{ substr($user->username, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $user->first_name }} {{ $user->last_name }}</div>
                                        <div class="small text-muted">{{ $user->username }} &bull; {{ $user->email }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Role Badge -->
                            <div class="ps-md-2 mb-2 mb-md-0 text-center text-md-start">
                                <span class="badge bg-light text-dark border fw-normal d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-shield-fill text-success"></i> {{ $user->roleRelation->role }}
                                </span>
                            </div>

                            <!-- Status -->
                            <div class="ps-md-2 mb-2 mb-md-0 text-center text-md-start">
                                @if($user->status === 'Active')
                                    <span
                                        class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">Active</span>
                                @else
                                    <span
                                        class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill px-3">Inactive</span>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div class="text-end position-absolute-mobile">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border-0 text-muted" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <!-- Dropdown Menu (Keep Existing Code) -->
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                                            <li>
                                                <button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#editUser"
                                                    data-id="{{ $user->id }}" data-username="{{ $user->username }}"
                                                    data-fName="{{ $user->first_name }}" data-lName="{{ $user->last_name }}"
                                                    data-role="{{ $user->role }}" data-email="{{ $user->email }}"
                                                    data-gender="{{ $user->gender }}">
                                                    <i class="bi bi-pencil-square me-2 text-muted"></i>Edit
                                                </button>
                                            </li>
                                        @endif
                                        @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li>
                                                <button class="dropdown-item text-danger delete-user-btn" type="button" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal" data-id="{{ $user->id }}" data-name="{{ $user->username }}">
                                                    <i class="bi bi-person-x me-2"></i>Delete
                                                </button>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>


                <!-- Pagination -->
                <div class="p-3 border-top">
                    {{ $users->appends(['search' => $search])->links() }}
                </div>
            </div>
        </div>

    </div>


@endsection

@section('scripts')
    <!-- Modals (Kept exactly as you requested) -->
    @include('partials.modals.usersModal.addUser')
    @include('partials.modals.usersModal.editUser')
    @include('partials.modals.usersModal.deleteUser')
    @include('partials.modals.accountModal.logoutWarning')
    <script src="{{ asset('js/users.js') }}" defer></script>
@endsection
