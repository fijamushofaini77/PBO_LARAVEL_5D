<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CycleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\SymptomController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Tidak ada route /register: akun dibuat oleh admin lewat halaman Pengguna
| atau lewat seeder untuk akun pertama.
*/

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Harus login
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('periode', PeriodeController::class)->except('show');
    Route::get('/laporan/periode', [PeriodeController::class, 'cetak'])->name('laporan.periode');

    Route::resource('cycles', CycleController::class)->except('show');
    Route::resource('symptoms', SymptomController::class)->except('show');
    Route::get('/laporan/gejala', [SymptomController::class, 'cetak'])->name('laporan.gejala');
    Route::resource('medications', MedicationController::class)->except('show');
    Route::resource('reminders', ReminderController::class)->except('show');

    // Harus login DAN level admin
    Route::middleware('level:admin')->group(function () {
        Route::resource('user', UserController::class)->except('show');
    });
});
