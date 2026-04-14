<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ScheduleController;

/**
 * ROUTES SIBERSIH
 * 
 * PENJELASAN:
 * - Route::get() untuk halaman yang ditampilkan (READ)
 * - Route::post() untuk form submit (CREATE)
 * - Route::put() untuk update data (UPDATE)
 * - Route::delete() untuk hapus data (DELETE)
 * - ->middleware('auth') = harus login
 * - ->middleware('admin') = harus admin
 */

// ===== PUBLIC ROUTES (Tanpa login) =====
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ===== AUTH ROUTES (Laravel Built-in) =====
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('/login', [\App\Http\Controllers\Auth\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\AuthController::class, 'login']);

    // Register routes
    Route::get('/register', [\App\Http\Controllers\Auth\AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [\App\Http\Controllers\Auth\AuthController::class, 'register']);
});

// Logout
Route::post('/logout', [\App\Http\Controllers\Auth\AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== USER ROUTES (Harus login) =====
Route::middleware('auth')->group(function () {

    // --- DASHBOARD USER ---
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // --- LAPORAN (Report CRUD) ---
    // Masyarakat bisa membuat laporan baru
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
    Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');

    // --- JADWAL (User bisa lihat) ---
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
});

// ===== ADMIN ROUTES (Harus login + admin) =====
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // --- ADMIN DASHBOARD ---
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/reports', [AdminController::class, 'dashboard'])->name('admin.reports.index');

    // --- MANAGE LAPORAN (Admin bisa update status + delete) ---
    Route::put('/reports/{report}/status', [AdminController::class, 'updateReportStatus'])->name('admin.reports.updateStatus');
    Route::delete('/reports/{report}', [AdminController::class, 'deleteReport'])->name('admin.reports.delete');

    // --- MANAGE JADWAL (Admin CRUD jadwal) ---
    Route::get('/schedules', [ScheduleController::class, 'adminIndex'])->name('admin.schedules.index');
    Route::get('/schedules/create', [ScheduleController::class, 'create'])->name('admin.schedules.create');
    Route::post('/schedules', [ScheduleController::class, 'store'])->name('admin.schedules.store');
    Route::get('/schedules/{schedule}/edit', [ScheduleController::class, 'edit'])->name('admin.schedules.edit');
    Route::put('/schedules/{schedule}', [ScheduleController::class, 'update'])->name('admin.schedules.update');
    Route::delete('/schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('admin.schedules.destroy');
});

// ===== AUTH ROUTES (Breeze akan generate ini) =====
// Login, Register, Password Reset akan di-handle oleh Breeze
// Kita tidak perlu define routes ini, Breeze sudah handle
