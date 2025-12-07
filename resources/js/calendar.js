import './bootstrap';
import { createApp } from 'vue';
import CalendarComponent from './components/CalendarComponent.vue';
import axios from 'axios';

const app = createApp({

    
});

// Register the component globally
app.component('calendar-component', CalendarComponent);
app.mount('#calendar-app');