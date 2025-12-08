<script setup>
import { ref, onMounted, defineProps } from 'vue'
import axios from 'axios'
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import interactionPlugin from '@fullcalendar/interaction'
import { Modal } from 'bootstrap'

// Define props passed from the Blade file
const props = defineProps({
  eventsUrl: {
    type: String,
    required: true
  },
  buildings: {
    type: Array,
    required: true
  }
})

const calendarRef = ref(null)
const editModal = ref(null)
const selectedEvent = ref(null)

// Form data refs
const scheduleId = ref('')
const courseCode = ref('')
const instructor = ref('')
const selectedBuilding = ref('')
const selectedRoom = ref('')
const daysOfWeek = ref([])
const startTime = ref('')
const endTime = ref('')
const startSemester = ref('')
const endSemester = ref('')
const rooms = ref('')

onMounted(() => {
  const modalElement = document.getElementById('editScheduleModal');
  if (modalElement) {
    editModal.value = new Modal(modalElement);
  }
});

const getRooms = async () => {
  if (!selectedBuilding.value) {
    rooms.value;
    selectedRoom.value;
    return;
  }
  try {
    const response = await axios.get(`/get-rooms/${selectedBuilding.value}`);
    rooms.value = response.data;
  } catch (error) {
    console.error('Error fetching rooms:', error);
    rooms.value = [];
  }
  selectedRoom.value = '';
};

const handleEventClick = (clickInfo) => {
  selectedEvent.value = clickInfo.event
  const event = clickInfo.event
  const props = event.extendedProps

  // Populate form refs
  scheduleId.value = event.id
  courseCode.value = event.title
  instructor.value = props.instructor
  selectedBuilding.value = props.building_id 
  
  // Fetch rooms for the building and then set the selected room
  getRooms().then(() => {
    selectedRoom.value = props.room_id
  });

  const dayMap = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
  daysOfWeek.value = event.daysOfWeek ? event.daysOfWeek.map(dayIndex => dayMap[dayIndex]) : [];

  // Format dates for time input
  const start = new Date(event.start)
  const end = new Date(event.end)

  startTime.value = start.toTimeString().slice(0, 5)
  endTime.value = end.toTimeString().slice(0, 5)
  startSemester.value = start.toISOString().slice(0, 10)
  endSemester.value = end.toISOString().slice(0, 10)

  editModal.value.show()
}

const handleUpdate = async () => {
    try {
        const payload = {
            course_code: courseCode.value,
            instructor: instructor.value,
            room_ID: selectedRoom.value,
            days_of_week: daysOfWeek.value,
            start_time: startTime.value,
            end_time: endTime.value,
        };

        await axios.patch(`/schedule/${scheduleId.value}`, payload);
        
        calendarRef.value.getApi().refetchEvents();
        editModal.value.hide();
        alert('Schedule updated successfully!');

    } catch (error) {
        console.error('Error updating schedule:', error);
        alert('Failed to update schedule. Please check the console for details.');
    }
};

const handleDelete = async () => {
    if (!confirm('Are you sure you want to delete this schedule?')) {
        return;
    }

    try {
        await axios.delete(`/schedule/${scheduleId.value}`);

        calendarRef.value.getApi().refetchEvents();
        editModal.value.hide();
        alert('Schedule deleted successfully!');

    } catch (error) {
        console.error('Error deleting schedule:', error);
        alert('Failed to delete schedule. Please check the console for details.');
    }
};


const calendarOptions = {
  plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
  initialView: 'timeGridWeek',
  selectable: true,

  height: 720,
  headerToolbar: {
    left: 'prev,next today',
    center: 'title',
    right: 'dayGridMonth,timeGridWeek,timeGridDay'
  },
  events: props.eventsUrl,
  eventContent: function(arg) {
    const building = arg.event.extendedProps.building || ''
    const room = arg.event.extendedProps.room || ''
    const timeText = arg.timeText
    return {
      html: `
        <div class="fc-content-wrapper ps-3 pt-2">
          <div class="fc-event-title fw-bold" style="font-size: 1.1em;">${arg.event.title}</div>
          <div class="fc-event-time" style="font-size: 0.9em; font-style: italic; opacity: 0.9;">
             ${timeText}
          </div>
          <div class="fc-event-location" style="font-size: 0.85em; opacity: 0.8;">
             ${building} ${room ? `&bull; ${room}` : ''}
          </div>
        </div>
      `
    }
  },
  eventClick: handleEventClick,
  slotMinTime: '07:00:00',
  slotMaxTime: '20:00:00',
  allDaySlot: false
}
</script>

<template>
  <div class='calendar-wrapper'>
    <FullCalendar 
      ref="calendarRef"
      :options="calendarOptions" 
    />

    <!-- Edit Schedule Modal -->
    <div class="modal fade modern-modal" id="editScheduleModal" tabindex="-1" aria-labelledby="editScheduleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">

                <!-- Modal Header -->
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="section-icon bg-light text-primary rounded p-2">
                            <i class="bi bi-calendar-pencil fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold text-dark" id="editScheduleModalLabel">Edit Class Schedule</h5>
                            <p class="modal-subtitle mb-0 text-muted small">Update the details below</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body (Form) -->
                <div class="modal-body p-4">
                    <form @submit.prevent="handleUpdate" class="modern-form">
                        <div class="row g-3">
                            <!-- Course & Instructor -->
                            <input type="hidden" v-model="scheduleId">
                            <div class="col-md-6">
                                <label for="courseCode" class="form-label">Course Code</label>
                                <input type="text" class="form-control" v-model="courseCode" placeholder="e.g., CS101" required>
                            </div>
                            <div class="col-md-6">
                                <label for="instructorName" class="form-label">Instructor Name</label>
                                <input type="text" class="form-control" v-model="instructor" placeholder="e.g., Dr. Smith" required>
                            </div>

                            <!-- Building & Room -->
                            <div class="col-md-6">
                                <label for="buildingName" class="form-label">Building</label>
                                <select class="form-select form-select-custom" v-model="selectedBuilding" @change="getRooms" required>
                                    <option v-for="building in buildings" :key="building.building_ID" :value="building.building_ID">
                                        {{ building.building_Name }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="inputRoom" class="form-label">Room <span class="text-danger">*</span></label>
                                <select class="form-select" v-model="selectedRoom" required>
                                    <option v-for="room in rooms" :key="room.room_ID" :value="room.room_ID">
                                        {{ room.room_Name }}
                                    </option>
                                </select>
                            </div>

                            <!-- Schedule Days -->
                            <div class="col-12">
                                <label class="form-label mb-2">Schedule Days</label>
                                <div class="day-selector d-flex flex-wrap gap-2">
                                    <div v-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']" :key="day" class="form-check day-check">
                                        <input class="form-check-input" type="checkbox" :value="day" v-model="daysOfWeek" :id="`day-check-${day}`">
                                        <label class="form-check-label" :for="`day-check-${day}`">{{ day }}</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Time -->
                            <div class="col-md-6">
                                <label for="startTime" class="form-label">Start Time</label>
                                <input type="time" class="form-control" v-model="startTime" required>
                            </div>
                            <div class="col-md-6">
                                <label for="endTime" class="form-label">End Time</label>
                                <input type="time" class="form-control" v-model="endTime" required>
                            </div>
                        </div>

                        <!-- Footer Actions -->
                        <div class="mt-4 pt-3 border-top d-flex justify-content-between gap-2">
                            <button type="button" @click="handleDelete" class="btn btn-danger">
                                <i class="bi bi-trash me-2"></i>Delete
                            </button>
                            <div>
                                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-circle me-2"></i>Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
  </div>
</template>
<style>

.fc .fc-timegrid-slot {
    height: 50px !important; 
}

.fc .fc-timegrid-slot-label {
    vertical-align: middle;
}

</style>