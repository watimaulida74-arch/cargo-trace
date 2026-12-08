<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingEventController;
use App\Http\Controllers\ShipmentExceptionController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ExternalApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Application Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipments
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::post('/customer/shipments', [ShipmentController::class, 'customerStore'])->name('customer.shipments.store');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create')->middleware('role:operator,admin');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store')->middleware('role:operator,admin');
    Route::get('/shipments/{id}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::get('/shipments/{id}/edit', [ShipmentController::class, 'edit'])->name('shipments.edit')->middleware('role:operator,admin');
    Route::put('/shipments/{id}', [ShipmentController::class, 'update'])->name('shipments.update')->middleware('role:operator,admin');
    Route::delete('/shipments/{id}', [ShipmentController::class, 'destroy'])->name('shipments.destroy')->middleware('role:admin');

    // Tracking & Maps
    Route::post('/shipments/{id}/tracking', [TrackingEventController::class, 'store'])->name('tracking.store')->middleware('role:operator,admin');
    Route::get('/shipments/{id}/map', [TrackingEventController::class, 'map'])->name('tracking.map');

    // Exceptions
    Route::get('/exceptions', [ShipmentExceptionController::class, 'index'])->name('exceptions.index');
    Route::post('/shipments/{id}/exceptions', [ShipmentExceptionController::class, 'store'])->name('exceptions.store')->middleware('role:operator,admin');
    Route::patch('/exceptions/{id}', [ShipmentExceptionController::class, 'update'])->name('exceptions.update')->middleware('role:operator,admin');

    // Audit Logs (Admin only)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index')->middleware('role:admin');

    // Weather & Geocode Proxy for frontend Leaflet & widgets
    Route::get('/external/weather', [ExternalApiController::class, 'weather'])->name('external.weather');
    Route::get('/external/geocode', [ExternalApiController::class, 'geocode'])->name('external.geocode');
});
