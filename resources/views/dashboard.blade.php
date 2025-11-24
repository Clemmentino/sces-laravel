<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-name" content="{{ Auth::user()->name ?? 'User' }}">
    <title>Dashboard - Smart Campus Energy System</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/piechart.css') }}">
    <link rel="stylesheet" href="{{ asset('css/linegraph.css') }}">




    <!-- Vue + Dashboard JS -->
    @vite(['resources/js/dashboard.js'])
</head>

<body>
    <!-- Sidebar -->
    <aside>
        @include('partials.sidebar')
    </aside>

    <!-- Main Content -->
    <div class="main-content" id="main-content">
        <div class="container-fluid px-md-2">
            <div class="card-section active" id="dashboard-app">
                <!-- Greeting Section -->
                <div class="top-header pt-1 pb-2 mt-2">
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
                </div> <!-- End of Row -->
            </div> <!-- End of Dashboard App -->
        </div> <!-- End of Container -->


 @include('partials.footer')

    </div> <!-- End of Main Content -->

    <script src="{{ asset('js/sidebar.js') }}" defer></script>
</body>

</html>
