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
                <form class="modern-form">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="inputBuilding" class="form-label">Building</label>
                            <select class="form-select" id="inputBuilding" required>
                                <option value="" selected disabled>Select Building</option>
                                <option value="Academic Building">Academic Building</option>
                                <option value="Science Building">Science Building</option>
                                <option value="NTED Building">NTED Building</option>
                                <option value="IC Building">IC Building</option>
                                <option value="ILEGG Building">ILEGG Building</option>
                                <option value="IAAS Building">IAAS Building</option>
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
                            <select class="form-select" id="inputRoom" required>
                                <option value="" selected disabled>Select Room</option>
                                <option value="Room 101">Room 101</option>
                                <option value="Room 102">Room 102</option>
                                <option value="Room 103">Room 103</option>
                                <option value="Room 104">Room 104</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="applianceModel" class="form-label">Appliance Model</label>
                            <input type="text" class="form-control" id="applianceModel" placeholder="e.g., Samsung AC-2000" required>
                        </div>
                        <div class="col-12">
                            <label for="powerRating" class="form-label">Power Rating (Watts)</label>
                            <input type="number" class="form-control" id="powerRating" placeholder="e.g., 1500" required>
                        </div>
                        <div class="col-12">
                            <label for="inputCategory" class="form-label">Category</label>
                            <select class="form-select" id="inputCategory" required>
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
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">
                    <i class="bi bi-check-circle me-1"></i>Add Appliance
                </button>
            </div>
        </div>
    </div>
</div>