<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Cesa;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\CreatedEvent;
use Carbon\Carbon;
use App\Models\Category;

class GameController extends Controller
{
    public function filterGames(Request $request)
    {
        // Get filters
        $selectedDate = $request->input('date', now()->toDateString());
        $selectedTournament = $request->input('tournament');
        $selectedType = $request->input('type'); // single, double, etc.

        // Query games with filters
        $games = Game::whereDate('date', $selectedDate)
            ->when($selectedTournament, function ($query) use ($selectedTournament) {
                $query->where('tournament_id', $selectedTournament);
            })
            ->when($selectedType, function ($query) use ($selectedType) {
                $query->whereHas('tournament', function ($q) use ($selectedType) {
                    $q->where('type', $selectedType); // assuming 'type' field exists in tournament table
                });
            })
            ->whereHas('tournament.createdEvent.cesa', function ($query) {
                $query->whereIn('status', [1, 2]);
            })
            ->with(['tournament.createdEvent.getEvent', 'tournament.createdEvent.getFacilitator', 'venue', 'team1', 'team2'])
            ->orderBy('start_time', 'asc')
            ->paginate(10); // 10 games per page

        // Format the start and end times
        $games->getCollection()->transform(function($item) {
            $item->formatted_start_time = now()->parse($item->start_time)->format('g:i A');
            $item->formatted_end_time = now()->parse($item->end_time)->format('g:i A');
            return $item;
        });

        // Get tournaments for the selected date for dropdown
        $tournaments = Game::whereDate('date', $selectedDate)
            ->whereHas('tournament.createdEvent.cesa', function ($query) {
                $query->whereIn('status', [1, 2]);
            })
            ->with('tournament.createdEvent.getEvent')
            ->get()
            ->pluck('tournament')
            ->unique('id')
            ->values();

        // Get tournament types
        $tournamentTypes = ['single_elimination', 'double_elimination', 'round_robin']; // adjust based on your types

        $activeCesa = Cesa::where('status', '2')->first();

        return view('sport_executive.dashboard', compact('games', 'activeCesa', 'selectedDate', 'tournaments', 'tournamentTypes', 'selectedTournament', 'selectedType'));
    }
    
    public function filterGamesPres(Request $request)
    {
        // Fetch filters
        $selectedDate = $request->input('date', Carbon::now()->toDateString());
        $selectedSport = $request->input('sport');
        $selectedGame = $request->input('game');

        // Query with filters
        $games = Game::query()
            ->when($selectedDate, function ($query) use ($selectedDate) {
                $query->whereDate('date', $selectedDate);
            })
            ->when($selectedSport, function ($query) use ($selectedSport) {
                $query->whereHas('tournament.createdEvent.getEvent', function ($q) use ($selectedSport) {
                    $q->where('tournament_id', $selectedSport);
                });
            })
            ->when($selectedGame, function ($query) use ($selectedGame) {
                $query->where('id', $selectedGame);
            })
            ->with(['tournament.createdEvent.getEvent', 'tournament.createdEvent.getFacilitator', 'venue', 'team1', 'team2'])
            ->get();

        // Fetch data for filters
        $sports = Tournament::all(); // Assuming you have a Sport model
        $allGames = Game::all();

        $activeCesa = Cesa::where('status', '2')->first();

        return view('sport_executive.dashboard', compact('games', 'sports', 'allGames','activeCesa'));
    }
    
    public function store(Request $request)
    {
        $game = Game::create([
            'created_event_id' => $request->input('created_event_id'),
            'division' => $request->input('division'),
            'game_type' => $request->input('game_type'),
            'category' => $request->input('category'),
            'status' => $request->input('status'),
        ]);
    
        $teams = Team::where('division', $request->input('division'))
        ->whereHas('cesa', function ($query) {
            $query->whereIn('status', [1, 2]);
        })
        ->get();
        
        $numTeams = count($teams);
    
        if ($numTeams < 2) {
            return redirect()->back()->with('error', 'Not enough teams to create brackets.');
        }

        $schedules = [];
        
        if ($request->input('game_type') === 'single_elimination') {
            $this->generateSingleElimination($teams, $schedules, $game->id);
        } elseif ($request->input('game_type') === 'round_robin') {
            $this->generateRoundRobin($teams, $schedules, $game->id);
        }

        Schedule::insert($schedules);
    
        return redirect()->route('games.index')->with('success', 'Event created successfully.');
    }

    public function show(string $id)
    {
        $games = Game::with(['schedules'])->findOrFail($id);

        $games->schedules = $games->schedules->map(function($item) {
            $item->formatted_start_time = Carbon::parse($item->start_time)->format('g:i A');
            $item->formatted_end_time = Carbon::parse($item->end_time)->format('g:i A');
            return $item;
        });
        
        $activeCesa = Cesa::where('status', '2')->first();
        return view('sport_executive.show',compact('activeCesa','games'));
    }

  
    public function destroy(string $id)
    {
        $game= Game::find($id);
        $game->delete();
        return redirect()->back();
    }
}
