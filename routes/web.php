<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PemantauanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Katalog formulir -> daftar formulir monitoring
Route::get('/formulir', [DashboardController::class, 'katalog'])->name('formulir.index');
Route::get('/formulir/monitoring', [DashboardController::class, 'monitoring'])->name('formulir.monitoring');
Route::get('/riwayat', [DashboardController::class, 'monitoring'])->name('pemantauan.index');

Route::redirect('/pemantauan', '/pemantauan/create');
Route::resource('pemantauan', PemantauanController::class)->except('index');

Route::redirect('/pegawai', '/formulir/monitoring#penandatangan')->name('pegawai.index');
Route::resource('pegawai', PegawaiController::class)->except(['index', 'show']);
