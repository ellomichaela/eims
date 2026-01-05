<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cesa;
use App\Models\CreatedEvent;
use App\Models\Student;
use App\Models\Facilitator;
use App\Models\Team;
use Illuminate\Database\QueryException;

class CreatedEventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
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
        $validatedData = $request->validate([
            'fk_event_id' => 'required|array',
            'fk_event_id.*' => 'exists:events,id',
        ]);

        // Fetch the active CESA
        $activeCesa = Cesa::whereIn('status', ['1', '2'])->first();

        if (!$activeCesa) {
            return redirect()->back()->with('error', 'No active CESA found.');
        }

        foreach ($validatedData['fk_event_id'] as $eventId) {
            // Check if the event already exists for the active CESA
            $existingEvent = CreatedEvent::where('event_id', $eventId)
                ->where('cesa_id', $activeCesa->id)
                ->first();

            if (!$existingEvent) {
                // If it doesn't exist, create a new record
                CreatedEvent::create([
                    'event_id' => $eventId,
                    'cesa_id' => $activeCesa->id,
                ]);
            }
        }

        return redirect()->back()->with('success-added-event', 'Events added successfully.');
    }


    public function searchFacilitators(Request $request)
    {
        $search = $request->input('query');

        // Get active CESA IDs (1 and 2)
        $activeCesaIds = Cesa::whereIn('status', [1, 2])->pluck('id');


        if ($activeCesaIds->isNotEmpty()) {
            // Active CESA exists, so do not exclude team leaders
            $facilitators = Student::where('name', 'LIKE', "%{$search}%")
                ->get(['id', 'name','grade_level']);
        } else {
            // No active CESA, exclude team leaders
            $teamLeaderIds = Team::whereNotNull('team_leader_student_id')
                ->pluck('team_leader_student_id')
                ->toArray();

            $facilitators = Student::where('name', 'LIKE', "%{$search}%")
                ->whereNotIn('id', $teamLeaderIds)
                ->get(['id', 'name', 'grade_level']);
        }
        return response()->json($facilitators);
    }

    // public function assignFacilitator(Request $request) 
    // {
    //     $request->validate([
    //         'facilitator_id' => 'nullable|exists:students,id',
    //         'event_id' => 'required|exists:created_events,id', // Ensure event_id is required and valid
    //     ]);

    //     $event_id = $request->input('event_id');

    //     // Retrieve the created event by its ID
    //     $createdEvent = CreatedEvent::find($event_id);

    //     // Update the created event with facilitator
    //     if ($createdEvent) {
    //         // Update facilitator only if it is provided
    //         if ($request->filled('facilitator_id')) {
    //             $createdEvent->facilitator_student_id = $request->facilitator_id;
                
    //         } else {
    //             return redirect()->back()->withErrors('Facilitator ID is required. Please click and select a name from the pop-up. If no names appear, it means the name is already assigned as a team leader, or you have not yet added or imported the student. You can add students in the students sidebar.');
    //         }

    //         $createdEvent->save(); // Save changes

    //         // Check if email already exists before creating
    //         $existingFacilitator = Facilitator::where('email', $request->get('facilitator_email'))->first();

    //         // Create facilitator record if facilitator_id is provided
    //         if ($request->filled('facilitator_id')) {
    //             $data = new Facilitator([
    //                 'student_id' => $request->get('facilitator_id'),
    //                 'email' => $request->get('facilitator_email'),
    //                 'password' => bcrypt('Pa$$w0rd!'),
    //                 'created_event_id' => $event_id,
    //             ]);

    //             $data->save();
    //         }else if ($existingFacilitator) {
    //             return redirect()->back()->withErrors('This email is already assigned to another facilitator.');
    //         }

    //         return redirect()->back()->with('success-assign-facilitator', 'Event details updated successfully.');
    //     }

    //     return redirect()->back()->with('error','Event not found or other error occurred.');
    // }

    public function assignFacilitator(Request $request) 
    {
        $request->validate([
            'facilitator_id' => 'nullable|exists:students,id',
            'event_id' => 'required|exists:created_events,id',
            'facilitator_email' => 'required|email', // Ensure email is present and valid
        ]);

        $event_id = $request->input('event_id');

        $createdEvent = CreatedEvent::find($event_id);

        if ($createdEvent) {
            if (!$request->filled('facilitator_id')) {
                return redirect()->back()->withErrors('Facilitator ID is required. Please click and select a name from the pop-up. If no names appear, it means the name is already assigned as a team leader, or you have not yet added or imported the student. You can add students in the students sidebar.');
            }

            // Check if email already exists for a **different** facilitator (not for this event)
            $existingFacilitator = Facilitator::where('email', $request->get('facilitator_email'))
                ->where('created_event_id', '!=', $event_id)
                ->first();

            if ($existingFacilitator) {
                return redirect()->back()->withErrors('This email is already assigned to another facilitator.');
            }

            // Update the created event
            $createdEvent->facilitator_student_id = $request->facilitator_id;
            $createdEvent->save();

            // Check if facilitator record for this event already exists
            $facilitatorRecord = Facilitator::where('created_event_id', $event_id)->first();

            if ($facilitatorRecord) {
                // Update existing facilitator record
                $facilitatorRecord->student_id = $request->get('facilitator_id');
                $facilitatorRecord->email = $request->get('facilitator_email');
                $facilitatorRecord->password = bcrypt($request->get('facilitator_password'));
                $facilitatorRecord->save();
            } else {
                // Create new facilitator record
                $data = new Facilitator([
                    'student_id' => $request->get('facilitator_id'),
                    'email' => $request->get('facilitator_email'),
                    'password' => bcrypt($request->get('facilitator_password')),
                    'created_event_id' => $event_id,
                ]);

                $data->save();
            }

            return redirect()->back()->with('success-assign-facilitator', 'Facilitator updated successfully.');
        }

        return redirect()->back()->with('error', 'Event not found or other error occurred.');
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
       
        try {
       
            $createdEvent= CreatedEvent::find($id);
            $createdEvent->delete();
            return redirect()->back();
    
        } catch (QueryException $e) {
            // Check if the error code corresponds to a foreign key constraint violation
            if ($e->getCode() == '23000') {
                // Redirect back with an error message
                return redirect()->back()->with('error-deleting-event', 'Cannot delete this record because it is referenced by another record.');
            }
    
            // If it's another type of error, rethrow it
            throw $e;
        }
    }
}
