@extends('layouts.app')

@section('title', 'Account Settings - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/account.css') }}">
@endsection

@section('content')
    <div class="card-section active" id="controlPanel">
        <!-- Control Panel Header -->
        <div class="profile-panel-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="page-title mb-1 fw-bold">Account Settings</h4>
                    <p class="page-subtitle mb-0 text-muted" style="font-size: 14px;">Manage your account details and
                        preferences</p>
                </div>
                <!-- Logout Button -->
                <div>
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#logoutModal">
                        <i class="bi bi-box-arrow-right me-2"></i>Log Out
                    </button>
                </div>
            </div>
        </div>


        <!-- Profile Header Card -->
        <div class="card border-0 shadow-sm mb-3 profile-header-card">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <!-- Profile Image -->
                    <div class="col-auto">
                        <div class="position-relative">
                            <img src="{{ asset('images/f1.png') }}" alt="Profile" class="rounded-circle profile-image"
                                id="profileImage">
                        </div>
                    </div>

                    <div class="col">
                        <div class="row">
                            <!-- Name and Title with Edit Button -->
                            <div class="col-md-4">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h5 class="profile-name mb-0" id="displayName">
                                        {{ Auth::user()->first_name ?? 'User' }} {{ Auth::user()->last_name ?? 'User' }}
                                    </h5>
                                    <button class="btn btn-sm btn-light rounded-circle p-1 edit-btn" data-bs-toggle="modal"
                                        data-bs-target="#editProfileModal">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </div>
                                <p class="profile-title mb-0">
                                    <span class="badge-role">
                                        {{ Auth::user()->roleRelation->role ?? 'User' }}
                                    </span>
                                </p>
                            </div>

                            <!-- Contact Information Grid -->
                            <div class="col-md-8">
                                <div class="row g-3">
                                    <div class="col-6 col-xl-3">
                                        <div class="info-item">
                                            <span class="info-label">Staff ID</span>
                                            <span class="info-value">{{ Auth::user()->id }}</span>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-3">
                                        <div class="info-item">
                                            <span class="info-label">Phone number</span>
                                            <span class="info-value">0912 345 3254</span>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-3">
                                        <div class="info-item">
                                            <span class="info-label">Staff Account</span>
                                            <span class="info-value">{{ Auth::user()->username }}</span>
                                        </div>
                                    </div>
                                    <div class="col-6 col-xl-3">
                                        <div class="info-item">
                                            <span class="info-label">Email</span>
                                            <span class="info-value">{{ Auth::user()->email }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Personal Information Card -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body px-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="section-title mb-0">Personal Information</h6>
                    <button class="btn btn-sm btn-light rounded-circle p-1 edit-btn" data-bs-toggle="modal"
                        data-bs-target="#editPersonalModal">
                        <i class="bi bi-pencil"></i>
                    </button>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="info-item">
                            <span class="info-label">Gender</span>
                            <span class="info-value">Male</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-item">
                            <span class="info-label">Date of birth</span>
                            <span class="info-value">20th December, 2005</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-item">
                            <span class="info-label">Hometown</span>
                            <span class="info-value">Panabo City</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-item">
                            <span class="info-label">Nationality</span>
                            <span class="info-value">Filipino</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-item">
                            <span class="info-label">Religion</span>
                            <span class="info-value">None</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-item">
                            <span class="info-label">Language</span>
                            <span class="info-value">English, Filipino</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-item">
                            <span class="info-label">Marital status</span>
                            <span class="info-value">Single</span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="info-item">
                            <span class="info-label">Address</span>
                            <span class="info-value">Block 3, Purok 6, San Vicente Village, Panabo City</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End of Card Section -->
@endsection

@section('scripts')
    @include('partials.modals.accountModal.editInfoAccount')
    @include('partials.modals.accountModal.editProfileAccount')
    @include('partials.modals.accountModal.logoutWarning')
@endsection
