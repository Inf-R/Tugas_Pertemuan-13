<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;

// Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Tugas 2: Export Excel (harus SEBELUM resource)
Route::get('/anggota/export', [AnggotaController::class, 'export'])->name('anggota.export');

// Tugas 3: Search (harus SEBELUM resource)
Route::get('/anggota/search', [AnggotaController::class, 'search'])->name('anggota.search');

// Resource Routes
Route::resource('anggota', AnggotaController::class);
Route::resource('buku',    BukuController::class);

// Buku additional routes
Route::get('/buku/export',              [BukuController::class, 'export'])        ->name('buku.export');
Route::get('/buku/search',              [BukuController::class, 'search'])        ->name('buku.search');
Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])->name('buku.kategori');
Route::post('/buku/bulk-delete',        [BukuController::class, 'bulkDelete'])    ->name('buku.bulk-delete');
