<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    protected $fillable = [
        'fine_amount',
        'morning_login_start',
        'morning_login_end',
        'morning_logout_start',
        'morning_logout_end',
        'afternoon_login_start',
        'afternoon_login_end',
        'afternoon_logout_start',
        'afternoon_logout_end'
    ];

    protected $casts = [
        'fine_amount' => 'decimal:2',
        'morning_login_start' => 'datetime:H:i',
        'morning_login_end' => 'datetime:H:i',
        'morning_logout_start' => 'datetime:H:i',
        'morning_logout_end' => 'datetime:H:i',
        'afternoon_login_start' => 'datetime:H:i',
        'afternoon_login_end' => 'datetime:H:i',
        'afternoon_logout_start' => 'datetime:H:i',
        'afternoon_logout_end' => 'datetime:H:i',
    ];
}