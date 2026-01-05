<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Cesa;
use App\Models\TeamPoint;
use App\Models\Point;
use Carbon\Carbon;

class TeamDeductAddController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = Team::with('leader')
        ->withCount('members')
        ->whereHas('cesa', function($query) {
            $query->whereIn('status', [1, 2]);
        })
        ->get();
        $activeCesa = Cesa::where('status', '2')->first();
        return view('vice_president.team-point',compact('teams','activeCesa'));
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
        // Validate request data
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'point_id' => 'required|exists:points,id',
            'quantity' => 'required|integer',
        ]);

        // Fetch the points from the points table using the provided point_id
        $point = Point::find($request->get('point_id'));

        if (!$point) {
            return redirect()->back()->with('error', 'Invalid point ID.');
        }

        // Calculate total points
        $totalPoints = $point->points * $request->get('quantity');

        // Create a new TeamPoint entry with the current date
        $teamPoint = new TeamPoint([
            'team_id' => $request->get('team_id'),
            'point_id' => $request->get('point_id'),
            'points' => $point->points,
            'quantity' => $request->get('quantity'),
            'total' => $totalPoints,
            'date' => now(), // Use the current date and time
            'remark' => $request->get('remark'),
        ]);

        // Save the TeamPoint entry
       
        $teamPoint->save();

        return redirect()->back()->with('success', 'Added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
            $team = Team::find($id);
        $currentDate = date('Y-m-d');
        $filter = request()->query('filter', 'latest'); // Default filter is 'latest'

        if ($filter === 'all') {
            $pointTeams = TeamPoint::where('team_id', $id)->get();
        } else {
            // Default to filtering by the current date
            $pointTeams = TeamPoint::where('team_id', $id)
                                ->whereDate('date', $currentDate)
                                ->get();
        }

        $points = Point::all();
        $activeCesa = Cesa::where('status', '2')->first();
        return view('vice_president.point', compact('activeCesa', 'team', 'pointTeams', 'points'));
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
        $request->validate([
            'quantity' => 'required|integer',
        ]);
    
        $teamPoint = TeamPoint::findOrFail($id);
        $teamPoint->quantity = $request->input('quantity');
        $teamPoint->total = $teamPoint->points * $teamPoint->quantity; // Update total if necessary
        $teamPoint->remark = $request->input('remark');
        $teamPoint->save();
    
        return redirect()->back()->with('success-update', 'Quantity updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $teamId= TeamPoint::find($id);
        $teamId->delete();
        return redirect()->back();
    }
}
