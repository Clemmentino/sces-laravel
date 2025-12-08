@extends('layouts.app')

@section('title', 'Schedule - Smart Campus Energy System')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/schedule.css') }}">
    @vite(['resources/css/app.css', 'resources/js/calendar.js'])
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
                    <div>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addScheduleModal">
                            <i class="bi bi-plus-circle me-2"></i>Add Schedule
                        </button>
                    </div>
                @endif
            </div>
        </div>


        <div id="calendar-app" class="">
            <calendar-component 
                :events-url="'{{ route('schedule.events') }}'"
                :buildings='@json($buildings)'
            ></calendar-component>
        </div>

        {{-- <!-- Tablet/iPad Card View (< 1200px) -->
        <div class="d-xl-none">
            <div class="row row-cols-1 g-3">
                @forelse ($schedules ?? [] as $schedule)
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <!-- Time Badge -->
                                    <div>
                                        <div class="fw-bold text-dark fs-5">
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} -
                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                        </div>
                                        <div class="small text-muted">
                                            {{ \Carbon\Carbon::parse($schedule->start_time)->diffInHours(\Carbon\Carbon::parse($schedule->end_time)) }}h
                                            Duration
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <button class="btn btn-sm btn-light border-0 text-muted p-1">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                </div>

                                <!-- Course Info -->
                                <div class="mb-3">
                                    <h6 class="fw-bold text-success mb-2">
                                        {{ $schedule->course_code ?? 'CS101' }} -
                                        {{ $schedule->course_name ?? 'Unknown Course' }}
                                    </h6>
                                </div>

                                <!-- Details -->
                                <div class="border-top pt-3">
                                    <div class="small text-muted mb-2">
                                        <i class="bi bi-person me-2"></i>{{ $schedule->instructor ?? 'TBA' }}
                                    </div>
                                    <div class="small text-muted mb-3">
                                        <i class="bi bi-geo-alt me-2"></i>{{ $schedule->building ?? 'Building' }} &bull;
                                        {{ $schedule->room ?? 'Room' }}
                                    </div>
                                    <span
                                        class="badge bg-success bg-opacity-10 text-success border border-success px-3 py-2 rounded-pill fw-semibold">
                                        ONGOING
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <div class="mx-auto mb-3"
                                style="width: 64px; height: 64px; background: #f8fafc; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-calendar-x text-muted opacity-50 fs-3"></i>
                            </div>
                            <h6 class="text-muted mb-0">No schedules found for this date.</h6>
                        </div>
                    </div>
                @endforelse
            </div>
        </div> --}}

    </div>

@endsection

@section('scripts')
    @include('partials.modals.scheduleModals.addSchedule')
    <script>

    </script>
@endsection
