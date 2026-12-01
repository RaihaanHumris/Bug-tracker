<?php

use App\Http\Controllers\BugReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth'])->group(function (): void {
    // Dashboard (Admin & Staff)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Proyek: Staff hanya melihat daftar
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

    // Laporan Bug: Admin & Staff bisa lihat, buat, edit (milik sendiri / admin), ubah status
    Route::get('/bugs', [BugReportController::class, 'index'])->name('bugs.index');
    Route::get('/bugs/create', [BugReportController::class, 'create'])->name('bugs.create');
    Route::post('/bugs', [BugReportController::class, 'store'])->name('bugs.store');
    Route::get('/bugs/{bug}', [BugReportController::class, 'show'])->name('bugs.show');
    Route::get('/bugs/{bug}/edit', [BugReportController::class, 'edit'])->name('bugs.edit');
    Route::put('/bugs/{bug}', [BugReportController::class, 'update'])->name('bugs.update');
    Route::patch('/bugs/{bug}/status', [BugReportController::class, 'updateStatus'])->name('bugs.update-status');

    // Khusus Admin (Lead QA / PM)
    Route::middleware(['role:admin'])->group(function (): void {
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

        Route::delete('/bugs/{bug}', [BugReportController::class, 'destroy'])->name('bugs.destroy');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
        Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    });
});

require __DIR__.'/auth.php';
