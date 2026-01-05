<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cesa;
use App\Models\Venue;
use App\Models\Team;
use App\Models\Score;
use Illuminate\Database\QueryException;
use DB;
use App\Models\AttendanceSetting;

class CesaController extends Controller
{
    /**
     * Display a listing of the resource.
     */ 
    public function index(Request $request)
    {
        // Check the filter option from the request
        $filter = $request->input('filter');

        if ($filter === 'current' || !$filter) {
            // Display current CeSA days (status 1 or 2) by default
            $cesas = Cesa::whereIn('status', [1, 2])
                            ->orderBy('status', 'asc')
                            ->get();
        } else {
            // Display all CeSA days (status 1, 2, or 3), with 1 and 2 first
            $cesas = Cesa::orderByRaw("FIELD(status, 1, 2, 3)")
                            ->get();
        }
 
        $activeCesa = Cesa::where('status', 2)->first();

        return view('president.cesa', compact('cesas','activeCesa'));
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
        $request->validate([
            'theme' => 'required',
            'tagline' => 'required',
            'description' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'year'=> 'required',
        ]);
    
        // Check if there is any CeSA with status 1 or 2
        $existingCesa = Cesa::whereIn('status', [1, 2])->exists();
    
        if ($existingCesa) {
            return redirect()->back()->with('error', 'You cannot create a new CeSA as there is a pending or active CeSA. Please complete the existing CeSA before creating a new one.');
        }
    
        Cesa::create([
            'theme' => $request->theme,
            'tagline' => $request->tagline,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'year' => $request->year,
            'status' => '1',
        ]); 
    
        return redirect()->route('cesas.index')
                         ->with('success', 'CeSA created successfully.');
    }
    

    public function setActive($id)
    {
        // Check if there is any CESA with status 1 or 2
        $existingCesa = Cesa::whereIn('status', [1, 2])->first();

        if ($existingCesa) {
            return redirect()->route('cesas.index')->with('error', 'You cannot set active. There is a pending or active CESA. You must complete the current CESA days to open a new active CESA.');
        }

        // Set the selected CESA to active
        $cesa = Cesa::find($id);
        if ($cesa) {
            $cesa->status = '2';
            $cesa->save();
        }

        return redirect()->route('cesas.index')->with('successActive', 'CESA status updated successfully.');
    }

    public function startCesas(Request $request)
    {
         // Check if there is an active CeSA
        $activeCesa = Cesa::where('status', 2)->first();

        if ($activeCesa) {
            return redirect()->back()->with('error', 'The CeSA is already active.');
        }

        // Change all active (status = 1) CeSA entries to inactive (status = 2)
        Cesa::where('status', 1)->update(['status' => 2]);

        // Here you could add more logic if needed, e.g., starting a new CeSA or redirecting
        return redirect()->route('cesas.index')->with('successActive', 'CeSA Days have been started.');
    }

    public function endCesas(Request $request)
    {
        // Change all active (status = 1) CeSA entries to inactive (status = 2)
        Cesa::where('status', 2)->update(['status' => 3]);

        // Here you could add more logic if needed, e.g., starting a new CeSA or redirecting
        return redirect()->route('cesas.index')->with('successInactive', 'CeSA Days have been complete.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) 
    {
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
           ->where('cesas.id', $id)
           ->where('cesas.status', 3)
           ->groupBy('teams.id', 'teams.name', 'teams.division')
           ->orderByDesc('total_points')
           ->orderByDesc('total_wins')
           ->get()
           ->groupBy('division');

           $settings = AttendanceSetting::first();
           $amount = $settings->fine_amount; 
           
        
        $cesa = Cesa::with(['createdEvents.getEvent.category', 'createdEvents.getFacilitator', 'teams.leader', 'teams.members.teamMembers.attendances',])->findOrFail($id);
        $startDate = $cesa->start_date;
        $endDate = $cesa->end_date;
        return view('president.cesa-show-setup-wizard', compact('cesa','rankings','amount','startDate','endDate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        
    }

    /**
     * Update the specified resource in storage. 
     */
    public function update(Request $request, string $id)
    {
        $cesa = Cesa::find($id);
        $cesa->tagline = $request->input('tagline');
        $cesa->theme = $request->input('theme');
        $cesa->year = $request->input('year');
        $cesa->description = $request->input('description');
        $cesa->start_date = $request->input('start_date');
        $cesa->end_date = $request->input('end_date');
        $cesa->update();

        return redirect()->route('cesas.index')->with('success-edit','Cesa Has Been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       
        try {
            $cesa= Cesa::find($id);
            $cesa->delete();
            return redirect()->back();

        } catch (QueryException $e) {
            // Check if the error code corresponds to a foreign key constraint violation
            if ($e->getCode() == '23000') {
                // Redirect back with an error message
                return redirect()->back()->with('error', 'Cannot delete this record because it is referenced by another record.');
            }
    
            // If it's another type of error, rethrow it
            throw $e;
        }
        
    }
}
