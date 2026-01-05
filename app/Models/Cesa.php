<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cesa extends Model
{
    use HasFactory;

    protected $fillable = [
        'theme',
        'tagline',
        'description',
        'start_date',
        'end_date',
        'year',
        'status'
    ];
    public function teams()
    {
        return $this->hasMany(Team::class, 'cesa_id');
    }

    public function createdEvents()
    {
        return $this->hasMany(CreatedEvent::class, 'cesa_id');
    }
   
}
