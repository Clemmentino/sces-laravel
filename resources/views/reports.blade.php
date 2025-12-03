@extends('layouts.app')

@section('title', 'Maintenance Reports - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/reports.css') }}">
@endsection

@section('content')
    <div class="card-section active" id="reportsPanel">

        <!-- Header -->
        <div class="control-panel-header mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="page-title mb-1">Maintenance Reports</h4>
                    <p class="page-subtitle mb-0">Monitor and resolve reported issues across campus</p>
                </div>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addReport">
                    <i class="bi bi-plus-circle me-2"></i>New Report
                </button>
            </div>
        </div>

        <!-- Stats Overview (Responsive Fix) -->
        <div class="row g-2 mb-2">

            <!-- Total Reports -->
            <div class="col-4">
                <div class="card border-0 shadow-sm modern-card h-70">
                    <div
                        class="card-body p-2 p-lg-3 d-flex flex-column flex-lg-row align-items-center gap-1 gap-lg-3 text-center text-lg-start">
                        <div class="rounded p-1 p-lg-2 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center mb-1 mb-lg-0"
                            style="width: 28px; height: 28px; min-width: 28px; width: 48px; height: 48px;">
                            <i class="bi bi-file-earmark-text fs-6 fs-lg-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 fs-6 fs-lg-4">{{ $totalReports ?? 0 }}</h5>
                            <small class="text-muted d-block text-nowrap"
                                style="font-size: 0.6rem; font-size: 0.8rem;">Total Reports</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resolved -->
            <div class="col-4">
                <div class="card border-0 shadow-sm modern-card h-70">
                    <div
                        class="card-body p-2 p-lg-3 d-flex flex-column flex-lg-row align-items-center gap-1 gap-lg-3 text-center text-lg-start">
                        <div class="rounded p-1 p-lg-2 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center mb-1 mb-lg-0"
                            style="width: 28px; height: 28px; min-width: 28px; width: 48px; height: 48px;">
                            <i class="bi bi-check-circle fs-6 fs-lg-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 fs-6 fs-lg-4">{{ $resolvedReports ?? 0 }}</h5>
                            <small class="text-muted d-block text-nowrap"
                                style="font-size: 0.6rem; font-size: 0.8rem;">Resolved</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Unresolved -->
            <div class="col-4">
                <div class="card border-0 shadow-sm modern-card h-70">
                    <div
                        class="card-body p-2 p-lg-3 d-flex flex-column flex-lg-row align-items-center gap-1 gap-lg-3 text-center text-lg-start">
                        <div class="rounded p-1 p-lg-2 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center mb-1 mb-lg-0"
                            style="width: 28px; height: 28px; min-width: 28px; width: 48px; height: 48px;">
                            <i class="bi bi-exclamation-circle fs-6 fs-lg-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 fs-6 fs-lg-4">{{ $unresolvedReports ?? 0 }}</h5>
                            <small class="text-muted d-block text-nowrap"
                                style="font-size: 0.6rem; font-size: 0.8rem;">Unresolved</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Search & Filter Bar -->
        <div class="card border-0 shadow-sm modern-card mb-4">
            <div class="card-body p-3">
                <form action="#" method="GET" class="d-flex flex-wrap gap-3 align-items-center">
                    <!-- Search Input -->
                    <div class="position-relative flex-grow-1" style="min-width: 200px;">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" id="searchReports" class="form-control ps-5"
                            placeholder="Search by ID, subject, or reporter...">
                    </div>

                    <!-- Filter Dropdown -->
                    <div class="d-flex align-items-center gap-2" style="min-width: 160px;">
                        <select class="form-select form-select-custom filter-select">
                            <option value="all">All Status</option>
                            <option value="unresolved">Unresolved</option>
                            <option value="resolved">Resolved</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <!-- Reports List -->
        <div class="card border-0 shadow-sm modern-card bg-md-white">
            <div class="card-body p-0">

                <!-- Desktop Table Header -->
                <div class="d-none d-md-flex bg-light border-bottom p-3 fw-bold text-muted small text-uppercase">
                    <div style="width: 80px;">ID</div>
                    <div class="flex-grow-1 px-3">Issue Details</div>
                    <div style="width: 180px;">Location</div>
                    <div class="text-end" style="width: 120px;">Status</div>
                    <div style="width: 50px;"></div>
                </div>

                <div class="reports-list">
                    @php
                        // Example Data (Replace with real data)
                        $reports = [
                            ['id' => '001', 'title' => 'Broken light fixture', 'desc' => 'Light not working', 'reporter' => 'Mark Jhon', 'location' => 'Academic Bldg, Room 101', 'date' => 'Nov 18, 2025', 'status' => 'unresolved'],
                            ['id' => '002', 'title' => 'AC not cooling properly', 'desc' => 'Temperature issue', 'reporter' => 'Jacob Graham', 'location' => 'Science Bldg, Room 205', 'date' => 'Nov 15, 2025', 'status' => 'resolved'],
                        ];
                    @endphp

                    @forelse($reports as $report)

                        <!-- DESKTOP VIEW (Table Row) -->
                        <div class="d-none d-md-flex align-items-center border-bottom p-3 hover-bg-light transition-base">
                            <div style="width: 80px;" class="text-muted small font-monospace">#{{ $report['id'] }}</div>
                            <div class="flex-grow-1 px-3">
                                <div class="fw-bold text-dark">{{ $report['title'] }}</div>
                                <div class="small text-muted"><i class="bi bi-person me-1"></i> {{ $report['reporter'] }} &bull;
                                    {{ $report['date'] }}</div>
                            </div>
                            <div style="width: 180px;" class="small text-muted"><i class="bi bi-geo-alt me-1"></i>
                                {{ $report['location'] }}</div>
                            <div class="text-end" style="width: 120px;">
                                <span
                                    class="badge bg-{{ $report['status'] == 'resolved' ? 'success' : 'danger' }} bg-opacity-10 text-{{ $report['status'] == 'resolved' ? 'success' : 'danger' }} border border-{{ $report['status'] == 'resolved' ? 'success' : 'danger' }} px-3 py-2 rounded-pill">
                                    {{ ucfirst($report['status']) }}
                                </span>
                            </div>
                            <div class="text-end ms-3" style="width: 50px;">
                                <button class="btn btn-sm btn-light border-0 text-muted view-report-btn" type="button"
                                    data-bs-toggle="modal" data-bs-target="#viewReportModal" data-id="{{ $report['id'] }}"
                                    data-title="{{ $report['title'] }}" data-desc="{{ $report['desc'] }}"
                                    data-reporter="{{ $report['reporter'] }}" data-location="{{ $report['location'] }}"
                                    data-date="{{ $report['date'] }}" data-status="{{ $report['status'] }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- MOBILE VIEW (Card Style) -->
                        <div class="d-md-none card border-0 shadow-sm mb-3 rounded-3">
                            <div class="card-body p-3">
                                <!-- Top Row: ID & Action -->
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small font-monospace">#{{ $report['id'] }}</span>

                                    <!-- Wired Up Button -->
                                    <button
                                        class="btn btn-sm btn-light bg-light border-0 rounded-2 text-secondary view-report-btn"
                                        type="button" data-bs-toggle="modal" data-bs-target="#viewReportModal"
                                        data-id="{{ $report['id'] }}" data-title="{{ $report['title'] }}"
                                        data-desc="{{ $report['desc'] }}" data-reporter="{{ $report['reporter'] }}"
                                        data-location="{{ $report['location'] }}" data-date="{{ $report['date'] }}"
                                        data-status="{{ $report['status'] }}" style="width: 32px; height: 32px;">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>

                                <!-- Title -->
                                <h6 class="fw-bold text-dark mb-2">{{ $report['title'] }}</h6>

                                <!-- Meta Info -->
                                <div class="d-flex flex-wrap gap-3 mb-3 text-muted small">
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="bi bi-person"></i> {{ $report['reporter'] }}
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="bi bi-calendar3"></i> {{ $report['date'] }}
                                    </div>
                                </div>

                                <!-- Location -->
                                <div class="mb-3 text-muted small d-flex align-items-start gap-2">
                                    <i class="bi bi-geo-alt mt-1"></i>
                                    <span>{{ $report['location'] }}</span>
                                </div>

                                <!-- Status Badge -->
                                <div>
                                    <span
                                        class="badge bg-{{ $report['status'] == 'resolved' ? 'success' : 'danger' }} bg-opacity-10 text-{{ $report['status'] == 'resolved' ? 'success' : 'danger' }} border border-{{ $report['status'] == 'resolved' ? 'success' : 'danger' }} px-3 py-2 rounded-pill fw-normal">
                                        {{ ucfirst($report['status']) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                    @empty
                        <div class="text-center py-5">
                            <h6 class="text-muted">No reports found.</h6>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="p-3 border-top d-none d-md-block"> <!-- Hide pagination container on mobile if empty -->
                    <!-- {{-- $reports->links() --}} -->
                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
    @include('partials.modals.reportModal.addReport')
    <!-- Ensure the ID of the modal inside this include matches '#viewReportModal' -->
    @include('partials.modals.viewReport')
@endsection
