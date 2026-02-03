<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\UserController;

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('users', UserController::class);
    Route::post('/transactions', [TransactionController::class, 'store']);
    Route::get('/transactions/stats', [TransactionController::class, 'stats']);
    Route::get('/transactions/export', [TransactionController::class, 'exportCsv']);
});