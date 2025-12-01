document.addEventListener('DOMContentLoaded', function () {
    const buildingSelect = document.getElementById('inputBuilding');
    const roomSelect = document.getElementById('inputRoom');

    if (buildingSelect) {
        buildingSelect.addEventListener('change', function () {
            const buildingId = this.value;
            
            // Clear existing room options
            roomSelect.innerHTML = '<option value="" selected disabled>Select Room</option>';

            if (buildingId) {
                // Fetch rooms for the selected building
                fetch(`/get-rooms/${buildingId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            data.forEach(function (room) {
                                const option = document.createElement('option');
                                option.value = room.room_ID;
                                option.textContent = room.room_Name;
                                roomSelect.appendChild(option);
                            });
                        } else {
                            const option = document.createElement('option');
                            option.textContent = 'No rooms found';
                            option.disabled = true;
                            roomSelect.appendChild(option);
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching rooms:', error);
                        const option = document.createElement('option');
                        option.textContent = 'Error loading rooms';
                        option.disabled = true;
                        roomSelect.appendChild(option);
                    });
            }
        });
    }
});
