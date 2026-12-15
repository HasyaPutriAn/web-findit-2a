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

    // Modul Klaim (pengguna login)
    Route::get('/claims', [ClaimController::class, 'index'])->name('claims.index');
    Route::get('/claims/create', [ClaimController::class, 'create'])->name('claims.create');
    Route::post('/claims', [ClaimController::class, 'store'])->name('claims.store');
    Route::get('/claims/{claim}/proof', [ClaimController::class, 'proofPhoto'])->name('claims.proof');

    // Modul Klaim (khusus admin)
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/claims', [ClaimController::class, 'adminIndex'])->name('claims.admin');
        Route::post('/claims/{claim}/approve', [ClaimController::class, 'approve'])->name('claims.approve');
        Route::post('/claims/{claim}/reject', [ClaimController::class, 'reject'])->name('claims.reject');

        // Modul Serah Terima (khusus admin)
        Route::get('/handovers', [HandoverRecordController::class, 'index'])->name('handovers.index');
        Route::post('/handovers', [HandoverRecordController::class, 'store'])->name('handovers.store');
    });
});

Route::resource('items', ItemController::class);
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('laporan/saya', [LaporanController::class, 'saya'])->name('laporan.saya');
Route::patch('laporan/{laporan}/verifikasi', [LaporanController::class, 'verifikasi'])->name('laporan.verifikasi');
Route::resource('laporan', LaporanController::class)
    ->parameters(['laporan' => 'laporan']);