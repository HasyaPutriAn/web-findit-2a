<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\HandoverRecordController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\LaporanController;

Route::view('/', 'dashboard.index')->name('dashboard');
Route::view('/dashboard', 'dashboard.index')->name('dashboard.index');
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/claims', [ClaimController::class, 'index'])->name('claims.index');
Route::get('/handovers', [HandoverRecordController::class, 'index'])->name('handovers.index');
Route::get('laporan/saya', [LaporanController::class, 'saya'])->name('laporan.saya');
Route::patch('laporan/{laporan}/verifikasi', [LaporanController::class, 'verifikasi'])->name('laporan.verifikasi');
Route::resource('laporan', LaporanController::class)
    ->parameters(['laporan' => 'laporan']);