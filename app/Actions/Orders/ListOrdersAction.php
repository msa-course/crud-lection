<?php

namespace App\Actions\Orders;

use App\Http\Requests\Example2\Orders\IndexOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListOrdersAction
{
    public function execute(
        ?string $status = null,
        IndexOrderRequest $request,
        int $perPage = 10,
        ?string $demoContext = null
    ): LengthAwarePaginator {
        $orders = Order::query()
            ->when($demoContext, fn($query) => $query->where('demo_context', $demoContext))
            ->when($status, fn($query) => $query->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $orders->through(fn(Order $order): array => OrderResource::make($order)->resolve($request));

        return $orders;
    }
}
