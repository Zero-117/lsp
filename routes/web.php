<?php

use App\Http\Controllers\Admin\AirlineController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FlightController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\User\BookingController as UserBookingController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use Illuminate\Support\Facades\Route;

// Halaman depan yang bisa dilihat sebelum login.
Route::get('/', LandingController::class)->name('home');

// Group ini hanya untuk tamu yang belum login.
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

// Semua route di bawah ini hanya bisa diakses setelah user login.
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard umum ini hanya bertugas mengarahkan user ke dashboard sesuai role.
    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
    })->name('dashboard');

    // Area khusus admin: kelola data master dan review booking.
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
        Route::resource('users', UserController::class)->except(['create', 'show']);
        Route::resource('airlines', AirlineController::class)->except(['create', 'show']);
        Route::resource('flights', FlightController::class)->except(['create', 'show']);
        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    });

    // Area khusus user: lihat jadwal, pesan tiket, dan lihat detail booking sendiri.
    Route::middleware('role:user')->group(function (): void {
        Route::get('/user/dashboard', UserDashboardController::class)->name('user.dashboard');
        Route::post('/bookings', [UserBookingController::class, 'store'])->name('user.bookings.store');
        Route::get('/bookings/{booking}', [UserBookingController::class, 'show'])->name('user.bookings.show');
        Route::post('/bookings/{booking}/payment-proof', [UserBookingController::class, 'uploadProof'])->name('user.bookings.payment-proof');
    });
});
