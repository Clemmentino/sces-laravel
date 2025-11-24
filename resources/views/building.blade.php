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
                            <h4 class="page-title mb-1">Buildings</h4>
                            <p class="page-subtitle mb-0">Manage system buildings and their details</p>
                        </div>
                        @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                            <button type="button" class="btn btn-success btn-add-user" data-bs-toggle="modal"
                                data-bs-target="#addBuilding">
                                <i class="bi bi-plus-circle me-2"></i>Add New Building
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Buildings List -->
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
                            @foreach ($buildings as $building)
                                <div class="user-card">
                                    <div class="user-card-header">
                                        <div class="d-flex align-items-center gap-3 flex-wrap">
                                            <span class="user-id-badge">{{ $building->building_ID }}</span>
                                            <div class="role-badge role-admin">
                                                <i class="bi bi-shield-fill">{{ $building->building_Name }}</i>
                                            </div>
                                            <span class="status-badge status-active">Active</span>
                                        </div>
                                        <div>
                                            @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                                                <button class="btn btn-sm btn-outline action-btn rounded-3"
                                                    style="border:1px solid rgb(23, 102, 39); color:rgb(23, 102, 39); background-color:transparent;" type="button"
                                                    data-bs-toggle="modal" data-bs-target="#editBuilding" data-id="{{ $building->Building_ID }}"
                                                    data-buildingName="{{ $building->building_Name }}">
                                                    <i class="bi bi-pencil-square"></i> Edit Building
                                                </button>
                                            @endif
                                            @if (auth()->user()->hasRole('Super Admin'))
                                                <button class="btn btn-sm btn-outline-danger action-btn rounded-3 delete-user-btn" type="button"
                                                    data-bs-toggle="modal" data-bs-target="#deleteBuilding" data-id="{{ $building->building_ID }}"
                                                    data-name="{{ $building->building_Name }}">
                                                    <i class="bi bi-person-x"></i></i> Delete Building
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="user-card-body">
                                        <h6 class="user-card-title">{{ $building->building_Name }}</h6>
                                        <div class="user-card-meta">
                                            <div class="meta-item">
                                                <i class="bi bi-calendar3"></i>
                                                <span>{{ $building->created_at }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>


                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $buildings->links() }}
                        </div>
                    </div>
                </div>

            </div> <!-- End of Card Section -->
        </div> <!-- End of Container -->
    </div> <!-- End of Main Content -->
    <!-- Scripts -->
    <script src="{{ asset('js/sidebar.js') }}" defer></script>
    <script src="{{ asset('js/users.js') }}" defer></script>
</body>

</html>
