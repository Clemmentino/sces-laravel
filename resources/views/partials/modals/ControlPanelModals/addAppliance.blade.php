<!-- Add Appliance Modal -->
<div class="modal fade" id="addAppliance" tabindex="-1" aria-labelledby="addApplianceLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1" id="addApplianceLabel">Add Appliance</h5>
                    <p class="modal-subtitle mb-0">Register a new appliance to the system</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form class="modern-form" method="POST" action="{{ route('control.store') }}" id="addApplianceForm">
                    @csrf

                    <div class="row g-3">
                        <!-- Building -->
                        <div class="col-md-6">
                            <label for="applianceBuilding" class="form-label">
                                Building <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="applianceBuilding" name="building_ID" required>
                                <option value="" selected disabled>Select building</option>
                                @foreach ($buildings as $building)
                                    <option value="{{ $building->building_ID }}">{{ $building->building_Name }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- <input type="text" value="" name="room"> --}}

                        <!-- Room -->
                        <div class="col-md-6">
                            <label for="applianceRoom" class="form-label">
                                Room <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="applianceRoom" name="room_ID" required>
                                <option value="" selected disabled>Select room</option>
                            </select>
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                Choose a building first to load its rooms.
                            </small>
                        </div>

                        <!-- Appliance Model -->
                        <div class="col-12">
                            <label for="applianceModel" class="form-label">
                                Appliance Model <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="applianceModel" name="model"
                                placeholder="e.g., Samsung AC‑2000" required>
                        </div>


                        <!-- Power Rating -->
                        <div class="col-md-6">
                            <label for="powerRating" class="form-label">
                                Power Rating (Watts) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="powerRating" name="rated_watt"
                                placeholder="e.g., 1500" min="1" required>
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                Use the rated wattage from the appliance label.
                            </small>
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label for="inputCategory" class="form-label">
                                Category <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="inputCategory" name="category" required>
                                <option value="" selected disabled>Select category</option>
                                <option value="Aircon">Air conditioner</option>
                                <option value="Fan">Fan</option>
                                <option value="Light">Light</option>
                                <option value="TV">Television</option>
                            </select>
                        </div>
                    </div> <!-- /row -->
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button type="submit" class="btn btn-success" form="addApplianceForm">
                    <i class="bi bi-check-circle me-1"></i>Add Appliance
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buildingSelect = document.getElementById('applianceBuilding');
        const roomSelect = document.getElementById('applianceRoom');

        buildingSelect.addEventListener('change', function () {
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
