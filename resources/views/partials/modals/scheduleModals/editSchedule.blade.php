<!-- Edit Schedule Modal -->
<div class="modal fade modern-modal" id="editScheduleModal" tabindex="-1" aria-labelledby="editScheduleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">

            <!-- Modal Header -->
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="section-icon bg-light text-primary rounded p-2">
                        <i class="bi bi-calendar-pencil fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark" id="editScheduleModalLabel">Edit Class Schedule</h5>
                        <p class="modal-subtitle mb-0 text-muted small">Update the details below</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body (Form) -->
            <div class="modal-body p-4">
                <form id="editScheduleForm" action="" method="POST"class="modern-form">
                    @csrf
                    @method('PATCH')
                    <div class="row g-3">
                        <!-- Course & Instructor -->
                        <input type="hidden" name="id" id="editScheduleId" value="">
                        <div class="col-md-6">
                            <label for="courseCode" class="form-label">Course Code</label>
                            <input type="text" class="form-control" name="course_code" id="editCourseCode"
                                placeholder="e.g., CS101" value="" required>
                        </div>
                        <div class="col-md-6">
                            <label for="instructorName" class="form-label">Instructor Name</label>
                            <input type="text" class="form-control" name="instructor" id="editInstructor"
                                placeholder="e.g., Dr. Smith" required>
                        </div>

                        <!-- Building & Room -->
                        <div class="col-md-6">
                            <label for="buildingName" class="form-label">Building</label>
                            <select class="form-select form-select-custom" id="editBuilding" name="building_id" required>
                                <option value="" selected disabled>Select building</option>
                                @foreach ( $buildings as $building )
                                    <option value="{{ $building->building_ID }}">{{ $building->building_Name }}</option>
                                @endforeach
                                <!-- Loop buildings here dynamically if needed -->
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="inputRoom" class="form-label">
                                Room <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="editRoom" name="room_ID" required>
                                <option value="" selected disabled>Select room</option>
                            </select>
                        </div>

                        <!-- Schedule Days -->
                        <div class="col-12">
                            <label class="form-label mb-2">Schedule Days</label>
                            <div class="day-selector d-flex flex-wrap gap-2">
                                @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                                    <div class="form-check day-check">
                                        <input class="form-check-input" type="checkbox" name="days_of_week[]" value="{{ $day }}"
                                            id="editScheduleDate">
                                        <label class="form-check-label" for="day{{ $day }}">{{ $day }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Time -->
                        <div class="col-md-6">
                            <label for="startTime" class="form-label">Start Time</label>
                            <input type="time" class="form-control" name="start_time" id="editStartTime" required>
                        </div>
                        <div class="col-md-6">
                            <label for="endTime" class="form-label">End Time</label>
                            <input type="time" class="form-control" name="end_time" id="editEndTime" required>
                        </div>
                        <div class="col-md-6">
                            <label for="semester_start" class="form-label">New Semester Start</label>
                            <input type="date" class="form-control" name="semester_start" id="startSemester" required>
                        </div>
                        <div class="col-md-6">
                            <label for="semester_end" class="form-label">New Semester End</label>
                            <input type="date" class="form-control" name="semester_end" id="endSemester" required>
                        </div>
                    </div>

                    <!-- Hidden Footer Actions (Inside Form) -->
                    <div class="mt-4 pt-3 border-top d-flex justify-content-between gap-2">
                        <button type="button" id="deleteScheduleBtn" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Delete
                        </button>
                        <div>
                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-2"></i>Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const buildingSelect = document.getElementById('editBuilding');
        const roomSelect = document.getElementById('editRoom');

        

        // Dynamic rooms by building
        buildingSelect.addEventListener('change', function() {
            const buildingId = this.value;
            roomSelect.innerHTML = '<option value="" selected disabled>Loading...</option>';

            if (buildingId) {
                fetch(`/get-rooms/${buildingId}`)
                    .then(response => response.json())
                    .then(data => {
                        roomSelect.innerHTML =
                            '<option value="" selected disabled>Select room</option>';
                        data.forEach(room => {
                            const option = document.createElement('option');
                            option.value = room.room_ID;
                            option.textContent = room.room_Name;
                            roomSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching rooms:', error);
                        roomSelect.innerHTML =
                            '<option value="" selected disabled>Error loading rooms</option>';
                    });
            } else {
                roomSelect.innerHTML =
                    '<option value="" selected disabled>Select room</option>';
            }
        });
        
        
    });
</script>
