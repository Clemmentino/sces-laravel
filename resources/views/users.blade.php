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

    <!-- Scripts -->
    <script src="{{ asset('js/sidebar.js') }}" defer></script>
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
                <!-- Users Header -->
                <div class="users-header">
                    <div class="d-flex align-items-left justify-content-between flex-wrap gap-3">
                        <div>
                            <h4 class="page-title mb-1">User Management</h4>
                            <p class="page-subtitle mb-0">Manage system users and their access permissions</p>
                        </div>
                        <button type="button" class="btn btn-success     btn-add-user" data-bs-toggle="modal" data-bs-target="#addUser">
                            <i class="bi bi-plus-circle me-2"></i>Add New User
                        </button>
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
                                <h3 class="stat-number">3</h3>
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
                                        <input type="text" id="searchUsers" class="form-control search-input" placeholder="Search by ID, name, username, or role...">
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
                            <div class="user-card">
                                <div class="user-card-header">
                                    <div class="d-flex align-items-center gap-3 flex-wrap">
                                        <span class="user-id-badge">#001</span>
                                        <div class="role-badge role-admin">
                                            <i class="bi bi-shield-fill"></i> Admin
                                        </div>
                                        <span class="status-badge status-active">Active</span>
                                    </div>
                                    <button class="btn btn-sm btn-outline-success action-btn rounded-3" type="button" data-bs-toggle="modal" data-bs-target="#editUser">
                                        <i class="bi bi-pencil-square"></i> Edit User
                                    </button>
                                </div>
                                <div class="user-card-body">
                                    <h6 class="user-card-title">Mark Jhon</h6>
                                    <p class="user-card-username">@mark</p>
                                    <div class="user-card-meta">
                                        <div class="meta-item">
                                            <i class="bi bi-person-circle"></i>
                                            <span>@mark</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="bi bi-calendar3"></i>
                                            <span>Nov 10, 2025</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="bi bi-shield-check"></i>
                                            <span>Full Access</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- User Card 2 -->
                            <div class="user-card">
                                <div class="user-card-header">
                                    <div class="d-flex align-items-center gap-3 flex-wrap">
                                        <span class="user-id-badge">#002</span>
                                        <div class="role-badge role-staff">
                                            <i class="bi bi-person-badge"></i> Staff
                                        </div>
                                        <span class="status-badge status-inactive">Inactive</span>
                                    </div>
                                    <button class="btn btn-sm btn-outline-success action-btn rounded-3" type="button" data-bs-toggle="modal" data-bs-target="#editUser">
                                        <i class="bi bi-pencil-square"></i> Edit User
                                    </button>
                                </div>
                                <div class="user-card-body">
                                    <h6 class="user-card-title">Jacob Graham</h6>
                                    <p class="user-card-username">@jacob</p>
                                    <div class="user-card-meta">
                                        <div class="meta-item">
                                            <i class="bi bi-person-circle"></i>
                                            <span>@jacob</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="bi bi-calendar3"></i>
                                            <span>Nov 12, 2025</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="bi bi-shield-check"></i>
                                            <span>Read, Write, Update</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- User Card 3 -->
                            <div class="user-card">
                                <div class="user-card-header">
                                    <div class="d-flex align-items-center gap-3 flex-wrap">
                                        <span class="user-id-badge">#003</span>
                                        <div class="role-badge role-technician">
                                            <i class="bi bi-tools"></i> Technician
                                        </div>
                                        <span class="status-badge status-active">Active</span>
                                    </div>
                                    <button class="btn btn-sm btn-outline-success action-btn rounded-3" type="button" data-bs-toggle="modal" data-bs-target="#editUser">
                                        <i class="bi bi-pencil-square"></i> Edit User
                                    </button>
                                </div>
                                <div class="user-card-body">
                                    <h6 class="user-card-title">John Loide Cruz</h6>
                                    <p class="user-card-username">@john</p>
                                    <div class="user-card-meta">
                                        <div class="meta-item">
                                            <i class="bi bi-person-circle"></i>
                                            <span>@john</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="bi bi-calendar3"></i>
                                            <span>Nov 15, 2025</span>
                                        </div>
                                        <div class="meta-item">
                                            <i class="bi bi-shield-check"></i>
                                            <span>Read, Update</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <div class="text-muted small">Showing 1 - 3 of 3 users</div>
                            <nav>
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1"><i class="bi bi-chevron-left"></i></a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

            </div> <!-- End of Card Section -->
        </div> <!-- End of Container -->
    </div> <!-- End of Main Content -->

    @include('partials.modals.addUser')
    @include('partials.modals.editUser')
</body>

</html>
