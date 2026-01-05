<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'category_id',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_events');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function createdEvents()
    {
        return $this->hasMany(CreatedEvent::class);
    }
}
