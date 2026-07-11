<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    // Daftarkan nama tabel secara eksplisit
    protected $table = 'registrations';

    protected $fillable = [
        'user_id',
        'event_id',
        'status',
    ];

    // Jika Anda ingin Laravel menyerahkan timestamps sepenuhnya ke MySQL default di query Anda:
    public $timestamps = true; 

    // Relasi balik ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Relasi balik ke Event
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }
}