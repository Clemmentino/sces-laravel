@extends('layouts.app')

@section('title', 'Control Panel - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/control.css') }}">
@endsection

@section('content')
    <div class="card-section active" id="controlPanel">

        <!-- Header -->
        <div class="control-panel-header mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="page-title mb-1">Control Panel</h4>
                    <p class="page-subtitle mb-0">Monitor and manage appliances across campus</p>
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

        <!-- Search & Filter Bar -->
        <div class="card border-0 shadow-sm modern-card mb-4">
            <div class="card-body p-3">
                <form action="{{ route('control.index') }}" method="GET"
                    class="d-flex flex-wrap gap-3 align-items-center">
                    <div class="position-relative flex-grow-1" style="min-width: 200px;">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="search" class="form-control ps-5"
                            placeholder="Search appliance, room, or status..." value="{{ $search ?? '' }}">
                    </div>
                    <div class="d-flex align-items-center gap-2" style="min-width: 160px;">
                        <select name="status" class="form-select form-select-custom">
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-outline-success">Filter</button>
                </form>
            </div>
        </div>

        <!-- Compact Grid Layout -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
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
                                            {{$building->building_Name }}
                                        </h6>
                                    </div>

                                    <span
                                        class="badge bg-light text-secondary border fw-normal font-monospace">#{{ $building->building_ID }}</span>
                                </div>
                                    <a href="{{ route('control.show',[$building->building_ID, $building->building_Name]) }}" class="btn btn-sm btn-outline-success  p-1" type="button">
                                        <i class="bi bi-lightning-charge-fill"></i>
                                        <span>Rooms</span>
                                    </a>
                            </div>

                            <!-- Stats Row (Compact) -->
                            <div class="d-flex align-items-center gap-3 mt-3 pt-2 border-top">
                                <div class="d-flex align-items-center  gap-2" title="Total Floors">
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
    </div>
@endsection

@section('scripts')
    @include('partials.modals.ControlPanelModals.addAppliance')
    @include('partials.modals.accountModal.logoutWarning')
    <script>
        function toggleAppliance(id) {
            console.log('Toggling appliance ' + id);
        }
    </script>
@endsection
