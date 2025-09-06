<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HoldingController;
use App\Http\Controllers\AccountHoldingController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetDistributionController;
use App\Http\Controllers\DistributionController;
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
    Route::apiResource('distributions', DistributionController::class)->only(['index','show']);    
    
    // Bulk holdings creation route (must be before apiResource)
    Route::post('accounts/{account}/holdings/bulk', [AccountHoldingController::class, 'bulkStore']);
    
    Route::apiResource('accounts', AccountController::class);
    Route::apiResource('accounts.holdings', AccountHoldingController::class);

    Route::apiResource('assets', AssetController::class);
    Route::apiResource('assets.distributions', AssetDistributionController::class);

});