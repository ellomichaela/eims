<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\StudentLoginController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CesaController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\SetupWizardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CreatedEventController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AccountSettingController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\PointController;
use App\Http\Controllers\TeamLeaderAuthController;
use App\Http\Controllers\TeamLeaderDashboardController;
use App\Http\Controllers\FacilitatorAuthController;
use App\Http\Controllers\FacilitatorDashboardController;
use App\Http\Controllers\TeamLeaderAccountSettingController;
use App\Http\Controllers\TeamDeductAddController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\SingleEliminationController;
use App\Http\Controllers\RoundRobinController;
use App\Http\Controllers\DoubleEliminationController;
use App\Http\Controllers\GrievanceController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FacilitatorAccountSettingController;
use App\Http\Controllers\AttendanceSettingController;
use App\Http\Controllers\GameController;





Route::get('/', function () {return view('auth.login');});
Route::get('/login-card', [LoginController::class, 'cardLogin']);
Route::get('/', [WelcomeController::class, 'index'])->name('index.dashboard');;
Route::get('/teams-schedule/{team}', [WelcomeController::class, 'showing'])->name('teamSchedule.show');
Route::get('/live-events/{tournament}', [WelcomeController::class, 'liveEvent'])->name('live-event');
Route::get('/all-live-games', [WelcomeController::class, 'allLiveGames'])->name('all-live-games');


Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
 
    
Route::group(['middleware' => 'role:Sport-Executive'], function() {

    Route::resource('schedules', ScheduleController::class);
    Route::post('/schedules/assign', [ScheduleController::class, 'assign'])->name('schedules.assign');

    Route::resource('players', PlayerController::class); 

    Route::get('/games/filter/sports', [GameController::class, 'filterGames'])->name('games.filter.sport');

    Route::resource('account-sport-executive', AccountSettingController::class);

    Route::get('/teams-filter', [FilterController::class, 'filterTeams']);
    Route::get('/teams-filter-edit', [FilterController::class, 'filterTeamsEdit']);


    Route::get('/tournaments', [TournamentController::class, 'index'])->name('tournaments.index');
    Route::get('/tournaments/create', [TournamentController::class, 'create'])->name('tournaments.create');
    Route::post('/tournaments', [TournamentController::class, 'store'])->name('tournaments.store');
    Route::get('/tournaments/{tournament}', [TournamentController::class, 'show'])->name('tournaments.show');
    Route::post('/tournaments/{tournament}/games', [TournamentController::class, 'updateGame'])->name('tournaments.updateGame');
    Route::post('/tournaments/{tournament}/schedule', [TournamentController::class, 'scheduleGame'])->name('tournaments.scheduleGame');
    Route::get('tournament_delete/{id}', [TournamentController::class, 'destroy'])->name('tournaments.destroy');
   
    Route::post('/tournaments/{tournament}/single-elimination/advance-winner', [SingleEliminationController::class, 'advanceWinner'])->name('tournaments.single-elimination.advance-winner');
    Route::post('/tournaments/{tournament}/double-elimination/advance-winner', [DoubleEliminationController::class, 'advanceWinner'])->name('tournaments.double-elimination.advance-winner');
    Route::post('/tournaments/{tournament}/round-robin/advance-winner', [RoundRobinController::class, 'advanceWinner'])->name('tournaments.round-robin.advance-winner');
});


Route::group(['middleware' => 'role:Vice-President'], function() {
    Route::resource('account-vice-president', AccountSettingController::class);
    Route::resource('team-points', TeamDeductAddController::class);
    Route::get('points_team_delete/{id}', [TeamDeductAddController::class, 'destroy'])->name('points.destroy');
    Route::get('/team/{id}', [TeamDeductAddController::class, 'show'])->name('team.show');
    Route::get('/teams-details/{team}', [TournamentController::class, 'teamDetails'])->name('team-ranks.details');
});
 
 
Route::group(['middleware' => 'role:President'], function() {
    
    Route::resource('students', StudentController::class);
    Route::post('import', [StudentController::class, 'import'])->name('students.import');
    Route::get('student_delete/{id}', [StudentController::class, 'destroy'])->name('students.destroy');

    Route::get('/games/filter', [GameController::class, 'filterGamesPres'])->name('games.filter');

    Route::resource('cesas', CesaController::class);
    Route::get('cesa_delete/{id}', [CesaController::class, 'destroy'])->name('cesa.destroy');
    Route::post('cesa/{id}', [CesaController::class, 'setActive'])->name('cesa.setActive');
    Route::post('/start-cesa', [CesaController::class, 'startCesas'])->name('start.cesa');
    Route::post('/end-cesa', [CesaController::class, 'endCesas'])->name('end.cesa');
    
    Route::get('setup-wizard', [SetupWizardController::class, 'index'])->name('setup-wizard.index');

    Route::resource('venues', VenueController::class);
    Route::get('venue_delete/{id}', [VenueController::class, 'destroy'])->name('venues.destroy');

    Route::resource('events', EventController::class);
    Route::resource('points', PointController::class);
    Route::post('manage_point', [PointController::class, 'points'])->name('points.manage');
    Route::get('points_delete/{id}', [PointController::class, 'destroy'])->name('points.destroy');
    Route::put('points_update/{id}', [PointController::class, 'updateManagePoint'])->name('points.mange.update');
    Route::get('manage-points-delete/{id}', [PointController::class, 'destroyManagePoint'])->name('points.manage.destory');

    Route::resource('created-events', CreatedEventController::class);
    Route::get('created-events/{id}', [CreatedEventController::class, 'destroy'])->name('created-events.destroy');
    Route::post('created_events/assign', [CreatedEventController::class, 'assignFacilitator'])->name('created_events.assign');
    Route::get('/search-facilitators', [CreatedEventController::class, 'searchFacilitators'])->name('search-facilitators');

    Route::resource('venues', VenueController::class);
    Route::get('venue_delete/{id}', [VenueController::class, 'destroy'])->name('venue.destroy');

    Route::get('event_delete/{id}', [EventController::class, 'destroy'])->name('event.destroy');
    Route::resource('events', EventController::class);
    Route::delete('/cesa-event/{eventId}', [EventController::class, 'deleteFromCesa'])->name('events.deleteFromCesa');
    
    Route::resource('teams', TeamController::class);
    Route::get('team_delete/{id}', [TeamController::class, 'destroy'])->name('team.destroy');
    Route::post('/reset-members', [TeamController::class, 'resetMembers'])->name('reset.members');
    Route::get('/search-team-leaders', [TeamController::class, 'searchTeamLeaders'])->name('search.team.leaders');
    Route::post('/distribute-students', [TeamController::class, 'distributeStudents'])->name('distribute.students');
    Route::post('/teams/{team}/add-members', [TeamController::class, 'addMembers'])->name('teams.addMembers');
    Route::put('/teams/reassign-member/{memberId}', [TeamController::class, 'reassignMember'])->name('teams.reassignMember');
    
    Route::get('/teams/{team}', [TournamentController::class, 'teamDetails'])->name('team.details');

    Route::put('/attendance/settings', [AttendanceSettingController::class, 'update'])->name('attendance.settings.update');

    Route::resource('account-president', AccountSettingController::class);
});

Route::group(['middleware' => 'role:Administrator'], function() {
    Route::resource('users', UserController::class);
    Route::get('user_delete/{id}', [UserController::class, 'destroy'])->name('user.destroy');
    Route::resource('account-administrator', AccountSettingController::class);
});

Route::group(['middleware' => 'role:Grievance-Committee'], function() {
    
    Route::resource('feedbacks', FeedbackController::class);
    Route::get('feedback_delete/{id}', [FeedbackController::class, 'destroy'])->name('feedback.destroy');

    Route::get('/grievance-messages-comitte/{id}', [GrievanceController::class, 'showMessage'])->name('grievanceMessage.show');
    Route::put('/grievance-messages-comitte/update/{id}', [GrievanceController::class, 'update'])->name('grievance-messages.update');
    Route::resource('account-committee', AccountSettingController::class);
});


Route::get('team-leader/login', [TeamLeaderAuthController::class, 'showLoginForm'])->name('teamLeader.login');
Route::post('team-leader/login', [TeamLeaderAuthController::class, 'login'])->name('teamLeader.login.submit');
Route::post('team-leader/logout', [TeamLeaderAuthController::class, 'logout'])->name('teamLeader.logout');


Route::group(['middleware' => ['auth:team']], function () {
  
    Route::get('/team-leader/dashboard', [TeamLeaderDashboardController::class, 'index'])->name('teamLeader.dashboard');
    // Route::get('/student-dashboard', [TeamLeaderDashboardController::class, 'index'])->name('student-dashboard.index');
    Route::put('/team-leader-reset-password/{id}', [TeamLeaderDashboardController::class, 'resetPassword'])->name('team-leader.reset');
    Route::get('/grievance-messages', [GrievanceController::class, 'index'])->name('grievance-messages.index');
    Route::post('/grievance-messages/store', [GrievanceController::class, 'store'])->name('grievance-messages.store');

    Route::post('/team-attendance/store', [AttendanceController::class, 'store'])->name('team-check-attendance.store');
    Route::put('/attendance/update', [AttendanceController::class, 'updateAttendance'])->name('attendance.update');
    Route::get('/attendance/{id}', [AttendanceController::class, 'viewAttendance'])->name('getAttendancerecords.members');
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendance-members', [AttendanceController::class, 'showTeamMembers'])->name('attendance.members');

   
    Route::resource('account-team-leader', TeamLeaderAccountSettingController::class);
});
 

// Facilitator Login Routes
Route::get('facilitator/login', [FacilitatorAuthController::class, 'showLoginForm'])->name('facilitator.login');
Route::post('facilitator/login', [FacilitatorAuthController::class, 'login'])->name('facilitator.login.submit');
Route::post('facilitator/logout', [FacilitatorAuthController::class, 'logout'])->name('facilitator.logout');

Route::group(['middleware' => ['auth:facilitator']], function () {
    Route::post('/tournaments-facilitator/{tournament}/games', [FacilitatorDashboardController::class, 'updateGame'])->name('tournaments-bracket.updateGame');
    Route::resource('facilitators', FacilitatorDashboardController::class);
    Route::get('/my-schedules', [FacilitatorDashboardController::class, 'showSched'])->name('my.schedules');
    Route::put('/facilitator-reset-password/{id}', [FacilitatorDashboardController::class, 'resetPassword'])->name('facilitator-password.reset');
    Route::resource('account-facilitator', FacilitatorAccountSettingController::class);
});

