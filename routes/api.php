<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HoldingController;
use App\Http\Controllers\AssetHoldingController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [LoginController::class, 'logout']);

    });

    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('holdings', HoldingController::class)->only(['index','show']);
    
    // Bulk holdings creation route (must be before apiResource)
    Route::post('assets/{asset}/holdings/bulk', [AssetHoldingController::class, 'bulkStore']);
    
    Route::apiResource('assets.holdings', AssetHoldingController::class);
    Route::apiResource('assets', AssetController::class);
});