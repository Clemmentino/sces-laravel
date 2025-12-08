
SMART CAMPUS ENERGY SYSTEM (SCES) - PROJECT DOCUMENTATION
=========================================================

1. TERMINAL INSTALLATION INSTRUCTIONS
=========================================================
Follow these steps in your terminal (Command Prompt, PowerShell, or Bash) to 
set up the project.

STEP 1: CLONE & NAVIGATE
------------------------
   git clone <repository_url>
   cd sces-laravel

STEP 2: INSTALL BACKEND DEPENDENCIES (COMPOSER)
-----------------------------------------------
This installs all PHP libraries listed in composer.json.
   
   composer install

STEP 3: SETUP ENVIRONMENT
-------------------------
   cp .env.example .env
   php artisan key:generate
   php artisan migrate

STEP 4: INSTALL FRONTEND DEPENDENCIES (NPM)
-------------------------------------------
This installs all JavaScript libraries listed in package.json, including 
Bootstrap, Vue, Popper.js, etc.

   npm install

STEP 5: COMPILE ASSETS
----------------------
   npm run build

STEP 6: RUN THE SERVER
----------------------
You need to run these commands in separate terminal windows:

   # Terminal 1: Start Laravel Server
   php artisan serve

   # Terminal 2: Start Vite Server (for assets)
   npm run dev

   # Terminal 3: Start Queue Worker (Optional)
   php artisan queue:listen


2. PROJECT DEPENDENCIES
=========================================================
Below is the complete list of libraries and frameworks used in this project, 
as defined in your configuration files.

FRONTEND DEPENDENCIES (package.json)
------------------------------------
These are installed via 'npm install'.

A. UI Frameworks & Styling:
   - bootstrap (^5.3.8): Core CSS framework for layout and components.
   - tailwindcss (^4.1.17): Utility-first CSS framework.
   - @popperjs/core (^2.11.8): Positioning engine used for tooltips/popovers.
   - autoprefixer (^10.4.22): Parses CSS and adds vendor prefixes.
   - postcss (^8.5.6): Tool for transforming CSS with JavaScript.

B. JavaScript Framework & Build Tools:
   - vue (^3.5.24): The progressive JavaScript framework.
   - vite (^7.0.7): Next-generation frontend tooling.
   - @vitejs/plugin-vue (^6.0.1): Vue 3 support for Vite.
   - laravel-vite-plugin (^2.0.0): Vite plugin for Laravel integration.
   - concurrently (^9.0.1): Run multiple commands (like serve & dev) concurrently.

C. Functional Libraries (Charts, Calendars, HTTP):
   - chart.js (^4.5.1): JavaScript charting library.
   - axios (^1.13.2): Promise-based HTTP client for API requests.
   - fullcalendar (^6.1.19): Main calendar library.
   - @fullcalendar/core (^6.1.19): Core functionalities for the calendar.
   - @fullcalendar/daygrid (^6.1.19): Month view for the calendar.
   - @fullcalendar/timegrid (^6.1.19): Week and Day view.
   - @fullcalendar/list (^6.1.19): List view.
   - @fullcalendar/interaction (^6.1.19): Drag-and-drop & resizing.
   - @fullcalendar/vue3 (^6.1.19): Vue component wrapper for FullCalendar.

BACKEND DEPENDENCIES (composer.json)
------------------------------------
These are installed via 'composer install'.

A. Core Framework:
   - php (^8.2): Server-side scripting language.
   - laravel/framework (^12.0): The web application framework.
   - laravel/tinker (^2.10.1): Interactive REPL for the Laravel framework.

B. Development & Testing Tools:
   - fakerphp/faker (^1.23): Generates fake data for testing.
   - mockery/mockery (^1.6): Mock object framework for testing.
   - phpunit/phpunit (^11.5.3): The PHP testing framework.
   - laravel/pint (^1.24): PHP code style fixer.
   - laravel/sail (^1.41): Docker environment for Laravel.
   - laravel/pail (^1.2.2): Tail application logs.
   - nunomaduro/collision (^8.6): Error handling framework.
