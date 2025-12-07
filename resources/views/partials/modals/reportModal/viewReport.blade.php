<!-- VIEW REPORT MODAL -->
<div class="modal fade" id="viewReportModal" tabindex="-1" aria-labelledby="viewReportLabel" aria-hidden="true">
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
        <form class="modern-form" id="updateReport" method="POST" action="">
          @csrf
          @method('PATCH')
          
          <!-- Report Information -->
          <div class="info-section mb-4">
            <h6 class="info-section-title">Report Information</h6>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Report ID</label>
                <input type="text"class="form-control info-display" name="reportID" id="reportID" disabled>
              </div>
              <div class="col-md-6">
                <label class="form-label">Date Reported</label>
                <input type="text" class="form-control info-display" name="created_at" id="reportCreated" disabled>
              </div>
              <div class="col-12">
                <label class="form-label">Issue Title</label>
                <input type="text" class="form-control info-display" name="issue_Title" id="issueTitle" disabled>
              </div>
              <div class="col-md-12">
                <label class="form-label">Reported By</label>
                <div class="input-group">
                <i class="bi bi-person-circle input-group-text"></i>  
                <input type="text" class="form-control info-display" name="reportedBy" id="reportedBy" disabled>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Appliance</label>
                <div class="input-group">
                  <i class="bi bi-lightbulb input-group-text"></i>
                  <input type="text" class="form-control info-display" name="appliance" id="model" disabled>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Category</label>
                <div class="input-group">
                  <i class="bi bi-ui-checks-grid input-group-text"></i>
                  <input type="text" class="form-control info-display" name="applianceCategory" id="applianceCategory" disabled>
                </div>
              </div>
            </div>
          </div>

          <!-- Location Information -->
          <div class="info-section mb-4">
            <h6 class="info-section-title">Location Details</h6>
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Building</label>
                <input type="text" class="form-control info-display" name="building" id="building" disabled>
              </div>
              <div class="col-md-6">
                <label class="form-label">Floor</label>
                <input type="text" class="form-control info-display" name="floor" id="roomFloor" disabled>
              </div>
              <div class="col-md-6">
                <label class="form-label">Room</label>
                <input type="text" class="form-control info-display" name="room" id="room" disabled>
              </div>
            </div>
          </div>

          <!-- Issue Description -->
          <div class="mb-4">
            <label class="form-label">Issue Description</label>
            <textarea type="text-area" class="form-control info-display" name="description" id="description" disabled></textarea>
          </div>

          <!-- Status Update -->
          <div class="row g-3">
            <div class="col-12">
              <label for="reportStatus" class="form-label">Update Status <span class="text-danger">*</span></label>
              <select class="form-select" id="reportStatus" name="status">
                <option value="Unresolved" selected>Unresolved</option>
                <option value="Resolved">Resolved</option>
              </select>
            </div>
            
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i>Close
        </button>
        <button type="submit" form="updateReport" class="btn btn-success">
          <i class="bi bi-check-circle me-1"></i>Update Report
        </button>
      </div>
    </div>
  </div>
</div>
