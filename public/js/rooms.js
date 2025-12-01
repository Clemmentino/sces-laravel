document.addEventListener('DOMContentLoaded', function () {
    // Logic for Edit Room Modal
    var editRoomModal = document.getElementById('editRoom');
    if (editRoomModal) {
        editRoomModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var roomID = button.getAttribute('data-id');
            var roomName = button.getAttribute('data-roomName');
            var roomNum = button.getAttribute('data-roomNum');
            var roomFloor = button.getAttribute('data-roomFloor');

            var modal = this;
            modal.querySelector('#roomID').value = roomID;
            modal.querySelector('#editRoomName').value = roomName;
            modal.querySelector('#editRoomNum').value = roomNum;
            modal.querySelector('#editFloor').value = roomFloor;

            var form = modal.querySelector('#editRoomForm');
            form.action = `/rooms/${roomID}`;
        });
    }

    // Logic for Delete Room Modal
    const deleteButtons = document.querySelectorAll('.delete-room-btn');
    const deleteForm = document.getElementById('deleteRoomForm');
    const deleteNameSpan = document.getElementById('deleteRoomSpan');

    if (deleteButtons && deleteForm && deleteNameSpan) {
        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const roomID = this.getAttribute('data-id');
                const roomNum = this.getAttribute('data-roomName');

                // 1. Update the text inside the modal
                deleteNameSpan.textContent = roomNum;

                // 2. Update the Form Action to point to the specific user
                deleteForm.action = `/rooms/${roomID}`;
            });
        });
    }


});
