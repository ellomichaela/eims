<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;
    use HasFactory;
    protected $fillable = [
        'tournament_id',
        'winner_id',
        'team1_id',
        'team2_id',
        'game_number',
        'start_time',
        'end_time',
        'round',
        'bracket',
        'team1_score',
        'team2_score',
        'date', 
        'signature',
    ];
    protected $dates = ['date', 'start_time', 'end_time'];

   
    public function tournament()
    {
        return $this->belongsTo(Tournament::class);
    }

    public function team1()
    {
        return $this->belongsTo(Team::class, 'team1_id');
    }

    public function team2()
    {
        return $this->belongsTo(Team::class, 'team2_id');
    }
    public function venue()
    {
        return $this->belongsTo(Venue::class, 'venue_id');  
    }

    public function winner()
    {
        return $this->belongsTo(Team::class, 'winner_id');
    }

}
