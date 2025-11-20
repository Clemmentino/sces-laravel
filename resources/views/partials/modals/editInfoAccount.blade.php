
        <!-- Edit Profile Modal -->
        <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header border-0">
                  <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="mb-3 text-center">
                    <img src="{{ asset('images/f1.png') }}" alt="Profile Preview" class="rounded-circle mb-3" width="120" height="120" id="imagePreview">
                    <div>
                      <input type="file" class="form-control" id="imageUpload" accept="image/*">
                    </div>
                  </div>
                  <div class="mb-3">
                    <label for="nameInput" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="nameInput"
                      value="{{ Auth::user()->full_name ?? 'User' }}" readonly>
                  </div>
                </div>
                <div class="modal-footer border-0">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="button" class="btn btn-success btn-save" onclick="saveProfile()">Save Changes</button>
                </div>
              </div>
            </div>
          </div>
