<?php

use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PerangkatDaerahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LampiranController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\StatusPermintaanController;
use Illuminate\Support\Facades\Route;

// Halaman utama (selamat datang) terbuka untuk umum
Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // HARUS di atas resource, kalau tidak "data" dianggap {permintaan}
    Route::get('permintaan/data', [PermintaanController::class, 'data'])->name('permintaan.data');

    Route::resource('permintaan', PermintaanController::class)
        ->parameters(['permintaan' => 'permintaan']);

    Route::patch('permintaan/{permintaan}/status', [StatusPermintaanController::class, 'update'])
        ->name('permintaan.status');
    Route::post('permintaan/{permintaan}/catatan', [StatusPermintaanController::class, 'catatan'])
        ->name('permintaan.catatan');

    Route::get('lampiran/{lampiran}', [LampiranController::class, 'unduh'])->name('lampiran.unduh');

    // Data master: khusus admin (ditegakkan middleware, bukan sekadar menyembunyikan menu)
    Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('pengguna', PenggunaController::class)
            ->parameters(['pengguna' => 'user'])->except('show');
        Route::resource('perangkat-daerah', PerangkatDaerahController::class)
            ->parameters(['perangkat-daerah' => 'perangkatDaerah'])->except('show');
    });
});
