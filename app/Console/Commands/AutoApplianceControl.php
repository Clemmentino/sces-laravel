<?php

namespace App\Console\Commands;

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Rooms;
use App\Models\Schedule;
use App\Models\Appliance;

class AutoApplianceControl extends Command
{
    // The name you will call in the terminal
    protected $signature = 'appliance:automate';
    protected $description = 'Checks schedules and toggles appliances automatically';

    public function handle()
    {
        $now = Carbon::now();
        $currentDay = $now->dayOfWeekIso; 
        $currentTime = $now->format('H:i:s');

        // Get all Rooms
        $rooms = Rooms::all();

        foreach ($rooms as $room) {
            // Check if there is a class inside this room RIGHT NOW
            $hasActiveClassName = Schedule::where('room_id', $room->id)
                ->where('days_of_week', $currentDay)
                ->where('start_time', '<=', $currentTime)
                ->where('end_time', '>=', $currentTime)
                ->exists();

            if ($hasActiveClassName) {
                // SCENARIO: CLASS IS ONGOING -> TURN ON
                // optimization: Only run query if currently OFF to save DB resources
                Appliance::where('room_id', $room->id)
                         ->where('automation_enabled', true) // Respect manual overrides
                         ->where('status', 'OFF')
                         ->update(['status' => 'ON']);
                         
                $this->info("Room {$room->name}: Powered ON (Class in session)");

            } else {
                // SCENARIO: ROOM IS EMPTY -> TURN OFF
                Appliance::where('room_id', $room->id)
                         ->where('automation_enabled', true)
                         ->where('status', 'ON')
                         ->update(['status' => 'OFF']);
                         
                $this->info("Room {$room->name}: Powered OFF (No class)");
            }
        }
    }
}