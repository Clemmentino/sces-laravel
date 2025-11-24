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
                <form action="{{ route('users.store') }}" method="POST" id="addUserForm" class="modern-form">
                    {!! csrf_field() !!}

                    <div class="info-section mb-4">
                        <h6 class="info-section-title">Personal Details</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="addFirstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="addFirstName" name="first_name" placeholder="Enter first name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="addLastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="addLastName" name="last_name" placeholder="Enter last name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="addEmail" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="addEmail" name="email" placeholder="Enter email">
                            </div>

                            <div class="col-md-6">
                                <label for="addGender" class="form-label">Gender <span class="text-danger">*</span></label>
                                <select class="form-select" id="addGender" name="gender" required>
                                    <option selected disabled>Select Gender</option>
                                    <option value="1">Male</option>
                                    <option value="2">Female</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="info-section">
                        <h6 class="info-section-title">Account</h6>
                        <div class="row g-3">
                            <div class="col">
                                <label for="addUsername" class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="addUsername" name="username" placeholder="Enter username" required>
                            </div>
                            <div class="col">
                                <label for="addPassword" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="addPassword" name="password" placeholder="Enter password" required>
                            </div>
                            <div class="col">
                                <label for="addRole" class="form-label">Role <span class="text-danger">*</span></label>
                                
                                <select class="form-select" id="editRole" name="role" required>
                                    <option value="" disabled selected>Select Role</option>
                                    @foreach ($roles as $role)
                                    <option value="{{ $role->roleID }}">{{ $role->role }}</option>
                                    @endforeach
                                </select>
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
