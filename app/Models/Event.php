<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category',
        'date',
        'time',
        'location',
        'quota',
        'status',
    ];

    // Relasi: Satu event memiliki banyak pendaftaran (registrations)
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}