<?php

use App\Http\Controllers\Api\V1\GuidanceApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/health', fn () => response()->json([
        'app' => 'SiBimbingan API',
        'version' => '1.0.0',
        'status' => 'ok',
    ]));

    Route::post('/auth/login', [GuidanceApiController::class, 'login']);

    Route::middleware('api.token')->group(function () {
        Route::get('/me', [GuidanceApiController::class, 'me']);
        Route::get('/theses', [GuidanceApiController::class, 'theses']);
        Route::get('/theses/{thesis}', [GuidanceApiController::class, 'showThesis']);
        Route::post('/theses/{thesis}/schedules', [GuidanceApiController::class, 'createSchedule']);
        Route::patch('/schedules/{schedule}/status', [GuidanceApiController::class, 'updateScheduleStatus']);
        Route::post('/theses/{thesis}/logs', [GuidanceApiController::class, 'createLog']);
        Route::patch('/logs/{log}/verify', [GuidanceApiController::class, 'verifyLog']);
        Route::patch('/chapters/{chapter}/review', [GuidanceApiController::class, 'reviewChapter']);
    });
});
