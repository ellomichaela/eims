<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Facilitator extends Authenticatable
{
    protected $fillable = ['student_id', 'created_event_id', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
    public function createdEvent()
    {
        return $this->belongsTo(CreatedEvent::class, 'created_event_id');
    }
}