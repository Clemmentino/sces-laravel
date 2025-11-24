<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control Panel - Smart Campus Energy System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js" defer></script>

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/control.css') }}">

    @include('partials.modals.addAppliance')
    @include('partials.modals.manageAppliance')



</head>

<body>
    <!-- Sidebar -->
    <aside>
        @include('partials.sidebar')
    </aside>

    <!-- Main Content -->
    <div class="main-content" id="main-content">
        <div class="container-fluid px-md-2">
            <div class="card-section active" id="controlPanel">
                <!-- Control Panel Header -->
                <div class="control-panel-header">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <h4 class="page-title mb-1">Buildings</h4>
                            <p class="page-subtitle mb-0">Create and manage all building entries.</p>
                        </div>
                        <button type="button" class="btn btn-success btn-add-appliance" data-bs-toggle="modal"
                            data-bs-target="#addAppliance">
                            <i class="bi bi-plus-circle me-2"></i>Register Building
                        </button>
                    </div>
                </div>




                <!-- Main Control Panel -->
                <div class="card border-0 shadow-sm modern-card mt-4">
                    <div class="card-body p-4">
                        <!-- Search and Actions -->
                        <div class="control-actions mb-4">
                            <div class="row g-3 align-items-center">
                                <div class="col-lg-6">
                                    <div class="search-box d-flex">
                                        <i class="bi bi-search search-icon m-2"></i>
                                        <input type="text" id="search" class="form-control search-input"
                                            placeholder="Search appliances, rooms, or buildings...">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="d-flex gap-2 justify-content-lg-end">
                                        <button type="button" class="btn btn-outline-danger">
                                            <i class="bi bi-power me-1"></i>Turn Off Selected
                                        </button>
                                        <button type="button" class="btn btn-outline-success">
                                            <i class="bi bi-lightning-charge me-1"></i>Turn On Selected
                                        </button>
                                    </div>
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
                                            <span class="user-id-badge">{{ $building->id }}</span>
                                            <div class="role-badge role-admin">
                                                <i class="bi bi-shield-fill">{{ $building->building_Name }}</i>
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
                                                    data-email="{{ $user->email }}">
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
                    </div>
                </div>



            </div> <!-- End of Card Section -->
        </div> <!-- End of Container -->
    </div> <!-- End of Main Content -->
    <script src="{{ asset('js/sidebar.js') }}" defer></script>
</body>

</html>
