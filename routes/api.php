<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\VisitorController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\BlogCategoryController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Chat API routes
Route::prefix('chat')->group(function () {
    Route::post('/start', [ChatController::class, 'startSession']);
    Route::post('/answer', [ChatController::class, 'submitAnswer']);
    Route::get('/session/{sessionId}', [ChatController::class, 'getSession']);
});

// Admin API routes (protected)
Route::middleware(['auth:sanctum'])->prefix('admin')->name('api.admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats']);
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData']);
    
    // Leads
    Route::get('leads/export', [LeadController::class, 'export']); // Deve vir antes do resource
    Route::get('leads/export-pdf', [LeadController::class, 'exportPdf']); // PDF export
    Route::delete('bulk-destroy-leads', [LeadController::class, 'destroyAll']); // Excluir todos os leads
    Route::apiResource('leads', LeadController::class);
    
    // Visitors
    Route::apiResource('visitors', VisitorController::class);
    Route::get('visitor-detail/{ip}', [VisitorController::class, 'detail']);
    
    // Blog Posts
    Route::apiResource('blog/posts', BlogPostController::class);
    
    // Blog Categories  
    Route::apiResource('blog/categories', BlogCategoryController::class);
});