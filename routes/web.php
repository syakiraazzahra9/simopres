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
    // Fitur Mahasiswa (Hanya role mahasiswa)
    Route::middleware('role:mahasiswa')->group(function () {
        Route::post('/mahasiswa/ajukan', [MahasiswaController::class, 'store'])->name('mahasiswa.ajukan');
        Route::delete('/mahasiswa/ajukan/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.hapus');
        Route::get('/mahasiswa/cetak-pdf', [MahasiswaController::class, 'cetakPdf'])->name('mahasiswa.cetak_pdf');
    });

    // Fitur Admin (Hanya role admin)
    Route::middleware('role:admin')->group(function () {
        Route::post('/admin/validasi/{id}', [AdminController::class, 'validasi'])->name('admin.validasi');
        Route::post('/admin/kategori', [AdminController::class, 'storeKategori'])->name('admin.kategori.store');
        Route::delete('/admin/kategori/{id}', [AdminController::class, 'destroyKategori'])->name('admin.kategori.destroy');

        // Manajemen Akun Pengguna & Plotting Dosen Wali
        Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::patch('/admin/users/{id}/dosen-wali', [AdminController::class, 'updateDosenWali'])->name('admin.users.dosen_wali');
        Route::delete('/admin/users/{id}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    });

    // Fitur Dosen Wali (Hanya role dosen)
    Route::middleware('role:dosen')->group(function () {
        Route::post('/dosen/catatan', [DosenController::class, 'storeCatatan'])->name('dosen.catatan.store');
    });

    // Profil Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';