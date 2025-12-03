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
                    <!-- Triggers a modal to add appliance directly (if you have one) or links to management -->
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
                <form action="{{ route('control.index') }}" method="GET" class="d-flex flex-wrap gap-3 align-items-center">

                    <!-- Search Input -->
                    <div class="position-relative flex-grow-1" style="min-width: 200px;">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="search" class="form-control ps-5"
                               placeholder="Search appliance, room, or status..." value="{{ $search ?? '' }}">
                    </div>

                    <!-- Filter Dropdown -->
                    <div class="d-flex align-items-center gap-2" style="min-width: 160px;">
                        <select name="status" class="form-select form-select-custom">
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-outline-success">Filter</button>
                </form>
            </div>
        </div>

        <!-- Appliances Grid -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
            @forelse ($appliances as $appliance)
                <div class="col">
                    <div class="appliance-card card h-100 border-0 shadow-sm">
                        <div class="card-body p-3">

                            <!-- Header: Icon & Status Switch -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="appliance-icon bg-success bg-opacity-10 text-success rounded p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                        <!-- Dynamic Icon Logic -->
                                        @if(stripos($appliance->appliance_name, 'light') !== false)
                                            <i class="bi bi-lightbulb fs-5"></i>
                                        @elseif(stripos($appliance->appliance_name, 'aircon') !== false || stripos($appliance->appliance_name, 'ac') !== false)
                                            <i class="bi bi-snow fs-5"></i>
                                        @elseif(stripos($appliance->appliance_name, 'fan') !== false)
                                            <i class="bi bi-fan fs-5"></i>
                                        @else
                                            <i class="bi bi-plug fs-5"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 140px;" title="{{ $appliance->appliance_name }}">
                                            {{ $appliance->appliance_name }}
                                        </h6>
                                        <div class="text-muted small">{{ $appliance->brand ?? 'Generic' }}</div>
                                    </div>
                                </div>

                                <!-- Toggle Switch -->
                                <div class="form-check form-switch">
                                    <input class="form-check-input fs-5" type="checkbox" role="switch"
                                           id="switch_{{ $appliance->appliance_id }}"
                                           {{ $appliance->status == 'Active' ? 'checked' : '' }}
                                           onchange="toggleAppliance({{ $appliance->appliance_id }})">
                                </div>
                            </div>

                            <!-- Details / Location -->
                            <div class="p-2 bg-light rounded mb-3 border border-light">
                                <div class="d-flex align-items-center gap-2 text-muted small mb-1">
                                    <i class="bi bi-geo-alt text-secondary"></i>
                                    <span class="text-truncate">
                                        {{ $appliance->room->room_Name ?? 'Unknown Room' }}
                                        @if(isset($appliance->room->building))
                                            &bull; {{ $appliance->room->building->building_Name }}
                                        @endif
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted small">
                                    <i class="bi bi-lightning-charge text-warning"></i>
                                    <span>{{ $appliance->consumption ?? '0' }} kWh</span>
                                </div>
                            </div>

                            <!-- Footer Actions -->
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="badge {{ $appliance->status == 'Active' ? 'bg-success' : 'bg-secondary' }} bg-opacity-10 {{ $appliance->status == 'Active' ? 'text-success' : 'text-secondary' }} border px-2 py-1 rounded-pill" style="font-size: 0.7rem;">
                                    {{ strtoupper($appliance->status) }}
                                </span>

                                <div class="btn-group">
                                    @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                                        <button type="button" class="btn btn-sm btn-light border text-muted"
                                                data-bs-toggle="modal" data-bs-target="#editApplianceModal"
                                                data-id="{{ $appliance->appliance_id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                    @endif
                                    @if (auth()->user()->hasRole('Super Admin'))
                                        <button type="button" class="btn btn-sm btn-light border text-danger"
                                                data-bs-toggle="modal" data-bs-target="#deleteApplianceModal"
                                                data-id="{{ $appliance->appliance_id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center w-100">
                    <div class="py-5">
                        <div class="mx-auto mb-3"
                            style="width: 64px; height: 64px; background: #f8fafc; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-plug-fill text-muted opacity-50 fs-3"></i>
                        </div>
                        <h6 class="text-muted mb-0">No appliances found.</h6>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($appliances instanceof \Illuminate\Pagination\LengthAwarePaginator && $appliances->hasPages())
            <div class="mt-4">
                {{ $appliances->appends(request()->query())->links() }}
            </div>
        @endif

    </div>
@endsection

@section('scripts')
    <!-- Include your Modals Here -->
    @include('partials.modals.ControlPanelModals.addAppliance')
    @include('partials.modals.accountModal.logoutWarning')
    {{-- @include('partials.modals.applianceModals.editAppliance') --}}
    {{-- @include('partials.modals.applianceModals.deleteAppliance') --}}

    <script>
        function toggleAppliance(id) {
            // Add your AJAX logic here to toggle status
            console.log('Toggling appliance ' + id);
        }
    </script>
@endsection
