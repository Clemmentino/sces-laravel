<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Appliance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ApplianceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $allBuildings = Building::all();
        $allappliances =Appliance::get('room_ID',);



        return view('control',[
            'buildings' => $allBuildings,
            'appliances' => $allappliances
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
        if (Auth::user()->roleRelation->role !== 'Super Admin' && Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to create appliances.');
        }

        $request->validate([
            'room_ID' => 'required|exists:rooms,room_ID',
            'appliance' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'rated_watt' => 'required|numeric',
        ]);

        Appliance::create([
            'room_ID' => $request->room_ID,
            'appliance' => $request->appliance,
            'category' => $request->category,
            'rated_watt' => $request->rated_watt,
            'status' => 'Active',
        ]);

        return redirect()->route('control.index')->with('success', 'Appliance created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Appliance $appliance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appliance $appliance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appliance $appliance)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appliance $appliance)
    {
        //
    }
}
