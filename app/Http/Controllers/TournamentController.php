<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Models\Team;
use App\Models\Game;
use App\Models\Progress;
use App\Models\Cesa;
use App\Models\CreatedEvent;
use App\Models\Category;
use App\Models\TeamPoint;
use App\Models\Venue;
use Illuminate\Http\Request;
use App\Http\Controllers\SingleEliminationController;
use App\Http\Controllers\DoubleEliminationController;
use App\Http\Controllers\DoubleEliminationController11;
use App\Http\Controllers\RoundRobinController;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TournamentController extends Controller
{
    public function index()
    {
        $tournaments = Tournament::whereHas('createdEvent.cesa', function($query) {
            $query->whereIn('status', [1, 2]);
        })
        ->with('progress')
        ->get();
      

        $activeCesa = Cesa::where('status', '2')->first();

        return view('sport_executive.index',compact('tournaments','activeCesa'));
    }

    public function create()
    {
        $activeCesa = Cesa::where('status', '2')->first();
        $events = CreatedEvent::with(['getEvent.category', 'getFacilitator'])
        ->whereHas('cesa', function ($query) {
            $query->where('status', 2);
        })
        ->get();

        $categories = Category::all();
        return view('sport_executive.create',compact('events','activeCesa','categories'));
    }

    // public function store(Request $request)
    // {
    //     $request->validate([ 
    //         'created_event_id' => 'required|string|max:255',
    //         'type' => 'required|in:single_elimination,double_elimination,round_robin',
    //         'division' => 'required|string|max:255',
    //         'category' => 'required|string|max:255',
    //         'status' => 'required|string|max:20',

    //     ]);

    //     // Check if the tournament already exists
    //         $existingTournament = Tournament::where('created_event_id', $request->input('created_event_id'))
    //         ->where('type', $request->input('type'))
    //         ->where('division', $request->input('division'))
    //         ->where('category', $request->input('category'))
    //         ->first();

    //     if ($existingTournament) {
    //         return redirect()->back()->withErrors(['error' => 'A tournament with the same event ID, type, division, and category already exists.']);
    //     }

    //     $tournament = Tournament::create($request->only(['created_event_id', 'type','created_event_id',
    //     'division','category','status']));
        
    //     $teams = Team::where('division', $request->input('division'))
    //     ->whereHas('cesa', function ($query) {
    //         $query->whereIn('status', [1, 2]);
    //     })
    //     ->get();

    //     foreach ($teams as $teamName) {
    //         Progress::create([
    //             'tournament_id' => $tournament->id,
    //             'team_id' => $teamName->id,
    //             'wins' => 0,
    //             'losses' => 0,
    //         ]);
    //     }

    //     $teamsCount = $teams->count(); 

    //     // Generate bracket immediately after creating the tournament
    //     $this->generateBracket($tournament, $teamsCount);

    //     return redirect()->route('tournaments.show', $tournament)->with('success', 'Tournament created and bracket generated successfully.');
    // }

    public function store(Request $request)
    {
        // Step 1: Validate input
        $request->validate([ 
            'created_event_id' => 'required|string|max:255',
            'type' => 'required|in:single_elimination,double_elimination,round_robin',
            'division' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'status' => 'required|string|max:20',
        ]);

        // Step 2: Check for existing tournament
        $existingTournament = Tournament::where('created_event_id', $request->input('created_event_id'))
            ->where('type', $request->input('type'))
            ->where('division', $request->input('division'))
            ->where('category', $request->input('category'))
            ->first();

        if ($existingTournament) {
            return redirect()->back()->withErrors(['error' => 'A tournament with the same event ID, type, division, and category already exists.']);
        }

        // Step 3: Fetch eligible teams
        $teams = Team::where('division', $request->input('division'))
            ->whereHas('cesa', function ($query) {
                $query->whereIn('status', [1, 2]);
            })
            ->get();

        $teamsCount = $teams->count();

        // ✅ Step 4: Only allow 4, 6, or 8 teams
        if (!in_array($teamsCount, [4, 6, 8])) {
            return redirect()->back()->withErrors(['error' => "Bracket generation only supports 4, 6, or 8 teams. Currently found: $teamsCount team(s)."]);
        }

        // Step 5: Proceed with saving if valid
        try {
            DB::beginTransaction();

            $tournament = Tournament::create($request->only([
                'created_event_id', 'type', 'division', 'category', 'status'
            ]));

            foreach ($teams as $team) {
                Progress::create([
                    'tournament_id' => $tournament->id,
                    'team_id' => $team->id,
                    'wins' => 0,
                    'losses' => 0,
                ]);
            }

            $this->generateBracket($tournament, $teamsCount);

            DB::commit();

            return redirect()->route('tournaments.show', $tournament)
                ->with('success', 'Tournament created and bracket generated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'An error occurred while creating the tournament.']);
        }
    }

    public function show(Tournament $tournament)
    {
        $games = $tournament->games()->orderBy('round')->orderBy('game_number')->get();
        $progress = $tournament->progress()->with('team')->get();

        $totalGames = $games->count();
        $completedGames = $games->whereNotNull('winner_id')->count();
        $progressPercentage = $totalGames > 0 ? ($completedGames / $totalGames) * 100 : 0;
        $isComplete = $progressPercentage == 100;

        $winner = null;
        if ($isComplete) {
            $lastGame = $games->last();
            $winner = $lastGame ? $lastGame->winner : null;
        }

        $games = $games->map(function($item) {
            $item->formatted_start_time = Carbon::parse($item->start_time)->format('g:i A');
            $item->formatted_end_time = Carbon::parse($item->end_time)->format('g:i A');
            return $item;
        });
        $venues = Venue::all();

        $activeCesa = Cesa::where('status', '2')->first();
        return view('sport_executive.show', compact('venues','tournament', 'games', 'progress', 'progressPercentage', 'isComplete', 'winner','activeCesa'));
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
            app(DoubleEliminationController::class)->advanceWinner($tournament, $game);
        } elseif ($tournament->type === 'round_robin') {
            app(RoundRobinController::class)->advanceWinner($tournament, $game);
        }

        return redirect()->route('tournaments.show', $tournament)->with('success', 'Game score updated successfully.');
    }

    // public function updateGameDouble6(Request $request, Tournament $tournament)
    // {
    //     $request->validate([
    //         'game_id' => 'required|exists:games,id',
    //         'team1_score' => 'required|integer|min:0',
    //         'team2_score' => 'required|integer|min:0',
    //     ]);

    //     $game = Game::findOrFail($request->game_id);
    //     $game->team1_score = $request->team1_score;
    //     $game->team2_score = $request->team2_score;

    //     if ($game->team1_score > $game->team2_score) {
    //         $game->winner_id = $game->team1_id;
    //     } elseif ($game->team2_score > $game->team1_score) {
    //         $game->winner_id = $game->team2_id;
    //     } else {
    //         // Handle ties if necessary
    //         return redirect()->back()->with('error', 'Scores cannot be tied. Please enter different scores.');
    //     }

    //     $game->save();

    //     if ($tournament->type === 'single_elimination') {
    //         app(DoubleEliminationController::class)->advanceWinner($tournament, $game);
    //     } elseif ($tournament->type === 'double_elimination') {
    //         app(DoubleEliminationController::class)->advanceWinner($tournament, $game);
    //     } elseif ($tournament->type === 'round_robin') {
    //         app(RoundRobinController::class)->advanceWinner($tournament, $game);
    //     }

    //     return redirect()->route('tournaments.show', $tournament)->with('success', 'Game score updated successfully.');
    // }

    public function scheduleGame(Request $request, Tournament $tournament)
    {
        $request->validate([
            'game_id' => 'required|exists:games,id',
            'date' => 'required|date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'venue' => 'required',
        ]);

        $game = Game::findOrFail($request->game_id);

        $validatedData = $request->validate([
            'date' => 'nullable|date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
            'venue' => 'nullable',
        ]);

        $conflictDetails = $this->validateScheduleTime(
            $game,
            $validatedData['date'],
            $validatedData['start_time'],
            $validatedData['end_time'],
            $validatedData['venue']
        );

        if ($conflictDetails) {
            return back()->withErrors([
                'error' => 'There is a scheduling conflict with the facilitator or venue: ' . $conflictDetails
            ]);
        }

        $game->date = $validatedData['date'];
        $game->start_time = $validatedData['start_time'];
        $game->end_time = $validatedData['end_time'];
        $game->venue_id = $validatedData['venue'];
        $game->save();

        return redirect()->route('tournaments.show', $tournament)->with('success-tournament', 'Tournament scheduled successfully.');
    }


    public function validateScheduleTime($game, $new_date, $new_start_time, $new_end_time, $new_venue)
    {
        // If any of the new fields are null, skip the check
        if (is_null($new_date) || is_null($new_start_time) || is_null($new_end_time) || is_null($new_venue)) {
            return null; // No conflict check for null values
        }
    
        // Get the related CreatedEvent (via Game)
        $createdEvent = $game->tournament->createdEvent;
    
        // Get the facilitator ID from the created event
        $facilitator_id = $createdEvent->facilitator_student_id;
    
        // Query for existing schedules with the same date and conflicting time ranges
        $conflictingSchedule = Game::where('id', '!=', $game->id) // Exclude current schedule
            ->where(function ($query) use ($facilitator_id, $new_venue, $new_date, $new_start_time, $new_end_time) {
                $query->whereHas('tournament.createdEvent', function ($query) use ($facilitator_id, $new_venue) {
                    $query->where('facilitator_student_id', $facilitator_id)
                          ->orWhere('venue_id', $new_venue); // Match same facilitator or venue
                })
                ->where('date', $new_date)
                ->where(function ($query) use ($new_start_time, $new_end_time) {
                    $query->where(function ($q) use ($new_start_time, $new_end_time) {
                        // Check for overlapping time ranges
                        $q->where('start_time', '<', $new_end_time)
                          ->where('end_time', '>', $new_start_time);
                    });
                })
                ->where(function ($query) {
                    // Only consider games that are not completed (i.e., no scores)
                    $query->whereNull('team1_score')
                          ->orWhereNull('team2_score');
                });
            })
            ->first(); // Get the first conflicting schedule
    
        if ($conflictingSchedule) {
            // Get the conflicting schedule details
            $conflictDetails = 'Venue: ' . $conflictingSchedule->venue_id .
                               ', Date: ' . $conflictingSchedule->date .
                               ', Start Time: ' . $conflictingSchedule->start_time .
                               ', End Time: ' . $conflictingSchedule->end_time;
            return $conflictDetails;
        }
    
        return null; // No conflict found
    }
    
    
    

    private function generateBracket(Tournament $tournament, $teamsCount)
    {
        if ($tournament->type === 'single_elimination') {
            app(SingleEliminationController::class)->generateBracket($tournament);
        } elseif ($tournament->type === 'double_elimination') {
            if ($teamsCount == 4 || $teamsCount == 8) {
                // Redirect to FourEightTeamDoubleEliminationController
                    app(DoubleEliminationController::class)->generateBracket($tournament);
                } elseif ($teamsCount == 6) {
                    // Redirect to DoubleEliminationController
                    app(DoubleEliminationController11::class)->generateBracket($tournament);
                } else {
                    throw new \Exception("Invalid team count for double elimination: $teamsCount");
                }
        } elseif ($tournament->type === 'round_robin') {
            app(RoundRobinController::class)->generateBracket($tournament);
        }
    }

    public function teamDetails(Team $team)
    {
        $performances = Progress::where('team_id', $team->id)
            ->with('tournament')
            ->get();

         // Get point adjustments
         $pointAdjustments = TeamPoint::where('team_id', $team->id)
         ->with('point')
         ->orderBy('created_at', 'desc')
         ->get();

        // Calculate totals
        $deductions = $pointAdjustments->filter(function ($adjustment) {
            return $adjustment->point->points_name === 'deduction';
        })->sum('total');

        $additions = $pointAdjustments->filter(function ($adjustment) {
            return $adjustment->point->points_name === 'additional';
        })->sum('total');

        $netAdjustment = $additions - $deductions;
 
        return view('president.team-details', compact(
            'team', 
            'performances', 
            'pointAdjustments', 
            'deductions', 
            'additions', 
            'netAdjustment'
        ));
    }

    public function destroy(string $id)
    {
        $tournament= Tournament::find($id);
        $tournament->delete();
        return redirect()->back();
    }
}