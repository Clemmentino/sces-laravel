<div align="center">
  <img src="public/images/SCES-solo.png" alt="SCES Logo" width="120">
  <h1>Smart Campus Energy System (SCES)</h1>
  <p><strong>Optimize. Monitor. Conserve.</strong></p>

  <p>
    <img src="https://img.shields.io/badge/Laravel-12.0-red?style=for-the-badge&logo=laravel" alt="Laravel">
    <img src="https://img.shields.io/badge/Vue.js-3.5-4FC08D?style=for-the-badge&logo=vue.js" alt="Vue.js">
    <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php" alt="PHP">
    <img src="https://img.shields.io/badge/Vite-7.0-646CFF?style=for-the-badge&logo=vite" alt="Vite">
  </p>
</div>

---

## ⚡ About SCES
The **Smart Campus Energy System** is an advanced energy management and monitoring platform designed for modern educational institutions. It provides real-time insights into energy consumption, appliance management, and schedule-based automation to reduce the carbon footprint of the campus.

### 🛠️ Core Capabilities
* **Energy Analytics**: Dynamic visualization of consumption patterns using Chart.js.
* **Campus Scheduling**: Full integration with FullCalendar for room and resource management.
* **Appliance Control**: Centralized tracking and logging of campus appliances.
* **Automated Workflow**: Utilizes Laravel's queue worker for background energy monitoring tasks.

---

## 🖥️ Technology Stack

<table align="center">
  <tr>
    <td align="center" width="120"><strong>Backend</strong></td>
    <td align="center" width="120"><strong>Frontend</strong></td>
    <td align="center" width="120"><strong>Tooling</strong></td>
  </tr>
  <tr>
    <td align="center">
      <img src="https://skillicons.dev/icons?i=php,laravel" /><br>
      Laravel 12 & Tinker
    </td>
    <td align="center">
      <img src="https://skillicons.dev/icons?i=vue,bootstrap,tailwind" /><br>
      Vue 3, Bootstrap 5 & Tailwind
    </td>
    <td align="center">
      <img src="https://skillicons.dev/icons?i=vite,postman,docker" /><br>
      Vite & Laravel Sail
    </td>
  </tr>
</table>

---

## 🚀 Installation & Setup

### 1. The "Pro" Automated Way (Recommended)
This project includes a custom automation script that handles dependency installation, environment setup, and migrations in one go.

bash
git clone <repository_url>
cd sces-laravel
composer run setup
2. Manual Installation
If you prefer to run steps individually:

Backend: composer install

Environment: cp .env.example .env && php artisan key:generate

Database: php artisan migrate

Frontend: npm install && npm run build

🏃 Running the Application
The system is configured with concurrently to run the entire stack (Server, Vite, Queues, and Logs) in a single terminal window.

Bash
composer run dev
This command automatically starts the Laravel server, Vite development server, and the Queue listener simultaneously.

📊 Dependency Overview
Frontend
Visualization: chart.js (^4.5.1)

Calendar: fullcalendar (^6.1.19) suite

HTTP Client: axios (^1.13.2)

Backend
Testing: phpunit (^11.5.3) and mockery (^1.6)

Dev Tools: laravel/pail for log tailing and laravel/pint for code styling

Data Generation: fakerphp/faker for testing environments

🛡️ License
Distributed under the MIT License.

<div align="center">
<p><i>Building a smarter, greener campus for the future.</i></p>
</div>
