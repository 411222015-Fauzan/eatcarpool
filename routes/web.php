
<?php

use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleBookingController;
use App\Http\Controllers\SuperAdmin\UserController as SuperAdminUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\VehicleMaintenanceController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [VehicleBookingController::class, 'dashboard'])
        ->name('dashboard');

    // Fitur Peminjaman Kendaraan
    Route::get('/bookings/create', [VehicleBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [VehicleBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [VehicleBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/cancel', [VehicleBookingController::class, 'cancel'])
    ->name('bookings.cancel');

    // AJAX cek kendaraan tersedia
    Route::get('/api/available-vehicles', [VehicleBookingController::class, 'availableVehicles'])
        ->name('api.available-vehicles');

    
    // Khusus Admin GA
        Route::middleware(['role:admin_ga'])
            ->prefix('admin')
            ->name('admin.')
            ->group(function () {
        // Master kendaraan
        Route::resource('vehicles', VehicleController::class)
            ->except(['show', 'create', 'edit']);

        // Master supir
        Route::resource('drivers', DriverController::class)
            ->except(['show', 'create', 'edit']);

        // Pengelolaan perawatan kendaraan
        Route::get('/maintenances', [VehicleMaintenanceController::class, 'index'])
            ->name('maintenances.index');

        Route::post('/maintenances', [VehicleMaintenanceController::class, 'store'])
            ->name('maintenances.store');

        Route::patch('/maintenances/{maintenance}/status', [VehicleMaintenanceController::class, 'updateStatus'])
            ->name('maintenances.status');
    });


    // Khusus Super Admin
    Route::middleware(['role:super_admin'])
        ->prefix('admin/superadmin')
        ->name('admin.superadmin.')
        ->group(function () {
            Route::resource('users', SuperAdminUserController::class)
                ->except(['show']);
        });

    // Profile Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
