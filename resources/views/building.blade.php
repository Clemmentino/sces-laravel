<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Building Management - Smart Campus Energy System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js" defer></script>

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/buildings.css') }}">
    <script src="https://cdn.tailwindcss.com "></script>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=meeting_room" />

</head>

<body>
    <aside>
        @include('partials.sidebar')
    </aside>

    <div class="main-content" id="main-content">
        <div class="container-fluid px-md-2">
            <div class="card-section active" id="buildingsPanel">
                <div class="buildings-header">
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
                            <button type="button" class="btn btn-success btn-add-building" data-bs-toggle="modal"
                                data-bs-target="#addBuilding">
                                <i class="bi bi-plus-circle me-2"></i>Add New Building
                            </button>
                        @endif
                    </div>
                </div>

                <div class="card border-0 shadow-sm modern-card">
                    <div class="card-body p-4">
                        <div class="buildings-actions mb-4">
                            <div class="row g-3 align-items-center">
                                <div class="col-lg-8">
                                    <div class="search-box">
                                        <i class="bi bi-search search-icon"></i>
                                        <input type="text" id="searchBuildings" class="form-control search-input"
                                            placeholder="Search by ID, name, etc...">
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

                        <div class="buildings-list">
                            @foreach ($buildings as $building)
                                <div class="building-card">
                                    <div class="building-card-header">
                                        <div class="d-flex align-items-center gap-3 flex-wrap">
                                            <span class="building-id-badge">{{ $building->building_ID }}</span>

                                            <span class="status-badge status-active">Active</span>
                                        </div>
                                        <div>
                                            @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                                                <a class="btn btn-sm btn-outline action-btn btn-outline-success rounded-3"
                                                 href="{{ route('rooms.create',[$building->building_ID, $building->building_Name]) }}"><i class="bi bi-door-open"></i>Rooms</a>
                                            @endif
                                            @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                                                <button
                                                    class="btn btn-sm btn-outline action-btn btn-outline-success rounded-3"
                                                    type="button" data-bs-toggle="modal" data-bs-target="#editBuilding"
                                                    data-id="{{ $building->building_ID }}"
                                                    data-buildingName="{{ $building->building_Name }}"
                                                    data-totalFloors="{{ $building->total_Floors }}"
                                                    data-totalRooms="{{ $building->total_Rooms }}"
                                                    >
                                                    <i class="bi bi-pencil-square"></i> Edit Building
                                                </button>
                                            @endif
                                            @if (auth()->user()->hasRole('Super Admin'))
                                                <button
                                                    class="btn btn-sm btn-outline-danger action-btn rounded-3 delete-building-btn"
                                                    type="button" data-bs-toggle="modal"
                                                    data-bs-target="#deleteBuildingModal"
                                                    data-id="{{ $building->building_ID }}"
                                                    data-buildingName="{{ $building->building_Name }}"
                                                    data-totalFloors="{{ $building->total_Floors }}"
                                                    data-totalRooms="{{ $building->total_Rooms }}">
                                                    <i class="bi bi-person-x"></i> Delete Building
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="building-card-body">
                                        <h6 class="building-card-title">{{ $building->building_Name }}</h6>
                                        <div class="building-card-meta">
                                            <div class="meta-item">
                                                <i class="bi bi-calendar3"></i>
                                                <span>{{ $building->created_at }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-3">
                            {{ $buildings->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.modals.buildingModals.addBuilding')
    @include('partials.modals.buildingModals.editBuilding')
    @include('partials.modals.buildingModals.deleteBuilding')

    <script src="{{ asset('js/sidebar.js') }}" defer></script>
    <script src="{{ asset('js/buildings.js') }}" defer></script>
</body>

</html>
