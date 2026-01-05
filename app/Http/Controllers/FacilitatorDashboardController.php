<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\Cesa;
use Carbon\Carbon;
use App\Models\CreatedEvent;
use App\Models\Tournament;
use App\Models\Facilitator;

use App\Models\Team;
use App\Models\Game;
use App\Models\Progress;
use App\Models\Category;
use App\Http\Controllers\SingleEliminationController;
use App\Http\Controllers\DoubleEliminationController;
use App\Http\Controllers\RoundRobinController;
use Illuminate\Support\Facades\Storage;


class FacilitatorDashboardController extends Controller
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

    public function updateGame(Request $request, Tournament $tournament)
    {
        $request->validate([    
            'game_id' => 'required|exists:games,id',
            'team1_score' => 'required|integer|min:0',
            'team2_score' => 'required|integer|min:0',
            'signature' => 'required',
        ]);

        $game = Game::findOrFail($request->game_id);
        $game->team1_score = $request->team1_score;
        $game->team2_score = $request->team2_score;

        if ($game->team1_score > $game->team2_score) {
            $game->winner_id = $game->team1_id;
        } elseif ($game->team2_score > $game->team1_score) {
            $game->winner_id = $game->team2_id;
        } else {
            // Handle ties if necessary
            return redirect()->back()->with('error', 'Scores cannot be tied. Please enter different scores.');
        }

        // Decode the Base64 image
        $signatureData = $request->input('signature');
        $signatureData = str_replace('data:image/png;base64,', '', $signatureData);
        $signatureData = str_replace(' ', '+', $signatureData);
        $signatureImage = base64_decode($signatureData);
        // Define a file name and path
        $fileName = 'signatures/' . uniqid() . '.png';
        // Store the image in the public disk
        Storage::disk('public')->put($fileName, $signatureImage);
    
        $game->signature = $fileName; // Ensure your 'schedules' table has a `signature` column

        $game->save();

        if ($tournament->type === 'single_elimination') {
            app(SingleEliminationController::class)->advanceWinner($tournament, $game);
        } elseif ($tournament->type === 'double_elimination') {

          // Count teams based on the tournament's division
        $teamsCount = Team::where('division', $tournament->division)
            ->whereHas('cesa', function ($query) {
                $query->whereIn('status', [1, 2]);
            })
            ->count();

            if ($teamsCount == 6) {
                app(DoubleEliminationController11::class)->advanceWinner($tournament, $game);
            } else {
                app(DoubleEliminationController::class)->advanceWinner($tournament, $game);
            }
        } elseif ($tournament->type === 'round_robin') {
            app(RoundRobinController::class)->advanceWinner($tournament, $game);
        }

        return redirect()->back()->with('success', 'Game score updated successfully.');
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
        $tournament = Tournament::with(['games'])->findOrFail($id);

        $games = $tournament->games()->orderBy('round')->orderBy('game_number')->get();
        $progress = $tournament->progress()->with('team')->get();
        $games = $games->map(function($item) {
            $item->formatted_start_time = Carbon::parse($item->start_time)->format('g:i A');
            $item->formatted_end_time = Carbon::parse($item->end_time)->format('g:i A');
            return $item;
        });
        $totalGames = $games->count();
        $completedGames = $games->whereNotNull('winner_id')->count();
        $progressPercentage = $totalGames > 0 ? ($completedGames / $totalGames) * 100 : 0;
        $isComplete = $progressPercentage == 100;

        $winner = null;
        if ($isComplete) {
            $lastGame = $games->last(); 
            $winner = $lastGame ? $lastGame->winner : null;
        }
        // Format the start and end times for each schedule
        $tournament->games = $tournament->games->map(function($item) {
            // Format the start time
            $item->formatted_start_time = Carbon::parse($item->start_time)->format('g:i A');
            // Format the end time
            $item->formatted_end_time = Carbon::parse($item->end_time)->format('g:i A');
            return $item;
        }); 
        $facilitator = Auth::guard('facilitator')->user();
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


        
        $activeCesa = Cesa::where('status', '2')->first();
        return view('facilitator.show',compact('activeCesa','games', 'tournament','progress', 'progressPercentage', 'isComplete', 'winner','notifications')); 
    } 
 
    public function showSched() 
    {
        $facilitator = Auth::guard('facilitator')->user();
        $created = CreatedEvent::where('id', $facilitator->created_event_id)
        ->whereHas('cesa', function ($query) {
            $query->where('status', 2);
        })
        ->with(['tournaments.games', 'getEvent'])
        ->first();

        if (!$created) {
            // Redirect or show an error if there’s no associated CreatedEvent
            return redirect()->back()->with('error', 'No event associated with this facilitator.');
        }
    
        $activeCesa = Cesa::where('status', '2')->first();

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

        
        return view('facilitator.index', compact('facilitator', 'created', 'activeCesa', 'notifications'));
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

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'newpassword' => 'required',
        ]);

        $facilitator = Facilitator::findOrFail($id); // Use Team model, as you're working with teams
        if ($request->filled('newpassword')) {
            $facilitator->password = bcrypt($request->input('newpassword'));
        }
        
        $facilitator->save();

        return redirect()->back()->with('success-edit', 'User has been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
