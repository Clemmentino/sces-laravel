<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rooms;
use App\Models\Report;
use App\Models\Building;
use App\Models\Appliance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Report::query();

        if ($request->has('search') && $request->input('search') != '') {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('reportID', 'like', "%{$search}%")
                    ->orWhere('issue_Title', 'like', "%{$search}%")
                    ->orWhere('user_Name', 'like', "%{$search}%")
                    ->orWhere('appliance_Model', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        $reports = $query->paginate(10);
        $buildings = Building::all();
        $count = Report::count();
        $resolve = Report::query()->where('status', 'Resolved')->get();
        $resolveCount = $resolve->count();
        $unresolve = Report::query()->where('status', 'Unresolved')->get();
        $unresolveCount = $unresolve->count();
        
        return view('reports', [
            'buildings' => $buildings,
            'reports' => $reports,
            'reportCount' => $count,
            'resolveCount' => $resolveCount,
            'unresolveCount' => $unresolveCount,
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
        // if(Auth::user()->roleRelation->role !== 'Admin' || Auth::user()->roleRelation->role !== 'Staff'){
        //     return redirect()->back()->with('error', 'You are not authorized to create reports.');
        // }

        $user = Auth::user();
        $building = Building::find($request->building_ID);
        $room = Rooms::find($request->room_ID);
        $appliance = Appliance::find($request->appliance_ID);

        $existingReport = Report::where('appliance_ID', $appliance->appliance_ID)
        ->where('room_ID', $room->room_ID)
        ->where('status', 'Unresolved')
        ->first();

        if ($existingReport) {
            return redirect()->back()->with('error', 'An unresolved report for this appliance in this room already exists.');
        }

        $request->validate([
            // 'user_ID' => 'required|exists:users,id',
            'issue_Title' => 'required|string|max:255',
            // 'room_ID' => 'required|exists:rooms,room_ID',
            // 'appliance_ID' => 'required|string',
            'issue_Description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);
        $path = null;
        if($request->hasFile('image')){
            $path = $request->file('image')->store('reports','public');
        }
        Report::create([
            'user_ID' => $user->id,
            'issue_Title' => $request->issue_Title,
            'issue_Description' => $request->issue_Description,
            'appliance_ID' => $appliance->appliance_ID,
            'appliance_Category' => $appliance->category,
            'room_ID' => $room->room_ID,
            'image_path' => $path,
            'status' => 'Unresolved',

            //snapshots
            'building_Name' => $building->building_Name,
            'floor' => $room->floor,
            'room_Name' => $room->room_Name,
            'appliance_Model' => $appliance->model,
            'user_Name' => $user->first_name . ' ' . $user->last_name,
        ]);
        return redirect()->back()->with('success', 'Report created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report)
    {
        $request->validate([
            'status' => 'required|string'
        ]);
        
        $report->update([
            'status' => $request->status
        ]);
        // 3. Redirect back with success
        return redirect()->back()->with('success', 'Building updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($report)
    {
         // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to delete reports.');
        }
        Report::destroy($report);

        // 3. Redirect back with success
        return redirect()->back()->with('success', 'Report deleted successfully!');
    }
}
