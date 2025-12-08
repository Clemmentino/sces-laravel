<?php

namespace App\Http\Controllers;

use App\Http\Resources\CalendarResource;
use App\Models\Building;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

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
            'semester_start' => 'required|date',
            'semester_end' => 'required|date|after:semester_start',
        ]);
        $exclusiveEndDate = \Carbon\Carbon::parse($request->semester_end)->addDay();
        Schedule::create([
            'room_ID' => $request->room_ID,
            'course_Code' => $request->course_code,
            'instructor_Name' => $request->instructor,
            'days_of_week' => $request->days_of_week,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'semester_start' => $request->semester_start,
            'semester_end' => $exclusiveEndDate,
        ]);

        return redirect()->back()->with('success', 'Schedule created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule)
    {
        Log::info('--- Schedule Update Request ---');
        Log::info('Request Data: ', $request->all());
        Log::info('Model Found: ', ['id' => $schedule->schedule_ID, 'exists' => $schedule->exists]);

        $validatedData = $request->validate([
            'course_code' => 'required|string|max:255',
            'instructor' => 'required|string|max:255',
            'room_ID' => 'required|exists:rooms,room_ID',
            'days_of_week' => 'required|array',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',

        ]);

        $schedule->update([
            'course_Code' => $validatedData['course_code'],
            'instructor_Name' => $validatedData['instructor'],
            'room_ID' => $validatedData['room_ID'],
            'days_of_week' => $validatedData['days_of_week'],
            'start_time' => $validatedData['start_time'],
            'end_time' => $validatedData['end_time'],

        ]);
        
        Log::info('Update Complete.');

        return response()->json(['message' => 'Schedule updated successfully.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule)
    {
        Log::info('--- Schedule Delete Request ---');
        Log::info('Model Found: ', ['id' => $schedule->schedule_ID, 'exists' => $schedule->exists]);

        $schedule->delete();
        Log::info('Delete Complete.');

        return response()->json(['message' => 'Schedule deleted successfully.']);
    }
}
