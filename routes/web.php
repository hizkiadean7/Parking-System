<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParkingController;

// Rute Halaman User
Route::get('/', [ParkingController::class, 'index'])->name('home');
Route::post('/masuk', [ParkingController::class, 'entry'])->name('parkir.masuk');
Route::post('/keluar', [ParkingController::class, 'exit'])->name('parkir.keluar');

// Rute Halaman Admin
Route::get('/admin', [ParkingController::class, 'admin'])->name('admin.laporan');
Route::get('/admin/export', [ParkingController::class, 'export'])->name('admin.export');