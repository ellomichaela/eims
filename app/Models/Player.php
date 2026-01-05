<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;
    protected $fillable = [
        'created_event_id',
        'team_member_id',
    ];
    public function teamMember()
    {
        return $this->belongsTo(TeamMember::class, 'team_member_id');
    }

    public function createdEvent()
    {
        return $this->belongsTo(CreatedEvent::class, 'created_event_id');
    }
}
