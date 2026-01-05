<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Schedule;
use App\Models\CreatedEvent;
use App\Models\Cesa;
use App\Models\Game;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() 
    {
        $schedules = Schedule::whereHas('game.createdEvent.cesa', function ($query) {
            $query->whereIn('status', [1, 2]);
        })->get();
    
        $schedules = $schedules->map(function($item) {
            $item->formatted_start_time = Carbon::parse($item->start_time)->format('g:i A');
            $item->formatted_end_time = Carbon::parse($item->end_time)->format('g:i A');
            return $item;
        });

        $activeCesa = Cesa::where('status', '2')->first();

        return view('sport_executive.schedule',compact('schedules','activeCesa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }
    public function assign(Request $request)
    {
        $schedule = Schedule::find($request->input('schedule_id'));
        $request->validate([
            'date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
        ]);
        
        $validatedData = $request->validate([
            'date' => 'nullable|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
        ]);

        $isValidSchedule = $this->validateScheduleTime(
            $schedule,
            $validatedData['date'],
            $validatedData['start_time'],
            $validatedData['end_time']
        );
    
        if (!$isValidSchedule) {
            return back()->withErrors(['error' => 'There is a scheduling conflict with the facilitator or venue.']);
        }

       
        $schedule->date = $validatedData['date'];
        $schedule->start_time = $validatedData['start_time'];
        $schedule->end_time = $validatedData['end_time'];
        $schedule->status = 1; 
        $schedule->save();

        return redirect()->back()->with('success', 'Schedule assigned successfully.');
    }

  public function validateScheduleTime($schedule, $new_date, $new_start_time, $new_end_time)
{
    // Get the current schedule being updated
    $currentSchedule = $schedule;


    // If any of the new fields are null, skip the check
    if (is_null($new_date) || is_null($new_start_time) || is_null($new_end_time)) {
        return true; // No conflict check for null values
    }

    // Get the related CreatedEvent (via Game)
    $createdEvent = $currentSchedule->game->createdEvent;

    // Get the facilitator and venue IDs
    $facilitator_id = $createdEvent->facilitator_student_id;
    $venue_id = $createdEvent->venue_id;

    // Query for existing schedules with the same date that conflict
    $conflictingSchedules = Schedule::where('id', '!=', $schedule) // Exclude current schedule
        ->whereHas('game.createdEvent', function($query) use ($facilitator_id, $venue_id) {
            $query->where('facilitator_student_id', $facilitator_id)
                  ->orWhere('venue_id', $venue_id); // Match same facilitator or venue
        })
        ->where('date', $new_date)
        ->where(function ($query) use ($new_start_time, $new_end_time) {
            $query->where(function ($q) use ($new_start_time, $new_end_time) {
                // Check for overlapping time ranges
                $q->where('start_time', '<', $new_end_time)
                  ->where('end_time', '>', $new_start_time);
            });
        })
        ->exists(); // True if conflicting schedule found

    return !$conflictingSchedules; // Return true if no conflict, false if there's a conflict
}

   

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
