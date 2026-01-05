<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Team extends Authenticatable
{
    use HasFactory;
    protected $table = 'teams';

    protected $fillable = [
        'name',
        'team_leader_student_id',
        'division',
        'cesa_id',
        'image',
        'email',
        'password',
    ];
    protected $hidden = ['password', 'remember_token'];
    
    public function leader()
    {
        return $this->belongsTo(Student::class, 'team_leader_student_id');
    }

    public function members()
    {
        return $this->belongsToMany(Student::class, 'team_members', 'team_id', 'student_id') ->withPivot('grade_level','division');
    } 

    public function events()
    {
        return $this->belongsToMany(Event::class, 'student_events');
    }

    public function scores()
    {
        return $this->hasMany(Score::class,'team_id');
    }
    public function cesa()
    {
        return $this->belongsTo(Cesa::class, 'cesa_id');
    }
    public function getTotalScoreAttribute()
    {
        return $this->scores->sum('score');
    }
    public function student()
    {
        return $this->belongsTo(Student::class, 'team_leader_student_id');
    }

    public function progress()
    {
        return $this->hasMany(Progress::class);
    }
    public function tournaments()
    {
        return $this->belongsToMany(Tournament::class, 'progress');
    }
}
