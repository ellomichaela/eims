<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type','created_event_id',
        'division',
        'category',
        'status',
    ];
    

    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    public function games()
    {
        return $this->hasMany(Game::class);
    }

    public function progress()
    {
        return $this->hasMany(Progress::class);
    }

    public function createdEvent()
    {
        return $this->belongsTo(CreatedEvent::class, 'created_event_id');
    }
   
}