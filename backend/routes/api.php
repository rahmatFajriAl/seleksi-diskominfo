<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PermintaanApiController;
use Illuminate\Support\Facades\Route;

// Semua path otomatis berawalan /api

Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);

    Route::get('/permintaan', [PermintaanApiController::class, 'index']);
    Route::get('/permintaan/{permintaan}', [PermintaanApiController::class, 'show']);

    // tambahan
    Route::post('/permintaan', [PermintaanApiController::class, 'store']);
    Route::patch('/permintaan/{permintaan}/status', [PermintaanApiController::class, 'ubahStatus']);
    Route::post('/permintaan/{permintaan}/catatan', [PermintaanApiController::class, 'catatan']);
});
