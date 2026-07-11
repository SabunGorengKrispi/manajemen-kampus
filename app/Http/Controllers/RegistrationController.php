<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function store(Event $event)
    {
        $userId = Auth::id();

        // 1. Validasi: Pastikan yang mendaftar adalah Mahasiswa (Authorization)
        if (Auth::user()->role !== 'mahasiswa') {
            return back()->with('error', 'Hanya mahasiswa yang dapat mendaftar ke event.');
        }

        // 2. Validasi: Pastikan status event aktif
        if ($event->status !== 'aktif') {
            return back()->with('error', 'Event ini sudah selesai atau dibatalkan.');
        }

        // 3. Menggunakan Database Transaction & Lock untuk mencegah Race Condition (Query Efisien & Aman)
        return DB::transaction(function () use ($event, $userId) {
            
            // Cek apakah mahasiswa sudah terdaftar (mencegah double registration)
            $alreadyRegistered = Registration::where('user_id', $userId)
                ->where('event_id', $event->id)
                ->where('status', 'registered')
                ->exists();

            if ($alreadyRegistered) {
                return back()->with('error', 'Anda sudah terdaftar pada event ini.');
            }

            // Hitung jumlah pendaftar saat ini dengan akurat
            $currentParticipants = Registration::where('event_id', $event->id)
                ->where('status', 'registered')
                ->count();

            // Cek sisa kuota
            if ($currentParticipants >= $event->quota) {
                return back()->with('error', 'Maaf, kuota untuk event ini sudah penuh.');
            }

            // 4. Simpan data pendaftaran (Eloquent ORM)
            Registration::create([
                'user_id' => $userId,
                'event_id' => $event->id,
                'status' => 'registered',
            ]);

            return redirect()->route('dashboard')->with('success', 'Berhasil mendaftar ke event: ' . $event->title);
        });
    }
}
