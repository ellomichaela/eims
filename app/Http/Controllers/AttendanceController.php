<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Attendance;
use App\Models\AttendanceSetting;
use Carbon\Carbon;


class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource. 
     */
    public function index()
    {
       $team = Auth::guard('team')->user();
       $leader = $team->student;
       
       $team = Team::where('team_leader_student_id', $leader->id)->first();

       if (!$team) {
           return redirect()->back()->with('error', 'You are not assigned as a team leader.');
       }

       $teamMembers = TeamMember::where('team_id', $team->id)
                            ->with('student') 
                            ->get();

       $totalMembers = $teamMembers->count();
      
        $attendanceSettings = AttendanceSetting::first();
        // Format the time settings using Carbon
        $formattedSettings = [
            'morning_login_start' => Carbon::parse($attendanceSettings->morning_login_start)->format('H:i'),
            'morning_login_end' => Carbon::parse($attendanceSettings->morning_login_end)->format('H:i'),
            'morning_logout_start' => Carbon::parse($attendanceSettings->morning_logout_start)->format('H:i'),
            'morning_logout_end' => Carbon::parse($attendanceSettings->morning_logout_end)->format('H:i'),
            'afternoon_login_start' => Carbon::parse($attendanceSettings->afternoon_login_start)->format('H:i'),
            'afternoon_login_end' => Carbon::parse($attendanceSettings->afternoon_login_end)->format('H:i'),
            'afternoon_logout_start' => Carbon::parse($attendanceSettings->afternoon_logout_start)->format('H:i'),
            'afternoon_logout_end' => Carbon::parse($attendanceSettings->afternoon_logout_end)->format('H:i'),
        ];


        return view('team_leader.attendance-checker',compact('totalMembers','teamMembers','attendanceSettings','formattedSettings'));
    }

    public function showTeamMembers() 
    {
        // Get the authenticated student
        $team = Auth::guard('team')->user();
        $leader = $team->student;
        
        // Find the team led by the authenticated student
        $team = Team::where('team_leader_student_id', $leader->id)->first();

        // If the team is not found, redirect back with an error message
        if (!$team) {
            return redirect()->back()->with('error', 'You are not assigned as a team leader.');
        }

        // Get the members of the team from the team_members table
        $teamMembers = TeamMember::where('team_id', $team->id)
                             ->with('student') // Get the related student data (assumes TeamMember has a 'student' relation)
                             ->get();

        $settings = AttendanceSetting::first();
        $amount=$settings->fine_amount;

        // Calculate the overall fines for each team member
        foreach ($teamMembers as $member) {
            $overallFines = 0;
            foreach ($member->attendances as $attendance) {
                if (is_null($attendance->morning_login) || is_null($attendance->afternoon_login)) {
                    $overallFines += $amount;
                }
            }
            $member->overallFines = $overallFines; // Attach the overall fines to the team member
        }

        $totalMembers = $teamMembers->count();

    
        // Return the view with the team data and members' ids
        return view('team_leader.attendance', ['team' => $team, 'teamMembers' => $teamMembers, 'totalMembers' => $totalMembers]);
    }
    
   
    public function viewAttendance(string $id)
    {
        $settings = AttendanceSetting::first();
        $amount=$settings->fine_amount;
        $teamMember = TeamMember::findOrFail($id); 
        $attendances = $teamMember->attendances()->orderBy('date', 'desc')->get();
       

        $totalFines = 0;
        foreach ($attendances as $attendance) {
            if (is_null($attendance->morning_login) || is_null($attendance->afternoon_login)) {
                $totalFines += $amount;
            }
        }

        return view('team_leader.attendance-record', compact('teamMember', 'attendances','totalFines','settings'));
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
      
        $validatedData = $request->validate([
            'team_members_id' => 'required|array',
        ]);
        
        $currentTime= Carbon::now('Asia/Manila');

        $currentFormattedTime = $currentTime->format('H:i');
        
        $settings = AttendanceSetting::first();

        foreach ($validatedData['team_members_id'] as $id) {
            $attendance = Attendance::firstOrNew(
                [
                    'team_member_id' => $id,
                    'date' => $currentTime->toDateString()
                ]
            );

            // Define the time ranges based on settings
            $morningLoginStart = Carbon::parse($settings->morning_login_start)->format('H:i');
            $morningLoginEnd = Carbon::parse($settings->morning_login_end)->format('H:i');
            $morningLogoutStart = Carbon::parse($settings->morning_logout_start)->format('H:i');
            $morningLogoutEnd = Carbon::parse($settings->morning_logout_end)->format('H:i');
            $afternoonLoginStart = Carbon::parse($settings->afternoon_login_start)->format('H:i');
            $afternoonLoginEnd = Carbon::parse($settings->afternoon_login_end)->format('H:i');
            $afternoonLogoutStart = Carbon::parse($settings->afternoon_logout_start)->format('H:i');  // Change to H:i:s
            $afternoonLogoutEnd = Carbon::parse($settings->afternoon_logout_end)->format('H:i');  // Change to H:i:s

             // Check current time against the defined ranges and update attendance accordingly
            if ($currentFormattedTime >= $morningLoginStart && $currentFormattedTime <= $morningLoginEnd && is_null($attendance->morning_login)) {
                $attendance->morning_login = $currentFormattedTime;
            } elseif ($currentFormattedTime >= $morningLogoutStart && $currentFormattedTime <= $morningLogoutEnd && is_null($attendance->morning_logout)) {
                $attendance->morning_logout = $currentFormattedTime;
            } elseif ($currentFormattedTime >= $afternoonLoginStart && $currentFormattedTime <= $afternoonLoginEnd && is_null($attendance->afternoon_login)) {
                $attendance->afternoon_login = $currentFormattedTime;
            } elseif ($currentFormattedTime >= $afternoonLogoutStart && $currentFormattedTime <= $afternoonLogoutEnd && is_null($attendance->afternoon_logout)) {
                $attendance->afternoon_logout = $currentFormattedTime;
            }
                    
           $attendance->save();
        }

        return redirect()->back()->with('success', 'Attendance marked successfully!');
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
    public function updateAttendance(Request $request)
    {
        $attendance = Attendance::findOrFail($request->id);
        $attendance->morning_login = $request->morning_login;
        $attendance->morning_logout = $request->morning_logout;
        $attendance->afternoon_login = $request->afternoon_login;
        $attendance->afternoon_logout = $request->afternoon_logout;
        $attendance->save();
    
        return redirect()->back()->with('success', 'Attendance updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
