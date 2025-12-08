<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Rooms;
use App\Models\Schedule;
use App\Models\Appliance;

class AutoApplianceControl extends Command
{
    protected $signature = 'appliance:automate';
    protected $description = 'Enforce appliance state based on schedule';

    public function handle()
    {
        // 1. Get "Now"
        $now = Carbon::now();
        $currentDayName = $now->format('D'); // 'Mon', 'Tue', etc.
        $currentTime = $now->format('H:i:s');

        $this->info("Running Automation for Day: $currentDayName at $currentTime");

        // 2. Loop through every Room to check its status
        $rooms = Rooms::all();

        foreach ($rooms as $room) {
            // QUERY: Is there a schedule for this room RIGHT NOW?
            $isScheduled = Schedule::where('room_ID', $room->room_ID)
                ->whereJsonContains('days_of_week', $currentDayName)
                ->where('start_time', '<=', $currentTime)
                ->where('end_time', '>=', $currentTime)
                ->exists();

            // 3. Enforce the State
            if ($isScheduled) {
                // SCHEDULE FOUND -> TURN ON
                // Only update if it's currently OFF (to save database queries)
                Appliance::where('room_ID', $room->room_ID)
                         ->where('status', 'OFF') 
                         ->update(['status' => 'ON']);
                
                // Optional: Log it for your simulation
                // $this->info("Room {$room->name} -> Switched ON");

            } else {
                // NO SCHEDULE -> TURN OFF
                Appliance::where('room_ID', $room->room_ID)
                         ->where('status', 'ON')
                         ->update(['status' => 'OFF']);
                         
                // $this->info("Room {$room->name} -> Switched OFF");
            }
        }
        
        $this->info("Automation Check Complete.");
    }
}