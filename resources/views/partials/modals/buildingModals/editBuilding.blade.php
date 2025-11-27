<div class="modal fade" id="editBuilding" tabindex="-1" aria-labelledby="BuildingLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1" id="BuildingLabel">Edit Building</h5>
                    <p class="modal-subtitle mb-0">Update building details.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="" method="POST" id="editBuildingForm" class="modern-form">
                    @csrf
                    @method('PATCH')

                    <div class="info-section mb-4">
                        <h6 class="info-section-title">Building Details</h6>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Building ID</label>
                                <input type="text" class="form-control" id="buildingID" name="buildingID" disabled>
                            </div>
                            <div class="col-md-12">
                                <label for="addBuildingName" class="form-label">Building Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editBuildingName" name="editBuildingName" placeholder="Enter building name" required>
                            </div>
                            <div class="col-md-12">
                                <label for="addBuildingFloors" class="form-label">Total Floors <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editBuildingFloors" name="editBuildingFloors" placeholder="Enter building name" required>
                            </div>
                            <div class="col-md-12">
                                <label for="addBuildingRooms" class="form-label">Total Rooms <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editBuildingRooms" name="editBuildingRooms" placeholder="Enter building name" required>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button type="submit" class="btn btn-success" form="editBuildingForm">
                    <i class="bi bi-check-circle me-1"></i>Edit Building
                </button>
            </div>
        </div>
    </div>
</div>
