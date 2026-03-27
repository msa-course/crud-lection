<?php

namespace App\Actions\Orders;

use App\Models\Order;

class CreateOrderAction
{
    public function execute(array $payload): Order
    {
        return Order::query()->create($payload);
    }

}
