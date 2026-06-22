<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AccountController;
use Illuminate\Support\Facades\Route;

// ── Public: Auth routes ─────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));

// Auth routes dari Laravel Breeze (login, logout, register)
require __DIR__.'/auth.php';

// ── Testing: Public routes untuk test (non-auth) ──────
Route::get('/test/all-documents', [DocumentController::class, 'allDocuments']);

// ── Protected: semua route butuh login ─────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // 6 Kriteria
    Route::get('/criteria/{criterion}', [CriterionController::class, 'show'])
        ->name('criteria.show');

    // PPEPP item CRUD
    Route::post('/criteria/{criterion}/items', [\App\Http\Controllers\PpeppController::class, 'store'])
        ->name('criteria.items.store');
    Route::patch('/items/{documentItem}', [\App\Http\Controllers\PpeppController::class, 'update'])
        ->name('criteria.items.update');
    Route::delete('/items/{documentItem}', [\App\Http\Controllers\PpeppController::class, 'destroy'])
        ->name('criteria.items.destroy');

    // Dokumen
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/',                          [DocumentController::class, 'index'])   ->name('index');
        Route::get('/all',                       [DocumentController::class, 'allDocuments']) ->name('all');
        Route::post('/clear-all',                [DocumentController::class, 'clearAll']) ->name('clearAll');
        Route::post('/clear-all-items',          [DocumentController::class, 'clearAllItems']) ->name('clearAllItems');
        Route::post('/{documentItem}/upload',    [DocumentController::class, 'upload'])  ->name('upload');
        Route::delete('/{document}',             [DocumentController::class, 'destroy']) ->name('destroy');
        Route::post('/import',                   [DocumentController::class, 'import'])  ->name('import');
        Route::get('/{document}/download',       [DocumentController::class, 'download'])->name('download');
    });

    // Laporan & Ekspor
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/',          [ReportController::class, 'index'])  ->name('index');
        Route::post('/export',   [ReportController::class, 'export']) ->name('export');
    });

    // Notifikasi
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/',              [NotificationController::class, 'index'])       ->name('index');
        Route::get('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('markAllRead');
        Route::post('/{id}/read',    [NotificationController::class, 'markRead'])   ->name('markRead');
    });

    // Manajemen Akun (khusus coordinator)
    Route::prefix('account')->name('account.')->group(function () {
        Route::get('/',              [AccountController::class, 'index'])         ->name('index');
        Route::post('/',             [AccountController::class, 'store'])         ->name('store');
        Route::get('/profile',       [AccountController::class, 'profile'])       ->name('profile');
        Route::patch('/profile',     [AccountController::class, 'updateProfile']) ->name('profile.update');
        Route::delete('/{user}',     [AccountController::class, 'destroy'])       ->name('destroy');
    });

});