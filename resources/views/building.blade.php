@extends('layouts.app')

@section('title', 'Building Management - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/buildings.css') }}">
@endsection

@section('content')
    <div class="card-section active" id="buildingsPanel">

        <!-- Header -->
        <div class="control-panel-header mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="page-title mb-1">Building Management</h4>
                    <p class="page-subtitle mb-0">Manage system buildings, floors, and rooms</p>
                </div>
                @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBuilding">
                        <i class="bi bi-plus-circle me-2"></i>Add Building
                    </button>
                @endif
            </div>
        </div>

        <!-- Alerts -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Search Bar (Compact) -->
        <div class="card border-0 shadow-sm modern-card mb-4">
            <div class="card-body p-3">
                <form action="{{ route('buildings.index') }}" method="GET" class="d-flex gap-2">
                    <div class="position-relative flex-grow-1" style="min-width: 200px;">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="search" class="form-control ps-5"
                            placeholder="Search Buildings, ID, or name..." value="{{ $search ?? '' }}">
                    </div>
                    <button type="submit" class="btn btn-outline-success">Search</button>
                </form>
            </div>
        </div>

        <!-- Building Cards Grid - Stacked on iPad/Tablet, Columns on Desktop -->
        <div class="row row-cols-1 row-cols-xl-2 row-cols-xxl-3 g-3">
            @forelse ($buildings as $building)
                <div class="col">
                    <!-- Compact Building Card -->
                    <div class="building-card card h-100 border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <!-- Building Name & ID -->
                                <div>
                                    <div class="d-flex">
                                        <i class="bi bi-buildings-fill pe-2"></i>
                                        <h6 class="fw-bold text-dark mb-1 text-truncate" style="max-width: 200px;"
                                            title="{{ $building->building_Name }}">
                                            {{ $building->building_Name }}
                                        </h6>
                                    </div>

                                    <span
                                        class="badge bg-light text-secondary border fw-normal font-monospace">#{{ $building->building_ID }}</span>
                                </div>

                                <!-- Actions Dropdown -->
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border-0 text-muted p-1" type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        @if (auth()->user()->hasRole(['Admin', 'Staff']))
                                            <li>
                                                <a class="dropdown-item"
                                                    href="{{ route('rooms.show', [$building->building_ID, $building->building_Name]) }}">
                                                    <i class="bi bi-door-open me-2 text-success"></i>View Rooms
                                                </a>
                                            </li>
                                            <li>
                                                <button class="dropdown-item" type="button" data-bs-toggle="modal"
                                                    data-bs-target="#editBuilding" data-id="{{ $building->building_ID }}"
                                                    data-buildingName="{{ $building->building_Name }}"
                                                    data-totalFloors="{{ $building->total_Floors }}"
                                                    data-totalRooms="{{ $building->total_Rooms }}">
                                                    <i class="bi bi-pencil me-2 text-muted"></i>Edit
                                                </button>
                                            </li>
                                        @endif
                                        @if (auth()->user()->hasRole(['Admin']))
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li>
                                                <button class="dropdown-item text-danger delete-building-btn" type="button"
                                                    data-bs-toggle="modal" data-bs-target="#deleteBuildingModal"
                                                    data-id="{{ $building->building_ID }}"
                                                    data-buildingName="{{ $building->building_Name }}">
                                                    <i class="bi bi-trash me-2"></i>Delete
                                                </button>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>

                            <!-- Stats Row (Compact) -->
                            <div class="d-flex align-items-center gap-3 mt-3 pt-2 border-top">
                                <div class="d-flex align-items-center gap-2" title="Total Floors">
                                    <div class="bg-light rounded p-1 text-center"
                                        style="width: 32px; height: 32px; display: grid; place-items: center;">
                                        <i class="bi bi-layers text-muted small"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark lh-1">{{ $building->total_Floors }}</div>
                                        <div class="text-muted" style="font-size: 0.7rem;">Floors</div>
                                    </div>
                                </div>
                                <div class="vr h-50 my-auto opacity-25"></div>
                                <div class="d-flex align-items-center gap-2" title="Total Rooms">
                                    <div class="bg-light rounded p-1 text-center"
                                        style="width: 32px; height: 32px; display: grid; place-items: center;">
                                        <i class="bi bi-grid-3x3 text-muted small"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark lh-1">{{ $building->total_Rooms }}</div>
                                        <div class="text-muted" style="font-size: 0.7rem;">Rooms</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <h6 class="text-muted mb-0">No buildings found.</h6>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($buildings->hasPages())
            <div class="mt-4">
                {{ $buildings->appends(['search' => $search])->links() }}
            </div>
        @endif

    </div>
@endsection

@section('scripts')
    @include('partials.modals.buildingModals.addBuilding')
    @include('partials.modals.buildingModals.editBuilding')
    @include('partials.modals.buildingModals.deleteBuilding')
    <script src="{{ asset('js/buildings.js') }}" defer></script>
@endsection
