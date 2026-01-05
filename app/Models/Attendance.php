<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;
    protected $fillable = ['team_member_id', 'date', 'morning_login', 'morning_logout', 'afternoon_login', 'afternoon_logout'];

    public function teamMember()
    {
        return $this->belongsTo(TeamMember::class,'team_member_id');
    }
}
