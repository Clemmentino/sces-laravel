<!-- ADD USER MODAL -->
<div class="modal fade" id="addUser" tabindex="-1" aria-labelledby="addUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1" id="addUserLabel">Create New User</h5>
                    <p class="modal-subtitle mb-0">Register a user and assign their campus role</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addUserForm" class="modern-form" method="POST" action="#">
                    @csrf

                    <div class="info-section mb-4">
                        <h6 class="info-section-title">Personal Details</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="addFirstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="addFirstName" placeholder="Enter first name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="addLastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="addLastName" placeholder="Enter last name" required>
                            </div>
                            <div class="col-md-12">
                                <label for="addEmail" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="addEmail" placeholder="Enter email (optional)">
                            </div>
                        </div>
                    </div>

                    <div class="info-section">
                        <h6 class="info-section-title">Account & Security</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="addUsername" class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="addUsername" placeholder="Enter username" required>
                            </div>
                            <div class="col-md-6">
                                <label for="addRole" class="form-label">Role <span class="text-danger">*</span></label>
                                <select class="form-select" id="addRole" required>
                                    <option value="" selected disabled>Select role</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Staff">Staff</option>
                                    <option value="Technician">Technician</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="addPassword" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="addPassword" placeholder="Enter password" required>
                            </div>
                            <div class="col-md-6">
                                <label for="addConfirmPassword" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="addConfirmPassword" placeholder="Confirm password" required>
                            </div>
                            <div class="col-12">
                                <label for="addNotes" class="form-label">Admin Notes</label>
                                <textarea class="form-control" id="addNotes" rows="3" placeholder="Add onboarding notes or special instructions..."></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button type="submit" class="btn btn-success" form="addUserForm">
                    <i class="bi bi-check-circle me-1"></i>Add User
                </button>
            </div>
        </div>
    </div>
</div>
