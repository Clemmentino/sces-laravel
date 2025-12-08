document.addEventListener('DOMContentLoaded', function () {
    var editModal = document.getElementById('editScheduleModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;

        });
    }
    var form = modal.querySelector('#updateReport');
    form.action = `/schedule/${ schedule_ID }`; // Set form action URL

});