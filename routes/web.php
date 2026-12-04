<?php

use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleBookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [VehicleBookingController::class, 'dashboard'])->name('dashboard');

    // Fitur Peminjaman Kendaraan (User Divisi & Semua Role)
    Route::get('/bookings/create', [VehicleBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [VehicleBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [VehicleBookingController::class, 'show'])->name('bookings.show');
    
    // Endpoint AJAX/JSON untuk cek kendaraan tersedia saat tanggal diganti
    Route::get('/api/available-vehicles', [VehicleBookingController::class, 'availableVehicles'])->name('api.available-vehicles');

    // Fitur Khusus Role Tertinggi: Admin General Affairs (admin_ga)
    Route::middleware(['role:admin_ga'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('vehicles', VehicleController::class)->except(['show', 'create', 'edit']);
        Route::resource('drivers', DriverController::class)->except(['show', 'create', 'edit']);
    });

    // Profile Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
