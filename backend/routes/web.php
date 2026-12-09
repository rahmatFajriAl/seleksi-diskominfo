<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LampiranController;
use App\Http\Controllers\PerangkatDaerahController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\StatusPermintaanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // harus sebelum resource agar "data" tidak dianggap {permintaan}
    Route::get('permintaan/data', [PermintaanController::class, 'data'])->name('permintaan.data');

    Route::resource('permintaan', PermintaanController::class)
        ->parameters(['permintaan' => 'permintaan']);

    Route::patch('permintaan/{permintaan}/status', [StatusPermintaanController::class, 'update'])
        ->name('permintaan.status');
    Route::post('permintaan/{permintaan}/catatan', [StatusPermintaanController::class, 'catatan'])
        ->name('permintaan.catatan');

    Route::get('lampiran/{lampiran}', [LampiranController::class, 'unduh'])->name('lampiran.unduh');

    // Master data: hanya admin (dijaga di backend oleh middleware, bukan sekadar menu yang disembunyikan)
    Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('perangkat-daerah', PerangkatDaerahController::class)
            ->except('show')
            ->parameters(['perangkat-daerah' => 'perangkatDaerah']);

        Route::resource('pengguna', UserController::class)
            ->except('show')
            ->parameters(['pengguna' => 'pengguna']);
    });
});
