<?php

use App\Http\Controllers\AdminUnitController;
use App\Http\Controllers\AdminYayasanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Modul Manajemen Siswa (Yayasan YASPIA Grobogan)
| Sesuai Dokumen Perancangan Sistem Modul Manajemen Siswa
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PENGUNJUNG (Public)
// ==========================================
Route::get('/', [HomeController::class, 'dashboard'])->name('home');
Route::get('/daftar-anggota', [HomeController::class, 'daftarAnggota'])->name('pengunjung.anggota');
Route::get('/informasi', [HomeController::class, 'informasi'])->name('pengunjung.informasi');

// ==========================================
// AUTENTIKASI (Login & Logout)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// 2. SISWA (Role: siswa)
// ==========================================
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/data-diri', [SiswaController::class, 'showDataDiri'])->name('data_diri');
    Route::get('/data-diri/edit', [SiswaController::class, 'editDataDiri'])->name('data_diri.edit');
    Route::put('/data-diri', [SiswaController::class, 'updateDataDiri'])->name('data_diri.update');
});

// ==========================================
// 3. GURU (Role: guru)
// ==========================================
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('dashboard');
    Route::get('/data-diri', [GuruController::class, 'showDataDiri'])->name('data_diri');
    Route::get('/data-diri/edit', [GuruController::class, 'editDataDiri'])->name('data_diri.edit');
    Route::put('/data-diri', [GuruController::class, 'updateDataDiri'])->name('data_diri.update');
});

// ==========================================
// 4. ADMIN YAYASAN (Role: admin_yayasan)
// ==========================================
Route::middleware(['auth', 'role:admin_yayasan'])->prefix('admin-yayasan')->name('admin_yayasan.')->group(function () {
    Route::get('/dashboard', [AdminYayasanController::class, 'dashboard'])->name('dashboard');
    Route::get('/data-anggota', [AdminYayasanController::class, 'dataAnggota'])->name('data_anggota');
    Route::get('/anggota/tambah', [AdminYayasanController::class, 'createAnggota'])->name('anggota.create');
    Route::post('/anggota', [AdminYayasanController::class, 'storeAnggota'])->name('anggota.store');
    Route::get('/anggota/{jenis}/{id}/edit', [AdminYayasanController::class, 'editAnggota'])->name('anggota.edit');
    Route::put('/anggota/{jenis}/{id}', [AdminYayasanController::class, 'updateAnggota'])->name('anggota.update');
    Route::delete('/anggota/{jenis}/{id}', [AdminYayasanController::class, 'destroyAnggota'])->name('anggota.destroy');
});

// ==========================================
// 5, 6, 7. ADMIN UNIT (Role: admin_mi, admin_mts, admin_ma)
// ==========================================
Route::middleware(['auth', 'role:admin_mi,admin_mts,admin_ma'])->prefix('admin-unit')->name('admin_unit.')->group(function () {
    Route::get('/dashboard', [AdminUnitController::class, 'dashboard'])->name('dashboard');
    Route::get('/data-anggota', [AdminUnitController::class, 'dataAnggota'])->name('data_anggota');
    Route::get('/anggota/tambah', [AdminUnitController::class, 'createAnggota'])->name('anggota.create');
    Route::post('/anggota', [AdminUnitController::class, 'storeAnggota'])->name('anggota.store');
    Route::get('/anggota/{jenis}/{id}/edit', [AdminUnitController::class, 'editAnggota'])->name('anggota.edit');
    Route::put('/anggota/{jenis}/{id}', [AdminUnitController::class, 'updateAnggota'])->name('anggota.update');
    Route::delete('/anggota/{jenis}/{id}', [AdminUnitController::class, 'destroyAnggota'])->name('anggota.destroy');
});
