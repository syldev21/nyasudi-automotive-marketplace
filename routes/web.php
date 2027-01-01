<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\DealerVehicleController;

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dealer/vehicles/create', [DealerVehicleController::class, 'create'])
        ->name('dealer.vehicles.create');

    Route::post('/dealer/vehicles', [DealerVehicleController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('dealer.vehicles.store');

});

Route::middleware('auth')->group(function () {

    Route::get('/dealer/register', [DealerController::class, 'create'])
        ->name('dealer.create');

    Route::post('/dealer/register', [DealerController::class, 'store'])
        ->name('dealer.store');

    Route::get('/dealer/dashboard', [DealerController::class, 'dashboard'])
        ->name('dealer.dashboard');

});

Route::get('/vehicles', [VehicleController::class, 'index'])
    ->name('vehicles.index');

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
