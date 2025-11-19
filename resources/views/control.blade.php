<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Smart Campus Dashboard</title>

  <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

  <!-- jQuery -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js" defer></script>

  <!-- Styles -->
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/control.css') }}">
    
  @include('partials.modals.addAppliance')
  @include('partials.modals.manageAppliance')


</head>

<body>
  <!-- Sidebar -->
    <aside>
        @include('partials.sidebar')
    </aside>

  <!-- Main Content -->
  <div class="main-content" id="main-content">
    <div class="container-fluid px-md-2">
      <div class="card-section active" id="controlPanel">
        <!-- Control Panel Header -->
<div class="control-panel-header">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h4 class="page-title mb-1">Control Panel</h4>
            <p class="page-subtitle mb-0">Monitor and manage all appliances across buildings</p>
        </div>
        <button type="button" class="btn btn-success btn-add-appliance" data-bs-toggle="modal" data-bs-target="#addAppliance">
            <i class="bi bi-plus-circle me-2"></i>Add Appliance
        </button>
    </div>
</div>





<!-- Class Schedule Card -->
<div class="card border-0 shadow-sm modern-card mt-4">
    <div class="card-body p-4">
        <div class="section-header mb-4">
            <div class="d-flex align-items-center gap-2">
                <div class="section-icon bg-primary-subtle">
                    <i class="bi bi-calendar-check text-primary"></i>
                </div>
                <div>
                    <h6 class="section-title mb-0">Class Schedule</h6>
                    <p class="section-subtitle mb-0">Add and manage class schedules</p>
                </div>
            </div>
        </div>

        <form class="modern-form">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="courseCode" class="form-label">Course Code</label>
                    <input type="text" class="form-control" id="courseCode" placeholder="e.g., CS101">
                </div>
                <div class="col-md-6">
                    <label for="instructorName" class="form-label">Instructor Name</label>
                    <input type="text" class="form-control" id="instructorName" placeholder="e.g., Dr. Smith">
                </div>
                <div class="col-md-6">
                    <label for="buildingName" class="form-label">Building</label>
                    <input type="text" class="form-control" id="buildingName" placeholder="e.g., Academic Building">
                </div>
                <div class="col-md-6">
                    <label for="classroom" class="form-label">Classroom</label>
                    <input type="text" class="form-control" id="classroom" placeholder="e.g., Room 101">
                </div>

                <div class="col-12">
                    <label class="form-label mb-2 ">Schedule Days</label>
                    <div class="day-selector d-flex gap-3">
                        <div class="form-check day-check">
                            <input class="form-check-input" type="checkbox" value="Sunday" id="daySun">
                            <label class="form-check-label" for="daySun">Sun</label>
                        </div>
                        <div class="form-check day-check">
                            <input class="form-check-input" type="checkbox" value="Monday" id="dayMon">
                            <label class="form-check-label" for="dayMon">Mon</label>
                        </div>
                        <div class="form-check day-check">
                            <input class="form-check-input" type="checkbox" value="Tuesday" id="dayTue">
                            <label class="form-check-label" for="dayTue">Tue</label>
                        </div>
                        <div class="form-check day-check">
                            <input class="form-check-input" type="checkbox" value="Wednesday" id="dayWed">
                            <label class="form-check-label" for="dayWed">Wed</label>
                        </div>
                        <div class="form-check day-check">
                            <input class="form-check-input" type="checkbox" value="Thursday" id="dayThu">
                            <label class="form-check-label" for="dayThu">Thu</label>
                        </div>
                        <div class="form-check day-check">
                            <input class="form-check-input" type="checkbox" value="Friday" id="dayFri">
                            <label class="form-check-label" for="dayFri">Fri</label>
                        </div>
                        <div class="form-check day-check">
                            <input class="form-check-input" type="checkbox" value="Saturday" id="daySat">
                            <label class="form-check-label" for="daySat">Sat</label>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="startTime" class="form-label">Start Time</label>
                    <input type="time" class="form-control" id="startTime">
                </div>
                <div class="col-md-6">
                    <label for="endTime" class="form-label">End Time</label>
                    <input type="time" class="form-control" id="endTime">
                </div>
            </div>

            <div class="mt-4">
                <button type="button" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i>Save Schedule
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Main Control Panel -->
<div class="card border-0 shadow-sm modern-card mt-4">
    <div class="card-body p-4">
        <!-- Search and Actions -->
        <div class="control-actions mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-6">
                    <div class="search-box d-flex">
                        <i class="bi bi-search search-icon m-2"></i>
                        <input type="text" id="search" class="form-control search-input" placeholder="Search appliances, rooms, or buildings...">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex gap-2 justify-content-lg-end">
                        <button type="button" class="btn btn-outline-danger">
                            <i class="bi bi-power me-1"></i>Turn Off Selected
                        </button>
                        <button type="button" class="btn btn-outline-success">
                            <i class="bi bi-lightning-charge me-1"></i>Turn On Selected
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appliance Grid -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            <!-- Appliance Card 1 -->
            <div class="col">
                <div class="appliance-card">
                    <div class="appliance-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="check1">
                            </div>
                            <div class="appliance-icon">
                                <i class="bi bi-building"></i>
                            </div>
                            <h6 class="appliance-title mb-0">Academic Building 1-1</h6>
                        </div>
                    </div>
                    <div class="appliance-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="status-badge status-active">Active</div>
                            <div class="form-check form-switch appliance-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="switch1" checked>
                            </div>
                        </div>
                        <div class="appliance-info mb-3">
                            <div class="info-row">
                                <i class="bi bi-thermometer-half info-icon"></i>
                                <span class="info-text">2 Air Conditioners</span>
                            </div>
                            <div class="info-row">
                                <i class="bi bi-lightbulb info-icon"></i>
                                <span class="info-text">8 Lights</span>
                            </div>
                        </div>
                        <button class="btn btn-outline-success btn-sm w-100" type="button" data-bs-toggle="modal" data-bs-target="#viewDetails">
                            <i class="bi bi-gear me-1"></i>Manage
                        </button>
                    </div>
                </div>
            </div>

            
        </div>
    </div>
</div>



      </div> <!-- End of Card Section -->
    </div> <!-- End of Container -->
  </div> <!-- End of Main Content -->
</body>
</html>
