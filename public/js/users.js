document.addEventListener('DOMContentLoaded', function () {
    // Logic for Edit User Modal
    var editUserModal = document.getElementById('editUser');
    if (editUserModal) {
        editUserModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var userId = button.getAttribute('data-id');
            var username = button.getAttribute('data-username');
            var firstName = button.getAttribute('data-fName');
            var lastName = button.getAttribute('data-lName');
            var role = button.getAttribute('data-role');
            var email = button.getAttribute('data-email');
            var gender = button.getAttribute('data-gender');

            var modal = this;
            modal.querySelector('#editUsername').value = username;
            modal.querySelector('#userID').value = userId;
            modal.querySelector('#editFirstName').value = firstName;
            modal.querySelector('#editLastName').value = lastName;
            modal.querySelector('#editEmail').value = email;

            var roleSelect = modal.querySelector('#editRole');
            for (var i = 0; i < roleSelect.options.length; i++) {
                if (roleSelect.options[i].value == role) {
                    roleSelect.options[i].selected = true;
                    break;
                }
            }
            var genderSelect = modal.querySelector('#editGender');
            for (var i = 0; i < genderSelect.options.length; i++) {
                if (genderSelect.options[i].value == gender) {
                    genderSelect.options[i].selected = true;
                    break;
                }
            }

            var form = modal.querySelector('#editUserForm');
            form.action = `/users/${userId}`;
        });
    }

    // Logic for Delete User Modal
    const deleteButtons = document.querySelectorAll('.delete-user-btn');
    const deleteForm = document.getElementById('deleteForm');
    const deleteNameSpan = document.getElementById('delete_user_name');

    if (deleteButtons && deleteForm && deleteNameSpan) {
        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const userId = this.getAttribute('data-id');
                const userName = this.getAttribute('data-name');

                // 1. Update the text inside the modal
                deleteNameSpan.textContent = userName;

                // 2. Update the Form Action to point to the specific user
                deleteForm.action = `/users/${userId}`;
            });
        });
    }


});

