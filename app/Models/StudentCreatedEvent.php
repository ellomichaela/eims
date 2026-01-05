<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCreatedEvent extends Model
{
    use HasFactory;
    protected $table = 'student_created_events';

    public function teamMember()
    {
        return $this->belongsTo(TeamMember::class, 'team_member_id');
    }

    public function createdEvent()
    {
        return $this->belongsTo(CreatedEvent::class, 'created_event_id');
    }
}
