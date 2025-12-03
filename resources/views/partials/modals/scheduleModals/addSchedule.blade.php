<!-- Add Schedule Modal -->
<div class="modal fade modern-modal" id="addScheduleModal" tabindex="-1" aria-labelledby="addScheduleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">

            <!-- Modal Header -->
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="section-icon bg-light text-success rounded p-2">
                        <i class="bi bi-calendar-plus fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark" id="addScheduleModalLabel">New Class Schedule</h5>
                        <p class="modal-subtitle mb-0 text-muted small">Fill in the details below to add a schedule</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body (Form) -->
            <div class="modal-body p-4">
                <form class="modern-form" action="" method="POST">
                    <!-- Add your route here -->
                    @csrf
                    <div class="row g-3">
                        <!-- Course & Instructor -->
                        <div class="col-md-6">
                            <label for="courseCode" class="form-label">Course Code</label>
                            <input type="text" class="form-control" name="course_code" id="courseCode"
                                placeholder="e.g., CS101" required>
                        </div>
                        <div class="col-md-6">
                            <label for="instructorName" class="form-label">Instructor Name</label>
                            <input type="text" class="form-control" name="instructor" id="instructorName"
                                placeholder="e.g., Dr. Smith" required>
                        </div>

                        <!-- Building & Room -->
                        <div class="col-md-6">
                            <label for="buildingName" class="form-label">Building</label>
                            <select class="form-select form-select-custom" name="building_id" required>
                                <option selected disabled value="">Select Building</option>
                                <option value="1">Academic Building</option>
                                <option value="2">Science Complex</option>
                                <!-- Loop buildings here dynamically if needed -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="classroom" class="form-label">Classroom</label>
                            <input type="text" class="form-control" name="room" id="classroom"
                                placeholder="e.g., Room 101" required>
                        </div>

                        <!-- Schedule Days -->
                        <div class="col-12">
                            <label class="form-label mb-2">Schedule Days</label>
                            <div class="day-selector d-flex flex-wrap gap-2">
                                @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                                    <div class="form-check day-check">
                                        <input class="form-check-input" type="checkbox" name="days[]" value="{{ $day }}"
                                            id="day{{ $day }}">
                                        <label class="form-check-label" for="day{{ $day }}">{{ $day }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Time -->
                        <div class="col-md-6">
                            <label for="startTime" class="form-label">Start Time</label>
                            <input type="time" class="form-control" name="start_time" id="startTime" required>
                        </div>
                        <div class="col-md-6">
                            <label for="endTime" class="form-label">End Time</label>
                            <input type="time" class="form-control" name="end_time" id="endTime" required>
                        </div>
                    </div>

                    <!-- Hidden Footer Actions (Inside Form) -->
                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-circle me-2"></i>Save Schedule
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
