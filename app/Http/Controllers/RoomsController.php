<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Rooms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

use Illuminate\Support\Facades\Log;

class RoomsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to create users.');
        }

        $building = Building::findOrFail($request->buildingID);

        if ($request->addRoomFloor > $building->total_Floors) {
            return redirect()->back()->with('error', 'The floor number cannot exceed the total number of floors in the building.');
        }
        
        
        $roomCount = Rooms::where('building_ID', $request->buildingID)->count();

        if ($roomCount >= $building->total_Rooms) {
            return redirect()->back()->with('error', 'The room limit for this building has been reached.');
        }

        $request->validate([
            'buildingID' => 'required',
            'addRoomName' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rooms', 'room_Name')->where(function ($query) use ($request) {
                    return $query->where('building_ID', $request->buildingID);
                }),
            ],
            'addRoomNumber'=>'required|integer',
            'addRoomFloor'=>'required|integer',
        ]);
        Rooms::create([
            'building_ID' => $request->buildingID,
            'room_Name'=>$request->addRoomName,
            'room_Num'=>$request->addRoomNumber,
            'floor'=>$request->addRoomFloor,
        ]);

        // 3. Redirect back with success
        return redirect()->back()->with('success', 'Room registered successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $buildingID, $buildingName)
    {
        $query = Rooms::where('building_ID', $buildingID);

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('room_ID', 'like', "%{$search}%")
                  ->orWhere('room_Name', 'like', "%{$search}%");
            });
        }

        $rooms = $query->paginate(10);
        $selectedBID = $buildingID;
        $selectedName = $buildingName;

        return view('rooms', [
            'rooms' => $rooms,
            'buildingID' => $selectedBID,
            'buildingName' => $selectedName,
            'search' => $request->input('search')
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rooms $rooms)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Rooms $room)
    {
        // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to update rooms.');
        }

        $building = Building::findOrFail($room->building_ID);

        if ($request->editFloor > $building->total_Floors) {
            return redirect()->back()->with('error', 'The floor number cannot exceed the total number of floors in the building.');
        }
        
        $request->validate([
            'editRoomName' => [
                'required',
                'string',
                'max:255',
                Rule::unique('rooms', 'room_Name')->ignore($room->room_ID, 'room_ID')->where(function ($query) use ($room) {
                    return $query->where('building_ID', $room->building_ID);
                }),
            ],
            'editRoomNum'=>'required|integer',
            'editFloor'=>'required|integer',
        ]);
        $room->update([
            'room_Name' => $request->editRoomName,
            'room_Num' => $request->editRoomNum,
            'floor' => $request->editFloor,
        ]);

        // 3. Redirect back with success
        return redirect()->back()->with('success', 'Room updated successfully!');
    }

    public function getRoomsByBuilding($buildingId)
    {
        $rooms = Rooms::where('building_ID', $buildingId)->get();
        return response()->json($rooms);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($room)
    {
        // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to delete rooms.');
        }
        Rooms::destroy($room);

        // 3. Redirect back with success
        return redirect()->back()->with('success', 'Room deleted successfully!');
    }
}
