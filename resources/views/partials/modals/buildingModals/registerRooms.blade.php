<div class="modal fade" id="addRoom" tabindex="-1" aria-labelledby="registerRoom" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1" id="addUserLabel">Create New User</h5>
                    <p class="modal-subtitle mb-0">Register a building.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('room.store') }}" method="POST" id="addRoomForm" class="modern-form">
                    {!! csrf_field() !!}

                    <div class="info-section mb-4">
                        <h6 class="info-section-title">Room Details</h6>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="addFirstName" class="form-label">Building Id <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="buildingID" name="buildingID" value="{{ $buildingID }}" disabled>
                            </div>
                            <div class="col-md-12">
                                <label for="addFirstName" class="form-label">Room Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="addRoomName" name="addRoomName" placeholder="Enter room number" required>
                            </div>
                            <div class="col-md-12">
                                <label for="addFirstName" class="form-label">Room Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="addRoomNumber" name="addRoomNum" placeholder="Enter room name" required>
                            </div>

                            <div class="col-md-12">
                                <label for="roomFloor" class="form-label">Floor level <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="addRoomFloor" name="addRoomFloor" placeholder="Enter room floor" required>
                            </div>

                        </div>
                    </div>



                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button type="submit" class="btn btn-success" form="addRoomForm">
                    <i class="bi bi-check-circle me-1"></i>Add Room
                </button>
            </div>
        </div>
    </div>
</div>
