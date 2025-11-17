#Smart Campus Energy System
A web-based energy monitoring and management system built with Laravel for educational institutions to track real-time and historical energy consumption across campus facilities.

#Overview
The Smart Campus Energy System helps campus administrators monitor and analyze energy usage patterns across all buildings and appliances. The system collects data from various electrical devices and presents it through an intuitive dashboard with visual analytics.

#DashboardController
The DashboardController is the core backend API that powers the energy monitoring dashboard. It handles two main functions:

Energy Distribution Data: Retrieves current energy consumption across all active appliances grouped by category such as air conditioning, lighting, computers, and fans. It calculates total kilowatt-hour usage per category by multiplying the power rating of each appliance by the number of units installed. The controller also identifies the top three energy consumers for quick status monitoring.

Consumption Analysis: Provides hourly energy consumption data for any selected date with automatic statistical analysis. The system tracks usage patterns from 6 AM to 10 PM and identifies peak usage times, lowest consumption periods, and calculates variance metrics. This helps administrators understand daily energy patterns and optimize usage schedules.

#Key Features
Real-time monitoring of energy consumption by appliance category. Historical data tracking with hourly granularity. Automatic identification of peak and low usage periods. Statistical analysis including variance calculations and efficiency metrics. RESTful JSON API for easy frontend integration. Support for multiple appliance types and categories.

#Campus Configuration
The system currently monitors 28 rooms across 4 floors with 58 air conditioning units, 112 wall fans, 336 fluorescent lights, 70 desktop computers, and 30 televisions. Total campus capacity is 80.66 kilowatt-hours.

Technology Stack
Built with Laravel framework using MySQL database for data storage. The backend provides RESTful JSON API endpoints consumed by a Vue.js frontend for data visualization through interactive charts and graphs. Authentication handled through Laravel's built-in security features.


Use Cases
Educational institutions looking to reduce energy costs. Campus facilities management departments. Building energy audits and compliance reporting. Research projects on energy consumption patterns. Sustainability initiatives tracking carbon footprint reduction.
