<!-- Edit Appliance Modal -->
<div class="modal fade" id="editApplianceModal" tabindex="-1" aria-labelledby="editApplianceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="editApplianceModalLabel">Edit Appliance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editApplianceForm" method="POST" class="modern-form">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" id="editApplianceId" name="appliance_id">

                    <div class="mb-3">
                        <label for="editApplianceName" class="form-label">Appliance Model</label>
                        <input type="text" class="form-control" id="editApplianceName" name="appliance" required>
                    </div>

                    <div class="mb-3">
                        <label for="editApplianceCategory" class="form-label">Category</label>
                        <select class="form-select" id="editApplianceCategory" name="category" required>
                            <option value="Aircon">Air Conditioner</option>
                            <option value="Fan">Fan</option>
                            <option value="Light">Light</option>
                            <option value="TV">Television</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="editApplianceWatt" class="form-label">Power Rating (Watts)</label>
                        <input type="number" class="form-control" id="editApplianceWatt" name="rated_watt" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success" form="editApplianceForm">Save Changes</button>
            </div>
        </div>
    </div>
</div>
