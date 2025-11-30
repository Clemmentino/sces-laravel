@extends('layouts.app')

@section('title', 'Room Management - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/rooms.css') }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=meeting_room" />
@endsection

@section('content')
    <div class="card-section active" id="roomsPanel">
        <div class="rooms-header">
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
                    <h4 class="page-title mb-1">{{ $buildingName }}</h4>
                    <p class="page-subtitle mb-0">Manage rooms in this building</p>
                </div>
                @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                    <button type="button" class="btn btn-success btn-add-room" data-bs-toggle="modal"
                        data-bs-target="#addRoom">
                        <i class="bi bi-plus-circle me-2"></i>Add Rooms
                    </button>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm modern-card">
            <div class="card-body p-4">
                <div class="rooms-actions mb-4">
                    <form action="{{ route('rooms.show', ['buildingID' => $buildingID, 'buildingName' => $buildingName]) }}" method="GET" class="row g-3 align-items-center">
                        <div class="d-flex gap-2">
                            <div class="col-lg-10 search-box">
                                <i class="bi bi-search search-icon"></i>
                                <input type="text" id="search" name="search" class="form-control search-input"
                                    placeholder="Search by ID, name, etc..." value="{{ $search ?? '' }}">
                        </div>
                        <div class="col-lg-2">
                            <button type="submit" class="btn btn-outline-success form-control h-100">Search</button>
                        </div>
                        </div>
                    </form>
                </div>

                <div class="rooms-list">
                    @forelse ($rooms as $room)
                        <div class="room-card">
                            <div class="room-card-header">
                                <div class="d-flex align-items-center gap-3 flex-wrap">
                                    <span class="building-id-badge">{{ $room->room_ID }}</span>

                                    <span class="status-badge status-active">Active</span>
                                </div>
                                <div>

                                    @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                                        <button
                                            class="btn btn-sm btn-outline action-btn btn-outline-success rounded-3"
                                            type="button" data-bs-toggle="modal" data-bs-target="#editRoom"
                                            data-id="{{ $room->room_ID }}"
                                            data-roomNum="{{ $room->room_Num }}"
                                            data-roomFloor="{{ $room->floor }}"
                                            data-roomName="{{ $room->room_Name }}"
                                            >
                                            <i class="bi bi-pencil-square"></i> Edit Room
                                        </button>
                                    @endif
                                    @if (auth()->user()->hasRole('Super Admin'))
                                        <button
                                            class="btn btn-sm btn-outline-danger action-btn rounded-3 delete-room-btn"
                                            type="button" data-bs-toggle="modal"
                                            data-bs-target="#deleteRoomModal"
                                            data-id="{{ $room->room_ID }}"
                                            data-roomName="{{ $room->room_Name }}"
                                            data-roomNum="{{ $room->room_Num }}">
                                            <i class="bi bi-person-x"></i> delete Room
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <div class="room-card-body">
                                <h6 class="room-card-title">{{ $room->room_Name }}</h6>
                                <div class="room-card-meta">
                                    <div class="meta-item">
                                        <i class="bi bi-calendar3"></i>
                                        <span>{{ $room->created_at }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center">
                            <p>No rooms found for this building.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-3">
                    {{ $rooms->appends(['search' => $search])->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @include('partials.modals.buildingModals.registerRooms')
    @include('partials.modals.buildingModals.editrooms')
    @include('partials.modals.buildingModals.deleteRoom')
    <script src="{{ asset('js/rooms.js') }}" defer></script>
@endsection
