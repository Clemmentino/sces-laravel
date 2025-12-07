<!-- Delete Appliance Modal -->
<div class="modal fade" id="reportDeleteModal" tabindex="-1" aria-labelledby="deleteApplianceModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modern-modal border-0 shadow">

            <!-- Header with close only -->
            <div class="modal-header border-bottom-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body text-center pt-0 pb-4">
                <div class="mb-3">
                    <div class="mx-auto bg-danger bg-opacity-10 rounded-circle d-flex
                                align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="bi bi-trash3-fill text-danger fs-2"></i>
                    </div>
                </div>

                <h5 class="fw-bold text-dark mb-1">Delete Report</h5>
                <p class="text-muted small mb-1">
                    Are you sure you want to delete this report?
                </p>
                <p class="text-danger small mb-0">
                    This action cannot be undone.
                </p>

                <div class="mt-3">
                    <span class="badge bg-light text-dark border small px-3 py-2">
                        <i class="bi bi-plug me-1 text-muted"></i>
                        <span id="deleteReportTitle">Selected report</span>
                    </span>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-top-0 pt-0 justify-content-center pb-4">
                <button type="button" class="btn btn-light px-4 rounded-3 border" data-bs-dismiss="modal">
                    Cancel
                </button>

                <form id="deleteReportForm" method="POST" class="d-inline" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" form="deleteReportForm" class="btn btn-danger px-4 rounded-3">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
