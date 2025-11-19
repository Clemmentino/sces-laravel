<!-- VIEW REPORT MODAL -->
<div class="modal fade" id="viewReport" tabindex="-1" aria-labelledby="viewReportLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content modern-modal">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-1">Report Details</h5>
          <p class="modal-subtitle mb-0">View and manage report status</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="modern-form" method="POST" action="#">
          @csrf
          @method('PUT')
          
          <!-- Report Information -->
          <div class="info-section mb-4">
            <h6 class="info-section-title">Report Information</h6>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Report ID</label>
                <div class="info-display">#001</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Date Reported</label>
                <div class="info-display">October 13, 2025</div>
              </div>
              <div class="col-12">
                <label class="form-label">Issue Title</label>
                <div class="info-display">Broken light fixture</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Reported By</label>
                <div class="info-display"><i class="bi bi-person-circle me-2"></i>Mark Jhon</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Appliance</label>
                <div class="info-display"><i class="bi bi-lightbulb me-2"></i>Lights</div>
              </div>
            </div>
          </div>

          <!-- Location Information -->
          <div class="info-section mb-4">
            <h6 class="info-section-title">Location Details</h6>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label">Building</label>
                <div class="info-display">Academic Building</div>
              </div>
              <div class="col-md-4">
                <label class="form-label">Floor</label>
                <div class="info-display">Ground Floor</div>
              </div>
              <div class="col-md-4">
                <label class="form-label">Room</label>
                <div class="info-display">Room 101</div>
              </div>
            </div>
          </div>

          <!-- Issue Description -->
          <div class="mb-4">
            <label class="form-label">Issue Description</label>
            <div class="description-box">
              The lights in the classroom are not working properly. Multiple bulbs are flickering and some are completely dead.
            </div>
          </div>

          <!-- Status Update -->
          <div class="row g-3">
            <div class="col-12">
              <label for="reportStatus" class="form-label">Update Status <span class="text-danger">*</span></label>
              <select class="form-select" id="reportStatus" name="status">
                <option value="unresolved" selected>Unresolved</option>
                <option value="resolved">Resolved</option>
              </select>
            </div>
            <div class="col-12">
              <label for="notes" class="form-label">Resolution Notes (Optional)</label>
              <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Add notes about the resolution or repair work done..."></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i>Close
        </button>
        <button type="submit" class="btn btn-success">
          <i class="bi bi-check-circle me-1"></i>Update Report
        </button>
      </div>
    </div>
  </div>
</div>
