<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TravelEntryController;

// Public authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public travel entries routes
Route::get('/travel-entries', [TravelEntryController::class, 'index']);
Route::get('/travel-entries/{travelEntry}', [TravelEntryController::class, 'show']);

// Public comments route
Route::get('/travel-entries/{travelEntry}/comments', [CommentController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    // Travel entries
    Route::post('/travel-entries', [TravelEntryController::class, 'store']);
    Route::put('/travel-entries/{travelEntry}', [TravelEntryController::class, 'update']);
    Route::patch('/travel-entries/{travelEntry}', [TravelEntryController::class, 'update']);
    Route::delete('/travel-entries/{travelEntry}', [TravelEntryController::class, 'destroy']);

    // Comments
    Route::post('/travel-entries/{travelEntry}/comments', [CommentController::class, 'store']);
});

