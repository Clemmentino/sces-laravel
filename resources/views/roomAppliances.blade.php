@extends('layouts.app')

@section('title', 'Appliances in ' . $buildingName)

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/appliances.css') }}">
@endsection

@section('content')
    <div class="card-section active" id="appliances">

        {{-- Back Button --}}
        <div class="mb-3">
            <a href="{{ route('control.index') }}" class="back-button">
                <i class="bi bi-arrow-left"></i>
            </a>
        </div>

        {{-- Header --}}
        <div class="appliances-header mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="page-title mb-1">Appliances: {{ $buildingName }}</h4>
                    <p class="page-subtitle mb-0">Manage appliances within this building's rooms</p>
                </div>
                @if (auth()->user()->hasRole(['Admin']))
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAppliance">
                        <i class="bi bi-plus-circle me-2"></i>Add Appliance
                    </button>
                @endif
            </div>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Search Bar --}}
        <div class="card border-0 shadow-sm modern-card mb-4">
            <div class="card-body p-3">
                <form action="{{ route('control.show', ['buildingID' => $buildingID, 'buildingName' => $buildingName]) }}"
                    method="GET" class="d-flex gap-2">
                    <div class="position-relative flex-grow-1" style="min-width: 200px;">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="search" class="form-control ps-5" placeholder="Search room, or name..."
                            value="{{ $search ?? '' }}">
                    </div>
                    <button type="submit" class="btn btn-outline-success">Search</button>
                </form>
            </div>
        </div>

        {{-- Rooms Accordion --}}
        <div class="rooms-accordion-container">
            @forelse ($rooms as $room)
                    <div class="room-accordion-card mb-3">

                        {{-- Header --}}
                        <div class="room-accordion-header" data-bs-toggle="collapse" data-bs-target="#collapse{{ $room->room_ID }}"
                            aria-expanded="false" aria-controls="collapse{{ $room->room_ID }}">
                            <div class="d-flex align-items-center justify-content-between w-100">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="room-icon">
                                        <i class="bi bi-door-open"></i>
                                    </div>
                                    <div>
                                        <h6 class="room-title mb-0">{{ $room->room_Name }}</h6>
                                        <p class="room-subtitle mb-0">{{ $room->appliances->count() }} Appliances</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="appliance-count-badge">{{ $room->appliances->count() }}</span>
                                    <i class="bi bi-chevron-down collapse-icon"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Body --}}
                        <div id="collapse{{ $room->room_ID }}" class="collapse room-accordion-collapse">
                            <div class="room-accordion-body">

                                {{-- Desktop Table (>= 1200px) --}}
                                <div class="d-none d-xl-block">
                                    <div class="appliances-table-wrapper">
                                        <table class="appliances-table">
                                            <thead>
                                                <tr>
                                                    <th>Model</th>
                                                    <th>Category</th>
                                                    <th>Rated Watt</th>
                                                    <th>Status</th>
                                                    <th class="text-center">Power</th>
                                                    <th class="text-end">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($room->appliances as $appliance)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center gap-2">
                                                                <div class="appliance-icon-small">
                                                                    <i class="bi bi-plug"></i>
                                                                </div>
                                                                <span class="fw-semibold">{{ $appliance->model }}</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="category-tag">{{ $appliance->category }}</span>
                                                        </td>
                                                        <td>
                                                            <span class="watt-display">{{ $appliance->rated_watt }}W</span>
                                                        </td>
                                                        <td>
                                                            <span id="status-badge-{{ $appliance->appliance_ID }}"
                                                                class="status-badge {{ $appliance->status == 'ON' ? 'status-on' : 'status-off' }}">
                                                                {{ $appliance->status }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="form-check form-switch d-inline-block">
                                                                <input class="form-check-input appliance-toggle-switch" type="checkbox"
                                                                    role="switch" id="switch_{{ $appliance->appliance_ID }}"
                                                                    data-id="{{ $appliance->appliance_ID }}" {{ $appliance->status == 'ON' ? 'checked' : '' }}>
                                                            </div>
                                                        </td>
                                                        <td class="text-end">
                                                            <div class="btn-group btn-group-sm">
                                                                <button class="btn btn-outline-success edit-appliance-btn"
                                                                    data-bs-toggle="modal" data-bs-target="#editApplianceModal"
                                                                    data-id="{{ $appliance->appliance_ID }}"
                                                                    data-name="{{ $appliance->model }}"
                                                                    data-category="{{ $appliance->category }}"
                                                                    data-watt="{{ $appliance->rated_watt }}">
                                                                    <i class="bi bi-pencil"></i> Edit
                                                                </button>
                                                                <button class="btn btn-outline-danger delete-appliance-btn"
                                                                    data-bs-toggle="modal" data-bs-target="#deleteApplianceModal"
                                                                    data-id="{{ $appliance->appliance_ID }}"
                                                                    data-name="{{ $appliance->model }}">
                                                                    <i class="bi bi-trash"></i> Delete
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center text-muted py-4">
                                                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                                            No appliances found in this room.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                {{-- Tablet/iPad Cards (< 1200px) --}} <div class="d-xl-none">
                                    @forelse ($room->appliances as $appliance)
                                        <div class="appliance-mobile-card mb-2">
                                            <div class="d-flex align-items-start justify-content-between mb-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="appliance-icon-small">
                                                        <i class="bi bi-plug"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0 fw-semibold">{{ $appliance->model }}</h6>
                                                        <small class="text-muted">{{ $appliance->category }}</small>
                                                    </div>
                                                </div>
                                                <span id="status-badge-mobile-{{ $appliance->appliance_ID }}"
                                                    class="status-badge {{ $appliance->status == 'ON' ? 'status-on' : 'status-off' }}">
                                                    {{ $appliance->status }}
                                                </span>
                                            </div>

                                            <div class="appliance-mobile-details mb-2">
                                                <div class="detail-item">
                                                    <span class="detail-label">Rated Watt</span>
                                                    <span class="detail-value">{{ $appliance->rated_watt }}W</span>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="small text-muted">Power</span>
                                                    <div class="form-check form-switch mb-0">
                                                        <input class="form-check-input appliance-toggle-switch" type="checkbox"
                                                            role="switch" id="switch_mobile_{{ $appliance->appliance_ID }}"
                                                            data-id="{{ $appliance->appliance_ID }}" {{ $appliance->status == 'ON' ? 'checked' : '' }}>
                                                    </div>
                                                </div>
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-success edit-appliance-btn" data-bs-toggle="modal"
                                                        data-bs-target="#editApplianceModal" data-id="{{ $appliance->appliance_ID }}"
                                                        data-name="{{ $appliance->model }}" data-category="{{ $appliance->category }}"
                                                        data-watt="{{ $appliance->rated_watt }}">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger delete-appliance-btn" data-bs-toggle="modal"
                                                        data-bs-target="#deleteApplianceModal" data-id="{{ $appliance->appliance_ID }}"
                                                        data-name="{{ $appliance->model }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                            No appliances found in this room.
                                        </div>
                                    @endforelse
                            </div>

                        </div>
                    </div>

                </div>
            @empty
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">
                    <i class="bi bi-building text-muted fs-1 d-block mb-3"></i>
                    <h6 class="text-muted mb-0">No rooms found in this building.</h6>
                </div>
            </div>
        @endforelse
    </div>

    </div>
@endsection

@section('scripts')
    @include('partials.modals.ControlPanelModals.addAppliance')
    @include('partials.modals.ControlPanelModals.editAppliance')
    @include('partials.modals.ControlPanelModals.deleteAppliance')
    <script src="{{ asset('js/appliance.js') }}" defer></script>
@endsection
