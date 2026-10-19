<?php

use App\Http\Controllers\Api\AgentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DisputeController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SettlementController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->name('api.')->group(function () {    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::post('/transactions/import', [TransactionController::class, 'import']);
    Route::get('/transactions/export', [ReportController::class, 'export']);

    Route::apiResource('transactions', TransactionController::class);

    Route::apiResource('settlements', SettlementController::class)->except(['update', 'destroy']);
    Route::post('/settlements/{settlement}/approve', [SettlementController::class, 'approve']);
    Route::post('/settlements/{settlement}/reject', [SettlementController::class, 'reject']);
    Route::post('/settlements/{settlement}/adjust', [SettlementController::class, 'adjust']);
    Route::get('/settlements/{settlement}/items', [SettlementController::class, 'items']);

    Route::apiResource('agents', AgentController::class);
    Route::get('/agents/{agent}/transactions', [AgentController::class, 'transactions']);
    Route::get('/agents/{agent}/settlements', [AgentController::class, 'settlements']);

    Route::apiResource('disputes', DisputeController::class)->except(['update', 'destroy']);
    Route::put('/disputes/{dispute}/resolve', [DisputeController::class, 'resolve']);

    Route::prefix('reports')->group(function () {
        Route::get('/daily', [ReportController::class, 'daily']);
        Route::get('/weekly', [ReportController::class, 'weekly']);
        Route::get('/monthly', [ReportController::class, 'monthly']);
        Route::get('/agent-performance', [ReportController::class, 'agentPerformance']);
        Route::get('/commissions', [ReportController::class, 'commission']);
        Route::get('/export/{type}', [ReportController::class, 'export']);
    });
});
