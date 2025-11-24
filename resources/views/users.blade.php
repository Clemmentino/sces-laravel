<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Smart Campus Energy System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js" defer></script>

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">


</head>

<body>
    <!-- Sidebar -->
    <aside>
        @include('partials.sidebar')
    </aside>

    <!-- Main Content -->
    <div class="main-content" id="main-content">
        <div class="container-fluid px-md-2">
            <div class="card-section active" id="usersPanel">
                <!-- Page Header -->
                <div class="users-header">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                    <div class="d-flex align-items-left justify-content-between flex-wrap gap-3">
                        <div>
                            <h4 class="page-title mb-1">User Management</h4>
                            <p class="page-subtitle mb-0">Manage system users and their access permissions</p>
                        </div>
                        @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                            <button type="button" class="btn btn-success btn-add-user" data-bs-toggle="modal"
                                data-bs-target="#addUser">
                                <i class="bi bi-plus-circle me-2"></i>Add New User
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4 col-sm-6">
                        <div class="stat-card stat-primary">
                            <div class="stat-icon">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div class="stat-details">
                                <h3 class="stat-number">{{ count($userCount) }}</h3>
                                <p class="stat-label">Total Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="stat-card stat-success">
                            <div class="stat-icon">
                                <i class="bi bi-person-check-fill"></i>
                            </div>
                            <div class="stat-details">
                                <h3 class="stat-number">2</h3>
                                <p class="stat-label">Active Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="stat-card stat-danger">
                            <div class="stat-icon">
                                <i class="bi bi-person-x-fill"></i>
                            </div>
                            <div class="stat-details">
                                <h3 class="stat-number">1</h3>
                                <p class="stat-label">Inactive Users</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Users List -->
                <div class="card border-0 shadow-sm modern-card">
                    <div class="card-body p-4">
                        <!-- Search and Filter -->
                        <div class="users-actions mb-4">
                            <div class="row g-3 align-items-center">
                                <div class="col-lg-8">
                                    <div class="search-box">
                                        <i class="bi bi-search search-icon"></i>
                                        <input type="text" id="searchUsers" class="form-control search-input"
                                            placeholder="Search by ID, name, username, or role...">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <select class="form-select filter-select">
                                        <option value="all">All Status</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Users Cards -->
                        <div class="users-list">
                            <!-- User Card 1 -->
                            @foreach ($users as $user)
                                <div class="user-card">
                                    <div class="user-card-header">
                                        <div class="d-flex align-items-center gap-3 flex-wrap">
                                            <span class="user-id-badge">{{ $user->id }}</span>
                                            <div class="role-badge role-admin">
                                                <i class="bi bi-shield-fill">{{ $user->roleRelation->role }}</i>
                                            </div>
                                            <span class="status-badge status-active">Active</span>
                                        </div>
                                        <div>
                                            @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                                                <button class="btn btn-sm btn-outline action-btn rounded-3"
                                                    style="border:1px solid rgb(23, 102, 39); color:rgb(23, 102, 39); background-color:transparent;"
                                                    type="button" data-bs-toggle="modal"
                                                    data-bs-target="#editUser" data-id="{{ $user->id }}"
                                                    data-username="{{ $user->username }}"
                                                    data-fName="{{ $user->first_name }}"
                                                    data-lName="{{ $user->last_name }}"
                                                    data-role="{{ $user->role }}"
                                                    data-email="{{ $user->email }}"
                                                    data-gender="{{ $user->gender }}"
                                                    >
                                                    <i class="bi bi-pencil-square"></i> Edit User
                                                </button>
                                            @endif
                                            @if (auth()->user()->hasRole('Super Admin'))
                                                <button
                                                    class="btn btn-sm btn-outline-danger action-btn rounded-3 delete-user-btn"
                                                    type="button" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal" data-id="{{ $user->id }}"
                                                    data-name="{{ $user->username }}">
                                                    <i class="bi bi-person-x"></i></i> Delete User
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="user-card-body">
                                        <h6 class="user-card-title">{{ $user->first_name }}</h6>
                                        <p class="user-card-username">{{ $user->username }}</p>
                                        </p>
                                        <div class="user-card-meta">
                                            <div class="meta-item">
                                                <i class="bi bi-person-circle"></i>
                                                <span>{{ $user->email }}</span>
                                            </div>
                                            <div class="meta-item">
                                                <i class="bi bi-calendar3"></i>
                                                <span>{{ $user->created_at }}</span>
                                            </div>
                                            <div class="meta-item">
                                                <i class="bi bi-shield-check"></i>
                                                <span>Full Access</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>


                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>

            </div> <!-- End of Card Section -->
        </div> <!-- End of Container -->
    </div> <!-- End of Main Content -->

    @include('partials.modals.usersModal.addUser')
    @include('partials.modals.usersModal.editUser')
    @include('partials.modals.usersModal.deleteUser')
    <!-- Scripts -->
    <script src="{{ asset('js/sidebar.js') }}" defer></script>
    <script src="{{ asset('js/users.js') }}" defer></script>
</body>

</html>
