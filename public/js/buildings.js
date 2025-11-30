document.addEventListener('DOMContentLoaded', function () {
    // Logic for Edit User Modal
    var editBuildingModal = document.getElementById('editBuilding');
    if (editBuildingModal) {
        editBuildingModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var buildingID = button.getAttribute('data-id');
            var builidingName = button.getAttribute('data-buildingName');
            var totalFloors = button.getAttribute('data-totalFloors');
            var totalRooms = button.getAttribute('data-totalRooms');

            var modal = this;
            modal.querySelector('#buildingID').value = buildingID;
            modal.querySelector('#editBuildingName').value = builidingName;
            modal.querySelector('#editBuildingFloors').value = totalFloors;
            modal.querySelector('#editBuildingRooms').value = totalRooms;

            var form = modal.querySelector('#editBuildingForm');
            form.action = `/buildings/${buildingID}`;
        });
    }
    // Logic for Delete User Modal
    // var deleteBuildingModal = document.getElementById('deleteBuildingModal');
    // if (deleteBuildingModal) {
    //     deleteBuildingModal.addEventListener('show.bs.modal', function (event) {
    //         var button = event.relatedTarget;
    //         var buildingID = button.getAttribute('data-id');
    //         var buildingName = button.getAttribute('data-buildingName');

    //         var modal = this;
    //         modal.querySelector('#deleteBuildingSpan').textContent = buildingName;

    //         var deleteForm = getElementById('#deleteBuildingForm');
    //         deleteForm.action = `/buildings/${buildingID}`
    //     });
    // }
    //
    const deleteButtons = document.querySelectorAll('.delete-building-btn');
    const deleteForm = document.getElementById('deleteBuildingForm');
    const deleteNameSpan = document.getElementById('deleteBuildingSpan');

    if (deleteButtons && deleteForm && deleteNameSpan) {
        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const buildingID = this.getAttribute('data-id');
                const userName = this.getAttribute('data-buildingName');

                // 1. Update the text inside the modal
                deleteNameSpan.textContent = userName;

                // 2. Update the Form Action to point to the specific user
                deleteForm.action = `/buildings/${buildingID}`;
            });
        });
    }


});


