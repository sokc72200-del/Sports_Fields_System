<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SportsCenterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/guest-bookings', [BookingController::class, 'store']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('sports-centers', SportsCenterController::class);
    Route::apiResource('facilities', FacilityController::class);
    Route::apiResource('bookings', BookingController::class);
    Route::post('payments/process', [PaymentController::class, 'processPayment']);
    Route::get('dashboard', [DashboardController::class, 'index']);
});


