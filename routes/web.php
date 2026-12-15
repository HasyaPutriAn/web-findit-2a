<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HandoverRecordController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/student/dashboard', [DashboardController::class, 'student'])
        ->middleware('role:student')
        ->name('student.dashboard');
});

Route::resource('items', ItemController::class);
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/claims', [ClaimController::class, 'index'])->name('claims.index');
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/claims/{item}/create', [ClaimController::class, 'create'])->name('claims.create');
    Route::post('/claims/{item}', [ClaimController::class, 'store'])->name('claims.store');
});
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::patch('/claims/{claim}/review', [ClaimController::class, 'review'])->name('claims.review');
});
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/handovers', [HandoverRecordController::class, 'index'])->name('handovers.index');
    Route::post('/handovers', [HandoverRecordController::class, 'store'])->name('handovers.store');
});
Route::middleware('auth')->group(function () {
    Route::get('laporan/saya', [LaporanController::class, 'saya'])->name('laporan.saya');
    Route::get('laporan/create', [LaporanController::class, 'create'])->name('laporan.create');
    Route::post('laporan', [LaporanController::class, 'store'])->name('laporan.store');
});
Route::resource('laporan', LaporanController::class)
    ->only(['index', 'show'])
    ->parameters(['laporan' => 'laporan']);
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('laporan/{laporan}/edit', [LaporanController::class, 'edit'])->name('laporan.edit');
    Route::match(['put', 'patch'], 'laporan/{laporan}', [LaporanController::class, 'update'])->name('laporan.update');
    Route::delete('laporan/{laporan}', [LaporanController::class, 'destroy'])->name('laporan.destroy');
    Route::patch('laporan/{laporan}/verifikasi', [LaporanController::class, 'verifikasi'])->name('laporan.verifikasi');
});
