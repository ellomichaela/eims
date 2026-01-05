<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'team_id',
        'grade_level',
        'division'
    ];
    
    public function student()
    {
        return $this->belongsTo(Student::class,'student_id');
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class,'team_member_id');
    }

}
