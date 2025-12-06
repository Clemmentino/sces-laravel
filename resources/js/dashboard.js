import './bootstrap';
import { createApp } from 'vue';
import PieChartComponent from './components/PieChart.vue';
import LineChartComponent from './components/LineChart.vue';

const app = createApp({
    components: {
        PieChartComponent,
        LineChartComponent,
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
