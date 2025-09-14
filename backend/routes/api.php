<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionPlanController;
use App\Http\Controllers\ProductionOrderController;
use App\Http\Controllers\ProductionLogController;
use App\Http\Controllers\ProductionResultController;
use App\Http\Controllers\ProductionReportController;
use App\Http\Controllers\PPICReportController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Product routes
    Route::apiResource('products', ProductController::class);

    // Production Plan routes
    Route::apiResource('production-plans', ProductionPlanController::class);
    Route::post('/production-plans/{id}/submit', [ProductionPlanController::class, 'submitForApproval']);
    Route::post('/production-plans/{id}/approve-reject', [ProductionPlanController::class, 'approveOrReject']);

    // Production Order routes - Manager can view, only production staff can perform actions
    Route::get('/production-orders', [ProductionOrderController::class, 'index']);
    Route::get('/production-orders/{id}', [ProductionOrderController::class, 'show']);
    Route::post('/production-orders', [ProductionOrderController::class, 'store'])->middleware('role:produksi');
    Route::put('/production-orders/{id}', [ProductionOrderController::class, 'update'])->middleware('role:produksi');
    Route::delete('/production-orders/{id}', [ProductionOrderController::class, 'destroy'])->middleware('role:produksi');
    Route::post('/production-orders/{id}/start', [ProductionOrderController::class, 'start'])->middleware('role:produksi');
    Route::post('/production-orders/{id}/complete', [ProductionOrderController::class, 'complete'])->middleware('role:produksi');
    Route::get('/production-orders/reports', [ProductionOrderController::class, 'reports']);

    // Production Log routes
    Route::apiResource('production-logs', ProductionLogController::class);
    Route::get('/production-orders/{orderId}/logs', [ProductionLogController::class, 'getOrderLogs']);
    Route::get('/production-logs/action/{action}', [ProductionLogController::class, 'getLogsByAction']);

    // Production Result routes
    Route::apiResource('production-results', ProductionResultController::class);
    Route::get('/production-orders/{orderId}/results', [ProductionResultController::class, 'getOrderResults']);

    // Production Reports routes
    Route::get('/production-reports/weekly', [ProductionReportController::class, 'weekly']);
    Route::get('/production-reports/monthly', [ProductionReportController::class, 'monthly']);
    Route::get('/production-reports', [ProductionReportController::class, 'index']);
    Route::post('/production-reports/download/pdf', [ProductionReportController::class, 'downloadPDF']);
    Route::post('/production-reports/download/excel', [ProductionReportController::class, 'downloadExcel']);

    // PPIC Reports routes
    Route::get('/ppic-reports/weekly', [PPICReportController::class, 'weekly']);
    Route::get('/ppic-reports/monthly', [PPICReportController::class, 'monthly']);
    Route::get('/ppic-reports/quarterly', [PPICReportController::class, 'quarterly']);
    Route::get('/ppic-reports/yearly', [PPICReportController::class, 'yearly']);
    Route::post('/ppic-reports/download/pdf', [PPICReportController::class, 'downloadPDF']);
    Route::post('/ppic-reports/download/excel', [PPICReportController::class, 'downloadExcel']);
});
