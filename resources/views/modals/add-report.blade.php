<!-- ADD REPORT MODAL -->
<div class="modal fade" id="addReport" tabindex="-1" aria-labelledby="addReportLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content modern-modal">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-1">Create New Report</h5>
          <p class="modal-subtitle mb-0">Report a maintenance issue for campus facilities</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="modern-form" method="POST" action="#">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label for="reportHeader" class="form-label">Issue Title <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="reportHeader" name="header" placeholder="e.g., Broken light fixture" required>
            </div>
            <div class="col-md-6">
              <label for="reportAppliance" class="form-label">Appliance Type <span class="text-danger">*</span></label>
              <select class="form-select" id="reportAppliance" name="appliance" required>
                <option value="" selected disabled>Select Appliance</option>
                <option value="Aircon">Air Conditioner</option>
                <option value="Fan">Fan</option>
                <option value="Lights">Lights</option>
                <option value="TV">Television</option>
              </select>
            </div>
            <div class="col-12">
              <label for="reportDescription" class="form-label">Issue Description <span class="text-danger">*</span></label>
              <textarea class="form-control" id="reportDescription" name="description" rows="4" placeholder="Provide detailed information about the issue" required></textarea>
            </div>
            <div class="col-md-6">
              <label for="reportBuilding" class="form-label">Building <span class="text-danger">*</span></label>
              <select class="form-select" id="reportBuilding" name="building" required>
                <option value="" selected disabled>Select Building</option>
                <option value="Academic Building">Academic Building</option>
                <option value="Science Building">Science Building</option>
                <option value="NTED Building">NTED Building</option>
                <option value="IC Building">IC Building</option>
                <option value="ILEGG Building">ILEGG Building</option>
                <option value="IAAS Building">IAAS Building</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="reportRoom" class="form-label">Room Number <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="reportRoom" name="room" placeholder="e.g., Room 101" required>
            </div>
            <div class="col-md-6">
              <label for="reportFloor" class="form-label">Floor <span class="text-danger">*</span></label>
              <select class="form-select" id="reportFloor" name="floor" required>
                <option value="" selected disabled>Select Floor</option>
                <option value="Ground Floor">Ground Floor</option>
                <option value="Second Floor">Second Floor</option>
                <option value="Third Floor">Third Floor</option>
                <option value="Fourth Floor">Fourth Floor</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="reportDate" class="form-label">Date Reported <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="reportDate" name="date" required>
            </div>
            <div class="col-12">
              <label for="reportUsername" class="form-label">Reported By <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="reportUsername" name="username" placeholder="Your full name" required>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="bi bi-x-circle me-1"></i>Cancel
        </button>
        <button type="submit" class="btn btn-success">
          <i class="bi bi-check-circle me-1"></i>Submit Report
        </button>
      </div>
    </div>
  </div>
</div>
