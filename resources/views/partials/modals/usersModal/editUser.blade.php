<!-- EDIT USER MODAL -->
<div class="modal fade" id="editUser" tabindex="-1" aria-labelledby="editUserLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content modern-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1" id="editUserLabel">Manage User</h5>
                    <p class="modal-subtitle mb-0">Adjust account details and permissions</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm" class="modern-form" method="POST" action="">
                    @csrf
                    @method('PATCH')

                    <div class="info-section mb-4">
                        <h6 class="info-section-title">Account Overview</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">User ID</label>
                                <input type="text" class="form-control" id="userID" name="userID" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" id="editUsername" disabled>
                            </div>
                            {{-- <div class="col-md-6">
                                <label class="form-label">Access Level</label>
                                <div class="info-display d-flex align-items-center gap-2">
                                    <i class="bi bi-shield-check text-success"></i>Full Access
                                </div>
                            </div> --}}
                        </div>
                    </div>

                    <div class="info-section mb-4">
                        <h6 class="info-section-title">Profile Details</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editFirstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editFirstName" name="first_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editLastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editLastName" name="last_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="editRole" class="form-label">Role <span class="text-danger">*</span></label>
                                <select class="form-select" id="editRole" name="role" required>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->roleID }}">{{ $role->role }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="editEmail" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="editEmail" name="email">
                            </div>
                            <div class="col-md-6">
                                <label for="editGender" class="form-label">Gender <span class="text-danger">*</span></label>
                                <select class="form-select" id="editGender" name="gender" required>
                                    
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="info-section">
                        <h6 class="info-section-title">Status & Permissions</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label d-flex justify-content-between align-items-center" for="editStatus">
                                    <span>Account Status</span>
                                </label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input success-color" type="checkbox" role="switch" id="editStatus" checked>
                                    <label class="form-check-label" for="editStatus">User can sign in</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Assigned Permissions</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="permission-pill active"><i class="bi bi-eye me-1"></i>Read</span>
                                    <span class="permission-pill active"><i class="bi bi-pencil-square me-1"></i>Update</span>
                                    <span class="permission-pill"><i class="bi bi-shield-lock me-1"></i>Admin</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="editNotes" class="form-label">Admin Notes</label>
                                <textarea class="form-control" id="editNotes" rows="3" placeholder="Add recent changes, escalation notes, or reminders..."></textarea>
                            </div>
                        </div>
                    </div> --}}
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Discard
                </button>
                <button type="submit" class="btn btn-success" form="editUserForm">
                    <i class="bi bi-check-circle me-1"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

