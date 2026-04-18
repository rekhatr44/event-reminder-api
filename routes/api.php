<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Events\EventsController;
use App\Http\Controllers\Reminders\ReminderController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware('auth:sanctum')->group(function () {

    // EVENTS
    Route::apiResource('events', EventsController::class);

    Route::prefix('events')->group(function () {
        Route::patch('{event}/pending', [EventsController::class, 'markPending']);
        Route::patch('{event}/done', [EventsController::class, 'markDone']);
        Route::patch('{event}/cancel', [EventsController::class, 'cancel']);
    });

    // REMINDERS
    Route::apiResource('reminders', ReminderController::class);

    // Route::get('reminders',[ReminderController::class, 'index']);
    // Route::get('reminders/{reminder}',[ReminderController::class, 'show']);
    // Route::post('reminders',[ReminderController::class, 'store']);
    // Route::put('reminders/{reminder}',[ReminderController::class, 'update']);
    // Route::delete('reminders/{reminder}',[ReminderController::class, 'destroy']);

    Route::prefix('reminders')->group(function () {
        Route::patch('{reminder}/pending', [ReminderController::class, 'markPending']);
        Route::patch('{reminder}/done', [ReminderController::class, 'markDone']);
        Route::patch('{reminder}/cancel', [ReminderController::class, 'cancel']);
    });
});
