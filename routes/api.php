<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RechargeController;
use Illuminate\Support\Facades\Auth;

// API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/recharge', [RechargeController::class, 'recharge']);

   
});
});