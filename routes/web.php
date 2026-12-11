<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Depan (Guest)
Route::get('/', [DashboardController::class, 'welcome'])->name('welcome');

// Pengarah Dashboard Otomatis Sesuai Role
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Fitur Mahasiswa
    Route::post('/mahasiswa/ajukan', [MahasiswaController::class, 'store'])->name('mahasiswa.ajukan');
    Route::delete('/mahasiswa/ajukan/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.hapus');

    // Fitur Admin
    Route::post('/admin/validasi/{id}', [AdminController::class, 'validasi'])->name('admin.validasi');
    Route::post('/admin/kategori', [AdminController::class, 'storeKategori'])->name('admin.kategori.store');
    Route::delete('/admin/kategori/{id}', [AdminController::class, 'destroyKategori'])->name('admin.kategori.destroy');

    // Fitur Dosen Wali
    Route::post('/dosen/catatan', [DosenController::class, 'storeCatatan'])->name('dosen.catatan.store');

    // Profil Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';