<?php

namespace App\Http\Controllers;

use App\Models\Rooms;
use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuildingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Building::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('building_ID', 'like', "%{$search}%")
                  ->orWhere('building_Name', 'like', "%{$search}%");
            });
        }

        $buildings = $query->orderBy('building_ID', 'asc')->paginate(5);
        $count = Building::all();

        return view('building', [
            'buildings' => $buildings,
            'buildingCount' => $count,
            'search' => $request->input('search') // Pass search query to the view
        ]);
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
            'addBuildingName' => 'required|string|max:255',
            'addBuildingFloors'=>'required|integer',
            'addBuildingRooms'=>'required|integer',
        ]);
        Building::create([
            'building_Name' => $request->addBuildingName,
            'total_Floors'=>$request->addBuildingFloors,
            'total_Rooms'=>$request->addBuildingRooms,
        ]);

        // 3. Redirect back with success
        return redirect()->back()->with('success', 'Building created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Building $building)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Building $building) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Building $building)
    {
        // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Super Admin' && Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to update users.');
        }

        $request->validate([
            'editBuildingName'=> 'required|string|max:255',
            'editBuildingFloors'=>'required|integer',
            'editBuildingRooms'=>'required|integer',
        ]);
        $building->update([
            'building_Name' =>$request->editBuildingName,
            'total_Floors'  =>$request->editBuildingFloors,
            'total_Rooms'   =>$request->editBuildingRooms,
        ]);
        // 3. Redirect back with success
        return redirect()->back()->with('success', 'Building updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $building)
    {
        // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Super Admin') {
            return redirect()->back()->with('error', 'You are not authorized to buildings.');
        }

        Building::destroy($building);

        return redirect()->back()->with('success', 'Building deleted successfully!');

    }
}
