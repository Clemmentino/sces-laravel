<div class="modal fade" id="editRoom" tabindex="-1" aria-labelledby="editRoomLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1" id="editRoomLabel">Edit room</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="" method="POST" id="editRoomForm" class="modern-form">
                    @csrf
                    @method('PATCH')

                    <div class="info-section mb-4">
                        <h6 class="info-section-title">Room Details</h6>
                        <div class="row g-3">
                            <input type="hidden" name="roomID" id="roomID">
                            <div class="col-md-12">
                                <label for="editRoomName" class="form-label">Room Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editRoomName" name="editRoomName" placeholder="Enter room name" required>
                            </div>
                            <div class="col-md-12">
                                <label for="editRoomNum" class="form-label">Room Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="editRoomNum" name="editRoomNum" placeholder="Enter room number" required>
                            </div>

                            <div class="col-md-12">
                                <label for="editFloor" class="form-label">Floor level <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="editFloor" name="editFloor" placeholder="Enter room floor" required>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button type="submit" class="btn btn-success" form="editRoomForm">
                    <i class="bi bi-check-circle me-1"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
