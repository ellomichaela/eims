<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;
use App\Models\Cesa;
use App\Models\Division;
use App\Models\Student;
use App\Models\TeamMember;
use Laravolt\Avatar\Facade as Avatar;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException;



class TeamController extends Controller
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
    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if there are any team members already distributed for the specified division
        $division = $request->get('division');

        $request->validate([
            'name' => 'required|string|max:255',
            'division' => 'required|string',
            'team_leader' => 'required|exists:students,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Image validation
            'email' => 'required|string|email|max:255|unique:teams,email', // ← unique here
        ]); 

        // Retrieve the active Cesa
        $activeCesa = Cesa::whereIn('status', ['1', '2'])->first();

        // Handle image upload or create a default avatar
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('team_images', 'public');
        } else {
            // Create a default avatar
            $avatar = Avatar::create($request->get('name'))->toBase64();
            $avatarImage = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $avatar));
            $avatarPath = 'team_images/' . Str::slug($request->get('name')) . '.png';
            Storage::disk('public')->put($avatarPath, $avatarImage);
            $imagePath = $avatarPath;
        }
        
        $division = $request->input('division');
    
        // Retrieve the latest active CeSA ID (assuming the highest ID is the latest)
        $latestCesaId = Cesa::whereIn('status', [1, 2])->max('id');
    
        // Retrieve teams of the specified division for the latest CeSA ID
        $teams = Team::where('division', $division)
                    ->where('cesa_id', $latestCesaId)
                    ->get();
    
        // Check if there are already members in any of the teams for the latest CeSA
        $teamsWithMembers = $teams->filter(function($team) {
            return $team->members()->exists();
        });
    
        if ($teamsWithMembers->isNotEmpty()) {
            return redirect()->back()->with('error', 'Distribution is already done, Cannot create Team. You need to reset members to add Team again.');
        }
    

        // Create a new Team instance
        $data = new Team([
            'division' => $division,
            'cesa_id' => $activeCesa->id,
            'name' => $request->get('name'),
            'team_leader_student_id' => $request->get('team_leader'),
            'image' => $imagePath, // Store the image path
            'email' => $request->get('email'),
            'password' => bcrypt($request->get('password')),
        ]);

        // Check if the email is already taken by another team leader
        $existingTeam = Team::where('email', $request->input('team_leader_email'))->first();

        if ($existingTeam) {
            return redirect()->back()->withErrors(['error' => 'The email is already taken by another team leader. Change the email']);
        }

        // Save the new team
        $data->save();

        return redirect()->back()
                        ->with('success', 'Team created successfully.');
    }
    public function addMembers(Request $request, $teamId)
    {
        $team = Team::findOrFail($teamId);
        $studentIds = $request->input('students');

        // Check for existing members
        $existingMembers = $team->members()
                                ->whereIn('students.id', $studentIds)
                                ->pluck('students.id')
                                ->toArray();

        if (!empty($existingMembers)) {
            $existingMemberNames = Student::whereIn('id', $existingMembers)->pluck('name')->implode(', ');
            return redirect()->back()->withErrors(['error' => 'The following members are already in the team: ' . $existingMemberNames]);
        }

        // Filter students based on division
        $students = Student::whereIn('id', $studentIds)->get();
        $invalidStudents = [];
        $validStudentIds = [];

        foreach ($students as $student) {
            if ($student->division !== $team->division) {
                $invalidStudents[] = $student->name;
            } else {
                // $validStudentIds[] = $student->id;
                $validStudentIds[$student->id] = [
                'grade_level' => $student->grade_level,
                'division' => $student->division,
            ];
            }
        }

        if (!empty($invalidStudents)) {
            return redirect()->back()->withErrors(['error' => 'The following students do not match the team division: ' . implode(', ', $invalidStudents)]);
        }

        // Attach valid students to the team
        if (!empty($validStudentIds)) {
            $team->members()->attach($validStudentIds);
        }

        return redirect()->back()->with('success-add-member-manually', 'Members added successfully!');
    }

    public function reassignMember(Request $request, $memberId)
    {
        try {
            $newTeamId = $request->input('new_team_id');

            // Find the member
            $member = Student::findOrFail($memberId);

            // Detach the member from the current team
            $currentTeam = $member->teams()->first();
            if ($currentTeam) {
                $currentTeam->members()->detach($memberId);
            }

            // Attach the member to the new team
            $newTeam = Team::findOrFail($newTeamId);
            $newTeam->members()->attach($memberId, [
                'grade_level' => $member->grade_level,
                'division' => $member->division,
            ]);

            return redirect()->back()->with('success-reassign-member', 'Member reassigned successfully!');
        }catch (\Exception $e) {
            // Catch any errors and return with a friendly error message
            return redirect()->back()->withErrors([
                'error-reassign-member' => '⚠️ This member cannot be reassigned because they has already been fined by the team leader. You can only reassign members who have not yet been fined by their team leader.'
            ]);
        }
    }
    
    public function searchTeamLeaders(Request $request)
    {
        $search = $request->input('query'); 

        // Get IDs of active CESA
        $activeCesaIds = Cesa::whereIn('status', [1, 2])->pluck('id');

       // Get IDs of team leaders in active CESA only
        $teamLeaderIds = Team::whereIn('cesa_id', $activeCesaIds)
                            ->whereNotNull('team_leader_student_id')
                            ->pluck('team_leader_student_id')
                            ->toArray();

        // $teamLeaders = Student::where('name', 'LIKE', "%{$search}%")
        //     ->get(['id', 'name']);
        

        // Search students by name excluding those who are already team leaders
        $teamLeaders = Student::where('name', 'LIKE', "%{$search}%")
                          ->whereNotIn('id', $teamLeaderIds)
                          ->get(['id', 'name']);

        return response()->json($teamLeaders);
    }

    public function distributeStudents(Request $request)
    {
        $division = $request->input('division');
    
        // Retrieve the latest active CeSA ID (assuming the highest ID is the latest)
        $latestCesaId = Cesa::whereIn('status', [1, 2])->max('id');
    
        // Retrieve teams of the specified division for the latest CeSA ID
        $teams = Team::where('division', $division)
                    ->where('cesa_id', $latestCesaId)
                    ->get();
    
        // Check if there are already members in any of the teams for the latest CeSA
        $teamsWithMembers = $teams->filter(function($team) {
            return $team->members()->exists();
        });
    
        if ($teamsWithMembers->isNotEmpty()) {
            return redirect()->back()->with('error', 'Distribution is already done. You need to reset members to distribute again.');
        }
    
        // Retrieve students of the specified division
        $students = Student::where('division', $division)
                             ->where('status', 'active') // ✅ Only active students!
                            ->get();
    
        // Exclude current team leaders for the latest CeSA ID
        $currentTeamLeaders = Team::where('cesa_id', $latestCesaId)
                                  ->whereNotNull('team_leader_student_id')
                                  ->pluck('team_leader_student_id')
                                  ->toArray();
    
        // Retrieve old team leaders from previous CeSA IDs
        $oldTeamLeaders = Team::where('division', $division)
                              ->where('cesa_id', '<', $latestCesaId)
                              ->whereNotNull('team_leader_student_id')
                              ->pluck('team_leader_student_id')
                              ->toArray();
    
        // Include old team leaders and exclude current team leaders
        $students = $students->filter(function($student) use ($currentTeamLeaders, $oldTeamLeaders) {
            return !in_array($student->id, $currentTeamLeaders) || in_array($student->id, $oldTeamLeaders);
        });
    
        if ($teams->isEmpty() || $students->isEmpty()) {
            return redirect()->back()->with('error', 'No teams or students found for the selected division.');
        }
    
        $teamIndex = 0;
    
        foreach ($students as $student) {
            // Ensure the student is not a current team leader
            if (in_array($student->id, $currentTeamLeaders)) {
                continue; // Skip this student if they are a current team leader
            }
    
            // Assign the student to the team
            $team = $teams[$teamIndex];
            // $team->members()->attach($student->id); -- remove if error kay nag attach ko ani
             $team->members()->attach($student->id, [
                'grade_level' => $student->grade_level,
                 'division' => $student->division // This adds the grade_level to the pivot table
            ]);
    
            // Move to the next team
            $teamIndex++;
            if ($teamIndex >= $teams->count()) {
                $teamIndex = 0;
            }
        }
    
        return redirect()->back()->with('success', 'Students have been distributed to teams.');
    }
    
    
    public function resetMembers(Request $request)
    {

        try {
       
            $division = $request->input('division');
    
            // Validate the division
            if (empty($division)) {
                return redirect()->back()->with('error', 'Please select a division.');
            }
        
            // Retrieve CeSA IDs with status 1 or 2
            $activeCesaIds = Cesa::whereIn('status', [1, 2])->pluck('id');
        
            // Retrieve the teams for the selected division with CeSA status 1 or 2
            $teams = Team::where('division', $division)
                         ->whereIn('cesa_id', $activeCesaIds)
                         ->get();
        
            // Loop through the teams and detach all members
            foreach ($teams as $team) {
                $team->members()->detach(); 
            }
        
            return redirect()->back()->with('success', 'Team members have been reset successfully.');
       
        } catch (QueryException $e) {
            // Check if the error code corresponds to a foreign key constraint violation
            if ($e->getCode() == '23000') {
                // Redirect back with an error message
                return redirect()->back()->with('error', 'Cannot reset distribution because it is referenced by another record.');
            }
    
            // If it's another type of error, rethrow it
            throw $e;
        }
    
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
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $team = Team::find($id);
    
        // Handle the image upload only if a new image is provided
        if ($request->hasFile('image')) {
            // Store the new image and update the path
            $imagePath = $request->file('image')->store('team_images', 'public');
            $team->image = $imagePath;
        }
        
        // Update other fields
        $team->name = $request->input('name');
        $team->email = $request->input('email');

       // Check if the email is already taken by another team leader
       $existingTeam = Team::where('email', $request->input('email'))
                    ->where('id', '!=', $id)
                    ->first();

       if ($existingTeam) {
           return redirect()->back()->withErrors(['error' => 'The email is already taken.']);
       }

        // Update password only if provided
        if ($request->filled('password')) {
            $team->password = bcrypt($request->get('password'));
        }

        $team->save();

        return redirect()->back()->with('success-edit','Team Has Been updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $team= Team::find($id);
        $team->delete();
        return redirect()->back();
    }
}
