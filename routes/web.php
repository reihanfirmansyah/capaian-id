<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KpiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoogleController;

Route::redirect('/', '/capaian');

Route::get('/capaian', function () {
    return view('home');
});

// Route Login Google (DI LUAR middleware auth, khusus tamu / belum login)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// Semua halaman yang wajib login
Route::middleware(['auth'])->group(function () {
    // 1. Dashboard & Notifikasi
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifikasi/baca-semua', [DashboardController::class, 'bacaSemua'])->name('notifikasi.baca');

    // 2. Khusus Admin: Tambah, Edit, Hapus KPI, dan Hapus Foto
    Route::middleware(['admin'])->group(function () {
        Route::resource('/capaian/kpi', KpiController::class)->except(['index', 'show']);
        Route::put('/capaian/kpi/{id}/hapus-foto', [KpiController::class, 'deleteFoto'])->name('kpi.deleteFoto');
    });

    // 3. Semua User yang Login (Admin & User Biasa): Lihat Tabel & Search KPI
    Route::get('/capaian/kpi/search', [KpiController::class, 'search'])->name('kpi.search');
    Route::resource('/capaian/kpi', KpiController::class)->only(['index', 'show']);

    // Bab X: Daftar KPI & Detail Galeri berbasis SEO
    Route::get('/list-kpi', [KpiController::class, 'listKpi'])->name('kpi.list');
    Route::get('/detail-kpi/{title}', [KpiController::class, 'galKpi'])->name('galeri.kpi');
    Route::post('/detail-kpi/{id}/galeri', [KpiController::class, 'storeGaleri'])->name('galeri.kpi.store');
});