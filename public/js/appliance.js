document.addEventListener('DOMContentLoaded', function () {

    // --- Edit Appliance Modal Logic ---
    var editModal = document.getElementById('editApplianceModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;

            // Extract data from the button
            var applianceId = button.getAttribute('data-id');
            var applianceName = button.getAttribute('data-name');
            var applianceCategory = button.getAttribute('data-category');
            var applianceWatt = button.getAttribute('data-watt');

            // Get modal elements
            var modal = this;
            var form = modal.querySelector('#editApplianceForm');
            var idInput = modal.querySelector('#editApplianceId');
            var nameInput = modal.querySelector('#editApplianceName');
            var categoryInput = modal.querySelector('#editApplianceCategory');
            var wattInput = modal.querySelector('#editApplianceWatt');

            // Populate the form
            form.action = `/control/${applianceId}`; // Set form action URL
            idInput.value = applianceId;
            nameInput.value = applianceName;
            categoryInput.value = applianceCategory;
            wattInput.value = applianceWatt;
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

    // --- (Optional) Toggle Appliance Status Logic ---
    // You can add the function to handle the toggle switch here if it's not handled elsewhere
    // window.toggleAppliance = function(applianceId, isChecked) {
    //     console.log(`Toggling appliance ${applianceId} to ${isChecked ? 'ON' : 'OFF'}`);
    //     // Here you would typically send a request to your server to update the status
    //     // fetch(`/api/appliances/${applianceId}/toggle`, { ... });
    // }

    //Toggle Appliance
    const toggleSwitches = document.querySelectorAll('.appliance-toggle-switch');
    toggleSwitches.forEach(function (switchElement) {
        switchElement.addEventListener('change', function (event) {
            const applianceId = this.getAttribute('data-id');
            const isChecked = this.checked;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(`/control/toggle/${applianceId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    status: isChecked
                })
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        console.log('Appliance status updated successfully.');

                        const statusBadge = document.getElementById(`status-badge-${applianceId}`);
                        if (statusBadge) {
                            const newStatus = data.new_status;
                            //update badge text
                            statusBadge.textContent = newStatus;

                            //background change
                            if (newStatus === 'ON') {
                                statusBadge.classList.remove('badge-danger');
                                statusBadge.classList.add('badge-success');

                            } else {
                                statusBadge.classList.remove('badge-success');
                                statusBadge.classList.add('badge-danger');
                            }

                        }

                    } else {
                        console.log('Failed to update appliance status.');
                        this.checked = !isChecked;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    event.target.checked = !isChecked;
                });
        });
    });
});



