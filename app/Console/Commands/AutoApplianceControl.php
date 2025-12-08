<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Rooms;
use App\Models\Schedule;
use App\Models\Appliance;
use App\Models\ApplianceUsageLog;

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

                    $appliancesToTurnOn = Appliance::where('room_ID', $room->room_ID)

                                                 ->where('status', 'OFF')

                                                 ->get();

    

                    foreach ($appliancesToTurnOn as $appliance) {

                        // Optional: Log it for your simulation

                        // $this->info("Room {$room->name} -> Appliance {$appliance->appliance_name} Switched ON");

    

                        // Create a new usage log

                        ApplianceUsageLog::create([

                            'appliance_ID' => $appliance->appliance_ID,

                            'start_time' => $now,

                            'end_time' => $now, // Or adjust as needed

                            'duration' => 0, // Or calculate based on your logic

                            'energy_consumed_wh' => 0, // Or calculate based on your logic

                            'snapshot_appliance_Model' => $appliance->model,

                        ]);

    

                        $appliance->update(['status' => 'ON']);

                    }

    

                } else {

                    // NO SCHEDULE -> TURN OFF

                    $appliancesToTurnOff = Appliance::where('room_ID', $room->room_ID)

                                                  ->where('status', 'ON')

                                                  ->get();

    

                    foreach ($appliancesToTurnOff as $appliance) {

                        // $this->info("Room {$room->name} -> Appliance {$appliance->appliance_name} Switched OFF");

    

                        // Find the latest usage log and update it

                        $usageLog = ApplianceUsageLog::where('appliance_ID', $appliance->appliance_ID)

                                                    ->latest('start_time')

                                                    ->first();

    

                        if ($usageLog) {

                            $startTime = Carbon::parse($usageLog->start_time);

                            $endTime = $now;

                            $duration = abs($endTime->diffInSeconds($startTime));

                            $energyConsumed = ($appliance->rated_watt * $duration) / 3600;

    

                            $usageLog->update([

                                'end_time' => $endTime,

                                'duration' => $duration,

                                'energy_consumed_wh' => $energyConsumed,

                            ]);

                        }

    

                        $appliance->update(['status' => 'OFF']);

                    }

                }

            }

            

            $this->info("Automation Check Complete.");

        }

    }

    