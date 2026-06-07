<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\WalletController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('currencies', [CurrencyController::class, 'index']);
    Route::get('categories', [CategoryController::class, 'index']);

    Route::get('wallets', [WalletController::class, 'index']);
    Route::post('wallets', [WalletController::class, 'store']);
    Route::get('wallets/{walletId}', [WalletController::class, 'show']);
    Route::put('wallets/{walletId}', [WalletController::class, 'update']);
    Route::delete('wallets/{walletId}', [WalletController::class, 'destroy']);

    Route::get('transactions', [TransactionController::class, 'index']);
    Route::post('transactions', [TransactionController::class, 'store']);
    Route::delete('transactions/{transactionId}', [TransactionController::class, 'destroy']);

    Route::get('reports/summary-by-category/expense', [ReportController::class, 'summaryByExpenseCategory']);
    Route::get('reports/summary-by-category/income', [ReportController::class, 'summaryByIncomeCategory']);
});
