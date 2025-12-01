<!-- Add Appliance Modal -->
<div class="modal fade" id="addAppliance" tabindex="-1" aria-labelledby="AddAppliance" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1">Add Appliance</h5>
                    <p class="modal-subtitle mb-0">Register a new appliance to the system</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="modern-form" method="POST" action="{{ route('control.store') }}" id="addApplianceForm">
                    {!! csrf_field() !!}
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="inputBuilding" class="form-label">Building</label>
                            <select class="form-select" id="inputBuilding" required>
                                @foreach ($buildings as $building)
                                <option value="{{ $building->building_ID }}">{{ $building->building_Name }}</option>
                                @endforeach
                                <option value="" selected disabled>Select Building</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="inputFloor" class="form-label">Floor</label>
                            <select class="form-select" id="inputFloor" required>
                                <option value="" selected disabled>Select Floor</option>
                                <option value="Ground Floor">Ground Floor</option>
                                <option value="Second Floor">Second Floor</option>
                                <option value="Third Floor">Third Floor</option>
                                <option value="Fourth Floor">Fourth Floor</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="inputRoom" class="form-label">Room</label>
                            <select class="form-select" id="inputRoom" name="room_ID" required>
                                <option value="" selected disabled>Select Room</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="applianceModel" class="form-label">Appliance Model</label>
                            <input type="text" class="form-control" id="applianceModel" name="appliance" placeholder="e.g., Samsung AC-2000" required>
                        </div>
                        <div class="col-12">
                            <label for="powerRating" class="form-label">Power Rating (Watts)</label>
                            <input type="number" class="form-control" id="powerRating" name="rated_watt" placeholder="e.g., 1500" required>
                        </div>
                        <div class="col-12">
                            <label for="inputCategory" class="form-label">Category</label>
                            <select class="form-select" id="inputCategory" name="category" required>
                                <option value="" selected disabled>Select Category</option>
                                <option value="Aircon">Air Conditioner</option>
                                <option value="Fan">Fan</option>
                                <option value="Light">Light</option>
                                <option value="TV">Television</option>
                            </select>
                        </div>
                    </div>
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
        const buildingSelect = document.getElementById('inputBuilding');
        const roomSelect = document.getElementById('inputRoom');

        buildingSelect.addEventListener('change', function () {
            const buildingId = this.value;
            roomSelect.innerHTML = '<option value="" selected disabled>Loading...</option>';

            if (buildingId) {
                fetch(`/get-rooms/${buildingId}`)
                    .then(response => response.json())
                    .then(data => {
                        roomSelect.innerHTML = '<option value="" selected disabled>Select Room</option>';
                        data.forEach(room => {
                            const option = document.createElement('option');
                            option.value = room.room_ID;
                            option.textContent = room.room_Name;
                            roomSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error fetching rooms:', error);
                        roomSelect.innerHTML = '<option value="" selected disabled>Error loading rooms</option>';
                    });
            } else {
                roomSelect.innerHTML = '<option value="" selected disabled>Select Room</option>';
            }
        });
    });
</script>