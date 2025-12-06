document.addEventListener('DOMContentLoaded', function () {
        
    // --- Edit Appliance Modal Logic ---
    var editModal = document.getElementById('viewReportModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;

            // Extract data from the button
            var reportID = button.getAttribute('data-id');
            var reportCreated = button.getAttribute('data-reportCreated');
            var reportTitle = button.getAttribute('data-reportTitle');
            var reportedBy = button.getAttribute('data-reportedBy');
            var building = button.getAttribute('data-building');
            var room = button.getAttribute('data-room');
            var roomFloor = button.getAttribute('data-roomfloor');
            var model = button.getAttribute('data-model');
            var applianceCategory = button.getAttribute('data-category');
            var description = button.getAttribute('data-description');
            var status = button.getAttribute('data-status');

            // Get modal elements
            var modal = this;
            modal.querySelector('#reportID').value = reportID;
            modal.querySelector('#reportCreated').value = reportCreated;
            modal.querySelector('#issueTitle').value = reportTitle;
            modal.querySelector('#reportedBy').value = reportedBy;
            modal.querySelector('#building').value = building;
            modal.querySelector('#room').value = room;
            modal.querySelector('#roomFloor').value = roomFloor;
            modal.querySelector('#model').value = model;
            modal.querySelector('#applianceCategory').value = applianceCategory;
            modal.querySelector('#description').value = description;
            modal.querySelector('#reportStatus').value = status;
            
            // Populate the form
            var form = modal.querySelector('#updateReport');
            form.action = `/report/${reportID}`; // Set form action URL
        });
    }

    // --- Delete Appliance Modal Logic ---
    var deleteModal = document.getElementById('deleteApplianceModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;

            // Extract data from the button
            var applianceId = button.getAttribute('data-id');
            var applianceName = button.getAttribute('data-name');

            // Get modal elements
            var modal = this;
            var form = modal.querySelector('#deleteApplianceForm');
            var nameSpan = modal.querySelector('#deleteApplianceName');

            // Populate the modal
            form.action = `/control/${applianceId}`; // Set form action URL
            nameSpan.textContent = applianceName;
        });
    }

    
});



