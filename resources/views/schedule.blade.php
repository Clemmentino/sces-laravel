@extends('layouts.app')

@section('title', 'Schedule - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/schedule.css') }}">
@endsection

@section('content')
    <div class="card-section active" id="schedulePanel">

        <!-- Header (Locked Design) -->
        <div class="control-panel-header mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="page-title mb-1">Schedule Panel</h4>
                    <p class="page-subtitle mb-0">Monitor and manage class schedules across buildings</p>
                </div>

                @if (auth()->user()->hasRole(['Super Admin', 'Admin']))
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addScheduleModal">
                        <i class="bi bi-plus-circle me-2"></i>Add Schedule
                    </button>
                @endif
            </div>
        </div>

        <!-- Controls / Filter Bar (Responsive Flex) -->
        <div class="card border-0 shadow-sm modern-card mb-4">
            <div class="card-body p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <!-- Date Navigation -->
                    <div
                        class="d-flex align-items-center gap-2 flex-grow-1 justify-content-center justify-content-md-start">
                        <button class="btn btn-light border btn-sm"><i class="bi bi-chevron-left"></i></button>
                        <div class="fw-bold mx-2 text-dark text-center" style="min-width: 140px; font-size: 0.95rem;">
                            {{ now()->format('D, M d, Y') }}
                        </div>
                        <button class="btn btn-light border btn-sm"><i class="bi bi-chevron-right"></i></button>
                        <button class="btn btn-light border btn-sm ms-1 d-none d-sm-inline-block">Today</button>
                    </div>

                    <!-- Filter (Compact) -->
                    <div class="d-flex align-items-center gap-2 flex-grow-1 justify-content-center justify-content-md-end">
                        <label class="text-muted small fw-semibold mb-0 text-nowrap">Building:</label>
                        <select class="form-select form-select-custom form-select-sm"
                            style="width: 160px; min-width: 140px;">
                            <option value="all">All Buildings</option>
                            <option value="1">Academic Bldg</option>
                            <option value="2">Science Comp</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        <!-- Schedule List (Flat Design) -->
        <div class="card border-0 shadow-sm modern-card">
            <div class="card-body p-0">

                <!-- Table Header (Hidden on Mobile) -->
                <div class="d-none d-md-flex bg-light border-bottom p-3 fw-bold text-muted small text-uppercase">
                    <div style="width: 140px;">Time</div>
                    <div class="flex-grow-1 px-3">Class Information</div>
                    <div style="width: 120px;" class="text-end">Status</div>
                    <div style="width: 50px;"></div>
                </div>

                <!-- Schedule Items Loop -->
                <div class="schedule-list">
                    @forelse ($schedules ?? [] as $schedule)
                        <div
                            class="d-flex flex-column flex-md-row align-items-center border-bottom p-3 hover-bg-light transition-base position-relative">

                            <!-- Time Column -->
                            <div style="width: 140px;" class="text-center text-md-start mb-2 mb-md-0 w-100">
                                <div class="fw-bold text-dark fs-6">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</div>
                                <div class="small text-muted">
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->diffInHours(\Carbon\Carbon::parse($schedule->end_time)) }}h
                                    Duration
                                </div>
                            </div>

                            <!-- Info Column -->
                            <div class="flex-grow-1 px-md-3 text-center text-md-start mb-2 mb-md-0 w-100">
                                <div class="fw-bold text-success mb-1">{{ $schedule->course_code ?? 'CS101' }} -
                                    {{ $schedule->course_name ?? 'Unknown Course' }}</div>
                                <div
                                    class="small text-muted d-flex align-items-center justify-content-center justify-content-md-start gap-3">
                                    <span><i class="bi bi-person me-1"></i> {{ $schedule->instructor ?? 'TBA' }}</span>
                                    <span><i class="bi bi-geo-alt me-1"></i> {{ $schedule->building ?? 'Building' }} &bull;
                                        {{ $schedule->room ?? 'Room' }}</span>
                                </div>
                            </div>

                            <!-- Status Column -->
                            <div class="text-end w-100" style="width: 120px;">
                                <span
                                    class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill fw-semibold">
                                    ONGOING
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="text-end ms-3 position-absolute-mobile" style="width: 50px;">
                                <button class="btn btn-sm btn-link text-muted"><i
                                        class="bi bi-three-dots-vertical"></i></button>
                            </div>
                        </div>
                    @empty
                        <!-- Empty State -->
                        <div class="col-12 text-center w-100">
                            <div class="py-5">
                                <div class="mx-auto mb-3"
                                    style="width: 64px; height: 64px; background: #f8fafc; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-calendar-x text-muted opacity-50 fs-3"></i>
                                </div>
                                <h6 class="text-muted mb-0">No schedules found for this date.</h6>
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>
            @endif
        </div>

    </div>

    <!-- Include Modal -->
    @include('partials.modals.scheduleModals.addSchedule')
@endsection

@section('scripts')
    <!-- Add scripts if needed -->
@endsection
    