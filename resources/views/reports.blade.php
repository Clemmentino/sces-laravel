@extends('layouts.app')

@section('title', 'Maintenance Reports - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/reports.css') }}">
@endsection

@section('content')
                                                            @php
    $role = Auth::user()->role ?? null;
    $user = Auth::user();
                                                            @endphp

                                                            <div class="card-section active" id="reports">
                                                                {{-- Header --}}
                                                                <div class="reports-header">
                                                                    @if($role === 'Staff')
                                                                        <div class="welcome-banner mb-3">
                                                                            <h5 class="mb-1">Hello, {{ $user->first_name ?? 'User' }} 👋</h5>
                                                                            <p class="mb-0 text-muted small">
                                                                                Track and manage maintenance reports efficiently.
                                                                            </p>
                                                                        </div>
                                                                    @endif

                                                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mt-2">
                                                                        <div>
                                                                            <h4 class="page-title mb-1">Maintenance Reports</h4>
                                                                            <p class="page-subtitle mb-0">
                                                                                Monitor and resolve reported issues across campus.
                                                                            </p>
                                                                        </div>
                                                                        <button type="button" class="btn btn-success btn-add-report d-flex align-items-center"
                                                                            data-bs-toggle="modal" data-bs-target="#addReport">
                                                                            <i class="bi bi-plus-circle me-2"></i>
                                                                            New Report
                                                                        </button>
                                                                    </div>
                                                                </div>

                                                                <!-- Stats Overview -->
                                                                <div class="row g-2 mb-2">

                                                                    <!-- Card 1 -->
                                                                    <div class="col-4">
                                                                        <div class="card border-0 shadow-sm modern-card h-70">
                                                                            <div
                                                                                class="card-body p-2 p-lg-3 d-flex flex-column flex-lg-row align-items-center gap-1 gap-lg-3 text-center text-lg-start">
                                                                                <!-- Icon -->
                                                                                <div class="rounded p-1 p-lg-2 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center mb-1 mb-lg-0"
                                                                                    style="width: 28px; height: 28px; min-width: 28px; width: 48px; height: 48px;">
                                                                                    <i class="bi bi-file-earmark-text-fill fs-6 fs-lg-4"></i>
                                                                                </div>
                                                                                <!-- Text -->
                                                                                <div>
                                                                                    <h5 class="fw-bold mb-0 fs-6 fs-lg-4">{{ $totalReports ?? $reports->count() }}</h5>
                                                                                    <small class="text-muted d-block text-nowrap" style="font-size: 0.6rem; font-size: 0.8rem;">Total
                                                                                        Users</small>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Card 2 -->
                                                                    <div class="col-4">
                                                                        <div class="card border-0 shadow-sm modern-card h-70">
                                                                            <div
                                                                                class="card-body p-2 p-lg-3 d-flex flex-column flex-lg-row align-items-center gap-1 gap-lg-3 text-center text-lg-start">
                                                                                <div class="rounded p-1 p-lg-2 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center mb-1 mb-lg-0"
                                                                                    style="width: 28px; height: 28px; min-width: 28px; width: 48px; height: 48px;">
                                                                                    <i class="bi bi-check-circle-fill fs-6 fs-lg-4"></i>
                                                                                </div>
                                                                                <div>
                                                                                    <h5 class="fw-bold mb-0 fs-6 fs-lg-4">{{ $resolvedReports ?? 0 }}</h5>
                                                                                    <small class="text-muted d-block text-nowrap" style="font-size: 0.6rem; font-size: 0.8rem;">Active
                                                                                        Users</small>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Card 3 -->
                                                                    <div class="col-4">
                                                                        <div class="card border-0 shadow-sm modern-card h-70">
                                                                            <div
                                                                                class="card-body p-2 p-lg-3 d-flex flex-column flex-lg-row align-items-center gap-1 gap-lg-3 text-center text-lg-start">
                                                                                <div class="rounded p-1 p-lg-2 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center mb-1 mb-lg-0"
                                                                                    style="width: 28px; height: 28px; min-width: 28px; width: 48px; height: 48px;">
                                                                                    <i class="bi bi-exclamation-triangle-fill fs-6 fs-lg-4"></i>
                                                                                </div>
                                                                                <div>
                                                                                    <h5 class="fw-bold mb-0 fs-6 fs-lg-4">{{ $unresolvedReports ?? 0 }}</h5>
                                                                                    <small class="text-muted d-block text-nowrap"
                                                                                        style="font-size: 0.6rem; font-size: 0.8rem;">Inactive</small>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>

                                                                {{-- Filters (In its own card) --}}
                                                                <div class="card border-0 shadow-sm modern-card mb-4">
                                                                    <div class="card-body p-3 pb-2">
                                                                        <div class="row g-3 align-items-center">
                                                                            <div class="col-lg-8">
                                                                                <div class="search-box">
                                                                                    <i class="bi bi-search search-icon"></i>
                                                                                    <input type="text" id="searchReports" class="form-control search-input"
                                                                                        placeholder="Search by ID, description, reporter, or appliance...">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4">
                                                                                <select class="form-select filter-select" id="statusFilter">
                                                                                    <option value="all" selected>All Status</option>
                                                                                    <option value="unresolved">Unresolved</option>
                                                                                    <option value="resolved">Resolved</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                {{-- Reports Grid/List (No outer card wrapper) --}}
                                                                <div class="reports-container">

                                                                    {{-- Desktop: Grid of Cards --}}
                                                                    <div class="d-none d-md-block">
                                                                        <div class="row g-3">
                                                                            @forelse($reports as $report)
                                                                                <div class="col-12 col-lg-6 col-xl-4">
                                                                                    <article class="report-card h-100">
                                                                                        <div class="report-card-inner">

                                                                                            <div class="report-image-container">
                                                                                                @if(!empty($report->image_path))
                                                                                                    <img src="{{ asset('storage/' . $report->image_path) }}" alt="Issue image"
                                                                                                        class="report-image">
                                                                                                @else
                                                                                                    <div class="report-image-placeholder">
                                                                                                        <i class="bi bi-image"></i>
                                                                                                    </div>
                                                                                                @endif
                                                                                            </div>

                                                                                            <div class="report-card-content">
                                                                                                <header class="report-card-header">
                                                                                                    <div class="d-flex align-items-start justify-content-between mb-2">
                                                                                                        <div class="flex-grow-1 me-2">
                                                                                                            <h6 class="report-title mb-1">
                                                                                                                {{ $report->issue_Title }}
                                                                                                            </h6>
                                                                                                            <p class="report-subtitle mb-0">
                                                                                                                {{ $report->building->building_Name ?? 'N/A' }}
                                                                                                            </p>
                                                                                                        </div>
                                                                                                        <div class="dropdown">
                                                                                                            <button class="btn btn-sm btn-light rounded-circle p-0" type="button"
                                                                                                                style="width:32px;height:32px;" id="reportOptions{{ $report->id }}"
                                                                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                                                                <i class="bi bi-three-dots-vertical"></i>
                                                                                                            </button>
                                                                                                            <ul class="dropdown-menu dropdown-menu-end"
                                                                                                                aria-labelledby="reportOptions{{ $report->id }}">
                                                                                                                <li>
                                                                                                                    <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                                                                                        data-bs-target="#viewReport" data-id="{{ $report->id }}">
                                                                                                                        <i class="bi bi-eye me-2"></i>View details
                                                                                                                    </button>
                                                                                                                </li>
                                                                                                                <li>
                                                                                                                    <button type="button" class="dropdown-item text-danger"
                                                                                                                        data-bs-toggle="modal" data-bs-target="#deleteReport"
                                                                                                                        data-id="{{ $report->id }}">
                                                                                                                        <i class="bi bi-trash me-2"></i>Delete
                                                                                                                    </button>
                                                                                                                </li>
                                                                                                            </ul>
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="d-flex align-items-center gap-2 mb-1">
                                                                                                        <span class="report-id-badge">
                                                                                                            #{{ $report->id }}
                                                                                                        </span>
                                                                                                        <span
                                                                                                            class="status-badge {{ $report->status === 'Resolved' ? 'status-active' : 'status-inactive' }}">
                                                                                                            {{ $report->status }}
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </header>

                                                                                                <div class="report-card-meta border-top pt-2 mt-2 gap-3">
                                                                                                    <div class="meta-item">
                                                                                                        <i class="bi bi-geo-alt bg-light rounded p-1 text-center" style="width: 32px; height: 32px; display: grid; place-items: center;"></i>
                                                                                                        <span>{{ $report->room->room_Name ?? 'N/A' }}</span>
                                                                                                    </div>
                                                                                                    <div class="meta-item">
                                                                                                        <i class="bi bi-lightning-charge bg-light rounded p-1 text-center" style="width: 32px; height: 32px; display: grid; place-items: center;"></i>
                                                                                                        <span>{{ $report->appliance ?? 'Appliance' }}</span>
                                                                                                    </div>
                                                                                                    <div class="meta-item">
                                                                                                        <i class="bi bi-person-circle bg-light rounded p-1 text-center" style="width: 32px; height: 32px; display: grid; place-items: center;"></i>
                                                                                                        <span>
                                                                                                            {{ trim(($report->user->first_name ?? '') . ' ' . ($report->user->last_name ?? '')) ?: 'Unknown' }}
                                                                                                        </span>
                                                                                                    </div>
                                                                                                    <div class="meta-item">
                                                                                                        <i class="bi bi-calendar3 bg-light rounded p-1 text-center" style="width: 32px; height: 32px; display: grid; place-items: center;"></i>
                                                                                                        <span>
                                                                                                            {{ $report->created_at ? $report->created_at->format('M d, Y') : 'No date' }}
                                                                                                        </span>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>

                                                                                        </div>
                                                                                    </article>
                                                                                </div>
                                                                            @empty
                                                                                <div class="col-12">
                                                                                    <div class="py-5 text-center">
                                                                                        <div class="mx-auto mb-3"
                                                                                            style="width:64px;height:64px;border-radius:50%;background:#f8fafc;display:flex;align-items:center;justify-content:center;">
                                                                                            <i class="bi bi-clipboard-x text-muted fs-3"></i>
                                                                                        </div>
                                                                                        <h6 class="text-muted mb-0">No reports found.</h6>
                                                                                    </div>
                                                                                </div>
                                                                            @endforelse
                                                                        </div>
                                                                    </div>

                                                                    {{-- Mobile: List of individual cards --}}
                                                                    <div class="d-md-none">
                                                                        @forelse($reports as $report)
                                                                            @php $collapseId = 'reportMobile' . $report->id; @endphp
                                                                            <article class="report-mobile-item mb-3 shadow-sm rounded border bg-white">
                                                                                <div class="report-mobile-row">
                                                                                    <div class="report-mobile-thumb">
                                                                                        @if(!empty($report->image_path))
                                                                                            <img src="{{ asset('storage/' . $report->image_path) }}" alt="Issue image">
                                                                                        @else
                                                                                            <i class="bi bi-image text-muted fs-4"></i>
                                                                                        @endif
                                                                                    </div>

                                                                                    <div class="report-mobile-main flex-grow-1">
                                                                                        <button class="report-mobile-toggle" type="button" data-bs-toggle="collapse"
                                                                                            data-bs-target="#{{ $collapseId }}" aria-expanded="false" aria-controls="{{ $collapseId }}">
                                                                                            <div class="d-flex justify-content-between align-items-start w-100">
                                                                                                <div class="text-start flex-grow-1 me-2">
                                                                                                    <h6 class="report-mobile-title">
                                                                                                        {{ $report->issue_Title }}
                                                                                                    </h6>
                                                                                                    <div class="report-mobile-subtitle">
                                                                                                        {{ $report->building->building_Name ?? 'N/A' }}
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="text-end d-flex flex-column align-items-end">
                                                                                                    <span
                                                                                                        class="badge rounded-pill mb-1
                                                                                                                    {{ $report->status === 'Resolved' ? 'bg-success bg-opacity-10 text-success border border-success' : 'bg-danger bg-opacity-10 text-danger border border-danger' }}">
                                                                                                        {{ $report->status }}
                                                                                                    </span>
                                                                                                    <i class="bi bi-chevron-down text-muted small"></i>
                                                                                                </div>
                                                                                            </div>
                                                                                        </button>

                                                                                        <div id="{{ $collapseId }}" class="collapse report-mobile-details">
                                                                                            <div class="pt-3 mt-2 border-top">
                                                                                                <div class="detail-row">
                                                                                                    <span class="detail-label">Report ID</span>
                                                                                                    <span class="detail-value">#{{ $report->id }}</span>
                                                                                                </div>
                                                                                                <div class="detail-row">
                                                                                                    <span class="detail-label">Room</span>
                                                                                                    <span class="detail-value">
                                                                                                        {{ $report->room->room_Name ?? 'N/A' }}
                                                                                                    </span>
                                                                                                </div>
                                                                                                <div class="detail-row">
                                                                                                    <span class="detail-label">Appliance</span>
                                                                                                    <span class="detail-value">
                                                                                                        {{ $report->appliance ?? 'Appliance' }}
                                                                                                    </span>
                                                                                                </div>
                                                                                                <div class="detail-row">
                                                                                                    <span class="detail-label">Reporter</span>
                                                                                                    <span class="detail-value">
                                                                                                        {{ trim(($report->user->first_name ?? '') . ' ' . ($report->user->last_name ?? '')) ?: 'Unknown' }}
                                                                                                    </span>
                                                                                                </div>
                                                                                                <div class="detail-row">
                                                                                                    <span class="detail-label">Date</span>
                                                                                                    <span class="detail-value">
                                                                                                        {{ $report->created_at ? $report->created_at->format('M d, Y · h:i A') : 'No date' }}
                                                                                                    </span>
                                                                                                </div>

                                                                                                <div class="d-flex gap-2 mt-3">
                                                                                                    <button type="button" class="btn btn-sm btn-outline-success flex-fill"
                                                                                                        data-bs-toggle="modal" data-bs-target="#viewReport" data-id="{{ $report->id }}">
                                                                                                        <i class="bi bi-eye me-1"></i>View
                                                                                                    </button>
                                                                                                    <button type="button" class="btn btn-sm btn-outline-danger flex-fill"
                                                                                                        data-bs-toggle="modal" data-bs-target="#deleteReportModal"
                                                                                                        data-id="{{ $report->id }}">
                                                                                                        <i class="bi bi-trash me-1"></i>Delete
                                                                                                    </button>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </article>
                                                                        @empty
                                                                            <div class="py-5 text-center">
                                                                                <div class="mx-auto mb-3"
                                                                                    style="width:64px;height:64px;border-radius:50%;background:#f8fafc;display:flex;align-items:center;justify-content:center;">
                                                                                    <i class="bi bi-clipboard-x text-muted fs-3"></i>
                                                                                </div>
                                                                                <h6 class="text-muted mb-0">No reports found.</h6>
                                                                            </div>
                                                                        @endforelse
                                                                    </div>
                                                                </div>

                                                                {{-- Pagination --}}
                                                                <div class="mt-4 d-none d-md-block">
                                                                    @if(method_exists($reports, 'links'))
                                                                        {{ $reports->links() }}
                                                                    @endif
                                                                </div>
                                                            </div>
@endsection

@section('scripts')
    @include('partials.modals.reportModal.addReport')
    @include('partials.modals.reportModal.viewReport')
@endsection
