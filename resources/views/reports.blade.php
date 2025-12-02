@extends('layouts.app')

@section('title', 'Maintenance Reports - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/reports.css') }}">
@endsection

@section('content')
            <?php $role = Auth::user()->role; ?>
            <div class="card-section active" id="reports">
                <!-- Reports Header -->
                <div class="reports-header">
                  @if($role === 'Staff')
                    <div class="top-header pt-1 pb-2 mt-2">
                      <h4 class="fw-bold">Hello, {{ Auth::user()->first_name ?? 'User' }} 👋</h4>
                        <p class="text-muted small mb-3 mb-md-4">Track and manage maintenance reports efficiently</p>
                    </div>
                  @endif
                  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                      <h4 class="page-title mb-1">Maintenance Reports</h4>
                      <p class="page-subtitle mb-0">Monitor and resolve reported issues across campus</p>
                    </div>
                    <button type="button" class="btn btn-success btn-add-report" data-bs-toggle="modal" data-bs-target="#addAppliance">
                            <i class="bi bi-plus-circle me-2"></i>Assign Appliance
                        </button>
                  </div>
                </div>
                <!-- Statistics Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4 col-sm-12">
                      <div class="stat-card stat-primary">
                        <div class="stat-icon">
                          <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <div class="stat-details">
                          <h3 class="stat-number">4</h3>
                          <p class="stat-label">Total Reports</p>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                      <div class="stat-card stat-primary">
                        <div class="stat-icon">
                          <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="stat-details">
                          <h3 class="stat-number">2</h3>
                          <p class="stat-label">Resolved</p>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                      <div class="stat-card stat-danger">
                        <div class="stat-icon">
                          <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div class="stat-details">
                          <h3 class="stat-number">2</h3>
                          <p class="stat-label">Unresolved</p>
                        </div>
                      </div>
                    </div>
                  </div>


                <!-- Reports List -->
                <div class="card border-0 shadow-sm modern-card mt-4">
                  <div class="card-body p-md-4 p-sm-0">
                    <!-- Search and Filter -->
                    <div class="reports-actions mb-4">
                      <div class="row g-3 align-items-center">
                        <div class="col-lg-8">
                          <div class="search-box">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" id="searchReports" class="form-control search-input" placeholder="Search by ID, description, reporter, or appliance...">
                          </div>
                        </div>
                        <div class="col-lg-4">
                          <select class="form-select filter-select">
                            <option value="all">All Status</option>
                            <option value="unresolved">Unresolved</option>
                            <option value="resolved">Resolved</option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <!-- Reports Cards -->
                    <div class="reports-list">
                      @php
    $reports = [
        ['id' => '001', 'title' => 'Broken light fixture', 'desc' => 'Light not working in classroom', 'reporter' => 'Mark Jhon', 'location' => 'Academic Bldg, Room 101', 'date' => 'Nov 18, 2025', 'appliance' => 'Lights', 'icon' => 'lightbulb', 'status' => 'unresolved'],
        ['id' => '002', 'title' => 'AC not cooling properly', 'desc' => 'Temperature control malfunction', 'reporter' => 'Jacob Graham', 'location' => 'Science Bldg, Room 205', 'date' => 'Nov 15, 2025', 'appliance' => 'Aircon', 'icon' => 'snow', 'status' => 'resolved'],
        ['id' => '003', 'title' => 'Ceiling fan malfunction', 'desc' => 'Fan not turning on', 'reporter' => 'John Loide Cruz', 'location' => 'NTED Bldg, Room 103', 'date' => 'Nov 10, 2025', 'appliance' => 'Fan', 'icon' => 'fan', 'status' => 'resolved'],
        ['id' => '004', 'title' => 'Display not showing', 'desc' => 'TV screen remains black when turned on', 'reporter' => 'Sarah Williams', 'location' => 'IC Bldg, Room 302', 'date' => 'Nov 19, 2025', 'appliance' => 'TV', 'icon' => 'tv', 'status' => 'unresolved']
    ];
                      @endphp

                      @foreach($reports as $report)
                      <div class="report-card">
                        <div class="report-card-header">
                          <div class="d-flex align-items-center gap-3 flex-wrap">
                            <span class="report-id-badge">#{{ $report['id'] }}</span>
                            <div class="appliance-badge appliance-{{ strtolower($report['appliance']) }}">
                              <i class="bi bi-{{ $report['icon'] }}"></i> {{ $report['appliance'] }}
                            </div>
                            <span class="status-badge status-{{ $report['status'] }}">{{ ucfirst($report['status']) }}</span>
                          </div>
                          <button class="btn btn-sm btn-outline-success action-btn rounded-3" type="button" data-bs-toggle="modal" data-bs-target="#viewReport">
                            <i class="bi bi-eye"></i> View Details
                          </button>
                        </div>
                        <div class="report-card-body">
                          <h6 class="report-card-title">{{ $report['title'] }}</h6>
                          <p class="report-card-desc">{{ $report['desc'] }}</p>
                          <div class="report-card-meta">
                            <div class="meta-item">
                              <i class="bi bi-person-circle"></i>
                              <span>{{ $report['reporter'] }}</span>
                            </div>
                            <div class="meta-item">
                              <i class="bi bi-geo-alt-fill"></i>
                              <span>{{ $report['location'] }}</span>
                            </div>
                            <div class="meta-item">
                              <i class="bi bi-calendar3"></i>
                              <span>{{ $report['date'] }}</span>
                            </div>
                          </div>
                        </div>
                      </div>
                      @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                      <div class="text-muted small">Showing 1 - 4 of 4 reports</div>
                      <nav>
                        <ul class="pagination pagination-sm mb-0">
                          <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1"><i class="bi bi-chevron-left"></i></a>
                          </li>
                          <li class="page-item active"><a class="page-link" href="#">1</a></li>
                          <li class="page-item disabled">
                            <a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a>
                          </li>
                        </ul>
                      </nav>
                    </div>
                  </div>
                </div>
            </div> <!-- End of Card Section -->
@endsection

@section('scripts')
    @include('partials.modals.reportModal.addReport')
    @include('partials.modals.viewReport')
@endsection
