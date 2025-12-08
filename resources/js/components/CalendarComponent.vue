<script setup>
import { ref, onMounted, defineProps } from 'vue'
import axios from 'axios'
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import interactionPlugin from '@fullcalendar/interaction'
import listPlugin from '@fullcalendar/list'
import { Modal } from 'bootstrap'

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
const showMobileMenu = ref(false)
const isMobile = ref(false)
const dotsAdded = ref(new Set()) // Track which dates have dots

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

// Check if mobile on mount and window resize
const checkMobile = () => {
  isMobile.value = window.innerWidth <= 767
}

onMounted(() => {
  const modalElement = document.getElementById('editScheduleModal');
  if (modalElement) {
    editModal.value = new Modal(modalElement);
  }

  checkMobile()
  window.addEventListener('resize', checkMobile)
});

const toggleMobileMenu = () => {
  showMobileMenu.value = !showMobileMenu.value
}

const selectView = (view) => {
  if (calendarRef.value) {
    calendarRef.value.getApi().changeView(view)
    showMobileMenu.value = false
  }
}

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
  // Prevent click on mobile month view dots
  if (isMobile.value && clickInfo.view.type === 'dayGridMonth') {
    return;
  }

  selectedEvent.value = clickInfo.event
  const event = clickInfo.event
  const props = event.extendedProps

  scheduleId.value = event.id
  courseCode.value = event.title
  instructor.value = props.instructor
  selectedBuilding.value = props.building_id

  getRooms().then(() => {
    selectedRoom.value = props.room_id
  });

  const dayMap = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
  daysOfWeek.value = event.daysOfWeek ? event.daysOfWeek.map(dayIndex => dayMap[dayIndex]) : [];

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
  plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin, listPlugin],
  initialView: 'dayGridMonth',
  selectable: true,
  height: 'auto',
  headerToolbar: {
    left: 'prev,next today',
    center: 'title',
    right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
  },
  events: props.eventsUrl,

  // Reset dots when view changes
  datesSet: function() {
    dotsAdded.value.clear()
  },

  // Add dot when event mounts on mobile month view
  eventDidMount: function(info) {
    if (isMobile.value && info.view.type === 'dayGridMonth') {
      const dateStr = info.event.start.toDateString()

      // Only add one dot per date
      if (!dotsAdded.value.has(dateStr)) {
        const dayCell = info.el.closest('.fc-daygrid-day')
        if (dayCell) {
          const existingDot = dayCell.querySelector('.single-event-dot')
          if (!existingDot) {
            const dot = document.createElement('div')
            dot.className = 'single-event-dot'
            const dayFrame = dayCell.querySelector('.fc-daygrid-day-frame')
            if (dayFrame) {
              dayFrame.appendChild(dot)
              dotsAdded.value.add(dateStr)
            }
          }
        }
      }
    }
  },

  eventContent: function(arg) {
    const building = arg.event.extendedProps.building || ''
    const room = arg.event.extendedProps.room || ''
    const timeText = arg.timeText
    const view = arg.view.type

    // Hide all events on mobile month view (dot shows via eventDidMount)
    if (isMobile.value && view === 'dayGridMonth') {
      return {
        html: '<div style="display:none;"></div>'
      }
    }

    // Desktop or other views - show full content
    const textColor = (view === 'timeGridWeek' || view === 'timeGridDay') ? '#ffffff' : '#000000'

    return {
      html: `
        <div class="fc-content-wrapper ps-3 pt-2">
          <div class="fc-event-title fw-bold" style="font-size: 1.1em; color: ${textColor} !important;">${arg.event.title}</div>
          <div class="fc-event-time" style="font-size: 0.9em; font-style: italic; opacity: 0.9; color: ${textColor} !important;">
             ${timeText}
          </div>
          <div class="fc-event-location" style="font-size: 0.85em; opacity: 0.8; color: ${textColor} !important;">
             ${building} ${room ? `&bull; ${room}` : ''}
          </div>
        </div>
      `
    }
  },
  eventClick: handleEventClick,
  slotMinTime: '07:00:00',
  slotMaxTime: '20:00:00',
  allDaySlot: false,
  nowIndicator: true,
  weekends: true,
  firstDay: 1,
  navLinks: true,
  eventTimeFormat: {
    hour: '2-digit',
    minute: '2-digit',
    hour12: false
  },
  buttonText: {
    today: 'Today',
    month: 'Month',
    week: 'Week',
    day: 'Day',
    list: 'List'
  }
}

</script>

<template>
  <div class='calendar-wrapper'>
    <button class="mobile-view-selector" @click="toggleMobileMenu" type="button">
      <span class="dots">
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
      </span>
      <div v-if="showMobileMenu" class="mobile-dropdown" @click.stop>
        <button @click="selectView('dayGridMonth')">Month</button>
        <button @click="selectView('timeGridWeek')">Week</button>
        <button @click="selectView('timeGridDay')">Day</button>
        <button @click="selectView('listWeek')">List</button>
      </div>
    </button>

    <FullCalendar
      ref="calendarRef"
      :options="calendarOptions"
    />

    <!-- Edit Schedule Modal -->
    <div class="modal fade schedule-modal" id="editScheduleModal" tabindex="-1" aria-labelledby="editScheduleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header border-0 pb-0">
                    <div class="modal-header-content">
                        <div class="modal-icon">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <div>
                            <h5 class="modal-title" id="editScheduleModalLabel">Edit Schedule</h5>
                            <p class="modal-subtitle">Update class schedule details</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body pt-3">
                    <form @submit.prevent="handleUpdate" class="schedule-form">
                        <input type="hidden" v-model="scheduleId">

                        <!-- Course & Instructor -->
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Course Code <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" v-model="courseCode" placeholder="e.g., CS101" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Instructor Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" v-model="instructor" placeholder="e.g., Dr. Smith" required>
                            </div>
                        </div>

                        <!-- Building & Room -->
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Building <span class="text-danger">*</span></label>
                                <select class="form-select" v-model="selectedBuilding" @change="getRooms" required>
                                    <option disabled value="">Select Building</option>
                                    <option v-for="building in buildings" :key="building.building_ID" :value="building.building_ID">
                                        {{ building.building_Name }}
                                    </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Room <span class="text-danger">*</span></label>
                                <select class="form-select" v-model="selectedRoom" required>
                                    <option disabled value="">Select Room</option>
                                    <option v-for="room in rooms" :key="room.room_ID" :value="room.room_ID">
                                        {{ room.room_Name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <!-- Days of Week -->
                        <div class="form-group-full">
                            <label class="form-label">Schedule Days <span class="text-danger">*</span></label>
                            <div class="days-selector">
                                <label v-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']" :key="day" class="day-checkbox">
                                    <input type="checkbox" :value="day" v-model="daysOfWeek">
                                    <span class="day-label">{{ day }}</span>
                                </label>
                            </div>
                        </div>

                        <!-- Time -->
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Start Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" v-model="startTime" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">End Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" v-model="endTime" required>
                            </div>
                        </div>

                        <!-- Footer Actions -->
                        <div class="modal-actions">
                            <button type="button" @click="handleDelete" class="btn btn-danger">
                                <i class="bi bi-trash3"></i>
                                Delete Schedule
                            </button>
                            <div class="modal-actions-right">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i>
                                    Save Changes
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

<style scoped>
.calendar-wrapper {
  background: #ffffff;
  border-radius: 8px;
  padding: 1.25rem;
  border: 1px solid #e5e7eb;
  position: relative;
}

.mobile-view-selector {
  display: none;
  position: absolute;
  top: 1rem;
  right: 1rem;
  z-index: 100;
  cursor: pointer;
  padding: 0.5rem;
  background: #ffffff;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  transition: all 0.2s ease;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
  width: 36px;
  height: 36px;
  align-items: center;
  justify-content: center;
}

.mobile-view-selector:hover {
  background: #f9fafb;
  border-color: #9ca3af;
}

.dots {
  display: flex;
  flex-direction: column;
  gap: 3px;
  align-items: center;
}

.dot {
  width: 4px;
  height: 4px;
  background: #374151;
  border-radius: 50%;
  display: block;
}

.mobile-dropdown {
  position: absolute;
  top: calc(100% + 0.5rem);
  right: 0;
  background: #ffffff;
  border: 1px solid #d1d5db;
  border-radius: 6px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  min-width: 120px;
  overflow: hidden;
}

.mobile-dropdown button {
  display: block;
  width: 100%;
  padding: 0.625rem 1rem;
  text-align: left;
  border: none;
  background: #ffffff;
  color: #374151;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: background 0.2s ease;
  font-family: 'Poppins', sans-serif;
}

.mobile-dropdown button:hover {
  background: #f3f4f6;
  color: #176627;
}

.mobile-dropdown button:not(:last-child) {
  border-bottom: 1px solid #e5e7eb;
}

:deep(.fc) {
  font-family: 'Poppins', sans-serif;
  font-size: 0.875rem;
}

:deep(.fc a) {
  color: #111827;
  text-decoration: none;
}

:deep(.fc-toolbar) {
  margin-bottom: 1.25rem;
  padding: 0;
  gap: 0.75rem;
  flex-wrap: wrap;
}

:deep(.fc-toolbar-title) {
  font-size: 1.125rem;
  font-weight: 600;
  color: #111827;
}

:deep(.fc-toolbar-chunk) {
  display: flex;
  gap: 0.5rem;
  align-items: center;
}

:deep(.fc-button) {
  background: #ffffff !important;
  border: 1px solid #d1d5db !important;
  color: #374151 !important;
  font-weight: 500;
  padding: 0.5rem 0.875rem !important;
  border-radius: 6px !important;
  font-size: 0.8125rem !important;
  transition: all 0.2s ease !important;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
  line-height: 1.25 !important;
}

:deep(.fc-button:hover:not(:disabled)) {
  background: #f9fafb !important;
  border-color: #9ca3af !important;
  color: #111827 !important;
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1) !important;
}

:deep(.fc-button-active) {
  background: #176627 !important;
  border-color: #176627 !important;
  color: #ffffff !important;
  box-shadow: 0 1px 2px 0 rgba(23, 102, 39, 0.3) !important;
}

:deep(.fc-button-active:hover) {
  background: #134d1f !important;
  border-color: #134d1f !important;
}

:deep(.fc-button:disabled) {
  opacity: 0.5;
  cursor: not-allowed;
  background: #ffffff !important;
  color: #9ca3af !important;
}

:deep(.fc-today-button) {
  background: #176627 !important;
  border-color: #176627 !important;
  color: #ffffff !important;
  font-weight: 600;
}

:deep(.fc-today-button:hover:not(:disabled)) {
  background: #134d1f !important;
  border-color: #134d1f !important;
}

:deep(.fc-col-header) {
  background: transparent;
}

:deep(.fc-col-header-cell) {
  background: transparent;
  border: none !important;
  padding: 0.75rem 0.5rem;
  font-weight: 600;
  font-size: 0.75rem;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

:deep(.fc-scrollgrid) {
  border: 1px solid #e5e7eb !important;
  border-radius: 6px;
  overflow: hidden;
}

:deep(.fc-daygrid-day) {
  background: #ffffff;
  border-color: #f3f4f6 !important;
}

:deep(.fc-daygrid-day:hover) {
  background: #f9fafb;
}

:deep(.fc-daygrid-day-frame) {
  min-height: 90px;
  padding: 0.375rem;
}

:deep(.fc-daygrid-day-top) {
  justify-content: center;
  padding: 0.25rem;
}

:deep(.fc-daygrid-day-number) {
  font-size: 0.875rem;
  font-weight: 500;
  color: #374151;
  padding: 0.25rem 0.5rem;
  text-align: center;
}

:deep(.fc-day-today) {
  background: #f0fdf4 !important;
}

:deep(.fc-day-today .fc-daygrid-day-number) {
  background: #176627;
  color: #ffffff !important;
  border-radius: 50%;
  width: 28px;
  height: 28px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
}

:deep(.fc-day-today .fc-col-header-cell) {
  color: #176627 !important;
}

:deep(.fc-event) {
  border: none !important;
  border-radius: 4px !important;
  padding: 2px 6px !important;
  margin: 2px !important;
  cursor: pointer;
  transition: all 0.2s ease !important;
  font-size: 0.75rem;
}

:deep(.fc-event:hover) {
  transform: translateY(-1px);
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

:deep(.fc-event-main) {
  color: #ffffff !important;
}

:deep(.fc-daygrid-event-dot) {
  display: none;
}

:deep(.fc-daygrid-event) {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Single dot indicator - ONE per day */
:deep(.single-event-dot) {
  width: 6px;
  height: 6px;
  background: #176627;
  border-radius: 50%;
  margin: 4px auto 0;
  display: block;
  pointer-events: none;
  position: absolute;
  bottom: 4px;
  left: 50%;
  transform: translateX(-50%);
}

:deep(.fc-timegrid-slot) {
  height: 50px !important;
  border-color: #f3f4f6 !important;
}

:deep(.fc-timegrid-slot-label) {
  font-size: 0.75rem;
  font-weight: 500;
  color: #6b7280;
  padding: 0 0.75rem;
  vertical-align: middle;
}

:deep(.fc-timegrid-axis) {
  background: #fafafa;
  border-right: 1px solid #e5e7eb !important;
}

:deep(.fc-timegrid-col) {
  border-color: #f3f4f6 !important;
}

:deep(.fc-timegrid-now-indicator-line) {
  border-color: #ef4444;
  border-width: 2px;
}

:deep(.fc-list) {
  border: 1px solid #e5e7eb !important;
  border-radius: 6px;
}

:deep(.fc-list-event) {
  border-left: 3px solid #176627 !important;
  background: #ffffff !important;
}

:deep(.fc-list-event tr) {
  background: #ffffff !important;
}

:deep(.fc-list-event tr:hover) {
  background: #ffffff !important;
}

:deep(.fc-list-event:hover) {
  background: #ffffff !important;
}

:deep(.fc-list-event:active) {
  background: #ffffff !important;
}

:deep(.fc-list-event:focus) {
  background: #ffffff !important;
}

:deep(.fc-list-event td) {
  background: #ffffff !important;
}

:deep(.fc-list-event:hover td) {
  background: #ffffff !important;
}

:deep(.fc-list-event:active td) {
  background: #ffffff !important;
}

:deep(.fc-list-event:focus td) {
  background: #ffffff !important;
}

:deep(.fc-list-event-time) {
  font-weight: 600;
  color: #176627 !important;
  font-size: 0.8125rem;
}

:deep(.fc-list-event-title) {
  font-weight: 500;
  color: #111827 !important;
  font-size: 0.875rem;
}

:deep(.fc-list-day-cushion) {
  background: #f9fafb;
  font-weight: 600;
  color: #374151 !important;
  padding: 0.625rem 0.875rem;
  font-size: 0.8125rem;
}

:deep(.fc-scroller)::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}

:deep(.fc-scroller)::-webkit-scrollbar-track {
  background: #f3f4f6;
}

:deep(.fc-scroller)::-webkit-scrollbar-thumb {
  background: #d1d5db;
  border-radius: 3px;
}

:deep(.fc-scroller)::-webkit-scrollbar-thumb:hover {
  background: #9ca3af;
}

@media (min-width: 768px) and (max-width: 991px) {
  .calendar-wrapper {
    padding: 1rem;
  }

  :deep(.fc-toolbar-title) {
    font-size: 1rem;
  }

  :deep(.fc-button) {
    padding: 0.4375rem 0.75rem !important;
    font-size: 0.75rem !important;
  }

  :deep(.fc-daygrid-day-frame) {
    min-height: 75px;
  }

  :deep(.fc-daygrid-day-number) {
    font-size: 0.8125rem;
  }

  :deep(.fc-col-header-cell) {
    font-size: 0.7rem;
    padding: 0.625rem 0.375rem;
  }
}

@media (max-width: 767px) {
  .calendar-wrapper {
    padding: 0.75rem;
    border-radius: 6px;
  }

  .mobile-view-selector {
    display: flex;
    top: 0.75rem;
    right: 0.75rem;
  }

  :deep(.fc-toolbar) {
    margin-bottom: 0.875rem;
    gap: 0.375rem;
    position: relative;
  }

  :deep(.fc-toolbar-title) {
    font-size: 0.875rem;
    order: -1;
    width: 100%;
    text-align: left;
    margin-bottom: 0.5rem;
    padding-right: 0;
    display: flex;
    align-items: center;
    height: 36px;
  }

  :deep(.fc-toolbar-chunk:last-child) {
    display: none;
  }

  :deep(.fc-toolbar-chunk:first-child) {
    width: 100%;
  }

  :deep(.fc-toolbar-chunk) {
    gap: 0.25rem;
  }

  :deep(.fc-button) {
    padding: 0.3125rem 0.5rem !important;
    font-size: 0.7rem !important;
    border-radius: 5px !important;
  }

  :deep(.fc-button .fc-icon) {
    font-size: 0.875rem;
  }

  :deep(.fc-col-header-cell) {
    font-size: 0.625rem;
    padding: 0.375rem 0.125rem;
  }

  /* Default smaller sizing for day numbers */
  :deep(.fc-daygrid-day-number) {
    font-size: 0.7rem;
    padding: 0.125rem 0.25rem;
  }

    :deep(.fc-daygrid-day-events) {
    margin: 0 !important;
    padding: 0rem;
  }

  :deep(.fc-day-today .fc-daygrid-day-number) {
    width: 22px;
    height: 22px;
    font-size: 0.65rem;
  }

  /* MONTH VIEW ONLY - Smaller day cells and hide events */
  :deep(.fc-daygrid-day-frame) {
    min-height: 30px !important;
    position: relative;
  }

  /* Hide individual events on mobile month view */
  :deep(.fc-dayGridMonth-view .fc-daygrid-event) {
    display: none !important;
  }

  /* WEEK/DAY TIME GRID VIEWS - Normal cards with smaller text */
  :deep(.fc-timegrid-event) {
    padding: 2px 4px !important;
    margin: 1px !important;
    font-size: 0.65rem !important;
  }

  :deep(.fc-timegrid-event .fc-event-main) {
    padding: 2px !important;
  }

  :deep(.fc-timegrid-event .fc-event-title) {
    font-size: 0.7rem !important;
    font-weight: 600 !important;
    line-height: 1.2 !important;
  }

  :deep(.fc-timegrid-event .fc-event-time) {
    font-size: 0.65rem !important;
    line-height: 1.2 !important;
  }

  :deep(.fc-timegrid-event .fc-event-location) {
    font-size: 0.6rem !important;
    line-height: 1.2 !important;
  }

  :deep(.fc-content-wrapper) {
    padding: 2px 4px !important;
  }

  /* LIST VIEW */
  :deep(.fc-list-event-time),
  :deep(.fc-list-event-title) {
    font-size: 0.75rem;
  }

  :deep(.fc-list-day-cushion) {
    padding: 0.5rem 0.625rem;
    font-size: 0.75rem;
  }
}

@media (max-width: 575px) {
  .calendar-wrapper {
    padding: 0.625rem;
  }

  .mobile-view-selector {
    top: 0.625rem;
    right: 0.625rem;
  }

  :deep(.fc-toolbar-title) {
    font-size: 0.8125rem;
  }

  :deep(.fc-button) {
    padding: 0.25rem 0.4375rem !important;
    font-size: 0.65rem !important;
  }

  :deep(.fc-col-header-cell) {
    font-size: 0.6rem;
    padding: 0.3125rem 0.0625rem;
  }

  :deep(.fc-daygrid-day-frame) {
    min-height: 40px !important;
  }

  :deep(.fc-daygrid-day-number) {
    font-size: 0.65rem;
  }
}
</style>
