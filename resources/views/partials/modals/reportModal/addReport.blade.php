<!-- ADD REPORT MODAL -->
<div class="modal fade" id="addReport" tabindex="-1" aria-labelledby="addReportLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1" id="addReportLabel">Create New Report</h5>
                    <p class="modal-subtitle mb-0">Report a maintenance issue for campus facilities</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form class="modern-form" id="addReportForm" method="POST" action="{{ route('reports.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                   {!! csrf_field() !!}
                    {{-- <input type="hidden" name="user_ID" value="{{ Auth::id() }}"> --}}

                    <div class="row g-3">
                        <!-- Issue Title -->
                        <div class="col-md-6">
                            <label for="reportHeader" class="form-label">
                                Issue Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="reportHeader" name="issue_Title"
                                placeholder="e.g., Broken light fixture" required>
                        </div>
                        <!-- Building -->
                        <div class="col-md-6">
                            <label for="inputBuilding" class="form-label">
                                Building <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="inputBuilding" name="building_ID" required>
                                <option value="" selected disabled>Select building</option>
                                @foreach ($buildings as $building)
                                    <option value="{{ $building->building_ID }}">{{ $building->building_Name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Room -->
                        <div class="col-md-6">
                            <label for="inputRoom" class="form-label">
                                Room <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="inputRoom" name="room_ID" required>
                                <option value="" selected disabled>Select room</option>
                            </select>
                        </div>

                        <!-- Appliance Type -->
                        <div class="col-md-6">
                            <label for="reportAppliance" class="form-label">
                                Appliance Model <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="appliance_ID" name="appliance_ID" required>
                                <option value="" selected disabled>Select appliance</option>
                            </select>
                        </div>
                        <!-- Description -->
                        <div class="col-12">
                            <label for="reportDescription" class="form-label">
                                Issue Description <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="reportDescription" name="issue_Description" rows="4"
                                placeholder="Provide detailed information about the issue" required></textarea>
                        </div>



                        <!-- Image upload + preview -->
                        <div class="col-md-6">
                            <label for="reportImage" class="form-label">
                                Image <span class="text-danger">*</span>
                            </label>
                            <input type="file" class="form-control" name="image" id="reportImage" accept="image/*"
                                required>
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                Upload a clear photo of the issue (JPG, PNG, max ~2MB).
                            </small>
                        </div>

                        <div class="col-md-6 d-flex align-items-end">
                            <div id="imagePreview" class="w-100 info-section text-center py-3"
                                style="min-height: 110px;">
                                <div class="text-muted small">
                                    <i class="bi bi-image mb-2 d-block fs-4"></i>
                                    <span>Image preview will appear here after selecting a file.</span>
                                </div>
                            </div>
                        </div>
                    </div> <!-- /row -->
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
        const applianceSelect = document.getElementById('appliance_ID');
        const imageInput = document.getElementById('reportImage');
        const imagePreview = document.getElementById('imagePreview');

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
        
        // Dynamic appliances by room
        roomSelect.addEventListener('change', function() {
          const roomId = this.value;
          applianceSelect.innerHTML = '<option value="" selected disabled>Loading...</option>';

          if (roomId) {
            fetch(`/get-appliances/${roomId}`)
              .then(response => response.json())
              .then(data =>{
                 applianceSelect.innerHTML =
                 '<option value="" selected disabled>Select appliance</option>';
                 data.forEach(appliance => {
                   const option = document.createElement('option');
                   option.value = appliance.appliance_ID;
                   option.textContent = appliance.model;
                   applianceSelect.appendChild(option);
                 });
              })
              .catch(error => {
                console.error('Error fetching appliances:', error);
                applianceSelect.innerHTML =
                  '<option value="" selected disabled>Error loading appliances</option>';
              });
          }else{

            roomSelect.innerHTML =
                '<option value="" selected disabled>Select room</option>';
          }
        });

        // Simple image preview
        imageInput.addEventListener('change', function() {
            const file = this.files && this.files[0];
            if (!file) {
                imagePreview.innerHTML = `
                <div class="text-muted small">
                    <i class="bi bi-image mb-2 d-block fs-4"></i>
                    <span>Image preview will appear here after selecting a file.</span>
                </div>`;
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `
                <img src="${e.target.result}"
                     alt="Report image preview"
                     class="img-fluid rounded"
                     style="max-height: 150px; object-fit: cover;">`;
            };
            reader.readAsDataURL(file);
        });
    });
</script>
