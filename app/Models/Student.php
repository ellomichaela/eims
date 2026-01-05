<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use Notifiable;
    
    protected $fillable = [
        'name',
        'gender',
        'grade_level',
        'division',
        'status',
    ];
    protected $hidden = [
        'password', 'remember_token',
    ];

    use HasFactory;
    
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_members');
    }

    public function leaderOfTeams()
    {
        return $this->hasMany(Team::class, 'team_leader_student__id');
    }

    public function events()
    {
        return $this->belongsToMany(Event::class, 'student_events');
    }

    public function teamMembers() 
    {
        return $this->hasMany(TeamMember::class, 'student_id');
    }
   
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'team_member_id');
    }
    
}
