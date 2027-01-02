<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\VehicleController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\DealerVehicleController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\VehicleApprovalController;
use App\Http\Controllers\Admin\DealerVerificationController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Route::view('/', 'welcome')->name('home');
Route::get('/', function () {
    return to_route('vehicles.index');
})->name('home');

Route::get('/vehicles', [VehicleController::class, 'index'])
    ->name('vehicles.index');


/*
|--------------------------------------------------------------------------
| Authenticated User Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    Route::view('/dashboard', 'dashboard')
        ->name('dashboard');

});


/*
|--------------------------------------------------------------------------
| Dealer Registration and Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->prefix('dealer')
    ->name('dealer.')
    ->group(function () {

        Route::get('/register', [DealerController::class, 'create'])
            ->name('create');

        Route::post('/register', [DealerController::class, 'store'])
            ->name('store');

        Route::get('/dashboard', [DealerController::class, 'dashboard'])
            ->name('dashboard');

    });


/*
|--------------------------------------------------------------------------
| Dealer Vehicle Management
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->prefix('dealer')
    ->name('dealer.')
    ->group(function () {

        Route::get('/vehicles', [DealerVehicleController::class, 'index'])
            ->name('vehicles.index');

        Route::get('/vehicles/create', [DealerVehicleController::class, 'create'])
            ->name('vehicles.create');

        Route::post('/vehicles', [DealerVehicleController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('vehicles.store');

        Route::get('/vehicles/{vehicle}', [DealerVehicleController::class, 'show'])
            ->name('vehicles.show');

        Route::get('/vehicles/{vehicle}/edit', [DealerVehicleController::class, 'edit'])
            ->name('vehicles.edit');

        Route::put('/vehicles/{vehicle}', [DealerVehicleController::class, 'update'])
            ->name('vehicles.update');

        Route::delete('/vehicles/{vehicle}', [DealerVehicleController::class, 'destroy'])
            ->name('vehicles.destroy');

    });


/*
|--------------------------------------------------------------------------
| Administrator Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/vehicles/pending', [VehicleApprovalController::class, 'pending'])
            ->name('vehicles.pending');

        Route::get('/vehicles/all', [VehicleApprovalController::class, 'index'])
            ->name('vehicles.index');

        Route::get('/vehicles/verified', [VehicleApprovalController::class, 'verified'])
            ->name('vehicles.verified');

        Route::get('/vehicles/{vehicle}', [VehicleApprovalController::class, 'show'])
            ->name('vehicles.show');

        Route::patch('/vehicles/{vehicle}/approve', [VehicleApprovalController::class, 'approve'])
            ->name('vehicles.approve');

        Route::patch('/vehicles/{vehicle}/reject', [VehicleApprovalController::class, 'reject'])
            ->name('vehicles.reject');
       

         // Dealer Verification
        Route::get('/dealers/all', [DealerVerificationController::class, 'index'])
            ->name('dealers.all');
        Route::get('/dealers/registered', [DealerVerificationController::class, 'registered'])
            ->name('dealers.registered');
        Route::get('/dealers/pending', [DealerVerificationController::class, 'pending'])
            ->name('dealers.pending');

        Route::get('/dealers/{dealer}', [DealerVerificationController::class, 'show'])
            ->name('dealers.show');

        Route::patch('/dealers/{dealer}/approve', [DealerVerificationController::class, 'approve'])
            ->name('dealers.approve');

    });


/*
|--------------------------------------------------------------------------
| Laravel Authentication Settings
|--------------------------------------------------------------------------
*/

require __DIR__.'/settings.php';