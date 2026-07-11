<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Mengambil Data Statistik Dashboard
        $stats = [
            'total_events' => Event::count(),
            'total_participants' => Registration::where('status', 'registered')->count(),
            'upcoming_events' => Event::where('date', '>', now())->where('status', 'aktif')->count(),
        ];

        // 2. Query Efisien dengan Eager Loading count untuk mereduksi N+1 Problem
        $query = Event::withCount(['registrations' => function($q) {
            $q->where('status', 'registered');
        }]);

        // 3. Sistem Filter & Pencarian
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pagination 6 data per halaman
        $events = $query->orderBy('date', 'asc')->paginate(6);

        return view('dashboard', compact('stats', 'events'));
    }
}