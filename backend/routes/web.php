<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LampiranController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\StatusPermintaanController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::redirect('/', '/permintaan');

    Route::resource('permintaan', PermintaanController::class)
        ->parameters(['permintaan' => 'permintaan']);

    Route::patch('permintaan/{permintaan}/status', [StatusPermintaanController::class, 'update'])
        ->name('permintaan.status');
    Route::post('permintaan/{permintaan}/catatan', [StatusPermintaanController::class, 'catatan'])
        ->name('permintaan.catatan');

    Route::get('lampiran/{lampiran}', [LampiranController::class, 'unduh'])->name('lampiran.unduh');

    // Tahap berikutnya: master data pengguna & perangkat daerah (khusus admin)
    Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
        //
    });
});
