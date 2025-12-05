@extends('layouts.app')

@section('title', 'Appliances in ' . $buildingName)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/rooms.css') }}">
@endsection

@section('content')
    <!-- 1. Back Button Row (Isolated at the very top) -->
    <div class="mb-3 d-flex align-items-center">
        <a href="{{ route('control.index') }}"
            class="btn btn-light border shadow-sm d-inline-flex align-items-center justify-content-center"
            style="width: 40px; height: 40px; border-radius: 8px; z-index: 1050; position: relative;">
            <i class="bi bi-arrow-left fs-5 text-secondary"></i>
        </a>
    </div>

        <!-- 2. Header Row -->
        <div class="control-panel-header mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="page-title mb-0">Appliances: {{ $buildingName }}</h4>
                    <p class="page-subtitle mb-0">Manage appliances within this building's rooms</p>
                </div>

            </div>
        </div>

        <!-- Alerts -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Search Bar -->
        <div class="card border-0 shadow-sm modern-card mb-4">
            <div class="card-body p-3">
                <form action="{{ route('control.show', ['buildingID' => $buildingID, 'buildingName' => $buildingName]) }}"
                    method="GET" class="d-flex gap-2">
                    <div class="position-relative flex-grow-1">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="search" class="form-control ps-5" placeholder="Search room name..."
                            value="{{ $search ?? '' }}">
                    </div>
                    <button type="submit" class="btn btn-outline-success">Search</button>
                </form>
            </div>
        </div>

        <!-- Appliance Accordion Layout -->
        <div class="accordion" id="roomsAccordion">
            @forelse ($rooms as $room)
                <div class="accordion-item mb-3 border-0 shadow-sm">
                    <h2 class="accordion-header" id="heading{{ $room->room_ID }}">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse{{ $room->room_ID }}" aria-expanded="false"
                            aria-controls="collapse{{ $room->room_ID }}">
                            <div class="d-flex justify-content-between w-100 align-items-center pe-3">
                                <span class="fw-bold">{{ $room->room_Name }}</span>
                                <span class="badge bg-secondary">{{ $room->appliances->count() }} Appliances</span>
                            </div>
                        </button>
                    </h2>
                    <div id="collapse{{ $room->room_ID }}" class="accordion-collapse collapse"
                        aria-labelledby="heading{{ $room->room_ID }}" data-bs-parent="#roomsAccordion">
                        <div class="accordion-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th>Appliance</th>
                                            <th>Category</th>
                                            <th>Rated Watt</th>
                                            <th>Status</th>
                                            <th>Power</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($room->appliances as $appliance)
                                            <tr>
                                                <td data-label="Appliance">{{ $appliance->appliance }}</td>
                                                <td data-label="Category">{{ $appliance->category }}</td>
                                                <td data-label="Rated Watt">{{ $appliance->rated_watt }}W</td>
                                                <td data-label="Status">
                                                    <span id="status-badge-{{ $appliance->appliance_ID }}"
                                                        class="badge bg-{{ $appliance->status == 'ON' ? 'success' : 'danger' }}">
                                                        {{ $appliance->status }}
                                                    </span>
                                                </td>
                                                <td data-label="Power">
                                                    <!-- Toggle Switch -->
                                                    <div class="form-check form-switch ps-5 ms-1 me-3">
                                                        <input class="form-check-input appliance-toggle-switch fs-5"
                                                            type="checkbox" role="switch"
                                                            id="switch_{{ $appliance->appliance_ID }}"
                                                            data-id="{{ $appliance->appliance_ID }}"
                                                            {{ $appliance->status == 'ON' ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td data-label="Actions">
                                                    <div class="d-flex align-items-center">
                                                        <!-- Action Buttons -->
                                                        <div class="btn-group">
                                                            <button
                                                                class="btn btn-sm btn-outline-success edit-appliance-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editApplianceModal"
                                                                data-id="{{ $appliance->appliance_ID }}"
                                                                data-name="{{ $appliance->appliance }}"
                                                                data-category="{{ $appliance->category }}"
                                                                data-watt="{{ $appliance->rated_watt }}">
                                                                Edit
                                                            </button>
                                                            <button
                                                                class="btn btn-sm btn-outline-danger delete-appliance-btn"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteApplianceModal"
                                                                data-id="{{ $appliance->appliance_ID }}"
                                                                data-name="{{ $appliance->appliance }}">
                                                                Delete
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-3">
                                                    No appliances found in this room.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5">
                        <h6 class="text-muted mb-0">No rooms found in this building.</h6>
                    </div>
                </div>
            @endforelse
        </div>
@endsection

@section('scripts')
    @include('partials.modals.ControlPanelModals.addAppliance')
    @include('partials.modals.ControlPanelModals.editAppliance')
    @include('partials.modals.ControlPanelModals.deleteAppliance')
    <script src="{{ asset('js/appliance.js') }}" defer></script>
@endsection
