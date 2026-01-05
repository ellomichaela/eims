<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;
use App\Models\CreatedEvent;
use App\Models\Team;
use App\Models\Cesa;
use App\Models\Student;
use App\Models\AttendanceSetting;


class SetupWizardController extends Controller
{
    public function index()
    { 
        $events = Event::all();
        $categories = Category::with('events')->get();
        
       $createdEvents = CreatedEvent::whereHas('cesa', function($query) {
            $query->whereIn('status', [1, 2]);
        })->get();

        // Group by event category name
        $groupedEvents = $createdEvents->groupBy(function($event) {
            return $event->getEvent->category->name;
        });



        $teams = Team::with('leader')
                 ->withCount('members')
                 ->whereHas('cesa', function($query) {
                     $query->whereIn('status', [1, 2]);
                 })
                 ->get();

                 
        $activeCesa = Cesa::where('status', '2')->first();
        $selectedEvents = old('event_id', []);
      
        $studentsByDivision = [];

        $activeCesaIds = Cesa::whereIn('status', [1, 2])->pluck('id');

        $activeTeamIds = Team::whereIn('cesa_id', $activeCesaIds)->pluck('id');

        $assignedStudentIds = \DB::table('team_members')
            ->whereIn('team_id', $activeTeamIds)
            ->pluck('student_id')
            ->toArray();

        foreach ($teams as $team) {
            
            $teamLeaders = Team::where('division', $team->division)
                                ->whereNotNull('team_leader_student_id')
                                ->whereIn('cesa_id', $activeCesaIds)
                                ->pluck('team_leader_student_id')
                                ->toArray();


           

            // Get active students who are not team leaders
            $studentsByDivision[$team->id] = Student::where('division', $team->division)
                                                    ->where('status', 'active')
                                                    ->whereNotIn('id', $teamLeaders)
                                                    ->whereNotIn('id', $assignedStudentIds)
                                                    ->get();

        } 

        $settings = AttendanceSetting::first();
        $amount = $settings->fine_amount; 

        $startDate = $activeCesa?->start_date ?? null;
        $endDate = $activeCesa?->end_date ?? null;

        $divisionStats = [];

        $divisions = ['Senior High', 'Junior High'];

        foreach ($divisions as $division) {
            $studentCount = Student::where('division', $division)
                                    ->where('status', 'active')
                                    ->count();

            $teamCount = Team::where('division', $division)
                            ->whereIn('cesa_id', $activeCesaIds)
                            ->count();

            $divisionStats[$division] = [
                'studentCount' => $studentCount,
                'teamCount' => $teamCount,
                'avgPerTeam' => $teamCount > 0 ? ceil($studentCount / $teamCount) : 0,
            ];
        }
        

        return view('president.setup-wizard',compact('startDate','endDate','events','categories','groupedEvents','createdEvents','teams','activeCesa','selectedEvents','studentsByDivision','amount','divisionStats'));
    }
}
