<?php

namespace App\Http\Controllers;

use App\Models\Rooms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        if (Auth::user()->roleRelation->role !== 'Super Admin' && Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to create users.');
        }
        $request->validate([
            'buildingID' => 'required',
            'addRoomName' => 'required|string|max:255',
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
    public function update(Request $request, $roomID)
    {
        // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Super Admin' && Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to update rooms.');
        }
        $request->validate([
            'editRoomName' => 'required|string|max:255',
            'editRoomNum'=>'required|integer',
            'editFloor'=>'required|integer',
        ]);
        $room = Rooms::find($roomID);
        $room->room_Name = $request->editRoomName;
        $room->room_Num = $request->editRoomNum;
        $room->floor = $request->editFloor;
        $room->save();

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
    public function destroy($roomID)
    {
        // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Super Admin') {
            return redirect()->back()->with('error', 'You are not authorized to delete rooms.');
        }
        $room = Rooms::find($roomID);
        $room->delete();

        // 3. Redirect back with success
        return redirect()->back()->with('success', 'Room deleted successfully!');
    }
}
