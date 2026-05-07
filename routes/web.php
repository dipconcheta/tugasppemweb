<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\BarberController as AdminBarberController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use Illuminate\Support\Facades\Route;

// ── GUEST ONLY ──────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

// ── LOGOUT ──────────────────────────────────────────────
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── CUSTOMER ────────────────────────────────────────────
Route::middleware(['auth', 'role:customer'])->group(function () {

    // Home
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Layanan
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');

    // Barber
    Route::get('/barber', [BarberController::class, 'index'])->name('barber.index');

    // Booking flow
    Route::get('/booking/jadwal',       [BookingController::class, 'jadwal'])->name('booking.jadwal');
    Route::post('/booking',             [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{id}/detail',  [BookingController::class, 'detail'])->name('booking.detail');
    Route::get('/booking/riwayat',      [BookingController::class, 'riwayat'])->name('booking.riwayat');
    Route::get('/booking/{id}/cetak',   [BookingController::class, 'cetak'])->name('booking.cetak');

    // Pembayaran
    Route::post('/pembayaran/{bookingId}', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

// ── ADMIN ───────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',                    [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/bookings',                     [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}',                [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{id}/status',       [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus');

    Route::get('/layanans',                     [AdminLayananController::class, 'index'])->name('layanans.index');
    Route::post('/layanans',                    [AdminLayananController::class, 'store'])->name('layanans.store');
    Route::put('/layanans/{id}',                [AdminLayananController::class, 'update'])->name('layanans.update');
    Route::delete('/layanans/{id}',             [AdminLayananController::class, 'destroy'])->name('layanans.destroy');

    Route::get('/barbers',                      [AdminBarberController::class, 'index'])->name('barbers.index');
    Route::post('/barbers',                     [AdminBarberController::class, 'store'])->name('barbers.store');
    Route::put('/barbers/{id}',                 [AdminBarberController::class, 'update'])->name('barbers.update');
    Route::delete('/barbers/{id}',              [AdminBarberController::class, 'destroy'])->name('barbers.destroy');

    Route::get('/customers',                    [AdminCustomerController::class, 'index'])->name('customers.index');
});
