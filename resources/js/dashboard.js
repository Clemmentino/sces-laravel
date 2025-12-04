import './bootstrap';
import { createApp } from 'vue';
import PieChartComponent from './components/PieChart.vue';
import LineChartComponent from './components/LineChart.vue';
import CalendarWidget from './components/CalendarWidget.vue';

const app = createApp({
    components: {
        PieChartComponent,
        LineChartComponent,
        CalendarWidget
    },
    data() {
        return {
            userName: ''
        };
    },
    mounted() {
        // Get user name from Blade
        this.userName = document.querySelector('meta[name="user-name"]')?.content || 'User';
    }
});

app.mount('#dashboard-app');
