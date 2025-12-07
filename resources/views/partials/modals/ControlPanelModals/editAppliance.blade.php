<!-- Edit Appliance Modal -->
<div class="modal fade" id="editApplianceModal" tabindex="-1" aria-labelledby="editApplianceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modern-modal border-0 shadow">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1" id="editApplianceModalLabel">Edit Appliance</h5>
                    <p class="modal-subtitle mb-0">Update appliance details and power rating</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="editApplianceForm" method="POST" class="modern-form">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" id="editApplianceId" name="appliance_id">

                    <div class="row g-3">
                        <!-- Appliance Model -->
                        <div class="col-12">
                            <label for="editApplianceName" class="form-label">
                                Appliance Model <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="editApplianceName" name="appliance" required>
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label for="editApplianceCategory" class="form-label">
                                Category <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="editApplianceCategory" name="category" required>
                                <option value="Aircon">Air conditioner</option>
                                <option value="Fan">Fan</option>
                                <option value="Light">Light</option>
                                <option value="TV">Television</option>
                            </select>
                        </div>

                        <!-- Power Rating -->
                        <div class="col-md-6">
                            <label for="editApplianceWatt" class="form-label">
                                Power Rating (Watts) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="editApplianceWatt" name="rated_watt" min="1"
                                required>
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                Use the appliance’s rated wattage.
                            </small>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="submit" class="btn btn-success" form="editApplianceForm">
                    Save Changes
                </button>
            </div>

        </div>
    </div>
</div>
