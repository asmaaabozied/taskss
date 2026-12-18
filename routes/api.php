<?php

use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\SurveyController;
use Illuminate\Support\Facades\Route;

// Public survey API
Route::get('/survey', [SurveyController::class, 'active']);
Route::post('/responses', [SurveyController::class, 'storeResponse']);

// Admin authentication
Route::post('/admin/login', [AdminAuthController::class, 'login']);

// Protected admin dashboard endpoints
Route::middleware('admin.auth')->prefix('admin')->group(function () {
    Route::get('/me', [AdminAuthController::class, 'me']);
    Route::post('/logout', [AdminAuthController::class, 'logout']);
    Route::get('/stats', [AdminDashboardController::class, 'stats']);
    Route::get('/responses', [AdminDashboardController::class, 'responses']);
    Route::get('/export', [AdminDashboardController::class, 'export']);
});
