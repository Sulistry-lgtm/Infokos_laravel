<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KosController;

// Public API
Route::get('/kos', [KosController::class, 'index']);
Route::get('/kos/{id}', [KosController::class, 'show']);

// Auth API
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected API
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/update-profile', [AuthController::class, 'updateProfile']);
    
    // Admin / Owner Kos API
    Route::post('/kos', [KosController::class, 'store']);
    Route::put('/kos/{id}', [KosController::class, 'update']);
    Route::delete('/kos/{id}', [KosController::class, 'destroy']);
});

// Superadmin API
Route::middleware(['auth:sanctum', 'superadmin'])->prefix('superadmin')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\SuperAdminController::class, 'dashboard']);
    Route::get('/users', [\App\Http\Controllers\SuperAdminController::class, 'users']);
    Route::put('/users/{id}', [\App\Http\Controllers\SuperAdminController::class, 'updateUser']);
    Route::put('/users/{id}/status', [\App\Http\Controllers\SuperAdminController::class, 'updateUserStatus']);
    Route::delete('/users/{id}', [\App\Http\Controllers\SuperAdminController::class, 'deleteUser']);
    
    Route::get('/kos', [\App\Http\Controllers\SuperAdminController::class, 'getKos']);
    Route::put('/kos/{id}/status', [\App\Http\Controllers\SuperAdminController::class, 'updateKosStatus']);
    Route::delete('/kos/{id}', [\App\Http\Controllers\SuperAdminController::class, 'deleteKos']);
    
    Route::get('/settings', [\App\Http\Controllers\SuperAdminController::class, 'settings']);
    Route::post('/settings', [\App\Http\Controllers\SuperAdminController::class, 'saveSettings']);
    
    Route::get('/logs', [\App\Http\Controllers\SuperAdminController::class, 'logs']);
});
