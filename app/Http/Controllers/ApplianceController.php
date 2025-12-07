<?php

namespace App\Http\Controllers;

use App\Models\Appliance;
use App\Models\ApplianceUsageLog;
use App\Models\Building;
use App\Models\Rooms;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplianceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Building::query();

        if ($request->has('search') && $request->input('search') != '') {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('building_Name', 'like', "%{$search}%")
                    ->orWhereHas('rooms', function ($roomQuery) use ($search) {
                        $roomQuery->where('room_Name', 'like', "%{$search}%")
                            ->orWhereHas('appliances', function ($applianceQuery) use ($search) {
                                $applianceQuery->where('model', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $buildings = $query->with('rooms.appliances')->get();

        return view('control', [
            'buildings' => $buildings,
            'search' => $request->input('search'),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to create appliances.');
        }

        $request->validate([
            'room_ID' => 'required|exists:rooms,room_ID',
            'model' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'rated_watt' => 'required|numeric',
        ]);

        Appliance::create([
            'room_ID' => $request->room_ID,
            'model' => $request->model,
            'category' => $request->category,
            'rated_watt' => $request->rated_watt,
            'status' => 'OFF',
        ]);

        return redirect()->back()->with('success', 'Appliance created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $buildingID, $buildingName)
    {
        $building = Building::findOrFail($buildingID);
        $buildings = Building::all();
        $roomsQuery = $building->rooms()->with('appliances');

        if ($request->has('search') && $request->input('search') != '') {
            $search = $request->input('search');
            $roomsQuery->where(function ($q) use ($search) {
                $q->where('room_Name', 'like', "%{$search}%")
                    ->orWhere('room_Num', 'like', "%{$search}%");
            });
        }

        $rooms = $roomsQuery->get();

        return view('roomAppliances', [
            'building' => $building,
            'rooms' => $rooms,
            'buildingID' => $buildingID,
            'buildingName' => $buildingName,
            'search' => $request->input('search'),
            'buildings' => $buildings,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appliance $appliance)
    {
        //
    }

    // Gets appliances by room ID
    public function getAppliancesByRoom($roomID)
    {
        $appliances = Appliance::where('room_ID', $roomID)->get();

        return response()->json($appliances);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appliance $appliance)
    {
        if (Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to update appliances.');
        }

        $request->validate([
            'model' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'rated_watt' => 'required|numeric',
        ]);

        $appliance->update([
            'model' => $request->model,
            'category' => $request->category,
            'rated_watt' => $request->rated_watt,
        ]);

        return redirect()->back()->with('success', 'Appliance updated successfully!');
    }

    public function getRoomsByBuilding($buildingId)
    {
        $rooms = Rooms::where('building_ID', $buildingId)->get();

        return response()->json($rooms);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function toggle(Request $request, Appliance $appliance)
    {
        if (Auth::user()->roleRelation->role !== 'Admin' && Auth::user()->roleRelation->role !== 'Staff') {
            return redirect()->back()->with('error', 'You are not authorized to toggle appliances.');
        }

        // Toggle the appliance status
        $newStatus = $request->input('status') ? 'ON' : 'OFF';

        if ($newStatus === 'ON') {
            $appliance->status = 'ON';
            $appliance->last_turned_on_at = Carbon::now();
        } else {
            $appliance->status = 'OFF';

            if ($appliance->last_turned_on_at) {
                $startTime = $appliance->last_turned_on_at;
                $endTime = Carbon::now();

                // Calculate duration in hours
                $durationInSeconds = abs($endTime->diffInSeconds($startTime));
                $durationInHours = $durationInSeconds / 3600;

                // Energy calculation by energy consumed in watt-hours
                $energyConsumed = $appliance->rated_watt * $durationInHours;

                // Save the log to database
                ApplianceUsageLog::create([
                    'appliance_ID' => $appliance->appliance_ID,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'duration' => $durationInSeconds,
                    'energy_consumed_wh' => $energyConsumed,

                    // model snapshot
                    'snapshot_appliance_Model' => $appliance->model,
                ]);

            }
            // Restart the start time
            $appliance->last_turned_on_at = null;
        }
        $appliance->save();

        return response()->json([
            'success' => true,
            'new_status' => $appliance->status,
        ]);

    }

    public function destroy(Appliance $appliance)
    {
        if (Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to delete appliances.');
        }

        $appliance->delete();

        return redirect()->back()->with('success', 'Appliance deleted successfully!');
    }
}
