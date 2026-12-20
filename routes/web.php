<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PemantauanController;
use Illuminate\Support\Facades\Route;

// Halaman pertama = dashboard
Route::redirect('/', '/dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Daftar formulir lama diarahkan ke dashboard (nama route dipertahankan)
Route::get('/riwayat', [DashboardController::class, 'index'])->name('pemantauan.index');

Route::redirect('/pemantauan', '/pemantauan/create');
Route::resource('pemantauan', PemantauanController::class)->except('index');

// Data Pegawai (penandatangan) dikelola dari dashboard
Route::redirect('/pegawai', '/dashboard#penandatangan')->name('pegawai.index');
Route::resource('pegawai', PegawaiController::class)->except(['index', 'show']);
