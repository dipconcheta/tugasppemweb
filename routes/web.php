<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// ========================
// AUTH ROUTES (Guest Only)
// ========================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ========================
// LOGOUT
// ========================
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ========================
// CUSTOMER ROUTES
// ========================
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Booking flow (akan diisi nanti)
    // Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
    // Route::get('/barber', [BarberController::class, 'index'])->name('barber');
    // Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
    // Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    // Route::get('/pembayaran/{booking}', [PembayaranController::class, 'show'])->name('pembayaran.show');
});

// ========================
// ADMIN ROUTES
// ========================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
    // Admin routes akan diisi nanti
});
