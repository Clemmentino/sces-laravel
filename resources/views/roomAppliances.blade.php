@extends('layouts.app')

@section('title', 'Appliances in ' . $buildingName)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/rooms.css') }}">
@endsection

@section('content')
    <!-- 1. Back Button Row -->
    <div class="mb-3 d-flex align-items-center">
        <a href="{{ route('control.index') }}"
            class="btn btn-light border shadow-sm d-inline-flex align-items-center justify-content-center"
            style="width: 40px; height: 40px; border-radius: 8px;">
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
            @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAppliance">
                    <i class="bi bi-plus-circle me-2"></i>Add Appliance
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

    <!-- Appliance Cards Layout -->
    @forelse ($rooms as $room)
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $room->room_Name }}</h5>
                <span class="badge bg-secondary">{{ $room->appliances->count() }} Appliances</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Appliance</th>
                                <th>Category</th>
                                <th>Rated Watt</th>
                                <th>Power</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($room->appliances as $appliance)
                                <tr>
                                    <td>{{ $appliance->appliance }}</td>
                                    <td>{{ $appliance->category }}</td>
                                    <td>{{ $appliance->rated_watt }}W</td>
                                    <td>
                                        <!-- Toggle Switch -->
                                            <div class="form-check form-switch ps-5 ms-1 me-3">
                                                <input class="form-check-input appliance-toggle-switch fs-5" type="checkbox" role="switch"
                                                    id="switch_{{ $appliance->appliance_ID }}"
                                                    data-id="{{ $appliance->appliance_ID }}"
                                                    {{ $appliance->status =='ON' ? 'checked' : ''}}
                                                    >
                                            </div>
                                        {{-- <span id="status-badge-{{ $appliance->status }}" class="badge bg-{{ $appliance->status == 'ON' ? 'success' : 'danger' }}">
                                            {{ $appliance->status }}
                                        </span> --}}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            
                                            <!-- Action Buttons -->
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-outline-success edit-appliance-btn"
                                                    data-bs-toggle="modal" data-bs-target="#editApplianceModal"
                                                    data-id="{{ $appliance->appliance_ID }}"
                                                    data-name="{{ $appliance->appliance }}"
                                                    data-category="{{ $appliance->category }}"
                                                    data-watt="{{ $appliance->rated_watt }}">
                                                    Edit
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger delete-appliance-btn"
                                                    data-bs-toggle="modal" data-bs-target="#deleteApplianceModal"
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
                                    <td colspan="5" class="text-center text-muted py-3">
                                        No appliances found in this room.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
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
@endsection

@section('scripts')
    @include('partials.modals.ControlPanelModals.addAppliance')
    @include('partials.modals.ControlPanelModals.editAppliance')
    @include('partials.modals.ControlPanelModals.deleteAppliance')
    <script src="{{ asset('js/appliance.js') }}" defer></script>
@endsection
