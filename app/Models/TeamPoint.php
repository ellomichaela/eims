<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamPoint extends Model
{
    use HasFactory;
    protected $table = 'team_points';
    protected $fillable = [
        'id',
        'team_id',
        'point_id',
        'points',
        'quantity',
        'total',
        'date',
        'remark',
    ];

    public function teams()
    {
        return $this->belongsTo(Team::class);
    }

    public function point()
    {
        return $this->belongsTo(Point::class,'point_id');
    }
}
