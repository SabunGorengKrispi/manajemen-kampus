<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Akses Tamu (Belon Login)
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Akses Terautentikasi (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Mahasiswa mendaftar event
    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('events.register');

    // Khusus Admin: CRUD Event
    Route::middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('events', EventController::class);
        });
});