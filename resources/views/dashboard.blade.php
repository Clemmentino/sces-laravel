@extends('layouts.app')

@section('title', 'Dashboard - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/piechart.css') }}">
    <link rel="stylesheet" href="{{ asset('css/linegraph.css') }}">
@endsection

@section('content')
    <div class="card-section active" id="dashboard-app">
        <!-- Greeting Section -->
        <div class="top-header pb-2">
            <h4 class="fw-bold">Hello, {{ Auth::user()->first_name ?? 'User' }} 👋</h4>
            <p class="text-muted small mb-3 mb-md-4">What are you looking for today?</p>
        </div>

        <!-- Charts Row -->
        <div class="row g-3 g-md-4 mb-3 mb-md-4">

            <!-- Pie Chart Card -->
            <div class="col-12 col-lg-6">
                <pie-chart-component></pie-chart-component>
            </div>

            <!-- Line Chart Card -->
            <div class="col-12 col-lg-6">
                <line-chart-component></line-chart-component>
            </div>
        </div>
        <!-- End of Row -->
        <!--
        <div class="card-body">
            <calendar-widget></calendar-widget>
        </div>  End of Dashboard App -->
@endsection

@section('scripts')
    @include('partials.modals.accountModal.logoutWarning')
    @vite(['resources/js/dashboard.js'])
@endsection
