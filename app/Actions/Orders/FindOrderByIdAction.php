<?php

namespace App\Actions\Orders;

use App\Models\Order;

class FindOrderByIdAction
{
    public function execute(int $id, ?string $demoContext = null): Order
    {
        return Order::query()
            ->when($demoContext, fn ($query) => $query->where('demo_context', $demoContext))
            ->findOrFail($id);
    }
}
