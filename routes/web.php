<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriTiketController;
use App\Http\Controllers\PelaporController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'teknisi' => redirect()->route('teknisi.dashboard'),
        default => redirect()->route('pelapor.dashboard'),
    };
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');
    Route::resource('kategori', KategoriTiketController::class);
    Route::resource('teknisi', TeknisiController::class);
    Route::resource('pelapor', PelaporController::class);
});

Route::middleware(['auth', 'role:teknisi'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'teknisiDashboard'])->name('dashboard');
    Route::patch('/tiket/{id}/status', [TiketController::class, 'updateAssignedStatus'])->name('tiket.status');
});

Route::middleware(['auth', 'role:pelapor'])->prefix('pelapor')->name('pelapor.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pelaporDashboard'])->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/tiket/{id}/lampiran', [TiketController::class, 'downloadLampiran'])->name('tiket.lampiran');
    Route::get('/tiket/{id}/lampiran/preview', [TiketController::class, 'previewLampiran'])->name('tiket.lampiran.preview');
    Route::resource('tiket', TiketController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
