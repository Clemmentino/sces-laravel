<div class="modal fade" id="deleteBuildingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="deleteBuildingForm" method="POST" action="#">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    
                    <p>Are you sure you want to delete this building <strong id="deleteBuildingSpan"></strong>?</p>
                    <p class="text-muted small">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" form="deleteBuildingForm">Yes, Delete</button>
                </div>
            </form>

        </div>
    </div>
</div>
