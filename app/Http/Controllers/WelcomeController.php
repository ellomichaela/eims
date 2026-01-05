<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tournament;
use DB;
use Carbon\Carbon;
use App\Models\Cesa;
use App\Models\Team;
use App\Models\Game;

class WelcomeController extends Controller
{
    public function index()
    { 
      
        $activeCesa = Cesa::where('status', '2')->first();

        $teamsQuery = Team::select('teams.id', 'teams.name', 'teams.image', 'teams.division')
        ->addSelect(DB::raw('
            (COALESCE(SUM(progress.points), 0) + 
            COALESCE(( 
                SELECT SUM(CASE 
                    WHEN p.points_name = "additional" THEN tp.total 
                    WHEN p.points_name = "deduction" THEN -tp.total 
                    ELSE 0 
                END)
                FROM team_points tp
                JOIN points p ON p.id = tp.point_id
                WHERE tp.team_id = teams.id
            ), 0)) as total_points
        '))
        ->leftJoin('progress', 'teams.id', '=', 'progress.team_id')
        ->leftJoin('cesas', 'teams.cesa_id', '=', 'cesas.id')
        ->where('cesas.status', 2)
        ->groupBy('teams.id', 'teams.name', 'teams.image', 'teams.division')
        ->orderByDesc('total_points');
          
        $juniorTeams = (clone $teamsQuery)->where('teams.division', 'Junior High')->get();
        $seniorTeams = (clone $teamsQuery)->where('teams.division', 'Senior High')->get();

        $teams = Team::join('cesas', 'teams.cesa_id', '=', 'cesas.id')
        ->where('cesas.status', 2)
        ->select('teams.*')
        ->get()
        ->groupBy('division');

            $rankings = Team::select('teams.id', 'teams.name', 'teams.division', 'teams.image')
            ->addSelect(DB::raw('SUM(progress.points) as game_points'))
            ->addSelect(DB::raw('SUM(progress.wins) as total_wins'))
            ->addSelect(DB::raw('SUM(progress.losses) as total_losses'))
            ->addSelect(DB::raw('
                COALESCE((
                    SELECT SUM(CASE 
                        WHEN p.points_name = "additional" THEN tp.total 
                        WHEN p.points_name = "deduction" THEN -tp.total 
                        ELSE 0 
                    END)
                    FROM team_points tp
                    JOIN points p ON p.id = tp.point_id
                    WHERE tp.team_id = teams.id
                ), 0) as point_adjustments
            '))
            ->addSelect(DB::raw('
                (COALESCE(SUM(progress.points), 0) + 
                COALESCE((
                    SELECT SUM(CASE 
                        WHEN p.points_name = "additional" THEN tp.total 
                        WHEN p.points_name = "deduction" THEN -tp.total 
                        ELSE 0 
                    END)
                    FROM team_points tp
                    JOIN points p ON p.id = tp.point_id
                    WHERE tp.team_id = teams.id
                ), 0)) as total_points
            '))
            ->leftJoin('progress', 'teams.id', '=', 'progress.team_id')
            ->join('cesas', 'teams.cesa_id', '=', 'cesas.id')
            ->where('cesas.status', 2)
            ->groupBy('teams.id', 'teams.name', 'teams.division','teams.image')
            ->orderByDesc('total_points')
            ->orderByDesc('total_wins')
            ->get()
            ->groupBy('division');

            $juniorGames = Game::with(['team1', 'team2', 'tournament'])
            ->where(function ($query) {
                $query->whereHas('team1', function ($query) {
                    $query->where('division', 'Junior High');
                })->orWhereHas('team2', function ($query) {
                    $query->where('division', 'Junior High');
                });
            })
            ->whereNotNull('date')
            ->whereNotNull('start_time')
            ->whereDate('date', Carbon::today()) // Only include games for today
            ->whereHas('tournament.createdEvent.cesa', function ($query) {
                $query->where('status', 2); // Check if the cesa status is 2
            })
            ->orderBy('start_time', 'asc') // Order by start time ascending
            ->get();

            $seniorGames = Game::with(['team1', 'team2', 'tournament'])
            ->where(function ($query) {
                $query->whereHas('team1', function ($query) {
                    $query->where('division', 'Senior High');
                })->orWhereHas('team2', function ($query) {
                    $query->where('division', 'Senior High');
                });
            })
            ->whereNotNull('date')
            ->whereNotNull('start_time')
            ->whereDate('date', Carbon::today()) // Only include games for today
            ->whereHas('tournament.createdEvent.cesa', function ($query) {
                $query->where('status', 2); // Check if the cesa status is 2
            })
            ->orderBy('start_time', 'asc') // Order by start time ascending
            ->get();

            $liveEvents = Tournament::whereHas('createdEvent.cesa', function($query) {
                $query->whereIn('status', [1, 2]);
            })->get();

            $liveGames = Game::with(['tournament', 'team1', 'team2'])
            ->whereDate('date', Carbon::today('Asia/Manila')) // Ensure today's date in Manila time zone
            ->where('start_time', '<=', Carbon::now('Asia/Manila')) // Ensure current time in Manila time zone
            ->where('end_time', '>=', Carbon::now('Asia/Manila')) // Ensure current time in Manila time zone
            ->whereHas('tournament.createdEvent.cesa', function ($query) {
                $query->where('status', 2); // Check if the cesa status is 2
            })
            ->inRandomOrder()
            ->take(5)
            ->get()
            ->groupBy('tournament_id');

        return view('index', compact('rankings','teams','activeCesa','juniorTeams', 'seniorTeams','juniorGames','seniorGames','liveEvents','liveGames'));

    }

    public function allLiveGames()
    {
        $liveGames = Game::with(['tournament', 'team1', 'team2'])
            ->whereDate('date', Carbon::today('Asia/Manila')) // Ensure today's date in Manila time zone
            ->where('start_time', '<=', Carbon::now('Asia/Manila')) // Ensure current time in Manila time zone
            ->where('end_time', '>=', Carbon::now('Asia/Manila')) // Ensure current time in Manila time zone
            ->whereHas('tournament.createdEvent.cesa', function ($query) {
                $query->where('status', 2); // Check if the cesa status is 2
            })
            ->inRandomOrder()
            ->get()
            ->groupBy('tournament_id');

        $activeCesa = Cesa::where('status', '2')->first();

        return view('all-live', compact('liveGames','activeCesa'));
    }

    public function liveEvent(Tournament $tournament)
    {

        $games = $tournament->games()
        ->whereDate('date', '>=', now()->subDays(1))
        ->whereDate('date', '<=', now()->addDays(1))
        ->orderBy('date')
        ->orderBy('start_time')
        ->with(['team1', 'team2'])
        ->get();

        $gamesShow = $tournament->games()->orderBy('round')->orderBy('game_number')->get();
        $progress = $tournament->progress()->with('team')->get();
        $progress = $tournament->progress()->with('team')->get();
        $totalGames = $gamesShow->count();
        $completedGames = $gamesShow->whereNotNull('winner_id')->count();
        $progressPercentage = $totalGames > 0 ? ($completedGames / $totalGames) * 100 : 0;
        $isComplete = $progressPercentage == 100;

        $winner = null;
        if ($isComplete) {
            $lastGame = $games->last();
            $winner = $lastGame ? $lastGame->winner : null;
        }

      
        $activeCesa = Cesa::where('status', '2')->first();

        return view('live-event-details', compact('tournament', 'games','activeCesa','progressPercentage','isComplete','winner','progress'));
    }

    public function showing(Team $team)
    {
        $tournaments = $team->progress()
        ->with(['tournament' => function ($query) {
            $query->with(['games' => function ($query) {
                $query->with(['team1', 'team2', 'winner'])
                    ->orderBy('date', 'desc')
                    ->orderBy('start_time', 'desc');
            }]);
        }])
        ->get()
        ->pluck('tournament')
        ->sortByDesc(function ($tournament) {
            return $tournament->games->first()->date ?? '0000-00-00';
        });
        ////////////////

        $activeCesa = Cesa::where('status', '2')->first();

        $teams = Team::join('cesas', 'teams.cesa_id', '=', 'cesas.id')
        ->where('cesas.status', 2)
        ->select('teams.*')
        ->get()
        ->groupBy('division');

       
        return view('show', compact('team', 'tournaments','teams','activeCesa'));
    }

}
