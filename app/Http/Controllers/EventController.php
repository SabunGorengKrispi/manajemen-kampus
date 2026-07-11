<?php 

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Menampilkan halaman Form Tambah Event
    public function create()
    {
        return view('admin.create');
    }

    // Eksekusi penyimpanan data (Sudah dibuat di modul sebelumnya)
    public function store(Request $request)
    {
        $validData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'category' => 'required|string',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'location' => 'required|string',
            'quota' => 'required|integer|min:1',
        ]);

        Event::create($validData);
        return redirect()->route('dashboard')->with('success', 'Event berhasil dibuat!');
    }

    // Menampilkan halaman Form Edit Event
    public function edit(Event $event)
    {
        return view('admin.edit', compact('event'));
    }

    // Eksekusi perubahan data (Sudah dibuat di modul sebelumnya)
    public function update(Request $request, Event $event)
    {
        $validData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'category' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'location' => 'required|string',
            'quota' => 'required|integer|min:' . $event->registrations()->count(),
            'status' => 'required|in:aktif,selesai,dibatalkan'
        ]);

        $event->update($validData);
        return redirect()->route('dashboard')->with('success', 'Event berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('dashboard')->with('success', 'Event berhasil dihapus!');
    }
}