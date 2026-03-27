<?php

use App\Http\Controllers\Example2\OrderController as ThinOrderController;
use App\Http\Controllers\OrderController;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('example1')->name('example1.')->group(function (): void {
    Route::redirect('/', '/example1/orders');
    Route::resource('orders', OrderController::class)->except('show');

    // Bad example for lecture: business logic inside route closure.
    Route::get('bad-orders-report', function (Request $request) {
        $status = $request->query('status');

        $orders = Order::query()
            ->where('demo_context', 'example1')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->get();

        $totalRevenue = $orders->sum(fn (Order $order) => $order->quantity * (float) $order->unit_price);
        $highValueCount = $orders->filter(fn (Order $order) => ($order->quantity * (float) $order->unit_price) > 10000)->count();

        return [
            'note' => 'This is intentionally bad: query + calculations + response formatting are in web.php',
            'status_filter' => $status,
            'orders_count' => $orders->count(),
            'total_revenue' => round($totalRevenue, 2),
            'high_value_orders' => $highValueCount,
        ];
    })->name('bad.orders.report');
});

Route::prefix('example2')->name('example2.')->group(function (): void {
    Route::redirect('/', '/example2/orders');
    Route::resource('orders', ThinOrderController::class)->except('show');
});
