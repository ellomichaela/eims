<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\Models\Feedback;
use App\Models\Game;
use App\Models\Cesa;
use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use App\Models\Team;
use App\Models\Score;
use App\Models\TeamPoint;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if(Auth::user()->hasRole('Administrator'))
        {
            $userCount = User::count();
            $roleCount = Role::count();

            return view('admin.dashboard', compact('userCount','roleCount'));

        }else if(Auth::user()->hasRole('Grievance-Committee'))
        {
            $feedback = Feedback::all();
            $countZeroStatus = Feedback::where('status', 0)->count();
            return view('committee.dashboard', compact('feedback','countZeroStatus'));
        }
        else if(Auth::user()->hasRole('Sport-Executive'))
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
            
          
            return view('sport_executive.dashboard', compact('games','activeCesa'));
           
        }
        else if(Auth::user()->hasRole('Vice-President'))
        {
            $activeCesa = Cesa::where('status', '2')->first();
            $rankings = Team::select('teams.id', 'teams.name', 'teams.division')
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
            ->groupBy('teams.id', 'teams.name', 'teams.division')
            ->orderByDesc('total_points')
            ->orderByDesc('total_wins')
            ->get()
            ->groupBy('division');
          
            return view('vice_president.dashboard', compact('activeCesa','rankings'));
            
        }else if(Auth::user()->hasRole('President'))
        { 
            
           $activeCesa = Cesa::where('status', '2')->first();

           $rankings = Team::select('teams.id', 'teams.name', 'teams.division')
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
           ->groupBy('teams.id', 'teams.name', 'teams.division')
           ->orderByDesc('total_points')
           ->orderByDesc('total_wins')
           ->get()
           ->groupBy('division');

            return view('president.dashboard',compact('rankings','activeCesa'));

        }
    }
}
