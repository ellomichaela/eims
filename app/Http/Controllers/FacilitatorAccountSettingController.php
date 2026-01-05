<?php

namespace App\Http\Controllers;
use App\Models\CreatedEvent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FacilitatorAccountSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $facilitator = Auth::guard('facilitator')->user();
        $studentInfo = $facilitator->student;
        $created = CreatedEvent::where('id', $facilitator->created_event_id)
        ->whereHas('cesa', function ($query) {
            $query->where('status', 2);
        })
        ->with(['tournaments.games', 'getEvent'])
        ->first();
         $notifications = [];

          foreach ($created->tournaments as $tournament) {
            foreach ($tournament->games as $game) {
                $hasSchedule = $game->start_time && $game->end_time;
                $isRecentlyUpdated = $game->updated_at->greaterThanOrEqualTo(now()->subDay());
                $isPastStart = Carbon::parse($game->start_time)->isPast();
                $hasResult = !is_null($game->winner_id);

                // ✅ NEWLY SCHEDULED GAME (within 24 hours and not yet done)
                if ($hasSchedule && $isRecentlyUpdated && !$hasResult) {
                    $notifications[] = [
                        'type' => 'info',
                        'title' => 'New Schedule',
                        'message' => 'A new game in "' . $tournament->createdEvent->getEvent->name . ' ' . $tournament->division . ' ' . $tournament->category . ' ' . $tournament->type . '" was scheduled.',
                        'time' => $game->updated_at->diffForHumans(),
                        'tournament_id' => $tournament->id,
                    ];
                }

                // ⚠️ DELAYED GAME (already past start but no result yet)
                if ($hasSchedule && $isPastStart && !$hasResult) {
                    $notifications[] = [
                        'type' => 'warning',
                        'title' => 'Delayed Game',
                        'message' => 'A game in "' . $tournament->createdEvent->getEvent->name . ' ' . $tournament->division . ' ' . $tournament->category . ' ' . $tournament->type . '" is delayed.',
                        'time' => Carbon::parse($game->start_time)->diffForHumans(),
                        'tournament_id' => $tournament->id,
                    ];
                }
            }
        }

        return view('facilitator.account-setting',compact('studentInfo', 'notifications'));
        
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
        //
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
