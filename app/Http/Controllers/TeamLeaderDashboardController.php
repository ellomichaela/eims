<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Progress;
use App\Models\TeamPoint;
use Auth;
use App\Models\Team;
use Illuminate\Support\Facades\Hash;

class TeamLeaderDashboardController extends Controller
{
    public function index()
    {
        $team = Auth::guard('team')->user();
        $student = $team->student; 

        // Find the team led by the authenticated student
        $team = Team::where('team_leader_student_id', $student->id)->with('members')->first();

        // Check if the authenticated user has a 'student' role
        
        // return view('team_leader.dashboard', ['team' => $team], ['student' => $student]);

        //////////////////////////////////////////////////////////////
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
 
        return view('team_leader.dashboard', compact(
            'team', 
            'performances', 
            'pointAdjustments', 
            'deductions', 
            'additions', 
            'netAdjustment'
        ));

    } 

    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'newpassword' => 'required',
        ]);

        $team = Team::findOrFail($id); // Use Team model, as you're working with teams
        if ($request->filled('newpassword')) {
            $team->password = bcrypt($request->input('newpassword'));
        }
        
        $team->save();

        return redirect()->back()->with('success-edit', 'User has been updated successfully');
    }

} 
