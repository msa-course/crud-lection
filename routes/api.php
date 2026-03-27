<?php

use App\Http\Controllers\Api\Example3\OrderController as ApiOrderController;
use App\Http\Controllers\Api\Example4\OrderController as OutboxOrderController;
use Illuminate\Support\Facades\Route;

Route::prefix('example3')->name('api.example3.')->group(function (): void {
    Route::get('orders', [ApiOrderController::class, 'index'])->name('orders.index');
    Route::post('orders', [ApiOrderController::class, 'store'])->name('orders.store');
    Route::put('orders/{id}', [ApiOrderController::class, 'update'])->name('orders.update');
    Route::patch('orders/{id}', [ApiOrderController::class, 'update'])->name('orders.patch');
    Route::delete('orders/{id}', [ApiOrderController::class, 'destroy'])->name('orders.destroy');
});

Route::prefix('example4')->name('api.example4.')->group(function (): void {
    Route::get('orders', [OutboxOrderController::class, 'index'])->name('orders.index');
    Route::post('orders', [OutboxOrderController::class, 'store'])->name('orders.store');
    Route::put('orders/{id}', [OutboxOrderController::class, 'update'])->name('orders.update');
    Route::patch('orders/{id}', [OutboxOrderController::class, 'update'])->name('orders.patch');
    Route::delete('orders/{id}', [OutboxOrderController::class, 'destroy'])->name('orders.destroy');
});
