<!-- Modern Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm"> <!-- Centered & Small -->
        <div class="modal-content border-0 shadow">

            <!-- Clean Header (Close Button Only) -->
            <div class="modal-header border-bottom-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Centered Body with Icon -->
            <div class="modal-body text-center pt-0 pb-4">
                <div class="mb-3">
                    <div class="mx-auto bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 64px; height: 64px;">
                        <i class="bi bi-box-arrow-right text-danger fs-2"></i>
                    </div>
                </div>
                <h5 class="fw-bold text-dark mb-1">Log Out</h5>
                <p class="text-muted small mb-0">Are you sure you want to end your session?</p>
            </div>

            <!-- Footer Actions -->
            <div class="modal-footer border-top-0 pt-0 justify-content-center pb-4">
                <button type="button" class="btn btn-light px-4 rounded-3 border"
                    data-bs-dismiss="modal">Cancel</button>

                <!-- Actual Logout Form Submission -->
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger px-4 rounded-3">Log Out</button>
                </form>
            </div>

        </div>
    </div>
</div>  
