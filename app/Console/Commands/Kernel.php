<?php

use Illuminate\Console\Scheduling\Schedule;
use App\Console\Commands\AutoApplianceControl;

function schedule(Schedule $schedule)
{
    // Run the logic every minute
    $schedule->command('power:automate')->everyMinute();
}