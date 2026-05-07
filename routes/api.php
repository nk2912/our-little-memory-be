<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CalendarController;
use App\Http\Controllers\Api\MapController;
use App\Http\Controllers\Api\MemoryController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PlaceController;
use App\Http\Controllers\Api\RoutineController;
use App\Http\Controllers\Api\RoutineOccurrenceController;
use App\Http\Controllers\Api\SpecialDateController;
use App\Http\Controllers\Api\TagController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('places/resolve-map-url', [PlaceController::class, 'resolveMapUrl']);
    Route::apiResource('places', PlaceController::class);
    Route::apiResource('routines', RoutineController::class);
    Route::apiResource('routine-occurrences', RoutineOccurrenceController::class);
    Route::apiResource('memories', MemoryController::class);
    Route::post('memories/{memory}/images', [MemoryController::class, 'addImage']);
    Route::post('memories/{memory}/shares', [MemoryController::class, 'share']);
    Route::apiResource('tags', TagController::class);
    Route::apiResource('special-dates', SpecialDateController::class);
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::patch('notifications/{notification}', [NotificationController::class, 'update']);
    Route::delete('notifications/{notification}', [NotificationController::class, 'destroy']);

    Route::get('/calendar', [CalendarController::class, 'index']);
    Route::get('/map', [MapController::class, 'index']);
});
