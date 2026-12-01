<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\HandoverRecordController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ReportController;

Route::view('/', 'dashboard.index')->name('dashboard');
Route::view('/dashboard', 'dashboard.index')->name('dashboard.index');
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/claims', [ClaimController::class, 'index'])->name('claims.index');
Route::get('/handovers', [HandoverRecordController::class, 'index'])->name('handovers.index');
