@extends('layouts.app')

@section('title', 'Rooms - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/rooms.css') }}">
@endsection

@section('content')
    <div class="card-section active" id="roomsPanel">

        <!-- 1. Back Button Row (Isolated at the very top) -->
        <div class="mb-3 d-flex align-items-center" id="backbutton">
            <a href="{{ route('buildings.index') }}"
               class="btn btn-light border shadow-sm d-inline-flex align-items-center justify-content-center"
               style="width: 40px; height: 40px; border-radius: 8px; z-index: 1050; position: relative;">
                <i class="bi bi-arrow-left fs-5 text-secondary"></i>
            </a>
        </div>

        <!-- 2. Header Row (Title & Add Button) -->
        <div class="control-panel-header mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="page-title mb-0">Rooms: {{ $buildingName }}</h4>
                    <p class="page-subtitle mb-0">Manage rooms within this building</p>
                </div>

                @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addRoom">
                        <i class="bi bi-plus-circle me-2"></i>Add Room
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

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Search Bar (FIXED FORM ACTION) -->
        <div class="card border-0 shadow-sm modern-card mb-4">
            <div class="card-body p-3">
                <!-- Using the array syntax with specific keys as you requested -->
                <form action="{{ route('rooms.show', ['buildingID' => $buildingID, 'buildingName' => $buildingName]) }}"
                    method="GET" class="d-flex gap-2">
                    <div class="position-relative flex-grow-1">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="search" class="form-control ps-5" placeholder="Search room name or ID..."
                            value="{{ $search ?? '' }}">
                    </div>
                    <button type="submit" class="btn btn-outline-success">Search</button>
                </form>
            </div>
        </div>

        <!-- Rooms Grid -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
            @forelse ($rooms as $room)
                <div class="col">
                    <div class="room-card card h-100 border-0 shadow-sm">
                        <div class="card-body p-3">

                            <!-- Card Top Row -->
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" style="max-width: 200px;"
                                        title="{{ $room->room_Name }}">
                                        {{ $room->room_Name }}
                                    </h6>
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="badge bg-light text-secondary border fw-normal font-monospace">#{{ $room->room_ID }}</span>
                                    </div>
                                </div>

                                <!-- Actions Dropdown -->
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border-0 text-muted p-1" type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        @if (auth()->user()->hasRole(['Admin']))
                                            <li>
                                                <button class="dropdown-item" type="button" data-bs-toggle="modal"
                                                    data-bs-target="#editRoom"
                                                    data-id="{{ $room->room_ID }}"
                                                    data-roomName="{{ $room->room_Name }}"
                                                    data-roomNum="{{ $room->room_Num }}"
                                                    data-floor="{{ $room->floor }}">
                                                    <i class="bi bi-pencil me-2 text-muted"></i>Edit
                                                </button>
                                            </li>
                                        @endif
                                        @if (auth()->user()->hasRole(['Admin']))
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li>
                                                <button class="dropdown-item text-danger delete-room-btn" type="button"
                                                    data-bs-toggle="modal" data-bs-target="#deleteRoomModal"
                                                    data-id="{{ $room->room_ID }}"
                                                    data-roomName="{{ $room->room_Name }}">
                                                    <i class="bi bi-trash me-2"></i>Delete
                                                </button>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>

                            <!-- Info / Stats Row -->
                            <div class="d-flex align-items-center gap-3 mt-3 pt-2 border-top">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-light rounded p-1 text-center"
                                        style="width: 32px; height: 32px; display: grid; place-items: center;">
                                        <i class="bi bi-layers text-muted small"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark lh-1">{{ $room->floor ?? 'G' }}</div>
                                        <div class="text-muted" style="font-size: 0.7rem;">Floor Level</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <h6 class="text-muted mb-0">No rooms found in this building.</h6>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($rooms->hasPages())
            <div class="mt-4">
                {{ $rooms->appends(['search' => $search])->links() }}
            </div>
        @endif

    </div>
@endsection

@section('scripts')

    @include('partials.modals.buildingModals.registerRooms')
    @include('partials.modals.buildingModals.editrooms')
    @include('partials.modals.buildingModals.deleteRoom')
        <script src="{{ asset('js/rooms.js') }}" defer></script>
@endsection
