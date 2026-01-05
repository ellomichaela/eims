<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreatedEvent extends Model
{
    use HasFactory;
    
    protected $table = 'created_events';

    protected $fillable = [
        'event_id',
        'cesa_id',
        'facilitator_student_id',
        'venue_id'
    ];

    public function getEvent()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
    public function getFacilitator()
    {
        return $this->belongsTo(Student::class, 'facilitator_student_id'); 
    }
    public function cesa()
    {
        return $this->belongsTo(Cesa::class, 'cesa_id');
    }
    public function tournaments()
    {
        return $this->hasMany(Tournament::class,'created_event_id');
    }

    public function facilitator()
    {
        return $this->hasOne(Facilitator::class, 'created_event_id');
    }
}
 