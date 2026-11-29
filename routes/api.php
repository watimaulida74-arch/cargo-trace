<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiCarrierController;
use App\Http\Controllers\Api\ApiExceptionController;
use App\Http\Controllers\Api\ApiLocationController;
use App\Http\Controllers\Api\ApiShipmentController;
use App\Http\Controllers\ExternalApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API Routes (Slide 12 & 13)
|--------------------------------------------------------------------------
*/

// Public Authentication Endpoints
Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/login', [ApiAuthController::class, 'login']);

// External API utilities (Geocoding & Weather - Slide 9)
Route::get('/weather', [ExternalApiController::class, 'weather']);
Route::get('/geocode', [ExternalApiController::class, 'geocode']);

// Authenticated Endpoints (Bearer Token via Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Auth & Profile
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/user', [ApiAuthController::class, 'user']);

    // Shipments Resource Endpoints (Slide 12)
    Route::get('/shipments', [ApiShipmentController::class, 'index']);
    Route::post('/shipments', [ApiShipmentController::class, 'store'])->middleware('role:operator,admin');
    Route::get('/shipments/{id}', [ApiShipmentController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{id}', [ApiShipmentController::class, 'update'])->middleware('role:operator,admin');
    Route::delete('/shipments/{id}', [ApiShipmentController::class, 'destroy'])->middleware('role:admin');

    // Tracking Events Endpoints (Slide 12)
    Route::get('/shipments/{id}/tracking', [ApiShipmentController::class, 'tracking']);
    Route::post('/shipments/{id}/tracking', [ApiShipmentController::class, 'addTracking'])->middleware('role:operator,admin');

    // Exceptions Endpoints (Slide 12)
    Route::get('/shipments/{id}/exceptions', [ApiExceptionController::class, 'index']);
    Route::post('/shipments/{id}/exceptions', [ApiExceptionController::class, 'store'])->middleware('role:operator,admin');
    Route::patch('/exceptions/{id}', [ApiExceptionController::class, 'update'])->middleware('role:operator,admin');

    // Related Resources Endpoints (Slide 12)
    Route::get('/carriers', [ApiCarrierController::class, 'index']);
    Route::post('/carriers', [ApiCarrierController::class, 'store'])->middleware('role:admin');

    Route::get('/locations', [ApiLocationController::class, 'index']);
    Route::post('/locations', [ApiLocationController::class, 'store'])->middleware('role:admin');
});
