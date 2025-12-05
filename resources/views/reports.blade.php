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
                            <h5 class="fw-bold mb-0 fs-6 fs-lg-4">{{ $reportCount ?? 0 }}</h5>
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
                <div class="reports-list">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <th>Header</th>
                                <th>Building</th>
                                <th>Room</th>
                                <th>Reporter</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </thead>
                            <tbody>
                                @forelse($reports as $report)
                                        <tr>
                                            <td>{{ $report->issue_Title }}</td>
                                            <td>{{ $report->building->building_Name ?? 'N/A' }}</td>
                                            <td>{{ $report->room->room_Name ?? 'N/A' }}</td>
                                            <td>{{ ($report->user->first_name ?? '') . ' '}}</td>
                                            <td><span class="badge bg-{{ $report->status == 'Resolved' ? 'success' : 'danger'}} text-light">{{ $report->status }}</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-success">More</button>
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </td>
                                        </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <h6 class="text-muted">No reports found.</h6>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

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
    @include('partials.modals.accountModal.logoutWarning')
    @include('partials.modals.viewReport')
@endsection
