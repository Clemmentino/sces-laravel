<!-- ADD REPORT MODAL -->
<div class="modal fade" id="addReport" tabindex="-1" aria-labelledby="addReportLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1">Create New Report</h5>
                    <p class="modal-subtitle mb-0">Report a maintenance issue for campus facilities</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="modern-form" id="addReportForm" method="POST" action="{{ route('reports.store') }}"
                    enctype="multipart/form-data">
                    {!! csrf_field() !!}
                    <div class="row g-3">
                        <input type="hidden" name="user_ID" value="{{ Auth::id() }}">
                        <div class="col-md-6">
                            <label for="reportHeader" class="form-label">Issue Title <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="reportHeader" name="issue_Title"
                                placeholder="e.g., Broken light fixture" required>
                        </div>
                        <div class="col-md-6">
                            <label for="reportAppliance" class="form-label">Appliance Type <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="reportAppliance" name="appliance" required>
                                <option value="" selected disabled>Select Appliance</option>
                                <option value="Aircon">Air Conditioner</option>
                                <option value="Fan">Fan</option>
                                <option value="Lights">Lights</option>
                                <option value="TV">Television</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="reportDescription" class="form-label">Issue Description <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="reportDescription" name="issue_Description" rows="4"
                                placeholder="Provide detailed information about the issue" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="inputBuilding" class="form-label">Building <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="inputBuilding" name="building" required>
                                <option value="" selected disabled>Select Building</option>
                                @foreach ($buildings as $building)
                                    <option value="{{ $building->building_ID }}">{{ $building->building_Name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="inputRoom" class="form-label">Room</label>
                            <select class="form-select" id="inputRoom" name="room_ID" required>
                                <option value="" selected disabled>Select Room</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="reportFloor" class="form-label">Image <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" name="image" id="reportImage" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button type="submit" class="btn btn-success" form="addReportForm">
                    <i class="bi bi-check-circle me-1"></i>Submit Report
                </button>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const buildingSelect = document.getElementById('inputBuilding');
        const roomSelect = document.getElementById('inputRoom');

        buildingSelect.addEventListener('change', function() {
            const buildingId = this.value;
            roomSelect.innerHTML = '<option value="" selected disabled>Loading...</option>';

            if (buildingId) {
                fetch(`/get-rooms/${buildingId}`)
                    .then(response => response.json())
                    .then(data => {
                        roomSelect.innerHTML =
                            '<option value="" selected disabled>Select Room</option>';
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
                roomSelect.innerHTML = '<option value="" selected disabled>Select Room</option>';
            }
        });
    });
</script>
