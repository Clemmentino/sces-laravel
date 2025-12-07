<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\CalendarResource;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buildings = Building::all();
        return view('schedule', [
            'buildings' => $buildings,
        ]);
    }

    public function getEvents(Request $request)
    {
        $schedules = Schedule::with('room')->get();
        return response()->json(CalendarResource::collection($schedules));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_ID' => 'required|exists:rooms,room_ID',
            'course_code' => 'required|string|max:255',
            'instructor' => 'required|string|max:255',
            'days_of_week' => 'required|array',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        Schedule::create([
            'room_ID' => $request->room_ID,
            'course_Code' => $request->course_code,
            'instructor_Name' => $request->instructor,
            'days_of_week' => $request->days_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return redirect()->back()->with('success', 'Schedule created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule)
    {
        //
    }
}
