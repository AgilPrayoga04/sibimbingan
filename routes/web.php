<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuidanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/demo-login/{role}', [AuthController::class, 'demoLogin'])->name('demo.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api-docs', fn () => view('api.docs'))->name('api.docs');
    Route::get('/chapters/{chapter}/preview', [DashboardController::class, 'previewChapter'])->name('chapters.preview');
    Route::get('/theses/{thesis}/logbook/print', [DashboardController::class, 'printLogbook'])->name('logbook.print');

    Route::middleware('role:mahasiswa')->group(function () {
        Route::post('/chapters/{chapter}/submit', [GuidanceController::class, 'submitChapter'])->name('chapters.submit');
        Route::post('/schedules', [GuidanceController::class, 'storeSchedule'])->name('schedules.store');
        Route::post('/logs', [GuidanceController::class, 'storeLog'])->name('logs.store');
    });

    Route::middleware('role:dosen,admin')->group(function () {
        Route::post('/chapters/{chapter}/review', [GuidanceController::class, 'reviewChapter'])->name('chapters.review');
        Route::post('/schedules/{schedule}/status', [GuidanceController::class, 'updateScheduleStatus'])->name('schedules.status');
        Route::post('/logs/{log}/verify', [GuidanceController::class, 'verifyLog'])->name('logs.verify');
    });

    Route::middleware('role:admin')->group(function () {
        Route::post('/theses', [GuidanceController::class, 'storeThesis'])->name('theses.store');
    });
});
