import './bootstrap';
import { createApp } from 'vue';
import axios from 'axios';


const app = createApp({
    data() {
        return {
            form: {
                username: '',
                password: ''
            },
            errors: {},
            error: null,
            loading: false
        };
    },
    methods: {
        async handleLogin() {
            this.errors = {};
            this.error = null;

            if (!this.form.username.trim()) {
                this.errors.username = 'Please input username';
                return;
            }
            if (!this.form.password.trim()) {
                this.errors.password = 'Please input password';
                return;
            }

            this.loading = true;

            try {
                const response = await axios.post('/login', this.form);
                window.location.href = response.data.redirect || '/dashboard';
            } catch (err) {
                if (err.response && err.response.status === 422 && err.response.data.errors) {
                    this.errors = err.response.data.errors;
                } else if (err.response && err.response.data.error) {
                    this.error = err.response.data.error;
                } else {
                    this.error = 'An error occurred. Please try again.';
                }
            } finally {
                this.loading = false;
            }
        }
    }
});

app.component('calendar-component', CalendarComponent);
app.mount('#login-app');
