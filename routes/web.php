<?php
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Dashboard view
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Real-time stats endpoint (used by AJAX)
Route::get('/api/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');


use App\Http\Controllers\ShipController;

Route::resource('ships', ShipController::class);
use App\Http\Controllers\CargoController;

use App\Http\Controllers\ClientController;
use App\Http\Controllers\CrewController;

Route::resource('clients', ClientController::class);
Route::resource('cargo', CargoController::class);


Route::resource('crew', CrewController::class);

use App\Http\Controllers\PortController;
use App\Http\Controllers\ShipmentController;

Route::resource('ports', PortController::class);
Route::get('/ports/archived', [PortController::class, 'archived'])->name('ports.archived');

Route::resource('shipments', ShipmentController::class);
;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::resource('ships', ShipController::class);
Route::resource('cargo', CargoController::class);
Route::resource('crew', CrewController::class);
Route::resource('ports', PortController::class);
Route::resource('shipments', ShipmentController::class);
Route::resource('clients', ClientController::class);
Route::get('/test', function () {
    return 'Laravel is working!';
});
