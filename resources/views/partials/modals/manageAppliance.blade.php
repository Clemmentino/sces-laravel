<!-- View Details Modal -->
<div class="modal fade" id="viewDetails" tabindex="-1" aria-labelledby="viewDetailsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1">Manage Appliances</h5>
                    <p class="modal-subtitle mb-0">Update appliance status and details</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="modern-form">
                    <!-- Room Information -->
                    <div class="info-section mb-4">
                        <h6 class="info-section-title">Room Information</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Building</label>
                                <div class="info-display">Academic Building</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Floor</label>
                                <div class="info-display">Ground Floor</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Room</label>
                                <div class="info-display">Room 1-1</div>
                            </div>
                        </div>
                    </div>

                    <!-- Appliances -->
                    <div class="appliances-list">
                        <h6 class="info-section-title mb-3">Appliances</h6>

                        <!-- Air Conditioner -->
                        <div class="appliance-item">
                            <div class="appliance-item-header">
                                <i class="bi bi-thermometer-half me-2"></i>
                                <span class="appliance-item-title">Air Conditioner</span>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="text" class="form-control form-control-sm" value="AC-001" readonly>
                                </div>
                                <div class="col-6">
                                    <select class="form-select form-select-sm">
                                        <option value="Active" selected>Active</option>
                                        <option value="Inactive">Inactive</option>
                                        <option value="Maintenance">Under Maintenance</option>
                                        <option value="Broken">Broken</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Fan -->
                        <div class="appliance-item">
                            <div class="appliance-item-header">
                                <i class="bi bi-fan me-2"></i>
                                <span class="appliance-item-title">Fan</span>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="text" class="form-control form-control-sm" value="FAN-001" readonly>
                                </div>
                                <div class="col-6">
                                    <select class="form-select form-select-sm">
                                        <option value="Active" selected>Active</option>
                                        <option value="Inactive">Inactive</option>
                                        <option value="Maintenance">Under Maintenance</option>
                                        <option value="Broken">Broken</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Lights -->
                        <div class="appliance-item">
                            <div class="appliance-item-header">
                                <i class="bi bi-lightbulb me-2"></i>
                                <span class="appliance-item-title">Lights</span>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="text" class="form-control form-control-sm" value="LIGHT-001" readonly>
                                </div>
                                <div class="col-6">
                                    <select class="form-select form-select-sm">
                                        <option value="Active" selected>Active</option>
                                        <option value="Inactive">Inactive</option>
                                        <option value="Maintenance">Under Maintenance</option>
                                        <option value="Broken">Broken</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-danger ">Delete Entry</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Close
                </button>
                <button type="button" class="btn btn-success">
                    <i class="bi bi-check-circle me-1"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>