<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buildings = Building::all();
        $reports = Report::with(['user', 'building', 'room'])->get();
        $count = Report::count();

        return view('reports', [
            'buildings' => $buildings,
            'reports' => $reports,
            'reportCount' => $count,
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
        $request->validate([
            'user_ID' => 'required|exists:users,id',
            'issue_Title' => 'required|string|max:255',
            'category' => 'required|string',
            'applianceModel' => 'required|string',
            'issue_Description' => 'required|string',
            'room_ID' => 'required|exists:rooms,room_ID',
            'image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ]);
        $path = null;
        if($request->hasFile('image')){
            $path = $request->file('image')->store('reports','public');
        }
        Report::create([
            'user_ID' => $request->user_ID,
            'issue_Title' => $request->issue_Title,
            'issue_Description' => $request->issue_Description,
            'category' => $request->category,
            'model' => $request->applianceModel,
            'room_ID' => $request->room_ID,
            'image_path' => $path,
            'status' => 'Pending',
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        //
    }
}
