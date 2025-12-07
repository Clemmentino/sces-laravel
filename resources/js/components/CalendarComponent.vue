<script setup>
import { ref, defineProps } from 'vue'
import FullCalendar from '@fullcalendar/vue3'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import interactionPlugin from '@fullcalendar/interaction'

// Define the prop passed from the Blade file
const props = defineProps({
  eventsUrl: {
    type: String,
    required: true
  }
})

// 1. Create a reference to the calendar to control it later
const calendarRef = ref(null)

const calendarOptions = {
  plugins: [ dayGridPlugin, timeGridPlugin, interactionPlugin ],
  initialView: 'timeGridWeek',
  
 
  // Use the prop for the events URL
  events: props.eventsUrl,
  eventMinHeight: 50, 
  
  // Optional: Customize how the time looks
  slotMinTime: '07:00:00', // Calendar starts at 7 AM
  slotMaxTime: '20:00:00', // Calendar ends at 8 PM
  allDaySlot: false,       // Hide the "All Day" row at the top

}
</script>

<template>
  <div class='calendar-wrapper'>
    <FullCalendar 
      ref="calendarRef"
      :options="calendarOptions" 
    />
  </div>
</template>